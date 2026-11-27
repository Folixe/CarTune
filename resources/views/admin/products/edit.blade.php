@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('content')
<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT')
    @include('admin.products._form')
</form>

<section class="mt-8 max-w-3xl rounded-xl border border-white/10 bg-zinc-900/60 p-6">
    <h2 class="mb-4 font-semibold">Gambar Saat Ini ({{ $product->images->count() }})</h2>
    @if ($product->images->isEmpty())
        <p class="text-sm text-zinc-500">Belum ada gambar.</p>
    @else
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($product->images as $image)
                <div class="group relative overflow-hidden rounded-lg border border-white/10 bg-zinc-950">
                    <img src="{{ Storage::url($image->image_path) }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover">
                    
                    @if ($loop->first || $image->id === $product->primaryImage()?->id)
                        <span class="absolute top-2 left-2 rounded bg-amber-500 px-2 py-0.5 text-[10px] font-bold text-zinc-950 shadow">
                            ★ Foto Utama
                        </span>
                    @else
                        <form method="POST" action="{{ route('admin.products.images.set-primary', [$product, $image]) }}" class="absolute top-2 left-2">
                            @csrf
                            <button class="rounded bg-zinc-900/90 hover:bg-amber-500 hover:text-zinc-950 px-2 py-0.5 text-[10px] font-semibold text-zinc-200 border border-white/20 transition shadow">
                                Jadikan Utama
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('admin.products.images.destroy', $image) }}" data-confirm="Hapus gambar ini dari server?" data-confirm-title="Hapus Gambar" data-confirm-btn="Ya, Hapus" data-confirm-type="danger" class="absolute inset-x-0 bottom-0">
                        @csrf
                        @method('DELETE')
                        <button class="w-full bg-rose-600/90 py-1.5 text-xs font-semibold hover:bg-rose-600 text-white transition">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</section>
@endsection
