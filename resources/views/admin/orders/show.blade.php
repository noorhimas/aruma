@extends('admin.layouts.app')

@section('page-title', 'Order #' . $order->order_number)

@section('content')
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
    <!-- Order Details -->
    <div class="admin-card">
        <h3>Order Details</h3>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px;">
            <div><strong>Order Number</strong><br>{{ $order->order_number }}</div>
            <div><strong>Date</strong><br>{{ $order->created_at->format('F d, Y h:i A') }}</div>
            <div><strong>Payment Method</strong><br>{{ $order->payment_method_label }}</div>
            <div><strong>Payment Status</strong><br>{{ $order->is_paid ? '✅ Paid' : '❌ Unpaid' }}</div>
        </div>

        <h4 style="margin-top:16px;margin-bottom:8px;">Items</h4>
        <table class="admin-table">
            <thead>
                <tr><th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rs {{ number_format($item->product_price, 2) }}</td>
                    <td>Rs {{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:600;">Subtotal</td>
                    <td>Rs {{ number_format($order->subtotal, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:600;">Delivery</td>
                    <td>Rs {{ number_format($order->delivery_fee, 2) }}</td>
                </tr>
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:700;font-size:16px;">Total</td>
                    <td style="font-weight:700;font-size:16px;color:var(--admin-green);">Rs {{ number_format($order->total, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Customer & Status -->
    <div>
        <div class="admin-card">
            <h3>Customer</h3>
            <div><strong>Name</strong><br>{{ $order->customer_name }}</div>
            <div style="margin-top:8px;"><strong>Email</strong><br>{{ $order->customer_email }}</div>
            <div style="margin-top:8px;"><strong>Phone</strong><br>{{ $order->customer_phone }}</div>
        </div>

        <div class="admin-card">
            <h3>Delivery Address</h3>
            <p style="font-size:14px;line-height:1.7;">{{ $order->delivery_address }}</p>
            <p style="font-size:13px;color:rgba(26,26,14,.5);">{{ $order->city }}, {{ $order->district }}</p>
            @if($order->notes)
            <div style="margin-top:8px;padding-top:8px;border-top:1px solid var(--admin-border);">
                <strong>Notes</strong>
                <p style="font-size:13px;color:rgba(26,26,14,.6);">{{ $order->notes }}</p>
            </div>
            @endif
        </div>

        <div class="admin-card">
            <h3>Update Status</h3>
            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <select name="status" class="form-control" style="margin-bottom:12px;">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="btn-primary-sm" style="padding:8px 20px;border-radius:6px;">Update Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
