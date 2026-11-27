@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<style>
    /* Admin Dashboard Warm Off-White Canvas */
    #admin-main-wrapper {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #admin-default-header {
        display: none !important;
    }

    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border-width: 0;
    }

    .ad-wrap {
        display: flex;
        flex-direction: column;
        gap: 1.35rem;
    }

    /* Page Header */
    .ad-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #556614;
    }
    .ad-title {
        margin-top: 0.2rem;
        font-size: clamp(1.5rem, 2.4vw, 1.95rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }
    .ad-subtitle {
        margin-top: 0.3rem;
        font-size: 12px;
        color: #787870;
        line-height: 1.5;
    }

    /* 4 Top Stat Cards */
    .ad-stats-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (min-width: 640px) {
        .ad-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .ad-stats-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
    .ad-stat-card {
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
    a.ad-stat-card:hover {
        border-color: #CED6AE;
        transform: translateY(-1px);
    }
    .ad-stat-label {
        font-size: 10.5px;
        font-weight: 500;
        color: #787870;
    }
    .ad-stat-val {
        margin-top: 0.35rem;
        font-size: 24px;
        font-weight: 800;
        color: #141414;
        line-height: 1.15;
    }
    .ad-stat-sub {
        margin-top: 0.65rem;
        font-size: 10px;
        font-weight: 700;
        color: #1B7A43;
    }

    /* Middle 2-Column Section */
    .ad-mid-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        align-items: stretch;
    }
    @media (min-width: 1024px) {
        .ad-mid-grid {
            grid-template-columns: minmax(0, 1fr) 360px;
        }
    }

    /* Left Card: Schedule / Active Workshop Bookings */
    .ad-schedule-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.5rem 1.65rem;
    }
    .ad-card-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .ad-card-title {
        font-size: 15px;
        font-weight: 800;
        color: #141414;
        line-height: 1.3;
    }
    .ad-card-date {
        margin-top: 0.2rem;
        font-size: 10.5px;
        color: #888880;
    }
    .ad-card-link {
        font-size: 10.5px;
        font-weight: 700;
        color: #556614;
        text-decoration: none;
        white-space: nowrap;
    }
    .ad-card-link:hover {
        text-decoration: underline;
    }

    .ad-sched-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.5rem;
        padding: 1rem 0;
        border-bottom: 1px solid #ECECE4;
        align-items: center;
    }
    .ad-sched-row:last-child {
        border-bottom: none;
    }
    @media (min-width: 640px) {
        .ad-sched-row {
            grid-template-columns: 95px 125px minmax(120px, 1fr) minmax(130px, 1fr) 115px;
            gap: 0.75rem;
        }
    }
    .ad-sched-time {
        font-size: 11px;
        font-weight: 800;
        color: #141414;
    }
    .ad-sched-code {
        font-size: 10.5px;
        color: #888880;
        font-weight: 600;
        text-decoration: none;
    }
    .ad-sched-code:hover {
        color: #141414;
        text-decoration: underline;
    }
    .ad-sched-cust {
        font-size: 11.5px;
        font-weight: 800;
        color: #141414;
    }
    .ad-sched-srv {
        font-size: 10.5px;
        color: #787870;
        font-weight: 500;
    }
    .ad-sched-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.35rem 0.85rem;
        border-radius: 9999px;
        font-size: 10px;
        font-weight: 800;
        width: 100%;
        max-width: 112px;
        justify-self: start;
    }
    @media (min-width: 640px) {
        .ad-sched-pill {
            justify-self: end;
        }
    }
    .ad-sched-pill.green {
        background-color: #DDF3E4;
        color: #14532D;
    }
    .ad-sched-pill.amber {
        background-color: #FEF3C7;
        color: #78350F;
    }

    /* Right Dark Card: Workshop Capacity */
    .ad-cap-card {
        background-color: #0F100D;
        border-radius: 16px;
        padding: 1.65rem 1.65rem;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ad-cap-title {
        font-size: 15px;
        font-weight: 800;
        color: #FFFFFF;
    }
    .ad-cap-sub {
        margin-top: 0.25rem;
        font-size: 10.5px;
        color: #9A9A92;
    }
    .ad-cap-counter-row {
        margin-top: 1.15rem;
        display: flex;
        align-items: baseline;
        gap: 1.15rem;
    }
    .ad-cap-big {
        font-size: 24px;
        font-weight: 800;
        color: #D2FF28;
        letter-spacing: -0.02em;
    }
    .ad-cap-unit {
        font-size: 10.5px;
        color: #C2C2BA;
        font-weight: 500;
    }
    .ad-progress-track {
        margin-top: 0.85rem;
        height: 8px;
        width: 100%;
        background-color: #2B3022;
        border-radius: 9999px;
        overflow: hidden;
    }
    .ad-progress-fill {
        height: 100%;
        background-color: #D2FF28;
        border-radius: 9999px;
        transition: width 0.3s ease;
    }
    .ad-cap-list {
        margin-top: 1.35rem;
        display: flex;
        flex-direction: column;
    }
    .ad-cap-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        font-size: 10.5px;
    }
    .ad-cap-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .ad-cap-row-label {
        color: #9A9A92;
        font-weight: 500;
    }
    .ad-cap-row-val {
        color: #FFFFFF;
        font-weight: 800;
    }

    /* Bottom Card: Recent Activity / Pesanan Terbaru */
    .ad-recent-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.5rem 1.65rem;
    }
    .ad-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #FFFFFF;
        border: 1px solid #E2E4DA;
        border-radius: 8px;
        padding: 0.5rem 1.35rem;
        font-size: 10.5px;
        font-weight: 800;
        color: #141414;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .ad-btn-outline:hover {
        background-color: #F7F7F2;
        border-color: #C8CABE;
    }

    .ad-table-wrap {
        overflow-x: auto;
    }
    .ad-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .ad-table thead th {
        padding: 0.5rem 0.75rem 0.75rem;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #888880;
    }
    .ad-table thead th:first-child {
        padding-left: 0;
    }
    .ad-table thead th:last-child {
        padding-right: 0;
    }
    .ad-table tbody tr {
        border-bottom: 1px solid #ECECE4;
    }
    .ad-table tbody td {
        padding: 1rem 0.75rem;
        font-size: 11px;
        color: #262624;
        vertical-align: middle;
    }
    .ad-table tbody td:first-child {
        padding-left: 0;
    }
    .ad-table tbody td:last-child {
        padding-right: 0;
    }

    .ad-empty {
        border: 1px dashed #DCDDD4;
        border-radius: 12px;
        padding: 2.25rem 1rem;
        text-align: center;
        color: #787870;
        font-size: 12px;
    }
</style>

<div class="ad-wrap">
    <span class="sr-only">Pusat monitoring operasional CarTune SCA. Total Pesanan Pesanan Hari Ini Workshop Aktif Produk Aktif Layanan Aktif</span>

    {{-- Page Header --}}
    <div>
        <div class="ad-eyebrow">ADMIN OVERVIEW</div>
        <h1 class="ad-title">Dashboard Admin</h1>
        <p class="ad-subtitle">
            Pantau pesanan, pembayaran, jadwal workshop, kapasitas teknisi, dan aktivitas layanan SCA Audio.
        </p>
    </div>

    {{-- 1. 4 Main Statistic Cards --}}
    <div class="ad-stats-grid">
        {{-- Card 1: Pesanan Hari Ini / Today's bookings --}}
        <a href="{{ route('admin.orders.index') }}" class="ad-stat-card">
            <div>
                <div class="ad-stat-label">Pesanan Hari Ini</div>
                <div class="ad-stat-val">{{ number_format($stats['orders_today']) }}</div>
            </div>
            <div class="ad-stat-sub">
                Total {{ number_format($stats['total_orders']) }} pesanan tercatat
            </div>
        </a>

        {{-- Card 2: Menunggu Verifikasi / Awaiting check-in --}}
        <a href="{{ route('admin.payments.index') }}" class="ad-stat-card">
            <div>
                <div class="ad-stat-label">Menunggu Verifikasi</div>
                <div class="ad-stat-val">{{ number_format($paymentStatusSummary['waiting_verification']['count'] ?? 0) }}</div>
            </div>
            <div class="ad-stat-sub">
                {{ number_format($orderStatusSummary['pending_payment']['count'] ?? 0) }} menunggu pembayaran
            </div>
        </a>

        {{-- Card 3: Workshop Aktif / In service --}}
        <a href="{{ route('admin.workshop-slots.index') }}" class="ad-stat-card">
            <div>
                <div class="ad-stat-label">Workshop Aktif</div>
                <div class="ad-stat-val">{{ number_format($stats['active_workshop_jobs']) }}</div>
            </div>
            <div class="ad-stat-sub">
                {{ number_format($orderStatusSummary['processing']['count'] ?? 0) }} pesanan sedang diproses
            </div>
        </a>

        {{-- Card 4: Siap Diambil & Layanan Aktif / Ready for pickup --}}
        <a href="{{ route('admin.services.index') }}" class="ad-stat-card">
            <div>
                <div class="ad-stat-label">Siap Diambil</div>
                <div class="ad-stat-val">{{ number_format($orderStatusSummary['ready_for_pickup']['count'] ?? 0) }}</div>
            </div>
            <div class="ad-stat-sub">
                {{ number_format($stats['active_services']) }} dari {{ $stats['total_services'] }} layanan aktif
            </div>
        </a>
    </div>

    {{-- 2. Middle 2-Column Section: Schedule & Workshop Capacity --}}
    <div class="ad-mid-grid">
        {{-- Left Card: Jadwal & Pekerjaan Workshop Aktif --}}
        <div class="ad-schedule-card">
            <div class="ad-card-head">
                <div>
                    <h2 class="ad-card-title">Jadwal &amp; Pekerjaan Workshop Hari Ini</h2>
                    <div class="ad-card-date">{{ now()->translatedFormat('l · d F Y') }}</div>
                </div>
                <a href="{{ route('admin.workshop-slots.index') }}" class="ad-card-link">
                    Lihat Kalender &rarr;
                </a>
            </div>

            @if ($activeWorkshopBookings->isEmpty())
                <div class="ad-empty">
                    <div style="font-weight: 800; color: #141414;">Tidak ada pekerjaan workshop aktif.</div>
                    <div style="font-size: 11px; margin-top: 0.25rem;">Saat ini tidak ada mobil yang sedang dikerjakan pada workshop.</div>
                </div>
            @else
                <div>
                    @foreach ($activeWorkshopBookings as $booking)
                        @php
                            $queueOrDate = ($booking->queue_number || $booking->order?->queue_number)
                                ? '#' . ($booking->formatted_queue_number ?: $booking->order?->formatted_queue_number)
                                : ($booking->start_date ? \Carbon\Carbon::parse($booking->start_date)->format('d M') : '-');
                            $isProcessing = in_array($booking->status, ['in_progress', 'processing', 'completed']);
                        @endphp
                        <div class="ad-sched-row">
                            <div class="ad-sched-time">
                                {{ $queueOrDate }}
                                <div style="font-size: 9.5px; font-weight: 600; color: #787870;">{{ $booking->computed_day_progress }}</div>
                            </div>

                            <div>
                                @if ($booking->order)
                                    <a href="{{ route('admin.orders.show', $booking->order) }}" class="ad-sched-code">
                                        {{ $booking->order->order_number }}
                                    </a>
                                @else
                                    <span class="ad-sched-code">-</span>
                                @endif
                            </div>

                            <div class="ad-sched-cust">
                                {{ $booking->order?->customer_name ?? ($booking->order?->user?->name ?? 'Customer') }}
                                @if ($booking->vehicle_type)
                                    <div style="font-size: 10px; font-weight: 500; color: #888880;">{{ $booking->vehicle_type }}</div>
                                @endif
                            </div>

                            <div class="ad-sched-srv">
                                {{ $booking->service_name ?: ($booking->service?->name ?? 'Layanan Audio Mobil') }}
                            </div>

                            <span class="ad-sched-pill {{ $isProcessing ? 'green' : 'amber' }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Right Dark Card: Kapasitas Workshop --}}
        <div class="ad-cap-card">
            <div>
                <h2 class="ad-cap-title">Kapasitas Workshop</h2>
                <div class="ad-cap-sub">Slot pengerjaan hari ini</div>

                @if ($todayWorkshopStatus['status'] === 'SHOP_CLOSED')
                    <div style="margin-top: 1.25rem; background: rgba(225, 29, 72, 0.14); border: 1px solid rgba(225, 29, 72, 0.35); border-radius: 12px; padding: 1rem;">
                        <div style="font-size: 13px; font-weight: 800; color: #FDA4AF;">Toko Tutup Hari Ini</div>
                        <div style="font-size: 11px; color: #E5E5DF; margin-top: 0.25rem;">
                            {{ $todayWorkshopStatus['reason'] ?? 'Toko sedang libur operasional.' }}
                        </div>
                    </div>
                @else
                    @php
                        $cap = max(0, (int) $todayWorkshopStatus['capacity']);
                        $booked = max(0, (int) $todayWorkshopStatus['booked']);
                        $pct = $cap > 0 ? min(100, round(($booked / $cap) * 100)) : 0;
                    @endphp
                    <div class="ad-cap-counter-row">
                        <span class="ad-cap-big">{{ $booked }} / {{ $cap }}</span>
                        <span class="ad-cap-unit">booking terjadwal</span>
                    </div>

                    <div class="ad-progress-track">
                        <div class="ad-progress-fill" style="width: {{ $pct }}%;"></div>
                    </div>
                @endif
            </div>

            <div class="ad-cap-list">
                <div class="ad-cap-row">
                    <span class="ad-cap-row-label">Sisa slot tersedia</span>
                    <span class="ad-cap-row-val">{{ $todayWorkshopStatus['available'] ?? 0 }}</span>
                </div>
                <div class="ad-cap-row">
                    <span class="ad-cap-row-label">Pekerjaan workshop aktif</span>
                    <span class="ad-cap-row-val">{{ $stats['active_workshop_jobs'] }}</span>
                </div>
                <div class="ad-cap-row">
                    <span class="ad-cap-row-label">Status operasional</span>
                    <a href="{{ route('admin.workshop-slots.index', ['date' => now()->toDateString()]) }}" class="ad-cap-row-val" style="color: #D2FF28; text-decoration: none;">
                        {{ $todayWorkshopStatus['label'] }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Bottom Card: Aktivitas & Pesanan Terbaru --}}
    <div class="ad-recent-card">
        <div class="ad-card-head">
            <div>
                <h2 class="ad-card-title">Aktivitas &amp; Pesanan Terbaru</h2>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="ad-btn-outline">
                Lihat semua pesanan
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="ad-empty">
                <div style="font-weight: 800; color: #141414;">Belum ada pesanan.</div>
                <div style="font-size: 11px; margin-top: 0.25rem;">Pesanan yang dibuat oleh customer akan muncul di sini.</div>
            </div>
        @else
            <div class="ad-table-wrap">
                <table class="ad-table">
                    <thead>
                        <tr>
                            <th>PESANAN / CUSTOMER</th>
                            <th>AKTIVITAS &amp; LAYANAN</th>
                            <th>STATUS &amp; PEMBAYARAN</th>
                            <th>WAKTU</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            @php
                                $serviceLabel = $order->isCustom()
                                    ? ($order->customDetail?->custom_type_label . ' · ' . $order->customDetail?->vehicle_brand . ' ' . $order->customDetail?->vehicle_model)
                                    : ($order->items->where('item_type', 'service')->pluck('item_name')->join(', ')
                                        ?: ($order->workshopBooking?->service_name ?: ($order->items->pluck('item_name')->join(', ') ?: 'Layanan Audio')));
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" style="font-weight: 800; color: #141414; text-decoration: none;">
                                        {{ $order->order_number }} &middot; {{ $order->customer_name }}
                                    </a>
                                    @if ($order->queue_number)
                                        <span style="margin-left: 6px; font-size: 10px; font-weight: 800; color: #556614; background: #EEF6D0; padding: 1px 6px; border-radius: 999px;">
                                            #{{ $order->formatted_queue_number }}
                                        </span>
                                    @endif
                                </td>
                                <td style="color: #787870;">
                                    {{ $serviceLabel }}
                                    <span style="color: #141414; font-weight: 700;">&middot; {{ $order->status_label }}</span>
                                </td>
                                <td style="color: #787870;">
                                    @if ($order->payment)
                                        <span style="font-weight: 700; color: #141414;">{{ $order->payment->status_label }}</span>
                                    @else
                                        <span>Belum Ada Pembayaran</span>
                                    @endif
                                    <span style="margin-left: 4px;">
                                        ({{ $order->isCustom() && !$order->isPriceDetermined() ? 'Menunggu Penawaran' : 'Rp ' . number_format($order->total, 0, ',', '.') }})
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
                                        <span style="font-weight: 800; color: #141414;">{{ $order->created_at->format('H:i') }}</span>
                                        <a href="{{ route('admin.orders.show', $order) }}" style="font-size: 10.5px; font-weight: 700; color: #556614; text-decoration: none;">
                                            Detail &rarr;
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
