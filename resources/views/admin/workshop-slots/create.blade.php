@extends('layouts.admin')
@section('title', 'Tambah Slot Workshop Baru')

@section('actions')
<a href="{{ route('admin.workshop-slots.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali ke Jadwal Workshop
</a>
@endsection

@section('content')
<div class="max-w-xl">
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
        <form action="{{ route('admin.workshop-slots.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Tanggal Slot --}}
            <div>
                <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                    Tanggal Pengerjaan <span class="text-rose-400">*</span>
                </label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ old('date', $defaultDate) }}"
                    required
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
                @error('date')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jam Mulai & Jam Selesai --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="start_time" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                        Jam Mulai <span class="text-rose-400">*</span>
                    </label>
                    <input
                        type="time"
                        id="start_time"
                        name="start_time"
                        value="{{ old('start_time', '09:00') }}"
                        required
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                    >
                    @error('start_time')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="end_time" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                        Jam Selesai <span class="text-rose-400">*</span>
                    </label>
                    <input
                        type="time"
                        id="end_time"
                        name="end_time"
                        value="{{ old('end_time', '11:00') }}"
                        required
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                    >
                    @error('end_time')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Kapasitas Pengerjaan --}}
            <div>
                <label for="capacity" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                    Kapasitas Kendaraan (Slot) <span class="text-rose-400">*</span>
                </label>
                <input
                    type="number"
                    id="capacity"
                    name="capacity"
                    value="{{ old('capacity', 2) }}"
                    min="1"
                    max="50"
                    required
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-zinc-500">Jumlah mobil / pengerjaan audio yang dapat ditangani bersamaan dalam jam ini (default: 2).</p>
                @error('capacity')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Status Aktif --}}
            <div class="rounded-xl border border-white/5 bg-zinc-950 p-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', '1') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-white/20 bg-zinc-900 text-amber-500 focus:ring-amber-400"
                    >
                    <div>
                        <span class="text-xs font-semibold text-zinc-200">Aktifkan Slot</span>
                        <p class="text-[11px] text-zinc-500">Jika aktif, slot ini akan muncul untuk dipilih customer pada saat checkout layanan pemasangan.</p>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.workshop-slots.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                    Simpan Slot Workshop
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
