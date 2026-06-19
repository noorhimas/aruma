@extends('admin.layouts.app')

@section('page-title', 'Products')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <p style="font-size:13px;color:rgba(26,26,14,.5);">Manage your product catalog</p>
    <a href="{{ route('admin.products.create') }}" class="btn-primary-sm" style="padding:8px 20px;font-size:13px;border-radius:6px;text-decoration:none;">+ Add Product</a>
</div>

<div class="admin-card">
    @if($products->count() > 0)
    <table class="admin-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
            <tr>
                <td>
                    <div style="font-weight:600;">{{ $product->name }}</div>
                    <div style="font-size:11px;color:rgba(26,26,14,.4);">{{ $product->origin }}</div>
                </td>
                <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                <td>Rs {{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock_quantity }}</td>
                <td>
                    <span class="badge-status badge-{{ $product->status === 'active' ? 'delivered' : 'cancelled' }}">
                        {{ ucfirst($product->status) }}
                    </span>
                </td>
                <td style="text-align:right;">
                    <a href="{{ route('admin.products.edit', $product) }}" class="btn-sm btn-primary-sm" style="text-decoration:none;display:inline-block;">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-danger-sm" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
    @else
    <div class="empty-state"><div class="icon">📦</div>No products yet. <a href="{{ route('admin.products.create') }}" style="color:var(--admin-green);">Add your first product</a></div>
    @endif
</div>
@endsection
