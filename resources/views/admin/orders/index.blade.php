@extends('layouts.admin')
@section('title', 'Daftar Semua Pesanan')

@section('content')
@php
    $statusCounts = \App\Models\Order::selectRaw('status, count(*) as count')
        ->groupBy('status')
        ->pluck('count', 'status');

    $pendingPaymentTotal = (int) ($statusCounts['pending_payment'] ?? 0) + (int) ($statusCounts['pending'] ?? 0);
    $paidCount = (int) ($statusCounts['paid'] ?? 0);
    $processingCount = (int) ($statusCounts['processing'] ?? 0);
    $readyCount = (int) ($statusCounts['ready_for_pickup'] ?? 0);
    $completedCount = (int) ($statusCounts['completed'] ?? 0);
@endphp

<style>
    /* Admin Orders Warm Off-White Canvas */
    #admin-main-wrapper {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #admin-default-header {
        display: none !important;
    }

    .ao-wrap {
        display: flex;
        flex-direction: column;
        gap: 1.35rem;
    }

    /* Page Header */
    .ao-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #556614;
    }
    .ao-title {
        margin-top: 0.2rem;
        font-size: clamp(1.5rem, 2.4vw, 1.95rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }
    .ao-subtitle {
        margin-top: 0.3rem;
        font-size: 12px;
        color: #787870;
        line-height: 1.5;
    }

    /* 4 Top Stat Cards */
    .ao-stats-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (min-width: 640px) {
        .ao-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .ao-stats-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
    .ao-stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 14px;
        padding: 1.15rem 1.3rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 112px;
        text-decoration: none;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }
    a.ao-stat-card:hover {
        border-color: #CED6AE;
        transform: translateY(-1px);
    }
    .ao-stat-label {
        font-size: 10.5px;
        font-weight: 500;
        color: #787870;
    }
    .ao-stat-val {
        margin-top: 0.35rem;
        font-size: 24px;
        font-weight: 800;
        color: #141414;
        line-height: 1.15;
    }
    .ao-stat-sub {
        margin-top: 0.65rem;
        font-size: 10px;
        font-weight: 700;
        color: #1B7A43;
    }

    /* Main Table Card */
    .ao-main-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.5rem 1.65rem;
        min-height: 520px;
    }

    /* Toolbar inside Card */
    .ao-toolbar {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        margin-bottom: 1.25rem;
    }
    @media (min-width: 1024px) {
        .ao-toolbar-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
    }

    .ao-search-form {
        position: relative;
        width: 100%;
        max-width: 340px;
        margin: 0;
    }
    .ao-search-icon {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: #888880;
        font-size: 12px;
        pointer-events: none;
    }
    .ao-search-input {
        width: 100%;
        background-color: #F4F5EC;
        border: 1px solid #E2E4D8;
        border-radius: 9px;
        padding: 0.62rem 0.9rem 0.62rem 2.1rem;
        font-size: 11px;
        font-weight: 500;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .ao-search-input::placeholder {
        color: #8E8E86;
    }
    .ao-search-input:focus {
        border-color: #9BB824;
        background-color: #FFFFFF;
    }

    /* Status Filter Tabs */
    .ao-status-tabs {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    @media (min-width: 1024px) {
        .ao-status-tabs {
            margin-top: 0;
        }
    }
    .ao-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 96px;
        padding: 0.52rem 1rem;
        border-radius: 8px;
        font-size: 10.5px;
        font-weight: 800;
        text-decoration: none;
        background-color: #FFFFFF;
        color: #141414;
        border: 1px solid #E2E4DA;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .ao-tab:hover {
        background-color: #F7F7F2;
        border-color: #C8CABE;
    }
    .ao-tab.active {
        background-color: #0F100D;
        color: #D2FF28;
        border-color: #0F100D;
    }

    /* Secondary Filter Row: Order Type (Semua, Layanan, Custom) */
    .ao-subfilter-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding-top: 0.65rem;
        border-top: 1px solid #F2F2EC;
        font-size: 10.5px;
    }
    .ao-type-pills {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.4rem;
    }
    .ao-type-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.28rem 0.75rem;
        border-radius: 9999px;
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        color: #686860;
        background-color: #F4F5EC;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }
    .ao-type-pill:hover {
        color: #141414;
    }
    .ao-type-pill.active {
        background-color: #EEF6D0;
        color: #3F4D0D;
        border-color: #BCE622;
        font-weight: 800;
    }

    /* Orders Table */
    .ao-table-wrap {
        overflow-x: auto;
    }
    .ao-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .ao-table thead th {
        padding: 0.55rem 0.75rem 0.85rem;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #888880;
        white-space: nowrap;
    }
    .ao-table thead th:first-child {
        padding-left: 0;
    }
    .ao-table thead th:last-child {
        padding-right: 0;
        text-align: right;
    }
    .ao-table tbody tr {
        border-bottom: 1px solid #ECECE4;
        transition: background-color 0.15s ease;
    }
    .ao-table tbody tr:hover {
        background-color: #FAFAF7;
    }
    .ao-table tbody td {
        padding: 1.1rem 0.75rem;
        font-size: 11px;
        color: #262624;
        vertical-align: middle;
        white-space: nowrap;
    }
    .ao-table tbody td:first-child {
        padding-left: 0;
    }
    .ao-table tbody td:last-child {
        padding-right: 0;
        text-align: right;
    }

    .ao-cust-main {
        font-weight: 800;
        color: #141414;
        text-decoration: none;
        font-size: 11.5px;
    }
    .ao-cust-main:hover {
        color: #556614;
    }
    .ao-cust-sub {
        margin-top: 0.2rem;
        font-size: 10px;
        color: #888880;
    }

    .ao-vehicle-main {
        color: #686860;
        font-weight: 600;
        font-size: 11px;
    }
    .ao-vehicle-sub {
        margin-top: 0.15rem;
        font-size: 10px;
        color: #9A9A90;
        max-width: 210px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ao-total-val {
        font-weight: 800;
        color: #141414;
        font-size: 11.5px;
    }

    /* Payment & Workshop Status Pills */
    .ao-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.85rem;
        border-radius: 9999px;
        font-size: 9.5px;
        font-weight: 800;
        min-width: 78px;
        text-align: center;
    }
    .ao-pill-status {
        min-width: 112px;
    }
    .ao-pill.green {
        background-color: #DDF3E4;
        color: #14532D;
    }
    .ao-pill.amber {
        background-color: #FEF0C7;
        color: #78350F;
    }
    .ao-pill.sage {
        background-color: #EAECE2;
        color: #262624;
    }
    .ao-pill.rose {
        background-color: #FFE4E6;
        color: #9F1239;
    }
    .ao-pill.lime {
        background-color: #D2FF28;
        color: #141414;
    }

    .ao-action-link {
        font-size: 10.5px;
        font-weight: 800;
        color: #2E6F23;
        text-decoration: none;
    }
    .ao-action-link:hover {
        text-decoration: underline;
    }

    .ao-empty {
        border: 1px dashed #DCDDD4;
        border-radius: 12px;
        padding: 3rem 1.25rem;
        text-align: center;
        color: #787870;
    }
</style>

<div class="ao-wrap">
    {{-- Page Header --}}
    <div>
        <div class="ao-eyebrow">ORDER MANAGEMENT</div>
        <h1 class="ao-title">Daftar Semua Pesanan</h1>
        <p class="ao-subtitle">
            Pantau seluruh pesanan pelanggan, status pembayaran, pilihan jasa pasang, dan proses pengerjaan workshop.
        </p>
    </div>

    {{-- 1. 4 Top Statistic Cards --}}
    <div class="ao-stats-grid">
        {{-- Card 1: Semua Pesanan --}}
        <a href="{{ route('admin.orders.index', ['type' => 'all', 'status' => 'all']) }}" class="ao-stat-card">
            <div>
                <div class="ao-stat-label">Semua Pesanan</div>
                <div class="ao-stat-val">{{ number_format($counts['all']) }}</div>
            </div>
            <div class="ao-stat-sub">
                {{ number_format($counts['service']) }} layanan &middot; {{ number_format($counts['custom']) }} custom &middot; {{ number_format($counts['product']) }} barang
            </div>
        </a>

        {{-- Card 2: Menunggu Pembayaran --}}
        <a href="{{ route('admin.orders.index', ['type' => $type, 'status' => 'pending_payment']) }}" class="ao-stat-card">
            <div>
                <div class="ao-stat-label">Menunggu Pembayaran</div>
                <div class="ao-stat-val">{{ number_format($pendingPaymentTotal) }}</div>
            </div>
            <div class="ao-stat-sub">
                Tindak lanjuti pembayaran online
            </div>
        </a>

        {{-- Card 3: Sudah Dibayar / Awaiting check-in --}}
        <a href="{{ route('admin.orders.index', ['type' => $type, 'status' => 'paid']) }}" class="ao-stat-card">
            <div>
                <div class="ao-stat-label">Sudah Dibayar</div>
                <div class="ao-stat-val">{{ number_format($paidCount) }}</div>
            </div>
            <div class="ao-stat-sub">
                Siap masuk jadwal pengerjaan
            </div>
        </a>

        {{-- Card 4: Sedang Diproses / In service --}}
        <a href="{{ route('admin.orders.index', ['type' => $type, 'status' => 'processing']) }}" class="ao-stat-card">
            <div>
                <div class="ao-stat-label">Sedang Diproses</div>
                <div class="ao-stat-val">{{ number_format($processingCount) }}</div>
            </div>
            <div class="ao-stat-sub">
                {{ number_format($readyCount) }} siap diambil &middot; {{ number_format($completedCount) }} selesai
            </div>
        </a>
    </div>

    {{-- 2. Main Orders White Card --}}
    <div class="ao-main-card">
        {{-- Filter Toolbar --}}
        <div class="ao-toolbar">
            <div class="ao-toolbar-top">
                {{-- Search Form --}}
                <form method="GET" action="{{ route('admin.orders.index') }}" class="ao-search-form">
                    <input type="hidden" name="type" value="{{ $type }}">
                    <input type="hidden" name="status" value="{{ $status }}">
                    <span class="ao-search-icon">&#8981;</span>
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari ID booking, pelanggan, atau kendaraan"
                        class="ao-search-input"
                    >
                </form>

                {{-- Primary Status Tabs matching reference design --}}
                @php
                    $primaryTabs = [
                        'all' => 'All',
                        'pending_payment' => 'Menunggu Bayar',
                        'paid' => 'Lunas',
                        'processing' => 'Diproses',
                        'ready_for_pickup' => 'Siap Diambil',
                        'completed' => 'Selesai',
                    ];
                @endphp
                <div class="ao-status-tabs">
                    @foreach ($primaryTabs as $k => $label)
                        <a href="{{ route('admin.orders.index', ['type' => $type, 'status' => $k, 'search' => $search]) }}"
                           class="ao-tab {{ $status === $k ? 'active' : '' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Secondary Row: Order Type Filter (Semua / Layanan / Custom) & Extra Statuses --}}
            <div class="ao-subfilter-row">
                <div class="ao-type-pills">
                    <span style="font-size: 9.5px; font-weight: 800; color: #888880; text-transform: uppercase; margin-right: 0.25rem;">Tipe:</span>
                    <a href="{{ route('admin.orders.index', ['type' => 'all', 'status' => $status, 'search' => $search]) }}"
                       class="ao-type-pill {{ $type === 'all' ? 'active' : '' }}">
                        Semua ({{ $counts['all'] }})
                    </a>
                    <a href="{{ route('admin.orders.index', ['type' => 'service', 'status' => $status, 'search' => $search]) }}"
                       class="ao-type-pill {{ $type === 'service' ? 'active' : '' }}">
                        Layanan ({{ $counts['service'] }})
                    </a>
                    <a href="{{ route('admin.orders.index', ['type' => 'custom', 'status' => $status, 'search' => $search]) }}"
                       class="ao-type-pill {{ $type === 'custom' ? 'active' : '' }}">
                        Custom ({{ $counts['custom'] }})
                    </a>
                    <a href="{{ route('admin.orders.index', ['type' => 'product', 'status' => $status, 'search' => $search]) }}"
                       class="ao-type-pill {{ $type === 'product' ? 'active' : '' }}">
                        Barang ({{ $counts['product'] }})
                    </a>
                    <a href="{{ route('admin.orders.index', ['type' => $type, 'status' => 'pending', 'search' => $search]) }}"
                       class="ao-type-pill {{ $status === 'pending' ? 'active' : '' }}">
                        Menunggu Review
                    </a>
                    <a href="{{ route('admin.orders.index', ['type' => $type, 'status' => 'cancelled', 'search' => $search]) }}"
                       class="ao-type-pill {{ $status === 'cancelled' ? 'active' : '' }}">
                        Dibatalkan
                    </a>
                </div>

                @if ($search || $type !== 'all' || $status !== 'all')
                    <a href="{{ route('admin.orders.index') }}" style="font-size: 10.5px; font-weight: 700; color: #D93829; text-decoration: none;">
                        Reset Filter &times;
                    </a>
                @endif
            </div>
        </div>

        {{-- Orders Table --}}
        @if ($orders->isEmpty())
            <div class="ao-empty">
                <div style="font-size: 14px; font-weight: 800; color: #141414;">Tidak ada data pesanan yang sesuai.</div>
                <p style="font-size: 11.5px; margin-top: 0.25rem;">Coba ubah kata kunci pencarian atau filter tipe dan status pesanan.</p>
            </div>
        @else
            <div class="ao-table-wrap">
                <table class="ao-table">
                    <thead>
                        <tr>
                            <th>BOOKING / CUSTOMER</th>
                            <th>VEHICLE &amp; LAYANAN</th>
                            <th>APPOINTMENT</th>
                            <th>TOTAL</th>
                            <th>PAYMENT</th>
                            <th>WORKSHOP STATUS</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            @php
                                // Vehicle & Service summary
                                if ($order->isCustom()) {
                                    $vehicleText = $order->customDetail?->vehicle_full_title ?: 'Kendaraan Custom';
                                    $serviceSub = $order->customDetail?->custom_type_label ?: 'Custom Request';
                                } else {
                                    $vehicleText = $order->workshopBooking?->vehicle_type ?: 'Kendaraan Workshop';
                                    $serviceSub = $order->items->where('item_type', 'service')->pluck('item_name')->join(', ')
                                        ?: ($order->workshopBooking?->service_name ?: ($order->items->pluck('item_name')->join(', ') ?: 'Layanan Audio'));
                                }

                                // Appointment / Date display
                                $apptDate = $order->service_date
                                    ? $order->service_date->translatedFormat('d M Y')
                                    : $order->created_at->translatedFormat('d M Y');
                                $apptTime = $order->created_at->format('H:i');

                                // Payment Pill Style
                                $payLabel = 'Belum Bayar';
                                $payClass = 'amber';
                                if ($order->payment) {
                                    $payLabel = $order->payment->status_label;
                                    $payClass = match($order->payment->payment_status) {
                                        'paid' => 'green',
                                        'rejected', 'failed' => 'rose',
                                        default => 'amber',
                                    };
                                } elseif ($order->isCustom() && !$order->isPriceDetermined()) {
                                    $payLabel = 'Menunggu Harga';
                                    $payClass = 'sage';
                                } elseif ($order->isProductOrder()) {
                                    $payLabel = 'Bayar di Bengkel';
                                    $payClass = 'sage';
                                }

                                // Workshop / Order Status Pill Style
                                $statusClass = match($order->status) {
                                    'ready_for_pickup' => 'lime',
                                    'completed' => 'green',
                                    'processing' => 'sage',
                                    'paid' => 'amber',
                                    'pending_payment', 'pending', 'cancelled' => 'rose',
                                    default => 'amber',
                                };

                                $actionLabel = in_array($order->status, ['pending_payment', 'pending']) ? 'Periksa' : 'Validasi';
                            @endphp
                            <tr>
                                {{-- 1. BOOKING / CUSTOMER --}}
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="ao-cust-main">
                                        {{ $order->order_number }} &middot; {{ $order->customer_name }}
                                    </a>
                                    <div class="ao-cust-sub">
                                        <span>{{ $order->order_type_label }}</span>
                                        @if ($order->queue_number)
                                            <span>&middot; Antrean #{{ $order->formatted_queue_number }}</span>
                                        @endif
                                        @if ($order->customer_phone)
                                            <span>&middot; WA: {{ $order->customer_phone }}</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- 2. VEHICLE & LAYANAN --}}
                                <td>
                                    <div class="ao-vehicle-main">{{ $vehicleText }}</div>
                                    <div class="ao-vehicle-sub" title="{{ $serviceSub }}">{{ $serviceSub }}</div>
                                </td>

                                {{-- 3. APPOINTMENT --}}
                                <td style="color: #686860;">
                                    {{ $apptDate }} &middot; {{ $apptTime }}
                                </td>

                                {{-- 4. TOTAL --}}
                                <td>
                                    @if ($order->isCustom() && !$order->isPriceDetermined())
                                        <span style="font-size: 10.5px; font-weight: 700; color: #B45309; font-style: italic;">Belum Ditentukan</span>
                                        @if ($order->customDetail?->budget_range && $order->customDetail->budget_range !== 'undecided')
                                            <div style="font-size: 9.5px; color: #888880;">
                                                Est: {{ $order->customDetail->budget_range_label }}
                                            </div>
                                        @endif
                                    @else
                                        <div class="ao-total-val">Rp {{ number_format($order->total, 0, ',', '.') }}</div>
                                    @endif
                                </td>

                                {{-- 5. PAYMENT --}}
                                <td>
                                    <span class="ao-pill {{ $payClass }}">
                                        {{ $payLabel }}
                                    </span>
                                </td>

                                {{-- 6. WORKSHOP STATUS --}}
                                <td>
                                    <span class="ao-pill ao-pill-status {{ $statusClass }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>

                                {{-- 7. ACTION --}}
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="ao-action-link">
                                        {{ $actionLabel }} &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div style="margin-top: 1.5rem;">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
