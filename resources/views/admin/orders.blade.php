{{-- resources/views/admin/orders.blade.php --}}
@extends('layouts.app')
@section('title', 'Orders — Admin — Yan\'s Pizza')

@push('styles')
<style>
    .admin-page { background:var(--bg); min-height:calc(100vh - 64px); padding:48px; }
    .filter-tabs { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:28px; }
    .filter-tab { padding:7px 16px; font-size:11px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); background:transparent; border:1px solid var(--border); text-decoration:none; transition:all .18s; }
    .filter-tab:hover { color:var(--cream); border-color:rgba(200,136,42,.3); }
    .filter-tab.active { background:var(--gold); color:#000; border-color:var(--gold); }
    .filter-count { font-size:10px; opacity:.7; margin-left:4px; }

    .order-card { background:var(--surface); border:1px solid var(--border); max-width:900px; margin-bottom:16px; transition:border-color .2s; }
    .order-card:hover { border-color:rgba(200,136,42,.2); }
    .order-head { display:flex; justify-content:space-between; align-items:center; padding:16px 24px; border-bottom:1px solid var(--border); flex-wrap:wrap; gap:10px; }
    .order-meta h4 { font-family:'Cormorant Garamond',serif; font-size:18px; color:var(--cream); }
    .order-meta p { font-size:12px; color:var(--muted); margin-top:2px; }

    /* Delivery info bar */
    .delivery-bar {
        display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr));
        gap:1px; background:var(--border); border-bottom:1px solid var(--border);
    }
    .delivery-item { padding:10px 16px; background:var(--surface2); }
    .delivery-label { font-size:10px; font-weight:700; letter-spacing:1.5px; text-transform:uppercase; color:var(--muted); margin-bottom:4px; }
    .delivery-value { font-size:13px; color:var(--cream); }

    .awaiting-bar { display:flex; align-items:center; justify-content:space-between; padding:10px 24px; background:rgba(39,174,96,.06); border-bottom:1px solid rgba(39,174,96,.15); flex-wrap:wrap; gap:10px; }
    .awaiting-label { font-size:12px; color:#2ECC71; }
    .awaiting-actions { display:flex; gap:8px; }

    .order-items-list { padding:4px 0; }
    .order-row { display:flex; justify-content:space-between; padding:9px 24px; font-size:13px; border-bottom:1px solid rgba(255,255,255,.04); }
    .order-row:last-child { border-bottom:none; }
    .order-row span:first-child { color:var(--text); }
    .order-row span:last-child { color:var(--gold); font-weight:600; }
    .order-notes { padding:8px 24px; font-size:12px; color:var(--muted); border-bottom:1px solid var(--border); background:rgba(200,136,42,.04); }

    .order-foot { display:flex; align-items:center; justify-content:space-between; padding:14px 24px; border-top:1px solid var(--border); background:var(--surface2); flex-wrap:wrap; gap:12px; }
    .order-total { font-family:'Cormorant Garamond',serif; font-size:22px; color:var(--gold); font-weight:600; }
    .status-form { display:flex; gap:8px; align-items:center; }
    .status-select { padding:8px 12px; background:var(--surface); border:1px solid var(--border); color:var(--cream); font-family:'DM Sans',sans-serif; font-size:12px; outline:none; cursor:pointer; }
    .status-select:focus { border-color:var(--gold); }
    .empty-state { text-align:center; padding:80px; color:var(--muted); max-width:900px; }
    .empty-icon { font-size:48px; opacity:.2; margin-bottom:16px; }
</style>
@endpush

@section('content')
<div class="admin-page">
    <div class="page-header">
        <div class="page-title">
            <small>Admin</small>
            Customer Orders
        </div>
    </div>

    {{-- Filter tabs --}}
    <div class="filter-tabs">
        <a href="{{ route('admin.orders') }}" class="filter-tab {{ $filter === 'all' ? 'active' : '' }}">
            All <span class="filter-count">({{ $counts->sum() }})</span>
        </a>
        @foreach(\App\Models\Order::STATUSES as $s)
        <a href="{{ route('admin.orders', ['filter' => $s]) }}" class="filter-tab {{ $filter === $s ? 'active' : '' }}">
            {{ ucfirst($s) }} <span class="filter-count">({{ $counts[$s] ?? 0 }})</span>
        </a>
        @endforeach
    </div>

    @if($orders->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <p>No {{ $filter !== 'all' ? $filter : '' }} orders found.</p>
    </div>
    @else
        @foreach($orders as $order)
        <div class="order-card">
            <div class="order-head">
                <div class="order-meta">
                    <h4>Order #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h4>
                    <p>{{ $order->user->name }} · {{ $order->created_at->format('M d, Y h:i A') }}</p>
                </div>
                <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>

            {{-- DELIVERY INFO --}}
            <div class="delivery-bar">
                <div class="delivery-item">
                    <div class="delivery-label">👤 Customer</div>
                    <div class="delivery-value">{{ $order->customer_name ?? $order->user->name }}</div>
                </div>
                <div class="delivery-item">
                    <div class="delivery-label">📞 Phone</div>
                    <div class="delivery-value">{{ $order->phone ?? '—' }}</div>
                </div>
                <div class="delivery-item">
                    <div class="delivery-label">📍 Address</div>
                    <div class="delivery-value">{{ $order->address ?? '—' }}</div>
                </div>
                <div class="delivery-item">
                    <div class="delivery-label">💵 Payment</div>
                    <div class="delivery-value" style="color:#2ECC71;">{{ $order->payment_method ?? 'Cash on Delivery' }}</div>
                </div>
                <div class="delivery-item">
                    <div class="delivery-label">🕐 Delivery</div>
                    <div class="delivery-value" style="color:var(--gold);">{{ $order->delivery_time ?? 'ASAP' }} ⚡</div>
                </div>
            </div>

            @if($order->status === 'submitted')
            <div class="awaiting-bar">
                <span class="awaiting-label">🔔 New customer order</span>

                <div class="awaiting-actions">
                    <a href="{{ route('orders.edit', $order->id) }}" class="btn btn-ghost btn-sm">
                        ✏ Edit
                    </a>

                    <form method="POST" action="{{ route('admin.orders.reject') }}" style="display:inline"
                        onsubmit="return confirm('Cancel this order?')">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <button type="submit" class="btn btn-danger btn-sm">✕ Cancel</button>
                    </form>
                </div>
            </div>
            @endif

            @if($order->notes)
            <div class="order-notes">📌 {{ $order->notes }}</div>
            @endif

            <div class="order-items-list">
                @foreach($order->items as $item)
                <div class="order-row">
                    <span>{{ $item->product_name }} ×{{ $item->quantity }}</span>
                    <span>₱{{ number_format($item->subtotal, 2) }}</span>
                </div>
                @endforeach
            </div>

            <div class="order-foot">
                <form method="POST" action="{{ route('admin.orders.updateStatus') }}" class="status-form"
                      onsubmit="return confirmStatus(this, '{{ $order->status }}')">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <select name="status" class="status-select">
                        @foreach(\App\Models\Order::STATUSES as $s)
                        <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>
                            {{ ucfirst($s) }}
                        </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-ghost btn-sm">Update</button>
                </form>
                <div class="order-total">₱{{ number_format($order->total_amount, 2) }}</div>
            </div>
        </div>
        @endforeach
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmStatus(form, current) {
    var ns = form.querySelector('select[name="status"]').value;

    if (ns === current) {
        alert('Already "' + current + '" — no change.');
        return false;
    }

    if (ns === 'cancelled') {
        return confirm('Cancel this order?');
    }

    return confirm('Update status to "' + ns + '"?');
}
</script>
@endpush