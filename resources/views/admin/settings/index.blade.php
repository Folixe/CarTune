@extends('layouts.admin')
@section('title', 'Pengaturan Toko & Konten Bisnis')

@section('content')
<style>
    /* Override Admin Main Wrapper to match Light Canvas Design */
    #admin-main-wrapper {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #admin-default-header {
        display: none !important;
    }

    .sca-admin-settings {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        color: #141414;
        max-width: 1220px;
    }

    /* Header */
    .sca-header-block {
        margin-bottom: 22px;
    }
    .sca-eyebrow {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #7D7F76;
        margin-bottom: 6px;
    }
    .sca-page-title {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #11120F;
        line-height: 1.15;
        margin-bottom: 6px;
    }
    .sca-page-subtitle {
        font-size: 13.5px;
        color: #6B6C66;
        line-height: 1.5;
    }

    /* Section Cards */
    .sca-section-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 16px;
        padding: 22px 26px 26px;
        margin-bottom: 20px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-section-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 16px;
    }
    .sca-section-desc {
        font-size: 12px;
        color: #7D7F76;
        margin-top: -10px;
        margin-bottom: 14px;
    }

    /* Form Grid Layouts */
    .sca-grid-2 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px 22px;
    }
    @media (min-width: 768px) {
        .sca-grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    .sca-grid-4 {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px 18px;
    }
    @media (min-width: 640px) {
        .sca-grid-4 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .sca-grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    /* Form Controls */
    .sca-field {
        display: flex;
        flex-direction: column;
    }
    .sca-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #7D7F76;
        margin-bottom: 6px;
    }
    .sca-input,
    .sca-textarea {
        width: 100%;
        background-color: #F4F5ED;
        border: 1px solid #EAECE3;
        border-radius: 9px;
        padding: 11px 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .sca-textarea {
        resize: vertical;
        min-height: 68px;
        line-height: 1.5;
    }
    .sca-input::placeholder,
    .sca-textarea::placeholder {
        color: #888A82;
        font-weight: 500;
    }
    .sca-input:focus,
    .sca-textarea:focus {
        border-color: #B9BCAD;
        background-color: #FFFFFF;
    }
    .sca-error {
        font-size: 11px;
        font-weight: 600;
        color: #B83A3A;
        margin-top: 4px;
    }

    /* Working Days Pills inside Card 2 */
    .sca-days-list {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    .sca-day-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 68px;
        padding: 9px 16px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 800;
        background-color: #E8EFE1;
        color: #141414;
    }
    .sca-day-pill.is-off {
        background-color: #F4F5ED;
        color: #7D7F76;
        font-weight: 600;
    }

    /* Breadcrumb / Topic Tags inside Card 3 */
    .sca-topic-tags {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        font-weight: 700;
        color: #141414;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #F1F2EC;
    }
    .sca-topic-dot {
        color: #888A82;
    }

    /* Primary Lime Submit Button */
    .sca-btn-save {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #11120F;
        font-size: 12.5px;
        font-weight: 800;
        padding: 13px 36px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        min-width: 210px;
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-btn-save:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }
</style>

<div class="sca-admin-settings">
    {{-- Page Header --}}
    <div class="sca-header-block">
        <div class="sca-eyebrow">BUSINESS SETTINGS</div>
        <h1 class="sca-page-title">Pengaturan Toko &amp; Konten Bisnis</h1>
        <p class="sca-page-subtitle">Atur profil workshop, kontak, jam operasional, lokasi, dan informasi bisnis yang tampil di website.</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf

        {{-- Card 1: Informasi Workshop & Kontak Operasional --}}
        <div class="sca-section-card">
            <h2 class="sca-section-title">Informasi Workshop &amp; Kontak Operasional</h2>

            <div class="sca-grid-2">
                {{-- Nama toko --}}
                <div class="sca-field">
                    <label for="shop_name" class="sca-label">Nama toko</label>
                    <input
                        type="text"
                        id="shop_name"
                        name="shop_name"
                        value="{{ old('shop_name', $settings['shop_name']) }}"
                        required
                        maxlength="100"
                        placeholder="SCA Audio Workshop"
                        class="sca-input"
                    >
                    @error('shop_name')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama pemilik / Tagline --}}
                <div class="sca-field">
                    <label for="shop_tagline" class="sca-label">Nama pemilik / Tagline</label>
                    <input
                        type="text"
                        id="shop_tagline"
                        name="shop_tagline"
                        value="{{ old('shop_tagline', $settings['shop_tagline']) }}"
                        maxlength="200"
                        placeholder="SCA Audio Purwokerto"
                        class="sca-input"
                    >
                    @error('shop_tagline')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor WhatsApp Admin / CS --}}
                <div class="sca-field">
                    <label for="whatsapp_number" class="sca-label">Nomor WhatsApp Admin / CS</label>
                    <input
                        type="text"
                        id="whatsapp_number"
                        name="whatsapp_number"
                        value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}"
                        maxlength="30"
                        placeholder="08xx-xxxx-xxxx"
                        class="sca-input"
                    >
                    @error('whatsapp_number')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nomor telepon --}}
                <div class="sca-field">
                    <label for="phone_number" class="sca-label">Nomor telepon</label>
                    <input
                        type="text"
                        id="phone_number"
                        name="phone_number"
                        value="{{ old('phone_number', $settings['phone_number']) }}"
                        maxlength="30"
                        placeholder="08xx-xxxx-xxxx"
                        class="sca-input"
                    >
                    @error('phone_number')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat workshop --}}
                <div class="sca-field">
                    <label for="address" class="sca-label">Alamat workshop</label>
                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="{{ old('address', $settings['address']) }}"
                        maxlength="500"
                        placeholder="Purwokerto, Jawa Tengah"
                        class="sca-input"
                    >
                    @error('address')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Lokasi Google Maps --}}
                <div class="sca-field">
                    <label for="maps_url" class="sca-label">Lokasi Google Maps</label>
                    <input
                        type="text"
                        id="maps_url"
                        name="maps_url"
                        value="{{ old('maps_url', $settings['maps_url']) }}"
                        maxlength="500"
                        placeholder="Tautan lokasi workshop"
                        class="sca-input"
                    >
                    @error('maps_url')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Koordinat Latitude (Preserved for Leaflet Map) --}}
                <div class="sca-field">
                    <label for="latitude" class="sca-label">Koordinat Latitude (-90 s/d 90)</label>
                    <input
                        type="text"
                        id="latitude"
                        name="latitude"
                        value="{{ old('latitude', $settings['latitude']) }}"
                        placeholder="-7.424350"
                        class="sca-input"
                    >
                    @error('latitude')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Koordinat Longitude (Preserved for Leaflet Map) --}}
                <div class="sca-field">
                    <label for="longitude" class="sca-label">Koordinat Longitude (-180 s/d 180)</label>
                    <input
                        type="text"
                        id="longitude"
                        name="longitude"
                        value="{{ old('longitude', $settings['longitude']) }}"
                        placeholder="109.230140"
                        class="sca-input"
                    >
                    @error('longitude')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Card 2: Jam Operasional & Hari Kerja --}}
        <div class="sca-section-card">
            <h2 class="sca-section-title">Jam Operasional &amp; Hari Kerja</h2>

            <div class="sca-days-list">
                <span class="sca-day-pill">Sen</span>
                <span class="sca-day-pill">Sel</span>
                <span class="sca-day-pill">Rab</span>
                <span class="sca-day-pill">Kam</span>
                <span class="sca-day-pill">Jum</span>
                <span class="sca-day-pill">Sab</span>
                <span class="sca-day-pill is-off">Min</span>
            </div>

            <div class="sca-grid-4">
                <div class="sca-field">
                    <label class="sca-label">Jam buka</label>
                    <input
                        type="text"
                        value="09.00"
                        readonly
                        tabindex="-1"
                        class="sca-input"
                        style="cursor: default;"
                    >
                </div>

                <div class="sca-field">
                    <label class="sca-label">Jam tutup</label>
                    <input
                        type="text"
                        value="18.00"
                        readonly
                        tabindex="-1"
                        class="sca-input"
                        style="cursor: default;"
                    >
                </div>

                <div class="sca-field">
                    <label class="sca-label">Maksimum booking / hari</label>
                    <input
                        type="text"
                        value="24"
                        readonly
                        tabindex="-1"
                        class="sca-input"
                        style="cursor: default;"
                    >
                </div>

                <div class="sca-field">
                    <label class="sca-label">Durasi standar</label>
                    <input
                        type="text"
                        value="2 jam 30 menit"
                        readonly
                        tabindex="-1"
                        class="sca-input"
                        style="cursor: default;"
                    >
                </div>
            </div>

            {{-- Actual `operating_hours` field bound to BusinessSettingController --}}
            <div class="sca-field" style="margin-top: 16px;">
                <label for="operating_hours" class="sca-label">Teks Hari &amp; Jam Operasional (Ditampilkan di Publik)</label>
                <input
                    type="text"
                    id="operating_hours"
                    name="operating_hours"
                    value="{{ old('operating_hours', $settings['operating_hours']) }}"
                    maxlength="255"
                    placeholder="Senin – Sabtu: 09:00 – 18:00 WIB (Minggu Libur)"
                    class="sca-input"
                >
                @error('operating_hours')
                    <div class="sca-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        {{-- Card 3: Konten Website & Media Sosial --}}
        <div class="sca-section-card">
            <h2 class="sca-section-title">Konten Website &amp; Media Sosial</h2>
            <p class="sca-section-desc">Atur ringkasan usaha, informasi layanan, dan tautan media sosial yang tampil pada landing page.</p>

            <div class="sca-topic-tags">
                <span>Deskripsi usaha</span>
                <span class="sca-topic-dot">&middot;</span>
                <span>Instagram</span>
                <span class="sca-topic-dot">&middot;</span>
                <span>WhatsApp</span>
                <span class="sca-topic-dot">&middot;</span>
                <span>Facebook</span>
                <span class="sca-topic-dot">&middot;</span>
                <span>URL Galeri</span>
            </div>

            <div class="sca-grid-2">
                <div class="sca-field">
                    <label for="hero_title" class="sca-label">Judul Utama (Hero Banner Landing Page)</label>
                    <input
                        type="text"
                        id="hero_title"
                        name="hero_title"
                        value="{{ old('hero_title', $settings['hero_title']) }}"
                        maxlength="255"
                        class="sca-input"
                    >
                    @error('hero_title')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="sca-field">
                    <label for="instagram_url" class="sca-label">Instagram URL</label>
                    <input
                        type="text"
                        id="instagram_url"
                        name="instagram_url"
                        value="{{ old('instagram_url', $settings['instagram_url']) }}"
                        maxlength="255"
                        placeholder="https://instagram.com/scaaudio"
                        class="sca-input"
                    >
                    @error('instagram_url')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="sca-field">
                    <label for="hero_subtitle" class="sca-label">Subjudul / Deskripsi Singkat Hero</label>
                    <textarea
                        id="hero_subtitle"
                        name="hero_subtitle"
                        rows="2"
                        maxlength="1000"
                        class="sca-textarea"
                    >{{ old('hero_subtitle', $settings['hero_subtitle']) }}</textarea>
                    @error('hero_subtitle')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="sca-field">
                    <label for="about_summary" class="sca-label">Deskripsi Usaha / Ringkasan Layanan Workshop</label>
                    <textarea
                        id="about_summary"
                        name="about_summary"
                        rows="2"
                        maxlength="1000"
                        class="sca-textarea"
                    >{{ old('about_summary', $settings['about_summary']) }}</textarea>
                    @error('about_summary')
                        <div class="sca-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Save Button --}}
        <div>
            <button type="submit" id="settings-save-button" class="sca-btn-save">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
