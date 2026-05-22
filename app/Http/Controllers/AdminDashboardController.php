<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalOrders     = Order::count();
        $pendingOrders   = Order::whereIn('status', ['submitted', 'approved', 'processing'])->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $draftOrders     = Order::where('status', 'draft')->count();
        $readyOrders     = Order::where('status', 'ready')->count();

        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $todayRevenue = Order::where('status', 'completed')
                            ->whereDate('created_at', today())
                            ->sum('total_amount');

        $totalProducts       = Product::count();
        $availableProducts   = Product::where('is_available', true)->count();
        $unavailableProducts = Product::where('is_available', false)->count();

        $totalCustomers = User::where('role', 'user')->count();

        $recentOrders = Order::with('user')->latest()->take(8)->get();

        $ordersByStatus = Order::selectRaw('status, count(*) as count, sum(total_amount) as total')
            ->groupBy('status')->get()->keyBy('status');

        $topProducts = \App\Models\OrderItem::selectRaw('product_name, sum(quantity) as total_qty, sum(subtotal) as total_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->take(5)->get();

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
}