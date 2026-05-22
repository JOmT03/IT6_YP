@extends('layouts.app')
@section('title', 'Dashboard')

@push('styles')
<style>
.dash { padding: 40px 48px; min-height: 100vh; }

/* Header */
.dash-header { margin-bottom: 36px; }
.dash-header span { display: block; font-size: 11px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--gold); margin-bottom: 6px; }
.dash-header h1 { font-family: 'Cormorant Garamond', serif; font-size: 42px; font-weight: 300; color: var(--cream); margin: 0; line-height: 1; }
.dash-header p { color: var(--muted); font-size: 13px; margin-top: 6px; }

/* Stat cards grid */
.stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
@media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 600px)  { .stats-grid { grid-template-columns: 1fr; } }

.stat-card {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 22px 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    position: relative;
    overflow: hidden;
    transition: border-color .2s;
}
.stat-card:hover { border-color: rgba(200,160,60,0.4); }
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
    background: var(--accent-color, rgba(200,160,60,0.4));
}
.stat-card.gold::before   { --accent-color: #C8A028; }
.stat-card.teal::before   { --accent-color: #1D9E75; }
.stat-card.amber::before  { --accent-color: #BA7517; }
.stat-card.red::before    { --accent-color: #A32D2D; }
.stat-card.purple::before { --accent-color: #534AB7; }
.stat-card.blue::before   { --accent-color: #185FA5; }

.stat-label { font-size: 10px; font-weight: 600; letter-spacing: 2px; text-transform: uppercase; color: var(--muted); }
.stat-value { font-family: 'Cormorant Garamond', serif; font-size: 38px; font-weight: 400; color: var(--cream); line-height: 1; }
.stat-value.money { font-size: 30px; }
.stat-sub { font-size: 11px; color: var(--muted); }
.stat-icon { position: absolute; top: 18px; right: 20px; font-size: 22px; opacity: 0.2; }

/* Bottom grid */
.bottom-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
@media (max-width: 900px) { .bottom-grid { grid-template-columns: 1fr; } }

/* Section cards */
.section-card {
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 4px;
    overflow: hidden;
}
.section-card-header {
    padding: 18px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.section-card-header h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px;
    font-weight: 400;
    color: var(--cream);
    margin: 0;
}
.section-card-header a {
    font-size: 11px;
    color: var(--gold);
    text-decoration: none;
    letter-spacing: 1px;
    text-transform: uppercase;
    font-weight: 600;
}
.section-card-header a:hover { opacity: 0.7; }

/* Recent orders table */
.orders-table { width: 100%; border-collapse: collapse; }
.orders-table th {
    padding: 10px 16px;
    text-align: left;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--muted);
    border-bottom: 1px solid var(--border);
}
.orders-table td {
    padding: 12px 16px;
    font-size: 13px;
    color: var(--cream);
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.orders-table tr:last-child td { border-bottom: none; }
.orders-table tr:hover td { background: rgba(255,255,255,0.02); }

.order-num { font-family: 'Cormorant Garamond', serif; font-size: 15px; }
.customer-name { color: var(--muted); font-size: 12px; margin-top: 2px; }

/* Status badges */
.badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}
.badge-draft      { background: rgba(52,152,219,0.15); color: #5DADE2; }
.badge-submitted  { background: rgba(200,136,42,0.2);  color: #E8A84A; }
.badge-approved   { background: rgba(39,174,96,0.15);  color: #2ECC71; }
.badge-processing { background: rgba(52,152,219,0.2);  color: #3498DB; }
.badge-ready      { background: rgba(39,174,96,0.25);  color: #27AE60; }
.badge-completed  { background: rgba(100,100,100,0.2); color: #888; }
.badge-cancelled  { background: rgba(192,57,43,0.15);  color: #E74C3C; }

/* Top products */
.top-product-row {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 20px;
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.top-product-row:last-child { border-bottom: none; }
.top-product-rank {
    font-family: 'Cormorant Garamond', serif;
    font-size: 20px;
    color: var(--muted);
    width: 24px;
    flex-shrink: 0;
}
.top-product-info { flex: 1; min-width: 0; }
.top-product-name { font-size: 13px; font-weight: 500; color: var(--cream); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.top-product-qty  { font-size: 11px; color: var(--muted); margin-top: 2px; }
.top-product-rev  { font-size: 13px; font-weight: 600; color: var(--gold); flex-shrink: 0; }

/* Status breakdown bars */
.status-row { padding: 10px 20px; }
.status-row-label {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 5px;
}
.status-row-label span { font-size: 12px; color: var(--muted); text-transform: capitalize; }
.status-row-label strong { font-size: 13px; color: var(--cream); }
.bar-track {
    height: 4px;
    background: rgba(255,255,255,0.07);
    border-radius: 2px;
    overflow: hidden;
}
.bar-fill { height: 100%; border-radius: 2px; transition: width 0.6s ease; }
.bar-submitted  { background: #E8A84A; }
.bar-approved   { background: #2ECC71; }
.bar-processing { background: #3498DB; }
.bar-ready      { background: #27AE60; }
.bar-completed  { background: #888; }
.bar-cancelled  { background: #E74C3C; }
.bar-draft      { background: #5DADE2; }

/* Revenue chart */
.chart-area { padding: 20px; }
.revenue-bars {
    display: flex;
    align-items: flex-end;
    gap: 8px;
    height: 120px;
    margin-bottom: 8px;
}
.rev-bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; height: 100%; justify-content: flex-end; }
.rev-bar {
    width: 100%;
    background: rgba(200,160,60,0.5);
    border-radius: 2px 2px 0 0;
    min-height: 4px;
    transition: background .2s;
    position: relative;
}
.rev-bar:hover { background: var(--gold); }
.rev-bar-label { font-size: 10px; color: var(--muted); white-space: nowrap; }
.rev-bar-val { font-size: 10px; color: var(--gold); position: absolute; top: -16px; left: 50%; transform: translateX(-50%); white-space: nowrap; display: none; }
.rev-bar:hover .rev-bar-val { display: block; }

/* Quick action buttons */
.quick-actions { display: flex; gap: 10px; margin-bottom: 24px; flex-wrap: wrap; }
.qa-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 10px 18px; border-radius: 3px;
    font-size: 12px; font-weight: 600; letter-spacing: 1px;
    text-transform: uppercase; text-decoration: none;
    font-family: 'DM Sans', sans-serif; transition: all .2s;
}
.qa-btn-primary { background: var(--gold); color: #000; }
.qa-btn-primary:hover { background: var(--gold-lt); }
.qa-btn-outline { background: transparent; border: 1px solid var(--border); color: var(--muted); }
.qa-btn-outline:hover { border-color: var(--gold); color: var(--gold); }

/* Alert for pending */
.pending-alert {
    display: flex; align-items: center; gap: 12px;
    background: rgba(200,136,42,0.1);
    border: 1px solid rgba(200,136,42,0.3);
    border-radius: 3px;
    padding: 12px 18px;
    margin-bottom: 24px;
    font-size: 13px;
    color: #E8A84A;
}
.pending-alert a { color: #E8A84A; font-weight: 600; }
</style>
@endpush

@section('content')
<div class="dash">

    {{-- Header --}}
    <div class="dash-header">
        <span>Admin</span>
        <h1>Dashboard</h1>
        <p>{{ now()->format('l, F j, Y') }} · Welcome back, {{ auth()->user()->name }}</p>
    </div>

    {{-- Pending alert --}}
    @if($pendingOrders > 0)
    <div class="pending-alert">
        <span>🔔</span>
        <span>You have <strong>{{ $pendingOrders }}</strong> {{ Str::plural('order', $pendingOrders) }} waiting for action.
            <a href="{{ route('admin.orders') }}">View orders →</a>
        </span>
    </div>
    @endif

    {{-- Quick actions --}}
    <div class="quick-actions">
        <a href="{{ route('admin.orders') }}" class="qa-btn qa-btn-primary">View all orders</a>
        <a href="{{ route('admin.products.create') }}" class="qa-btn qa-btn-outline">+ Add product</a>
        <a href="{{ route('admin.products') }}" class="qa-btn qa-btn-outline">Manage products</a>
    </div>

    {{-- Stats row 1: Orders --}}
    <div class="stats-grid">
        <div class="stat-card gold">
            <span class="stat-label">Total orders</span>
            <span class="stat-value">{{ $totalOrders }}</span>
            <span class="stat-sub">All time</span>
            <span class="stat-icon">📋</span>
        </div>
        <div class="stat-card amber">
            <span class="stat-label">Pending / Active</span>
            <span class="stat-value">{{ $pendingOrders }}</span>
            <span class="stat-sub">Submitted, approved, processing</span>
            <span class="stat-icon">⏳</span>
        </div>
        <div class="stat-card teal">
            <span class="stat-label">Completed</span>
            <span class="stat-value">{{ $completedOrders }}</span>
            <span class="stat-sub">Successfully delivered</span>
            <span class="stat-icon">✅</span>
        </div>
        <div class="stat-card red">
            <span class="stat-label">Cancelled</span>
            <span class="stat-value">{{ $cancelledOrders }}</span>
            <span class="stat-sub">All time</span>
            <span class="stat-icon">❌</span>
        </div>
    </div>

    {{-- Stats row 2: Revenue + Products + Customers --}}
    <div class="stats-grid" style="margin-bottom:32px;">
        <div class="stat-card gold">
            <span class="stat-label">Total revenue</span>
            <span class="stat-value money">₱{{ number_format($totalRevenue, 2) }}</span>
            <span class="stat-sub">From completed orders</span>
            <span class="stat-icon">💰</span>
        </div>
        <div class="stat-card teal">
            <span class="stat-label">Today's revenue</span>
            <span class="stat-value money">₱{{ number_format($todayRevenue, 2) }}</span>
            <span class="stat-sub">{{ now()->format('M d, Y') }}</span>
            <span class="stat-icon">📈</span>
        </div>
        <div class="stat-card purple">
            <span class="stat-label">Products</span>
            <span class="stat-value">{{ $totalProducts }}</span>
            <span class="stat-sub">{{ $availableProducts }} available · {{ $unavailableProducts }} unavailable</span>
            <span class="stat-icon">🍕</span>
        </div>
        <div class="stat-card blue">
            <span class="stat-label">Customers</span>
            <span class="stat-value">{{ $totalCustomers }}</span>
            <span class="stat-sub">Registered users</span>
            <span class="stat-icon">👥</span>
        </div>
    </div>

    {{-- Bottom grid --}}
    <div class="bottom-grid">

        {{-- Recent orders --}}
        <div class="section-card" style="grid-column: span 2;">
            <div class="section-card-header">
                <h3>Recent orders</h3>
                <a href="{{ route('admin.orders') }}">View all →</a>
            </div>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>
                            <div class="order-num">#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </td>
                        <td>
                            <div>{{ $order->customer_name ?? $order->user?->name ?? 'N/A' }}</div>
                            <div class="customer-name">{{ $order->user?->email }}</div>
                        </td>
                        <td style="color:var(--muted);">
                            {{ $order->items->count() }} {{ Str::plural('item', $order->items->count()) }}
                        </td>
                        <td style="color:var(--gold);font-weight:600;">
                            ₱{{ number_format($order->total_amount, 2) }}
                        </td>
                        <td>
                            <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                        </td>
                        <td style="color:var(--muted);font-size:12px;">
                            {{ $order->created_at->format('M d, h:i A') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:40px;color:var(--muted);">No orders yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Revenue chart --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>Revenue — last 7 days</h3>
            </div>
            <div class="chart-area">
                @php $maxRev = $last7Days->max('revenue') ?: 1; @endphp
                <div class="revenue-bars">
                    @foreach($last7Days as $day)
                    @php $pct = max(4, round(($day['revenue'] / $maxRev) * 100)); @endphp
                    <div class="rev-bar-wrap">
                        <div class="rev-bar" style="height:{{ $pct }}%;">
                            @if($day['revenue'] > 0)
                                <span class="rev-bar-val">₱{{ number_format($day['revenue']) }}</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div style="display:flex;gap:8px;">
                    @foreach($last7Days as $day)
                    <div style="flex:1;text-align:center;font-size:10px;color:var(--muted);">{{ $day['date'] }}</div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Top products --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>Top selling products</h3>
            </div>
            @forelse($topProducts as $i => $product)
            <div class="top-product-row">
                <div class="top-product-rank">{{ $i + 1 }}</div>
                <div class="top-product-info">
                    <div class="top-product-name">{{ $product->product_name }}</div>
                    <div class="top-product-qty">{{ $product->total_qty }} sold</div>
                </div>
                <div class="top-product-rev">₱{{ number_format($product->total_revenue, 0) }}</div>
            </div>
            @empty
            <div style="padding:32px;text-align:center;color:var(--muted);font-size:13px;">No sales data yet.</div>
            @endforelse
        </div>

        {{-- Order status breakdown --}}
        <div class="section-card">
            <div class="section-card-header">
                <h3>Order status breakdown</h3>
            </div>
            <div style="padding: 12px 0;">
             @foreach(\App\Models\Order::STATUSES as $status)
                @php
                    $count = $ordersByStatus[$status]->count ?? 0;
                    $pct   = $totalOrders > 0 ? round(($count / $totalOrders) * 100) : 0;
                @endphp
                @if($count > 0)
                <div class="status-row">
                    <div class="status-row-label">
                        <span>{{ ucfirst($status) }}</span>
                        <strong>{{ $count }}</strong>
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill bar-{{ $status }}" style="width:{{ $pct }}%"></div>
                    </div>
                </div>
                @endif
                @endforeach
                @if($totalOrders === 0)
                <div style="padding:32px;text-align:center;color:var(--muted);font-size:13px;">No orders yet.</div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection