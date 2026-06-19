@extends('admin.layouts.app')

@section('page-title', 'Add Category')

@section('content')
<div class="admin-card">
    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Category Name *</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            @error('name')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            @error('description')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Icon (emoji)</label>
            <input type="text" name="icon" class="form-control" value="{{ old('icon', '🌿') }}" placeholder="e.g. 🌶️">
            @error('icon')<div style="font-size:12px;color:#991B1B;margin-top:4px;">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label>Status</label>
            <div class="checkbox-group">
                <label><input type="checkbox" name="is_active" {{ old('is_active') ? 'checked' : '' }}> Active</label>
            </div>
        </div>

        <div style="display:flex;gap:12px;margin-top:20px;">
            <button type="submit" class="btn-primary-sm" style="padding:10px 32px;font-size:14px;border-radius:6px;">Save Category</button>
            <a href="{{ route('admin.categories.index') }}" style="padding:10px 24px;border:1px solid var(--admin-border);border-radius:6px;text-decoration:none;color:var(--admin-text);font-size:14px;">Cancel</a>
        </div>
    </form>
</div>
@endsection
