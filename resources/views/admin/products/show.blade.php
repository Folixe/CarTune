@extends('layouts.admin')
@section('title', $product->name)
@section('actions')
    <div class="flex gap-2">
        <a href="{{ route('inventory.index', ['search' => $product->name]) }}" target="_blank" class="rounded-lg border border-white/10 px-4 py-2 text-sm hover:bg-white/5">Lihat Publik</a>
        <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400">Edit</a>
    </div>
@endsection
@section('content')
<div class="grid gap-6 lg:grid-cols-2">
    <div class="grid grid-cols-3 gap-3">
        @forelse ($product->images as $image)
            <img src="{{ Storage::url($image->image_path) }}" alt="{{ $product->name }}" class="aspect-square w-full rounded-lg border border-white/10 object-cover">
        @empty
            <p class="col-span-3 text-sm text-zinc-500">Belum ada gambar.</p>
        @endforelse
    </div>
    <dl class="space-y-3 rounded-xl border border-white/10 bg-zinc-900/60 p-6 text-sm">
        <div class="flex justify-between"><dt class="text-zinc-400">Kategori</dt><dd>{{ $product->category->name ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-zinc-400">Bengkel Pengambilan</dt><dd>{{ $product->workshop?->name ?? 'Belum ditentukan' }}</dd></div>
        <div class="flex justify-between"><dt class="text-zinc-400">Harga</dt><dd>Rp {{ number_format($product->price, 0, ',', '.') }}</dd></div>
        <div class="flex justify-between"><dt class="text-zinc-400">Stok</dt><dd>{{ $product->stock }}</dd></div>
        <div class="flex justify-between"><dt class="text-zinc-400">Status</dt><dd>{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</dd></div>
        <div class="flex justify-between"><dt class="text-zinc-400">Slug</dt><dd>{{ $product->slug }}</dd></div>
        <div class="pt-3 border-t border-white/10 whitespace-pre-line text-zinc-300">{{ $product->description ?: 'Tidak ada deskripsi.' }}</div>
    </dl>
</div>
@endsection
