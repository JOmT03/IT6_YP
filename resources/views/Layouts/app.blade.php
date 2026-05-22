{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', "Yan's Pizza Cafe")</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,400;1,600&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:       #0d0d0d;
            --surface:  #161616;
            --surface2: #1e1e1e;
            --border:   rgba(255,255,255,0.07);
            --gold:     #C8882A;
            --gold-lt:  #E8A84A;
            --cream:    #F5EDD8;
            --muted:    #6B6460;
            --text:     #E8E0D4;
            --red:      #C0392B;
            --green:    #27AE60;
            --blue:     #2980B9;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 15px; line-height: 1.6; min-height: 100vh; }
        a { color: inherit; text-decoration: none; }

        /* NAVBAR */
        .navbar { position: sticky; top: 0; z-index: 100; display: flex; align-items: center; justify-content: space-between; padding: 0 48px; height: 64px; background: rgba(13,13,13,0.96); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border); }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-icon { font-size: 22px; }
        .brand-name { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-weight: 600; color: var(--gold); display: block; line-height: 1.1; }
        .brand-sub  { font-size: 10px; color: var(--muted); letter-spacing: 2px; text-transform: uppercase; display: block; }
        .nav-links { display: flex; align-items: center; gap: 6px; }
        .nav-links a { font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); padding: 8px 14px; border-radius: 2px; transition: color .2s, background .2s; }
        .nav-links a:hover { color: var(--cream); background: rgba(255,255,255,0.05); }
        .nav-links a.active { color: var(--gold); }
        .nav-links .nav-cta { background: var(--gold); color: #000 !important; font-weight: 700; }
        .nav-links .nav-cta:hover { background: var(--gold-lt); }

        /* FLASH */
        .flash-wrap { padding: 0 48px; margin-top: 16px; }
        .flash { padding: 13px 18px; font-size: 13px; font-weight: 500; border-left: 3px solid; }
        .flash-success { background: rgba(39,174,96,.08); border-color: var(--green); color: #2ECC71; }
        .flash-error   { background: rgba(192,57,43,.08); border-color: var(--red); color: #E74C3C; }
        .flash-info    { background: rgba(41,128,185,.08); border-color: var(--blue); color: #3498DB; }

        /* BUTTONS */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 10px 20px; font-size: 11px; font-weight: 700; letter-spacing: 1.5px; text-transform: uppercase; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: all .2s; text-decoration: none; }
        .btn-gold   { background: var(--gold); color: #000; }
        .btn-gold:hover { background: var(--gold-lt); }
        .btn-ghost  { background: transparent; color: var(--muted); border: 1px solid var(--border); }
        .btn-ghost:hover { border-color: var(--gold); color: var(--cream); }
        .btn-danger { background: transparent; color: var(--red); border: 1px solid rgba(192,57,43,.3); }
        .btn-danger:hover { background: rgba(192,57,43,.12); }
        .btn-green  { background: rgba(39,174,96,.15); color: #2ECC71; border: 1px solid rgba(39,174,96,.3); }
        .btn-green:hover { background: rgba(39,174,96,.25); }
        .btn-sm { padding: 6px 14px; font-size: 10px; }

        /* BADGES */
        .badge { display: inline-block; font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; padding: 3px 10px; border-radius: 2px; }
        .badge-draft      { background: rgba(41,128,185,.15); color: #3498DB; }
        .badge-submitted  { background: rgba(200,136,42,.18); color: #E8A84A; }
        .badge-approved   { background: rgba(39,174,96,.15); color: #2ECC71; }
        .badge-processing { background: rgba(41,128,185,.2); color: #2980B9; }
        .badge-ready      { background: rgba(39,174,96,.22); color: #27AE60; }
        .badge-completed  { background: rgba(100,100,100,.15); color: #888; }
        .badge-cancelled  { background: rgba(192,57,43,.12); color: #C0392B; }

        /* TOAST */
        .toast { position: fixed; bottom: 28px; right: 28px; padding: 13px 20px; background: var(--surface2); border: 1px solid var(--border); border-left: 3px solid var(--gold); font-size: 13px; color: var(--cream); z-index: 9999; transform: translateY(80px); opacity: 0; transition: transform .3s, opacity .3s; max-width: 300px; }
        .toast.show { transform: translateY(0); opacity: 1; }
        .toast.toast-error   { border-left-color: var(--red); }
        .toast.toast-success { border-left-color: var(--green); }

        /* PAGE */
        .page { min-height: calc(100vh - 64px); background: var(--bg); padding: 48px; }
        .page-header { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 36px; }
        .page-title { font-family: 'Cormorant Garamond', serif; font-size: 40px; font-weight: 300; color: var(--cream); line-height: 1.1; }
        .page-title small { display: block; font-family: 'DM Sans', sans-serif; font-size: 11px; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); font-weight: 600; margin-bottom: 4px; }

        /* FORM */
        .form-page { min-height: calc(100vh - 64px); display: flex; align-items: center; justify-content: center; padding: 40px; }
        .form-card { background: var(--surface); border: 1px solid var(--border); padding: 48px; width: 100%; max-width: 440px; }
        .form-card h2 { font-family: 'Cormorant Garamond', serif; font-size: 36px; font-weight: 300; color: var(--cream); margin-bottom: 6px; }
        .form-subtitle { font-size: 13px; color: var(--muted); margin-bottom: 32px; }
        .form-card label { display: block; font-size: 11px; font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase; color: var(--muted); margin-bottom: 8px; margin-top: 20px; }
        .form-card label:first-of-type { margin-top: 0; }
        .form-card input, .form-card select, .form-card textarea { width: 100%; padding: 12px 16px; background: var(--surface2); border: 1px solid var(--border); color: var(--cream); font-family: 'DM Sans', sans-serif; font-size: 14px; outline: none; transition: border-color .2s; }
        .form-card input:focus, .form-card select:focus, .form-card textarea:focus { border-color: var(--gold); }
        .form-card input.is-invalid { border-color: var(--red); }
        .form-card textarea { height: 90px; resize: vertical; }
        .invalid-feedback { font-size: 12px; color: #E74C3C; margin-top: 4px; }
        .form-btn { width: 100%; margin-top: 28px; padding: 14px; background: var(--gold); color: #000; border: none; font-size: 12px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background .2s; }
        .form-btn:hover { background: var(--gold-lt); }
        .form-link { text-align: center; margin-top: 20px; font-size: 13px; color: var(--muted); }
        .form-link a { color: var(--gold); }
        .alert-error { background: rgba(192,57,43,.1); border: 1px solid rgba(192,57,43,.3); color: #E74C3C; padding: 12px 16px; font-size: 13px; margin-bottom: 20px; }

        /* FOOTER */
        .footer { background: #080808; border-top: 1px solid var(--border); padding: 28px 80px; display: flex; justify-content: space-between; align-items: center; font-size: 12px; color: var(--muted); }
        .footer span { color: var(--gold); }
    </style>
    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar">
    <a href="{{ auth()->check() ? route('products.index') : route('home') }}" class="brand">
        <span class="brand-icon">🍕</span>
        <div>
            <span class="brand-name">Yan's Pizza</span>
            <span class="brand-sub">Cafe · Est. 2024</span>
        </div>
    </a>
    <div class="nav-links">
        @guest
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="#about">About</a>
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="nav-cta">Register</a>
        @endguest

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Menu</a>
                <a href="{{ route('admin.orders') }}" class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}">Orders</a>
                <a href="{{ route('admin.products') }}" class="{{ request()->routeIs('admin.products*') ? 'active' : '' }}">Products</a>
                <a href="{{ route('admin.products.create') }}" class="nav-cta">+ Add Product</a>
            @else
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Menu</a>
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">My Orders</a>
            @endif
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" style="background:none;border:none;cursor:pointer;font-family:'DM Sans',sans-serif;font-size:11px;font-weight:600;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);padding:8px 14px;">
                    {{ auth()->user()->name }} ↗
                </button>
            </form>
        @endauth
    </div>
</nav>

{{-- FLASH MESSAGES --}}
@if(session('success') || session('error') || session('info'))
<div class="flash-wrap">
    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="flash flash-info">{{ session('info') }}</div>
    @endif
</div>
@endif

{{-- PAGE CONTENT --}}
@yield('content')

{{-- TOAST --}}
<div class="toast" id="toast"></div>

<script>
var _tt;
function showToast(msg, type) {
    var t = document.getElementById('toast');
    t.textContent = msg;
    t.className = 'toast toast-' + (type || 'info') + ' show';
    clearTimeout(_tt);
    _tt = setTimeout(function(){ t.classList.remove('show'); }, 2600);
}
function esc(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
</script>
@stack('scripts')
</body>
</html>