@extends('layouts.customer')
@section('title', 'Dashboard Pembeli — CarTune SCA')

@section('content')
<style>
    /* Customer Dashboard Warm Off-White Canvas */
    #customer-main-content {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #customer-main-content > footer {
        background-color: #F4F5ED !important;
        border-top-color: #E5E6DD !important;
        color: #787870 !important;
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

    .cd-wrap {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* Welcome Hero Card */
    .cd-hero {
        background-color: #0F100D;
        background-image: linear-gradient(95deg, rgba(10, 12, 9, .97), rgba(10, 12, 9, .91) 42%, rgba(10, 12, 9, .48)), url("{{ asset('images/services/pemasangan-head-unit.webp') }}");
        background-position: center, right center;
        background-size: cover;
        border-radius: 16px;
        padding: 1.75rem 1.85rem;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1.25rem;
    }
    @media (min-width: 768px) {
        .cd-hero {
            flex-direction: row;
            align-items: center;
            padding: 2rem 2.25rem;
        }
    }
    .cd-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        background-color: #232815;
        border: 1px solid rgba(210, 255, 40, 0.22);
        border-radius: 9999px;
        padding: 0.3rem 0.75rem;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #D2FF28;
    }
    .cd-hero-dot {
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: #D2FF28;
        display: inline-block;
    }
    .cd-hero-title {
        margin-top: 0.75rem;
        font-size: clamp(1.45rem, 2.3vw, 1.9rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #FFFFFF;
        line-height: 1.2;
    }
    .cd-hero-sub {
        margin-top: 0.4rem;
        font-size: 12px;
        color: #D5D6D0;
        line-height: 1.5;
        max-width: 620px;
    }
    .cd-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
        flex-shrink: 0;
    }
    .cd-btn-lime {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 11.5px;
        font-weight: 800;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .cd-btn-lime:hover {
        background-color: #c4f018;
    }
    .cd-btn-dark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #151712;
        border: 1px solid rgba(255, 255, 255, 0.14);
        color: #FFFFFF;
        font-size: 11.5px;
        font-weight: 700;
        padding: 0.75rem 1.5rem;
        border-radius: 8px;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .cd-btn-dark:hover {
        background-color: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.25);
    }

    /* 4 Stat Cards Row */
    .cd-stats-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (min-width: 640px) {
        .cd-stats-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .cd-stats-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
    .cd-stat-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 112px;
    }
    .cd-stat-label {
        font-size: 10.5px;
        font-weight: 500;
        color: #888880;
    }
    .cd-stat-value {
        margin-top: 0.35rem;
        font-size: 21px;
        font-weight: 800;
        color: #141414;
        line-height: 1.2;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .cd-stat-link {
        margin-top: 0.65rem;
        display: inline-block;
        font-size: 10.5px;
        font-weight: 700;
        color: #8A6D1B;
        text-decoration: none;
    }
    .cd-stat-link:hover {
        text-decoration: underline;
    }

    /* 2 Quick Action Cards Row */
    .cd-quick-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1rem;
    }
    @media (min-width: 768px) {
        .cd-quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .cd-quick-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 14px;
        padding: 1.15rem 1.35rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        text-decoration: none;
        transition: border-color 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
    }
    .cd-quick-card:hover {
        border-color: #CED6AE;
        transform: translateY(-1px);
        box-shadow: 0 8px 20px -10px rgba(0, 0, 0, 0.06);
    }
    .cd-quick-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        color: #787870;
    }
    .cd-quick-title {
        font-size: 13.5px;
        font-weight: 800;
        color: #141414;
        line-height: 1.3;
    }
    .cd-quick-sub {
        margin-top: 0.15rem;
        font-size: 11px;
        color: #888880;
        line-height: 1.4;
    }

    /* Recent Orders Table Card */
    .cd-orders-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.35rem 1.5rem;
    }
    .cd-orders-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    .cd-orders-title {
        font-size: 15px;
        font-weight: 800;
        color: #141414;
    }
    .cd-orders-all {
        font-size: 10.5px;
        font-weight: 700;
        color: #8A6D1B;
        text-decoration: none;
    }
    .cd-orders-all:hover {
        text-decoration: underline;
    }

    .cd-table-wrap {
        overflow-x: auto;
    }
    .cd-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .cd-table thead tr {
        background-color: #F3F4EC;
    }
    .cd-table thead th {
        padding: 0.7rem 1rem;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #7A7A70;
    }
    .cd-table thead th:first-child {
        border-top-left-radius: 8px;
        border-bottom-left-radius: 8px;
    }
    .cd-table thead th:last-child {
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
    }
    .cd-table tbody tr {
        border-bottom: 1px solid #F0F0EA;
        transition: background-color 0.15s ease;
    }
    .cd-table tbody tr:last-child {
        border-bottom: none;
    }
    .cd-table tbody tr:hover {
        background-color: #FAFAF7;
    }
    .cd-table tbody td {
        padding: 1.15rem 1rem;
        font-size: 11px;
        color: #262624;
        vertical-align: middle;
        white-space: nowrap;
    }

    .cd-order-num {
        font-weight: 800;
        color: #141414;
    }
    .cd-type-layanan {
        color: #0D9488;
        font-weight: 700;
    }
    .cd-type-custom {
        color: #7C3AED;
        font-weight: 700;
    }
    .cd-type-hybrid {
        color: #B45309;
        font-weight: 700;
    }
    .cd-type-produk {
        color: #0284C7;
        font-weight: 700;
    }

    .cd-status-warn {
        color: #B45309;
        font-weight: 700;
    }
    .cd-status-success {
        color: #0D9488;
        font-weight: 700;
    }
    .cd-status-info {
        color: #2563EB;
        font-weight: 700;
    }
    .cd-status-danger {
        color: #E11D48;
        font-weight: 700;
    }
    .cd-status-muted {
        color: #787870;
        font-weight: 600;
    }

    .cd-action-link {
        color: #262624;
        font-weight: 700;
        text-decoration: none;
        font-size: 11px;
        margin-left: 0.5rem;
    }
    .cd-action-link:hover {
        color: #556614;
        text-decoration: underline;
    }
    .cd-action-pay {
        display: inline-block;
        background-color: #D2FF28;
        color: #141414;
        font-weight: 800;
        font-size: 10px;
        padding: 0.3rem 0.65rem;
        border-radius: 6px;
        text-decoration: none;
    }
    .cd-action-pay:hover {
        background-color: #c4f018;
    }

    /* Empty Orders State */
    .cd-empty {
        border: 1px dashed #DCDDD4;
        border-radius: 12px;
        padding: 2.5rem 1rem;
        text-align: center;
        color: #787870;
    }

    /* Bottom Help Banner */
    .cd-help-banner {
        background-color: #0F100D;
        border-radius: 14px;
        padding: 1.15rem 1.5rem;
        color: #FFFFFF;
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    @media (min-width: 768px) {
        .cd-help-banner {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }
    .cd-help-title {
        font-size: 11.5px;
        font-weight: 800;
        color: #FFFFFF;
    }
    .cd-help-desc {
        font-size: 11px;
        color: #9A9A92;
    }
    .cd-help-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 11.5px;
        font-weight: 800;
        padding: 0.65rem 2.25rem;
        border-radius: 8px;
        text-decoration: none;
        flex-shrink: 0;
        transition: background-color 0.15s ease;
    }
    .cd-help-btn:hover {
        background-color: #c4f018;
    }
</style>

<div class="cd-wrap">
    <span class="sr-only">Area Pembeli CarTune SCA</span>

    {{-- 1. Welcome Hero Card --}}
    <div class="cd-hero">
        <div>
            <span class="cd-hero-badge">
                <span class="cd-hero-dot"></span>
                AREA PELANGGAN SCA AUDIO
            </span>
            <h1 class="cd-hero-title">
                Selamat Datang, {{ $user->name }}!
            </h1>
            <p class="cd-hero-sub">
                Kelola pemesanan layanan audio mobil Anda, pantau status pembayaran, dan lihat jadwal workshop.
            </p>
        </div>
        <div class="cd-hero-actions">
            <a href="{{ route('services.index') }}" class="cd-btn-lime">
                Layanan Bengkel &rarr;
            </a>
            <a href="{{ route('gallery.index') }}" class="cd-btn-dark">
                Galeri Workshop
            </a>
        </div>
    </div>

    {{-- 2. Stats Cards Grid --}}
    <div class="cd-stats-grid">
        {{-- Total Pesanan --}}
        <div class="cd-stat-card">
            <div>
                <div class="cd-stat-label">Total Pesanan</div>
                <div class="cd-stat-value">{{ $totalOrdersCount }}</div>
            </div>
            <a href="{{ route('orders.index') }}" class="cd-stat-link">
                Lihat riwayat pesanan &rarr;
            </a>
        </div>

        {{-- Menunggu Pembayaran --}}
        <div class="cd-stat-card">
            <div>
                <div class="cd-stat-label">Menunggu Pembayaran</div>
                <div class="cd-stat-value">{{ $unpaidOrdersCount }}</div>
            </div>
            @if ($unpaidOrdersCount > 0)
                <a href="{{ route('orders.index') }}" class="cd-stat-link">
                    Selesaikan pembayaran &rarr;
                </a>
            @else
                <a href="{{ route('orders.index') }}" class="cd-stat-link">
                    Semua lunas &rarr;
                </a>
            @endif
        </div>

        {{-- Keranjang Belanja --}}
        <div class="cd-stat-card">
            <div>
                <div class="cd-stat-label">Keranjang Belanja</div>
                <div class="cd-stat-value">{{ $cartCount }} layanan</div>
            </div>
            <a href="{{ route('cart.index') }}" class="cd-stat-link">
                Buka keranjang &rarr;
            </a>
        </div>

        {{-- Akun Terdaftar --}}
        <div class="cd-stat-card">
            <div class="min-w-0">
                <div class="cd-stat-label">Akun Terdaftar</div>
                <div class="cd-stat-value" title="{{ $user->email }}">
                    {{ \Illuminate\Support\Str::words($user->name, 2, '') }}
                </div>
            </div>
            <a href="{{ route('profile') }}" class="cd-stat-link">
                Pengaturan profil &rarr;
            </a>
        </div>
    </div>

    {{-- 3. Quick Action Cards --}}
    <div class="cd-quick-grid">
        <a href="{{ route('services.index') }}" class="cd-quick-card">
            <span class="cd-quick-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#888880" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>
                </svg>
            </span>
            <div>
                <h2 class="cd-quick-title">Layanan &amp; Instalasi Workshop</h2>
                <p class="cd-quick-sub">Instalasi audio, custom box, peredam kabin, dan DSP tuning profesional.</p>
            </div>
        </a>

        <a href="{{ route('gallery.index') }}" class="cd-quick-card">
            <span class="cd-quick-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#B5DF14" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="3" ry="3"/>
                    <circle cx="12" cy="12" r="2.5" fill="#B5DF14"/>
                </svg>
            </span>
            <div>
                <h2 class="cd-quick-title">Galeri Kegiatan Workshop</h2>
                <p class="cd-quick-sub">Dokumentasi hasil pengerjaan, instalasi audio, dan aktivitas workshop.</p>
            </div>
        </a>
    </div>

    {{-- 4. Recent Orders Section --}}
    <div class="cd-orders-card">
        <div class="cd-orders-header">
            <h2 class="cd-orders-title">Pesanan Terakhir</h2>
            <a href="{{ route('orders.index') }}" class="cd-orders-all">
                Lihat Seluruh Pesanan &rarr;
            </a>
        </div>

        @if ($recentOrders->isEmpty())
            <div class="cd-empty">
                <p style="font-size: 13px; font-weight: 700; color: #141414;">Belum ada riwayat pesanan.</p>
                <p style="font-size: 11.5px; margin-top: 0.25rem;">Mulai pesan layanan workshop CarTune SCA.</p>
                <div style="margin-top: 0.9rem;">
                    <a href="{{ route('services.index') }}" class="cd-btn-lime" style="padding: 0.55rem 1.25rem;">
                        Pilih Layanan
                    </a>
                </div>
            </div>
        @else
            {{-- Desktop Table View --}}
            <div class="hidden md:block cd-table-wrap">
                <table class="cd-table">
                    <thead>
                        <tr>
                            <th>NO. PESANAN</th>
                            <th>TANGGAL</th>
                            <th>TIPE</th>
                            <th>TOTAL</th>
                            <th>STATUS PESANAN</th>
                            <th>STATUS PEMBAYARAN</th>
                            <th style="text-align: right;">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentOrders as $order)
                            @php
                                $orderStatusColor = match($order->status) {
                                    'completed' => 'cd-status-success',
                                    'cancelled' => 'cd-status-danger',
                                    default => 'cd-status-warn',
                                };
                                $paymentStatusLabel = $order->payment
                                    ? $order->payment->status_label
                                    : ($order->isCustom() ? 'Belum Ditentukan' : 'Menunggu Pembayaran');
                                $paymentStatusColor = 'cd-status-muted';
                                if ($order->payment) {
                                    $paymentStatusColor = match($order->payment->payment_status) {
                                        'paid' => 'cd-status-success',
                                        'pending_verification' => 'cd-status-info',
                                        'rejected', 'failed' => 'cd-status-danger',
                                        default => 'cd-status-warn',
                                    };
                                }
                            @endphp
                            <tr>
                                <td class="cd-order-num">
                                    {{ $order->order_number }}
                                </td>
                                <td style="color: #555550;">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>
                                <td>
                                    @if ($order->isCustom())
                                        <span class="cd-type-custom">Custom</span>
                                    @elseif ($order->isHybrid())
                                        <span class="cd-type-hybrid">Hybrid</span>
                                    @elseif ($order->isProductOnly())
                                        <span class="cd-type-produk">Produk</span>
                                    @else
                                        <span class="cd-type-layanan">Layanan</span>
                                    @endif
                                </td>
                                <td style="font-weight: 800; color: #141414;">
                                    @if ($order->isCustom() && !$order->isPriceDetermined())
                                        <span class="cd-status-warn" style="font-style: italic; font-weight: 600;">Menunggu Penawaran</span>
                                    @else
                                        Rp {{ number_format($order->total, 0, ',', '.') }}
                                    @endif
                                </td>
                                <td>
                                    <span class="{{ $orderStatusColor }}">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                                <td>
                                    <span class="{{ $paymentStatusColor }}">
                                        {{ $paymentStatusLabel }}
                                    </span>
                                </td>
                                <td style="text-align: right;">
                                    @if ($order->isServiceOrder() && (!$order->payment || !$order->payment->isPaid()))
                                        <a href="{{ route('payment.show', $order) }}" class="cd-action-pay">
                                            Bayar
                                        </a>
                                    @endif
                                    <a href="{{ route('orders.show', $order) }}" class="cd-action-link">
                                        Rincian &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards View --}}
            <div class="block md:hidden space-y-3">
                @foreach ($recentOrders as $order)
                    <div style="border: 1px solid #E6E7DF; border-radius: 12px; padding: 0.9rem; background: #FAFAF7; font-size: 11.5px;">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #EAEAE2; padding-bottom: 0.5rem; margin-bottom: 0.5rem;">
                            <div>
                                <div style="font-weight: 800; color: #141414;">{{ $order->order_number }}</div>
                                <div style="font-size: 10.5px; color: #787870;">{{ $order->created_at->format('d M Y H:i') }}</div>
                            </div>
                            <div style="font-weight: 800; color: #141414;">
                                @if ($order->isCustom() && !$order->isPriceDetermined())
                                    <span class="cd-status-warn" style="font-style: italic;">Menunggu Penawaran</span>
                                @else
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                @endif
                            </div>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.35rem;">
                            <span style="color: #787870;">Status Pesanan:</span>
                            <span style="font-weight: 700; color: #141414;">{{ $order->status_label }}</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.65rem;">
                            <span style="color: #787870;">Pembayaran:</span>
                            <span style="font-weight: 700; color: #2563EB;">
                                {{ $order->payment ? $order->payment->status_label : ($order->isCustom() ? 'Belum Ditentukan' : 'Menunggu Pembayaran') }}
                            </span>
                        </div>
                        <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                            @if ($order->isServiceOrder() && (!$order->payment || !$order->payment->isPaid()))
                                <a href="{{ route('payment.show', $order) }}" class="cd-action-pay">
                                    Bayar
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="cd-action-link">
                                Rincian &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- 5. Bottom Help Banner --}}
    @php
        $waRaw = \App\Models\BusinessSetting::get('whatsapp_number', '');
        $waDigits = preg_replace('/[^0-9]/', '', (string) $waRaw);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        $helpUrl = $waDigits !== '' ? "https://wa.me/{$waDigits}" : route('orders.index');
    @endphp
    <div class="cd-help-banner">
        <div class="cd-help-title">Butuh bantuan terkait pesanan?</div>
        <div class="cd-help-desc">Tim SCA Audio siap membantu terkait layanan, pembayaran, dan jadwal workshop Anda.</div>
        <div>
            <a href="{{ $helpUrl }}" @if($waDigits !== '') target="_blank" rel="noopener noreferrer" @endif class="cd-help-btn">
                Hubungi Admin
            </a>
        </div>
    </div>
</div>
@endsection
