
@extends('frontend.layouts.app')

@section('title', $product->name . ' — aruma.lk')

@section('content')
<div class="section" style="padding-top:120px;">
    <div class="section-inner">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:start;">
            <!-- Product Image -->
            <div>
                <div style="background:var(--cream);border:1px solid var(--bdr);padding:40px;display:flex;align-items:center;justify-content:center;min-height:400px;font-size:120px;">
                    🌿
                </div>
                @if($product->images->count() > 1)
                <div style="display:flex;gap:8px;margin-top:12px;">
                    @foreach($product->images as $image)
                    <div style="width:80px;height:80px;background:var(--cream);border:1px solid var(--bdr);display:flex;align-items:center;justify-content:center;font-size:30px;">
                        🌿
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Info -->
            <div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px;">
                    @foreach($product->badges as $badge)
                        <span class="badge badge-{{ $badge }}" style="padding:4px 12px;font-size:11px;">{{ ucfirst($badge) }}</span>
                    @endforeach
                </div>
                <h1 style="font-family:'Playfair Display',serif;font-size:32px;font-weight:700;color:var(--ink);margin-bottom:4px;">{{ $product->name }}</h1>
                <div style="font-size:13px;color:var(--ink3);margin-bottom:16px;">{{ $product->origin }}</div>
                <div style="font-size:28px;font-weight:700;color:var(--green);margin-bottom:20px;">
                    Rs {{ number_format($product->price, 2) }}
                    <span style="font-size:14px;font-weight:400;color:var(--ink3);">/ {{ $product->weight }}{{ $product->weight_unit }}</span>
                </div>

                @if($product->ayurvedic_properties)
                <div style="background:var(--cream);padding:16px 20px;border-left:3px solid var(--gold);margin-bottom:20px;">
                    <div style="font-size:11px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--ink3);">Ayurvedic properties</div>
                    <div style="font-size:14px;color:var(--ink);font-weight:500;">⚖️ {{ $product->ayurvedic_properties }}</div>
                </div>
                @endif

                <div style="margin-bottom:24px;">
                    <h3 style="font-size:13px;font-weight:600;color:var(--ink);margin-bottom:8px;">Description</h3>
                    <p style="font-size:14px;color:var(--ink3);line-height:1.8;">{{ $product->description }}</p>
                </div>

                <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:24px;">
                    <div style="font-size:12px;color:var(--ink3);">
                        <strong style="color:var(--ink);">Weight:</strong> {{ $product->weight }}{{ $product->weight_unit }}
                    </div>
                    <div style="font-size:12px;color:var(--ink3);">
                        <strong style="color:var(--ink);">SKU:</strong> {{ $product->sku ?? 'N/A' }}
                    </div>
                    <div style="font-size:12px;color:var(--ink3);">
                        <strong style="color:var(--ink);">Origin:</strong> {{ $product->origin }}
                    </div>
                </div>

                <div style="display:flex;gap:16px;flex-wrap:wrap;">
                    <input type="number" id="qty-input" value="1" min="1" max="10" style="width:60px;border:1.5px solid var(--bdr2);padding:11px 8px;font-family:'DM Sans',sans-serif;font-size:14px;background:var(--warm);color:var(--ink);outline:none;text-align:center;">
                    <button class="btn-primary" onclick="addToCart({{ $product->id }}, '🌿')">Add to Cart</button>
                    <button class="btn-gold" onclick="window.location.href='{{ route('checkout') }}'">Buy Now</button>
                </div>

                <div style="margin-top:24px;padding-top:24px;border-top:1px solid var(--bdr);">
                    <div style="font-size:12px;color:var(--ink3);display:flex;gap:20px;flex-wrap:wrap;">
                        <span>🚚 Free delivery above Rs 2,500</span>
                        <span>🔒 Secure checkout</span>
                        <span>✅ 100% Pure guarantee</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div style="margin-top:80px;padding-top:48px;border-top:1px solid var(--bdr);">
            <h2 class="section-title" style="font-size:24px;">You May Also Like</h2>
            <div class="products-grid" style="margin-top:24px;">
                @foreach($relatedProducts as $product)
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
                        <div class="product-footer">
                            <div class="product-price">Rs {{ number_format($product->price, 2) }} <span>/ {{ $product->weight }}{{ $product->weight_unit }}</span></div>
                            <button class="add-btn" onclick="event.stopPropagation(); addToCart({{ $product->id }}, '🌿')">+</button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
