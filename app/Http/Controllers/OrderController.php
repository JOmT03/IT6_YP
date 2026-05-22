<?php
// app/Http/Controllers/OrderController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\UserAddress;

class OrderController extends Controller
{
    // GET /my-orders
    public function index()
    {
        $orders = Order::with('items')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

        // GET /checkout
    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('products.index')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = collect($cart)->sum(fn($i) => $i['price'] * $i['quantity']);
        $user = auth()->user();

        $addresses = $user->addresses()->get(); // 👈 ADD THIS

        return view('orders.checkout', compact('cart', 'subtotal', 'user', 'addresses'));
    }


    // POST /order/save-draft
    public function saveDraft(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string|max:500',
            
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        // Save phone to user profile for next time
        auth()->user()->update(['phone' => $request->phone]);
        if ($request->has('save_address')) {
    UserAddress::create([
        'user_id' => auth()->id(),
        'label' => $request->address_label ?? 'Saved Address',
        'phone' => $request->phone,
        'full_address' => $request->address,
        'is_default' => false,
        ]);
        }

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id'        => auth()->id(),
                'customer_name'  => $request->customer_name,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'payment_method' => 'Cash on Delivery',
                'delivery_time'  => 'ASAP',
                'status' => 'submitted',
                'total_amount'   => 0,
                'notes'          => $request->notes,
            ]);

            foreach ($cart as $key => $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'] . (!empty($item['size_name']) ? ' (' . $item['size_name'] . ')' : ''),
                    'quantity'     => $item['quantity'],
                    'price'        => $item['price'],
                    'subtotal'     => $item['price'] * $item['quantity'],
                ]);
            }

            $order->recalculateTotal();
            session()->forget('cart');
            DB::commit();

            return redirect()->route('orders.success', $order->id);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to save order. Please try again.');
        }
    }

    // GET /orders/{id}/success
    public function success($id)
    {
        $order = Order::with('items')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('orders.success', compact('order'));
    }

    // POST /order/submit
    public function submit(Request $request)
    {
        $order = Order::where('user_id', auth()->id())
            ->findOrFail($request->order_id);

        if ($order->status !== 'draft') {
            return back()->with('error', 'Only draft orders can be submitted.');
        }

        $order->update(['status' => 'submitted']);

        return back()->with('success', 'Order #' . str_pad($order->id, 4, '0', STR_PAD_LEFT) . ' submitted to the kitchen!');
    }

    // POST /order/cancel
    public function cancel(Request $request)
    {
        $order = Order::where('user_id', auth()->id())
            ->findOrFail($request->order_id);

        if (!$order->isCancellable()) {
            return back()->with('error', 'This order cannot be cancelled.');
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Order #' . str_pad($order->id, 4, '0', STR_PAD_LEFT) . ' cancelled.');
    }

    // GET /orders/{id}/edit
    public function edit($id)
    {
            $query = Order::with('items');

            if (auth()->user()->role !== 'admin') {
                $query->where('user_id', auth()->id());
            }

            $order = $query->findOrFail($id);

            if (!in_array($order->status, ['submitted', 'processing'])) {
                return redirect()->back()
                    ->with('error', 'Only active orders can be edited.');
            }

            return view('orders.edit', compact('order'));
    }
    // POST /order/update-item
    public function updateItem(Request $request)
    {
        $item  = OrderItem::findOrFail($request->item_id);
        
        $order = Order::findOrFail($item->order_id);

        if (auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!$order->isEditable()) {
            return back()->with('error', 'Cannot edit this order.');
        }

        $qty = max(1, (int) $request->quantity);
        $item->update([
            'quantity' => $qty,
            'subtotal' => $qty * $item->price,
        ]);

        $order->recalculateTotal();
        return back()->with('success', 'Item updated.');
    }

    // POST /order/remove-item
    public function removeItem(Request $request)
{
    $item = OrderItem::findOrFail($request->item_id);
    $order = Order::findOrFail($item->order_id);

    if (auth()->user()->role !== 'admin' && $order->user_id !== auth()->id()) {
        abort(403);
    }

    if (!$order->isEditable()) {
        return back()->with('error', 'Cannot edit this order.');
    }

    $item->delete();
    $order->recalculateTotal();

    if ($order->items()->count() === 0) {
        $order->update(['status' => 'cancelled']);

        return redirect()->route('orders.index')
            ->with('info', 'Order cancelled — all items removed.');
    }

    return back()->with('success', 'Item removed.');
}
}