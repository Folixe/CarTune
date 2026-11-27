@extends('layouts.admin')
@section('title', 'Tambah Hari Libur Toko')

@section('actions')
<a href="{{ route('admin.shop-closures.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali ke Daftar Libur
</a>
@endsection

@section('content')
<div class="max-w-xl">
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
        <form action="{{ route('admin.shop-closures.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Tanggal Libur --}}
            <div>
                <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                    Tanggal Toko Libur / Tutup <span class="text-rose-400">*</span>
                </label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ old('date', now()->addDay()->toDateString()) }}"
                    required
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-zinc-500">Pilih tanggal ketika operasional toko/kasir dan pengerjaan bengkel ditiadakan.</p>
                @error('date')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Alasan Libur --}}
            <div>
                <label for="reason" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                    Alasan Libur / Keterangan <span class="text-rose-400">*</span>
                </label>
                <input
                    type="text"
                    id="reason"
                    name="reason"
                    value="{{ old('reason') }}"
                    placeholder="Contoh: Libur Nasional Idul Fitri / Renovasi Workshop"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-zinc-500">Alasan ini akan ditampilkan kepada customer jika mereka membuka checkout pada hari libur.</p>
                @error('reason')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.shop-closures.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                    Simpan Jadwal Libur
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
