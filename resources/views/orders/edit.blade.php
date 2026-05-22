{{-- resources/views/orders/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Edit Order — Yan\'s Pizza')

@push('styles')
<style>
    .edit-page { background:var(--bg); min-height:calc(100vh - 64px); display:flex; justify-content:center; padding:48px 24px; }
    .edit-box { width:100%; max-width:600px; }
    .edit-box h2 { font-family:'Cormorant Garamond',serif; font-size:36px; font-weight:300; color:var(--cream); margin-bottom:6px; }
    .edit-subtitle { font-size:13px; color:var(--muted); margin-bottom:32px; }
    .item-row {
        display:grid; grid-template-columns:1fr auto auto auto;
        align-items:center; gap:12px;
        padding:14px 20px; background:var(--surface);
        border:1px solid var(--border); border-bottom:none;
    }
    .item-row:last-of-type { border-bottom:1px solid var(--border); }
    .item-name { font-size:14px; color:var(--cream); font-weight:500; }
    .item-unit-price { font-size:12px; color:var(--muted); margin-top:2px; }
    .qty-field {
        width:64px; padding:8px 10px; background:var(--surface2); border:1px solid var(--border);
        color:var(--cream); font-family:'DM Sans',sans-serif; font-size:13px; text-align:center; outline:none;
    }
    .qty-field:focus { border-color:var(--gold); }
    .item-subtotal { font-size:15px; font-weight:600; color:var(--gold); text-align:right; font-family:'Cormorant Garamond',serif; min-width:80px; }
    .total-bar { display:flex; justify-content:space-between; align-items:baseline; padding:16px 20px; background:var(--surface2); border:1px solid var(--border); border-top:none; margin-bottom:24px; }
    .total-bar-label { font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--muted); }
    .total-bar-amt { font-family:'Cormorant Garamond',serif; font-size:26px; color:var(--gold); font-weight:600; }
    .back-link { font-size:12px; color:var(--muted); display:inline-block; margin-bottom:20px; }
    .back-link:hover { color:var(--gold); }
</style>
@endpush

@section('content')
<div class="edit-page">
    <div class="edit-box">
        <a href="{{ route('orders.index') }}" class="back-link">← Back to My Orders</a>
        <h2>Edit Order</h2>
        <p class="edit-subtitle">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }} · Adjust quantities or remove items</p>

        @foreach($order->items as $item)
        <div class="item-row">
            <div>
                <div class="item-name">{{ $item->product_name }}</div>
                <div class="item-unit-price">₱{{ number_format($item->price, 2) }} each</div>
            </div>

            {{-- Update quantity --}}
            <form method="POST" action="{{ route('orders.updateItem') }}">
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <input type="number" class="qty-field" name="quantity"
                       value="{{ $item->quantity }}" min="1"
                       onchange="this.form.submit()" title="Quantity">
                <button type="submit" style="display:none"></button>
            </form>

            <div class="item-subtotal">₱{{ number_format($item->subtotal, 2) }}</div>

            {{-- Remove item --}}
            <form method="POST" action="{{ route('orders.removeItem') }}"
                  onsubmit="return confirm('Remove {{ addslashes($item->product_name) }}?')">
                @csrf
                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <button type="submit" class="btn btn-danger btn-sm">✕</button>
            </form>
        </div>
        @endforeach

        <div class="total-bar">
            <span class="total-bar-label">Order Total</span>
            <span class="total-bar-amt">₱{{ number_format($order->total_amount, 2) }}</span>
        </div>

        <div style="display:flex; gap:12px;">
            <a href="{{ route('orders.index') }}" class="btn btn-gold" style="flex:1;justify-content:center;padding:14px;">
                Done Editing ✓
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-ghost" style="padding:14px 20px;">
                + Add More Items
            </a>
        </div>
    </div>
</div>
@endsection