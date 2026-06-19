<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $totalRevenue = Order::where('status', '!=', 'cancelled')->sum('total');
        $totalProducts = Product::where('status', 'active')->count();

        $recentOrders = Order::with('items')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $lowStockProducts = Product::where('stock_quantity', '<', 10)
            ->where('status', 'active')
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'totalRevenue',
            'totalProducts',
            'recentOrders',
            'lowStockProducts'
        ));
    }
}
