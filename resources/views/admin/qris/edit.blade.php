@extends('layouts.admin')
@section('title', 'Edit QRIS — ' . $qris->name)

@section('actions')
<a href="{{ route('admin.qris.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 md:p-8 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-bold text-white">Perbarui Data QRIS</h2>
                <p class="text-xs text-zinc-400 mt-0.5">Ubah nama, keterangan, atau unggah gambar QRIS pengganti.</p>
            </div>
            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold border {{ $qris->status_badge_class }}">
                {{ $qris->status_label }}
            </span>
        </div>

        <form action="{{ route('admin.qris.update', $qris) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama QRIS --}}
            <div>
                <label for="name" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Nama QRIS / Rekening Penerima <span class="text-rose-400">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $qris->name) }}"
                    required
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:border-amber-400 focus:outline-none"
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Keterangan / Deskripsi --}}
            <div>
                <label for="description" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Keterangan Tambahan (Opsional)
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:border-amber-400 focus:outline-none"
                >{{ old('description', $qris->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pratinjau Gambar Saat Ini --}}
            <div>
                <label class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Gambar QRIS Saat Ini
                </label>
                <div class="flex items-center gap-4 rounded-xl border border-white/10 bg-zinc-950 p-3">
                    <div class="h-24 w-24 shrink-0 overflow-hidden rounded-lg border border-white/10 bg-white p-1">
                        <img src="{{ asset('storage/' . $qris->image_path) }}" alt="{{ $qris->name }}" class="h-full w-full object-contain">
                    </div>
                    <div class="space-y-1 text-xs text-zinc-400">
                        <p class="font-medium text-zinc-200">{{ basename($qris->image_path) }}</p>
                        <a href="{{ asset('storage/' . $qris->image_path) }}" target="_blank" rel="noopener noreferrer" class="inline-block text-amber-400 hover:underline">
                            Buka gambar ukuran penuh &nearr;
                        </a>
                    </div>
                </div>
            </div>

            {{-- Ganti Gambar (Opsional) --}}
            <div>
                <label for="image" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Ganti Gambar QRIS (Kosongkan jika tidak ingin mengubah)
                </label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-xs text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-zinc-950 hover:file:bg-amber-400 file:cursor-pointer border border-white/10 rounded-lg p-2 bg-zinc-950/80 focus:outline-none focus:border-amber-400"
                >
                <p class="mt-1 text-[11px] text-zinc-500">
                    Format: JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2MB.
                </p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Checkbox Status Aktif --}}
            <div class="rounded-xl border border-white/10 bg-zinc-950/60 p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $qris->is_active) ? 'checked' : '' }}
                        class="mt-0.5 rounded border-zinc-700 text-amber-500 focus:ring-amber-500 h-4 w-4 bg-zinc-900"
                    >
                    <div>
                        <span class="text-sm font-semibold text-zinc-200">Status Aktif (Digunakan Customer)</span>
                        <p class="text-xs text-zinc-400 mt-0.5">
                            Jika diaktifkan, QRIS lain yang sedang aktif akan otomatis dinonaktifkan (aturan satu QRIS aktif).
                        </p>
                    </div>
                </label>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="rounded-xl bg-amber-500 px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-950 hover:bg-amber-400 transition"
                >
                    Perbarui QRIS
                </button>
                <a
                    href="{{ route('admin.qris.index') }}"
                    class="rounded-xl border border-white/10 px-5 py-2.5 text-xs text-zinc-400 hover:bg-white/5 transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
