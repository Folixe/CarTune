@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', $service->name . ' — CarTune SCA')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($service->description ?? $service->name), 155))

@section('content')
<nav class="mb-4 sm:mb-6 text-xs sm:text-sm text-zinc-500">
    <a href="{{ route('services.index') }}" class="hover:text-amber-400">Layanan</a> / {{ $service->name }}
</nav>

<article class="max-w-3xl rounded-2xl border border-white/10 bg-zinc-900/60 p-5 sm:p-8">
    @if ($imageUrl = $service->imageUrl())
        <div class="mb-6 aspect-video overflow-hidden rounded-xl bg-zinc-800 border border-white/10">
            <img src="{{ $imageUrl }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
        </div>
    @endif
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="text-2xl sm:text-3xl font-bold break-words">{{ $service->name }}</h1>
        @if ($service->category)
            <span class="rounded-full bg-white/5 px-3 py-1 text-xs text-zinc-300 border border-white/10">{{ $service->category }}</span>
        @endif
    </div>
    <div class="mt-4 flex flex-wrap gap-2.5 text-xs sm:text-sm">
        <span class="rounded-full bg-amber-500/15 px-3 py-1 font-semibold text-amber-400">
            {{ $service->isFixedPrice() ? 'Rp '.number_format($service->price, 0, ',', '.') : 'Harga custom — konsultasi' }}
        </span>
        <span class="rounded-full bg-white/5 px-3 py-1 text-zinc-300">
            Estimasi: {{ $service->duration_label }}
        </span>
        @if ($service->duration_minutes)
            <span class="rounded-full bg-white/5 px-3 py-1 text-zinc-300">± {{ $service->duration_minutes }} menit</span>
        @endif
        @if ($service->daily_capacity)
            <span class="rounded-full bg-emerald-500/10 px-3 py-1 text-emerald-300 border border-emerald-500/20">
                Kapasitas: {{ $service->daily_capacity }} mobil/hari
            </span>
        @endif
    </div>
    <div class="mt-6 whitespace-pre-line leading-relaxed text-xs sm:text-sm text-zinc-300 break-words">{{ $service->description ?: 'Belum ada deskripsi.' }}</div>

    @if ($service->price !== null)
        <form method="POST" action="{{ route('cart.add-service') }}" class="mt-6 flex flex-col sm:flex-row sm:items-center gap-3 border-t border-white/10 pt-6">
            @csrf
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <div class="flex items-center gap-2">
                <label for="quantity" class="text-xs text-zinc-400">Jumlah:</label>
                <input id="quantity" type="number" name="quantity" value="1" min="1" class="w-20 rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
            </div>
            <button id="add-service-btn" class="w-full sm:w-auto rounded-lg bg-amber-500 px-6 py-2.5 font-bold text-zinc-950 hover:bg-amber-400 transition text-sm">
                + Tambah Layanan ke Keranjang
            </button>
        </form>
    @else
        <div class="mt-6 rounded-lg bg-zinc-950 p-4 border border-white/5 text-xs text-zinc-400 leading-relaxed">
            Layanan kustom memerlukan konsultasi teknis langsung di workshop CarTune SCA Purwokerto.
            @if ($service->slug === 'pembuatan-custom-box-panel')
                <a class="block mt-3 font-bold underline" href="{{ route('custom-request.create', ['jenis' => 'boks_subwoofer']) }}">Cek estimasi boks subwoofer</a>
            @endif
        </div>
    @endif
</article>
@endsection

