@extends('layouts.admin')
@section('title', 'Produk')
@section('actions')
    <a id="product-create" href="{{ route('admin.products.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400">+ Tambah Produk</a>
@endsection
@section('content')
<form method="GET" action="{{ route('admin.products.index') }}" class="mb-4 flex flex-wrap gap-2">
    <input name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-sm sm:max-w-xs">
    <select name="category" class="min-w-0 flex-1 rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-sm sm:flex-none">
        <option value="">Semua kategori</option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <button class="rounded-lg border border-white/10 px-4 text-sm hover:bg-white/5">Filter</button>
</form>
<div class="overflow-x-auto rounded-xl border border-white/10">
    <table class="w-full min-w-[56rem] text-sm">
        <thead class="bg-zinc-900 text-left text-zinc-400">
            <tr><th class="px-4 py-3">Produk</th><th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Bengkel</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Stok</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-white/5">
        @forelse ($products as $product)
            <tr class="hover:bg-white/[0.02]">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-3">
                        @if ($img = $product->primaryImage())
                            <img src="{{ Storage::url($img->image_path) }}" alt="" class="h-10 w-10 shrink-0 rounded object-cover">
                        @else
                            <div class="h-10 w-10 shrink-0 rounded bg-zinc-800"></div>
                        @endif
                        <a href="{{ route('admin.products.show', $product) }}" class="font-medium hover:text-amber-400">{{ $product->name }}</a>
                    </div>
                </td>
                <td class="px-4 py-3 text-zinc-400">{{ $product->category->name ?? '—' }}</td>
                <td class="px-4 py-3 text-zinc-400">{{ $product->workshop?->name ?? 'Belum ditentukan' }}</td>
                <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                <td class="px-4 py-3 {{ $product->stock < 1 ? 'text-rose-400' : '' }}">{{ $product->stock }}</td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('admin.products.toggle', $product) }}">@csrf @method('PATCH')
                        <button class="rounded-full px-2.5 py-0.5 text-xs {{ $product->is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-zinc-700/40 text-zinc-400' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</button>
                    </form>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <a href="{{ route('admin.products.edit', $product) }}" class="text-amber-400 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" data-confirm="Hapus produk ini beserta gambarnya?" data-confirm-title="Hapus Produk" data-confirm-btn="Ya, Hapus" data-confirm-type="danger">@csrf @method('DELETE')
                        <button class="ml-3 text-rose-400 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-4 py-10 text-center text-zinc-500">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
