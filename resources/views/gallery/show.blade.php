@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', ($galleryItem->title ?: 'Foto Kegiatan') . ' — Galeri CarTune SCA')
@section('meta_description', Str::limit($galleryItem->description ?: 'Dokumentasi kegiatan bengkel CarTune SCA Audio Purwokerto', 160))

@section('content')
<div class="max-w-5xl mx-auto space-y-8">
    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('gallery.index', $galleryItem->galleryCategory ? ['category' => $galleryItem->galleryCategory->slug] : []) }}" class="inline-flex items-center gap-2 text-xs sm:text-sm text-zinc-400 hover:text-amber-400 transition">
            &larr; Kembali ke Galeri
        </a>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30">
            {{ $galleryItem->category_name }}
        </span>
    </div>

    {{-- Main Image Card --}}
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 overflow-hidden shadow-2xl shadow-black/80">
        {{-- Large Responsive Image Container --}}
        <div class="w-full bg-zinc-950 flex items-center justify-center border-b border-white/10">
            <img src="{{ $galleryItem->image_url }}" alt="{{ $galleryItem->title ?: 'Dokumentasi SCA Audio' }}" class="w-full max-h-[75vh] object-contain">
        </div>

        {{-- Meta & Description --}}
        <div class="p-6 sm:p-8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-white/10 pb-4">
                <div>
                    <h1 class="text-xl sm:text-2xl md:text-3xl font-extrabold text-white">
                        {{ $galleryItem->title ?: 'Dokumentasi Workshop SCA Audio' }}
                    </h1>
                    <div class="flex items-center gap-3 mt-1.5 text-xs text-zinc-400">
                        <span>📅 {{ $galleryItem->published_at ? $galleryItem->published_at->format('d F Y, H:i') : $galleryItem->created_at->format('d F Y') }} WIB</span>
                        <span>·</span>
                        <span class="text-amber-400 font-medium">{{ $galleryItem->category_name }}</span>
                        @if ($galleryItem->is_featured)
                            <span>·</span>
                            <span class="text-amber-400 font-bold">★ Unggulan</span>
                        @endif
                    </div>
                </div>

                {{-- Direct Share or External View --}}
                <a href="{{ $galleryItem->image_url }}" target="_blank" class="inline-flex items-center gap-1.5 rounded-lg border border-white/15 bg-white/5 px-4 py-2 text-xs font-medium text-zinc-300 hover:text-white hover:bg-white/10 transition self-start sm:self-auto">
                    <span>🔍 Lihat Ukuran Asli</span>
                </a>
            </div>

            {{-- Caption / Description --}}
            @if ($galleryItem->description)
                <div class="prose prose-invert max-w-none text-zinc-300 text-sm sm:text-base leading-relaxed space-y-2">
                    {!! $galleryItem->formatted_description !!}
                </div>
            @endif
            @if ($photo = $galleryItem->reference_photo)
                <div class="border-t border-white/10 pt-4 text-sm text-zinc-300">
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
                <h2 class="text-lg font-bold text-white">Foto Terkait Lainnya</h2>
                <a href="{{ route('gallery.index', $galleryItem->galleryCategory ? ['category' => $galleryItem->galleryCategory->slug] : []) }}" class="text-xs text-amber-400 hover:underline">
                    Semua di {{ $galleryItem->category_name }} &rarr;
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach ($relatedItems as $related)
                    <a href="{{ route('gallery.show', $related->slug) }}" class="group rounded-xl border border-white/10 bg-zinc-900/60 overflow-hidden hover:border-amber-500/40 transition">
                        <div class="aspect-[4/3] bg-zinc-950 overflow-hidden">
                            <img src="{{ $related->image_url }}" alt="{{ $related->title }}" class="h-full w-full object-cover group-hover:scale-105 transition-transform">
                        </div>
                        <div class="p-2.5">
                            <p class="text-xs font-semibold text-zinc-200 group-hover:text-amber-400 truncate">
                                {{ $related->title ?: 'Foto Kegiatan' }}
                            </p>
                            <span class="text-[10px] text-zinc-500">
                                {{ $related->category_name }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
