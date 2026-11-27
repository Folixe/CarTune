@extends('layouts.admin')
@section('title', 'Kategori Galeri')

@section('actions')
    <a href="{{ route('admin.gallery.index') }}" class="rounded-lg border border-white/10 bg-zinc-800 px-3.5 py-2 text-sm font-medium text-zinc-300 hover:bg-white/10 transition">
        &larr; Kembali ke Galeri
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Form Tambah Kategori (Left column) --}}
    <div class="lg:col-span-1">
        <div class="rounded-xl border border-white/10 bg-zinc-900/60 p-5 space-y-4">
            <h2 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                <span>➕</span> Tambah Kategori Galeri
            </h2>

            <form method="POST" action="{{ route('admin.gallery-categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-medium text-zinc-300 mb-1">
                        Nama Kategori <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Contoh: Modifikasi Pintu"
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-zinc-300 mb-1">
                        Deskripsi (Opsional)
                    </label>
                    <textarea name="description" id="description" rows="2" placeholder="Keterangan singkat kategori..."
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-xs font-medium text-zinc-300 mb-1">
                        Urutan Tampil (Sort Order)
                    </label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
                    @error('sort_order')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2 pt-1">
                    <input type="checkbox" name="is_active" id="is_active" value="1" @checked(old('is_active', true))
                        class="h-4 w-4 rounded border-white/20 bg-zinc-950 text-amber-500 focus:ring-amber-500">
                    <label for="is_active" class="text-xs text-zinc-300">Status Aktif</label>
                </div>

                <button type="submit" class="w-full rounded-lg bg-amber-500 py-2.5 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
                    + Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    {{-- Daftar Kategori (Right column) --}}
    <div class="lg:col-span-2">
        <div class="rounded-xl border border-white/10 bg-zinc-900/40 overflow-hidden">
            <div class="px-4 py-3 border-b border-white/10 flex items-center justify-between">
                <span class="font-semibold text-sm text-zinc-200">Daftar Kategori Galeri Aktif</span>
                <span class="text-xs text-zinc-400">{{ $categories->total() }} kategori terdaftar</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-zinc-900 text-left text-zinc-400 border-b border-white/10">
                        <tr>
                            <th class="px-4 py-3">Nama Kategori</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3 text-center">Urutan</th>
                            <th class="px-4 py-3 text-center">Jumlah Foto</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                    @forelse ($categories as $cat)
                        <tr class="hover:bg-white/[0.02] transition">
                            <td class="px-4 py-3 font-medium text-zinc-100">
                                <div>{{ $cat->name }}</div>
                                @if ($cat->description)
                                    <div class="text-xs text-zinc-500 font-normal mt-0.5 line-clamp-1">{{ $cat->description }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-mono text-xs text-amber-500/80">
                                {{ $cat->slug }}
                            </td>
                            <td class="px-4 py-3 text-center font-mono text-xs text-zinc-400">
                                {{ $cat->sort_order }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs bg-white/5 text-zinc-300 border border-white/10">
                                    {{ $cat->gallery_items_count }} foto
                                </span>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.gallery-categories.toggle', $cat) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                        title="Klik untuk mengubah status aktif"
                                        class="rounded-full px-2.5 py-0.5 text-xs font-semibold transition {{ $cat->is_active ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-zinc-700/40 text-zinc-400 border border-zinc-600/30' }}">
                                        {{ $cat->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.gallery-categories.destroy', $cat) }}" data-confirm="Apakah Anda yakin ingin menghapus kategori galeri ini?" data-confirm-title="Hapus Kategori Galeri" data-confirm-btn="Ya, Hapus" data-confirm-type="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded px-2 py-1 text-xs font-medium text-rose-400 hover:bg-rose-400/10 transition">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-zinc-500">
                                Belum ada kategori galeri.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if ($categories->hasPages())
                <div class="p-4 border-t border-white/5">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
