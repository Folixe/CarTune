@php
    $isCustomerLayout = auth()->check() && auth()->user()->hasRole('pembeli');
@endphp
@extends($isCustomerLayout ? 'layouts.customer' : 'layouts.app')
@section('title', $service->name . ' — CarTune SCA')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($service->description ?? $service->name), 155))

@section('content')
<style>
    @if (!$isCustomerLayout)
    body {
        background-color: #F7F7F2 !important;
        color: #141414 !important;
    }
    @else
    #customer-main-content {
        background-color: #F7F7F2 !important;
        color: #141414 !important;
    }
    @endif
</style>

<div class="max-w-4xl mx-auto py-4 px-2 sm:px-0">
    <nav class="mb-5 text-xs sm:text-sm font-medium text-[#70706A]">
        <a href="{{ route('services.index') }}" class="hover:text-[#141414] underline-offset-4 hover:underline">Layanan</a>
        <span class="mx-1.5">/</span>
        <span class="text-[#141414] font-semibold">{{ $service->name }}</span>
    </nav>

    <article class="rounded-2xl border border-[#E6E7DF] bg-white p-5 sm:p-8 shadow-sm">
        @if ($imageUrl = $service->imageUrl())
            <div class="mb-6 aspect-video overflow-hidden rounded-xl bg-[#E7ECDC] border border-[#E6E7DF]">
                <img src="{{ $imageUrl }}" alt="{{ $service->name }}" class="h-full w-full object-cover">
            </div>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#141414] break-words">{{ $service->name }}</h1>
            @if ($service->category)
                <span class="rounded-full bg-[#EEF2DE] px-3 py-1 text-xs font-bold uppercase tracking-wide text-[#556614]">{{ $service->category }}</span>
            @endif
        </div>

        <div class="mt-4 flex flex-wrap gap-2.5 text-xs sm:text-sm">
            <span class="rounded-full bg-[#D2FF28] px-3.5 py-1 font-extrabold text-[#141414]">
                {{ $service->isFixedPrice() ? 'Rp '.number_format($service->price, 0, ',', '.') : 'Harga custom — konsultasi' }}
            </span>
            <span class="rounded-full bg-[#F4F5EC] border border-[#E2E4D8] px-3 py-1 font-semibold text-[#3B3B36]">
                {{ $service->isFixedPrice() ? 'Estimasi: '.$service->duration_label : 'Estimasi hari kerja diberikan oleh admin' }}
            </span>
            @if ($service->isFixedPrice() && $service->duration_minutes)
                <span class="rounded-full bg-[#F4F5EC] border border-[#E2E4D8] px-3 py-1 font-semibold text-[#3B3B36]">± {{ $service->duration_minutes }} menit</span>
            @endif
            @if ($service->daily_capacity)
                <span class="rounded-full bg-[#EEF6D0] border border-[#BCE622] px-3 py-1 font-semibold text-[#3D4B0C]">
                    Kapasitas: {{ $service->daily_capacity }} mobil/hari
                </span>
            @endif
        </div>

        <div class="mt-6 whitespace-pre-line leading-relaxed text-sm text-[#4A4A44] break-words">{{ $service->description ?: 'Belum ada deskripsi.' }}</div>

        @if ($service->price !== null)
            <form method="POST" action="{{ route('cart.add-service') }}" class="mt-6 flex flex-col sm:flex-row sm:items-center gap-3 border-t border-[#ECECE4] pt-6">
                @csrf
                <input type="hidden" name="service_id" value="{{ $service->id }}">
                <div class="flex items-center gap-2">
                    <label for="quantity" class="text-xs font-bold uppercase tracking-wide text-[#707068]">Jumlah:</label>
                    <input id="quantity" type="number" name="quantity" value="1" min="1" class="w-20 rounded-lg border border-[#E2E4D8] bg-[#F4F5EC] px-3 py-2 text-sm font-bold text-[#141414] focus:border-[#9BB824] focus:outline-none">
                </div>
                <button id="add-service-btn" class="w-full sm:w-auto rounded-lg bg-[#D2FF28] px-6 py-2.5 font-extrabold text-[#141414] hover:bg-[#c4f018] transition text-sm cursor-pointer">
                    + Tambah Layanan ke Keranjang
                </button>
            </form>
        @else
            <div class="mt-6 rounded-xl bg-[#0F100D] p-5 text-white border border-white/10">
                <div class="text-[10px] font-extrabold uppercase tracking-wider text-[#D2FF28]">OPSI KUSTOMISASI</div>
                <p class="mt-1.5 text-xs sm:text-sm text-[#D4D4CC] leading-relaxed">
                    Layanan kustom ini bisa langsung Anda konfigurasikan komponen, desain interior, hingga estimasi biayanya sebelum dikonsultasikan ke teknisi CarTune SCA Purwokerto.
                </p>
                <div class="mt-4 flex flex-wrap gap-2.5">
                    @if ($service->slug === 'pembuatan-custom-box-panel')
                        <a class="inline-flex items-center justify-center rounded-lg bg-[#D2FF28] px-5 py-2.5 text-xs font-extrabold text-[#141414] hover:bg-[#c4f018] transition" href="{{ route('custom-request.create', ['jenis' => 'boks_subwoofer']) }}">
                            Cek estimasi boks subwoofer →
                        </a>
                        <a class="inline-flex items-center justify-center rounded-lg border border-white/20 px-4 py-2.5 text-xs font-bold text-white hover:border-[#D2FF28] hover:text-[#D2FF28] transition" href="{{ route('custom-request.create', ['jenis' => 'custom_interior']) }}">
                            Custom Interior &amp; Panel
                        </a>
                    @else
                        <a class="inline-flex items-center justify-center rounded-lg bg-[#D2FF28] px-5 py-2.5 text-xs font-extrabold text-[#141414] hover:bg-[#c4f018] transition" href="{{ route('custom-request.create', ['jenis' => 'custom_audio']) }}">
                            Konfigurasi Custom Audio →
                        </a>
                    @endif
                    <a class="inline-flex items-center justify-center rounded-lg border border-white/20 px-4 py-2.5 text-xs font-bold text-[#D4D4CC] hover:border-white/40 transition" href="{{ route('services.index') }}#customizer-studio">
                        Buka Simulator Custom
                    </a>
                </div>
            </div>
        @endif
    </article>
</div>
@endsection
