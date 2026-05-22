{{-- resources/views/orders/success.blade.php --}}
@extends('layouts.app')
@section('title', 'Order Saved — Yan\'s Pizza')

@push('styles')
<style>
    .success-page { min-height:calc(100vh - 64px); background:var(--bg); display:flex; justify-content:center; padding:48px 24px; }
    .success-box { width:100%; max-width:520px; }
    .success-banner { background:var(--surface); border:1px solid rgba(39,174,96,.2); padding:48px 40px; text-align:center; margin-bottom:20px; }
    .success-icon { font-size:56px; margin-bottom:20px; }
    .success-banner h2 { font-family:'Cormorant Garamond',serif; font-size:32px; font-weight:300; color:var(--cream); margin-bottom:8px; }
    .success-banner p { font-size:13px; color:var(--muted); }
    .order-num { color:var(--gold); font-weight:700; }
    .draft-note { background:rgba(41,128,185,.07); border-left:3px solid var(--blue); padding:14px 18px; font-size:13px; color:#3498DB; line-height:1.6; margin-bottom:20px; }
    .draft-note a { color:inherit; text-decoration:underline; }
    .summary-card { background:var(--surface); border:1px solid var(--border); margin-bottom:20px; }
    .summary-head { padding:14px 20px; border-bottom:1px solid var(--border); font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--muted); }
    .s-row { display:flex; justify-content:space-between; padding:11px 20px; font-size:13px; border-bottom:1px solid rgba(255,255,255,.04); }
    .s-row:last-child { border-bottom:none; }
    .s-row span:first-child { color:var(--cream); }
    .s-row span:last-child { color:var(--gold); font-weight:700; }
    .s-total { display:flex; justify-content:space-between; align-items:baseline; padding:16px 20px; background:var(--surface2); border-top:1px solid var(--border); }
    .s-total-label { font-size:10px; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--muted); }
    .s-total-amt { font-family:'Cormorant Garamond',serif; font-size:26px; color:var(--gold); font-weight:600; }
    .success-actions { display:flex; gap:12px; }
    .success-actions a { flex:1; text-align:center; }
</style>
@endpush

@section('content')
<div class="success-page">
    <div class="success-box">
        <div class="success-banner">
            <div class="success-icon">✅</div>
            <h2>Order Submitted!</h2>
            <p>
                Order <span class="order-num">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                has been submitted.
            </p>
        </div>

        <div class="draft-note">
            ✅ Your order has been submitted and is waiting for admin approval.
        </div>

        <div class="summary-card">
            <div class="summary-head">Order Summary</div>

            @foreach($order->items as $item)
            <div class="s-row">
                <span>{{ $item->product_name }} ×{{ $item->quantity }}</span>
                <span>₱{{ number_format($item->subtotal, 2) }}</span>
            </div>
            @endforeach

            <div class="s-total">
                <span class="s-total-label">Total</span>
                <span class="s-total-amt">₱{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="success-actions">
            <a href="{{ route('orders.index') }}" class="btn btn-gold" style="padding:14px;">
                View My Orders
            </a>
        </div>
    </div>
</div>
@endsection