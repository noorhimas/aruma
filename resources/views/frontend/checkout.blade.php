@extends('frontend.layouts.app')

@section('title', 'Checkout — aruma.lk')

@section('content')
<div class="section" style="padding-top:120px;">
    <div class="section-inner">
        <span class="eyebrow">Secure checkout</span>
        <h1 class="section-title">Place Your Order</h1>

        @if($errors->any())
        <div style="background:#FEE2E2;color:#991B1B;padding:12px 20px;border-radius:4px;margin-bottom:20px;">
            <ul style="list-style:none;margin:0;padding:0;">
                @foreach($errors->all() as $error)
                <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div style="display:grid;grid-template-columns:2fr 1fr;gap:40px;align-items:start;">
            <!-- Checkout Form -->
            <form action="{{ route('checkout.place') }}" method="POST">
                @csrf
                <div style="background:var(--white);border:1px solid var(--bdr);padding:32px;">
                    <h3 style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--ink);margin-bottom:16px;">Delivery Details</h3>

                    <div class="form-field">
                        <label class="form-label">Full Name *</label>
                        <input class="form-input" type="text" name="customer_name" value="{{ old('customer_name') }}" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label">Email Address *</label>
                        <input class="form-input" type="email" name="customer_email" value="{{ old('customer_email') }}" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label">Phone Number *</label>
                        <input class="form-input" type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required>
                    </div>

                    <div class="form-field">
                        <label class="form-label">Delivery Address *</label>
                        <textarea class="form-textarea" name="delivery_address" required>{{ old('delivery_address') }}</textarea>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div class="form-field">
                            <label class="form-label">City *</label>
                            <input class="form-input" type="text" name="city" value="{{ old('city') }}" required>
                        </div>
                        <div class="form-field">
                            <label class="form-label">District *</label>
                            <input class="form-input" type="text" name="district" value="{{ old('district') }}" required>
                        </div>
                    </div>

                    <div class="form-field">
                        <label class="form-label">Order Notes</label>
                        <textarea class="form-textarea" name="notes" style="min-height:80px;">{{ old('notes') }}</textarea>
                    </div>

                    <h3 style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--ink);margin:24px 0 16px;">Payment Method</h3>

                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <label style="display:flex;align-items:center;gap:10px;padding:12px 16px;border:1.5px solid var(--bdr2);cursor:pointer;">
                            <input type="radio" name="payment_method" value="payhere" checked>
                            <div>
                                <strong style="font-size:14px;">PayHere</strong>
                                <span style="font-size:12px;color:var(--ink3);display:block;">Credit / Debit Cards · Mobile Money</span>
                            </div>
                        </label>
                        <label style="display:flex;align-items:center;gap:10px;padding:12px 16px;border:1.5px solid var(--bdr2);cursor:pointer;">
                            <input type="radio" name="payment_method" value="cod">
                            <div>
                                <strong style="font-size:14px;">Cash on Delivery</strong>
                                <span style="font-size:12px;color:var(--ink3);display:block;">Pay when your order arrives</span>
                            </div>
                        </label>
                        <label style="display:flex;align-items:center;gap:10px;padding:12px 16px;border:1.5px solid var(--bdr2);cursor:pointer;">
                            <input type="radio" name="payment_method" value="bank_transfer">
                            <div>
                                <strong style="font-size:14px;">Bank Transfer</strong>
                                <span style="font-size:12px;color:var(--ink3);display:block;">Direct bank deposit</span>
                            </div>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-primary" style="width:100%;justify-content:center;margin-top:20px;padding:16px;">
                    Place Order — Rs {{ number_format($total + $delivery, 2) }}
                </button>
            </form>

            <!-- Order Summary -->
            <div style="background:var(--white);border:1px solid var(--bdr);padding:24px;position:sticky;top:100px;">
                <h3 style="font-family:'Playfair Display',serif;font-size:18px;font-weight:700;color:var(--ink);margin-bottom:16px;">Order Summary</h3>
                @foreach($items as $item)
                <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:13px;color:var(--ink2);">
                    <span>{{ $item->name }} × {{ $item->quantity }}</span>
                    <span>Rs {{ number_format($item->subtotal, 2) }}</span>
                </div>
                @endforeach
                <div style="border-top:1px solid var(--bdr);padding-top:12px;margin-top:8px;">
                    <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:14px;">
                        <span>Subtotal</span>
                        <span>Rs {{ number_format($total, 2) }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:4px 0;font-size:14px;">
                        <span>Delivery</span>
                        <span>{{ $delivery == 0 ? 'FREE ✓' : 'Rs ' . number_format($delivery, 2) }}</span>
                    </div>
                    <div style="border-top:1px solid var(--bdr);padding-top:12px;margin-top:4px;">
                        <div style="display:flex;justify-content:space-between;font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:var(--green);">
                            <span>Total</span>
                            <span>Rs {{ number_format($total + $delivery, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
