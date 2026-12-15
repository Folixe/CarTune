@php
    $isCustomerLayout = auth()->check() && auth()->user()->hasRole('pembeli');
@endphp
@extends($isCustomerLayout ? 'layouts.customer' : 'layouts.app')
@section('title', 'Ajukan Custom Request — CarTune SCA')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* Enable position:sticky on desktop by overriding overflow-x:hidden from layout/app.css */
    html, body {
        overflow-x: clip !important;
    }

    #customer-main-content {
        background-color: #F4F5ED !important;
        color: #141414 !important;
        overflow-x: clip !important;
    }
    #customer-main-content > footer {
        background-color: #F4F5ED !important;
        border-top-color: #E5E6DD !important;
        color: #787870 !important;
    }

    @if (!$isCustomerLayout)
    body {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    @endif

    .cr-wrapper {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #141414;
    }

    /* Top Dark Acoustic Circle Banner */
    .cr-hero {
        position: relative;
        background-color: #0D0D0D;
        background-image: url("data:image/svg+xml,%3Csvg width='120' height='120' viewBox='0 0 120 120' xmlns='http://www.w3.org/2000/svg'%3E%3Cdefs%3E%3CradialGradient id='g' cx='35%25' cy='30%25' r='70%25'%3E%3Cstop offset='0%25' stop-color='%23272727'/%3E%3Cstop offset='55%25' stop-color='%23141414'/%3E%3Cstop offset='100%25' stop-color='%23080808'/%3E%3C/radialGradient%3E%3C/defs%3E%3Ccircle cx='60' cy='60' r='56' fill='url(%23g)' stroke='%232f2f2f' stroke-width='1.5'/%3E%3C/svg%3E");
        background-size: 96px 96px;
        background-position: center top;
        border-radius: 16px;
        overflow: hidden;
        color: #FFFFFF;
        margin-bottom: 1.5rem;
    }
    .cr-hero::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(8, 8, 8, 0.72) 0%, rgba(10, 10, 10, 0.45) 55%, rgba(8, 8, 8, 0.85) 100%);
        pointer-events: none;
    }
    .cr-hero-inner {
        position: relative;
        z-index: 1;
        padding: 1.85rem 2rem;
    }
    @media (min-width: 768px) {
        .cr-hero-inner {
            padding: 2.15rem 2.35rem;
        }
    }
    .cr-hero-eyebrow {
        color: #D2FF28;
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .cr-hero-title {
        margin-top: 0.45rem;
        font-size: clamp(1.45rem, 2.5vw, 2rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: #FFFFFF;
        line-height: 1.2;
    }
    .cr-hero-sub {
        margin-top: 0.45rem;
        font-size: 12px;
        color: #B0B0A8;
        line-height: 1.5;
        max-width: 680px;
    }

    /* 2-Column Main Layout */
    .cr-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.35rem;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .cr-layout {
            grid-template-columns: minmax(0, 1fr) 330px;
        }
    }

    /* Main Form White Card */
    .cr-form-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.5rem 1.35rem;
    }
    @media (min-width: 640px) {
        .cr-form-card {
            padding: 1.85rem 2rem;
        }
    }

    .cr-section {
        padding-bottom: 1.65rem;
        margin-bottom: 1.65rem;
        border-bottom: 1px solid #ECECE4;
    }
    .cr-section:last-of-type {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .cr-sec-title {
        font-size: 13px;
        font-weight: 800;
        color: #141414;
        line-height: 1.3;
    }
    .cr-sec-sub {
        margin-top: 0.2rem;
        font-size: 10.5px;
        color: #888880;
        line-height: 1.45;
    }

    /* Form Fields & Labels */
    .cr-field-label {
        display: block;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #707068;
        margin-bottom: 0.4rem;
    }
    .cr-input {
        width: 100%;
        background-color: #F4F5EC;
        border: 1px solid #E2E4D8;
        border-radius: 8px;
        padding: 0.65rem 0.85rem;
        font-size: 11.5px;
        font-weight: 600;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .cr-input::placeholder {
        color: #9A9A90;
        font-weight: 500;
    }
    .cr-input:focus {
        border-color: #9BB824;
        background-color: #FFFFFF;
    }
    .cr-input[readonly] {
        color: #555550;
        cursor: default;
    }

    .cr-textarea {
        width: 100%;
        background-color: #F4F5EC;
        border: 1px solid #E2E4D8;
        border-radius: 9px;
        padding: 0.75rem 0.9rem;
        font-size: 11.5px;
        font-weight: 500;
        color: #141414;
        outline: none;
        line-height: 1.55;
        resize: vertical;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .cr-textarea::placeholder {
        color: #9A9A90;
    }
    .cr-textarea:focus {
        border-color: #9BB824;
        background-color: #FFFFFF;
    }

    /* Radio Pill Cards (Vehicle Type & Budget) */
    .cr-radio-pill {
        position: relative;
        display: flex;
        align-items: center;
        gap: 0.55rem;
        background-color: #F6F7F0;
        border: 1px solid #E4E5DC;
        border-radius: 8px;
        padding: 0.6rem 0.85rem;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .cr-radio-pill:hover {
        border-color: #C5CE9E;
    }
    .cr-radio-pill.selected {
        background-color: #EEF6D0;
        border-color: #BCE622;
    }
    .cr-radio-pill input[type="radio"] {
        accent-color: #141414;
        width: 12px;
        height: 12px;
        margin: 0;
        flex-shrink: 0;
        cursor: pointer;
    }
    .cr-radio-pill-title {
        font-size: 10.5px;
        font-weight: 700;
        color: #141414;
        line-height: 1.25;
    }

    /* Custom Type Card Grid (Section 3) */
    .cr-type-card {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        background-color: #F6F7F0;
        border: 1px solid #E4E5DC;
        border-radius: 10px;
        padding: 0.8rem 0.9rem;
        cursor: pointer;
        transition: all 0.15s ease;
        min-height: 78px;
    }
    .cr-type-card:hover {
        border-color: #C5CE9E;
    }
    .cr-type-card.selected {
        background-color: #EEF6D0;
        border-color: #BCE622;
    }
    .cr-type-card-head {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }
    .cr-type-card-head input[type="radio"] {
        accent-color: #141414;
        width: 12px;
        height: 12px;
        margin: 0;
        flex-shrink: 0;
        cursor: pointer;
    }
    .cr-type-card-title {
        font-size: 11px;
        font-weight: 800;
        color: #141414;
    }
    .cr-type-card-desc {
        margin-top: 0.35rem;
        font-size: 10px;
        color: #7A7A70;
        line-height: 1.4;
    }

    /* Upload Dropzone (Section 6) */
    .cr-dropzone {
        position: relative;
        background-color: #F6F7F0;
        border: 1px solid #E2E4D8;
        border-radius: 10px;
        padding: 1rem 1.15rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .cr-dropzone:hover {
        border-color: #9BB824;
        background-color: #F2F5E6;
    }
    .cr-dropzone-plus {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #555550;
        font-size: 18px;
        font-weight: 500;
        flex-shrink: 0;
    }
    .cr-dropzone-title {
        font-size: 10.5px;
        font-weight: 800;
        color: #141414;
    }
    .cr-dropzone-sub {
        margin-top: 0.15rem;
        font-size: 9.5px;
        color: #888880;
    }

    /* Bottom Action Buttons */
    .cr-actions {
        margin-top: 1.35rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem;
    }
    .cr-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 11.5px;
        font-weight: 800;
        padding: 0.75rem 2.25rem;
        min-width: 195px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .cr-btn-submit:hover {
        background-color: #c4f018;
    }
    .cr-btn-back {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #FFFFFF;
        color: #141414;
        font-size: 11.5px;
        font-weight: 700;
        padding: 0.75rem 2rem;
        min-width: 195px;
        border-radius: 8px;
        border: 1px solid #E2E4D8;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .cr-btn-back:hover {
        background-color: #F7F7F2;
        border-color: #C8CABE;
    }

    /* Right Sticky Info Card */
    .cr-side-card {
        background-color: #0F100D;
        border-radius: 16px;
        padding: 1.65rem 1.5rem;
        color: #FFFFFF;
    }
    @media (min-width: 1024px) {
        .cr-side-card {
            position: sticky;
            top: 5.25rem;
        }
    }
    .cr-side-eyebrow {
        color: #D2FF28;
        font-size: 8.5px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .cr-side-title {
        margin-top: 0.3rem;
        font-size: 15px;
        font-weight: 800;
        color: #FFFFFF;
        line-height: 1.3;
    }
    .cr-steps {
        margin-top: 1.35rem;
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }
    .cr-step-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
    }
    .cr-step-num {
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        background-color: #D2FF28;
        color: #111111;
        font-size: 9.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .cr-step-text {
        font-size: 11px;
        color: #D4D4CC;
        line-height: 1.45;
        padding-top: 0.15rem;
    }
    .cr-side-note {
        margin-top: 1.65rem;
        background-color: #1B1E17;
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 10px;
        padding: 0.85rem 0.95rem;
        font-size: 10px;
        color: #A3A39A;
        line-height: 1.5;
    }

    .cr-error-alert {
        background-color: #FFF1F2;
        border: 1px solid #FECDD3;
        color: #BE123C;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        font-size: 12px;
        margin-bottom: 1.25rem;
    }
    .cr-field-error {
        margin-top: 0.3rem;
        font-size: 10.5px;
        color: #E11D48;
        font-weight: 600;
    }

    /* Instagram-Style Slide Wizard */
    .cr-story-header {
        margin-bottom: 1.35rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #ECECE4;
    }
    .cr-story-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .cr-story-step-pill {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #556614;
        background-color: #EEF2DE;
        padding: 0.22rem 0.65rem;
        border-radius: 9999px;
    }
    .cr-story-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-top: 1rem;
    }
    .cr-story-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #D7D9CF;
    }
    .cr-story-dot[aria-current="step"] {
        background: #9DBF19;
        box-shadow: 0 0 0 1px #657D10;
    }
    .cr-wizard-nav [hidden] { display: none; }
    @media (prefers-reduced-motion: reduce) {
        .cr-slide.active { animation: none; }
    }
    .cr-slide {
        display: none;
        animation: crSlideIn 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .cr-slide.active {
        display: block;
    }
    .cr-slide .cr-section {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    @keyframes crSlideIn {
        from {
            opacity: 0;
            transform: translateX(var(--slide-offset, 2rem));
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    .cr-wizard-nav {
        margin-top: 1.65rem;
        padding-top: 1.15rem;
        border-top: 1px solid #ECECE4;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
    }
    .cr-btn-next {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        background-color: #D2FF28;
        color: #141414;
        font-size: 12px;
        font-weight: 800;
        padding: 0.75rem 1.85rem;
        border-radius: 9px;
        border: none;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.1s ease;
    }
    .cr-btn-next:hover {
        background-color: #c4f018;
    }
    .cr-btn-prev {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        background-color: #F4F5EC;
        color: #141414;
        font-size: 12px;
        font-weight: 700;
        padding: 0.75rem 1.4rem;
        border-radius: 9px;
        border: 1px solid #E2E4D8;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .cr-btn-prev:hover {
        background-color: #E9EBE0;
    }
</style>

<div class="cr-wrapper">
    {{-- 1. Hero Banner --}}
    <div class="cr-hero">
        <div class="cr-hero-inner">
            <div class="cr-hero-eyebrow">CUSTOM SERVICE / FORM PERMINTAAN</div>
            <h1 class="cr-hero-title">Ceritakan kebutuhan Anda</h1>
            <p class="cr-hero-sub">
                Jelaskan kebutuhan Anda agar admin dapat menilai volume pekerjaan dan menyusun penawaran.
            </p>
        </div>
    </div>

    {{-- Validation Error Alert --}}
    @if ($errors->any())
        <div class="cr-error-alert">
            <div style="font-weight: 800; margin-bottom: 0.35rem;">Mohon periksa kembali isian formulir:</div>
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 2. Main 2-Column Layout --}}
    <div class="cr-layout">
        {{-- LEFT COLUMN: Form Card (Instagram-Style Slide Wizard) --}}
        <form action="{{ route('custom-request.store') }}" method="POST" enctype="multipart/form-data" id="custom-request-form" class="cr-form-card">
            @csrf

            {{-- Story / Carousel Progress Bar --}}
            <div class="cr-story-header">
                <div class="cr-story-meta">
                    <span class="cr-story-step-pill" id="cr-slide-counter" aria-live="polite">Langkah 1 dari 6 &bull; Data Pemesan</span>
                    <span style="font-size:10.5px; color:#888880; font-weight:600;" id="cr-slide-hint">Isi lalu klik Lanjut</span>
                </div>
            </div>

            {{-- SLIDE 1: Informasi Pemesan --}}
            <div class="cr-slide active" data-slide="1" data-slide-name="Data Pemesan">
            <div class="cr-section">
                <h2 class="cr-sec-title">1. Informasi Pemesan</h2>
                <p class="cr-sec-sub">Isi data kontak agar admin dapat menghubungi Anda terkait permintaan custom.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-3.5">
                    <div>
                        <label for="customer_name" class="cr-field-label">NAMA LENGKAP</label>
                        <input
                            type="text"
                            name="customer_name"
                            id="customer_name"
                            value="{{ old('customer_name', $user->name) }}"
                            required
                            class="cr-input"
                            placeholder="Nama lengkap Anda"
                        >
                        @error('customer_name')
                            <p class="cr-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="customer_phone" class="cr-field-label">NOMOR WHATSAPP</label>
                        <input
                            type="tel"
                            name="customer_phone"
                            id="customer_phone"
                            value="{{ old('customer_phone', $user->phone) }}"
                            required
                            class="cr-input"
                            placeholder="Contoh: 08xxxxxxxxxx"
                        >
                        @error('customer_phone')
                            <p class="cr-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="customer_email_display" class="cr-field-label">EMAIL</label>
                        <input
                            type="email"
                            id="customer_email_display"
                            value="{{ $user->email }}"
                            readonly
                            class="cr-input"
                        >
                    </div>
                </div>
            </div>
            </div>

            {{-- SLIDE 2: Informasi Kendaraan --}}
            <div class="cr-slide" data-slide="2" data-slide-name="Info Kendaraan">
            <div class="cr-section">
                <h2 class="cr-sec-title">2. Informasi Kendaraan</h2>
                <p class="cr-sec-sub">Pilih kendaraan yang akan dikerjakan di workshop SCA Audio.</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 mt-3.5">
                    <div>
                        <label for="vehicle_brand" class="cr-field-label">MEREK KENDARAAN</label>
                        <input
                            type="text"
                            name="vehicle_brand"
                            id="vehicle_brand"
                            value="{{ old('vehicle_brand') }}"
                            required
                            class="cr-input"
                            placeholder="Toyota"
                        >
                        @error('vehicle_brand')
                            <p class="cr-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="vehicle_model" class="cr-field-label">MODEL KENDARAAN</label>
                        <input
                            type="text"
                            name="vehicle_model"
                            id="vehicle_model"
                            value="{{ old('vehicle_model') }}"
                            required
                            class="cr-input"
                            placeholder="Avanza"
                        >
                        @error('vehicle_model')
                            <p class="cr-field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="vehicle_year" class="cr-field-label">TAHUN KENDARAAN</label>
                        <input
                            type="number"
                            name="vehicle_year"
                            id="vehicle_year"
                            min="1950"
                            max="{{ date('Y') + 1 }}"
                            value="{{ old('vehicle_year') }}"
                            class="cr-input"
                            placeholder="2020"
                        >
                        @error('vehicle_year')
                            <p class="cr-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Jenis Kendaraan Radio Group --}}
                <div class="mt-4">
                    <label class="cr-field-label">JENIS KENDARAAN</label>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5" id="vehicle-type-group">
                        <label class="cr-radio-pill {{ old('vehicle_type', 'mobil_pribadi') === 'mobil_pribadi' ? 'selected' : '' }}">
                            <input
                                type="radio"
                                name="vehicle_type"
                                value="mobil_pribadi"
                                {{ old('vehicle_type', 'mobil_pribadi') === 'mobil_pribadi' ? 'checked' : '' }}
                                onchange="handleVehicleTypeChange(this)"
                            >
                            <span class="cr-radio-pill-title">Mobil Pribadi (MPV / Sedan / SUV)</span>
                        </label>

                        <label class="cr-radio-pill {{ old('vehicle_type') === 'mobil_niaga' ? 'selected' : '' }}">
                            <input
                                type="radio"
                                name="vehicle_type"
                                value="mobil_niaga"
                                {{ old('vehicle_type') === 'mobil_niaga' ? 'checked' : '' }}
                                onchange="handleVehicleTypeChange(this)"
                            >
                            <span class="cr-radio-pill-title">Mobil Niaga (HiAce / Pickup / Elf)</span>
                        </label>

                        <label class="cr-radio-pill {{ old('vehicle_type') === 'lainnya' ? 'selected' : '' }}">
                            <input
                                type="radio"
                                name="vehicle_type"
                                value="lainnya"
                                {{ old('vehicle_type') === 'lainnya' ? 'checked' : '' }}
                                onchange="handleVehicleTypeChange(this)"
                            >
                            <span class="cr-radio-pill-title">Lainnya</span>
                        </label>
                    </div>
                    @error('vehicle_type')
                        <p class="cr-field-error">{{ $message }}</p>
                    @enderror

                    {{-- Dynamic Input if "Lainnya" is selected --}}
                    <div id="vehicle_type_other_wrapper" class="mt-3 {{ old('vehicle_type') === 'lainnya' ? '' : 'hidden' }}">
                        <label for="vehicle_type_other" class="cr-field-label">SEBUTKAN JENIS KENDARAAN ANDA</label>
                        <input
                            type="text"
                            name="vehicle_type_other"
                            id="vehicle_type_other"
                            value="{{ old('vehicle_type_other') }}"
                            class="cr-input"
                            placeholder="Contoh: Bus, Truk, Kendaraan Khusus"
                        >
                        @error('vehicle_type_other')
                            <p class="cr-field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
            </div>

            {{-- SLIDE 3: Jenis Permintaan Custom --}}
            <div class="cr-slide" data-slide="3" data-slide-name="Jenis Custom">
            <div class="cr-section">
                <h2 class="cr-sec-title">3. Jenis Permintaan Custom</h2>
                <p class="cr-sec-sub">Pilih jenis layanan custom yang paling sesuai dengan kebutuhan kendaraan.</p>

                @php
                    $customTypes = [
                        'boks_subwoofer' => [
                            'title' => 'Boks Subwoofer',
                            'desc' => 'Rancang satu boks atau cek harga boks jadi untuk mobil Anda.',
                        ],
                        'custom_audio' => [
                            'title' => 'Custom Audio',
                            'desc' => 'Pembuatan sistem audio sesuai karakter suara yang diinginkan.',
                        ],
                        'upgrade_audio' => [
                            'title' => 'Upgrade Audio',
                            'desc' => 'Peningkatan speaker, amplifier, atau subwoofer.',
                        ],
                        'custom_interior' => [
                            'title' => 'Custom Interior',
                            'desc' => 'Pembuatan panel, pilar 3-way, konsol, dan kosmetik bagasi.',
                        ],
                        'soundproofing' => [
                            'title' => 'Soundproofing',
                            'desc' => 'Pemasangan peredam kabin, pintu, lantai, dan kap mesin.',
                        ],
                        'instalasi_perangkat' => [
                            'title' => 'Instalasi Perangkat',
                            'desc' => 'Pemasangan head unit, DSP, kamera, atau aksesori.',
                        ],
                        'tuning_dsp' => [
                            'title' => 'Tuning DSP & RTA',
                            'desc' => 'Kalibrasi suara presisi, time alignment, & equalizer RTA.',
                        ],
                        'aksesori_kamera' => [
                            'title' => 'Kamera 360° & Ambient',
                            'desc' => 'Pemasangan kamera 360°, dashcam dual, & ambient light RGB.',
                        ],
                        'lainnya' => [
                            'title' => 'Lainnya',
                            'desc' => 'Kebutuhan khusus di luar pilihan yang tersedia.',
                        ],
                    ];
                    $requestedType = request('jenis');
                    $defaultCustomType = array_key_exists($requestedType, $customTypes) ? $requestedType : 'custom_audio';
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2.5 mt-3.5" id="custom-type-group">
                    @foreach ($customTypes as $key => $info)
                        <label class="cr-type-card {{ old('custom_type', $defaultCustomType) === $key ? 'selected' : '' }}">
                            <div class="cr-type-card-head">
                                <input
                                    type="radio"
                                    name="custom_type"
                                    value="{{ $key }}"
                                    {{ old('custom_type', $defaultCustomType) === $key ? 'checked' : '' }}
                                    onchange="handleCustomTypeChange(this)"
                                >
                                <span class="cr-type-card-title">{{ $info['title'] }}</span>
                            </div>
                            <p class="cr-type-card-desc">{{ $info['desc'] }}</p>
                        </label>
                    @endforeach
                </div>
                @error('custom_type')
                    <p class="cr-field-error">{{ $message }}</p>
                @enderror

                {{-- Dynamic Input if "Lainnya" is selected --}}
                <div id="custom_type_other_wrapper" class="mt-3 {{ old('custom_type') === 'lainnya' ? '' : 'hidden' }}">
                    <label for="custom_type_other" class="cr-field-label">JELASKAN KEBUTUHAN CUSTOM ANDA</label>
                    <input
                        type="text"
                        name="custom_type_other"
                        id="custom_type_other"
                        value="{{ old('custom_type_other') }}"
                        class="cr-input"
                        placeholder="Sebutkan jenis custom yang Anda inginkan"
                    >
                    @error('custom_type_other')
                        <p class="cr-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            </div>

            {{-- SLIDE 4: Konfigurasi & Estimasi Custom --}}
            <div class="cr-slide" data-slide="4" data-slide-name="Konfigurasi Custom">
                @include('custom-requests.box-form')
                @include('custom-requests.install-form')
                <div id="custom-other-slide-note" hidden class="rounded-xl border border-[#E4E5DC] bg-[#F6F7F0] p-4 text-xs text-[#555550]">
                    Anda memilih kategori <strong>Lainnya</strong>. Silakan lanjut ke langkah berikutnya untuk menjelaskan detail kebutuhan Anda.
                </div>
            </div>

            {{-- SLIDE 5: Detail Kebutuhan & Estimasi Anggaran --}}
            <div class="cr-slide" data-slide="5" data-slide-name="Detail & Anggaran">
            <div class="cr-section">
                <h2 class="cr-sec-title">5. Detail Kebutuhan &amp; Keinginan</h2>
                <p class="cr-sec-sub">Jelaskan kebutuhan, kendala, atau catatan tambahan untuk teknisi.</p>

                <div class="mt-3.5">
                    <label for="description" class="cr-field-label">DETAIL KEBUTUHAN</label>
                    <textarea
                        name="description"
                        id="description"
                        rows="3"
                        minlength="10"
                        maxlength="5000"
                        required
                        class="cr-textarea"
                        placeholder="Tuliskan kebutuhan, kendala, komponen yang sudah dimiliki, atau hasil akhir yang Anda inginkan."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="cr-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- SECTION 5: Estimasi Anggaran --}}
            <div class="cr-section" style="margin-top:1.5rem;">
                <h2 class="cr-sec-title">Estimasi Anggaran</h2>
                <p class="cr-sec-sub">Pilih kisaran anggaran agar admin dapat menyiapkan rekomendasi.</p>

                @php
                    $budgets = [
                        'under_3m' => 'Di bawah Rp 3 juta',
                        '3m_5m' => 'Rp 3–5 juta',
                        '5m_10m' => 'Rp 5–10 juta',
                        '10m_20m' => 'Rp 10–20 juta',
                        'above_20m' => 'Di atas Rp 20 juta',
                        'undecided' => 'Konsultasi dahulu',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 mt-3.5" id="budget-range-group">
                    @foreach ($budgets as $val => $label)
                        <label class="cr-radio-pill {{ old('budget_range', 'undecided') === $val ? 'selected' : '' }}">
                            <input
                                type="radio"
                                name="budget_range"
                                value="{{ $val }}"
                                {{ old('budget_range', 'undecided') === $val ? 'checked' : '' }}
                                onchange="handleBudgetChange(this)"
                            >
                            <span class="cr-radio-pill-title">{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
                @error('budget_range')
                    <p class="cr-field-error">{{ $message }}</p>
                @enderror
            </div>
            </div>

            {{-- SLIDE 6: Foto Referensi & Kirim --}}
            <div class="cr-slide" data-slide="6" data-slide-name="Foto & Kirim">
            <div class="cr-section">
                <h2 class="cr-sec-title">6. Foto Kendaraan &amp; Referensi Desain</h2>
                <p class="cr-sec-sub">Opsional — unggah foto dashboard, speaker, bagasi, atau gambar referensi desain agar admin lebih paham kebutuhan Anda.</p>

                <div class="mt-3.5">
                    <div class="cr-dropzone">
                        <input
                            type="file"
                            name="images[]"
                            id="image-input"
                            multiple
                            accept="image/jpeg,image/png,image/webp"
                            class="
                                absolute inset-0 w-full h-full opacity-0 cursor-pointer
                            "
                            onchange="handleFilesSelect(event)"
                        >
                        <span class="cr-dropzone-plus">+</span>
                        <div class="pointer-events-none">
                            <div class="cr-dropzone-title">Unggah foto dashboard, speaker, bagasi, atau gambar referensi desain</div>
                            <div class="cr-dropzone-sub">JPG / PNG / WEBP &bull; Maksimal 5 file (Maks. 2MB per file) &bull; Foto membantu admin memahami kebutuhan Anda.</div>
                        </div>
                    </div>

                    {{-- Client-side Validation Error --}}
                    <div id="image-client-error" class="hidden cr-field-error mt-2"></div>

                    {{-- Preview Gallery Container --}}
                    <div id="preview-container" class="mt-3 grid grid-cols-2 sm:grid-cols-5 gap-2.5 hidden"></div>

                    @error('images')
                        <p class="cr-field-error">{{ $message }}</p>
                    @enderror
                    @error('images.*')
                        <p class="cr-field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            </div>

            {{-- Slide Wizard Navigation Footer --}}
            <div class="cr-wizard-nav">
                <div class="flex items-center gap-2">
                    <button type="button" id="cr-prev-btn" class="cr-btn-prev" hidden>
                        ← Sebelumnya
                    </button>
                    <a href="{{ route('services.index') }}" id="cr-back-services-link" class="cr-btn-prev" style="text-decoration:none;">
                        Kembali ke Layanan
                    </a>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" id="cr-next-btn" class="cr-btn-next">
                        Lanjut →
                    </button>
                    <button type="submit" id="submit-btn" class="cr-btn-submit" hidden style="min-width:180px;">
                        <span id="submit-btn-text">Kirim Permintaan ✓</span>
                    </button>
                </div>
            </div>
            <div class="cr-story-dots" aria-hidden="true"></div>
        </form>

        {{-- RIGHT COLUMN: Process Info & Live Summary Card --}}
        <aside class="cr-side-card">
            {{-- Live Interactive Summary --}}
            <div id="cr-live-summary" style="padding-bottom:1.15rem; margin-bottom:1.15rem; border-bottom:1px solid rgba(255,255,255,0.1);">
                <div class="cr-side-eyebrow">RINGKASAN PERMINTAAN</div>
                <div id="cr-sum-type" style="margin-top:0.35rem; font-size:14.5px; font-weight:800; color:#FFFFFF;">Custom Audio</div>
                <div id="cr-sum-vehicle" style="margin-top:0.15rem; font-size:11px; color:#A8A89E;">Lengkapi info kendaraan</div>

                <div id="cr-sum-items" style="display:flex; flex-wrap:wrap; gap:0.35rem; margin-top:0.75rem;"></div>

                <div id="cr-sum-estimate-box" style="margin-top:0.85rem; background:#191B15; border:1px solid rgba(210,255,40,0.25); border-radius:10px; padding:0.75rem 0.85rem;">
                    <div style="font-size:9px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:#D2FF28;">Estimasi Biaya</div>
                    <div id="cr-sum-price" style="font-size:14.5px; font-weight:800; color:#FFFFFF; margin-top:0.2rem;">Pilih spesifikasi di form</div>
                    <div style="font-size:10px; color:#9A9A90; margin-top:0.15rem;">Admin akan memberikan estimasi hari kerja setelah meninjau volume pekerjaan dan antrean bengkel.</div>
                </div>
            </div>

            <div class="cr-side-eyebrow">ALUR PERMINTAAN CUSTOM</div>
            <h2 class="cr-side-title">Dari request ke penawaran</h2>

            <div class="cr-steps">
                <div class="cr-step-item">
                    <span class="cr-step-num">01</span>
                    <div class="cr-step-text">Admin meninjau kebutuhan dan foto referensi.</div>
                </div>
                <div class="cr-step-item">
                    <span class="cr-step-num">02</span>
                    <div class="cr-step-text">Admin menyiapkan rekomendasi komponen dan harga.</div>
                </div>
                <div class="cr-step-item">
                    <span class="cr-step-num">03</span>
                    <div class="cr-step-text">Anda menyetujui penawaran atau meminta revisi.</div>
                </div>
                <div class="cr-step-item">
                    <span class="cr-step-num">04</span>
                    <div class="cr-step-text">Pilih jadwal workshop setelah penawaran disetujui.</div>
                </div>
            </div>

            <div class="cr-side-note">
                Permintaan custom langsung tercatat pada halaman Riwayat Pesanan Anda. Tim admin akan meninjau spesifikasi dan mengonfirmasi detail pengerjaan.
            </div>
        </aside>
    </div>
</div>

<script>
    let selectedFiles = [];

    function updateGroupSelectedState(groupId) {
        const container = document.getElementById(groupId);
        if (!container) return;
        const labels = container.querySelectorAll('label');
        labels.forEach(label => {
            const radio = label.querySelector('input[type="radio"]');
            if (radio && radio.checked) {
                label.classList.add('selected');
            } else {
                label.classList.remove('selected');
            }
        });
    }

    function handleVehicleTypeChange(radio) {
        updateGroupSelectedState('vehicle-type-group');
        const wrapper = document.getElementById('vehicle_type_other_wrapper');
        const input = document.getElementById('vehicle_type_other');
        if (radio.value === 'lainnya') {
            wrapper.classList.remove('hidden');
            input.setAttribute('required', 'required');
            input.focus();
        } else {
            wrapper.classList.add('hidden');
            input.removeAttribute('required');
        }
    }

    function handleCustomTypeChange(radio) {
        updateGroupSelectedState('custom-type-group');
        const wrapper = document.getElementById('custom_type_other_wrapper');
        const input = document.getElementById('custom_type_other');
        if (radio.value === 'lainnya') {
            wrapper.classList.remove('hidden');
            input.setAttribute('required', 'required');
            input.focus();
        } else {
            wrapper.classList.add('hidden');
            input.removeAttribute('required');
        }
    }

    function handleBudgetChange(radio) {
        updateGroupSelectedState('budget-range-group');
    }

    function handleFilesSelect(event) {
        const input = event.target;
        const errBox = document.getElementById('image-client-error');
        errBox.classList.add('hidden');
        errBox.innerText = '';

        if (!input.files || input.files.length === 0) return;

        const newFiles = Array.from(input.files);

        if (selectedFiles.length + newFiles.length > 5) {
            const msg = 'Maksimal total 5 foto referensi yang diperbolehkan.';
            errBox.innerText = msg;
            errBox.classList.remove('hidden');
            if (typeof window.showToast === 'function') window.showToast(msg, 'warning');
            return;
        }

        const allowedMime = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
        for (let file of newFiles) {
            if (!allowedMime.includes(file.type.toLowerCase())) {
                const msg = `File "${file.name}" bukan format yang didukung (gunakan JPG, PNG, WEBP).`;
                errBox.innerText = msg;
                errBox.classList.remove('hidden');
                if (typeof window.showToast === 'function') window.showToast(msg, 'warning');
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                const msg = `File "${file.name}" melebihi batas ukuran maksimal 2 MB.`;
                errBox.innerText = msg;
                errBox.classList.remove('hidden');
                if (typeof window.showToast === 'function') window.showToast(msg, 'warning');
                return;
            }
        }

        selectedFiles = selectedFiles.concat(newFiles);
        syncInputFiles();
        renderPreviews();
    }

    function removeFile(index) {
        selectedFiles.splice(index, 1);
        syncInputFiles();
        renderPreviews();
    }

    function syncInputFiles() {
        const input = document.getElementById('image-input');
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
    }

    function renderPreviews() {
        const container = document.getElementById('preview-container');
        container.innerHTML = '';

        if (selectedFiles.length === 0) {
            container.classList.add('hidden');
            return;
        }

        container.classList.remove('hidden');

        selectedFiles.forEach((file, idx) => {
            const card = document.createElement('div');
            card.style.cssText = 'position: relative; border-radius: 10px; border: 1px solid #E2E4D8; background: #F6F7F0; overflow: hidden; aspect-ratio: 1 / 1; display: flex; align-items: center; justify-content: center;';

            const img = document.createElement('img');
            img.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
            img.src = URL.createObjectURL(file);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.style.cssText = 'position: absolute; top: 6px; right: 6px; width: 22px; height: 22px; border-radius: 9999px; background: rgba(225, 29, 72, 0.92); color: #fff; font-size: 12px; font-weight: 800; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;';
            removeBtn.innerHTML = '&times;';
            removeBtn.title = 'Hapus foto';
            removeBtn.onclick = (e) => {
                e.preventDefault();
                removeFile(idx);
            };

            const label = document.createElement('div');
            label.style.cssText = 'position: absolute; bottom: 0; left: 0; right: 0; background: rgba(15, 15, 15, 0.75); padding: 3px 6px; font-size: 9px; color: #F4F5ED; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-align: center;';
            label.innerText = file.name;

            card.appendChild(img);
            card.appendChild(removeBtn);
            card.appendChild(label);
            container.appendChild(card);
        });
    }

    (() => {
        const form = document.getElementById('custom-request-form');
        const slides = Array.from(form.querySelectorAll('.cr-slide'));
        const dots = form.querySelector('.cr-story-dots');
        const previous = form.querySelector('#cr-prev-btn');
        const next = form.querySelector('#cr-next-btn');
        const submit = form.querySelector('#submit-btn');
        let current = 0;

        slides.forEach(() => {
            const dot = document.createElement('span');
            dot.className = 'cr-story-dot';
            dots.append(dot);
        });

        function showSlide(index, focus = true) {
            form.style.setProperty('--slide-offset', index < current ? '-2rem' : '2rem');
            current = index;
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === current);
                dots.children[i].setAttribute('aria-current', i === current ? 'step' : 'false');
            });
            const last = current === slides.length - 1;
            form.querySelector('#cr-slide-counter').textContent =
                `Langkah ${current + 1} dari ${slides.length} · ${slides[current].dataset.slideName}`;
            form.querySelector('#cr-slide-hint').textContent = last ? 'Siap dikirim' : 'Isi lalu klik Lanjut';
            form.querySelector('#cr-back-services-link').hidden = current !== 0;
            previous.hidden = current === 0;
            next.hidden = last;
            submit.hidden = !last;
            if (focus) {
                slides[current].tabIndex = -1;
                slides[current].focus();
            }
        }

        function advance() {
            const invalid = slides[current].querySelector('input:invalid, select:invalid, textarea:invalid');
            if (invalid) {
                invalid.reportValidity();
            } else if (current < slides.length - 1) {
                showSlide(current + 1);
            }
        }

        previous.addEventListener('click', () => showSlide(current - 1));
        next.addEventListener('click', advance);

        let start;
        form.addEventListener('touchstart', event => {
            start = event.touches.length === 1 && !event.target.closest('input, textarea, select, button, a, label')
                ? event.touches[0] : null;
        }, { passive: true });
        form.addEventListener('touchend', event => {
            if (!start) return;
            const dx = event.changedTouches[0].clientX - start.clientX;
            const dy = event.changedTouches[0].clientY - start.clientY;
            start = null;
            if (Math.abs(dx) < 60 || Math.abs(dx) < 2 * Math.abs(dy)) return;
            if (dx < 0) advance();
            else if (current > 0) showSlide(current - 1);
        }, { passive: true });

        for (const name of ['vehicle_type', 'custom_type']) {
            form.elements[name + '_other'].required = form.elements[name].value === 'lainnya';
        }
        const otherNote = form.querySelector('#custom-other-slide-note');
        function updateNote() {
            otherNote.hidden = form.elements.custom_type.value !== 'lainnya';
        }
        form.querySelector('#custom-type-group').addEventListener('change', updateNote);
        updateNote();
        const errorIndex = slides.findIndex(slide => slide.querySelector('p.cr-field-error'));
        showSlide(Math.max(errorIndex, 0), false);

        // Handle Enter through the same per-slide validation as the Next button.
        form.noValidate = true;
        form.addEventListener('submit', event => {
            if (current < slides.length - 1) {
                event.preventDefault();
                advance();
                return;
            }
            const invalid = form.querySelector('input:invalid, select:invalid, textarea:invalid');
            if (invalid) {
                event.preventDefault();
                showSlide(slides.indexOf(invalid.closest('.cr-slide')));
                invalid.reportValidity();
                return;
            }
            submit.disabled = true;
            form.querySelector('#submit-btn-text').textContent = 'Mengirim Permintaan...';
        });
    })();

    // Live Sidebar Summary Sync
    (() => {
        const form = document.getElementById('custom-request-form');
        const sumType = document.getElementById('cr-sum-type');
        const sumVehicle = document.getElementById('cr-sum-vehicle');
        const sumItems = document.getElementById('cr-sum-items');
        const sumPrice = document.getElementById('cr-sum-price');
        if (!form || !sumType) return;

        function refreshSummary() {
            const checkedType = form.querySelector('input[name="custom_type"]:checked');
            const typeVal = checkedType ? checkedType.value : 'custom_audio';
            if (checkedType) {
                const titleEl = checkedType.closest('label')?.querySelector('.cr-type-card-title');
                sumType.textContent = titleEl ? titleEl.textContent.trim() : typeVal;
            }
            const brand = form.elements.vehicle_brand?.value?.trim() || '';
            const model = form.elements.vehicle_model?.value?.trim() || '';
            const year = form.elements.vehicle_year?.value?.trim() || '';
            sumVehicle.textContent = (brand || model)
                ? `${brand} ${model}${year ? ' (' + year + ')' : ''}`.trim()
                : 'Lengkapi info kendaraan';

            if (sumItems) {
                const tags = [];
                if (typeVal === 'boks_subwoofer') {
                    const sz = form.elements.box_size?.value;
                    if (sz) tags.push(`Sub ${sz}"`);
                    const ds = form.elements.box_design?.value;
                    if (ds && ds !== 'bebas') tags.push(ds);
                    const fn = form.elements.box_finish?.value;
                    if (fn && fn !== 'bebas') tags.push(fn);
                } else {
                    const sp = Number(form.elements.install_speaker_pairs?.value || 0);
                    const sb = Number(form.elements.install_subwoofer_count?.value || 0);
                    if (sp > 0) tags.push(`${sp} Pasang Speaker`);
                    if (sb > 0) tags.push(`${sb} Subwoofer`);
                    if (form.elements.install_has_amplifier?.checked) tags.push('Amplifier');
                    if (form.elements.install_has_head_unit?.checked) tags.push('Head Unit');
                    if (form.elements.install_has_dsp?.checked) tags.push('DSP + RTA');
                    if (form.elements.install_is_3way?.checked) tags.push('3-Way');
                    if (form.elements.install_has_camera_360?.checked) tags.push('Kamera 360°');
                    if (form.elements.install_has_dashcam?.checked) tags.push('Dashcam');
                    if (form.elements.install_has_ambient_light?.checked) tags.push('Ambient Light');
                    const damp = form.elements.install_damping_scope?.value;
                    if (damp && damp !== 'none') tags.push('Peredam');
                    const inter = form.elements.install_interior_design?.value;
                    if (inter && inter !== 'none') tags.push('Interior Custom');
                }
                sumItems.innerHTML = tags.map(t => `<span style="background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.12); color:#E4E4DC; font-size:10px; font-weight:600; padding:2px 8px; border-radius:999px;">${t}</span>`).join('');
            }
        }

        form.addEventListener('input', refreshSummary);
        form.addEventListener('change', refreshSummary);
        window.addEventListener('cartune:estimate-updated', (e) => {
            const est = e.detail;
            if (!est) return;
            const fmt = v => 'Rp' + Number(v).toLocaleString('id-ID');
            if (est.low !== undefined && est.high !== undefined) {
                sumPrice.textContent = est.low === est.high ? fmt(est.low) : `${fmt(est.low)} – ${fmt(est.high)}`;
                sumPrice.style.color = '#D2FF28';
            } else {
                sumPrice.textContent = 'Perlu tinjauan teknisi';
                sumPrice.style.color = '#FFFFFF';
            }

        });

        refreshSummary();
    })();

    // Instagram-Style Slide Wizard Controller
    (() => {
        const form = document.getElementById('custom-request-form');
        const slides = [...document.querySelectorAll('.cr-slide[data-slide]')];
        const bars = [...document.querySelectorAll('.cr-story-bar[data-goto-slide]')];
        const prevBtn = document.getElementById('cr-prev-btn');
        const nextBtn = document.getElementById('cr-next-btn');
        const submitBtn = document.getElementById('submit-btn');
        const backServicesLink = document.getElementById('cr-back-services-link');
        const counter = document.getElementById('cr-slide-counter');
        const hint = document.getElementById('cr-slide-hint');
        const otherNote = document.getElementById('custom-other-slide-note');
        if (!form || !slides.length) return;

        let currentSlide = 1;
        const totalSlides = slides.length;

        function isOtherType() {
            const checked = form.querySelector('input[name="custom_type"]:checked');
            return checked && checked.value === 'lainnya';
        }

        function validateSlide(slideNum) {
            const slide = slides.find(s => Number(s.dataset.slide) === slideNum);
            if (!slide) return true;
            const inputs = [...slide.querySelectorAll('input:not([type="hidden"]):not(:disabled), select:not(:disabled), textarea:not(:disabled)')];
            for (const el of inputs) {
                if (el.offsetParent === null && el.type !== 'radio') continue;
                if (!el.reportValidity()) {
                    el.focus();
                    return false;
                }
            }
            if (slideNum === 5) {
                const desc = form.elements.description;
                if (desc && desc.value.trim().length < 10) {
                    desc.setCustomValidity('Deskripsi kebutuhan minimal 10 karakter.');
                    desc.reportValidity();
                    desc.setCustomValidity('');
                    desc.focus();
                    return false;
                }
            }
            return true;
        }

        function showSlide(targetNum) {
            currentSlide = Math.max(1, Math.min(totalSlides, targetNum));
            slides.forEach(s => {
                const n = Number(s.dataset.slide);
                s.classList.toggle('active', n === currentSlide);
            });
            bars.forEach(b => {
                const n = Number(b.dataset.gotoSlide);
                b.classList.toggle('active', n === currentSlide);
                b.classList.toggle('done', n < currentSlide);
            });

            if (otherNote) {
                otherNote.hidden = !isOtherType();
            }

            const activeSlide = slides.find(s => Number(s.dataset.slide) === currentSlide);
            const slideName = activeSlide?.dataset.slideName || '';
            if (counter) counter.textContent = `Langkah ${currentSlide} dari ${totalSlides} • ${slideName}`;
            if (hint) {
                hint.textContent = currentSlide === totalSlides
                    ? 'Siap dikirim ke teknisi!'
                    : 'Isi bagian ini lalu klik Lanjut';
            }

            if (prevBtn) prevBtn.hidden = currentSlide === 1;
            if (backServicesLink) backServicesLink.hidden = currentSlide !== 1;
            if (nextBtn) nextBtn.hidden = currentSlide === totalSlides;
            if (submitBtn) submitBtn.hidden = currentSlide !== totalSlides;

            form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        nextBtn?.addEventListener('click', () => {
            if (!validateSlide(currentSlide)) return;
            let next = currentSlide + 1;
            if (next === 4 && isOtherType()) next = 5;
            showSlide(next);
        });

        prevBtn?.addEventListener('click', () => {
            let prev = currentSlide - 1;
            if (prev === 4 && isOtherType()) prev = 3;
            showSlide(prev);
        });

        bars.forEach(bar => {
            bar.addEventListener('click', () => {
                const target = Number(bar.dataset.gotoSlide);
                if (target <= currentSlide) {
                    showSlide(target);
                } else {
                    for (let s = currentSlide; s < target; s++) {
                        if (!validateSlide(s)) {
                            showSlide(s);
                            return;
                        }
                    }
                    showSlide(target);
                }
            });
        });

        // If server validation returned errors, jump directly to the slide with the first error
        const firstErr = form.querySelector('.cr-field-error');
        if (firstErr) {
            const errSlide = firstErr.closest('.cr-slide[data-slide]');
            if (errSlide) {
                showSlide(Number(errSlide.dataset.slide));
                return;
            }
        }

        showSlide(1);
    })();
</script>
@endsection
