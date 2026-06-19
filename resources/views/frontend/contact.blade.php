@extends('frontend.layouts.app')

@section('title', 'Contact — aruma.lk')

@section('content')
<div class="contact-section" style="max-width:1200px;margin:0 auto;padding:120px 5vw 80px;display:grid;grid-template-columns:1fr 1fr;gap:80px;align-items:flex-start;">
    <div class="contact-info">
        <span class="eyebrow">Get in touch</span>
        <div class="section-rule"></div>
        <h1 class="section-title">We'd love to <em>hear</em> from you.</h1>
        <p style="font-size:15px;color:var(--ink3);line-height:1.75;margin-bottom:40px;">For orders, wholesale enquiries, or just to talk about spices and Ayurveda — we're always happy to connect.</p>
        <div class="contact-detail"><div class="cd-icon">📍</div><div><div class="cd-label">Factory address</div><div class="cd-val">Awanella, Kegalle District, Sri Lanka</div></div></div>
        <div class="contact-detail"><div class="cd-icon">💬</div><div><div class="cd-label">WhatsApp</div><div class="cd-val">+94 XX XXX XXXX</div></div></div>
        <div class="contact-detail"><div class="cd-icon">📧</div><div><div class="cd-label">Email</div><div class="cd-val">hello@aruma.lk</div></div></div>
        <div class="contact-detail"><div class="cd-icon">🕐</div><div><div class="cd-label">Response time</div><div class="cd-val">Within 24 hours</div></div></div>
        <div style="margin-top:32px;">
            <p style="font-size:12px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--ink3);margin-bottom:14px;">Follow us</p>
            <div class="social-links">
                <a class="social-btn" href="#" title="Instagram">📸</a>
                <a class="social-btn" href="#" title="Facebook">📘</a>
                <a class="social-btn" href="#" title="WhatsApp">💬</a>
                <a class="social-btn" href="#" title="YouTube">▶️</a>
                <a class="social-btn" href="#" title="TikTok">🎵</a>
                <a class="social-btn" href="#" title="LinkedIn">💼</a>
            </div>
        </div>
    </div>
    <div class="contact-form-card">
        <h3 style="font-family:'Playfair Display',serif;font-size:20px;font-weight:700;color:var(--green);margin-bottom:24px;">Send us a message</h3>
        <form action="{{ route('contact.submit') }}" method="POST">
            @csrf
            <div class="form-field"><label class="form-label">Your name</label><input class="form-input" type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Nadeeka Perera" required></div>
            <div class="form-field"><label class="form-label">Email address</label><input class="form-input" type="email" name="email" value="{{ old('email') }}" placeholder="your@email.com" required></div>
            <div class="form-field"><label class="form-label">Phone / WhatsApp</label><input class="form-input" type="tel" name="phone" value="{{ old('phone') }}" placeholder="+94 XX XXX XXXX"></div>
            <div class="form-field"><label class="form-label">Message</label><textarea class="form-textarea" name="message" placeholder="Tell us how we can help..." required>{{ old('message') }}</textarea></div>
            <button type="submit" class="btn-primary" style="width:100%;justify-content:center;">Send Message →</button>
        </form>
        <p style="font-size:12px;color:var(--ink3);text-align:center;margin-top:12px;">We respond within 24 hours · Or WhatsApp us for a faster reply</p>
    </div>
</div>
@endsection
