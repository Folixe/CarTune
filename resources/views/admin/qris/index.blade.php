@extends('layouts.admin')
@section('title', 'Manajemen QRIS')

@section('actions')
<a href="{{ route('admin.qris.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
    + Tambah QRIS Baru
</a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Active QRIS Status Banner --}}
    @php
        $currentActive = $qrises->firstWhere('is_active', true) ?? \App\Models\Qris::where('is_active', true)->first();
    @endphp

    @if ($currentActive)
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5 text-emerald-300">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 shrink-0 overflow-hidden rounded-lg border border-emerald-500/30 bg-white p-1">
                        <img src="{{ asset('storage/' . $currentActive->image_path) }}" alt="{{ $currentActive->name }}" class="h-full w-full object-contain">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-bold text-white">{{ $currentActive->name }}</h2>
                            <span class="rounded-full bg-emerald-500/20 border border-emerald-500/30 px-2 py-0.5 text-[10px] font-bold text-emerald-400">
                                SEDANG DIGUNAKAN CUSTOMER
                            </span>
                        </div>
                        <p class="text-xs text-emerald-200 mt-0.5">
                            {{ $currentActive->description ?: 'Semua transaksi customer di halaman checkout akan menggunakan kode QRIS ini.' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin.qris.edit', $currentActive) }}" class="rounded-lg border border-emerald-500/40 bg-emerald-500/20 px-3 py-1.5 text-xs font-semibold text-emerald-200 hover:bg-emerald-500/30 transition">
                    Edit QRIS Aktif &rarr;
                </a>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5 text-amber-300">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 font-bold">!</span>
                <div>
                    <h2 class="text-base font-bold text-white">Tidak Ada QRIS yang Aktif</h2>
                    <p class="text-xs text-amber-200 mt-0.5">
                        Customer tidak dapat melihat QRIS saat checkout. Silakan aktifkan salah satu QRIS di bawah ini atau unggah QRIS baru.
                    </p>
                </div>
            </div>
        </div>
    @endif

    {{-- QRIS List Table --}}
    @if ($qrises->isEmpty())
        <div class="rounded-2xl border border-dashed border-white/10 p-12 text-center">
            <p class="text-sm font-medium text-zinc-400">Belum ada data QRIS yang tersimpan.</p>
            <p class="mt-1 text-xs text-zinc-500">Unggah berkas QRIS resmi bengkel Anda untuk mulai menerima pembayaran transfer online.</p>
            <div class="mt-4">
                <a href="{{ route('admin.qris.create') }}" class="inline-block rounded-lg bg-amber-500 px-4 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                    Unggah QRIS Pertama
                </a>
            </div>
        </div>
    @else
        <div class="overflow-x-auto rounded-xl border border-white/10 bg-zinc-900/60">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-white/10 bg-zinc-900 text-xs uppercase text-zinc-400">
                    <tr>
                        <th class="px-4 py-3">Pratinjau</th>
                        <th class="px-4 py-3">Nama QRIS</th>
                        <th class="px-4 py-3">Keterangan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tanggal Dibuat</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @foreach ($qrises as $qris)
                        <tr class="hover:bg-white/[0.02]">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <a href="{{ asset('storage/' . $qris->image_path) }}" target="_blank" rel="noopener noreferrer" class="inline-block h-12 w-12 overflow-hidden rounded-lg border border-white/10 bg-white p-1 hover:opacity-90 transition">
                                    <img src="{{ asset('storage/' . $qris->image_path) }}" alt="{{ $qris->name }}" class="h-full w-full object-contain">
                                </a>
                            </td>
                            <td class="px-4 py-3.5 font-semibold text-white">
                                {{ $qris->name }}
                            </td>
                            <td class="px-4 py-3.5 text-xs text-zinc-400 max-w-xs truncate">
                                {{ $qris->description ?: '-' }}
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold border {{ $qris->status_badge_class }}">
                                    {{ $qris->status_label }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-xs text-zinc-400 whitespace-nowrap">
                                {{ $qris->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-2">
                                {{-- Activation quick action --}}
                                @if (!$qris->is_active)
                                    <form method="POST" action="{{ route('admin.qris.toggle', $qris) }}" class="inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="rounded bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-1 text-xs font-semibold text-emerald-300 hover:bg-emerald-500 hover:text-zinc-950 transition"
                                            title="Jadikan QRIS aktif untuk pembayaran customer"
                                        >
                                            Aktifkan
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.qris.edit', $qris) }}" class="inline-block rounded border border-white/10 px-2.5 py-1 text-xs text-zinc-300 hover:bg-white/10 hover:text-white transition">
                                    Edit
                                </a>

                                {{-- Delete Form with Delete Protection --}}
                                @if (!$qris->is_active)
                                    <form method="POST" action="{{ route('admin.qris.destroy', $qris) }}" class="inline-block" data-confirm="Apakah Anda yakin ingin menghapus data QRIS ini?" data-confirm-title="Hapus QRIS" data-confirm-btn="Ya, Hapus" data-confirm-type="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded border border-rose-500/30 bg-rose-500/10 px-2.5 py-1 text-xs text-rose-300 hover:bg-rose-500 hover:text-white transition">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        disabled
                                        class="rounded border border-white/5 bg-zinc-800/40 px-2.5 py-1 text-xs text-zinc-500 cursor-not-allowed"
                                        title="QRIS aktif tidak dapat dihapus sebelum mengganti QRIS aktif."
                                    >
                                        Hapus
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $qrises->links() }}
        </div>
    @endif
</div>
@endsection
