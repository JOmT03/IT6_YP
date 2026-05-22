{{-- resources/views/orders/index.blade.php --}}
@extends('layouts.app')
@section('title', 'My Orders — Yan\'s Pizza')

@push('styles')
<style>
    .orders-page { background:var(--bg); min-height:calc(100vh - 64px); padding:48px; }
    .order-card { background:var(--surface); border:1px solid var(--border); max-width:720px; margin-bottom:16px; transition:border-color .2s; }
    .order-card:hover { border-color:rgba(200,136,42,.2); }
    .order-head { display:flex; justify-content:space-between; align-items:center; padding:16px 24px; border-bottom:1px solid var(--border); flex-wrap:wrap; gap:10px; }
    .order-id { font-family:'Cormorant Garamond',serif; font-size:18px; color:var(--cream); }
    .order-date { font-size:11px; color:var(--muted); margin-top:2px; }
    .order-notice { padding:10px 24px; font-size:12px; border-bottom:1px solid var(--border); line-height:1.5; }
    .order-notes { padding:8px 24px; font-size:12px; color:var(--muted); border-bottom:1px solid var(--border); }
    .order-items { padding:4px 0; }
    .order-item-row { display:flex; justify-content:space-between; padding:8px 24px; font-size:13px; border-bottom:1px solid rgba(255,255,255,.04); }
    .order-item-row:last-child { border-bottom:none; }
    .order-item-row span:first-child { color:var(--text); }
    .order-item-row span:last-child { color:var(--gold); font-weight:600; }
    .order-foot { display:flex; justify-content:space-between; align-items:center; padding:14px 24px; border-top:1px solid var(--border); background:var(--surface2); flex-wrap:wrap; gap:12px; }
    .order-total { font-family:'Cormorant Garamond',serif; font-size:22px; color:var(--gold); font-weight:600; }
    .order-actions { display:flex; gap:8px; flex-wrap:wrap; }
    .empty-state { text-align:center; padding:80px 40px; color:var(--muted); max-width:720px; }
    .empty-icon { font-size:48px; opacity:.2; margin-bottom:16px; }
    .empty-state a { color:var(--gold); }

    @php
    $notices = [
        'draft'      => ['color'=>'#3498DB', 'icon'=>'📝', 'text'=>'Draft — edit freely, then submit when ready.'],
        'submitted'  => ['color'=>'#E8A84A', 'icon'=>'⏳', 'text'=>'Submitted — waiting for kitchen approval. You can still cancel.'],
        'approved'   => ['color'=>'#2ECC71', 'icon'=>'✅', 'text'=>'Approved — your order is confirmed!'],
        'processing' => ['color'=>'#2980B9', 'icon'=>'🍳', 'text'=>'Processing — being prepared in the kitchen.'],
        'ready'      => ['color'=>'#27AE60', 'icon'=>'🔔', 'text'=>'Ready — your order is ready for pick-up!'],
        'completed'  => ['color'=>'#888',    'icon'=>'🎉', 'text'=>'Completed — thank you for ordering!'],
        'cancelled'  => ['color'=>'#C0392B', 'icon'=>'✕',  'text'=>'Cancelled.'],
    ];
    @endphp
</style>
@endpush

@section('content')
<div class="orders-page">
    <div class="page-header">
        <div class="page-title">
            <small>Customer</small>
            My Orders
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-gold">+ New Order</a>
    </div>

    @if($orders->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">🍕</div>
        <p>No orders yet. <a href="{{ route('products.index') }}">Start ordering!</a></p>
    </div>
    @else
        @foreach($orders as $order)
        @php $notice = $notices[$order->status] ?? null; @endphp
        <div class="order-card">
            <div class="order-head">
                <div>
                    <div class="order-id">Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                    <div class="order-date">{{ $order->created_at->format('M d, Y · h:i A') }}</div>
                </div>
                <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>

            @if($notice)
            <div class="order-notice" style="color:{{ $notice['color'] }};background:rgba(0,0,0,.15);">
                {{ $notice['icon'] }} {{ $notice['text'] }}
            </div>
            @endif

            @if($order->notes)
            <div class="order-notes">📌 {{ $order->notes }}</div>
            @endif

            <div class="order-items">
                @foreach($order->items as $item)
                <div class="order-item-row">
                    <span>{{ $item->product_name }} ×{{ $item->quantity }}</span>
                    <span>₱{{ number_format($item->subtotal, 2) }}</span>
                </div>
                @endforeach
            </div>

            <div class="order-foot">
                <span class="order-total">₱{{ number_format($order->total_amount, 2) }}</span>
                <div class="order-actions">
                    @if($order->status === 'draft')
                        <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-ghost btn-sm">✏️ Edit</a>
                        <form method="POST" action="{{ route('orders.submit') }}" style="display:inline"
                              onsubmit="return confirm('Submit this order to the kitchen? You won\'t be able to edit it.')">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <button type="submit" class="btn btn-green btn-sm">📤 Submit</button>
                        </form>
                        <form method="POST" action="{{ route('orders.cancel') }}" style="display:inline"
                              onsubmit="return confirm('Cancel this order?')">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <button type="submit" class="btn btn-danger btn-sm">✕ Cancel</button>
                        </form>
                    @elseif($order->status === 'submitted')
                        <form method="POST" action="{{ route('orders.cancel') }}" style="display:inline"
                              onsubmit="return confirm('Cancel this submitted order?')">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <button type="submit" class="btn btn-danger btn-sm">✕ Cancel</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    @endif
</div>
@endsection