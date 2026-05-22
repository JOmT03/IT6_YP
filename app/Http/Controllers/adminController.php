<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductOption;
use App\Models\User;

class AdminController extends Controller
{
    // ── DASHBOARD ─────────────────────────────────────────────────────────────
    public function dashboard()
    {
        // Order stats
        $totalOrders     = Order::count();
        $pendingOrders   = Order::whereIn('status', ['submitted', 'approved', 'processing'])->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $draftOrders     = Order::where('status', 'draft')->count();
        $readyOrders     = Order::where('status', 'ready')->count();

        // Revenue
        $totalRevenue    = Order::where('status', 'completed')->sum('total_amount');
        $todayRevenue    = Order::where('status', 'completed')
                            ->whereDate('created_at', today())->sum('total_amount');

        // Products
        $totalProducts     = Product::count();
        $availableProducts = Product::where('is_available', true)->count();
        $unavailableProducts = Product::where('is_available', false)->count();

        // Customers
        $totalCustomers = User::where('role', 'user')->count();

        // Recent orders (last 8)
        $recentOrders = Order::with('user')->latest()->take(8)->get();

        // Orders by status for the status breakdown
        $ordersByStatus = Order::selectRaw('status, count(*) as count, sum(total_amount) as total')
            ->groupBy('status')->get()->keyBy('status');

        // Top selling products
        $topProducts = \App\Models\OrderItem::selectRaw('product_name, sum(quantity) as total_qty, sum(subtotal) as total_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)->get();

        // Revenue last 7 days
        $last7Days = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);
            return [
                'date'    => $date->format('M d'),
                'revenue' => Order::where('status', 'completed')
                    ->whereDate('created_at', $date->toDateString())
                    ->sum('total_amount'),
            ];
        });

        return view('admin.dashboard', compact(
            'totalOrders', 'pendingOrders', 'completedOrders',
            'cancelledOrders', 'draftOrders', 'readyOrders',
            'totalRevenue', 'todayRevenue',
            'totalProducts', 'availableProducts', 'unavailableProducts',
            'totalCustomers', 'recentOrders', 'ordersByStatus',
            'topProducts', 'last7Days'
        ));
    }

    // ── ORDERS ────────────────────────────────────────────────────────────────
    public function orders(Request $request)
    {
        $filter = $request->get('filter', 'all');
        $validFilters = ['all', ...Order::STATUSES];
        if (!in_array($filter, $validFilters)) $filter = 'all';

        $query = Order::with(['items', 'user'])->latest();
        if ($filter !== 'all') $query->where('status', $filter);

        $orders = $query->get();
        $counts = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')->pluck('count', 'status');

        return view('admin.orders', compact('orders', 'filter', 'counts'));
    }

    public function approve(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        if ($order->status !== 'submitted')
            return back()->with('error', 'Only submitted orders can be approved.');
        $order->update(['status' => 'approved']);
        return back()->with('success', 'Order #' . str_pad($order->id,4,'0',STR_PAD_LEFT) . ' approved.');
    }

    public function reject(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        if ($order->status !== 'submitted')
            return back()->with('error', 'Only submitted orders can be rejected.');
        $order->update(['status' => 'cancelled']);
        return back()->with('info', 'Order #' . str_pad($order->id,4,'0',STR_PAD_LEFT) . ' rejected.');
    }

    public function updateStatus(Request $request)
    {
        $order = Order::findOrFail($request->order_id);
        $newStatus = $request->status;
        if (!in_array($newStatus, Order::STATUSES))
            return back()->with('error', 'Invalid status.');
        $order->update(['status' => $newStatus]);
        return back()->with('success', 'Status updated to "' . ucfirst($newStatus) . '".');
    }

    // ── PRODUCTS ──────────────────────────────────────────────────────────────
    public function products()
    {
        $products   = Product::with('options')->orderBy('category')->orderBy('name')->get();
        $categories = $products->pluck('category')->unique()->filter()->values();
        return view('admin.products', compact('products', 'categories'));
    }

    public function createProduct()
    {
        $categories = Product::select('category')->distinct()->orderBy('category')->pluck('category');
        return view('admin.create_product', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:150',
            'category'           => 'required|string|max:100',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'options'            => 'required|array|min:1',
            'options.*.name'     => 'required|string|max:100',
            'options.*.price'    => 'required|numeric|min:0',
        ]);

        $lowestPrice = collect($request->options)->min('price');
        $data = $request->only('name', 'description', 'category');
        $data['price']        = $lowestPrice;
        $data['is_available'] = $request->has('is_available');

        if ($request->hasFile('image')) {
            $file     = $request->file('image');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move(public_path('images/products'), $filename);
            $data['image'] = $filename;
        }

        $product = Product::create($data);
        foreach ($request->options as $opt) {
            ProductOption::create([
                'product_id' => $product->id,
                'name'       => trim($opt['name']),
                'price'      => (float) $opt['price'],
            ]);
        }

        return redirect()->route('admin.products')
            ->with('success', '"' . $product->name . '" added successfully.');
    }

    public function editProduct($id)
    {
        $product    = Product::with('options')->findOrFail($id);
        $categories = Product::select('category')->distinct()->orderBy('category')->pluck('category');
        return view('admin.edit_product', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::with('options')->findOrFail($id);

        $request->validate([
            'name'               => 'required|string|max:150',
            'category'           => 'required|string|max:100',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'options'            => 'required|array|min:1',
            'options.*.name'     => 'required|string|max:100',
            'options.*.price'    => 'required|numeric|min:0',
        ]);

        $lowestPrice = collect($request->options)->min('price');
        $data = $request->only('name', 'description', 'category');
        $data['price']        = $lowestPrice;
        $data['is_available'] = $request->has('is_available');

        if ($request->hasFile('image')) {
            if ($product->image && file_exists(public_path('images/products/' . $product->image)))
                unlink(public_path('images/products/' . $product->image));
            $file     = $request->file('image');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $file->move(public_path('images/products'), $filename);
            $data['image'] = $filename;
        }

        $product->update($data);
        $product->options()->delete();
        foreach ($request->options as $opt) {
            ProductOption::create([
                'product_id' => $product->id,
                'name'       => trim($opt['name']),
                'price'      => (float) $opt['price'],
            ]);
        }

        return redirect()->route('admin.products')
            ->with('success', '"' . $product->name . '" updated.');
    }

    public function deleteProduct($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image && file_exists(public_path('images/products/' . $product->image)))
            unlink(public_path('images/products/' . $product->image));
        $product->options()->delete();
        $name = $product->name;
        $product->delete();
        return redirect()->route('admin.products')
            ->with('info', '"' . $name . '" deleted.');
    }

    public function toggleAvailability($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_available' => !$product->is_available]);
        $status = $product->is_available ? 'Available' : 'Unavailable';
        return back()->with('success', '"' . $product->name . '" set to ' . $status . '.');
    }
}