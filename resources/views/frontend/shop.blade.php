@extends('frontend.layouts.app')

@section('title', 'Shop — aruma.lk')

@section('content')
<div class="shop-hero">
    <div class="shop-hero-inner">
        <span class="eyebrow">Our products</span>
        <h1 class="section-title">The aruma Collection</h1>
        <p style="font-size:16px;color:var(--ink3);max-width:500px;">Pure, unadulterated Sri Lankan spices, herbs, and Ayurvedically balanced blends — sourced directly from our partner farms.</p>
    </div>
</div>
<div class="shop-layout">
    <div class="shop-sidebar">
        <div class="sidebar-section">
            <div class="sidebar-title">Category</div>
            <div class="sidebar-option">
                <input type="checkbox" checked> All Products
            </div>
            @foreach($categories as $category)
            <div class="sidebar-option">
                <input type="checkbox"> {{ $category->name }}
                <span style="font-size:11px;color:var(--ink3);margin-left:4px;">({{ $category->products_count ?? 0 }})</span>
            </div>
            @endforeach
        </div>
        <div class="sidebar-section">
            <div class="sidebar-title">Price Range</div>
            <input type="range" class="price-range" min="0" max="5000" value="5000">
            <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--ink3);margin-top:4px;">
                <span>Rs 0</span>
                <span>Rs 5,000</span>
            </div>
        </div>
        <div class="sidebar-section">
            <div class="sidebar-title">Properties</div>
            <div class="sidebar-option"><input type="checkbox"> Organic certified</div>
            <div class="sidebar-option"><input type="checkbox"> Ayurvedic blend</div>
            <div class="sidebar-option"><input type="checkbox"> Warming</div>
            <div class="sidebar-option"><input type="checkbox"> Cooling</div>
            <div class="sidebar-option"><input type="checkbox"> Grounding</div>
        </div>
        <div class="sidebar-section">
            <div class="sidebar-title">Origin</div>
            <div class="sidebar-option"><input type="checkbox"> Kandy</div>
            <div class="sidebar-option"><input type="checkbox"> Matale</div>
            <div class="sidebar-option"><input type="checkbox"> Kegalle</div>
            <div class="sidebar-option"><input type="checkbox"> Kurunegala</div>
            <div class="sidebar-option"><input type="checkbox"> Dambulla</div>
        </div>
    </div>
    <div class="shop-main">
        <div class="shop-toolbar">
            <div class="result-count">Showing {{ $products->total() }} products</div>
            <select class="sort-select">
                <option>Sort by: Featured</option>
                <option>Price: Low to High</option>
                <option>Price: High to Low</option>
                <option>Newest First</option>
                <option>Best Selling</option>
            </select>
        </div>
        <div class="shop-products-grid">
            @foreach($products as $product)
            <div class="product-card" onclick="window.location.href='{{ route('product.show', $product->slug) }}'">
                <div class="product-img">
                    🌿
                    <div class="product-badges">
                        @foreach($product->badges as $badge)
                            <span class="badge badge-{{ $badge }}">{{ ucfirst($badge) }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="product-body">
                    <div class="product-origin">{{ $product->origin }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-desc">{{ Str::limit($product->description, 60) }}</div>
                    @if($product->ayurvedic_properties)
                    <div style="font-size:11px;color:var(--gold);font-weight:600;letter-spacing:.5px;margin-bottom:12px;">⚖️ {{ $product->ayurvedic_properties }}</div>
                    @endif
                    <div class="product-footer">
                        <div class="product-price">Rs {{ number_format($product->price, 2) }} <span>/ {{ $product->weight }}{{ $product->weight_unit }}</span></div>
                        <button class="add-btn" onclick="event.stopPropagation(); addToCart({{ $product->id }}, '🌿')">+</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div style="margin-top:40px;">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
