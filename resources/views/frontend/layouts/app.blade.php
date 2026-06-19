<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'aruma.lk — Pure Sri Lankan Spices, Herbs & Organics')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=DM+Sans:wght@300;400;500;600&family=Noto+Sans+Sinhala:wght@400;600&display=swap" rel="stylesheet">
    <style>
        /* ── TOKENS ───────────────────────────────── */
        :root{
        --ink:#1A1A0E;
        --ink2:#3C3A2E;
        --ink3:#7A7868;
        --green:#2D5016;
        --green2:#4A7C28;
        --gold:#C8922A;
        --gold2:#E8B84B;
        --sage:#A8C97A;
        --cream:#F7F1E3;
        --warm:#FDFAF4;
        --white:#FFFFFF;
        --bdr:rgba(26,26,14,0.10);
        --bdr2:rgba(26,26,14,0.18);
        --r:0px;
        --fs:13px;
        }
        /* ── RESET ───────────────────────────────── */
        *,*::before,*::after{margin:0;padding:0;box-sizing:border-box;}
        html{scroll-behavior:smooth;}
        body{font-family:'DM Sans',sans-serif;background:var(--warm);color:var(--ink);overflow-x:hidden;font-size:16px;line-height:1.6;}
        img{display:block;max-width:100%;}
        a{color:inherit;text-decoration:none;}
        button{cursor:pointer;font-family:'DM Sans',sans-serif;}

        /* ── PAGE SYSTEM ─────────────────────────── */
        .page{display:none;min-height:100vh;}
        .page.active{display:block;}

        /* ── NAV ─────────────────────────────────── */
        nav{
        position:fixed;top:0;left:0;right:0;z-index:1000;
        padding:0 5vw;height:60px;
        display:flex;align-items:center;justify-content:space-between;
        background:transparent;
        transition:background .3s,box-shadow .3s,border-bottom .3s;
        }
        nav.solid{
        background:rgba(253,250,244,0.97);
        backdrop-filter:blur(12px);
        box-shadow:0 1px 0 var(--bdr);
        }
        .nav-logo{
        font-family:'Playfair Display',serif;
        font-size:22px;font-weight:700;
        color:var(--white);letter-spacing:-.5px;
        transition:color .3s;
        }
        nav.solid .nav-logo{color:var(--green);}
        .nav-logo b{color:var(--gold);}
        .nav-links{display:flex;align-items:center;gap:36px;list-style:none;}
        .nav-links a{
        font-size:13px;font-weight:500;letter-spacing:.6px;
        text-transform:uppercase;color:rgba(255,255,255,.85);
        transition:color .2s;
        }
        nav.solid .nav-links a{color:var(--ink2);}
        .nav-links a:hover{color:var(--gold)!important;}
        .nav-links a.active-link{color:var(--gold)!important;}
        .nav-right{display:flex;align-items:center;gap:12px;}
        .cart-btn{
        position:relative;background:none;border:none;
        color:rgba(255,255,255,.85);font-size:20px;
        transition:color .3s;
        }
        nav.solid .cart-btn{color:var(--ink);}
        .cart-count{
        position:absolute;top:-4px;right:-6px;
        width:16px;height:16px;border-radius:50%;
        background:var(--gold);color:var(--white);
        font-size:9px;font-weight:700;
        display:flex;align-items:center;justify-content:center;
        }
        .nav-cta{
        background:var(--gold);color:var(--white);
        border:none;padding:8px 18px;
        font-size:12px;font-weight:600;letter-spacing:.5px;
        text-transform:uppercase;
        transition:background .2s;
        }
        .nav-cta:hover{background:var(--green);}
        .hamburger{
        display:none;background:none;border:none;
        flex-direction:column;gap:5px;padding:4px;
        }
        .hamburger span{
        display:block;width:22px;height:2px;
        background:var(--white);transition:background .3s;
        }
        nav.solid .hamburger span{background:var(--ink);}
        .mobile-menu{
        display:none;position:fixed;top:60px;left:0;right:0;
        background:var(--warm);border-top:1px solid var(--bdr);
        padding:1.5rem 5vw;z-index:999;
        flex-direction:column;gap:16px;
        }
        .mobile-menu.open{display:flex;}
        .mobile-menu a{
        font-size:15px;font-weight:500;color:var(--ink2);
        padding:8px 0;border-bottom:1px solid var(--bdr);
        }

        /* ── BUTTONS ─────────────────────────────── */
        .btn-primary{
        background:var(--green);color:var(--cream);
        border:2px solid var(--green);
        padding:13px 28px;font-size:13px;font-weight:600;
        letter-spacing:.5px;text-transform:uppercase;
        display:inline-flex;align-items:center;gap:8px;
        transition:all .2s;
        }
        .btn-primary:hover{background:transparent;color:var(--green);}
        .btn-outline{
        background:transparent;color:var(--cream);
        border:1.5px solid rgba(255,255,255,.5);
        padding:13px 28px;font-size:13px;font-weight:600;
        letter-spacing:.5px;text-transform:uppercase;
        display:inline-flex;align-items:center;gap:8px;
        transition:all .2s;
        }
        .btn-outline:hover{border-color:var(--cream);background:rgba(255,255,255,.08);}
        .btn-dark{
        background:var(--ink);color:var(--cream);
        border:2px solid var(--ink);
        padding:12px 24px;font-size:13px;font-weight:600;
        letter-spacing:.5px;text-transform:uppercase;
        transition:all .2s;
        }
        .btn-dark:hover{background:var(--green);border-color:var(--green);}
        .btn-gold{
        background:var(--gold);color:var(--white);
        border:2px solid var(--gold);
        padding:13px 28px;font-size:13px;font-weight:600;
        letter-spacing:.5px;text-transform:uppercase;
        transition:all .2s;
        }
        .btn-gold:hover{background:transparent;color:var(--gold);}

        /* ── SECTION LABELS ──────────────────────── */
        .eyebrow{
        font-size:11px;font-weight:600;letter-spacing:2.5px;
        text-transform:uppercase;color:var(--gold);
        display:block;margin-bottom:12px;
        }
        .section-title{
        font-family:'Playfair Display',serif;
        font-size:clamp(28px,4vw,44px);
        font-weight:700;color:var(--green);
        line-height:1.15;margin-bottom:16px;
        }
        .section-title em{font-style:italic;color:var(--gold);}
        .section-body{
        font-size:16px;color:var(--ink2);
        line-height:1.75;max-width:580px;
        }
        .section-rule{
        width:40px;height:2px;background:var(--gold);
        margin-bottom:24px;
        }

        /* ── HERO ─────────────────────────────────── */
        .hero{
        min-height:100vh;
        background:var(--green);
        display:grid;grid-template-columns:1fr 1fr;
        align-items:center;
        padding:100px 5vw 60px;
        gap:60px;
        position:relative;overflow:hidden;
        }
        .hero-bg-text{
        position:absolute;
        font-family:'Noto Sans Sinhala',sans-serif;
        font-size:clamp(80px,14vw,200px);
        font-weight:600;
        color:rgba(255,255,255,0.04);
        white-space:nowrap;
        line-height:1;
        top:50%;left:50%;
        transform:translate(-50%,-50%);
        pointer-events:none;
        user-select:none;
        letter-spacing:4px;
        width:100%;text-align:center;
        }
        .hero-left{}
        .hero-eyebrow{
        font-size:11px;font-weight:600;letter-spacing:3px;
        text-transform:uppercase;color:var(--sage);
        display:block;margin-bottom:20px;
        }
        .hero-title{
        font-family:'Playfair Display',serif;
        font-size:clamp(38px,5.5vw,68px);
        font-weight:700;color:var(--cream);
        line-height:1.08;margin-bottom:16px;
        }
        .hero-title em{
        font-style:italic;color:var(--gold);
        display:block;
        }
        .hero-slogan{
        font-family:'Noto Sans Sinhala',sans-serif;
        font-size:16px;color:rgba(247,241,227,.55);
        margin-bottom:6px;letter-spacing:.5px;
        }
        .hero-slogan-en{
        font-size:13px;color:rgba(247,241,227,.35);
        letter-spacing:1.5px;text-transform:uppercase;
        margin-bottom:32px;font-style:italic;
        }
        .hero-desc{
        font-size:16px;color:rgba(247,241,227,.75);
        line-height:1.75;max-width:460px;margin-bottom:36px;
        }
        .hero-btns{display:flex;gap:14px;flex-wrap:wrap;}
        .hero-right{position:relative;}
        .hero-img-frame{
        width:100%;padding-bottom:110%;
        position:relative;overflow:hidden;
        }
        .hero-img-inner{
        position:absolute;inset:0;
        background:linear-gradient(145deg,rgba(74,124,40,.25),rgba(45,80,22,.6));
        display:flex;align-items:center;justify-content:center;
        border:1px solid rgba(255,255,255,.08);
        }
        .hero-img-placeholder{
        font-size:120px;opacity:.6;
        }
        .hero-float-card{
        position:absolute;
        background:rgba(253,250,244,.95);
        backdrop-filter:blur(8px);
        padding:12px 16px;
        border-left:3px solid var(--gold);
        }
        .hf1{bottom:-20px;right:-20px;}
        .hf2{top:30px;left:-24px;}
        .hf-label{font-size:10px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--ink3);margin-bottom:3px;}
        .hf-val{font-size:15px;font-weight:700;color:var(--green);}
        .hero-scroll{
        position:absolute;bottom:32px;left:50%;transform:translateX(-50%);
        display:flex;flex-direction:column;align-items:center;gap:8px;
        color:rgba(247,241,227,.4);font-size:11px;letter-spacing:2px;
        text-transform:uppercase;
        }
        .scroll-line{
        width:1px;height:40px;background:rgba(247,241,227,.2);
        animation:scrollpulse 2s ease-in-out infinite;
        }
        @keyframes scrollpulse{0%,100%{opacity:.2;}50%{opacity:.8;}}

        /* ── TRUST BAR ───────────────────────────── */
        .trust-bar{
        background:var(--ink);
        padding:20px 5vw;
        display:flex;align-items:center;
        justify-content:space-between;
        gap:20px;flex-wrap:wrap;
        }
        .trust-item{
        display:flex;align-items:center;gap:10px;
        font-size:13px;color:rgba(247,241,227,.7);
        }
        .trust-icon{font-size:18px;}
        .trust-item strong{color:var(--cream);font-weight:600;}

        /* ── GENERIC SECTION ─────────────────────── */
        .section{padding:96px 5vw;}
        .section-inner{max-width:1200px;margin:0 auto;}
        .section.alt-bg{background:var(--cream);}
        .section.dark-bg{background:var(--ink);}

        /* ── CATEGORIES ──────────────────────────── */
        .cat-header{
        display:grid;grid-template-columns:1fr auto;
        align-items:flex-end;margin-bottom:48px;
        border-bottom:1px solid var(--bdr);padding-bottom:24px;
        }
        .cat-grid{
        display:grid;
        grid-template-columns:repeat(5,1fr);
        gap:2px;
        }
        .cat-card{
        background:var(--white);
        padding:32px 20px 28px;
        text-align:center;
        border:1px solid var(--bdr);
        transition:all .25s;
        cursor:pointer;
        position:relative;overflow:hidden;
        }
        .cat-card::after{
        content:'';position:absolute;bottom:0;left:0;right:0;height:3px;
        background:var(--green);transform:scaleX(0);transition:transform .25s;
        }
        .cat-card:hover{background:var(--warm);transform:translateY(-4px);box-shadow:0 12px 40px rgba(26,26,14,.08);}
        .cat-card:hover::after{transform:scaleX(1);}
        .cat-emoji{font-size:40px;margin-bottom:16px;display:block;}
        .cat-name{
        font-family:'Playfair Display',serif;
        font-size:15px;font-weight:700;color:var(--ink);
        margin-bottom:4px;
        }
        .cat-count{font-size:12px;color:var(--ink3);}
        .cat-arrow{
        display:block;margin-top:14px;font-size:11px;
        font-weight:600;letter-spacing:1.5px;
        text-transform:uppercase;color:var(--gold);
        opacity:0;transition:opacity .2s;
        }
        .cat-card:hover .cat-arrow{opacity:1;}

        /* ── PRODUCTS ────────────────────────────── */
        .products-header{
        display:flex;align-items:flex-end;justify-content:space-between;
        margin-bottom:48px;flex-wrap:wrap;gap:16px;
        }
        .filter-tabs{display:flex;gap:0;border:1px solid var(--bdr);}
        .filter-tab{
        padding:8px 18px;font-size:12px;font-weight:600;
        letter-spacing:.5px;text-transform:uppercase;
        border:none;background:none;color:var(--ink3);
        border-right:1px solid var(--bdr);transition:all .15s;cursor:pointer;
        }
        .filter-tab:last-child{border-right:none;}
        .filter-tab.active,.filter-tab:hover{background:var(--green);color:var(--cream);}
        .products-grid{
        display:grid;
        grid-template-columns:repeat(4,1fr);
        gap:2px;
        }
        .product-card{
        background:var(--white);
        border:1px solid var(--bdr);
        transition:all .25s;
        cursor:pointer;
        position:relative;
        }
        .product-card:hover{box-shadow:0 16px 48px rgba(26,26,14,.1);z-index:1;}
        .product-img{
        height:220px;
        background:var(--cream);
        display:flex;align-items:center;justify-content:center;
        font-size:72px;
        position:relative;overflow:hidden;
        }
        .product-badges{
        position:absolute;top:12px;left:12px;
        display:flex;flex-direction:column;gap:5px;
        }
        .badge{
        font-size:10px;font-weight:700;letter-spacing:.8px;
        text-transform:uppercase;padding:3px 9px;
        display:inline-block;
        }
        .badge-organic{background:var(--green);color:var(--cream);}
        .badge-new{background:var(--gold);color:var(--white);}
        .badge-best{background:var(--ink);color:var(--cream);}
        .badge-aya{background:var(--sage);color:var(--green);}
        .product-body{padding:18px 20px 20px;}
        .product-origin{
        font-size:11px;font-weight:600;letter-spacing:1.5px;
        text-transform:uppercase;color:var(--ink3);margin-bottom:6px;
        }
        .product-name{
        font-family:'Playfair Display',serif;
        font-size:17px;font-weight:700;color:var(--ink);
        margin-bottom:6px;line-height:1.3;
        }
        .product-desc{
        font-size:13px;color:var(--ink3);
        line-height:1.6;margin-bottom:16px;
        }
        .product-footer{
        display:flex;align-items:center;
        justify-content:space-between;
        padding-top:14px;
        border-top:1px solid var(--bdr);
        }
        .product-price{
        font-size:20px;font-weight:700;color:var(--green);
        font-family:'DM Sans',sans-serif;
        }
        .product-price span{font-size:12px;color:var(--ink3);font-weight:400;margin-left:2px;}
        .add-btn{
        width:36px;height:36px;background:var(--green);
        border:none;color:var(--white);
        font-size:20px;
        display:flex;align-items:center;justify-content:center;
        transition:all .2s;
        }
        .add-btn:hover{background:var(--gold);}

        /* ── AYURVEDA SECTION ────────────────────── */
        .ayurveda-section{
        background:var(--warm);
        padding:96px 5vw;
        }
        .ayurveda-inner{
        max-width:1200px;margin:0 auto;
        display:grid;grid-template-columns:1fr 1fr;gap:80px;
        align-items:center;
        }
        .ayurveda-visual{
        position:relative;
        }
        .ayurveda-circle{
        width:100%;padding-bottom:100%;
        border-radius:50%;
        background:linear-gradient(135deg,var(--green-bg,#EAF3DE),var(--sage));
        position:relative;overflow:hidden;
        border:1px solid var(--bdr);
        }
        .ayurveda-circle-inner{
        position:absolute;inset:0;
        display:flex;align-items:center;justify-content:center;
        font-size:80px;
        }
        .doshas{
        position:absolute;
        display:flex;flex-direction:column;gap:8px;
        }
        .doshas-right{right:-20px;top:50%;transform:translateY(-50%);}
        .doshas-left{left:-20px;top:50%;transform:translateY(-50%);}
        .dosha-pill{
        background:var(--white);border:1px solid var(--bdr);
        padding:8px 14px;font-size:12px;
        white-space:nowrap;
        }
        .dosha-pill strong{font-weight:600;color:var(--green);display:block;}
        .dosha-pill span{font-size:11px;color:var(--ink3);}
        .ayurveda-text .section-title{font-size:clamp(24px,3vw,38px);}
        .balance-grid{
        display:grid;grid-template-columns:1fr 1fr;gap:12px;
        margin-top:28px;
        }
        .balance-item{
        background:var(--white);border:1px solid var(--bdr);
        padding:14px 16px;
        border-left:3px solid var(--green);
        }
        .bi-title{font-size:13px;font-weight:600;color:var(--ink);margin-bottom:3px;}
        .bi-desc{font-size:12px;color:var(--ink3);line-height:1.5;}

        /* ── STORY SECTION ───────────────────────── */
        .story-section{
        padding:96px 5vw;
        background:var(--green);
        position:relative;overflow:hidden;
        }
        .story-section::before{
        content:'aruma';
        position:absolute;right:-40px;top:50%;transform:translateY(-50%);
        font-family:'Playfair Display',serif;
        font-size:240px;font-weight:700;
        color:rgba(255,255,255,.03);
        pointer-events:none;
        }
        .story-inner{
        max-width:1200px;margin:0 auto;
        display:grid;grid-template-columns:1fr 1fr;
        gap:80px;align-items:center;
        }
        .story-left{}
        .story-eyebrow{
        font-size:11px;font-weight:600;letter-spacing:3px;
        text-transform:uppercase;color:var(--sage);
        display:block;margin-bottom:16px;
        }
        .story-title{
        font-family:'Playfair Display',serif;
        font-size:clamp(28px,4vw,46px);
        font-weight:700;color:var(--cream);
        line-height:1.12;margin-bottom:20px;
        }
        .story-title em{font-style:italic;color:var(--gold);}
        .story-text{
        font-size:15px;color:rgba(247,241,227,.75);
        line-height:1.8;margin-bottom:20px;
        }
        .story-slogan{
        font-family:'Noto Sans Sinhala',sans-serif;
        font-size:20px;color:var(--gold2);
        margin-bottom:6px;
        }
        .story-slogan-en{
        font-size:12px;color:rgba(247,241,227,.4);
        letter-spacing:2px;text-transform:uppercase;
        margin-bottom:28px;font-style:italic;
        }
        .story-right{}
        .name-etymology{
        background:rgba(255,255,255,.05);
        border:1px solid rgba(255,255,255,.08);
        padding:24px 28px;margin-bottom:20px;
        }
        .ety-word{
        font-family:'Playfair Display',serif;
        font-size:42px;font-weight:700;
        color:var(--cream);margin-bottom:8px;
        letter-spacing:-1px;
        }
        .ety-word b{color:var(--gold);}
        .ety-meaning{
        font-size:13px;color:rgba(247,241,227,.6);
        line-height:1.7;
        }
        .story-stats{
        display:grid;grid-template-columns:1fr 1fr;gap:2px;
        }
        .story-stat{
        background:rgba(255,255,255,.04);
        border:1px solid rgba(255,255,255,.07);
        padding:20px 20px;
        }
        .ss-num{
        font-family:'Playfair Display',serif;
        font-size:36px;font-weight:700;
        color:var(--gold2);margin-bottom:4px;
        }
        .ss-label{font-size:12px;color:rgba(247,241,227,.5);}

        /* ── WHY US ──────────────────────────────── */
        .why-grid{
        display:grid;grid-template-columns:repeat(4,1fr);
        gap:2px;margin-top:48px;
        }
        .why-card{
        background:var(--white);
        border:1px solid var(--bdr);
        padding:28px 24px;
        transition:all .25s;
        }
        .why-card:hover{background:var(--green);transform:translateY(-4px);box-shadow:0 16px 40px rgba(45,80,22,.2);}
        .why-icon{
        font-size:32px;margin-bottom:16px;display:block;
        transition:transform .25s;
        }
        .why-card:hover .why-icon{transform:scale(1.1);}
        .why-title{
        font-family:'Playfair Display',serif;
        font-size:16px;font-weight:700;color:var(--ink);
        margin-bottom:8px;transition:color .25s;
        }
        .why-card:hover .why-title{color:var(--cream);}
        .why-text{font-size:13px;color:var(--ink3);line-height:1.65;transition:color .25s;}
        .why-card:hover .why-text{color:rgba(247,241,227,.7);}

        /* ── GIFT PACKS ──────────────────────────── */
        .gift-section{background:var(--cream);}
        .gift-grid{
        display:grid;grid-template-columns:repeat(3,1fr);
        gap:2px;margin-top:48px;
        }
        .gift-card{
        background:var(--white);
        border:1px solid var(--bdr);
        overflow:hidden;
        position:relative;
        transition:all .25s;
        }
        .gift-card:hover{box-shadow:0 20px 60px rgba(26,26,14,.12);}
        .gift-card.featured{border-color:var(--gold);border-width:2px;}
        .gift-card-badge{
        position:absolute;top:16px;right:16px;
        background:var(--gold);color:var(--white);
        font-size:10px;font-weight:700;letter-spacing:1px;
        text-transform:uppercase;padding:4px 10px;
        }
        .gift-img{
        height:200px;
        background:linear-gradient(135deg,var(--cream),#E8DFC8);
        display:flex;align-items:center;justify-content:center;
        font-size:72px;
        }
        .gift-body{padding:24px;}
        .gift-name{
        font-family:'Playfair Display',serif;
        font-size:20px;font-weight:700;color:var(--ink);
        margin-bottom:4px;
        }
        .gift-desc{font-size:13px;color:var(--ink3);line-height:1.6;margin-bottom:16px;}
        .gift-includes{display:flex;flex-direction:column;gap:5px;margin-bottom:20px;}
        .gi{
        font-size:12px;color:var(--ink2);
        display:flex;align-items:center;gap:8px;
        }
        .gi::before{content:'—';color:var(--gold);font-weight:700;}
        .gift-footer{
        display:flex;align-items:center;justify-content:space-between;
        padding-top:16px;border-top:1px solid var(--bdr);
        }
        .gift-price{
        font-size:24px;font-weight:700;color:var(--green);
        }

        /* ── TESTIMONIALS ────────────────────────── */
        .testimonials-section{background:var(--ink);}
        .testimonials-grid{
        display:grid;grid-template-columns:repeat(3,1fr);
        gap:2px;margin-top:48px;
        }
        .testi-card{
        background:rgba(255,255,255,.04);
        border:1px solid rgba(255,255,255,.07);
        padding:28px 26px;
        }
        .testi-stars{
        display:flex;gap:3px;margin-bottom:14px;
        }
        .star{font-size:14px;color:var(--gold);}
        .testi-text{
        font-family:'Playfair Display',serif;
        font-style:italic;
        font-size:15px;color:rgba(247,241,227,.85);
        line-height:1.7;margin-bottom:20px;
        }
        .testi-author{
        display:flex;align-items:center;gap:12px;
        }
        .testi-avatar{
        width:36px;height:36px;border-radius:50%;
        background:var(--green);
        display:flex;align-items:center;justify-content:center;
        font-size:14px;font-weight:700;color:var(--cream);
        }
        .testi-name{font-size:13px;font-weight:600;color:var(--cream);}
        .testi-loc{font-size:11px;color:rgba(247,241,227,.4);margin-top:1px;}

        /* ── NEWSLETTER ──────────────────────────── */
        .newsletter-section{
        padding:80px 5vw;
        background:var(--warm);
        border-top:1px solid var(--bdr);
        }
        .newsletter-inner{
        max-width:560px;margin:0 auto;text-align:center;
        }
        .newsletter-inner .section-title{font-size:clamp(22px,3vw,34px);margin-bottom:12px;}
        .newsletter-inner p{font-size:14px;color:var(--ink3);margin-bottom:28px;line-height:1.7;}
        .email-form{display:flex;border:1.5px solid var(--ink);overflow:hidden;}
        .email-form input{
        flex:1;border:none;outline:none;padding:13px 18px;
        font-family:'DM Sans',sans-serif;font-size:14px;
        background:var(--white);color:var(--ink);
        }
        .email-form button{
        background:var(--ink);color:var(--cream);
        border:none;padding:13px 24px;
        font-size:13px;font-weight:600;letter-spacing:.5px;
        text-transform:uppercase;transition:background .2s;
        }
        .email-form button:hover{background:var(--green);}
        .payment-icons{
        display:flex;align-items:center;justify-content:center;
        gap:20px;margin-top:24px;flex-wrap:wrap;
        }
        .pay-icon{
        font-size:12px;font-weight:600;color:var(--ink3);
        display:flex;align-items:center;gap:6px;
        padding:6px 12px;border:1px solid var(--bdr);
        }
        .pay-dot{width:8px;height:8px;border-radius:50%;}
        .pd-green{background:#2D5016;}
        .pd-gold{background:#C8922A;}
        .pd-blue{background:#0C447C;}

        /* ── FOOTER ──────────────────────────────── */
        footer{
        background:var(--ink);
        padding:64px 5vw 32px;
        }
        .footer-top{
        display:grid;
        grid-template-columns:1.8fr 1fr 1fr 1fr;
        gap:48px;margin-bottom:48px;
        }
        .footer-brand{}
        .footer-logo{
        font-family:'Playfair Display',serif;
        font-size:22px;font-weight:700;color:var(--cream);
        margin-bottom:12px;
        }
        .footer-logo b{color:var(--gold);}
        .footer-slogan{
        font-family:'Noto Sans Sinhala',sans-serif;
        font-size:13px;color:rgba(247,241,227,.45);
        margin-bottom:6px;
        }
        .footer-slogan-en{
        font-size:11px;color:rgba(247,241,227,.25);
        letter-spacing:1.5px;text-transform:uppercase;
        font-style:italic;margin-bottom:20px;
        }
        .footer-brand-desc{
        font-size:13px;color:rgba(247,241,227,.5);
        line-height:1.7;margin-bottom:20px;
        }
        .social-links{display:flex;gap:10px;}
        .social-btn{
        width:34px;height:34px;
        border:1px solid rgba(255,255,255,.12);
        display:flex;align-items:center;justify-content:center;
        font-size:14px;color:rgba(247,241,227,.5);
        transition:all .2s;
        }
        .social-btn:hover{border-color:var(--gold);color:var(--gold);}
        .footer-col h4{
        font-size:11px;font-weight:700;letter-spacing:2px;
        text-transform:uppercase;color:var(--gold2);
        margin-bottom:18px;
        }
        .footer-col ul{list-style:none;display:flex;flex-direction:column;gap:10px;}
        .footer-col li a{
        font-size:13px;color:rgba(247,241,227,.5);
        transition:color .2s;
        }
        .footer-col li a:hover{color:var(--cream);}
        .footer-bottom{
        border-top:1px solid rgba(255,255,255,.07);
        padding-top:24px;
        display:flex;justify-content:space-between;
        align-items:center;flex-wrap:wrap;gap:12px;
        }
        .footer-bottom p{font-size:12px;color:rgba(247,241,227,.3);}
        .footer-bottom .pay-icons{display:flex;gap:10px;}
        .footer-bottom .pay-icons span{
        font-size:11px;font-weight:600;
        color:rgba(247,241,227,.25);padding:4px 10px;
        border:1px solid rgba(255,255,255,.07);
        }

        /* ── CART DRAWER ─────────────────────────── */
        .cart-overlay{
        position:fixed;inset:0;background:rgba(26,26,14,.5);
        z-index:2000;opacity:0;pointer-events:none;
        transition:opacity .3s;
        }
        .cart-overlay.open{opacity:1;pointer-events:all;}
        .cart-drawer{
        position:fixed;top:0;right:0;bottom:0;
        width:400px;background:var(--warm);
        z-index:2001;
        transform:translateX(100%);
        transition:transform .3s;
        display:flex;flex-direction:column;
        }
        .cart-drawer.open{transform:translateX(0);}
        .cart-header{
        padding:20px 24px;border-bottom:1px solid var(--bdr);
        display:flex;align-items:center;justify-content:space-between;
        }
        .cart-header h3{
        font-family:'Playfair Display',serif;
        font-size:18px;font-weight:700;color:var(--ink);
        }
        .cart-close{
        background:none;border:none;font-size:20px;
        color:var(--ink3);cursor:pointer;
        }
        .cart-items{flex:1;overflow-y:auto;padding:20px 24px;}
        .cart-empty{
        text-align:center;padding:48px 0;
        color:var(--ink3);font-size:14px;
        }
        .cart-item{
        display:flex;gap:14px;align-items:flex-start;
        padding:14px 0;border-bottom:1px solid var(--bdr);
        }
        .ci-img{
        width:64px;height:64px;background:var(--cream);
        display:flex;align-items:center;justify-content:center;
        font-size:28px;flex-shrink:0;
        }
        .ci-info{flex:1;}
        .ci-name{font-size:14px;font-weight:600;color:var(--ink);margin-bottom:3px;}
        .ci-price{font-size:13px;color:var(--green);font-weight:600;}
        .ci-qty{
        display:flex;align-items:center;gap:10px;margin-top:8px;
        }
        .qty-btn{
        width:24px;height:24px;border:1px solid var(--bdr2);
        background:none;font-size:14px;color:var(--ink);
        display:flex;align-items:center;justify-content:center;
        transition:all .15s;
        }
        .qty-btn:hover{background:var(--green);border-color:var(--green);color:var(--cream);}
        .qty-num{font-size:13px;font-weight:600;min-width:20px;text-align:center;}
        .ci-remove{
        font-size:16px;color:var(--ink3);
        background:none;border:none;cursor:pointer;
        transition:color .15s;
        }
        .ci-remove:hover{color:red;}
        .cart-footer{
        padding:20px 24px;border-top:1px solid var(--bdr);
        background:var(--white);
        }
        .cart-total-row{
        display:flex;justify-content:space-between;
        align-items:center;margin-bottom:6px;font-size:14px;
        }
        .cart-total-row.main{
        font-family:'Playfair Display',serif;
        font-size:18px;font-weight:700;
        color:var(--green);margin-top:10px;padding-top:10px;
        border-top:1px solid var(--bdr);
        }
        .cart-total-row span:last-child{font-weight:600;}
        .checkout-btn{
        width:100%;background:var(--green);color:var(--cream);
        border:none;padding:14px;margin-top:16px;
        font-size:14px;font-weight:600;letter-spacing:.5px;
        text-transform:uppercase;transition:background .2s;
        }
        .checkout-btn:hover{background:var(--gold);}
        .pay-methods{
        display:flex;gap:8px;justify-content:center;margin-top:12px;
        flex-wrap:wrap;
        }
        .pm{
        font-size:11px;color:var(--ink3);padding:4px 8px;
        border:1px solid var(--bdr);font-weight:500;
        }

        /* ── SHOP PAGE ───────────────────────────── */
        .shop-hero{
        background:var(--cream);
        padding:120px 5vw 60px;
        border-bottom:1px solid var(--bdr);
        }
        .shop-hero-inner{max-width:1200px;margin:0 auto;}
        .shop-layout{
        max-width:1200px;margin:0 auto;
        display:grid;grid-template-columns:240px 1fr;
        gap:40px;padding:48px 5vw;
        }
        .shop-sidebar{}
        .sidebar-section{margin-bottom:28px;padding-bottom:28px;border-bottom:1px solid var(--bdr);}
        .sidebar-section:last-child{border-bottom:none;}
        .sidebar-title{
        font-size:11px;font-weight:700;letter-spacing:2px;
        text-transform:uppercase;color:var(--ink3);
        margin-bottom:14px;
        }
        .sidebar-option{
        display:flex;align-items:center;gap:10px;
        font-size:13px;color:var(--ink2);
        padding:5px 0;cursor:pointer;
        }
        .sidebar-option input[type=checkbox]{accent-color:var(--green);}
        .price-range{width:100%;accent-color:var(--green);margin-top:8px;}
        .shop-main{}
        .shop-toolbar{
        display:flex;align-items:center;justify-content:space-between;
        margin-bottom:24px;padding-bottom:16px;
        border-bottom:1px solid var(--bdr);
        }
        .result-count{font-size:13px;color:var(--ink3);}
        .sort-select{
        border:1px solid var(--bdr2);padding:7px 12px;
        font-family:'DM Sans',sans-serif;font-size:13px;
        background:var(--white);color:var(--ink);outline:none;
        }
        .shop-products-grid{
        display:grid;grid-template-columns:repeat(3,1fr);
        gap:2px;
        }

        /* ── ABOUT PAGE ──────────────────────────── */
        .about-hero{
        background:var(--green);
        min-height:60vh;padding:120px 5vw 80px;
        display:flex;align-items:center;
        position:relative;overflow:hidden;
        }
        .about-hero::before{
        content:'aruma';
        position:absolute;right:-20px;bottom:-60px;
        font-family:'Playfair Display',serif;
        font-size:280px;font-weight:700;
        color:rgba(255,255,255,.03);
        pointer-events:none;line-height:1;
        }
        .about-hero-inner{max-width:700px;}
        .about-mission{
        padding:96px 5vw;
        max-width:1200px;margin:0 auto;
        }
        .mission-card{
        background:var(--green);
        padding:48px;
        margin:40px 0;
        position:relative;overflow:hidden;
        }
        .mission-card::before{
        content:'"';
        position:absolute;top:-20px;left:20px;
        font-family:'Playfair Display',serif;
        font-size:200px;font-weight:700;
        color:rgba(255,255,255,.05);
        line-height:1;pointer-events:none;
        }
        .mission-text{
        font-family:'Playfair Display',serif;
        font-style:italic;
        font-size:clamp(16px,2vw,22px);
        color:var(--cream);
        line-height:1.7;
        }
        .pillars-grid{
        display:grid;grid-template-columns:repeat(4,1fr);
        gap:2px;margin-top:48px;
        }
        .pillar-card{
        background:var(--white);border:1px solid var(--bdr);
        padding:24px 20px;text-align:center;
        }
        .pillar-icon{font-size:32px;margin-bottom:12px;display:block;}
        .pillar-name{
        font-family:'Playfair Display',serif;
        font-size:15px;font-weight:700;color:var(--green);
        margin-bottom:6px;
        }
        .pillar-desc{font-size:12px;color:var(--ink3);line-height:1.5;}

        /* ── CONTACT PAGE ────────────────────────── */
        .contact-section{
        padding:120px 5vw 80px;
        max-width:1200px;margin:0 auto;
        display:grid;grid-template-columns:1fr 1fr;
        gap:80px;align-items:flex-start;
        }
        .contact-info{}
        .contact-form-card{
        background:var(--white);
        border:1px solid var(--bdr);
        padding:40px;
        }
        .form-field{margin-bottom:18px;}
        .form-label{
        font-size:11px;font-weight:600;letter-spacing:.5px;
        text-transform:uppercase;color:var(--ink3);
        display:block;margin-bottom:6px;
        }
        .form-input,.form-textarea,.form-select{
        width:100%;border:1.5px solid var(--bdr2);
        padding:11px 14px;font-family:'DM Sans',sans-serif;
        font-size:14px;background:var(--warm);
        color:var(--ink);outline:none;
        transition:border-color .15s;
        }
        .form-input:focus,.form-textarea:focus,.form-select:focus{
        border-color:var(--green);
        }
        .form-textarea{resize:vertical;min-height:120px;}
        .contact-detail{
        display:flex;align-items:flex-start;gap:16px;
        margin-bottom:28px;
        }
        .cd-icon{
        width:44px;height:44px;background:var(--green-bg,#EAF3DE);
        display:flex;align-items:center;justify-content:center;
        font-size:20px;flex-shrink:0;
        }
        .cd-label{font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--ink3);margin-bottom:3px;}
        .cd-val{font-size:14px;font-weight:500;color:var(--ink);}

        /* ── WHATSAPP FLOAT ──────────────────────── */
        .wa-float{
        position:fixed;bottom:28px;right:28px;
        width:52px;height:52px;border-radius:50%;
        background:#25D366;
        display:flex;align-items:center;justify-content:center;
        font-size:26px;
        box-shadow:0 4px 20px rgba(37,211,102,.4);
        z-index:900;transition:transform .2s;
        color:white;text-decoration:none;
        }
        .wa-float:hover{transform:scale(1.08);}

        /* ── TOAST ───────────────────────────────── */
        .toast{
        position:fixed;bottom:28px;left:50%;
        transform:translateX(-50%) translateY(100px);
        background:var(--green);color:var(--cream);
        padding:12px 24px;font-size:13px;font-weight:600;
        z-index:3000;transition:transform .3s;
        pointer-events:none;
        }
        .toast.show{transform:translateX(-50%) translateY(0);}

        /* ── RESPONSIVE ──────────────────────────── */
        @media(max-width:1024px){
        .hero{grid-template-columns:1fr;}
        .hero-right{display:none;}
        .cat-grid{grid-template-columns:repeat(3,1fr);}
        .products-grid{grid-template-columns:repeat(2,1fr);}
        .ayurveda-inner,.story-inner{grid-template-columns:1fr;}
        .why-grid{grid-template-columns:1fr 1fr;}
        .gift-grid{grid-template-columns:1fr 1fr;}
        .testimonials-grid{grid-template-columns:1fr 1fr;}
        .footer-top{grid-template-columns:1fr 1fr;}
        .pillars-grid{grid-template-columns:1fr 1fr;}
        .contact-section{grid-template-columns:1fr;}
        .shop-layout{grid-template-columns:1fr;}
        .shop-sidebar{display:none;}
        }
        @media(max-width:768px){
        .nav-links,.nav-cta{display:none;}
        .hamburger{display:flex;}
        .cat-grid{grid-template-columns:1fr 1fr;}
        .products-grid,.shop-products-grid{grid-template-columns:1fr 1fr;}
        .why-grid,.gift-grid,.testimonials-grid{grid-template-columns:1fr;}
        .footer-top{grid-template-columns:1fr;}
        .cart-drawer{width:100%;}
        .hero{padding:80px 5vw 40px;}
        .trust-bar{justify-content:center;}
        .balance-grid{grid-template-columns:1fr;}
        .story-stats{grid-template-columns:1fr 1fr;}
        .section{padding:64px 5vw;}
        .pillars-grid{grid-template-columns:1fr 1fr;}
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- WhatsApp Float -->
<a class="wa-float" href="https://wa.me/94XXXXXXXXX" target="_blank" title="Chat on WhatsApp">💬</a>

<!-- Toast -->
<div class="toast" id="toast">Added to cart</div>

<!-- NAV -->
<nav id="nav">
    <div class="nav-logo">aruma<b>.lk</b></div>
    <ul class="nav-links">
        <li><a href="{{ route('home') }}" id="nl-home" class="{{ request()->routeIs('home') ? 'active-link' : '' }}">Home</a></li>
        <li><a href="{{ route('shop') }}" id="nl-shop" class="{{ request()->routeIs('shop*') ? 'active-link' : '' }}">Shop</a></li>
        <li><a href="{{ route('about') }}" id="nl-about" class="{{ request()->routeIs('about') ? 'active-link' : '' }}">Our Story</a></li>
        <li><a href="{{ route('contact') }}" id="nl-contact" class="{{ request()->routeIs('contact') ? 'active-link' : '' }}">Contact</a></li>
    </ul>
    <div class="nav-right">
        <a href="{{ route('cart') }}" class="cart-btn">
            🛒 <span class="cart-count" id="cart-count">{{ session('cart_count', 0) }}</span>
        </a>
        <a href="{{ route('shop') }}" class="nav-cta">Shop Now</a>
        <button class="hamburger" onclick="toggleMenu()" id="hamburger">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobile-menu">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('shop') }}">Shop</a>
    <a href="{{ route('about') }}">Our Story</a>
    <a href="{{ route('contact') }}">Contact</a>
</div>

<!-- Main Content -->
@yield('content')

<!-- FOOTER -->
<footer>
    <div class="footer-top" style="max-width:1200px;margin:0 auto;padding:0 5vw;">
        <div class="footer-brand">
            <div class="footer-logo">aruma<b>.lk</b></div>
            <div class="footer-slogan">ඇපේ දේ ඇපි රක්සිමු</div>
            <div class="footer-slogan-en">What is ours, we protect</div>
            <p class="footer-brand-desc">Pure, Ayurvedically balanced Sri Lankan spices, herbs and organics. Sourced directly from farmers in Kandy, Matale and Kegalle.</p>
            <div class="social-links">
                <a class="social-btn" href="#" title="Instagram">📸</a>
                <a class="social-btn" href="#" title="Facebook">📘</a>
                <a class="social-btn" href="#" title="WhatsApp">💬</a>
                <a class="social-btn" href="#" title="YouTube">▶️</a>
                <a class="social-btn" href="#" title="TikTok">🎵</a>
                <a class="social-btn" href="#" title="LinkedIn">💼</a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Shop</h4>
            <ul>
                <li><a href="{{ route('shop') }}">Raw Spices</a></li>
                <li><a href="{{ route('shop') }}">Herbs</a></li>
                <li><a href="{{ route('shop') }}">Organic Products</a></li>
                <li><a href="{{ route('shop') }}">Balanced Blends</a></li>
                <li><a href="{{ route('shop') }}">Gift Packs</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Company</h4>
            <ul>
                <li><a href="{{ route('about') }}">Our Story</a></li>
                <li><a href="{{ route('about') }}">Our Farms</a></li>
                <li><a href="#">Ayurvedic Balance</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Support</h4>
            <ul>
                <li><a href="{{ route('contact') }}">Contact Us</a></li>
                <li><a href="#">Shipping Policy</a></li>
                <li><a href="#">Returns & Refunds</a></li>
                <li><a href="#">FAQ</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom" style="max-width:1200px;margin:0 auto;padding:0 5vw;">
        <p>© 2025 aruma.lk — All rights reserved. Awanella, Kegalle, Sri Lanka.</p>
        <div class="pay-icons">
            <span>PayHere</span><span>COD</span><span>Bank Transfer</span>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Nav scroll effect
        window.addEventListener('scroll', function() {
            var nav = document.getElementById('nav');
            if(window.scrollY > 40) nav.classList.add('solid');
            else nav.classList.remove('solid');
        });

        // Update cart count from session
        function updateCartCount() {
            fetch('{{ route("cart") }}', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                if (data.count !== undefined) {
                    document.getElementById('cart-count').textContent = data.count;
                }
            })
            .catch(() => {});
        }

        // Add to cart functionality
        window.addToCart = function(productId, emoji) {
            fetch('{{ route("cart.add") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ product_id: productId, quantity: 1, emoji: emoji || '🌿' })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('cart-count').textContent = data.cart_count;
                    showToast(data.message);
                }
            })
            .catch(() => {});
        };

        window.showToast = function(msg) {
            var t = document.getElementById('toast');
            t.textContent = msg;
            t.classList.add('show');
            setTimeout(function(){ t.classList.remove('show'); }, 2200);
        };

        window.toggleMenu = function() {
            document.getElementById('mobile-menu').classList.toggle('open');
        };
    });

    // Also expose for inline onclick
    window.addToCart = window.addToCart || function(id, emoji) {};
    window.toggleMenu = window.toggleMenu || function() {};
</script>

@stack('scripts')
</body>
</html>
