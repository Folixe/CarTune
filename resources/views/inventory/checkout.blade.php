@extends('layouts.customer')
@section('title', 'Checkout Barang — CarTune SCA')

@section('content')
@include('inventory._styles')
<div class="inv-page">
    <header class="inv-header">
        <div>
            <a href="{{ route('inventory.cart.index') }}" class="inv-breadcrumb">&larr; Keranjang Barang</a>
            <h1 class="inv-title">Checkout Barang</h1>
            <p class="inv-subtitle">Barang tidak dikirim. Anda mengambilnya langsung di bengkel yang dipilih dan membayar saat pengambilan.</p>
        </div>
    </header>

    @if ($errors->has('cart'))
        <div role="alert" class="inv-alert inv-alert-danger">
            @foreach ($errors->get('cart') as $message)
                <p style="margin:0">{{ $message }}</p>
            @endforeach
            <a href="{{ route('inventory.cart.index') }}">Periksa keranjang</a>
        </div>
    @endif

    <div class="inv-layout">
        <div class="inv-stack">
            {{-- Pilih bengkel: each choice reloads the summary for that workshop's items --}}
            <section class="inv-panel" aria-labelledby="workshop-heading">
                <h2 id="workshop-heading" class="inv-section-title">Bengkel Pengambilan</h2>
                <p class="inv-section-sub">Pilih bengkel tempat Anda akan mengambil barang.</p>
                <div class="inv-choices">
                    @foreach ($workshops as $workshop)
                        @php $isSelected = $workshop->id === $selectedWorkshop->id; @endphp
                        <a href="{{ route('inventory.checkout.index', ['workshop' => $workshop->id]) }}"
                           class="inv-choice {{ $isSelected ? 'is-active' : '' }}"
                           @if ($isSelected) aria-current="true" @endif>
                            <span class="inv-radio" aria-hidden="true"></span>
                            <div>
                                <strong>{{ $workshop->name }}</strong>
                                <span>{{ \Illuminate\Support\Str::limit($workshop->address, 70) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div class="inv-detail">
                    <div><strong>Alamat:</strong> {{ $selectedWorkshop->address }}</div>
                    @if ($selectedWorkshop->opening_hours)
                        <div><strong>Jam Buka:</strong> {{ $selectedWorkshop->opening_hours }}</div>
                    @endif
                    @if ($selectedWorkshop->phone)
                        <div><strong>Telepon:</strong> {{ $selectedWorkshop->phone }}</div>
                    @endif
                </div>
                @if ($otherItemsCount > 0)
                    <p class="inv-alert inv-alert-warn" style="margin:.85rem 0 0">{{ $otherItemsCount }} barang lain di keranjang diambil di bengkel berbeda dan tetap tersimpan untuk checkout terpisah.</p>
                @endif
            </section>

            <form id="inventory-checkout-form" method="POST" action="{{ route('inventory.checkout.store') }}" class="inv-panel">
                @csrf
                <input type="hidden" name="workshop_id" value="{{ $selectedWorkshop->id }}">
                @error('workshop_id')<p role="alert" class="inv-alert inv-alert-danger">{{ $message }}</p>@enderror
                <h2 class="inv-section-title">Data Pengambil</h2>
                <p class="inv-section-sub" style="margin-bottom:1rem">Admin akan menghubungi nomor ini saat barang siap diambil.</p>
                <div class="inv-form-grid">
                    <div>
                        <label for="customer_name" class="inv-label">Nama Lengkap *</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name', $user->name) }}" required maxlength="255" class="inv-input">
                        @error('customer_name')<p class="inv-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="customer_phone" class="inv-label">No. WhatsApp / Telepon *</label>
                        <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone', $user->phone) }}" required maxlength="30" inputmode="tel" class="inv-input">
                        @error('customer_phone')<p class="inv-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div style="margin-top:.9rem">
                    <label for="notes" class="inv-label">Catatan (opsional)</label>
                    <textarea id="notes" name="notes" rows="3" maxlength="1000" class="inv-textarea">{{ old('notes') }}</textarea>
                    @error('notes')<p class="inv-error">{{ $message }}</p>@enderror
                </div>
            </form>
        </div>

        <aside class="inv-summary">
            <h2>Ringkasan Pesanan</h2>
            @if ($selectedItems->isEmpty())
                <p class="inv-summary-note" style="margin:0">Tidak ada barang di keranjang untuk bengkel ini.</p>
            @else
                <ul class="inv-summary-list">
                    @foreach ($selectedItems as $item)
                        <li class="{{ $item->isOrderable() ? '' : 'is-bad' }}">
                            <span>{{ $item->product->name }} &times; {{ $item->quantity }}</span>
                            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="inv-summary-total">
                    <span>Total</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <p class="inv-summary-note">Pesanan berstatus <strong>Menunggu Konfirmasi</strong> sampai dikonfirmasi admin. Stok langsung dipesankan untuk Anda dan dikembalikan jika pesanan dibatalkan.</p>
                <button type="submit" form="inventory-checkout-form" class="inv-btn inv-btn-lime inv-btn-block">
                    Buat Pesanan Ambil di Bengkel
                </button>
            @endif
        </aside>
    </div>
</div>
@endsection
