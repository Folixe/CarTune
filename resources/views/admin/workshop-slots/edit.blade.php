@extends('layouts.admin')
@section('title', 'Edit Slot Workshop — ' . $workshopSlot->date->format('d/m/Y') . ' (' . $workshopSlot->time_range . ')')

@section('actions')
<a href="{{ route('admin.workshop-slots.index', ['date' => $workshopSlot->date->toDateString()]) }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali ke Jadwal Workshop
</a>
@endsection

@section('content')
<div class="max-w-2xl space-y-6">
    @if ($workshopSlot->bookings->isNotEmpty())
        <div class="rounded-2xl border border-sky-500/30 bg-sky-500/10 p-5 space-y-3">
            <h3 class="text-sm font-bold text-sky-300 flex items-center gap-2">
                <span>📋</span> Daftar Booking yang Terdaftar Pada Slot Ini ({{ $workshopSlot->bookedCount() }} / {{ $workshopSlot->capacity }})
            </h3>
            <div class="divide-y divide-white/5 bg-zinc-950/60 rounded-xl p-3 max-h-48 overflow-y-auto">
                @foreach ($workshopSlot->bookings as $booking)
                    <div class="py-2 text-xs flex justify-between items-center text-zinc-300">
                        <div>
                            <span class="font-mono font-bold text-white">#{{ $booking->order->order_number }}</span>
                            <span class="text-zinc-400">({{ $booking->order->user->name }})</span>
                        </div>
                        <span class="rounded px-2 py-0.5 text-[10px] font-semibold bg-emerald-500/20 text-emerald-300">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
        <form action="{{ route('admin.workshop-slots.update', $workshopSlot) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Tanggal Slot --}}
            <div>
                <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-2">
                    Tanggal Pengerjaan <span class="text-rose-400">*</span>
                </label>
                <input
                    type="date"
                    id="date"
                    name="date"
                    value="{{ old('date', $workshopSlot->date->toDateString()) }}"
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
                        value="{{ old('start_time', substr($workshopSlot->start_time, 0, 5)) }}"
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
                        value="{{ old('end_time', substr($workshopSlot->end_time, 0, 5)) }}"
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
                    value="{{ old('capacity', $workshopSlot->capacity) }}"
                    min="{{ max(1, $workshopSlot->bookedCount()) }}"
                    max="50"
                    required
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-zinc-500">Minimal kapasitas: {{ max(1, $workshopSlot->bookedCount()) }} (karena sudah ada {{ $workshopSlot->bookedCount() }} booking aktif).</p>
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
                        {{ old('is_active', $workshopSlot->is_active) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-white/20 bg-zinc-900 text-amber-500 focus:ring-amber-400"
                    >
                    <div>
                        <span class="text-xs font-semibold text-zinc-200">Aktifkan Slot</span>
                        <p class="text-[11px] text-zinc-500">Jika aktif, slot ini akan muncul untuk dipilih customer.</p>
                    </div>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.workshop-slots.index', ['date' => $workshopSlot->date->toDateString()]) }}" class="rounded-lg border border-white/10 px-4 py-2 text-xs text-zinc-300 hover:bg-white/5 transition">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-amber-500 px-5 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                    Perbarui Slot Workshop
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
