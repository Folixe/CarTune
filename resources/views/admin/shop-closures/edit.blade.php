@extends('layouts.admin')
@section('title', 'Edit Jadwal Libur — ' . $shopClosure->date->format('d/m/Y'))

@section('actions')
<a href="{{ route('admin.shop-closures.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali ke Daftar Libur
</a>
@endsection

@section('content')
<div class="max-w-2xl space-y-6">
    @if ($conflicts->isNotEmpty())
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5 space-y-3">
            <h3 class="text-sm font-bold text-amber-300 flex items-center gap-2">
                <span>⚠️</span> Perhatian: Terdapat {{ $conflicts->count() }} Booking Terdaftar Pada Tanggal Ini
            </h3>
            <p class="text-xs text-zinc-300 leading-relaxed">
                Jadwal libur ini beririsan dengan pesanan yang sudah dibuat sebelumnya. Pesanan lama tetap tersimpan utuh dan tidak dihapus secara otomatis.
            </p>
            <div class="divide-y divide-white/5 bg-zinc-950/60 rounded-xl p-3 max-h-48 overflow-y-auto">
                @foreach ($conflicts as $booking)
                    <div class="py-2 text-xs flex justify-between items-center text-zinc-300">
                        <div>
                            <span class="font-mono font-bold text-white">#{{ $booking->order->order_number }}</span>
                            <span class="text-zinc-400">({{ $booking->order->user->name }})</span>
                        </div>
                        <span class="font-mono text-amber-400">{{ $booking->time_range }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
        <form action="{{ route('admin.shop-closures.update', $shopClosure) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Tanggal Libur --}}
            <div>
                <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                    Tanggal Toko Libur / Tutup <span class="text-rose-400">*</span>
                </label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ old('date', $shopClosure->date->toDateString()) }}"
                    required
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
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
                    value="{{ old('reason', $shopClosure->reason) }}"
                    required
                    maxlength="255"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
                @error('reason')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.shop-closures.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                    Perbarui Jadwal Libur
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
