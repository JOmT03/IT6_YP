@extends('layouts.app')

@section('title', 'Menu')

@push('styles')
<style>
.menu-page { min-height: 100vh; }

/* Topbar */
.menu-topbar {
    position: sticky; top: 64px; z-index: 50;
    background: var(--bg); border-bottom: 1px solid var(--border);
    display: flex; align-items: center; gap: 0; padding: 0 32px;
}
.search-wrap { display: flex; align-items: center; padding: 14px 0; margin-right: 24px; flex-shrink: 0; }
.search-input {
    width: 200px; padding: 8px 14px;
    background: rgba(255,255,255,0.06); border: 1px solid var(--border);
    border-radius: 2px; color: var(--cream);
    font-family: 'DM Sans', sans-serif; font-size: 13px;
    outline: none; transition: border-color .2s, width .3s;
}
.search-input:focus { border-color: var(--gold); width: 260px; }
.search-input::placeholder { color: var(--muted); }
.cat-tabs { display: flex; gap: 2px; overflow-x: auto; scrollbar-width: none; padding: 12px 0; }
.cat-tabs::-webkit-scrollbar { display: none; }
.cat-tab {
    flex-shrink: 0; padding: 7px 18px;
    background: transparent; color: var(--muted);
    border: 1px solid transparent; border-radius: 2px;
    font-family: 'DM Sans', sans-serif; font-size: 11px;
    font-weight: 600; letter-spacing: 1.5px; text-transform: uppercase;
    cursor: pointer; transition: all .2s; white-space: nowrap;
}
.cat-tab:hover { color: var(--cream); border-color: var(--border); }
.cat-tab.active { background: var(--gold); color: #000; border-color: var(--gold); }

/* Layout */
.menu-body { display: flex; align-items: flex-start; min-height: calc(100vh - 128px); }
.menu-area { flex: 1; padding: 32px 32px 48px; min-width: 0; }
.cat-section { display: none; }
.cat-section.active { display: block; }
.cat-section-heading {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 20px; padding-bottom: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.07);
}
.cat-section-heading h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 26px; font-weight: 300; color: var(--cream); margin: 0;
}

/* Grid */
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
}
@media (max-width: 1280px) { .product-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 900px)  { .product-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 560px)  { .product-grid { grid-template-columns: 1fr; } }

/* Card */
.product-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border); border-radius: 3px;
    overflow: hidden; display: flex; flex-direction: column;
    transition: border-color .2s, transform .2s; position: relative;
}
.product-card:hover { border-color: rgba(200,160,60,0.4); transform: translateY(-2px); }

.product-card-img { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; flex-shrink: 0; }
.product-card-img-placeholder {
    width: 100%; aspect-ratio: 4/3;
    background: rgba(255,255,255,0.04);
    display: flex; align-items: center; justify-content: center;
    font-size: 36px; flex-shrink: 0;
}

.product-card-body { padding: 12px 14px 14px; display: flex; flex-direction: column; gap: 5px; flex: 1; }

.product-card-name { font-size: 13px; font-weight: 600; color: var(--cream); line-height: 1.3; margin: 0; }

/* Description collapse/expand */
.product-card-desc-short {
    font-size: 11px; color: var(--muted); line-height: 1.4;
    overflow: hidden; display: -webkit-box;
    -webkit-line-clamp: 2; -webkit-box-orient: vertical;
}
.product-card-desc-full {
    font-size: 11px; color: var(--muted); line-height: 1.5;
    display: none; margin-top: 2px;
    padding: 8px 10px;
    background: rgba(255,255,255,0.04);
    border-radius: 2px;
    border-left: 2px solid rgba(200,160,60,0.4);
}
.product-card-desc-full.open { display: block; }

/* Expand toggle button */
.desc-toggle-btn {
    display: inline-flex; align-items: center; gap: 4px;
    background: transparent; border: none;
    color: var(--gold); font-size: 10px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    cursor: pointer; padding: 0; font-family: 'DM Sans', sans-serif;
    transition: opacity .2s; width: fit-content;
}
.desc-toggle-btn:hover { opacity: 0.7; }
.desc-toggle-btn .arrow {
    display: inline-block;
    transition: transform .25s;
    font-style: normal;
}
.desc-toggle-btn.expanded .arrow { transform: rotate(180deg); }

.oos-badge {
    font-size: 10px; font-weight: 600; letter-spacing: 1px;
    text-transform: uppercase; color: #E74C3C;
    padding: 2px 8px; background: rgba(231,76,60,0.12);
    border-radius: 2px; display: inline-block; width: fit-content;
}

/* Footer */
.product-card-footer { margin-top: auto; padding-top: 8px; display: flex; flex-direction: column; gap: 8px; }
.product-card-price { font-size: 14px; font-weight: 600; color: var(--gold); }
.price-from { font-size: 10px; color: var(--muted); font-weight: 400; margin-right: 2px; }

.size-select {
    width: 100%; padding: 7px 10px;
    background: rgba(255,255,255,0.06); border: 1px solid var(--border);
    border-radius: 2px; color: var(--cream);
    font-family: 'DM Sans', sans-serif; font-size: 12px;
    outline: none; cursor: pointer; transition: border-color .2s;
}
.size-select:focus { border-color: var(--gold); }
.size-select option { background: #1a1008; }

.add-to-cart-btn {
    width: 100%; padding: 9px 0;
    background: var(--gold); color: #000; border: none; border-radius: 2px;
    font-family: 'DM Sans', sans-serif; font-size: 11px; font-weight: 700;
    letter-spacing: 1.5px; text-transform: uppercase; cursor: pointer; transition: background .2s;
}
.add-to-cart-btn:hover { background: var(--gold-lt); }
.add-to-cart-btn:disabled { background: rgba(255,255,255,0.07); color: var(--muted); cursor: not-allowed; }

.admin-card-actions { display: flex; gap: 6px; margin-top: 4px; }
.admin-card-actions a,
.admin-card-actions button {
    flex: 1; padding: 6px 0; font-size: 10px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase; text-align: center;
    text-decoration: none; border-radius: 2px; cursor: pointer;
    font-family: 'DM Sans', sans-serif; transition: all .2s;
}
.btn-edit-card { background: transparent; border: 1px solid var(--border); color: var(--muted); }
.btn-edit-card:hover { border-color: var(--gold); color: var(--gold); }
.btn-delete-card { background: transparent; border: 1px solid rgba(231,76,60,.3); color: #E74C3C; }
.btn-delete-card:hover { background: rgba(231,76,60,.1); }

.no-results { display: none; text-align: center; padding: 60px; color: var(--muted); font-size: 14px; }
.no-results.visible { display: block; }

/* Cart */
.cart-sidebar {
    width: 290px; flex-shrink: 0;
    background: rgba(0,0,0,0.3); border-left: 1px solid var(--border);
    position: sticky; top: 128px; max-height: calc(100vh - 128px);
    display: flex; flex-direction: column;
}
.cart-header {
    padding: 18px 20px; border-bottom: 1px solid var(--border);
    display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;
}
.cart-header h3 { font-family: 'Cormorant Garamond', serif; font-size: 18px; font-weight: 400; color: var(--cream); margin: 0; }
.cart-badge { background: var(--gold); color: #000; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 10px; min-width: 22px; text-align: center; }
.cart-items { flex: 1; overflow-y: auto; padding: 12px 16px; scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.1) transparent; }
.cart-empty { text-align: center; padding: 40px 16px; color: var(--muted); font-size: 13px; }
.cart-item { display: flex; justify-content: space-between; align-items: flex-start; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.05); gap: 8px; }
.cart-item:last-child { border-bottom: none; }
.cart-item-info { flex: 1; min-width: 0; }
.cart-item-name { font-size: 12px; font-weight: 600; color: var(--cream); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.cart-item-size { font-size: 11px; color: var(--muted); margin-top: 1px; }
.cart-item-price { font-size: 11px; color: var(--gold); margin-top: 2px; }
.cart-qty-controls { display: flex; align-items: center; gap: 5px; flex-shrink: 0; }
.qty-btn { width: 20px; height: 20px; background: rgba(255,255,255,0.07); border: none; color: var(--cream); border-radius: 50%; cursor: pointer; font-size: 13px; display: flex; align-items: center; justify-content: center; transition: background .15s; line-height: 1; }
.qty-btn:hover { background: var(--gold); color: #000; }
.qty-num { font-size: 12px; font-weight: 700; color: var(--cream); min-width: 14px; text-align: center; }
.cart-footer { padding: 14px 16px 18px; border-top: 1px solid var(--border); flex-shrink: 0; }
.cart-total-row { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 12px; }
.cart-total-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }
.cart-total-amount { font-family: 'Cormorant Garamond', serif; font-size: 22px; color: var(--gold); font-weight: 400; }
.checkout-btn {
    display: block; width: 100%; padding: 12px 0;
    background: var(--gold); color: #000; text-align: center; text-decoration: none;
    border: none; border-radius: 2px; font-family: 'DM Sans', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 2px; text-transform: uppercase;
    cursor: pointer; transition: background .2s;
}
.checkout-btn:hover { background: var(--gold-lt); }
.checkout-btn.disabled { background: rgba(255,255,255,0.07); color: var(--muted); pointer-events: none; }

/* Toast */
.toast {
    position: fixed; bottom: 28px; left: 50%;
    transform: translateX(-50%) translateY(80px);
    background: #27AE60; color: #fff;
    padding: 10px 22px; border-radius: 3px;
    font-size: 13px; font-weight: 600; z-index: 999;
    transition: transform .3s; white-space: nowrap; pointer-events: none;
}
.toast.show { transform: translateX(-50%) translateY(0); }
.toast.error { background: #E74C3C; }
</style>
@endpush

@section('content')
<div class="menu-page">

    <div class="menu-topbar">
        <div class="search-wrap">
            <input type="text" class="search-input" id="product-search"
                   placeholder="Search menu..." autocomplete="off"
                   oninput="filterProducts(this.value)">
        </div>
        <div class="cat-tabs" id="cat-tabs">
            @foreach($grouped as $idx => $group)
                <button class="cat-tab {{ $idx === 0 ? 'active' : '' }}"
                        onclick="showCat({{ $idx }}, this)">
                    {{ $group['emoji'] }} {{ $group['category'] }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="menu-body">

        <div class="menu-area">
            <div class="no-results" id="no-results">No items match your search.</div>

            @foreach($grouped as $idx => $group)
            <div class="cat-section {{ $idx === 0 ? 'active' : '' }}" id="cat-{{ $idx }}">
                <div class="cat-section-heading">
                    <span style="font-size:20px;">{{ $group['emoji'] }}</span>
                    <h2>{{ $group['category'] }}</h2>
                </div>

                <div class="product-grid">
                    @foreach($group['products'] as $product)
                    @php $hasDesc = !empty(trim($product->description ?? '')); @endphp
                    <div class="product-card" data-name="{{ strtolower($product->name) }}">

                        {{-- Image --}}
                        @if($product->image)
                            <img src="{{ asset('images/products/' . $product->image) }}"
                                 alt="{{ $product->name }}" class="product-card-img">
                        @else
                            <div class="product-card-img-placeholder">{{ $group['emoji'] }}</div>
                        @endif

                        <div class="product-card-body">
                            <p class="product-card-name">{{ $product->name }}</p>

                            {{-- Description: short preview + expand toggle --}}
                            @if($hasDesc)
                                <p class="product-card-desc-short" id="desc-short-{{ $product->id }}">
                                    {{ $product->description }}
                                </p>
                                <div class="product-card-desc-full" id="desc-full-{{ $product->id }}">
                                    {{ $product->description }}
                                </div>
                                <button class="desc-toggle-btn" id="desc-btn-{{ $product->id }}"
                                        onclick="toggleDesc({{ $product->id }})">
                                    <span class="arrow">▼</span>
                                    <span class="btn-label">See more</span>
                                </button>
                            @endif

                            @if(!$product->is_available)
                                <span class="oos-badge">Unavailable</span>
                            @endif

                            <div class="product-card-footer">
                                <div class="product-card-price">
                                    @if($product->options->count() > 1)
                                        <span class="price-from">from</span>
                                    @endif
                                    ₱{{ number_format($product->options->min('price') ?? $product->price, 2) }}
                                </div>

                                @if(auth()->user()->role !== 'admin' && $product->is_available)
                                    @if($product->options->count() > 1)
                                        <select class="size-select" id="size-{{ $product->id }}">
                                            @foreach($product->options->sortBy('price') as $opt)
                                                <option value="{{ $opt->id }}"
                                                        data-price="{{ $opt->price }}"
                                                        data-name="{{ $opt->name }}">
                                                    {{ $opt->name }} — ₱{{ number_format($opt->price, 2) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @elseif($product->options->count() === 1)
                                        @php $opt = $product->options->first() @endphp
                                        <input type="hidden" id="size-{{ $product->id }}"
                                               data-price="{{ $opt->price }}"
                                               data-name="{{ $opt->name }}"
                                               value="{{ $opt->id }}">
                                    @endif
                                    <button class="add-to-cart-btn"
                                            onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}')">
                                        + Add to order
                                    </button>

                                @elseif(auth()->user()->role !== 'admin' && !$product->is_available)
                                    <button class="add-to-cart-btn" disabled>Unavailable</button>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                @if($product->options->isNotEmpty())
                                        <select class="size-select" disabled>
                                            @foreach($product->options->sortBy('price') as $opt)
                                                <option>
                                                    {{ $opt->name }} — ₱{{ number_format($opt->price, 2) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    @endif
                                    <div class="admin-card-actions">
                                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-edit-card">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.delete', $product->id) }}"
                                              onsubmit="return confirm('Delete {{ addslashes($product->name) }}?')"
                                              style="flex:1;display:flex;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn-delete-card" style="flex:1;">Delete</button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Cart sidebar --}}
        @if(auth()->user()->role !== 'admin')
        <div class="cart-sidebar">
            <div class="cart-header">
                <h3>Your Order</h3>
                <span class="cart-badge" id="cart-badge">{{ $cartCount }}</span>
            </div>
            <div class="cart-items" id="cart-list">
                @if(empty($cartItems))
                    <div class="cart-empty">
                        <div style="font-size:32px;margin-bottom:10px;">🛒</div>
                        <p>Cart is empty.<br>Pick something yummy!</p>
                    </div>
                @else
                    @foreach($cartItems as $key => $item)
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">{{ $item['name'] }}</div>
                            @if(!empty($item['size_name']))
                                <div class="cart-item-size">{{ $item['size_name'] }}</div>
                            @endif
                            <div class="cart-item-price">₱{{ number_format($item['price'], 2) }} each</div>
                        </div>
                        <div class="cart-qty-controls">
                            <button class="qty-btn" onclick="updateQty('{{ $key }}', -1)">−</button>
                            <span class="qty-num">{{ $item['quantity'] }}</span>
                            <button class="qty-btn" onclick="updateQty('{{ $key }}', 1)">+</button>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
            <div class="cart-footer">
                <div class="cart-total-row">
                    <span class="cart-total-label">Total</span>
                    <span class="cart-total-amount" id="cart-total">
                        ₱{{ number_format($cartTotal, 2) }}
                    </span>
                </div>
                <a href="{{ route('orders.checkout') }}"
                   class="checkout-btn {{ empty($cartItems) ? 'disabled' : '' }}"
                   id="checkout-link">Place Order</a>
            </div>
        </div>
        @endif

    </div>
</div>

<div class="toast" id="toast"></div>

<script>
// ── Description expand/collapse ───────────────────────────────────────────────
function toggleDesc(id) {
    const full  = document.getElementById('desc-full-' + id);
    const short = document.getElementById('desc-short-' + id);
    const btn   = document.getElementById('desc-btn-' + id);
    const label = btn.querySelector('.btn-label');

    const isOpen = full.classList.contains('open');
    full.classList.toggle('open', !isOpen);
    short.style.display = isOpen ? '' : 'none';
    btn.classList.toggle('expanded', !isOpen);
    label.textContent = isOpen ? 'See more' : 'See less';
}

// ── Category tabs ─────────────────────────────────────────────────────────────
function showCat(index, btn) {
    document.querySelectorAll('.cat-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.cat-tab').forEach(b => b.classList.remove('active'));
    const sec = document.getElementById('cat-' + index);
    if (sec) sec.classList.add('active');
    if (btn) btn.classList.add('active');
    const search = document.getElementById('product-search');
    if (search && search.value) { search.value = ''; filterProducts(''); }
}

// ── Search ────────────────────────────────────────────────────────────────────
function filterProducts(q) {
    q = q.toLowerCase().trim();
    const noResults = document.getElementById('no-results');
    const sections  = document.querySelectorAll('.cat-section');
    const tabs      = document.querySelectorAll('.cat-tab');
    if (!q) {
        sections.forEach((s, i) => { s.style.display = ''; s.classList.toggle('active', i === 0); });
        tabs.forEach((b, i) => b.classList.toggle('active', i === 0));
        document.querySelectorAll('.product-card').forEach(c => c.style.display = '');
        noResults.classList.remove('visible');
        return;
    }
    tabs.forEach(b => b.classList.remove('active'));
    sections.forEach(s => s.classList.remove('active'));
    let any = false;
    sections.forEach(sec => {
        const cards = sec.querySelectorAll('.product-card');
        let visible = false;
        cards.forEach(card => {
            const match = (card.dataset.name || '').includes(q);
            card.style.display = match ? '' : 'none';
            if (match) visible = true;
        });
        sec.style.display = visible ? 'block' : 'none';
        if (visible) any = true;
    });
    noResults.classList.toggle('visible', !any);
}

// ── Add to cart ───────────────────────────────────────────────────────────────
function addToCart(productId, productName) {
    const sel = document.getElementById('size-' + productId);
    if (!sel) return;
    let optionId, price, sizeName;
    if (sel.tagName === 'SELECT') {
        const chosen = sel.options[sel.selectedIndex];
        optionId = chosen.value; price = parseFloat(chosen.dataset.price); sizeName = chosen.dataset.name;
    } else {
        optionId = sel.value; price = parseFloat(sel.dataset.price); sizeName = sel.dataset.name;
    }
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ product_id: productId, option_id: optionId, name: productName, size_name: sizeName, price: price })
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) { showToast(data.error, true); return; }
        renderCart(data.cart, data.total, data.count);
        showToast('✓ ' + productName + (sizeName ? ' (' + sizeName + ')' : '') + ' added!');
    })
    .catch(() => showToast('Could not reach server.', true));
}

function updateQty(key, change) {
    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ key, change })
    })
    .then(r => r.json())
    .then(data => { if (!data.error) renderCart(data.cart, data.total, data.count); });
}

function renderCart(cart, total, count) {
    document.getElementById('cart-badge').textContent = count;
    document.getElementById('cart-total').textContent =
        '₱' + parseFloat(total).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const list = document.getElementById('cart-list');
    const btn  = document.getElementById('checkout-link');
    if (!cart || Object.keys(cart).length === 0) {
        list.innerHTML = '<div class="cart-empty"><div style="font-size:32px;margin-bottom:10px;">🛒</div><p>Cart is empty.<br>Pick something yummy!</p></div>';
        if (btn) btn.classList.add('disabled'); return;
    }
    if (btn) btn.classList.remove('disabled');
    let html = '';
    for (const [key, item] of Object.entries(cart)) {
        html += `<div class="cart-item">
            <div class="cart-item-info">
                <div class="cart-item-name">${esc(item.name)}</div>
                ${item.size_name ? `<div class="cart-item-size">${esc(item.size_name)}</div>` : ''}
                <div class="cart-item-price">₱${parseFloat(item.price).toFixed(2)} each</div>
            </div>
            <div class="cart-qty-controls">
                <button class="qty-btn" onclick="updateQty('${key}',-1)">−</button>
                <span class="qty-num">${item.quantity}</span>
                <button class="qty-btn" onclick="updateQty('${key}',1)">+</button>
            </div>
        </div>`;
    }
    list.innerHTML = html;
}

let toastTimer;
function showToast(msg, isErr) {
    const t = document.getElementById('toast');
    t.textContent = msg; t.classList.toggle('error', !!isErr); t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => t.classList.remove('show'), 2200);
}
function esc(str) {
    return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
</script>
@endsection