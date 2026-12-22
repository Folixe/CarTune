@php
    $isCustomerLayout = auth()->check() && auth()->user()->hasRole('pembeli');
    $shopName = \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA');
@endphp
@extends($isCustomerLayout ? 'layouts.customer' : 'layouts.app')
@section('title', 'Layanan Kami — CarTune SCA')
@section('meta_description', 'Layanan instalasi, audio custom, peredaman kabin, dan tuning audio mobil CarTune SCA / SCA Audio Purwokerto.')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .srv-page-wrapper {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #141414;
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

    @if (!$isCustomerLayout)
    /* Full-bleed public layout matching design reference */
    body {
        background-color: #F7F7F2 !important;
        color: #141414 !important;
    }
    body > header,
    body > footer {
        display: none !important;
    }
    body > main {
        max-width: none !important;
        width: 100% !important;
        padding: 0 !important;
        margin: 0 !important;
    }
    @else
    /* Customer dashboard layout adaptation with warm off-white surface */
    #customer-main-content {
        background-color: #F7F7F2 !important;
        color: #141414 !important;
    }
    #customer-main-content > footer {
        background-color: #F7F7F2 !important;
        border-top-color: #E6E6DF !important;
        color: #70706A !important;
    }
    @endif

    /* Top utility bar (Public / Guest view) */
    .srv-topbar {
        background-color: #060606;
        color: #D2FF28;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        text-align: center;
        padding: 0.45rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* Main Navbar (Public / Guest view) */
    .srv-navbar {
        background-color: #0F0F0F;
        color: #FFFFFF;
        position: sticky;
        top: 0;
        z-index: 50;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }
    .srv-navbar-inner {
        max-width: 1360px;
        margin: 0 auto;
        padding: 0.85rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    @media (min-width: 1024px) {
        .srv-navbar-inner {
            padding: 0.85rem 2.75rem;
        }
    }
    .srv-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        text-decoration: none;
        color: #FFFFFF;
    }
    .srv-brand-icon {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background-color: #D2FF28;
        display: inline-block;
        flex-shrink: 0;
    }
    .srv-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.05;
    }
    .srv-brand-title {
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #FFFFFF;
    }
    .srv-brand-sub {
        font-size: 8.5px;
        font-weight: 600;
        letter-spacing: 0.16em;
        color: #A3A3A3;
    }

    .srv-nav-links {
        display: none;
        align-items: center;
        gap: 2rem;
        font-size: 12px;
        font-weight: 600;
    }
    @media (min-width: 1024px) {
        .srv-nav-links {
            display: flex;
        }
    }
    .srv-nav-link {
        color: #E5E5E5;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .srv-nav-link:hover {
        color: #D2FF28;
    }
    .srv-nav-link.active {
        color: #D2FF28;
        font-weight: 700;
    }

    .srv-btn-lime-nav {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #111111;
        font-weight: 700;
        font-size: 12px;
        padding: 0.55rem 1.75rem;
        border-radius: 7px;
        text-decoration: none;
        transition: background-color 0.15s ease, transform 0.1s ease;
        border: none;
        cursor: pointer;
    }
    .srv-btn-lime-nav:hover {
        background-color: #c4f018;
    }

    .srv-mobile-toggle {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.45rem;
        border-radius: 7px;
        color: #E5E5E5;
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.12);
        cursor: pointer;
    }
    @media (min-width: 1024px) {
        .srv-mobile-toggle {
            display: none;
        }
    }
    .srv-mobile-menu {
        display: none;
        background-color: #121212;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 0.85rem 1.5rem 1.1rem;
    }
    .srv-mobile-menu.open {
        display: block;
    }
    .srv-mobile-menu a {
        display: block;
        padding: 0.55rem 0;
        font-size: 13px;
        font-weight: 600;
        color: #E5E5E5;
        text-decoration: none;
    }
    .srv-mobile-menu a.active {
        color: #D2FF28;
    }

    /* Main Content Container */
    .srv-container {
        max-width: 1360px;
        margin: 0 auto;
        padding: {{ $isCustomerLayout ? '0.25rem 0 2.5rem' : '1.35rem 1.5rem 4rem' }};
    }
    @if (!$isCustomerLayout)
    @media (min-width: 1024px) {
        .srv-container {
            padding: 1.5rem 2.75rem 4.5rem;
        }
    }
    @endif

    /* Header Headings */
    .srv-eyebrow {
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #657A16;
    }
    .srv-heading {
        margin-top: 0.2rem;
        font-size: clamp(1.5rem, 2.4vw, 1.95rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }
    .srv-subtitle {
        margin-top: 0.35rem;
        font-size: 12.5px;
        color: #70706A;
        line-height: 1.5;
    }

    /* Search Bar Form */
    .srv-search-form {
        margin-top: 1.25rem;
        margin-bottom: 1.5rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }
    @media (min-width: 640px) {
        .srv-search-form {
            flex-direction: row;
            align-items: center;
        }
    }
    .srv-search-input {
        width: 100%;
        max-width: 470px;
        background-color: #F3F4EC;
        border: 1px solid #E2E4D8;
        border-radius: 8px;
        padding: 0.625rem 0.95rem;
        font-size: 12px;
        font-weight: 500;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .srv-search-input::placeholder {
        color: #8E8E86;
    }
    .srv-search-input:focus {
        border-color: #9BB824;
        background-color: #FFFFFF;
    }
    .srv-search-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 12px;
        font-weight: 800;
        padding: 0.625rem 2.1rem;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
        flex-shrink: 0;
    }
    .srv-search-btn:hover {
        background-color: #c4f018;
    }
    .srv-search-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        font-weight: 600;
        color: #657A16;
        text-decoration: none;
        padding: 0.5rem 0.65rem;
    }
    .srv-search-reset:hover {
        text-decoration: underline;
    }

    /* 4-Column Service Grid */
    .srv-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.25rem;
    }
    @media (min-width: 640px) {
        .srv-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .srv-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    /* Service Card */
    .srv-card {
        background-color: #FFFFFF;
        border: 1px solid #E8E8E2;
        border-radius: 16px;
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .srv-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px -10px rgba(0, 0, 0, 0.07);
        border-color: #D5DFB2;
    }

    .srv-card-visual {
        height: 155px;
        border-radius: 11px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        text-decoration: none;
    }
    .srv-card-visual.light-sage {
        background-color: #E7ECDC;
    }
    .srv-card-visual.dark-charcoal {
        background-color: #1F241B;
    }
    .srv-card-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    .srv-card:hover .srv-card-visual img {
        transform: scale(1.04);
    }

    .srv-badge-wrap {
        margin-top: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
    }
    .srv-badge {
        display: inline-block;
        background-color: #EEF2DE;
        color: #556614;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 0.25rem 0.65rem;
        border-radius: 9999px;
    }

    .srv-card-title {
        margin-top: 0.55rem;
        font-size: 14.5px;
        font-weight: 800;
        color: #141414;
        line-height: 1.3;
    }
    .srv-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .srv-card-title a:hover {
        color: #4D5E10;
    }

    .srv-card-desc {
        margin-top: 0.4rem;
        font-size: 11px;
        color: #74746E;
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .srv-card-footer {
        margin-top: 1.1rem;
        padding-top: 0.75rem;
        border-top: 1px solid #F0F0EA;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .srv-price-label {
        font-size: 9.5px;
        color: #8A8A82;
        font-weight: 500;
    }
    .srv-price-value {
        font-size: 14px;
        font-weight: 800;
        color: #141414;
        margin-top: 0.05rem;
    }

    .srv-cart-form {
        margin: 0;
        flex-shrink: 0;
    }
    .srv-btn-cart {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 10.5px;
        font-weight: 800;
        line-height: 1.2;
        padding: 0.45rem 0.9rem;
        min-width: 88px;
        border-radius: 7px;
        border: none;
        text-decoration: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .srv-btn-cart:hover {
        background-color: #c4f018;
    }

    /* Empty state */
    .srv-empty {
        background-color: #FFFFFF;
        border: 1px dashed #D6D8CC;
        border-radius: 16px;
        padding: 3.5rem 1.5rem;
        text-align: center;
        color: #70706A;
        font-size: 13px;
    }

    /* Pagination wrapper adaptation for light background */
    .srv-pagination {
        margin-top: 2rem;
    }

    /* Filter Pills & Custom CTA Banner */
    .srv-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        margin-top: 1.25rem;
        margin-bottom: 1.5rem;
    }
    .srv-toolbar .srv-search-form {
        margin: 0;
        flex: 1 1 320px;
    }
    .srv-filter-tabs {
        display: flex;
        width: 100%;
        gap: 0.3rem;
        background-color: #ECECE3;
        padding: 0.3rem;
        border-radius: 10px;
    }
    .srv-filter-tab {
        flex: 1 1 0;
        border: none;
        background: transparent;
        color: #5E5E57;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        padding: 0.5rem 0.35rem;
        border-radius: 7px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    @media (min-width: 640px) {
        .srv-filter-tabs {
            display: inline-flex;
            flex-wrap: wrap;
            width: auto;
            gap: 0.45rem;
        }
        .srv-filter-tab {
            flex: none;
            padding: 0.45rem 0.9rem;
        }
    }
    .srv-filter-tab:hover {
        color: #141414;
    }
    .srv-filter-tab.active {
        background-color: #141414;
        color: #D2FF28;
    }

    /* Interactive Customizer Studio */
    .srv-studio {
        margin-top: 2.5rem;
        background-color: #0F100D;
        border-radius: 20px;
        padding: 1.65rem 1.35rem;
        color: #FFFFFF;
        border: 1px solid rgba(210, 255, 40, 0.16);
    }
    @media (min-width: 768px) {
        .srv-studio {
            padding: 2rem 2.15rem;
        }
    }
    .srv-studio-head {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 1rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }
    .srv-studio-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #D2FF28;
    }
    .srv-studio-title {
        margin-top: 0.3rem;
        font-size: clamp(1.25rem, 2vw, 1.65rem);
        font-weight: 800;
        color: #FFFFFF;
        letter-spacing: -0.02em;
    }
    .srv-studio-sub {
        margin-top: 0.3rem;
        font-size: 11.5px;
        color: #A8A89E;
        max-width: 640px;
        line-height: 1.5;
    }
    .srv-preset-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        margin-top: 1rem;
    }
    .srv-preset-btn {
        background-color: #1B1D16;
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #E5E5DC;
        font-size: 10.5px;
        font-weight: 700;
        padding: 0.42rem 0.85rem;
        border-radius: 9999px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .srv-preset-btn:hover,
    .srv-preset-btn.active {
        background-color: rgba(210, 255, 40, 0.15);
        border-color: #D2FF28;
        color: #D2FF28;
    }
    .srv-studio-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.5rem;
        margin-top: 1.35rem;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .srv-studio-grid {
            grid-template-columns: minmax(0, 1fr) 340px;
        }
    }
    .srv-studio-group-label {
        font-size: 9.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.07em;
        color: #9FA395;
        margin-bottom: 0.55rem;
        display: block;
    }
    .srv-chip-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
    }
    .srv-chip {
        background-color: #191B15;
        border: 1px solid rgba(255, 255, 255, 0.11);
        color: #D9D9D0;
        font-size: 11px;
        font-weight: 600;
        padding: 0.48rem 0.85rem;
        border-radius: 9px;
        cursor: pointer;
        transition: all 0.15s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .srv-chip:hover {
        border-color: rgba(210, 255, 40, 0.5);
        color: #FFFFFF;
    }
    .srv-chip.active {
        background-color: #D2FF28;
        border-color: #D2FF28;
        color: #111111;
        font-weight: 800;
    }
    .srv-stepper-card {
        background-color: #171913;
        border: 1px solid rgba(255, 255, 255, 0.09);
        border-radius: 11px;
        padding: 0.75rem 0.9rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .srv-stepper-controls {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
    }
    .srv-stepper-btn {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background-color: #23261E;
        color: #FFFFFF;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.12s ease;
    }
    .srv-stepper-btn:hover {
        border-color: #D2FF28;
        color: #D2FF28;
    }
    .srv-stepper-val {
        min-width: 26px;
        text-align: center;
        font-size: 13px;
        font-weight: 800;
        color: #D2FF28;
    }
    .srv-studio-summary {
        background-color: #171913;
        border: 1px solid rgba(210, 255, 40, 0.25);
        border-radius: 15px;
        padding: 1.35rem;
        position: sticky;
        top: 5rem;
    }
    .srv-summary-price {
        font-size: 1.45rem;
        font-weight: 800;
        color: #D2FF28;
        margin-top: 0.25rem;
        line-height: 1.2;
    }
    .srv-summary-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 0.85rem;
    }
    .srv-summary-tag {
        background-color: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.09);
        color: #D4D4CA;
        font-size: 10px;
        font-weight: 600;
        padding: 0.22rem 0.55rem;
        border-radius: 9999px;
    }
    .srv-studio-cta {
        margin-top: 1.15rem;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        background-color: #D2FF28;
        color: #111111;
        font-size: 12px;
        font-weight: 800;
        padding: 0.78rem 1.25rem;
        border-radius: 9px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .srv-studio-cta:hover {
        background-color: #c4f018;
    }
</style>

<div class="srv-page-wrapper">
    <span class="sr-only">Layanan Kami</span>

    @if (!$isCustomerLayout)
        {{-- Top Utility Bar --}}
        <div class="srv-topbar">
            BOOKING ONLINE &bull; BAYAR AMAN &bull; KUNJUNGI BENGKEL KAMI
        </div>

        {{-- Main Public Navbar --}}
        <header class="srv-navbar">
            <div class="srv-navbar-inner">
                @php
                    $brandHome = route('home');
                    if (auth()->check()) {
                        $brandHome = auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard');
                    }
                @endphp
                <a href="{{ $brandHome }}" class="srv-brand" title="{{ $shopName }}">
                    <span class="srv-brand-icon"></span>
                    <span class="srv-brand-text">
                        <span class="srv-brand-title">SCA</span>
                        <span class="srv-brand-sub">AUDIO</span>
                    </span>
                </a>

                <nav class="srv-nav-links" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}" class="srv-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('services.index') }}" class="srv-nav-link active">Layanan</a>
                    <a href="{{ route('gallery.index') }}" class="srv-nav-link {{ request()->routeIs('gallery.*') ? 'active' : '' }}">Galeri</a>
                    <a href="{{ route('home') }}#lokasi-bengkel" class="srv-nav-link">Tentang/Kontak</a>

                    @auth
                        <a href="{{ route('cart.index') }}" class="srv-nav-link">
                            Keranjang
                            @if($cartCount = auth()->user()->cart?->totalQuantity())
                                <span style="margin-left: 4px; background: #D2FF28; color: #111; padding: 1px 6px; border-radius: 999px; font-size: 10px; font-weight: 800;">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('orders.index') }}" class="srv-nav-link">Pesanan</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="srv-btn-lime-nav">Dashboard Admin</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="srv-btn-lime-nav">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="srv-btn-lime-nav">Masuk</a>
                    @endauth
                </nav>

                <button type="button" class="srv-mobile-toggle" onclick="document.getElementById('srv-mobile-nav').classList.toggle('open')" aria-label="Toggle Navigation">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="srv-mobile-nav" class="srv-mobile-menu">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('services.index') }}" class="active">Layanan</a>
                <a href="{{ route('gallery.index') }}">Galeri</a>
                <a href="{{ route('home') }}#lokasi-bengkel">Tentang/Kontak</a>
                @auth
                    <a href="{{ route('cart.index') }}">Keranjang</a>
                    <a href="{{ route('orders.index') }}">Pesanan</a>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" style="color: #D2FF28;">Dashboard Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" style="color: #D2FF28;">Dashboard</a>
                    @endif
                @else
                    <div style="margin-top: 0.65rem;">
                        <a href="{{ route('login') }}" class="srv-btn-lime-nav" style="width: 100%; text-align: center;">Masuk</a>
                    </div>
                @endauth
            </div>
        </header>
    @endif

    <div class="srv-container">
        @if (!$isCustomerLayout)
            @include('partials.flash')
        @endif

        {{-- Page Header --}}
        <div style="display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:1rem;">
            <div>
                <div class="srv-eyebrow">LAYANAN BENGKEL SCA AUDIO</div>
                <h1 class="srv-heading">Pilih Layanan Sesuai Kebutuhan</h1>
                <p class="srv-subtitle">
                    @guest
                        Lihat pilihan jasa audio mobil atau simulasikan paket custom Anda. Masuk terlebih dahulu untuk memasukkan layanan ke keranjang atau mengirim pengajuan custom.
                    @else
                        Pilih jasa standar untuk ditambahkan ke keranjang, atau susun paket audio dan interior sesuai kebutuhan Anda.
                    @endguest
                </p>
            </div>
            <a href="#customizer-studio" class="srv-btn-lime-nav" style="flex-shrink:0;">
                Rancang Paket Custom
            </a>
        </div>

        {{-- Search & Interactive Filter Toolbar --}}
        <div class="srv-toolbar">
            <form method="GET" action="{{ route('services.index') }}" class="srv-search-form">
                <input
                    id="service-search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari jasa atau layanan..."
                    class="srv-search-input"
                >
                <button type="submit" class="srv-search-btn">Cari</button>
                @if (request()->filled('search'))
                    <a href="{{ route('services.index') }}" class="srv-search-reset">Reset</a>
                @endif
            </form>

            <div class="srv-filter-tabs" role="tablist" aria-label="Filter tipe layanan">
                <button type="button" class="srv-filter-tab active" data-filter="all">Semua Layanan</button>
                <button type="button" class="srv-filter-tab" data-filter="fixed">Jasa Standar</button>
                <button type="button" class="srv-filter-tab" data-filter="custom">Layanan Custom</button>
            </div>
        </div>

        {{-- Services Grid --}}
        @if ($services->isEmpty())
            <div class="srv-empty">
                Layanan tidak ditemukan.
            </div>
        @else
            <div class="srv-grid">
                @foreach ($services as $index => $service)
                    @php
                        $haystack = strtolower(($service->name ?? '') . ' ' . ($service->category ?? ''));
                        if (str_contains($haystack, 'dsp') || str_contains($haystack, 'tuning') || str_contains($haystack, 'custom')) {
                            $visualVariant = 3; // Dark equalizer bars
                        } elseif (str_contains($haystack, 'head unit') || str_contains($haystack, 'peredam') || str_contains($haystack, 'tv') || str_contains($haystack, 'android')) {
                            $visualVariant = 2; // Horizontal head unit / module
                        } elseif (str_contains($haystack, 'subwoofer') || str_contains($haystack, 'amplifier') || str_contains($haystack, 'power')) {
                            $visualVariant = 1; // Dual subwoofer
                        } elseif (str_contains($haystack, 'speaker')) {
                            $visualVariant = 0; // Speaker cone
                        } else {
                            $visualVariant = $index % 4;
                        }
                        $imageUrl = $service->imageUrl();
                        $isDarkCardVisual = ($visualVariant === 3) && ! $imageUrl;
                    @endphp
                    <div class="srv-card" data-pricing-type="{{ $service->isFixedPrice() && $service->price !== null ? 'fixed' : 'custom' }}">
                        <div>
                            <a href="{{ route('services.show', $service) }}" class="srv-card-visual {{ $isDarkCardVisual ? 'dark-charcoal' : 'light-sage' }}">
                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="{{ $service->name }}" loading="lazy" decoding="async">
                                @else
                                    @if ($visualVariant === 0)
                                        {{-- Graphic 1: Speaker Cone --}}
                                        <svg width="88" height="88" viewBox="0 0 88 88" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="6" y="6" width="76" height="76" rx="14" fill="#121510"/>
                                            <circle cx="44" cy="44" r="26" stroke="#3F4736" stroke-width="4.5"/>
                                            <circle cx="44" cy="44" r="3.5" fill="#D2FF28"/>
                                        </svg>
                                    @elseif ($visualVariant === 1)
                                        {{-- Graphic 2: Dual Subwoofer --}}
                                        <svg width="116" height="68" viewBox="0 0 116 68" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="38" cy="34" r="26" fill="#121510"/>
                                            <circle cx="78" cy="34" r="26" fill="#121510"/>
                                            <circle cx="38" cy="34" r="11.5" fill="#D2FF28"/>
                                            <circle cx="78" cy="34" r="11.5" fill="#D2FF28"/>
                                        </svg>
                                    @elseif ($visualVariant === 2)
                                        {{-- Graphic 3: Head Unit / Peredam Module --}}
                                        <svg width="140" height="58" viewBox="0 0 140 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="10" y="10" width="114" height="38" rx="9" fill="#121510"/>
                                            <rect x="22" y="19" width="28" height="18" rx="3.5" fill="#D2FF28"/>
                                            <circle cx="72" cy="28" r="5" fill="#6E7368"/>
                                            <circle cx="90" cy="28" r="5" fill="#6E7368"/>
                                            <circle cx="108" cy="28" r="5" fill="#6E7368"/>
                                            <circle cx="124" cy="28" r="5" fill="#6E7368"/>
                                        </svg>
                                    @else
                                        {{-- Graphic 4: Equalizer / DSP Bars --}}
                                        <svg width="132" height="58" viewBox="0 0 132 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="6" y="6" width="120" height="46" rx="10" fill="#11140E"/>
                                            <rect x="22" y="17" width="8" height="24" rx="3" fill="#D2FF28"/>
                                            <rect x="39" y="17" width="8" height="24" rx="3" fill="#6E7B35"/>
                                            <rect x="56" y="17" width="8" height="24" rx="3" fill="#D2FF28"/>
                                            <rect x="73" y="17" width="8" height="24" rx="3" fill="#D2FF28"/>
                                            <rect x="90" y="17" width="8" height="24" rx="3" fill="#6E7B35"/>
                                            <rect x="107" y="17" width="8" height="24" rx="3" fill="#525A3C"/>
                                        </svg>
                                    @endif
                                @endif
                            </a>

                            <div class="srv-badge-wrap">
                                <span class="srv-badge">{{ $service->category ?: 'LAYANAN AUDIO' }}</span>
                            </div>

                            <h2 class="srv-card-title">
                                <a href="{{ route('services.show', $service) }}">{{ $service->name }}</a>
                            </h2>

                            <p class="srv-card-desc">
                                {{ $service->description ?: 'Layanan instalasi dan tuning audio mobil profesional oleh teknisi berpengalaman CarTune SCA.' }}
                            </p>
                        </div>

                        <div class="srv-card-footer">
                            <div>
                                <div class="srv-price-label">Harga jasa</div>
                                <div class="srv-price-value">
                                    {{ $service->isFixedPrice() && $service->price !== null ? 'Rp ' . number_format($service->price, 0, ',', '.') : 'Harga sesuai konsultasi' }}
                                </div>
                            </div>

                            @if ($service->isFixedPrice() && $service->price !== null)
                                <form method="POST" action="{{ route('cart.add-service') }}" class="srv-cart-form">
                                    @csrf
                                    <input type="hidden" name="service_id" value="{{ $service->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="srv-btn-cart" title="Tambah {{ $service->name }} ke Keranjang">
                                        Tambah ke<br>Keranjang
                                        <span class="sr-only">+ Keranjang</span>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('services.show', $service) }}" class="srv-btn-cart">
                                    Lihat<br>Detail
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="srv-pagination">
                {{ $services->links() }}
            </div>
        @endif

        {{-- INTERACTIVE CUSTOMIZER STUDIO --}}
        <section id="customizer-studio" class="srv-studio" aria-labelledby="studio-heading">
            <div class="srv-studio-head">
                <div>
                    <div class="srv-studio-eyebrow">STUDIO KUSTOMISASI</div>
                    <h2 id="studio-heading" class="srv-studio-title">Rancang Paket Custom Audio &amp; Interior Anda</h2>
                    <p class="srv-studio-sub">
                        Pilih kategori custom, paket cepat, atau atur komponen secara bebas untuk melihat estimasi biaya.
                    </p>
                </div>
            </div>

            {{-- Quick Presets --}}
            <div class="srv-preset-row" aria-label="Paket cepat custom">
                <span style="font-size:10px; font-weight:800; color:#8E9384; align-self:center; margin-right:4px; text-transform:uppercase; letter-spacing:0.06em;">Preset Cepat:</span>
                <button type="button" class="srv-preset-btn" data-preset="sq_daily">🎵 SQ Harian Nyaman</button>
                <button type="button" class="srv-preset-btn" data-preset="sql_bass">🔊 SQL Bass Bertenaga</button>
                <button type="button" class="srv-preset-btn" data-preset="silent_cabin">🔇 Kabin Senyap Maksimal</button>
                <button type="button" class="srv-preset-btn" data-preset="smart_cabin">📷 Smart Cabin &amp; Kamera 360</button>
                <button type="button" class="srv-preset-btn" data-preset="box_custom">📦 Boks Subwoofer Custom</button>
            </div>

            <div class="srv-studio-grid">
                {{-- Left Controls --}}
                <div style="display:flex; flex-direction:column; gap:1.25rem;">
                    {{-- 1. Kategori Custom --}}
                    <div>
                        <span class="srv-studio-group-label">1. Pilih Kategori Custom</span>
                        <div class="srv-chip-grid" id="st-type-group">
                            @foreach ([
                                'custom_audio' => 'Custom Audio',
                                'upgrade_audio' => 'Upgrade Audio',
                                'boks_subwoofer' => 'Boks Subwoofer',
                                'custom_interior' => 'Custom Interior',
                                'soundproofing' => 'Soundproofing / Peredam',
                                'instalasi_perangkat' => 'Instalasi Perangkat',
                                'tuning_dsp' => 'Tuning DSP & RTA',
                                'aksesori_kamera' => 'Kamera 360 & Ambient',
                            ] as $val => $label)
                                <button type="button" class="srv-chip {{ $val === 'custom_audio' ? 'active' : '' }}" data-st-type="{{ $val }}">{{ $label }}</button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Panel: Non-Box Installation Customizer --}}
                    <div id="st-install-panel" style="display:flex; flex-direction:column; gap:1.2rem;">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- Kepemilikan Perangkat --}}
                            <div>
                                <span class="srv-studio-group-label">2. Sumber Perangkat</span>
                                <div class="srv-chip-grid" id="st-own-group">
                                    <button type="button" class="srv-chip active" data-st-own="0">Beli / Rekomendasi Bengkel</button>
                                    <button type="button" class="srv-chip" data-st-own="1">Bawa Perangkat Sendiri</button>
                                </div>
                            </div>

                            {{-- Tier Perangkat --}}
                            <div id="st-tier-wrap">
                                <span class="srv-studio-group-label">3. Kelas / Tier Perangkat</span>
                                <div class="srv-chip-grid" id="st-tier-group">
                                    <button type="button" class="srv-chip" data-st-tier="entry">Entry / Ekonomis</button>
                                    <button type="button" class="srv-chip active" data-st-tier="mid">Menengah (Mid)</button>
                                    <button type="button" class="srv-chip" data-st-tier="high">Premium / Kompetisi</button>
                                </div>
                            </div>
                        </div>

                        {{-- Karakter Suara --}}
                        <div>
                            <span class="srv-studio-group-label">4. Karakter Suara yang Diinginkan</span>
                            <div class="srv-chip-grid" id="st-char-group">
                                @foreach (\App\Services\CustomInstallationEstimator::SOUND_CHARACTERS as $val => $label)
                                    <button type="button" class="srv-chip {{ $val === 'balanced' ? 'active' : '' }}" data-st-char="{{ $val }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Stepper Speaker & Subwoofer --}}
                        <div>
                            <span class="srv-studio-group-label">5. Jumlah Speaker &amp; Subwoofer</span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="srv-stepper-card">
                                    <div>
                                        <div style="font-size:12px; font-weight:700; color:#FFFFFF;">Speaker Pintu / Pilar</div>
                                        <div style="font-size:10px; color:#8E9384;">0 – 4 pasang (Rp250rb/pasang jasa)</div>
                                    </div>
                                    <div class="srv-stepper-controls">
                                        <button type="button" class="srv-stepper-btn" data-step="speaker" data-delta="-1">−</button>
                                        <span class="srv-stepper-val" id="st-speaker-val">1</span>
                                        <button type="button" class="srv-stepper-btn" data-step="speaker" data-delta="1">+</button>
                                    </div>
                                </div>

                                <div class="srv-stepper-card">
                                    <div>
                                        <div style="font-size:12px; font-weight:700; color:#FFFFFF;">Unit Subwoofer</div>
                                        <div style="font-size:10px; color:#8E9384;">0 – 2 unit subwoofer</div>
                                    </div>
                                    <div class="srv-stepper-controls">
                                        <button type="button" class="srv-stepper-btn" data-step="sub" data-delta="-1">−</button>
                                        <span class="srv-stepper-val" id="st-sub-val">0</span>
                                        <button type="button" class="srv-stepper-btn" data-step="sub" data-delta="1">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Perangkat & Aksesori Tambahan --}}
                        <div>
                            <span class="srv-studio-group-label">6. Perangkat Elektronik &amp; Aksesori Tambahan</span>
                            <div class="srv-chip-grid" id="st-addons-group">
                                <button type="button" class="srv-chip" data-st-addon="amp">Power Amplifier</button>
                                <button type="button" class="srv-chip" data-st-addon="hu">Head Unit Android / CarPlay</button>
                                <button type="button" class="srv-chip" data-st-addon="dsp">Processor DSP + Tuning RTA</button>
                                <button type="button" class="srv-chip" data-st-addon="threeway">Upgrade Speaker 3-Way Aktif</button>
                                <button type="button" class="srv-chip" data-st-addon="cam360">Kamera 360° Bird-View</button>
                                <button type="button" class="srv-chip" data-st-addon="dashcam">Dashcam Depan &amp; Belakang</button>
                                <button type="button" class="srv-chip" data-st-addon="ambient">Ambient Light RGB Kabin</button>
                            </div>
                        </div>

                        {{-- Peredam Kabin --}}
                        <div>
                            <span class="srv-studio-group-label">7. Cakupan Peredam Kabin (Soundproofing)</span>
                            <div class="srv-chip-grid" id="st-damping-group">
                                @foreach (\App\Services\CustomInstallationEstimator::DAMPING_SCOPES as $val => $label)
                                    <button type="button" class="srv-chip {{ $val === 'none' ? 'active' : '' }}" data-st-damping="{{ $val }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Desain Interior Custom --}}
                        <div>
                            <span class="srv-studio-group-label">8. Fabrikasi &amp; Desain Interior Custom</span>
                            <div class="srv-chip-grid" id="st-interior-group">
                                @foreach (\App\Services\CustomInstallationEstimator::INTERIOR_DESIGNS as $val => $label)
                                    <button type="button" class="srv-chip {{ $val === 'none' ? 'active' : '' }}" data-st-interior="{{ $val }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Panel: Box Subwoofer Customizer --}}
                    <div id="st-box-panel" hidden style="display:flex; flex-direction:column; gap:1.15rem;">
                        <div>
                            <span class="srv-studio-group-label">2. Diameter Subwoofer</span>
                            <div class="srv-chip-grid" id="st-box-size-group">
                                @foreach ([8, 10, 12, 15, 18] as $sz)
                                    <button type="button" class="srv-chip {{ $sz === 12 ? 'active' : '' }}" data-st-box-size="{{ $sz }}">{{ $sz }} Inci</button>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <span class="srv-studio-group-label">3. Desain Akustik Boks</span>
                            <div class="srv-chip-grid" id="st-box-design-group">
                                @foreach (\App\Services\BoxPriceEstimator::DESIGNS as $val => $label)
                                    <button type="button" class="srv-chip {{ $val === 'ported' ? 'active' : '' }}" data-st-box-design="{{ $val }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <span class="srv-studio-group-label">4. Finishing Boks</span>
                            <div class="srv-chip-grid" id="st-box-finish-group">
                                @foreach (\App\Services\BoxPriceEstimator::FINISHES as $val => $label)
                                    <button type="button" class="srv-chip {{ $val === 'karpet' ? 'active' : '' }}" data-st-box-finish="{{ $val }}">{{ $label }}</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Live Summary --}}
                <aside class="srv-studio-summary">
                    <div style="font-size:9.5px; font-weight:800; letter-spacing:0.08em; text-transform:uppercase; color:#D2FF28;">
                        ESTIMASI REAL-TIME
                    </div>
                    <div class="srv-summary-price" id="st-summary-price">Rp1.100.000 – Rp1.787.500</div>
                    <div style="font-size:11px; color:#A8A89E; margin-top:0.35rem;">
                        Admin akan memberikan estimasi hari kerja setelah meninjau volume pekerjaan dan antrean bengkel.
                    </div>

                    <div class="srv-summary-tags" id="st-summary-tags"></div>

                    <p style="font-size:10px; color:#8E9384; line-height:1.5; margin-top:0.9rem;">
                        Angka di atas adalah simulasi acuan awal. Klik tombol di bawah untuk melanjutkan ke form pengajuan dengan semua pilihan di atas sudah terisi otomatis.
                    </p>

                    <a href="{{ route('custom-request.create') }}" id="st-submit-link" class="srv-studio-cta">
                        Ajukan Custom Ini Sekarang →
                    </a>
                </aside>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    // 1. Filter Tabs on Service Cards
    const filterTabs = document.querySelectorAll('.srv-filter-tab');
    const cards = document.querySelectorAll('.srv-card[data-pricing-type]');
    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const filter = tab.dataset.filter;
            cards.forEach(card => {
                if (filter === 'all' || card.dataset.pricingType === filter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // 2. Interactive Customizer Studio
    const studio = document.getElementById('customizer-studio');
    if (!studio) return;

    const state = {
        type: 'custom_audio',
        own: '0',
        tier: 'mid',
        char: 'balanced',
        speaker: 1,
        sub: 0,
        addons: { amp: false, hu: false, dsp: false, threeway: false, cam360: false, dashcam: false, ambient: false },
        damping: 'none',
        interior: 'none',
        boxSize: 12,
        boxDesign: 'ported',
        boxFinish: 'karpet',
    };

    const tierPrices = {
        entry: { speaker: [450000, 650000], sub: [850000, 1250000], amp: [1200000, 1700000], hu: [1500000, 2200000], dsp: [1800000, 2500000], threeway: [450000, 750000], cam360: [1200000, 1650000], dashcam: [650000, 950000], ambient: [450000, 700000] },
        mid:   { speaker: [850000, 1250000], sub: [1650000, 1950000], amp: [2100000, 2450000], hu: [2750000, 3400000], dsp: [3200000, 3800000], threeway: [850000, 1300000], cam360: [1850000, 2550000], dashcam: [1050000, 1550000], ambient: [700000, 1050000] },
        high:  { speaker: [1500000, 2500000], sub: [2200000, 3500000], amp: [2800000, 4500000], hu: [4000000, 6500000], dsp: [4500000, 7000000], threeway: [1400000, 2200000], cam360: [2800000, 4200000], dashcam: [1600000, 2600000], ambient: [1100000, 1750000] },
    };

    const dampingMap = {
        none: [0, 0, 0, 0],
        '2_doors': [450000, 550000, 180000, 260000],
        '4_doors': [700000, 850000, 350000, 480000],
        hood_firewall: [400000, 600000, 250000, 400000],
        floor_roof: [950000, 1300000, 600000, 880000],
        full_cabin: [900000, 1150000, 525000, 750000],
        ultra_full: [1650000, 2200000, 1100000, 1550000],
    };

    const interiorMap = {
        none: [0, 0, ''],
        pilar_tweeter: [500000, 900000, 'Pilar Tweeter 2-Way'],
        pilar_3way: [850000, 1450000, 'Pilar 3-Way'],
        door_pod: [750000, 1350000, 'Custom Door Pod'],
        underseat_rack: [450000, 800000, 'Rak Amp/DSP Kolong'],
        console_box: [900000, 1600000, 'Center Console Box'],
        cosmetic_trunk: [1500000, 3000000, 'Kosmetik Bagasi LED'],
    };

    const fmt = n => 'Rp' + Math.round(n).toLocaleString('id-ID');

    function syncUI() {
        const isBox = state.type === 'boks_subwoofer';
        document.getElementById('st-install-panel').style.display = isBox ? 'none' : 'flex';
        document.getElementById('st-box-panel').hidden = !isBox;
        document.getElementById('st-box-panel').style.display = isBox ? 'flex' : 'none';
        document.getElementById('st-tier-wrap').style.display = state.own === '1' ? 'none' : '';

        document.querySelectorAll('[data-st-type]').forEach(b => b.classList.toggle('active', b.dataset.stType === state.type));
        document.querySelectorAll('[data-st-own]').forEach(b => b.classList.toggle('active', b.dataset.stOwn === state.own));
        document.querySelectorAll('[data-st-tier]').forEach(b => b.classList.toggle('active', b.dataset.stTier === state.tier));
        document.querySelectorAll('[data-st-char]').forEach(b => b.classList.toggle('active', b.dataset.stChar === state.char));
        document.querySelectorAll('[data-st-damping]').forEach(b => b.classList.toggle('active', b.dataset.stDamping === state.damping));
        document.querySelectorAll('[data-st-interior]').forEach(b => b.classList.toggle('active', b.dataset.stInterior === state.interior));
        document.querySelectorAll('[data-st-addon]').forEach(b => b.classList.toggle('active', !!state.addons[b.dataset.stAddon]));
        document.querySelectorAll('[data-st-box-size]').forEach(b => b.classList.toggle('active', Number(b.dataset.stBoxSize) === state.boxSize));
        document.querySelectorAll('[data-st-box-design]').forEach(b => b.classList.toggle('active', b.dataset.stBoxDesign === state.boxDesign));
        document.querySelectorAll('[data-st-box-finish]').forEach(b => b.classList.toggle('active', b.dataset.stBoxFinish === state.boxFinish));

        document.getElementById('st-speaker-val').textContent = state.speaker;
        document.getElementById('st-sub-val').textContent = state.sub;

        let low = 0, high = 0;
        const tags = [];

        if (isBox) {
            const baseByDesign = { bebas: [500000, 1200000], sealed: [500000, 950000], ported: [650000, 1450000], bandpass: [950000, 1950000], stealth: [1100000, 2200000], underseat: [700000, 1300000] };
            const finishAdd = { bebas: [0, 150000], karpet: [100000, 250000], vinil: [200000, 400000], akrilik_led: [350000, 650000], cat_duco: [400000, 750000], polos: [0, 0] };
            const sizeMul = state.boxSize >= 15 ? 1.25 : (state.boxSize <= 8 ? 0.85 : 1);
            const [dL, dH] = baseByDesign[state.boxDesign] || [500000, 1200000];
            const [fL, fH] = finishAdd[state.boxFinish] || [0, 0];
            low = Math.round((dL * sizeMul + fL) / 1000) * 1000;
            high = Math.round((dH * sizeMul + fH) / 1000) * 1000;

            tags.push(`Sub ${state.boxSize}"`, `Desain: ${state.boxDesign}`, `Finishing: ${state.boxFinish}`);
        } else {
            const tp = tierPrices[state.tier];
            const own = state.own === '1';
            if (state.speaker > 0) {
                low += 250000 * state.speaker;
                high += Math.round(250000 * state.speaker * 1.15);
                if (!own) { low += tp.speaker[0] * state.speaker; high += tp.speaker[1] * state.speaker; }

                tags.push(`${state.speaker} Pasang Speaker`);
            }
            if (state.sub > 0 && state.addons.amp) {
                const extra = (state.sub - 1) * 150000;
                low += 450000 + extra; high += 550000 + extra;

                if (!own) { low += tp.sub[0] * state.sub + tp.amp[0]; high += tp.sub[1] * state.sub + tp.amp[1]; }
                tags.push(`${state.sub} Sub + Amplifier`);
            } else if (state.sub > 0) {
                low += 250000 * state.sub; high += 325000 * state.sub;

                if (!own) { low += tp.sub[0] * state.sub; high += tp.sub[1] * state.sub; }
                tags.push(`${state.sub} Unit Subwoofer`);
            } else if (state.addons.amp) {
                low += 250000; high += 350000;
                if (!own) { low += tp.amp[0]; high += tp.amp[1]; }
                tags.push('Power Amplifier');
            }
            if (state.addons.hu) {
                low += 200000; high += 300000;
                if (!own) { low += tp.hu[0]; high += tp.hu[1]; }
                tags.push('Head Unit');
            }
            if (state.addons.dsp) {
                low += 750000; high += 950000;
                if (!own) { low += tp.dsp[0]; high += tp.dsp[1]; }
                tags.push('DSP + Tuning RTA');
            }
            if (state.addons.threeway) {
                low += 350000; high += 550000;
                if (!own) { low += tp.threeway[0]; high += tp.threeway[1]; }
                tags.push('Speaker 3-Way');
            }
            if (state.addons.cam360) {
                low += 450000; high += 700000;
                if (!own) { low += tp.cam360[0]; high += tp.cam360[1]; }
                tags.push('Kamera 360°');
            }
            if (state.addons.dashcam) {
                low += 175000; high += 275000;
                if (!own) { low += tp.dashcam[0]; high += tp.dashcam[1]; }
                tags.push('Dashcam');
            }
            if (state.addons.ambient) {
                low += 300000; high += 500000;
                if (!own) { low += tp.ambient[0]; high += tp.ambient[1]; }
                tags.push('Ambient Light');
            }
            if (state.damping !== 'none') {
                const [lL, lH, mL, mH] = dampingMap[state.damping];
                low += lL; high += lH;
                if (!own) { low += mL; high += mH; }
                tags.push('Peredam');
            }
            if (state.interior !== 'none') {
                const [iL, iH, iLabel] = interiorMap[state.interior];
                low += iL; high += iH;
                tags.push(iLabel);
            }
            if (state.speaker > 0 || state.sub > 0 || state.addons.amp || state.addons.dsp) {
                low += 150000; high += 450000;
            }
            if (tags.length === 0) tags.push('Pilih komponen di sebelah kiri');
        }

        document.getElementById('st-summary-price').textContent = low > 0 ? `${fmt(low)} – ${fmt(high)}` : 'Konsultasi Teknisi';

        const tagWrap = document.getElementById('st-summary-tags');
        tagWrap.innerHTML = tags.map(t => `<span class="srv-summary-tag">${t}</span>`).join('');

        // Build query link to /custom-request
        const base = @json(route('custom-request.create'));
        const params = new URLSearchParams({ jenis: state.type });
        if (isBox) {
            params.set('box_size', state.boxSize);
            params.set('box_design', state.boxDesign);
            params.set('box_finish', state.boxFinish);
        } else {
            params.set('own', state.own);
            params.set('tier', state.tier);
            params.set('char', state.char);
            params.set('speaker', state.speaker);
            params.set('sub', state.sub);
            params.set('damping', state.damping);
            params.set('interior', state.interior);
            Object.entries(state.addons).forEach(([k, v]) => { if (v) params.set(k, '1'); });
        }
        document.getElementById('st-submit-link').href = `${base}?${params.toString()}`;
    }

    studio.addEventListener('click', e => {
        const btn = e.target.closest('button');
        if (!btn) return;
        if (btn.dataset.stType) state.type = btn.dataset.stType;
        if (btn.dataset.stOwn !== undefined) state.own = btn.dataset.stOwn;
        if (btn.dataset.stTier) state.tier = btn.dataset.stTier;
        if (btn.dataset.stChar) state.char = btn.dataset.stChar;
        if (btn.dataset.stDamping) state.damping = btn.dataset.stDamping;
        if (btn.dataset.stInterior) state.interior = btn.dataset.stInterior;
        if (btn.dataset.stAddon) state.addons[btn.dataset.stAddon] = !state.addons[btn.dataset.stAddon];
        if (btn.dataset.stBoxSize) state.boxSize = Number(btn.dataset.stBoxSize);
        if (btn.dataset.stBoxDesign) state.boxDesign = btn.dataset.stBoxDesign;
        if (btn.dataset.stBoxFinish) state.boxFinish = btn.dataset.stBoxFinish;
        if (btn.dataset.step) {
            const delta = Number(btn.dataset.delta);
            if (btn.dataset.step === 'speaker') state.speaker = Math.max(0, Math.min(4, state.speaker + delta));
            if (btn.dataset.step === 'sub') state.sub = Math.max(0, Math.min(2, state.sub + delta));
        }
        if (btn.dataset.preset) {
            document.querySelectorAll('.srv-preset-btn').forEach(p => p.classList.remove('active'));
            btn.classList.add('active');
            Object.assign(state.addons, { amp: false, hu: false, dsp: false, threeway: false, cam360: false, dashcam: false, ambient: false });
            if (btn.dataset.preset === 'sq_daily') {
                Object.assign(state, { type: 'custom_audio', own: '0', tier: 'mid', char: 'sq', speaker: 1, sub: 0, damping: '2_doors', interior: 'pilar_tweeter' });
                state.addons.dsp = true;
            } else if (btn.dataset.preset === 'sql_bass') {
                Object.assign(state, { type: 'upgrade_audio', own: '0', tier: 'mid', char: 'sql', speaker: 2, sub: 1, damping: '4_doors', interior: 'none' });
                state.addons.amp = true;
            } else if (btn.dataset.preset === 'silent_cabin') {
                Object.assign(state, { type: 'soundproofing', own: '0', tier: 'mid', char: 'balanced', speaker: 0, sub: 0, damping: 'full_cabin', interior: 'none' });
            } else if (btn.dataset.preset === 'smart_cabin') {
                Object.assign(state, { type: 'aksesori_kamera', own: '0', tier: 'mid', char: 'balanced', speaker: 0, sub: 0, damping: 'none', interior: 'none' });
                state.addons.hu = true; state.addons.cam360 = true; state.addons.dashcam = true; state.addons.ambient = true;
            } else if (btn.dataset.preset === 'box_custom') {
                Object.assign(state, { type: 'boks_subwoofer', boxSize: 12, boxDesign: 'ported', boxFinish: 'akrilik_led' });
            }
        }
        syncUI();
    });

    syncUI();
})();
</script>
@endsection
