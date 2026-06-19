@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')
<div class="admin-grid">
    <div class="stat-card">
        <div class="stat-number">{{ $totalOrders }}</div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $pendingOrders }}</div>
        <div class="stat-label">Pending Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $processingOrders }}</div>
        <div class="stat-label">Processing</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">Rs {{ number_format($totalRevenue, 2) }}</div>
        <div class="stat-label">Total Revenue</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">{{ $totalProducts }}</div>
        <div class="stat-label">Active Products</div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <!-- Recent Orders -->
    <div class="admin-card">
        <h3>Recent Orders</h3>
        @if($recentOrders->count() > 0)
        <table class="admin-table">
            <thead>
                <tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td><a href="{{ route('admin.orders.show', $order) }}" style="color:var(--admin-green);text-decoration:none;font-weight:600;">{{ $order->order_number }}</a></td>
                    <td>{{ $order->customer_name }}</td>
                    <td>Rs {{ number_format($order->total, 2) }}</td>
                    <td><span class="badge-status badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state"><div class="icon">📋</div>No orders yet.</div>
        @endif
    </div>

    <!-- Low Stock -->
    <div class="admin-card">
        <h3>Low Stock Products</h3>
        @if($lowStockProducts->count() > 0)
        <table class="admin-table">
            <thead>
                <tr><th>Product</th><th>Stock</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($lowStockProducts as $product)
                <tr>
                    <td><a href="{{ route('admin.products.edit', $product) }}" style="color:var(--admin-green);text-decoration:none;">{{ $product->name }}</a></td>
                    <td style="color:#DC2626;font-weight:600;">{{ $product->stock_quantity }}</td>
                    <td><span class="badge-status badge-pending">Low Stock</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state"><div class="icon">✅</div>All products are well-stocked.</div>
        @endif
    </div>
</div>
@endsection
