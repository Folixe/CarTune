@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', 'Barang Tersedia — CarTune SCA')

@section('content')
@include('inventory._styles')
@php
    $canOrder = auth()->check() && auth()->user()->hasRole('pembeli');
    $cartCount = $canOrder ? auth()->user()->productCartItems()->sum('quantity') : 0;
@endphp
<div class="inv-page">
    <header class="inv-header">
        <div>
            <span class="inv-eyebrow">Ambil di Bengkel</span>
            <h1 class="inv-title">Barang Tersedia</h1>
            <p class="inv-subtitle">Pesan perangkat audio secara online, lalu ambil langsung di bengkel. Tanpa pengiriman — pembayaran dilakukan saat pengambilan.</p>
        </div>
        @if ($canOrder)
            <a href="{{ route('inventory.cart.index') }}" class="inv-btn inv-btn-dark">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                Keranjang Barang
                @if ($cartCount > 0)
                    <span class="inv-count">{{ $cartCount }}</span>
                @endif
            </a>
        @endif
    </header>

    <div class="inv-steps" aria-label="Alur pemesanan">
        <div class="inv-step"><span class="inv-step-num">1</span><div><strong>Pilih barang</strong><span>Masukkan ke keranjang barang</span></div></div>
        <div class="inv-step"><span class="inv-step-num">2</span><div><strong>Checkout</strong><span>Pilih bengkel pengambilan</span></div></div>
        <div class="inv-step"><span class="inv-step-num">3</span><div><strong>Ambil &amp; bayar</strong><span>Langsung di bengkel saat siap</span></div></div>
    </div>

    <form method="GET" action="{{ route('inventory.index') }}" class="inv-panel inv-filter">
        <label for="search" class="sr-only">Cari barang</label>
        <input id="search" name="search" value="{{ request('search') }}" maxlength="100" placeholder="Cari nama atau deskripsi barang..." class="inv-input">
        <label for="category" class="sr-only">Kategori</label>
        <select id="category" name="category" class="inv-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <label for="workshop" class="sr-only">Bengkel</label>
        <select id="workshop" name="workshop" class="inv-select">
            <option value="">Semua bengkel</option>
            @foreach ($workshops as $workshop)
                <option value="{{ $workshop->id }}" @selected(request('workshop') == $workshop->id)>{{ $workshop->name }}</option>
            @endforeach
        </select>
        <label class="inv-check">
            <input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock'))> Stok tersedia saja
        </label>
        <button type="submit" class="inv-btn inv-btn-lime">Filter</button>
        @if (request()->hasAny(['search', 'category', 'workshop', 'in_stock']))
            <a href="{{ route('inventory.index') }}" class="inv-btn inv-btn-ghost">Reset</a>
        @endif
    </form>

    @if ($products->isEmpty())
        <div class="inv-empty">
            <h2>Belum ada barang yang cocok.</h2>
            <p>Coba ubah kata kunci atau filter pencarian Anda.</p>
            @if (request()->hasAny(['search', 'category', 'workshop', 'in_stock']))
                <a href="{{ route('inventory.index') }}" class="inv-btn inv-btn-lime">Lihat semua barang</a>
            @endif
        </div>
    @else
        <div class="inv-grid">
            @foreach ($products as $product)
                @php
                    $stockClass = $product->stock <= 0 ? 'is-out' : ($product->stock <= 5 ? 'is-low' : '');
                @endphp
                <article class="inv-card">
                    <div class="inv-visual">
                        @if ($image = $product->primaryImage())
                            <img src="{{ Storage::url($image->image_path) }}" alt="{{ $product->name }}" loading="lazy">
                        @else
                            <div class="inv-visual-empty">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="2" width="16" height="20" rx="2"/><circle cx="12" cy="14" r="4"/><circle cx="12" cy="14" r="1"/><circle cx="12" cy="6" r="1.2"/></svg>
                                Belum ada foto
                            </div>
                        @endif
                        <span class="inv-stock-chip {{ $stockClass }}">{{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Stok habis' }}</span>
                    </div>

                    <div class="inv-card-body">
                        @if ($product->category)
                            <div><span class="inv-badge">{{ $product->category->name }}</span></div>
                        @endif
                        <h2 class="inv-card-title">{{ $product->name }}</h2>
                        @if ($product->description)
                            <p class="inv-card-desc">{{ \Illuminate\Support\Str::limit($product->description, 140) }}</p>
                        @endif
                        <div class="inv-pickup">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <span>Ambil di: <strong>{{ $product->workshop->name }}</strong></span>
                        </div>

                        <div class="inv-card-footer">
                            <div class="inv-price-row">
                                <div>
                                    <div class="inv-price-label">Harga</div>
                                    <div class="inv-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="inv-stock {{ $stockClass }}">
                                <span><span class="inv-stock-dot" aria-hidden="true"></span>{{ $product->stock > 0 ? ($product->stock <= 5 ? 'Stok menipis' : 'Stok tersedia') : 'Stok habis' }}</span>
                                <span>Jumlah stok: <strong>{{ $product->stock }} unit</strong></span>
                            </div>
                            @if ($canOrder && $product->stock > 0)
                                <form method="POST" action="{{ route('inventory.cart.store') }}" class="inv-add">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <div class="inv-stepper">
                                        <button type="button" data-step="-1" aria-label="Kurangi jumlah {{ $product->name }}" disabled>&minus;</button>
                                        <label for="quantity-{{ $product->id }}" class="sr-only">Jumlah</label>
                                        <input id="quantity-{{ $product->id }}" type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" inputmode="numeric">
                                        <button type="button" data-step="1" aria-label="Tambah jumlah {{ $product->name }}" @disabled($product->stock <= 1)>+</button>
                                    </div>
                                    <button type="submit" class="inv-btn inv-btn-lime inv-btn-sm">+ Keranjang</button>
                                </form>
                                <p class="inv-qty-hint">Bisa dipesan hingga {{ $product->stock }} unit.</p>
                            @elseif (! auth()->check())
                                <div class="inv-add">
                                    <a href="{{ route('login') }}" class="inv-btn inv-btn-dark inv-btn-sm">Masuk untuk memesan</a>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="inv-pagination">{{ $products->links() }}</div>
    @endif
</div>
@endsection
