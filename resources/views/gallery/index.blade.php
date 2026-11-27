@php
    $isCustomerLayout = auth()->check() && auth()->user()->hasRole('pembeli');
    $shopName = \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA');
@endphp
@extends($isCustomerLayout ? 'layouts.customer' : 'layouts.app')
@section('title', 'Galeri Kegiatan Bengkel — ' . $shopName)
@section('meta_description', 'Jelajahi foto instalasi audio mobil, komponen, dan interior. Temukan ide untuk mobil Anda di galeri CarTune SCA Purwokerto.')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    .gal-page-wrapper {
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
    .gal-topbar {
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
    .gal-navbar {
        background-color: #0F0F0F;
        color: #FFFFFF;
        position: sticky;
        top: 0;
        z-index: 50;
        border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    }
    .gal-navbar-inner {
        max-width: 1360px;
        margin: 0 auto;
        padding: 0.85rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }
    @media (min-width: 1024px) {
        .gal-navbar-inner {
            padding: 0.85rem 2.75rem;
        }
    }
    .gal-brand {
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        text-decoration: none;
        color: #FFFFFF;
    }
    .gal-brand-icon {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        background-color: #D2FF28;
        display: inline-block;
        flex-shrink: 0;
    }
    .gal-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.05;
    }
    .gal-brand-title {
        font-size: 12.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        color: #FFFFFF;
    }
    .gal-brand-sub {
        font-size: 8.5px;
        font-weight: 600;
        letter-spacing: 0.16em;
        color: #A3A3A3;
    }

    .gal-nav-links {
        display: none;
        align-items: center;
        gap: 2rem;
        font-size: 12px;
        font-weight: 600;
    }
    @media (min-width: 1024px) {
        .gal-nav-links {
            display: flex;
        }
    }
    .gal-nav-link {
        color: #E5E5E5;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .gal-nav-link:hover {
        color: #D2FF28;
    }
    .gal-nav-link.active {
        color: #D2FF28;
        font-weight: 700;
    }

    .gal-btn-lime-nav {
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
        transition: background-color 0.15s ease;
        border: none;
        cursor: pointer;
    }
    .gal-btn-lime-nav:hover {
        background-color: #c4f018;
    }

    .gal-mobile-toggle {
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
        .gal-mobile-toggle {
            display: none;
        }
    }
    .gal-mobile-menu {
        display: none;
        background-color: #121212;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding: 0.85rem 1.5rem 1.1rem;
    }
    .gal-mobile-menu.open {
        display: block;
    }
    .gal-mobile-menu a {
        display: block;
        padding: 0.55rem 0;
        font-size: 13px;
        font-weight: 600;
        color: #E5E5E5;
        text-decoration: none;
    }
    .gal-mobile-menu a.active {
        color: #D2FF28;
    }

    /* Dark Acoustic Pattern Hero Banner */
    .gal-hero {
        position: relative;
        background-color: #0D0D0D;
        background-image: url("data:image/svg+xml,%3Csvg width='120' height='120' viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3CradialGradient id='g' cx='35%25' cy='30%25' r='70%25'%3E%3Cstop offset='0%25' stop-color='%23272727'/%3E%3Cstop offset='55%25' stop-color='%23141414'/%3E%3Cstop offset='100%25' stop-color='%23080808'/%3E%3C/radialGradient%3E%3C/defs%3E%3Ccircle cx='60' cy='60' r='56' fill='url(%23g)' stroke='%232f2f2f' stroke-width='1.5'/%3E%3C/svg%3E");
        background-size: 98px 98px;
        background-position: center top;
        overflow: hidden;
        color: #FFFFFF;
        @if ($isCustomerLayout)
        border-radius: 18px;
        margin-bottom: 1.75rem;
        @endif
    }
    .gal-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(8, 8, 8, 0.72) 0%, rgba(10, 10, 10, 0.45) 55%, rgba(8, 8, 8, 0.85) 100%);
        pointer-events: none;
    }
    .gal-hero-inner {
        position: relative;
        z-index: 1;
        max-width: 1360px;
        margin: 0 auto;
        padding: {{ $isCustomerLayout ? '2.25rem 1.75rem' : '2.65rem 1.5rem 2.85rem' }};
    }
    @if (!$isCustomerLayout)
    @media (min-width: 1024px) {
        .gal-hero-inner {
            padding: 3rem 2.75rem 3.25rem;
        }
    }
    @endif
    .gal-hero-eyebrow {
        color: #D2FF28;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.01em;
    }
    .gal-hero-title {
        margin-top: 0.55rem;
        font-size: clamp(1.65rem, 3.1vw, 2.55rem);
        font-weight: 800;
        line-height: 1.16;
        letter-spacing: -0.025em;
        color: #FFFFFF;
        max-width: 780px;
    }
    .gal-hero-subtitle {
        margin-top: 0.85rem;
        font-size: 13px;
        color: #B0B0AA;
        line-height: 1.5;
    }

    /* Main Content Container */
    .gal-container {
        max-width: 1360px;
        margin: 0 auto;
        padding: {{ $isCustomerLayout ? '0.25rem 0 2.5rem' : '2.1rem 1.5rem 4rem' }};
    }
    @if (!$isCustomerLayout)
    @media (min-width: 1024px) {
        .gal-container {
            padding: 2.35rem 2.75rem 4.5rem;
        }
    }
    @endif

    /* Section Header */
    .gal-sec-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #76766E;
    }
    .gal-sec-title {
        margin-top: 0.2rem;
        font-size: clamp(1.35rem, 2.2vw, 1.75rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }
    .gal-sec-subtitle {
        margin-top: 0.25rem;
        font-size: 12px;
        color: #74746E;
        line-height: 1.5;
    }

    /* Category Filter Pills */
    .gal-filter-row {
        margin-top: 0.95rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.65rem;
    }
    .gal-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        padding: 0.5rem 1.35rem;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.15s ease;
        white-space: nowrap;
        background-color: #FFFFFF;
        color: #141414;
        border: 1px solid #E4E4DC;
    }
    .gal-pill:hover {
        border-color: #BCC690;
        background-color: #FBFBF8;
    }
    .gal-pill.active {
        background-color: #D2FF28;
        color: #141414;
        border-color: #D2FF28;
        font-weight: 800;
    }

    /* 3-Column Gallery Grid */
    .gal-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 1.35rem;
    }
    @media (min-width: 640px) {
        .gal-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .gal-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    /* Gallery Card */
    .gal-card {
        background-color: #FFFFFF;
        border: 1px solid #E8E8E2;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .gal-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px -10px rgba(0, 0, 0, 0.08);
        border-color: #D5DFB2;
    }

    .gal-card-img-wrap {
        height: 195px;
        width: 100%;
        overflow: hidden;
        background-color: #E7ECDC;
        position: relative;
        cursor: pointer;
    }
    .gal-card-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.35s ease;
    }
    .gal-card:hover .gal-card-img-wrap img {
        transform: scale(1.04);
    }

    .gal-card-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.25);
        opacity: 0;
        transition: opacity 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .gal-card-img-wrap:hover .gal-card-overlay {
        opacity: 1;
    }
    .gal-zoom-badge {
        background-color: rgba(15, 15, 15, 0.85);
        color: #D2FF28;
        border-radius: 9999px;
        padding: 0.55rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .gal-card-body {
        padding: 0.9rem 1.1rem 1.1rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        flex: 1;
    }
    .gal-card-title {
        font-size: 13px;
        font-weight: 800;
        color: #141414;
        line-height: 1.35;
        margin: 0;
    }
    .gal-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .gal-card-title a:hover {
        color: #4D5E10;
    }
    .gal-card-desc {
        margin-top: 0.25rem;
        font-size: 11px;
        color: #7A7A72;
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Empty State */
    .gal-empty {
        background-color: #FFFFFF;
        border: 1px dashed #D6D8CC;
        border-radius: 16px;
        padding: 3.5rem 1.5rem;
        text-align: center;
        color: #70706A;
    }
    .gal-empty-title {
        font-size: 15px;
        font-weight: 800;
        color: #141414;
        margin-top: 0.5rem;
    }
    .gal-empty-sub {
        font-size: 12px;
        color: #74746E;
        margin-top: 0.25rem;
    }
    .gal-empty-btn {
        margin-top: 1rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 12px;
        font-weight: 800;
        padding: 0.6rem 1.35rem;
        border-radius: 8px;
        text-decoration: none;
    }

    /* Bottom CTA Banner */
    .gal-cta-banner {
        margin-top: 2.25rem;
        background-color: #E7EED6;
        border-radius: 16px;
        padding: 1.55rem 1.75rem;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
    }
    @media (min-width: 768px) {
        .gal-cta-banner {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            padding: 1.65rem 2rem;
        }
    }
    .gal-cta-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #6E7759;
    }
    .gal-cta-title {
        margin-top: 0.2rem;
        font-size: clamp(1.15rem, 2vw, 1.45rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }
    .gal-cta-btn {
        display: inline-flex;
        align-items: center;
        justify-content: flex-start;
        background-color: #D2FF28;
        color: #141414;
        font-size: 11.5px;
        font-weight: 800;
        padding: 0.8rem 1.25rem;
        border-radius: 8px;
        text-decoration: none;
        min-width: 260px;
        transition: background-color 0.15s ease;
    }
    @media (min-width: 1024px) {
        .gal-cta-btn {
            min-width: 320px;
        }
    }
    .gal-cta-btn:hover {
        background-color: #c4f018;
    }

    .gal-pagination {
        margin-top: 1.75rem;
    }
</style>

<div class="gal-page-wrapper">
    <span class="sr-only">Galeri Kegiatan SCA Audio</span>

    @if (!$isCustomerLayout)
        {{-- Top Utility Bar --}}
        <div class="gal-topbar">
            BOOKING ONLINE &bull; BAYAR AMAN &bull; KUNJUNGI BENGKEL KAMI
        </div>

        {{-- Main Public Navbar --}}
        <header class="gal-navbar">
            <div class="gal-navbar-inner">
                @php
                    $brandHome = route('home');
                    if (auth()->check()) {
                        $brandHome = auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard');
                    }
                @endphp
                <a href="{{ $brandHome }}" class="gal-brand" title="{{ $shopName }}">
                    <span class="gal-brand-icon"></span>
                    <span class="gal-brand-text">
                        <span class="gal-brand-title">SCA</span>
                        <span class="gal-brand-sub">AUDIO</span>
                    </span>
                </a>

                <nav class="gal-nav-links" aria-label="Navigasi Utama">
                    <a href="{{ route('home') }}" class="gal-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                    <a href="{{ route('services.index') }}" class="gal-nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}">Layanan</a>
                    <a href="{{ route('gallery.index') }}" class="gal-nav-link active">Galeri</a>
                    <a href="{{ route('home') }}#lokasi-bengkel" class="gal-nav-link">Tentang/Kontak</a>

                    @auth
                        <a href="{{ route('cart.index') }}" class="gal-nav-link">
                            Keranjang
                            @if($cartCount = auth()->user()->cart?->totalQuantity())
                                <span style="margin-left: 4px; background: #D2FF28; color: #111; padding: 1px 6px; border-radius: 999px; font-size: 10px; font-weight: 800;">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('orders.index') }}" class="gal-nav-link">Pesanan</a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="gal-btn-lime-nav">Dashboard Admin</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="gal-btn-lime-nav">Dashboard</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="gal-btn-lime-nav">Masuk</a>
                    @endauth
                </nav>

                <button type="button" class="gal-mobile-toggle" onclick="document.getElementById('gal-mobile-nav').classList.toggle('open')" aria-label="Toggle Navigation">
                    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="gal-mobile-nav" class="gal-mobile-menu">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('services.index') }}">Layanan</a>
                <a href="{{ route('gallery.index') }}" class="active">Galeri</a>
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
                        <a href="{{ route('login') }}" class="gal-btn-lime-nav" style="width: 100%; text-align: center;">Masuk</a>
                    </div>
                @endauth
            </div>
        </header>
    @endif

    {{-- Hero Banner Section --}}
    <section class="gal-hero">
        <div class="gal-hero-inner">
            <div class="gal-hero-eyebrow">Galeri SCA Audio</div>
            <h1 class="gal-hero-title">
                Ide instalasi audio untuk mobil Anda
            </h1>
            <p class="gal-hero-subtitle">
                @if ($galleryItems->contains(fn ($item) => $item->reference_photo !== null))
                    Jelajahi foto referensi dari Wikimedia Commons. Buka detail foto untuk melihat fotografer dan lisensinya.
                @else
                    Lihat dokumentasi kegiatan dan hasil pengerjaan SCA Audio.
                @endif
            </p>
        </div>
    </section>

    {{-- Main Gallery Section --}}
    <div class="gal-container">
        @if (!$isCustomerLayout)
            @include('partials.flash')
        @endif

        <div>
            <h2 class="gal-sec-title">Inspirasi galeri SCA Audio</h2>
            <p class="gal-sec-subtitle">
                Pilih kategori untuk melihat detail perangkat atau susunan audio yang Anda minati.
            </p>
        </div>

        {{-- Category Filter Pills --}}
        @if ($categories->isNotEmpty())
            <div class="gal-filter-row">
                <a href="{{ route('gallery.index') }}"
                    class="gal-pill {{ !$selectedCategory || $selectedCategory === 'all' ? 'active' : '' }}">
                    Semua
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('gallery.index', ['category' => $cat->slug]) }}"
                        class="gal-pill {{ $selectedCategory === $cat->slug ? 'active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Gallery Cards Grid --}}
        @if ($galleryItems->isNotEmpty())
            <div class="gal-grid">
                @foreach ($galleryItems as $index => $item)
                    <article class="gal-card">
                        {{-- Image Container with Lightbox Trigger --}}
                        <div class="gal-card-img-wrap"
                            onclick="openLightbox({{ $index }})"
                            title="Klik untuk memperbesar foto">
                            <img src="{{ $item->image_url }}"
                                alt="{{ $item->title ?: 'Foto Kegiatan SCA Audio' }}"
                                loading="lazy">

                            <div class="gal-card-overlay">
                                <span class="gal-zoom-badge">
                                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        {{-- Card Content --}}
                        <div class="gal-card-body">
                            <div>
                                <h3 class="gal-card-title">
                                    <a href="{{ route('gallery.show', $item->slug) }}">
                                        {{ $item->title ?: 'Dokumentasi SCA Audio' }}
                                    </a>
                                </h3>
                                <p class="gal-card-desc">
                                    {{ $item->description ?: 'Dokumentasi pengerjaan instalasi dan modifikasi audio mobil di workshop SCA Audio.' }}
                                </p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if ($galleryItems->hasPages())
                <div class="gal-pagination">
                    {{ $galleryItems->links() }}
                </div>
            @endif
        @else
            <div class="gal-empty">
                <h3 class="gal-empty-title">Tidak ada foto kegiatan pada kategori ini</h3>
                <p class="gal-empty-sub">Silakan pilih kategori lain atau lihat seluruh galeri.</p>
                <a href="{{ route('gallery.index') }}" class="gal-empty-btn">
                    Lihat Semua Foto
                </a>
            </div>
        @endif

        {{-- Bottom CTA Banner --}}
        <div class="gal-cta-banner">
            <div>
                <div class="gal-cta-eyebrow">PUNYA RENCANA UPGRADE AUDIO?</div>
                <div class="gal-cta-title">Bicarakan kebutuhan audio mobil Anda.</div>
            </div>
            <div>
                <a href="{{ route('services.index') }}" class="gal-cta-btn">
                    Lihat Layanan Bengkel
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Lightbox Modal Component --}}
<div id="gallery-lightbox" class="fixed inset-0 z-[60] bg-black/95 backdrop-blur-md hidden flex items-center justify-center p-4 sm:p-6" onclick="handleLightboxBackdrop(event)">
    {{-- Close Button --}}
    <button type="button" onclick="closeLightbox()" class="absolute top-4 right-4 z-20 rounded-full bg-white/10 p-2.5 text-zinc-300 hover:text-white hover:bg-white/20 transition" aria-label="Tutup Lightbox">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>

    {{-- Prev Button --}}
    <button type="button" onclick="navigateLightbox(-1)" class="absolute left-3 sm:left-6 z-20 rounded-full bg-white/10 p-3 text-zinc-200 hover:text-amber-400 hover:bg-white/20 transition" aria-label="Foto Sebelumnya">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
        </svg>
    </button>

    {{-- Next Button --}}
    <button type="button" onclick="navigateLightbox(1)" class="absolute right-3 sm:right-6 z-20 rounded-full bg-white/10 p-3 text-zinc-200 hover:text-amber-400 hover:bg-white/20 transition" aria-label="Foto Selanjutnya">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
    </button>

    {{-- Lightbox Content Container --}}
    <div id="lightbox-container" class="relative max-w-5xl w-full flex flex-col items-center max-h-[90vh] z-10" onclick="event.stopPropagation()">
        {{-- Image Element --}}
        <div class="relative w-full flex items-center justify-center overflow-hidden rounded-xl bg-zinc-950/80 border border-white/10">
            <img id="lightbox-img" src="#" alt="Preview" class="max-h-[70vh] w-auto max-w-full object-contain rounded-lg transition-opacity duration-200">
        </div>

        {{-- Caption & Metadata Bar --}}
        <div class="w-full mt-3 px-3 py-2 text-center text-zinc-200">
            <div class="flex items-center justify-center gap-2 mb-1">
                <span id="lightbox-category" class="rounded-full bg-amber-500/20 px-2.5 py-0.5 text-xs font-semibold text-amber-400 border border-amber-500/30"></span>
                <span id="lightbox-counter" class="text-xs text-zinc-400 font-mono"></span>
            </div>
            <h3 id="lightbox-title" class="text-base sm:text-lg font-bold text-white"></h3>
            <p id="lightbox-caption" class="text-xs sm:text-sm text-zinc-300 mt-1 max-w-2xl mx-auto leading-relaxed line-clamp-3"></p>
            <a id="lightbox-detail" class="text-xs text-amber-400 underline">Detail foto</a>
        </div>
    </div>
</div>

{{-- Lightbox JavaScript Dataset & Controller --}}
@php
    $lightboxList = $galleryItems->map(function($i) {
        return [
            'url' => $i->image_url,
            'title' => $i->title ?: 'Dokumentasi SCA Audio',
            'caption' => $i->description ?: '',
            'category' => $i->category_name,
            'detail' => route('gallery.show', $i->slug),
        ];
    })->values();
@endphp
<script>
const galleryData = @json($lightboxList);

let currentLightboxIndex = 0;

function openLightbox(index) {
    if (!galleryData || galleryData.length === 0) return;
    currentLightboxIndex = index;
    updateLightboxContent();
    const modal = document.getElementById('gallery-lightbox');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeLightbox() {
    const modal = document.getElementById('gallery-lightbox');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function handleLightboxBackdrop(event) {
    if (event.target.id === 'gallery-lightbox') {
        closeLightbox();
    }
}

function navigateLightbox(direction) {
    if (!galleryData || galleryData.length === 0) return;
    currentLightboxIndex += direction;
    if (currentLightboxIndex < 0) {
        currentLightboxIndex = galleryData.length - 1;
    } else if (currentLightboxIndex >= galleryData.length) {
        currentLightboxIndex = 0;
    }
    updateLightboxContent();
}

function updateLightboxContent() {
    const item = galleryData[currentLightboxIndex];
    if (!item) return;

    const img = document.getElementById('lightbox-img');
    const title = document.getElementById('lightbox-title');
    const caption = document.getElementById('lightbox-caption');
    const category = document.getElementById('lightbox-category');
    const counter = document.getElementById('lightbox-counter');

    img.src = item.url;
    img.alt = item.title;
    document.getElementById('lightbox-detail').href = item.detail;
    title.textContent = item.title;
    caption.textContent = item.caption;
    category.textContent = item.category;
    counter.textContent = `${currentLightboxIndex + 1} / ${galleryData.length}`;
}

// Keyboard shortcuts for lightbox: Esc to close, Left/Right arrow to navigate
document.addEventListener('keydown', function(e) {
    const modal = document.getElementById('gallery-lightbox');
    if (!modal || modal.classList.contains('hidden')) return;

    if (e.key === 'Escape') {
        closeLightbox();
    } else if (e.key === 'ArrowLeft') {
        navigateLightbox(-1);
    } else if (e.key === 'ArrowRight') {
        navigateLightbox(1);
    }
});
</script>
@endsection
