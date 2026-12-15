@extends('layouts.customer')
@section('title', 'Keranjang Barang — CarTune SCA')

@section('content')
@include('inventory._styles')
<div class="inv-page">
    <header class="inv-header">
        <div>
            <a href="{{ route('inventory.index') }}" class="inv-breadcrumb">&larr; Barang Tersedia</a>
            <h1 class="inv-title">Keranjang Barang</h1>
            <p class="inv-subtitle">Barang diambil langsung di bengkel. Keranjang ini terpisah dari keranjang layanan.</p>
        </div>
    </header>

    @if ($errors->has('cart'))
        <div role="alert" class="inv-alert inv-alert-danger">
            @foreach ($errors->get('cart') as $message)
                <p style="margin:0">{{ $message }}</p>
            @endforeach
        </div>
    @endif

    @if ($itemsByWorkshop->isEmpty())
        <div class="inv-empty">
            <h2>Keranjang barang Anda masih kosong.</h2>
            <p>Pilih barang yang ingin Anda ambil di bengkel.</p>
            <a href="{{ route('inventory.index') }}" class="inv-btn inv-btn-lime">Lihat Barang</a>
        </div>
    @else
        <div class="inv-layout">
            <div class="inv-stack">
                @foreach ($itemsByWorkshop as $workshopName => $items)
                    <section class="inv-panel">
                        <div class="inv-group-head">
                            <span class="inv-group-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            </span>
                            <div>
                                <small>Ambil di</small>
                                <h2 style="margin:0"><strong>{{ $workshopName }}</strong></h2>
                            </div>
                        </div>

                        @foreach ($items as $item)
                            <div class="inv-item">
                                <div class="inv-thumb">
                                    @if ($item->product && ($image = $item->product->primaryImage()))
                                        <img src="{{ Storage::url($image->image_path) }}" alt="{{ $item->product->name }}">
                                    @else
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="14" r="4"/><circle cx="12" cy="6" r="1.2"/></svg>
                                    @endif
                                </div>
                                <div style="min-width:0">
                                    <div class="inv-item-name">{{ $item->product?->name ?? 'Barang tidak ditemukan' }}</div>
                                    @php
                                        $stock = $item->product?->stock ?? 0;
                                        $stockClass = $stock <= 0 ? 'is-out' : ($stock <= 5 ? 'is-low' : '');
                                    @endphp
                                    <div class="inv-item-meta">Rp {{ number_format($item->product?->price ?? 0, 0, ',', '.') }} / unit</div>
                                    <div class="inv-stock {{ $stockClass }}" style="justify-content:flex-start;margin-top:.3rem">
                                        <span><span class="inv-stock-dot" aria-hidden="true"></span>Jumlah stok: <strong>{{ $stock }} unit</strong></span>
                                    </div>
                                    @if (! $item->isOrderable())
                                        <p class="inv-item-warn">
                                            {{ $item->product?->isOrderable() ? 'Jumlah melebihi stok tersedia. Kurangi jumlahnya.' : 'Barang ini sedang tidak tersedia. Hapus dari keranjang.' }}
                                        </p>
                                    @endif
                                    <div class="inv-item-actions">
                                        <form method="POST" action="{{ route('inventory.cart.update', $item->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <div class="inv-stepper" data-autosubmit>
                                                <button type="button" data-step="-1" aria-label="Kurangi jumlah" @disabled($item->quantity <= 1)>&minus;</button>
                                                <label for="qty-{{ $item->id }}" class="sr-only">Jumlah</label>
                                                <input id="qty-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ max($stock, $item->quantity, 1) }}" inputmode="numeric">
                                                <button type="button" data-step="1" aria-label="Tambah jumlah" @disabled($item->quantity >= $stock)>+</button>
                                            </div>
                                            <noscript><button type="submit" class="inv-btn inv-btn-ghost inv-btn-sm">Ubah</button></noscript>
                                        </form>
                                        <div style="display:flex;align-items:center;gap:.75rem">
                                            <span class="inv-item-subtotal">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                            <form method="POST" action="{{ route('inventory.cart.destroy', $item->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inv-link-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </section>
                @endforeach
            </div>

            <aside class="inv-summary">
                <h2>Ringkasan</h2>
                <div class="inv-summary-total" style="margin-top:0;padding-top:0;border-top:none">
                    <span>Total barang tersedia</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <p class="inv-summary-note">Tidak ada ongkos kirim. Pembayaran dilakukan <strong>di bengkel</strong> saat barang diambil.</p>
                @if ($hasUnavailableItems)
                    <p class="inv-alert inv-alert-warn">Perbaiki barang yang ditandai sebelum checkout.</p>
                @endif
                <a href="{{ route('inventory.checkout.index') }}" class="inv-btn inv-btn-lime inv-btn-block">
                    Lanjut ke Checkout &rarr;
                </a>
            </aside>
        </div>
    @endif
</div>
@endsection
