<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        if ($request->status === 'shipped') {
            $order->shipped_at = now();
        } elseif ($request->status === 'delivered') {
            $order->delivered_at = now();
        } elseif ($request->status === 'cancelled') {
            $order->cancelled_at = now();
        }

        $order->status = $request->status;
        $order->save();

        return redirect()->back()
            ->with('success', 'Order status updated successfully.');
    }
}
