@extends('frontend.layouts.app')

@section('title', 'Order Confirmation — aruma.lk')

@section('content')
<div class="section" style="padding-top:120px;">
    <div class="section-inner" style="max-width:700px;margin:0 auto;text-align:center;">
        <div style="font-size:64px;margin-bottom:16px;">✅</div>
        <h1 class="section-title">Thank You for Your Order!</h1>
        <p style="font-size:16px;color:var(--ink2);margin-bottom:8px;">Your order has been placed successfully.</p>

        <div style="background:var(--white);border:1px solid var(--bdr);padding:32px;text-align:left;margin-top:32px;">
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--bdr);">
                <span style="font-weight:600;">Order Number</span>
                <span style="color:var(--green);font-weight:700;">{{ $order->order_number }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--bdr);">
                <span style="font-weight:600;">Date</span>
                <span>{{ $order->created_at->format('F d, Y') }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--bdr);">
                <span style="font-weight:600;">Total</span>
                <span style="color:var(--green);font-weight:700;">Rs {{ number_format($order->total, 2) }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--bdr);">
                <span style="font-weight:600;">Payment Method</span>
                <span>{{ $order->payment_method_label }}</span>
            </div>
            <div style="display:flex;justify-content:space-between;padding:8px 0;">
                <span style="font-weight:600;">Status</span>
                <span style="padding:4px 12px;background:var(--gold);color:var(--white);font-size:12px;font-weight:600;border-radius:20px;">{{ ucfirst($order->status) }}</span>
            </div>
        </div>

        <p style="color:var(--ink3);font-size:14px;margin-top:24px;">
            We've sent a confirmation email to <strong>{{ $order->customer_email }}</strong>.
        </p>

        <div style="display:flex;gap:16px;justify-content:center;margin-top:32px;flex-wrap:wrap;">
            <a href="{{ route('shop') }}" class="btn-primary">Continue Shopping</a>
            <a href="{{ route('home') }}" class="btn-outline" style="color:var(--ink);border-color:var(--bdr2);">Back to Home</a>
        </div>
    </div>
</div>
@endsection
