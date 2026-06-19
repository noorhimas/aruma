@extends('admin.layouts.app')

@section('page-title', 'Orders')

@section('content')
<div class="admin-card">
    @if($orders->count() > 0)
    <table class="admin-table">
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>
                    <div style="font-weight:600;font-size:13px;">{{ $order->order_number }}</div>
                    <div style="font-size:11px;color:rgba(26,26,14,.4);">{{ $order->created_at->format('d M Y, h:i A') }}</div>
                </td>
                <td>
                    <div>{{ $order->customer_name }}</div>
                    <div style="font-size:11px;color:rgba(26,26,14,.4);">{{ $order->customer_phone }}</div>
                </td>
                <td>{{ $order->items->count() }} items</td>
                <td>Rs {{ number_format($order->total, 2) }}</td>
                <td>
                    <div style="font-size:12px;">{{ $order->payment_method_label }}</div>
                    <div style="font-size:11px;color:{{ $order->is_paid ? '#065F46' : '#991B1B' }};">
                        {{ $order->is_paid ? 'Paid' : 'Unpaid' }}
                    </div>
                </td>
                <td><span class="badge-status badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td style="text-align:right;">
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn-sm btn-primary-sm" style="text-decoration:none;display:inline-block;">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}
    @else
    <div class="empty-state"><div class="icon">📋</div>No orders yet.</div>
    @endif
</div>
@endsection
