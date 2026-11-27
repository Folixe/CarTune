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
        <div>
            <div class="srv-eyebrow">LAYANAN BENGKEL SCA AUDIO</div>
            <h1 class="srv-heading">Pilih Layanan Sesuai Kebutuhan</h1>
            <p class="srv-subtitle">
                @guest
                    Lihat pilihan jasa audio mobil. Untuk menambahkan layanan ke keranjang atau mengajukan custom request, silakan masuk terlebih dahulu.
                @else
                    Lihat pilihan jasa audio mobil. Pilih layanan untuk ditambahkan ke keranjang atau ajukan custom request sesuai kebutuhan Anda.
                @endguest
            </p>
        </div>

        {{-- Search Form --}}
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
                    <div class="srv-card">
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
    </div>
</div>
@endsection
