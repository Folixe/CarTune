@php
    $shopName = \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA');
    $shopTagline = \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto');
    $heroTitle = \App\Models\BusinessSetting::get('hero_title', 'Solusi audio mobil. Dikerjakan ahli.');
    $heroSubtitle = \App\Models\BusinessSetting::get('hero_subtitle', 'Bengkel audio mobil untuk upgrade, instalasi, dan tuning. Pilih layanan, jadwalkan pengerjaan, dan konsultasikan kebutuhan audio Anda.');
    $aboutSummary = \App\Models\BusinessSetting::get('about_summary', 'Perangkat audio pilihan dan instalasi profesional untuk setiap perjalanan.');
    $operatingHours = \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB');
    $whatsappNumber = \App\Models\BusinessSetting::get('whatsapp_number');

    $workshopLocation = $workshopLocation ?? [
        'shop_name' => $shopName,
        'shop_tagline' => $shopTagline,
        'address' => \App\Models\BusinessSetting::get('address', 'Jl. Raya Purwokerto - Banyumas No. 88, Purwokerto, Jawa Tengah'),
        'operating_hours' => $operatingHours,
        'latitude' => \App\Models\BusinessSetting::get('latitude'),
        'longitude' => \App\Models\BusinessSetting::get('longitude'),
        'maps_url' => \App\Models\BusinessSetting::get('maps_url'),
    ];

    $hasCoordinates = !empty($workshopLocation['latitude']) && !empty($workshopLocation['longitude']) && is_numeric($workshopLocation['latitude']) && is_numeric($workshopLocation['longitude']);
    $lat = $hasCoordinates ? (float) $workshopLocation['latitude'] : null;
    $lng = $hasCoordinates ? (float) $workshopLocation['longitude'] : null;
    $address = $workshopLocation['address'] ?? '';

    $googleMapsUrl = $workshopLocation['maps_url'] ?? null;
    if (!$googleMapsUrl) {
        if ($hasCoordinates) {
            $googleMapsUrl = "https://www.google.com/maps/search/?api=1&query={$lat},{$lng}";
        } elseif (!empty($address)) {
            $googleMapsUrl = "https://www.google.com/maps/search/?api=1&query=" . urlencode($address);
        }
    }

    $brandHome = route('home');
    if (auth()->check()) {
        $brandHome = auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard');
    }

    $heroItem = isset($galleryItems) ? $galleryItems->first(fn ($item) => $item->reference_photo === null) : null;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $shopName }} — {{ $shopTagline }}</title>
    <meta name="description" content="{{ $shopName }} — {{ $heroSubtitle }}">
    @include('partials.assets')
    @if ($hasCoordinates)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    @endif
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body.lp-body {
            margin: 0;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #F7F7F2;
            color: #141414;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        .lp-container {
            width: 100%;
            max-width: 1220px;
            margin: 0 auto;
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }
        @media (min-width: 640px) {
            .lp-container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }

        /* Top Announcement Strip */
        .lp-topbar {
            background-color: #060606;
            color: #D2FF28;
            text-align: center;
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 0.45rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        /* Header / Navbar */
        .lp-header {
            position: sticky;
            top: 0;
            z-index: 50;
            background-color: rgba(15, 15, 15, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .lp-nav {
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .lp-logo-link {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: #FFFFFF;
        }
        .lp-logo-badge {
            width: 28px;
            height: 28px;
            border-radius: 7px;
            background-color: #D2FF28;
            display: inline-block;
            flex-shrink: 0;
        }
        .lp-logo-text {
            display: flex;
            flex-direction: column;
            line-height: 1.05;
        }
        .lp-logo-main {
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: #FFFFFF;
        }
        .lp-logo-sub {
            font-size: 0.55rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            color: #A1A1AA;
            text-transform: uppercase;
        }

        .lp-nav-links {
            display: none;
            align-items: center;
            gap: 1.75rem;
        }
        @media (min-width: 1024px) {
            .lp-nav-links {
                display: flex;
            }
        }
        .lp-nav-item {
            font-size: 0.8125rem;
            font-weight: 600;
            color: #D4D4D8;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .lp-nav-item:hover,
        .lp-nav-item.is-active {
            color: #D2FF28;
        }
        .lp-btn-lime {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #D2FF28;
            color: #111111;
            font-weight: 700;
            font-size: 0.8125rem;
            padding: 0.6rem 1.35rem;
            border-radius: 0.55rem;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease;
        }
        .lp-btn-lime:hover {
            background-color: #C4F01E;
        }
        .lp-btn-white {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: #FFFFFF;
            color: #111111;
            font-weight: 700;
            font-size: 0.8125rem;
            padding: 0.6rem 1.35rem;
            border-radius: 0.55rem;
            text-decoration: none;
            border: 1px solid #FFFFFF;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .lp-btn-white:hover {
            background-color: #F0F0EC;
        }

        .lp-mobile-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
            border-radius: 0.5rem;
            padding: 0.45rem;
            cursor: pointer;
        }
        @media (min-width: 1024px) {
            .lp-mobile-toggle {
                display: none;
            }
        }
        .lp-mobile-menu {
            display: none;
            background-color: #121212;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding: 1rem 1.25rem 1.25rem;
        }
        .lp-mobile-menu.is-open {
            display: block;
        }
        .lp-mobile-menu a {
            display: block;
            padding: 0.6rem 0.5rem;
            color: #E4E4E7;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
        }
        .lp-mobile-menu a:hover {
            color: #D2FF28;
        }

        /* Acoustic Pattern Section Wrapper */
        .lp-dark-pattern-sec {
            position: relative;
            background-color: #111111;
            color: #FFFFFF;
            overflow: hidden;
        }
        .lp-pattern-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
        .lp-pattern-overlay {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 20% 40%, rgba(17, 17, 17, 0.25) 0%, rgba(10, 10, 10, 0.72) 100%),
                linear-gradient(90deg, rgba(12, 12, 12, 0.65) 0%, rgba(12, 12, 12, 0.35) 50%, rgba(12, 12, 12, 0.55) 100%);
            z-index: 1;
            pointer-events: none;
        }
        .lp-sec-inner {
            position: relative;
            z-index: 2;
        }

        /* Hero Section */
        .lp-hero {
            padding: 3.5rem 0 4rem;
        }
        @media (min-width: 1024px) {
            .lp-hero {
                padding: 4.5rem 0 5rem;
            }
        }
        .lp-hero-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .lp-hero-grid {
                grid-template-columns: 1.05fr 0.95fr;
                gap: 3rem;
            }
        }
        .lp-eyebrow-lime {
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #D2FF28;
            margin-bottom: 1rem;
            display: block;
        }
        .lp-hero-heading {
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.03em;
            margin: 0;
            color: #FFFFFF;
        }
        @media (min-width: 640px) {
            .lp-hero-heading {
                font-size: 3.1rem;
            }
        }
        @media (min-width: 1024px) {
            .lp-hero-heading {
                font-size: 3.5rem;
            }
        }
        .lp-hero-heading .accent {
            color: #D2FF28;
            display: block;
        }
        .lp-hero-desc {
            margin: 1.25rem 0 0;
            font-size: 0.875rem;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.78);
            max-width: 52ch;
        }
        .lp-hero-actions {
            margin-top: 1.75rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        .lp-hero-actions .lp-btn-lime,
        .lp-hero-actions .lp-btn-white {
            padding: 0.78rem 1.45rem;
            font-size: 0.8125rem;
        }
        .lp-hero-checks {
            margin-top: 1.6rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem 1rem;
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.75);
            font-weight: 500;
        }
        .lp-hero-media {
            border-radius: 1.35rem;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.14);
            background-color: #1A1A1A;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.55);
            aspect-ratio: 16 / 10;
            position: relative;
        }
        .lp-hero-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Light Sections */
        .lp-light-sec {
            background-color: #F7F7F2;
            padding: 4rem 0;
        }
        @media (min-width: 1024px) {
            .lp-light-sec {
                padding: 4.75rem 0;
            }
        }
        .lp-eyebrow-olive {
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #657A16;
            display: block;
            margin-bottom: 0.4rem;
        }
        .lp-sec-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #121212;
            letter-spacing: -0.025em;
            margin: 0;
            line-height: 1.2;
        }
        @media (min-width: 640px) {
            .lp-sec-title {
                font-size: 2rem;
            }
        }
        .lp-sec-subtitle {
            margin: 0.35rem 0 0;
            font-size: 0.8125rem;
            color: #787872;
        }
        .lp-subbar {
            margin-top: 1.5rem;
            margin-bottom: 1.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .lp-subbar-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: #141414;
            margin: 0;
        }
        .lp-subbar-link {
            font-size: 0.78rem;
            font-weight: 700;
            color: #141414;
            text-decoration: none;
        }
        .lp-subbar-link:hover {
            text-decoration: underline;
        }

        /* Services Grid (4 Columns on Desktop) */
        .lp-services-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }
        @media (min-width: 640px) {
            .lp-services-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (min-width: 1024px) {
            .lp-services-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        .lp-service-card {
            background-color: #FFFFFF;
            border: 1px solid #E8E8E2;
            border-radius: 1.1rem;
            padding: 0.9rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .lp-service-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.06);
        }
        .lp-service-illust {
            height: 155px;
            border-radius: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 0.9rem;
            overflow: hidden;
        }
        .lp-service-illust.theme-light {
            background-color: #EAECE2;
        }
        .lp-service-illust img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .lp-service-illust.theme-dark {
            background-color: #1F241D;
        }
        .lp-service-badge {
            display: inline-block;
            background-color: #EEF2DE;
            color: #556614;
            font-size: 0.6rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            margin-bottom: 0.6rem;
        }
        .lp-service-name {
            font-size: 0.925rem;
            font-weight: 800;
            color: #141414;
            margin: 0 0 0.4rem;
            line-height: 1.3;
        }
        .lp-service-name a {
            color: inherit;
            text-decoration: none;
        }
        .lp-service-name a:hover {
            text-decoration: underline;
        }
        .lp-service-desc {
            font-size: 0.72rem;
            color: #74746E;
            line-height: 1.5;
            margin: 0;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .lp-service-footer {
            margin-top: 1.15rem;
            padding-top: 0.8rem;
            border-top: 1px solid #F0F0EA;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }
        .lp-price-label {
            display: block;
            font-size: 0.62rem;
            color: #8A8A82;
        }
        .lp-price-val {
            font-size: 0.875rem;
            font-weight: 800;
            color: #141414;
        }
        .lp-service-btn {
            background-color: #D2FF28;
            color: #141414;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 0.5rem 0.85rem;
            border-radius: 0.45rem;
            text-decoration: none;
            white-space: nowrap;
            transition: background-color 0.15s ease;
        }
        .lp-service-btn:hover {
            background-color: #C3F019;
        }

        /* Expertise Dark Section (01, 02, 03) */
        .lp-expertise {
            padding: 4rem 0;
        }
        @media (min-width: 1024px) {
            .lp-expertise {
                padding: 4.75rem 0;
            }
        }
        .lp-expertise-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.5rem;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .lp-expertise-grid {
                grid-template-columns: 0.9fr 1.1fr;
                gap: 3.5rem;
            }
        }
        .lp-expertise-title {
            font-size: 1.85rem;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: #FFFFFF;
            margin: 0.4rem 0 0.85rem;
        }
        @media (min-width: 640px) {
            .lp-expertise-title {
                font-size: 2.25rem;
            }
        }
        .lp-expertise-desc {
            font-size: 0.8125rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.72);
            margin: 0 0 1.5rem;
            max-width: 42ch;
        }
        .lp-steps-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.75rem;
        }
        @media (min-width: 640px) {
            .lp-steps-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 1.5rem;
            }
        }
        .lp-step-item {
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding-top: 0.85rem;
        }
        .lp-step-num {
            font-size: 1.25rem;
            font-weight: 800;
            color: #D2FF28;
            display: block;
            margin-bottom: 0.65rem;
        }
        .lp-step-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0 0 0.45rem;
        }
        .lp-step-desc {
            font-size: 0.75rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.7);
            margin: 0 0 0.85rem;
        }
        .lp-step-link {
            font-size: 0.65rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #D2FF28;
            text-decoration: none;
        }
        .lp-step-link:hover {
            text-decoration: underline;
        }

        /* Gallery Section */
        .lp-gallery-grid {
            margin-top: 1.5rem;
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.35rem;
        }
        @media (min-width: 640px) {
            .lp-gallery-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (min-width: 1024px) {
            .lp-gallery-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        .lp-gallery-card {
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
        }
        .lp-gallery-img-wrap {
            aspect-ratio: 16 / 10;
            border-radius: 0.85rem;
            overflow: hidden;
            background-color: #E5E5DF;
            position: relative;
            margin-bottom: 0.7rem;
        }
        .lp-gallery-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .lp-gallery-card:hover .lp-gallery-img-wrap img {
            transform: scale(1.04);
        }
        .lp-gallery-title {
            font-size: 0.85rem;
            font-weight: 800;
            color: #141414;
            margin: 0 0 0.2rem;
        }
        .lp-gallery-desc {
            font-size: 0.72rem;
            color: #787872;
            margin: 0;
            line-height: 1.45;
        }

        /* Location / Kunjungi Bengkel Section */
        .lp-location-sec {
            background-color: #F7F7F2;
            padding: 1rem 0 5rem;
        }
        .lp-location-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
            align-items: center;
        }
        @media (min-width: 1024px) {
            .lp-location-grid {
                grid-template-columns: 0.95fr 1.05fr;
                gap: 2.5rem;
            }
        }
        .lp-address-card {
            margin-top: 1.5rem;
            background-color: #FFFFFF;
            border: 1px solid #E6E6E0;
            border-radius: 1rem;
            padding: 1.15rem 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.95rem;
        }
        .lp-pin-icon {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background-color: #D2FF28;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 0.1rem;
        }
        .lp-pin-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background-color: #141414;
        }
        .lp-map-card {
            background-color: #ECEFE2;
            border: 1px solid #DFE3D2;
            border-radius: 1.1rem;
            overflow: hidden;
            min-height: 270px;
            position: relative;
        }

        /* Footer */
        .lp-footer {
            background-color: #111111;
            color: #A1A1AA;
            padding: 3.75rem 0 2.25rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        .lp-footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2.25rem;
            padding-bottom: 2.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        @media (min-width: 640px) {
            .lp-footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        @media (min-width: 1024px) {
            .lp-footer-grid {
                grid-template-columns: 1.4fr 0.85fr 0.85fr 0.85fr 1.35fr;
                gap: 1.5rem;
            }
        }
        .lp-footer-col-title {
            font-size: 0.62rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #D2FF28;
            margin: 0 0 0.9rem;
        }
        .lp-footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .lp-footer-links li {
            margin-bottom: 0.55rem;
        }
        .lp-footer-links a {
            font-size: 0.75rem;
            color: #D4D4D8;
            text-decoration: none;
            transition: color 0.15s ease;
        }
        .lp-footer-links a:hover {
            color: #D2FF28;
        }
        .lp-footer-bottom {
            padding-top: 1.5rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.68rem;
            color: #71717A;
        }
        @media (min-width: 640px) {
            .lp-footer-bottom {
                flex-direction: row;
            }
        }
    </style>
</head>
<body class="lp-body">

    {{-- Reusable SVG Definition for 3D Speaker Pad Pattern --}}
    <svg width="0" height="0" style="position:absolute; width:0; height:0; overflow:hidden;" aria-hidden="true">
        <defs>
            <linearGradient id="lpPadGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#2b2b2b" />
                <stop offset="45%" stop-color="#181818" />
                <stop offset="100%" stop-color="#0c0c0c" />
            </linearGradient>
            <linearGradient id="lpRimLight" x1="15%" y1="5%" x2="85%" y2="95%">
                <stop offset="0%" stop-color="#555555" stop-opacity="0.7" />
                <stop offset="40%" stop-color="#282828" stop-opacity="0.2" />
                <stop offset="100%" stop-color="#050505" stop-opacity="0.9" />
            </linearGradient>
            <pattern id="lpSpeakerPads" width="66" height="66" patternUnits="userSpaceOnUse" patternTransform="rotate(-8)">
                <rect width="66" height="66" fill="#090909" />
                <circle cx="33" cy="33" r="31.5" fill="#050505" />
                <circle cx="33" cy="33" r="29.5" fill="url(#lpPadGrad)" stroke="url(#lpRimLight)" stroke-width="1.2" />
            </pattern>
        </defs>
    </svg>

    {{-- Top Announcement Strip --}}
    <div class="lp-topbar">
        BOOKING ONLINE &bull; BAYAR AMAN &bull; KUNJUNGI BENGKEL KAMI
    </div>

    {{-- Sticky Public Header --}}
    <header class="lp-header">
        <div class="lp-container">
            <nav class="lp-nav">
                <a href="{{ $brandHome }}" class="lp-logo-link">
                    <span class="lp-logo-badge"></span>
                    <span class="lp-logo-text">
                        <span class="lp-logo-main">SCA</span>
                        <span class="lp-logo-sub">AUDIO</span>
                    </span>
                    <span style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);">{{ $shopName }}</span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="lp-nav-links">
                    <a href="{{ route('home') }}" class="lp-nav-item is-active">Beranda</a>
                    <a href="{{ route('services.index') }}" class="lp-nav-item">Layanan</a>
                    <a href="{{ route('gallery.index') }}" class="lp-nav-item">Galeri</a>
                    <a href="#lokasi-bengkel" class="lp-nav-item">Tentang/Kontak</a>
                    @auth
                        @php $cartCount = auth()->user()->cart?->totalQuantity(); @endphp
                        <a href="{{ route('cart.index') }}" class="lp-nav-item">
                            Keranjang @if($cartCount)<span style="background:#D2FF28; color:#111; padding:1px 6px; border-radius:99px; font-size:11px; font-weight:800; margin-left:4px;">{{ $cartCount }}</span>@endif
                        </a>
                        <a href="{{ route('orders.index') }}" class="lp-nav-item">Pesanan</a>
                        @if (auth()->user()->hasRole('pembeli'))
                            <a href="{{ route('custom-request.create') }}" class="lp-nav-item">Custom Request</a>
                            <a href="{{ route('dashboard') }}" class="lp-nav-item">Dashboard</a>
                        @endif
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="lp-nav-item">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;" data-confirm="Apakah Anda yakin ingin keluar dari akun Anda?" data-confirm-title="Konfirmasi Logout" data-confirm-btn="Ya, Keluar" data-confirm-type="logout">
                            @csrf
                            <button type="submit" class="lp-btn-lime" style="padding: 0.5rem 1.1rem;">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="lp-btn-lime">Masuk</a>
                    @endauth
                </div>

                {{-- Mobile Hamburger --}}
                <button type="button" class="lp-mobile-toggle" onclick="document.getElementById('lp-mobile-nav').classList.toggle('is-open')" aria-label="Toggle Navigation">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </nav>
        </div>

        {{-- Mobile Dropdown Menu --}}
        <div id="lp-mobile-nav" class="lp-mobile-menu">
            <a href="{{ route('home') }}" style="color:#D2FF28;">Beranda</a>
            <a href="{{ route('services.index') }}">Layanan</a>
            <a href="{{ route('gallery.index') }}">Galeri</a>
            <a href="#lokasi-bengkel">Tentang/Kontak</a>
            @auth
                <a href="{{ route('cart.index') }}">Keranjang</a>
                <a href="{{ route('orders.index') }}">Pesanan</a>
                @if (auth()->user()->hasRole('pembeli'))
                    <a href="{{ route('custom-request.create') }}">Custom Request</a>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('profile') }}">Profil</a>
                @endif
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="margin-top:0.5rem;" data-confirm="Apakah Anda yakin ingin keluar dari akun Anda?" data-confirm-title="Konfirmasi Logout" data-confirm-btn="Ya, Keluar" data-confirm-type="logout">
                    @csrf
                    <button type="submit" class="lp-btn-lime" style="width:100%;">Keluar</button>
                </form>
            @else
                <div style="margin-top:0.75rem;">
                    <a href="{{ route('login') }}" class="lp-btn-lime" style="width:100%; text-align:center; color:#111;">Masuk</a>
                </div>
            @endauth
        </div>
    </header>

    {{-- Flash Messages (rendered only when present, so no light gap between header and hero) --}}
    @if (session()->hasAny(['success', 'warning', 'error']) || $errors->any())
        <div class="lp-container" style="padding-top: 0.5rem;">
            @include('partials.flash')
        </div>
    @endif

    {{-- 1. HERO SECTION --}}
    <section class="lp-dark-pattern-sec lp-hero">
        <svg class="lp-pattern-svg" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
            <rect width="100%" height="100%" fill="url(#lpSpeakerPads)" />
        </svg>
        <div class="lp-pattern-overlay"></div>

        <div class="lp-container lp-sec-inner">
            <div class="lp-hero-grid">
                <div>
                    <span class="lp-eyebrow-lime">
                        PROFIL BENGKEL / AUDIO MOBIL / INSTALASI PROFESIONAL
                    </span>
                    <h1 class="lp-hero-heading">
                        Solusi audio mobil.
                        <span class="accent">Dikerjakan ahli.</span>
                    </h1>
                    <p class="lp-hero-desc">
                        {{ $heroSubtitle }}
                    </p>
                    <span style="position:absolute; width:1px; height:1px; overflow:hidden; clip:rect(0,0,0,0);">{{ $heroTitle }} {{ $shopTagline }}</span>

                    <div class="lp-hero-actions">
                        <a href="{{ route('services.index') }}" class="lp-btn-lime">
                            Lihat Layanan
                        </a>
                        <a href="{{ route('custom-request.create') }}" class="lp-btn-white">
                            Ajukan Custom Request
                        </a>
                    </div>

                    <div class="lp-hero-checks">
                        <span>&#10003; Teknisi berpengalaman</span>
                        <span>&bull;</span>
                        <span>&#10003; Pengerjaan di workshop</span>
                        <span>&bull;</span>
                        <span>&#10003; Konsultasi jelas</span>
                    </div>
                </div>

                <div>
                    <div class="lp-hero-media">
                        <img src="{{ $heroItem?->image_url ?: asset('images/audio-mobil.webp') }}"
                             alt="{{ $heroItem?->title ?: 'Instalasi audio custom di bagasi mobil merah dengan pintu bagasi terbuka' }}"
                             fetchpriority="high">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. LAYANAN UNGGULAN SECTION --}}
    <section class="lp-light-sec">
        <div class="lp-container">
            <span class="lp-eyebrow-olive">LAYANAN BENGKEL SCA AUDIO</span>
            <h2 class="lp-sec-title">Solusi audio sesuai kebutuhan</h2>
            <p class="lp-sec-subtitle">Mulai dari pemasangan hingga tuning sistem audio mobil.</p>

            <div class="lp-subbar">
                <h3 class="lp-subbar-title">Layanan Unggulan</h3>
                <a href="{{ route('services.index') }}" class="lp-subbar-link">Lihat semua layanan &rarr;</a>
            </div>

            @if ($services->isNotEmpty())
                <div class="lp-services-grid">
                    @foreach ($services as $idx => $service)
                        @php
                            $mod = $idx % 4;
                            $isDarkIllust = ($mod === 2);
                        @endphp
                        <div class="lp-service-card">
                            <div>
                                <div class="lp-service-illust {{ $isDarkIllust ? 'theme-dark' : 'theme-light' }}">
                                    @if ($imageUrl = $service->imageUrl())
                                        <img src="{{ $imageUrl }}" alt="{{ $service->name }}" loading="lazy" decoding="async">
                                    @elseif ($mod === 0)
                                        {{-- Speaker Cone Graphic --}}
                                        <svg width="96" height="96" viewBox="0 0 96 96" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="12" y="12" width="72" height="72" rx="14" fill="#141812"/>
                                            <circle cx="48" cy="48" r="24" stroke="#B7E124" stroke-width="2"/>
                                            <circle cx="48" cy="48" r="4.5" fill="#D2FF28"/>
                                        </svg>
                                    @elseif ($mod === 1)
                                        {{-- Dual Subwoofer Graphic --}}
                                        <svg width="110" height="72" viewBox="0 0 110 72" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="34" cy="36" r="25" fill="#141812"/>
                                            <circle cx="34" cy="36" r="10" fill="#D2FF28"/>
                                            <circle cx="76" cy="36" r="25" fill="#141812"/>
                                            <circle cx="76" cy="36" r="10" fill="#D2FF28"/>
                                        </svg>
                                    @elseif ($mod === 2)
                                        {{-- Equalizer Bars Graphic --}}
                                        <svg width="130" height="56" viewBox="0 0 130 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="8" y="8" width="114" height="40" rx="10" fill="#111510"/>
                                            <rect x="24" y="18" width="6" height="20" rx="3" fill="#D2FF28"/>
                                            <rect x="40" y="18" width="6" height="20" rx="3" fill="#8C9680"/>
                                            <rect x="56" y="18" width="6" height="20" rx="3" fill="#8C9680"/>
                                            <rect x="72" y="18" width="6" height="20" rx="3" fill="#8C9680"/>
                                            <rect x="88" y="18" width="6" height="20" rx="3" fill="#D2FF28"/>
                                            <rect x="102" y="18" width="6" height="20" rx="3" fill="#68705E"/>
                                        </svg>
                                    @else
                                        {{-- Amplifier / Damping Unit Graphic --}}
                                        <svg width="130" height="56" viewBox="0 0 130 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <rect x="10" y="11" width="110" height="34" rx="7" fill="#141812"/>
                                            <rect x="22" y="20" width="26" height="16" rx="3" fill="#D2FF28"/>
                                            <circle cx="64" cy="28" r="4.5" fill="#7D8574"/>
                                            <circle cx="80" cy="28" r="4.5" fill="#7D8574"/>
                                            <circle cx="96" cy="28" r="4.5" fill="#7D8574"/>
                                            <circle cx="112" cy="28" r="4.5" fill="#7D8574"/>
                                        </svg>
                                    @endif
                                </div>

                                <span class="lp-service-badge">
                                    {{ $service->category ?: 'LAYANAN AUDIO' }}
                                </span>

                                <h4 class="lp-service-name">
                                    <a href="{{ route('services.show', $service) }}">{{ $service->name }}</a>
                                </h4>

                                <p class="lp-service-desc">
                                    {{ $service->description ?: 'Layanan instalasi dan penataan sistem audio mobil profesional di workshop SCA Audio.' }}
                                </p>
                            </div>

                            <div class="lp-service-footer">
                                <div>
                                    <span class="lp-price-label">Harga jasa ({{ $service->duration_label }})</span>
                                    <span class="lp-price-val">
                                        {{ $service->isFixedPrice() ? 'Rp ' . number_format($service->price, 0, ',', '.') : 'Sesuai Konsultasi' }}
                                    </span>
                                </div>
                                <a href="{{ route('services.show', $service) }}" class="lp-service-btn">
                                    Lihat Layanan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="background:#FFFFFF; border:1px solid #E5E5DF; border-radius:1rem; padding:2.5rem; text-align:center; color:#787872; font-size:0.875rem;">
                    Daftar layanan sedang diperbarui. Silakan ajukan <a href="{{ route('custom-request.create') }}" style="color:#141414; font-weight:700;">Custom Request</a> untuk konsultasi langsung.
                </div>
            @endif
        </div>
    </section>

    {{-- 3. PROFIL LAYANAN SCA AUDIO (DARK PATTERN SECTION) --}}
    <section class="lp-dark-pattern-sec lp-expertise">
        <svg class="lp-pattern-svg" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
            <rect width="100%" height="100%" fill="url(#lpSpeakerPads)" />
        </svg>
        <div class="lp-pattern-overlay"></div>

        <div class="lp-container lp-sec-inner">
            <div class="lp-expertise-grid">
                <div>
                    <span class="lp-eyebrow-lime">PROFIL LAYANAN SCA AUDIO</span>
                    <h2 class="lp-expertise-title">
                        Keahlian bengkel<br>untuk setiap detail.
                    </h2>
                    <p class="lp-expertise-desc">
                        Tim kami membantu memilih, memasang, dan menguji sistem audio agar sesuai dengan kendaraan Anda.
                    </p>
                    <a href="{{ route('services.index') }}" class="lp-btn-lime">
                        Lihat layanan bengkel
                    </a>
                </div>

                <div class="lp-steps-grid">
                    <div class="lp-step-item">
                        <span class="lp-step-num">01</span>
                        <h3 class="lp-step-title">Konsultasi</h3>
                        <p class="lp-step-desc">
                            Diskusikan kebutuhan dan karakter suara yang Anda inginkan.
                        </p>
                        <a href="{{ route('custom-request.create') }}" class="lp-step-link">
                            LEARN MORE &rarr;
                        </a>
                    </div>

                    <div class="lp-step-item">
                        <span class="lp-step-num">02</span>
                        <h3 class="lp-step-title">Instalasi presisi</h3>
                        <p class="lp-step-desc">
                            Pemasangan dengan perhatian pada kerapian dan keamanan.
                        </p>
                        <a href="{{ route('services.index') }}" class="lp-step-link">
                            LEARN MORE &rarr;
                        </a>
                    </div>

                    <div class="lp-step-item">
                        <span class="lp-step-num">03</span>
                        <h3 class="lp-step-title">Uji &amp; tuning</h3>
                        <p class="lp-step-desc">
                            Periksa hasil pemasangan sebelum kendaraan diserahkan.
                        </p>
                        <a href="{{ route('gallery.index') }}" class="lp-step-link">
                            LEARN MORE &rarr;
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. GALERI BENGKEL SCA AUDIO SECTION --}}
    @if (isset($galleryItems) && $galleryItems->isNotEmpty())
        <section class="lp-light-sec">
            <div class="lp-container">
                <div style="display:flex; flex-wrap:wrap; align-items:flex-end; justify-content:space-between; gap:1rem;">
                    <div>
                        <h2 class="lp-sec-title">Galeri bengkel SCA Audio</h2>
                        <p class="lp-sec-subtitle">Foto referensi audio mobil dan dokumentasi Galeri Kegiatan SCA Audio.</p>
                    </div>
                    <a href="{{ route('gallery.index') }}" class="lp-subbar-link">
                        Lihat Semua Galeri &rarr;
                    </a>
                </div>

                <div class="lp-gallery-grid">
                    @foreach ($galleryItems as $galleryItem)
                        <a href="{{ route('gallery.show', $galleryItem->slug) }}" class="lp-gallery-card">
                            <div class="lp-gallery-img-wrap">
                                <img
                                    src="{{ $galleryItem->image_url }}"
                                    alt="{{ $galleryItem->title ?: 'Galeri SCA Audio' }}"
                                    loading="lazy"
                                >
                            </div>
                            <h3 class="lp-gallery-title">
                                {{ $galleryItem->title ?: $galleryItem->category_name }}
                            </h3>
                            <p class="lp-gallery-desc">
                                {{ $galleryItem->description ?: 'Dokumentasi pengerjaan instalasi audio mobil di workshop SCA Audio.' }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 5. LOKASI & KUNJUNGAN SECTION --}}
    <section id="lokasi-bengkel" class="lp-location-sec">
        <div class="lp-container">
            <div class="lp-location-grid">
                <div>
                    <span class="lp-eyebrow-olive" style="color:#787872;">LOKASI &amp; KUNJUNGAN &bull; KUNJUNGI KAMI</span>
                    <h2 class="lp-sec-title">Kunjungi bengkel SCA Audio</h2>
                    <p class="lp-sec-subtitle">
                        Konsultasikan kebutuhan audio mobil dan rencanakan pemasangan bersama tim kami. Temukan lokasi bengkel SCA Audio Purwokerto.
                    </p>

                    <div class="lp-address-card">
                        <div class="lp-pin-icon">
                            <span class="lp-pin-dot"></span>
                        </div>
                        <div style="flex:1; min-width:0;">
                            <span style="display:block; font-size:0.62rem; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; color:#8A8A82;">
                                ALAMAT BENGKEL &mdash; {{ $shopTagline ?: $shopName }}
                            </span>
                            <strong style="display:block; font-size:0.875rem; color:#141414; margin-top:0.2rem;">
                                {{ $address ?: 'Alamat lengkap bengkel belum ditambahkan' }}
                            </strong>
                            <p style="margin:0.3rem 0 0; font-size:0.75rem; color:#787872; line-height:1.45;">
                                Jam Operasional: {{ $operatingHours }}
                                @if ($whatsappNumber)
                                    &bull; WhatsApp: <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsappNumber) }}" target="_blank" rel="noopener noreferrer" style="color:#141414; font-weight:700;">{{ $whatsappNumber }}</a>
                                @endif
                            </p>

                            @if ($googleMapsUrl)
                                <div style="margin-top:0.85rem;">
                                    <a href="{{ $googleMapsUrl }}" target="_blank" rel="noopener noreferrer" class="lp-btn-lime" style="padding:0.5rem 1rem; font-size:0.75rem;">
                                        Buka di Google Maps &nearr;
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div>
                    <div class="lp-map-card">
                        @if ($hasCoordinates)
                            <div
                                id="workshop-map"
                                style="width:100%; height:310px; z-index:1;"
                                aria-label="Peta Lokasi {{ $shopTagline ?: $shopName }}"
                            ></div>
                        @else
                            {{-- Illustrative Map Placeholder matching screenshot + test fallback --}}
                            <div style="position:relative; width:100%; height:290px; background-color:#ECEFE2; overflow:hidden; padding:1.25rem;">
                                <div style="position:absolute; top:0; bottom:0; left:24%; width:18px; background:#F7F8F2;"></div>
                                <div style="position:absolute; top:42%; left:0; right:0; height:18px; background:#F7F8F2;"></div>
                                <div style="position:absolute; top:18%; left:8%; width:55px; height:36px; border-radius:6px; background:#DCE2CC;"></div>
                                <div style="position:absolute; top:22%; left:34%; width:75px; height:28px; border-radius:6px; background:#DCE2CC;"></div>
                                <div style="position:absolute; top:16%; right:18%; width:85px; height:38px; border-radius:6px; background:#DCE2CC;"></div>
                                <div style="position:absolute; bottom:18%; left:10%; width:70px; height:32px; border-radius:6px; background:#DCE2CC;"></div>
                                <div style="position:absolute; bottom:14%; left:42%; width:75px; height:34px; border-radius:6px; background:#DCE2CC;"></div>
                                <div style="position:absolute; bottom:20%; right:10%; width:65px; height:30px; border-radius:6px; background:#DCE2CC;"></div>

                                <span style="position:relative; z-index:2; display:inline-block; background:#FFFFFF; padding:0.3rem 0.7rem; border-radius:99px; font-size:0.6rem; font-weight:800; letter-spacing:0.05em; color:#141414;">
                                    PETA LOKASI BENGKEL
                                </span>

                                <div style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); width:44px; height:44px; border-radius:999px; background:#D2FF28; display:flex; align-items:center; justify-content:center; box-shadow:0 8px 20px rgba(0,0,0,0.12);">
                                    <span style="width:12px; height:12px; border-radius:999px; background:#141414;"></span>
                                </div>

                                <div style="position:absolute; bottom:0.85rem; left:1.25rem; z-index:2; font-size:0.68rem; color:#6E7066;">
                                    Lokasi bengkel belum tersedia. Visual peta ilustratif &middot; koordinat belum diatur.
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. FOOTER --}}
    <footer class="lp-footer">
        <div class="lp-container">
            <div class="lp-footer-grid">
                {{-- Brand Info --}}
                <div>
                    <a href="{{ route('home') }}" class="lp-logo-link" style="margin-bottom:0.85rem;">
                        <span class="lp-logo-badge"></span>
                        <span class="lp-logo-main" style="font-size:1rem;">SCA AUDIO</span>
                    </a>
                    <div style="font-size:0.78rem; font-weight:600; color:#E4E4E7; margin-bottom:0.4rem;">
                        Sound that moves you.
                    </div>
                    <p style="font-size:0.72rem; line-height:1.55; color:#A1A1AA; margin:0; max-width:30ch;">
                        {{ $aboutSummary }}
                    </p>
                </div>

                {{-- Explore --}}
                <div>
                    <h4 class="lp-footer-col-title">EXPLORE</h4>
                    <ul class="lp-footer-links">
                        <li><a href="{{ route('services.index') }}">Layanan Bengkel</a></li>
                        <li><a href="{{ route('custom-request.create') }}">Custom Request</a></li>
                        <li><a href="{{ route('gallery.index') }}">Galeri Instalasi</a></li>
                        <li><a href="#lokasi-bengkel">Lokasi Workshop</a></li>
                    </ul>
                </div>

                {{-- Help & Support --}}
                <div>
                    <h4 class="lp-footer-col-title">LAYANAN PELANGGAN</h4>
                    <ul class="lp-footer-links">
                        @auth
                            <li><a href="{{ route('orders.index') }}">Riwayat Pesanan</a></li>
                            <li><a href="{{ route('cart.index') }}">Keranjang Saya</a></li>
                            <li><a href="{{ route('profile') }}">Pengaturan Profil</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Masuk Akun</a></li>
                            <li><a href="{{ route('register') }}">Daftar Akun Baru</a></li>
                        @endauth
                        <li><a href="#lokasi-bengkel">Hubungi Bengkel</a></li>
                    </ul>
                </div>

                {{-- About SCA --}}
                <div>
                    <h4 class="lp-footer-col-title">ABOUT SCA</h4>
                    <ul class="lp-footer-links">
                        <li><a href="{{ route('home') }}">Profil Bengkel</a></li>
                        <li><a href="{{ route('gallery.index') }}">Galeri Proyek</a></li>
                        <li><a href="{{ asset('images/kredit-foto.html') }}">Kredit foto</a></li>
                        <li><a href="{{ route('services.index') }}">Jadwal Workshop</a></li>
                        <li><a href="#lokasi-bengkel">Get in touch</a></li>
                    </ul>
                </div>

                {{-- Direct Consultation CTA --}}
                <div>
                    <h4 class="lp-footer-col-title">KONSULTASI AUDIO MOBIL</h4>
                    <p style="font-size:0.72rem; color:#A1A1AA; line-height:1.5; margin:0 0 0.85rem;">
                        Jadwalkan pemasangan layanan standar atau konsultasikan modifikasi audio khusus bersama teknisi kami.
                    </p>
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <a href="{{ route('services.index') }}" class="lp-btn-lime" style="font-size:0.75rem; padding:0.6rem 1.1rem;">
                            Pilih Layanan
                        </a>
                        <a href="{{ route('custom-request.create') }}" class="lp-btn-white" style="font-size:0.75rem; padding:0.6rem 1.1rem; background:rgba(255,255,255,0.08); color:#FFF; border-color:rgba(255,255,255,0.15);">
                            Custom Request
                        </a>
                    </div>
                </div>
            </div>

            <div class="lp-footer-bottom">
                <div>&copy; {{ date('Y') }} {{ $shopName }} ({{ $shopTagline }}). All rights reserved.</div>
                <div>{{ $operatingHours }}</div>
            </div>
        </div>
    </footer>

    @if ($hasCoordinates)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mapEl = document.getElementById('workshop-map');
            if (!mapEl || typeof L === 'undefined') return;

            const lat = {{ $lat }};
            const lng = {{ $lng }};
            const map = L.map('workshop-map', {
                scrollWheelZoom: false,
            }).setView([lat, lng], 16);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>'
            }).addTo(map);

            const marker = L.marker([lat, lng]).addTo(map);
            const popupHtml = `
                <div style="font-family: inherit; font-size: 13px;">
                    <div style="font-weight: 700; color: #111111; margin-bottom: 4px;">{{ addslashes($shopTagline ?: $shopName) }}</div>
                    <div style="color: #52525b; font-size: 12px; line-height: 1.4;">{{ addslashes($address) }}</div>
                </div>
            `;
            marker.bindPopup(popupHtml).openPopup();
        });
        </script>
    @endif

    @include('partials.notifications')
</body>
</html>
