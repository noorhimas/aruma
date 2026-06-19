@extends('admin.layouts.app')

@section('page-title', 'Categories')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
    <p style="font-size:13px;color:rgba(26,26,14,.5);">Manage product categories</p>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary-sm" style="padding:8px 20px;font-size:13px;border-radius:6px;text-decoration:none;">+ Add Category</a>
</div>

<div class="admin-card">
    @if($categories->count() > 0)
    <table class="admin-table">
        <thead>
            <tr>
                <th>Icon</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Products</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->icon ?? '🌿' }}</td>
                <td><strong>{{ $category->name }}</strong></td>
                <td style="font-size:12px;color:rgba(26,26,14,.4);">{{ $category->slug }}</td>
                <td>{{ $category->products_count }}</td>
                <td>
                    <span class="badge-status badge-{{ $category->is_active ? 'delivered' : 'cancelled' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td style="text-align:right;">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn-sm btn-primary-sm" style="text-decoration:none;display:inline-block;">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-danger-sm" onclick="return confirm('Delete this category?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="empty-state"><div class="icon">🏷️</div>No categories yet.</div>
    @endif
</div>
@endsection
