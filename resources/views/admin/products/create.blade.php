@extends('admin.layouts.app')

@section('page-title', 'Add Product')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.products.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Product Name *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Category *</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>Description *</label>
            <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            @error('description')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Price (LKR) *</label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price') }}" required>
                @error('price')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Stock Quantity *</label>
                <input type="number" name="stock_quantity" class="form-control" min="0" value="{{ old('stock_quantity', 0) }}" required>
                @error('stock_quantity')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Weight *</label>
                <input type="number" name="weight" class="form-control" step="0.01" min="0.01" value="{{ old('weight') }}" required>
                @error('weight')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Weight Unit *</label>
                <select name="weight_unit" class="form-control" required>
                    <option value="g" {{ old('weight_unit') == 'g' ? 'selected' : '' }}>g</option>
                    <option value="kg" {{ old('weight_unit') == 'kg' ? 'selected' : '' }}>kg</option>
                    <option value="ml" {{ old('weight_unit') == 'ml' ? 'selected' : '' }}>ml</option>
                </select>
                @error('weight_unit')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Origin *</label>
                <input type="text" name="origin" class="form-control" value="{{ old('origin') }}" required>
                @error('origin')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>SKU</label>
                <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
                @error('sku')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-group">
            <label>Ayurvedic Properties</label>
            <input type="text" name="ayurvedic_properties" class="form-control" value="{{ old('ayurvedic_properties') }}" placeholder="e.g. Warming · Stimulates digestion">
            @error('ayurvedic_properties')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Badges</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="is_featured" {{ old('is_featured') ? 'checked' : '' }}> Featured</label>
                <label><input type="checkbox" name="is_bestseller" {{ old('is_bestseller') ? 'checked' : '' }}> Best Seller</label>
                <label><input type="checkbox" name="is_new" {{ old('is_new') ? 'checked' : '' }}> New</label>
                <label><input type="checkbox" name="is_organic" {{ old('is_organic') ? 'checked' : '' }}> Organic</label>
            </div>
        </div>

        <div class="form-group">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:20px;">
            <button type="submit" class="btn-primary-sm" style="padding:10px 32px;font-size:14px;border-radius:6px;">Save Product</button>
            <a href="{{ route('admin.products.index') }}" style="padding:10px 24px;border:1px solid var(--admin-border);border-radius:6px;text-decoration:none;color:var(--admin-text);font-size:14px;">Cancel</a>
        </div>
    </form>
</div>
@endsection
