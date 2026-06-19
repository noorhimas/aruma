@extends('frontend.layouts.app')

@section('title', 'Cart — aruma.lk')

@section('content')
<div class="section" style="padding-top:120px;">
    <div class="section-inner">
        <span class="eyebrow">Your cart</span>
        <h1 class="section-title">Shopping Cart</h1>

        @if(session('error'))
        <div style="background:#FEE2E2;color:#991B1B;padding:12px 20px;border-radius:4px;margin-bottom:20px;">{{ session('error') }}</div>
        @endif

        @if(empty($items))
        <div style="text-align:center;padding:60px 20px;background:var(--white);border:1px solid var(--bdr);">
            <div style="font-size:64px;margin-bottom:16px;">🛒</div>
            <h2 style="font-family:'Playfair Display',serif;font-size:24px;color:var(--ink);margin-bottom:8px;">Your cart is empty</h2>
            <p style="color:var(--ink3);margin-bottom:24px;">Start exploring our pure Sri Lankan spices.</p>
            <a href="{{ route('shop') }}" class="btn-primary">Continue Shopping</a>
        </div>
        @else
        <div style="display:grid;grid-template-columns:2fr 1fr;gap:40px;align-items:start;">
            <!-- Cart Items -->
            <div>
                @foreach($items as $item)
                <div style="display:flex;gap:16px;padding:16px 0;border-bottom:1px solid var(--bdr);">
                    <div style="width:80px;height:80px;background:var(--cream);display:flex;align-items:center;justify-content:center;font-size:32px;flex-shrink:0;">
                        {{ $item->emoji }}
                    </div>
                    <div style="flex:1;">
                        <h3 style="font-family:'Playfair Display',serif;font-size:16px;font-weight:700;color:var(--ink);">{{ $item->name }}</h3>
                        <div style="font-size:14px;color:var(--green);font-weight:600;">Rs {{ number_format($item->price, 2) }}</div>
                        <div style="display:flex;align-items:center;gap:12px;margin-top:8px;">
                            <form action="{{ route('cart.update') }}" method="POST" style="display:flex;align-items:center;gap:8px;">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                <button type="button" class="qty-btn" onclick="updateQty({{ $item->id }}, {{ $item->quantity - 1 }})">−</button>
                                <span class="qty-num" style="min-width:24px;text-align:center;">{{ $item->quantity }}</span>
                                <button type="button" class="qty-btn" onclick="updateQty({{ $item->id }}, {{ $item->quantity + 1 }})">+</button>
                            </form>
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="product_id" value="{{ $item->id }}">
                                <button type="submit" style="background:none;border:none;color:var(--ink3);font-size:14px;cursor:pointer;">✕</button>
                            </form>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:16px;font-weight:600;color:var(--ink);">Rs {{ number_format($item->subtotal, 2) }}</div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div style="background:var(--white);border:1px solid var(--bdr);padding:24px;position:sticky;top:100px;">
                <h3 style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--ink);margin-bottom:16px;">Order Summary</h3>
                <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:14px;color:var(--ink2);">
                    <span>Subtotal</span>
                    <span>Rs {{ number_format($total, 2) }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:8px 0;font-size:14px;color:var(--ink2);">
                    <span>Delivery</span>
                    <span>{{ $delivery == 0 ? 'FREE ✓' : 'Rs ' . number_format($delivery, 2) }}</span>
                </div>
                <div style="border-top:1px solid var(--bdr);padding-top:12px;margin-top:8px;">
                    <div style="display:flex;justify-content:space-between;font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:var(--green);">
                        <span>Total</span>
                        <span>Rs {{ number_format($total + $delivery, 2) }}</span>
                    </div>
                </div>
                <a href="{{ route('checkout') }}" class="btn-primary" style="width:100%;justify-content:center;margin-top:20px;">
                    Proceed to Checkout →
                </a>
                <div style="display:flex;justify-content:center;gap:12px;margin-top:12px;flex-wrap:wrap;">
                    <span style="font-size:11px;color:var(--ink3);padding:4px 8px;border:1px solid var(--bdr);">PayHere</span>
                    <span style="font-size:11px;color:var(--ink3);padding:4px 8px;border:1px solid var(--bdr);">Cash on Delivery</span>
                    <span style="font-size:11px;color:var(--ink3);padding:4px 8px;border:1px solid var(--bdr);">Bank Transfer</span>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
function updateQty(productId, newQty) {
    if (newQty < 1) {
        // Remove item
        fetch('{{ route("cart.remove") }}', {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ product_id: productId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                window.location.reload();
            }
        })
        .catch(() => {});
        return;
    }

    fetch('{{ route("cart.update") }}', {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ product_id: productId, quantity: newQty })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        }
    })
    .catch(() => {});
}
</script>
@endpush
@endsection
