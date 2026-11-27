@extends('layouts.admin')
@section('title', 'Tambah QRIS Baru')

@section('actions')
<a href="{{ route('admin.qris.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 md:p-8 space-y-6">
        <div>
            <h2 class="text-lg font-bold text-white">Unggah Master QRIS</h2>
            <p class="text-xs text-zinc-400 mt-1">
                Masukkan berkas QRIS resmi yang dikeluarkan oleh bank / penyedia QRIS Anda (BCA, Mandiri, BRI, Bank Indonesia / GPN).
            </p>
        </div>

        <form action="{{ route('admin.qris.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Nama QRIS --}}
            <div>
                <label for="name" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Nama QRIS / Rekening Penerima <span class="text-rose-400">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: QRIS CarTune SCA Utama (BCA)"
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
                    placeholder="Contoh: Rekening BCA an. CarTune SCA Purwokerto. Mendukung semua e-wallet dan m-banking."
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:border-amber-400 focus:outline-none"
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Upload File Gambar QRIS --}}
            <div>
                <label for="image" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Berkas Gambar QRIS <span class="text-rose-400">*</span>
                </label>
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept="image/jpeg,image/png,image/webp"
                    required
                    class="block w-full text-xs text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-zinc-950 hover:file:bg-amber-400 file:cursor-pointer border border-white/10 rounded-lg p-2 bg-zinc-950/80 focus:outline-none focus:border-amber-400"
                >
                <p class="mt-1 text-[11px] text-zinc-500">
                    Format: JPG, JPEG, PNG, atau WEBP. Maksimal ukuran 2MB. Pastikan kode QRIS jelas dan dapat dipindai.
                </p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Checkbox Aktifkan --}}
            <div class="rounded-xl border border-white/10 bg-zinc-950/60 p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="mt-0.5 rounded border-zinc-700 text-amber-500 focus:ring-amber-500 h-4 w-4 bg-zinc-900"
                    >
                    <div>
                        <span class="text-sm font-semibold text-zinc-200">Jadikan sebagai QRIS Aktif</span>
                        <p class="text-xs text-zinc-400 mt-0.5">
                            Jika dicentang, QRIS ini akan langsung menggantikan QRIS aktif saat ini dan langsung digunakan oleh pelanggan pada halaman pembayaran.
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
                    Simpan QRIS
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
