{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('title', "Yan's Pizza Cafe — Est. 2024")

@push('styles')
<style>
    .hero {
        position: relative;
        height: calc(100vh - 64px);
        min-height: 500px;
        display: flex;
        align-items: center;
        overflow: hidden;
        background: #0a0a0a;
    }
    .hero-bg {
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 80% 60% at 70% 50%, rgba(200,136,42,.13) 0%, transparent 60%),
            radial-gradient(ellipse 40% 40% at 20% 80%, rgba(200,136,42,.06) 0%, transparent 50%);
    }
    .hero-texture {
        position: absolute;
        inset: 0;
        opacity: .025;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .hero-content {
        position: relative;
        z-index: 2;
        padding: 0 80px;
        max-width: 680px;
        animation: fadeUp .8s ease both;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(30px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 11px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: var(--gold);
        border: 1px solid rgba(200,136,42,.3);
        padding: 6px 16px;
        margin-bottom: 28px;
        animation: fadeUp .8s .1s ease both;
    }
    .hero-badge::before { content: ''; width: 20px; height: 1px; background: var(--gold); }
    .hero h1 {
        font-family: 'Cormorant Garamond', serif;
        font-size: clamp(52px, 7vw, 90px);
        font-weight: 300;
        line-height: 1.05;
        color: var(--cream);
        margin-bottom: 24px;
        animation: fadeUp .8s .2s ease both;
    }
    .hero h1 em { font-style: italic; color: var(--gold); }
    .hero p {
        font-size: 16px;
        color: var(--muted);
        max-width: 420px;
        margin-bottom: 40px;
        line-height: 1.8;
        animation: fadeUp .8s .3s ease both;
    }
    .hero-actions {
        display: flex;
        gap: 14px;
        align-items: center;
        animation: fadeUp .8s .4s ease both;
    }
    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 15px 36px;
        background: var(--gold);
        color: #000;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        transition: background .2s, transform .15s;
        text-decoration: none;
    }
    .btn-primary:hover { background: var(--gold-lt); transform: translateY(-2px); }
    .btn-secondary {
        display: inline-flex;
        align-items: center;
        padding: 14px 28px;
        background: transparent;
        color: var(--cream);
        font-size: 12px;
        font-weight: 500;
        letter-spacing: 2px;
        text-transform: uppercase;
        border: 1px solid rgba(255,255,255,.15);
        transition: border-color .2s, color .2s;
        text-decoration: none;
    }
    .btn-secondary:hover { border-color: var(--gold); color: var(--gold); }
    .hero-scroll {
        position: absolute;
        bottom: 32px;
        left: 80px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 10px;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--muted);
    }
    .scroll-line { width: 40px; height: 1px; background: var(--muted); animation: pulse 2s ease-in-out infinite; }
    @keyframes pulse { 0%,100%{width:40px;opacity:1} 50%{width:70px;opacity:.3} }

    /* WHY SECTION */
    .why { background: var(--surface); border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); padding: 80px; }
    .section-label { font-size: 11px; letter-spacing: 3px; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 12px; }
    .why h2 { font-family: 'Cormorant Garamond', serif; font-size: 44px; font-weight: 300; color: var(--cream); margin-bottom: 56px; }
    .why-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 48px; }
    .why-item { border-top: 1px solid var(--border); padding-top: 28px; }
    .why-icon { font-size: 30px; margin-bottom: 16px; }
    .why-item h4 { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 400; color: var(--cream); margin-bottom: 10px; }
    .why-item p { font-size: 14px; color: var(--muted); line-height: 1.7; }

    /* FOOTER */
    footer { background: #080808; border-top: 1px solid var(--border); padding: 28px 80px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--muted); }
    footer span { color: var(--gold); }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-texture"></div>
    <div class="hero-content">
        <div class="hero-badge">Est. 2024 · Authentic Flavors</div>
        <h1>Welcome to<br><em>Yan's Pizza</em> Cafe</h1>
        <p>Delicious pizzas, drinks, and more — crafted with love and the freshest ingredients every single day.</p>
        <div class="hero-actions">
            <a href="{{ route('register') }}" class="btn-primary">Order Now →</a>
            <a href="{{ route('login') }}" class="btn-secondary">Sign In</a>
        </div>
    </div>
    <div class="hero-scroll">
        <div class="scroll-line"></div>
        Scroll to explore
    </div>
</section>

{{-- WHY CHOOSE US --}}
<section class="why" id="about">
    <div class="section-label">Our Promise</div>
    <h2>Why choose us?</h2>
    <div class="why-grid">
        <div class="why-item">
            <div class="why-icon">🍕</div>
            <h4>Fresh Ingredients</h4>
            <p>Every pizza is made with premium, hand-selected ingredients sourced fresh daily.</p>
        </div>
        <div class="why-item">
            <div class="why-icon">👨‍🍳</div>
            <h4>Expert Chefs</h4>
            <p>Our experienced kitchen team brings passion and skill to every single order.</p>
        </div>
        <div class="why-item">
            <div class="why-icon">❤️</div>
            <h4>Warm Atmosphere</h4>
            <p>A cozy spot where every guest feels like family — come for the pizza, stay for the vibe.</p>
        </div>
    </div>
</section>

<footer>
    <div>© 2024 <span>Yan's Pizza Cafe</span> · All Rights Reserved</div>
    <div>Made with ❤️ in the Philippines</div>
</footer>

@endsection