@extends('frontend.layouts.app')

@section('title', 'About Us — aruma.lk')

@section('content')
<div class="about-hero">
    <div class="about-hero-inner">
        <span class="story-eyebrow">Who we are</span>
        <h1 class="story-title">A <em>Treasure</em>,<br>Reclaimed.</h1>
        <p style="font-size:16px;color:rgba(247,241,227,.7);line-height:1.75;max-width:560px;margin-top:16px;">"Aruma" means treasure — in Sinhala and Tamil alike, just as the world once called this island Serendip, paradise. We bring that treasure home: into every Sri Lankan kitchen where it belongs.</p>
    </div>
</div>
<div class="about-mission" style="padding:80px 5vw;">
    <div style="max-width:1200px;margin:0 auto;">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:flex-start;margin-bottom:60px;">
            <div>
                <span class="eyebrow">The name</span>
                <div class="section-rule"></div>
                <h2 class="section-title" style="font-size:clamp(22px,3vw,34px);">Why <em>aruma?</em></h2>
                <p class="section-body" style="font-size:15px;">In both Sinhala and Tamil, "aruma" carries the sense of something rare, precious — a treasure. This island was called Serendip, paradise, for exactly what grows in its soil. We took that word back — not as a label for something exotic to export, but as a reminder of what's sitting in our own soil, waiting to be brought home, into our own households, where it belongs.</p>
            </div>
            <div>
                <span class="eyebrow">The problem we solve</span>
                <div class="section-rule"></div>
                <h2 class="section-title" style="font-size:clamp(22px,3vw,34px);">Sri Lanka doesn't value what it <em>has.</em></h2>
                <p class="section-body" style="font-size:15px;">Today, most spice blends on Sri Lankan shelves have been diluted, processed, and often imported back to us. The link between what we cook and how it affects us — the Ayurvedic intention behind every spice — has quietly disappeared. aruma exists to restore that link.</p>
            </div>
        </div>
        <div class="mission-card">
            <p class="mission-text">We source, process, and deliver pure, unadulterated Sri Lankan spices, herbs, and organics — selected and balanced using Ayurvedic principles — directly from our farmers to your kitchen, so every Sri Lankan household can cook the way this island's wisdom always intended.</p>
        </div>
        <span class="eyebrow" style="margin-top:48px;display:block;">Our brand pillars</span>
        <h2 class="section-title">What aruma Stands On</h2>
        <div class="pillars-grid">
            <div class="pillar-card"><span class="pillar-icon">💎</span><div class="pillar-name">A treasure, not exotic</div><p class="pillar-desc">"Aruma" means rare and precious — reclaimed for our own homes first.</p></div>
            <div class="pillar-card"><span class="pillar-icon">⚖️</span><div class="pillar-name">Ayurvedic balance</div><p class="pillar-desc">Grounded in Dravyaguna — the science of how spices act on the body.</p></div>
            <div class="pillar-card"><span class="pillar-icon">🌱</span><div class="pillar-name">Purity</div><p class="pillar-desc">No additives, no dilution. Spices and herbs as they were meant to be.</p></div>
            <div class="pillar-card"><span class="pillar-icon">🤝</span><div class="pillar-name">Fair to farmers</div><p class="pillar-desc">Direct sourcing from Kandy, Matale, Kegalle — fair prices, real recognition.</p></div>
        </div>
    </div>
</div>
@endsection
