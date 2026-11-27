@php
    $isCustomerLayout = auth()->check() && auth()->user()->hasRole('pembeli');
    $todayClosure = \App\Models\ShopClosure::getTodayClosure();
@endphp
@extends($isCustomerLayout ? 'layouts.customer' : 'layouts.app')
@section('title', 'Keranjang Jasa — CarTune SCA')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    #customer-main-content {
        background-color: #F4F5ED !important;
        color: #141414 !important;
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

    .crt-wrapper {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #141414;
    }

    /* Page Header */
    .crt-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #76766E;
    }
    .crt-title {
        margin-top: 0.25rem;
        font-size: clamp(1.5rem, 2.4vw, 1.95rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }
    .crt-subtitle {
        margin-top: 0.3rem;
        font-size: 12px;
        color: #787870;
        line-height: 1.5;
    }

    /* Closure Alert */
    .crt-closure-alert {
        margin-top: 1.25rem;
        background-color: #FFF1F2;
        border: 1px solid #FECDD3;
        border-radius: 14px;
        padding: 1rem 1.25rem;
        color: #9F1239;
    }

    /* 2-Column Layout */
    .crt-grid {
        margin-top: 1.35rem;
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.35rem;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .crt-grid {
            grid-template-columns: minmax(0, 1fr) 360px;
        }
    }

    /* Left Card: Layanan dipilih */
    .crt-main-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.5rem 1.35rem;
    }
    @media (min-width: 640px) {
        .crt-main-card {
            padding: 1.75rem 1.9rem;
            min-height: 470px;
        }
    }
    .crt-card-heading {
        font-size: 14.5px;
        font-weight: 800;
        color: #141414;
        margin-bottom: 1.25rem;
    }

    /* Desktop Table */
    .crt-table-wrap {
        overflow-x: auto;
    }
    .crt-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .crt-table thead th {
        padding: 0.5rem 0.75rem 0.85rem;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #888880;
    }
    .crt-table thead th:first-child {
        padding-left: 0;
    }
    .crt-table thead th:last-child {
        padding-right: 0;
        text-align: right;
    }
    .crt-table tbody tr {
        border-bottom: 1px solid #ECECE4;
    }
    .crt-table tbody td {
        padding: 1.15rem 0.75rem;
        vertical-align: middle;
    }
    .crt-table tbody td:first-child {
        padding-left: 0;
    }
    .crt-table tbody td:last-child {
        padding-right: 0;
        text-align: right;
    }

    .crt-service-name {
        font-size: 13px;
        font-weight: 800;
        color: #141414;
        text-decoration: none;
        display: inline-block;
    }
    .crt-service-name:hover {
        color: #4D5E10;
    }
    .crt-service-meta {
        margin-top: 0.25rem;
        font-size: 10.5px;
        color: #888880;
    }

    .crt-badge-type {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D3F3E0;
        color: #116942;
        font-size: 9.5px;
        font-weight: 800;
        padding: 0.3rem 0.8rem;
        border-radius: 9999px;
        white-space: nowrap;
    }

    .crt-price {
        font-size: 12px;
        font-weight: 800;
        color: #141414;
        white-space: nowrap;
    }
    .crt-subtotal {
        font-size: 11px;
        font-weight: 800;
        color: #141414;
        white-space: nowrap;
    }

    .crt-qty-form {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        margin: 0;
    }
    .crt-qty-input {
        width: 54px;
        height: 32px;
        background-color: #F4F5EC;
        border: 1px solid #DCDDD2;
        border-radius: 7px;
        text-align: center;
        font-size: 11.5px;
        font-weight: 800;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .crt-qty-input:focus {
        border-color: #9BB824;
        background-color: #FFFFFF;
    }

    .crt-btn-remove {
        background: transparent;
        border: none;
        padding: 0.25rem 0.4rem;
        font-size: 10.5px;
        font-weight: 800;
        color: #D93829;
        cursor: pointer;
        transition: color 0.15s ease;
    }
    .crt-btn-remove:hover {
        color: #B42318;
        text-decoration: underline;
    }

    .crt-add-more {
        display: inline-block;
        margin-top: 1.35rem;
        font-size: 11px;
        font-weight: 800;
        color: #9A6B16;
        text-decoration: none;
    }
    .crt-add-more:hover {
        text-decoration: underline;
    }

    /* Workshop Notice Box */
    .crt-workshop-box {
        margin-top: 1.5rem;
        background-color: #F3F4EC;
        border-radius: 11px;
        padding: 1rem 1.2rem;
    }
    .crt-workshop-eyebrow {
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #66665E;
    }
    .crt-workshop-text {
        margin-top: 0.3rem;
        font-size: 11px;
        color: #686860;
        line-height: 1.5;
    }

    /* Right Card: Ringkasan Pesanan */
    .crt-summary-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.65rem 1.75rem;
    }
    @media (min-width: 1024px) {
        .crt-summary-card {
            position: sticky;
            top: 5.25rem;
        }
    }
    .crt-summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.8rem 0;
        border-bottom: 1px solid #ECECE4;
        font-size: 11px;
    }
    .crt-summary-label {
        color: #787870;
        font-weight: 500;
    }
    .crt-summary-val {
        color: #141414;
        font-weight: 800;
        text-align: right;
    }

    .crt-total-block {
        margin-top: 1.15rem;
    }
    .crt-total-eyebrow {
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #707068;
    }
    .crt-total-price {
        margin-top: 0.25rem;
        font-size: 23px;
        font-weight: 800;
        color: #141414;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }
    .crt-total-note {
        margin-top: 0.45rem;
        font-size: 10.5px;
        color: #888880;
        line-height: 1.45;
    }

    .crt-btn-checkout {
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        background-color: #D2FF28;
        color: #141414;
        font-size: 11.5px;
        font-weight: 800;
        padding: 0.85rem 1.25rem;
        border-radius: 9px;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .crt-btn-checkout:hover {
        background-color: #c4f018;
    }

    /* Empty Cart Card */
    .crt-empty-card {
        margin-top: 1.35rem;
        background-color: #FFFFFF;
        border: 1px dashed #D6D8CC;
        border-radius: 16px;
        padding: 3.5rem 1.5rem;
        text-align: center;
    }
    .crt-empty-title {
        font-size: 15px;
        font-weight: 800;
        color: #141414;
    }
    .crt-empty-sub {
        margin-top: 0.35rem;
        font-size: 12px;
        color: #787870;
    }
    .crt-empty-btn {
        margin-top: 1.25rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 12px;
        font-weight: 800;
        padding: 0.7rem 1.65rem;
        border-radius: 8px;
        text-decoration: none;
    }
    .crt-empty-btn:hover {
        background-color: #c4f018;
    }
</style>

<div class="crt-wrapper">
    {{-- Page Header --}}
    <div>
        <div class="crt-eyebrow">CUSTOMER SPACE / CART JASA</div>
        <h1 class="crt-title">Keranjang Jasa</h1>
        <p class="crt-subtitle">Tinjau layanan dan jumlah pesanan sebelum melanjutkan ke checkout workshop.</p>
    </div>

    {{-- Shop Closure Notice --}}
    @if ($todayClosure)
        <div class="crt-closure-alert">
            <div style="font-size: 12.5px; font-weight: 800; color: #881337;">
                Pemberitahuan: Toko Sedang Libur / Tutup Hari Ini ({{ now()->translatedFormat('d F Y') }})
            </div>
            <p style="font-size: 11.5px; margin-top: 0.25rem; line-height: 1.5;">
                Alasan: <strong>{{ $todayClosure->reason }}</strong>. Anda tetap dapat melihat, menambah, atau mengatur layanan dalam keranjang, namun transaksi checkout dan pesanan baru dapat diproses kembali saat toko buka.
            </p>
        </div>
    @endif

    @if ($cart->items->isEmpty())
        <div class="crt-empty-card">
            <p class="crt-empty-title">Keranjang jasa Anda masih kosong.</p>
            <p class="crt-empty-sub">Silakan pilih layanan instalasi atau kustomisasi audio mobil terlebih dahulu.</p>
            <a href="{{ route('services.index') }}" class="crt-empty-btn">
                Lihat Layanan
            </a>
        </div>
    @else
        <div class="crt-grid">
            {{-- LEFT COLUMN: Selected Services --}}
            <div class="crt-main-card">
                <h2 class="crt-card-heading">Layanan dipilih ({{ $cart->items->count() }})</h2>

                {{-- Desktop / Tablet Table View --}}
                <div class="hidden md:block crt-table-wrap">
                    <table class="crt-table">
                        <thead>
                            <tr>
                                <th>LAYANAN / JASA</th>
                                <th>TIPE</th>
                                <th>HARGA</th>
                                <th>JUMLAH</th>
                                <th>SUBTOTAL</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($cart->items as $item)
                                <tr>
                                    <td>
                                        @if ($item->service)
                                            <a href="{{ route('services.show', $item->service) }}" class="crt-service-name">
                                                {{ $item->name }}
                                            </a>
                                            <div class="crt-service-meta">
                                                Estimasi {{ $item->service->duration_label }} &middot; Pengerjaan di workshop SCA Audio
                                            </div>
                                        @else
                                            <span class="crt-service-name">{{ $item->name }}</span>
                                            <div class="crt-service-meta">Pengerjaan di workshop SCA Audio</div>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="crt-badge-type">Layanan</span>
                                    </td>
                                    <td class="crt-price">
                                        Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update', $item) }}" class="crt-qty-form">
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                aria-label="Jumlah {{ $item->name }}"
                                                class="crt-qty-input"
                                                onchange="this.form.submit()"
                                            >
                                        </form>
                                    </td>
                                    <td class="crt-subtotal">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.remove', $item) }}" data-confirm="Hapus layanan ini dari keranjang belanja Anda?" data-confirm-title="Hapus Dari Keranjang" data-confirm-btn="Ya, Hapus" data-confirm-type="danger">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="crt-btn-remove">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Card List View --}}
                <div class="block md:hidden space-y-3">
                    @foreach ($cart->items as $item)
                        <div style="border: 1px solid #E6E7DF; border-radius: 12px; padding: 1rem; background: #FAFAF7;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                                <div>
                                    @if ($item->service)
                                        <a href="{{ route('services.show', $item->service) }}" class="crt-service-name">
                                            {{ $item->name }}
                                        </a>
                                        <div class="crt-service-meta">
                                            Estimasi {{ $item->service->duration_label }} &middot; Pengerjaan di workshop SCA Audio
                                        </div>
                                    @else
                                        <span class="crt-service-name">{{ $item->name }}</span>
                                    @endif
                                    <div style="margin-top: 0.45rem;">
                                        <span class="crt-badge-type">Layanan</span>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('cart.remove', $item) }}" data-confirm="Hapus layanan ini dari keranjang belanja Anda?" data-confirm-title="Hapus Dari Keranjang" data-confirm-btn="Ya, Hapus" data-confirm-type="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="crt-btn-remove">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #ECECE4; margin-top: 0.75rem; padding-top: 0.65rem; font-size: 11.5px;">
                                <span style="color: #787870;">Harga:</span>
                                <span class="crt-price">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #ECECE4; margin-top: 0.55rem; padding-top: 0.65rem;">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="crt-qty-form">
                                    @csrf
                                    @method('PATCH')
                                    <span style="font-size: 11px; color: #787870; margin-right: 0.35rem;">Jumlah:</span>
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $item->quantity }}"
                                        min="1"
                                        class="crt-qty-input"
                                        onchange="this.form.submit()"
                                    >
                                </form>
                                <div style="text-align: right;">
                                    <div style="font-size: 10px; color: #888880;">Subtotal</div>
                                    <div class="crt-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div>
                    <a href="{{ route('services.index') }}" class="crt-add-more">
                        + Tambah Layanan Lain &rarr;
                    </a>
                </div>

                <div class="crt-workshop-box">
                    <div class="crt-workshop-eyebrow">PENGERJAAN DI WORKSHOP</div>
                    <p class="crt-workshop-text">
                        Tidak ada kurir atau opsi pengiriman. Bawa kendaraan ke Workshop SCA Audio sesuai jadwal checkout.
                    </p>
                </div>
            </div>

            {{-- RIGHT COLUMN: Order Summary --}}
            <aside class="crt-summary-card">
                <h2 class="crt-card-heading" style="margin-bottom: 0.85rem;">Ringkasan Pesanan</h2>

                <div class="crt-summary-row">
                    <span class="crt-summary-label">Total Jasa</span>
                    <span class="crt-summary-val">{{ $cart->totalQuantity() }} layanan</span>
                </div>

                <div class="crt-summary-row">
                    <span class="crt-summary-label">Subtotal Layanan</span>
                    <span class="crt-summary-val">Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}</span>
                </div>

                <div class="crt-summary-row">
                    <span class="crt-summary-label">Lokasi Pengerjaan</span>
                    <span class="crt-summary-val">Workshop SCA Audio</span>
                </div>

                <div class="crt-total-block">
                    <div class="crt-total-eyebrow">TOTAL PEMBAYARAN</div>
                    <div class="crt-total-price">
                        Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}
                    </div>
                    <p class="crt-total-note">
                        Tidak ada pengiriman. Pengerjaan dilakukan di workshop SCA Audio.
                    </p>
                </div>

                <a href="{{ route('checkout.index') }}" class="crt-btn-checkout">
                    Lanjut ke Checkout &rarr;
                </a>
            </aside>
        </div>
    @endif
</div>
@endsection
