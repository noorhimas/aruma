@extends('frontend.layouts.app')

@section('title', 'aruma.lk — Pure Sri Lankan Spices, Herbs & Organics')

@section('content')
<!-- HERO -->
<section class="hero">
    <div class="hero-bg-text">ඇපේ දේ ඇපි රක්සිමු</div>
    <div class="hero-left">
        <span class="hero-eyebrow">Pure · Balanced · Sri Lankan</span>
        <h1 class="hero-title">
            The Treasure of<br>Our Soil, <em>Brought<br>Home.</em>
        </h1>
        <p class="hero-slogan">ඇපේ දේ ඇපි රක්සිමු</p>
        <p class="hero-slogan-en">What is ours, we protect</p>
        <p class="hero-desc">Pure, unadulterated Sri Lankan spices, herbs and organics — selected and balanced according to Ayurvedic principles. From our farmers. To your kitchen.</p>
        <div class="hero-btns">
            <a href="{{ route('shop') }}" class="btn-primary">Explore Products</a>
            <a href="{{ route('about') }}" class="btn-outline">Our Story</a>
        </div>
    </div>
    <div class="hero-right">
        <div class="hero-img-frame">
            <div class="hero-img-inner">
                <div class="hero-img-placeholder">🌿</div>
            </div>
        </div>
        <div class="hero-float-card hf1">
            <div class="hf-label">Ayurvedically balanced</div>
            <div class="hf-val">Every blend</div>
        </div>
        <div class="hero-float-card hf2">
            <div class="hf-label">Direct from farms</div>
            <div class="hf-val">Kandy · Matale · Kegalle</div>
        </div>
    </div>
    <div class="hero-scroll">
        <div class="scroll-line"></div>
        <span>Scroll</span>
    </div>
</section>

<!-- TRUST BAR -->
<div class="trust-bar">
    <div class="trust-item"><span class="trust-icon">🌱</span><div><strong>100% Pure</strong> — No additives or dilution</div></div>
    <div class="trust-item"><span class="trust-icon">⚖️</span><div><strong>Ayurvedic Balance</strong> — Every blend, intentional</div></div>
    <div class="trust-item"><span class="trust-icon">🇱🇰</span><div><strong>Sri Lankan Origin</strong> — Direct from local farmers</div></div>
    <div class="trust-item"><span class="trust-icon">🚚</span><div><strong>Island-wide Delivery</strong> — Fast & reliable</div></div>
</div>

<!-- CATEGORIES -->
<section class="section alt-bg">
    <div class="section-inner">
        <div class="cat-header">
            <div>
                <span class="eyebrow">Browse by category</span>
                <h2 class="section-title">What We Offer</h2>
            </div>
            <a href="{{ route('shop') }}" class="btn-dark">View All →</a>
        </div>
        <div class="cat-grid">
            @foreach($categories as $category)
            <div class="cat-card" onclick="window.location.href='{{ route('shop') }}'">
                <span class="cat-emoji">{{ $category->icon ?? '🌿' }}</span>
                <div class="cat-name">{{ $category->name }}</div>
                <div class="cat-count">{{ $category->products_count ?? 0 }}+ products</div>
                <span class="cat-arrow">Shop →</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="section">
    <div class="section-inner">
        <div class="products-header">
            <div>
                <span class="eyebrow">Hand-picked</span>
                <h2 class="section-title">Best Sellers</h2>
            </div>
        </div>
        <div class="products-grid">
            @foreach($bestsellers as $product)
            <div class="product-card">
                <div class="product-img">
                    {{ $product->emoji ?? '🌿' }}
                    <div class="product-badges">
                        @foreach($product->badges as $badge)
                            <span class="badge badge-{{ $badge }}">{{ ucfirst($badge) }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="product-body">
                    <div class="product-origin">{{ $product->origin }}</div>
                    <div class="product-name">{{ $product->name }}</div>
                    <div class="product-desc">{{ Str::limit($product->description, 80) }}</div>
                    @if($product->ayurvedic_properties)
                    <div style="font-size:11px;color:var(--gold);font-weight:600;letter-spacing:.5px;margin-bottom:12px;">⚖️ {{ $product->ayurvedic_properties }}</div>
                    @endif
                    <div class="product-footer">
                        <div class="product-price">Rs {{ number_format($product->price, 2) }} <span>/ {{ $product->weight }}{{ $product->weight_unit }}</span></div>
                        <button class="add-btn" onclick="addToCart({{ $product->id }}, '🌿')">+</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- AYURVEDA SECTION -->
<section class="ayurveda-section">
    <div class="ayurveda-inner">
        <div class="ayurveda-visual">
            <div class="ayurveda-circle">
                <div class="ayurveda-circle-inner">🌿</div>
            </div>
            <div class="doshas doshas-right">
                <div class="dosha-pill"><strong>Vata</strong><span>Air · Space</span></div>
                <div class="dosha-pill"><strong>Pitta</strong><span>Fire · Water</span></div>
                <div class="dosha-pill"><strong>Kapha</strong><span>Earth · Water</span></div>
            </div>
        </div>
        <div class="ayurveda-text">
            <span class="eyebrow">Rooted in Ayurveda</span>
            <div class="section-rule"></div>
            <h2 class="section-title">Spices that <em>Balance</em> the Body</h2>
            <p class="section-body">For centuries, Sri Lankan spices were chosen not just for flavour, but for their effect on the body. Dravyaguna — the Ayurvedic science of plants and their properties — guided every kitchen. Our blends restore that intention: every combination is designed with balance in mind, not just taste.</p>
            <div class="balance-grid">
                <div class="balance-item">
                    <div class="bi-title">Warming blends</div>
                    <div class="bi-desc">Pepper, ginger & cinnamon — stimulates digestion and circulation</div>
                </div>
                <div class="balance-item">
                    <div class="bi-title">Cooling herbs</div>
                    <div class="bi-desc">Moringa, coriander & curry leaf — calms Pitta, reduces inflammation</div>
                </div>
                <div class="balance-item">
                    <div class="bi-title">Grounding spices</div>
                    <div class="bi-desc">Turmeric & cardamom — anchors Vata, supports immunity</div>
                </div>
                <div class="balance-item">
                    <div class="bi-title">Light & cleansing</div>
                    <div class="bi-desc">Cumin & fennel — counters heaviness, balances Kapha</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR STORY -->
<section class="story-section">
    <div class="story-inner">
        <div class="story-left">
            <span class="story-eyebrow">Our Story</span>
            <h2 class="story-title">A <em>Treasure</em><br>Brought Home</h2>
            <p class="story-text">"Aruma" means treasure — in Sinhala and Tamil alike, just as the world once called this island Serendip, paradise. We bring that treasure home: pure, unadulterated Sri Lankan spices, herbs, and organics, sourced directly from our farmers and balanced according to Ayurvedic principles.</p>
            <p class="story-text">Sri Lankans don't always value what they have. We started aruma to change that — starting with what's on your plate.</p>
            <p class="story-slogan">ඇපේ දේ ඇපි රක්සිමු</p>
            <p class="story-slogan-en">What is ours, we protect</p>
            <a href="{{ route('about') }}" class="btn-outline">Read Full Story →</a>
        </div>
        <div class="story-right">
            <div class="name-etymology">
                <div class="ety-word">aru<b>ma</b></div>
                <div class="ety-meaning">In both Sinhala and Tamil, <em>aruma</em> carries the sense of something rare, precious — a treasure. This island was called Serendip, paradise, for exactly what grows in its soil. We took that word back, not to export it, but to bring it home — into every Sri Lankan kitchen where it belongs.</div>
            </div>
            <div class="story-stats">
                <div class="story-stat"><div class="ss-num">50+</div><div class="ss-label">Partner farms</div></div>
                <div class="story-stat"><div class="ss-num">100+</div><div class="ss-label">Products</div></div>
                <div class="story-stat"><div class="ss-num">3</div><div class="ss-label">Provinces sourced</div></div>
                <div class="story-stat"><div class="ss-num">0</div><div class="ss-label">Additives. Ever.</div></div>
            </div>
        </div>
    </div>
</section>

<!-- WHY ARUMA -->
<section class="section alt-bg">
    <div class="section-inner">
        <span class="eyebrow">Why aruma</span>
        <h2 class="section-title">Our Promise</h2>
        <div class="why-grid">
            <div class="why-card">
                <span class="why-icon">🌱</span>
                <div class="why-title">Farm to Kitchen</div>
                <p class="why-text">We work directly with farmers in Kandy, Matale, and Kegalle. No middlemen. No unknown supply chain. Every spice traceable to its source.</p>
            </div>
            <div class="why-card">
                <span class="why-icon">⚖️</span>
                <div class="why-title">Ayurvedic Balance</div>
                <p class="why-text">Every blend is built on Dravyaguna principles — the ancient science of how spices act on the body. Not wellness marketing. Real intention.</p>
            </div>
            <div class="why-card">
                <span class="why-icon">🔬</span>
                <div class="why-title">Zero Adulteration</div>
                <p class="why-text">No fillers, no colour, no artificial preservation. Every batch tested. What's on the label is exactly what's inside — nothing more, nothing less.</p>
            </div>
            <div class="why-card">
                <span class="why-icon">🤝</span>
                <div class="why-title">Fair to Farmers</div>
                <p class="why-text">We pay fair prices and give farmers recognition they deserve. Their name, their land, their craft — visible on every pack we sell.</p>
            </div>
        </div>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="section testimonials-section">
    <div class="section-inner">
        <span class="eyebrow" style="color:var(--gold);">Customer stories</span>
        <h2 class="section-title" style="color:var(--cream);">What People Say</h2>
        <div class="testimonials-grid">
            @foreach($testimonials as $testimonial)
            <div class="testi-card">
                <div class="testi-stars">
                    @for($i=0; $i<$testimonial->rating; $i++)
                        <span class="star">★</span>
                    @endfor
                </div>
                <p class="testi-text">{{ $testimonial->text }}</p>
                <div class="testi-author">
                    <div class="testi-avatar">{{ substr($testimonial->name, 0, 1) }}</div>
                    <div>
                        <div class="testi-name">{{ $testimonial->name }}</div>
                        <div class="testi-loc">{{ $testimonial->location }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="newsletter-section">
    <div class="newsletter-inner">
        <span class="eyebrow" style="text-align:center;display:block;">Stay connected</span>
        <h2 class="section-title" style="text-align:center;">Harvest Updates</h2>
        <p>Be the first to know about new arrivals, seasonal specials, Ayurvedic tips, and farm stories from across the island.</p>
        <form class="email-form" action="#" method="POST">
            @csrf
            <input type="email" placeholder="your@email.com" required>
            <button type="submit">Subscribe</button>
        </form>
        <div class="payment-icons">
            <div class="pay-icon"><div class="pay-dot pd-green"></div>PayHere</div>
            <div class="pay-icon"><div class="pay-dot pd-gold"></div>Cash on Delivery</div>
            <div class="pay-icon"><div class="pay-dot pd-blue"></div>Bank Transfer</div>
            <div class="pay-icon">🚚 Free delivery above Rs 2,500</div>
        </div>
    </div>
</section>
@endsection
