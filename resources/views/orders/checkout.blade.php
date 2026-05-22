{{-- resources/views/orders/checkout.blade.php --}}
@extends('layouts.app')
@section('title', 'Checkout — Yan\'s Pizza')

@push('styles')
<style>
    .checkout-page { min-height:calc(100vh - 64px); background:var(--bg); display:flex; justify-content:center; padding:48px 24px; }
    .checkout-wrap { width:100%; max-width:680px; }
    .checkout-wrap h2 { font-family:'Cormorant Garamond',serif; font-size:36px; font-weight:300; color:var(--cream); margin-bottom:6px; }
    .checkout-subtitle { font-size:13px; color:var(--muted); margin-bottom:32px; }

    .checkout-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
    @media(max-width:600px){ .checkout-grid { grid-template-columns:1fr; } }

    .section-card { background:var(--surface); border:1px solid var(--border); margin-bottom:20px; }
    .section-head { padding:14px 20px; border-bottom:1px solid var(--border); font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--muted); display:flex; align-items:center; gap:8px; }
    .section-body { padding:20px; }

    .field-group { margin-bottom:18px; }
    .field-group:last-child { margin-bottom:0; }
    .field-label { font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); display:block; margin-bottom:8px; }
    .field-input { width:100%; padding:11px 16px; background:var(--surface2); border:1px solid var(--border); color:var(--cream); font-family:'DM Sans',sans-serif; font-size:14px; outline:none; transition:border-color .2s; }
    .field-input:focus { border-color:var(--gold); }
    .field-input::placeholder { color:var(--muted); }
    .field-input.is-invalid { border-color:var(--red); }
    .invalid-feedback { font-size:12px; color:#E74C3C; margin-top:4px; }
    .field-input[readonly] { opacity:.6; cursor:not-allowed; }

    /* COD badge */
    .cod-badge {
        display:flex; align-items:center; gap:12px;
        padding:14px 16px; background:rgba(39,174,96,.07);
        border:1px solid rgba(39,174,96,.2);
    }
    .cod-icon { font-size:24px; }
    .cod-text h4 { font-size:14px; color:#2ECC71; font-weight:600; margin-bottom:2px; }
    .cod-text p { font-size:12px; color:var(--muted); }

    /* ASAP badge */
    .asap-badge {
        display:flex; align-items:center; gap:12px;
        padding:14px 16px; background:rgba(200,136,42,.07);
        border:1px solid rgba(200,136,42,.2);
    }
    .asap-icon { font-size:24px; }
    .asap-text h4 { font-size:14px; color:var(--gold); font-weight:600; margin-bottom:2px; }
    .asap-text p { font-size:12px; color:var(--muted); }

    /* Order summary */
    .summary-item { display:flex; justify-content:space-between; padding:10px 20px; font-size:13px; border-bottom:1px solid rgba(255,255,255,.04); }
    .summary-item:last-child { border-bottom:none; }
    .summary-item span:first-child { color:var(--text); }
    .summary-item span:last-child { color:var(--gold); font-weight:600; }
    .summary-total { display:flex; justify-content:space-between; align-items:baseline; padding:16px 20px; background:var(--surface2); border-top:1px solid var(--border); }
    .summary-total-label { font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--muted); }
    .summary-total-amt { font-family:'Cormorant Garamond',serif; font-size:28px; color:var(--gold); font-weight:600; }

    .place-btn { width:100%; padding:15px; background:var(--gold); color:#000; font-size:12px; font-weight:700; letter-spacing:2px; text-transform:uppercase; border:none; cursor:pointer; font-family:'DM Sans',sans-serif; transition:background .2s; margin-top:20px; }
    .place-btn:hover { background:var(--gold-lt); }
    select {
    width: 100%;
    padding: 10px 12px;
    background: var(--surface2);
    border: 1px solid var(--border);
    color: var(--cream);
    font-family: 'DM Sans', sans-serif;
    font-size: 13px;
    outline: none;
    cursor: pointer;
}

select:focus {
    border-color: var(--gold);
}

select option {
    background: #111;
    color: var(--cream);
}
</style>
@endpush

@section('content')
<div class="checkout-page">
    <div class="checkout-wrap">
        <h2>Checkout</h2>
        <p class="checkout-subtitle">Review your delivery details and order summary</p>

        @if(session('error'))
            <div class="invalid-feedback" style="margin-bottom:15px;">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('orders.saveDraft') }}" method="POST">
        @csrf

        <div class="checkout-grid">

            {{-- LEFT COLUMN --}}
            <div>
                {{-- CONTACT INFO --}}
                <div class="section-card">
                    <div class="section-head">👤 Contact Information</div>
                    <div class="section-body">
                        <div class="field-group">
                            <label class="field-label">Full Name</label>
                            <input type="text" name="customer_name"
                                   class="field-input {{ $errors->has('customer_name') ? 'is-invalid' : '' }}"
                                   value="{{ old('customer_name', $user->name) }}"
                                   placeholder="Juan dela Cruz" required>
                            @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="field-group">
                            <label class="field-label">Phone Number</label>
                            <input type="text" name="phone"
                                   class="field-input {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                   value="{{ old('phone', $user->phone) }}"
                                   placeholder="09xxxxxxxxx" required>
                            @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- DELIVERY ADDRESS --}}
                <div class="section-card">
                    <div class="section-head">📍 Delivery Address</div>
                    <div class="section-body">
                        <div class="field-group">
                            <label>Saved Addresses</label>
                            <select onchange="fillAddress(this)" style="margin-bottom:12px;">
                                <option value="">-- Select saved address --</option>
                                @foreach($addresses as $addr)
                                    <option 
                                        data-address="{{ $addr->full_address }}"
                                        data-phone="{{ $addr->phone }}">
                                        {{ $addr->label }} - {{ $addr->full_address }}
                                    </option>
                                @endforeach
                            </select>
                            <label class="field-label">Full Address</label>
                            <textarea name="address"
                                      class="field-input {{ $errors->has('address') ? 'is-invalid' : '' }}"
                                      style="height:90px;resize:vertical;"
                                      placeholder="e.g. Purok 3, Brgy. Santo Niño, General Santos City"
                                      required>{{ old('address', $user->address ?? '') }}</textarea>
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- PAYMENT --}}
                <div class="section-card">
                    <div class="section-head">💵 Payment Method</div>
                    <div class="section-body">
                        <div class="cod-badge">
                            <div class="cod-icon">💵</div>
                            <div class="cod-text">
                                <h4>Cash on Delivery</h4>
                                <p>Pay when your order arrives at your door</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- DELIVERY TIME --}}
                <div class="section-card">
                    <div class="section-head">🕐 Delivery Time</div>
                    <div class="section-body">
                        <div class="asap-badge">
                            <div class="asap-icon">⚡</div>
                            <div class="asap-text">
                                <h4>As Soon As Possible</h4>
                                <p>We'll deliver as fast as we can!</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NOTES --}}
                <div class="section-card">
                    <div class="section-head">📝 Special Instructions</div>
                    <div class="section-body">
                        <textarea name="notes"
                                  class="field-input"
                                  style="height:80px;resize:vertical;"
                                  placeholder="e.g. Extra cheese, no onions, ring the bell twice...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- RIGHT COLUMN — ORDER SUMMARY --}}
            <div>
                <div class="section-card" style="position:sticky;top:80px;">
                    <div class="section-head">🛒 Order Summary</div>
                    @foreach($cart as $id => $item)
                    <div class="summary-item">
                        <span>{{ $item['name'] }} ×{{ $item['quantity'] }}</span>
                        <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </div>
                    @endforeach
                    <div class="summary-total">
                        <span class="summary-total-label">Total</span>
                        <span class="summary-total-amt">₱{{ number_format($subtotal, 2) }}</span>
                    </div>

                    <div style="padding:16px 20px;border-top:1px solid var(--border);">
                        <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px;">
                            <span style="color:var(--muted);">Payment</span>
                            <span style="color:#2ECC71;font-weight:600;">Cash on Delivery</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;font-size:13px;">
                            <span style="color:var(--muted);">Delivery</span>
                            <span style="color:var(--gold);font-weight:600;">ASAP ⚡</span>
                        </div>
                    </div>

                    <div style="padding:0 20px 20px;">
                        <button type="submit" class="place-btn">
                            Place Order →
                        </button>
                        <a href="{{ route('products.index') }}"
                           style="display:block;text-align:center;margin-top:12px;font-size:12px;color:var(--muted);">
                            ← Back to Menu
                        </a>
                    </div>
                </div>
            </div>

        </div>
        </form>
    </div>

</div>
    <script>
function fillAddress(select) {
    const option = select.options[select.selectedIndex];

    if (!option.dataset.address) return;

    document.querySelector('textarea[name="address"]').value = option.dataset.address;
    document.querySelector('input[name="phone"]').value = option.dataset.phone || '';
}
</script>
@endsection