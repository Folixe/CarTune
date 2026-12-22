@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', ($galleryItem->title ?: 'Foto Kegiatan') . ' — Galeri CarTune SCA')
@section('meta_description', Str::limit($galleryItem->description ?: 'Dokumentasi kegiatan bengkel CarTune SCA Audio Purwokerto', 160))

@section('content')
@include('partials.light-surface')
<div class="ct-light">
<div class="max-w-5xl mx-auto space-y-8">
    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('gallery.index', $galleryItem->galleryCategory ? ['category' => $galleryItem->galleryCategory->slug] : []) }}" class="inline-flex items-center gap-2 text-xs sm:text-sm text-[#66665E] hover:text-[#556614] transition">
            &larr; Kembali ke Galeri
        </a>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#EEF6D0] text-[#556614] border border-[#D5E59A]">
            {{ $galleryItem->category_name }}
        </span>
    </div>

    {{-- Main Image Card --}}
    <div class="rounded-2xl border border-[#E6E7DF] bg-white overflow-hidden shadow-2xl shadow-black/10">
        {{-- Large Responsive Image Container --}}
        <div class="w-full bg-[#F7F7F2] flex items-center justify-center border-b border-[#E6E7DF]">
            <img src="{{ $galleryItem->image_url }}" alt="{{ $galleryItem->title ?: 'Dokumentasi SCA Audio' }}" class="w-full max-h-[75vh] object-contain">
        </div>

        {{-- Meta & Description --}}
        <div class="p-6 sm:p-8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6E7DF] pb-4">
                <div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-[#141414]">
                        {{ $galleryItem->title ?: 'Dokumentasi Workshop SCA Audio' }}
                    </h1>
                    <div class="flex items-center gap-3 mt-1.5 text-xs text-[#66665E]">
                        <span>📅 {{ $galleryItem->published_at ? $galleryItem->published_at->format('d F Y, H:i') : $galleryItem->created_at->format('d F Y') }} WIB</span>
                        <span>·</span>
                        <span class="text-[#556614] font-medium">{{ $galleryItem->category_name }}</span>
                        @if ($galleryItem->is_featured)
                            <span>·</span>
                            <span class="text-[#556614] font-bold">★ Unggulan</span>
                        @endif
                    </div>
                </div>

                {{-- Direct Share or External View --}}
                <a href="{{ $galleryItem->image_url }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg border border-[#D8DACD] bg-[#F4F5ED] px-4 py-2 text-xs font-medium text-[#3A3D33] hover:text-[#141414] hover:bg-[#EEF0E6] transition self-start sm:self-auto">
                    <span>🔍 Lihat Ukuran Asli</span>
                </a>
            </div>

            {{-- Caption / Description --}}
            @if ($galleryItem->description)
                <div class="prose prose-invert max-w-none text-[#3A3D33] text-sm sm:text-base leading-relaxed space-y-2">
                    {!! $galleryItem->formatted_description !!}
                </div>
            @endif
            @if ($photo = $galleryItem->reference_photo)
                <div class="border-t border-[#E6E7DF] pt-4 text-sm text-[#3A3D33]">
                    <p>Foto referensi oleh {{ $photo['author'] }} ·
                        <a href="{{ $photo['source'] }}" class="underline">{{ $photo['original_title'] }}</a>
                        (Wikimedia Commons).
                    </p>
                    <p><a href="{{ $photo['license_url'] }}" rel="license" class="underline">{{ $photo['license'] }}</a>
                        · Versi web diperkecil dan dikonversi ke WebP. Pratinjau dipotong sesuai bingkai.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Related Gallery Items --}}
    @if ($relatedItems->isNotEmpty())
        <div class="pt-6 space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#141414]">Foto Terkait Lainnya</h2>
                <a href="{{ route('gallery.index', $galleryItem->galleryCategory ? ['category' => $galleryItem->galleryCategory->slug] : []) }}" class="text-xs text-[#556614] hover:underline">
                    Semua di {{ $galleryItem->category_name }} &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($relatedItems as $related)
                    <a href="{{ route('gallery.show', $related->slug) }}" class="group rounded-xl border border-[#E6E7DF] bg-white overflow-hidden hover:border-[#C9DD7A] transition">
                        <div class="aspect-[4/3] bg-[#F7F7F2] overflow-hidden">
                            <img src="{{ $related->image_url }}" alt="{{ $related->title }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <div class="p-2.5">
                            <p class="text-xs font-semibold text-[#24271D] group-hover:text-[#556614] truncate">
                                {{ $related->title ?: 'Foto Kegiatan' }}
                            </p>
                            <span class="text-[10px] text-[#8E8E86]">
                                {{ $related->category_name }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
</div>
@endsection
