@extends('layouts.admin')
@section('title', 'Detail Verifikasi Pembayaran #' . $payment->order->order_number)

@section('actions')
<a href="{{ route('admin.payments.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5">
    &larr; Kembali ke Daftar Pembayaran
</a>
@endsection

@section('content')
<div class="space-y-6">
    {{-- Header Status Alert --}}
    @if ($payment->isPaid())
        <div class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5 text-emerald-300">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400 font-bold">✓</span>
                    <div>
                        <h2 class="text-base font-bold text-white">Pembayaran Telah Diverifikasi (Lunas)</h2>
                        <p class="text-xs text-emerald-300 mt-0.5">
                            Metode: <strong class="text-white">{{ $payment->method_label }}</strong> &bull;
                            Diverifikasi oleh: <strong class="text-white">{{ $payment->verifier->name ?? 'Admin' }}</strong>
                            pada {{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-' }} WIB
                        </p>
                    </div>
                </div>
                <span class="rounded-full bg-emerald-500/20 px-3 py-1 text-xs font-bold text-emerald-400 border border-emerald-500/30">
                    STATUS: LUNAS
                </span>
            </div>
        </div>
    @elseif ($payment->isWaitingVerification())
        <div class="rounded-2xl border border-sky-500/30 bg-sky-500/10 p-5 text-sky-300">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-500/20 text-sky-400 font-bold">⏳</span>
                    <div>
                        <h2 class="text-base font-bold text-white">Menunggu Verifikasi Bukti Transfer</h2>
                        <p class="text-xs text-sky-300 mt-0.5">
                            Pelanggan telah mengunggah bukti transfer pada {{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }} WIB.
                        </p>
                    </div>
                </div>
                <span class="rounded-full bg-sky-500/20 px-3 py-1 text-xs font-bold text-sky-400 border border-sky-500/30">
                    PERLU TINJAUAN
                </span>
            </div>
        </div>
    @elseif ($payment->isRejected())
        <div class="rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5 text-rose-300">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-500/20 text-rose-400 font-bold">✕</span>
                    <div>
                        <h2 class="text-base font-bold text-white">Bukti Transfer Ditolak</h2>
                        <p class="text-xs text-rose-200 mt-0.5">
                            Alasan: <strong class="text-white">{{ $payment->rejection_reason }}</strong>
                        </p>
                        <p class="text-[11px] text-rose-300 mt-0.5">
                            Ditolak oleh {{ $payment->verifier->name ?? 'Admin' }} pada {{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-' }} WIB
                        </p>
                    </div>
                </div>
                <span class="rounded-full bg-rose-500/20 px-3 py-1 text-xs font-bold text-rose-400 border border-rose-500/30">
                    DITOLAK
                </span>
            </div>
        </div>
    @elseif ($payment->isCash())
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5 text-amber-300">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <div class="flex items-center gap-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 font-bold">💵</span>
                    <div>
                        <h2 class="text-base font-bold text-white">Menunggu Pembayaran Tunai (Cash)</h2>
                        <p class="text-xs text-amber-200 mt-0.5">
                            Pelanggan akan membayar langsung di kasir CarTune SCA Purwokerto saat di bengkel.
                        </p>
                    </div>
                </div>
                <span class="rounded-full bg-amber-500/20 px-3 py-1 text-xs font-bold text-amber-400 border border-amber-500/30">
                    KASIR BENGKEL
                </span>
            </div>
        </div>
    @else
        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5 text-amber-300">
            <div class="flex items-center gap-3">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 font-bold">!</span>
                <div>
                    <h2 class="text-base font-bold text-white">Menunggu Bukti Transfer Pelanggan</h2>
                    <p class="text-xs text-amber-300 mt-0.5">
                        Pesanan ini belum memiliki bukti transfer yang diunggah oleh pelanggan.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Left: Proof Preview or Cash Info --}}
        <div class="lg:col-span-7 space-y-6">
            @if ($payment->isCash())
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-3">
                    <h2 class="text-base font-bold text-white flex items-center gap-2">
                        <span>💵</span> Pembayaran Tunai (Cash) di Bengkel
                    </h2>
                    <div class="rounded-xl border border-white/5 bg-zinc-950 p-4 text-xs text-zinc-300 space-y-2 leading-relaxed">
                        <p>
                            Pelanggan ini memilih pembayaran secara langsung di kasir bengkel CarTune SCA.
                        </p>
                        <p>
                            Setelah uang tunai diterima dari pelanggan di kasir, klik tombol <strong class="text-emerald-400">Konfirmasi Tunai Diterima (Approve)</strong> di panel kanan untuk menyelesaikan transaksi.
                        </p>
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-white">Bukti Transfer Pembayaran Pelanggan</h2>
                            @if ($payment->bank_name)
                                <p class="text-xs text-amber-400 font-mono mt-0.5">
                                    Tujuan: Rekening {{ $payment->bank_name }} - {{ $payment->account_number }} (a.n. {{ $payment->account_name }})
                                </p>
                            @endif
                        </div>
                        @if ($payment->proof_path)
                            <a
                                href="{{ asset('storage/' . $payment->proof_path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="text-xs text-amber-400 hover:underline"
                            >
                                Buka Ukuran Penuh &nearr;
                            </a>
                        @endif
                    </div>

                    @if ($payment->proof_path)
                        <div class="overflow-hidden rounded-xl border border-white/10 bg-zinc-950 p-2 text-center">
                            <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" rel="noopener noreferrer">
                                <img
                                    src="{{ asset('storage/' . $payment->proof_path) }}"
                                    alt="Bukti Transfer Pesanan {{ $payment->order->order_number }}"
                                    class="mx-auto max-h-[500px] rounded object-contain hover:opacity-95 transition"
                                >
                            </a>
                            <p class="mt-2 text-xs text-zinc-500">Klik gambar untuk memperbesar di tab baru</p>
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-white/10 p-12 text-center text-zinc-500">
                            <p class="text-sm">Pelanggan belum mengunggah berkas bukti transfer.</p>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Order Items Summary --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-3">
                <h2 class="text-base font-bold text-white">Rincian Item Pesanan</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-white/10 text-zinc-400 uppercase">
                            <tr>
                                <th class="pb-2">Item</th>
                                <th class="pb-2">Tipe</th>
                                <th class="pb-2">Qty</th>
                                <th class="pb-2 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($payment->order->items as $item)
                                <tr>
                                    <td class="py-2.5 font-medium text-zinc-200">{{ $item->item_name }}</td>
                                    <td class="py-2.5">
                                        <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold {{ $item->isProduct() ? 'bg-sky-500/15 text-sky-400' : 'bg-emerald-500/15 text-emerald-400' }}">
                                            {{ $item->isProduct() ? 'Produk' : 'Layanan' }}
                                        </span>
                                    </td>
                                    <td class="py-2.5 text-zinc-400">{{ $item->quantity }}</td>
                                    <td class="py-2.5 text-right font-medium text-white whitespace-nowrap font-mono">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right: Payment Info & Verification Actions --}}
        <div class="lg:col-span-5 space-y-6">
            {{-- Order & Customer Info Card --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-4">
                <h2 class="text-base font-bold text-white">Informasi Pembayaran</h2>

                <div class="space-y-3 text-xs border-b border-white/10 pb-4">
                    <div class="flex justify-between">
                        <span class="text-zinc-400">No. Pesanan:</span>
                        <span class="font-mono font-bold text-amber-400">{{ $payment->order->order_number }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-400">Pengambilan:</span>
                        <span class="text-zinc-200">SCA Audio Purwokerto</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-400">Nama Pelanggan:</span>
                        <span class="font-medium text-zinc-200">{{ $payment->order->customer_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-zinc-400">Email:</span>
                        <span class="text-zinc-300">{{ $payment->order->user->email }}</span>
                    </div>
                    @if ($phone = $payment->order->customer_phone)
                        <div class="flex justify-between">
                            <span class="text-zinc-400">WhatsApp / Telepon:</span>
                            <span class="text-emerald-400 font-mono font-semibold">{{ $phone }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-zinc-400">Metode Bayar:</span>
                        <span class="font-semibold text-zinc-200">{{ $payment->method_label }}</span>
                    </div>
                    @if ($payment->bank_name)
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Rekening Tujuan:</span>
                            <span class="text-zinc-200 font-mono text-right">
                                {{ $payment->bank_name }} - {{ $payment->account_number }}<br>
                                <span class="text-[11px] text-zinc-400">a.n. {{ $payment->account_name }}</span>
                            </span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center">
                        <span class="text-zinc-400">Status Pembayaran:</span>
                        <span class="rounded px-2 py-0.5 text-xs font-semibold border {{ $payment->status_badge_class }}">
                            {{ $payment->status_label }}
                        </span>
                    </div>

                    @if ($payment->order->workshopBooking)
                        <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-3 space-y-1 text-left">
                            <div class="flex items-center justify-between text-amber-300 font-bold">
                                <span>🗓 Jadwal Workshop Audio</span>
                                <span class="rounded bg-amber-500/20 px-1.5 py-0.2 text-[10px]">{{ ucfirst($payment->order->workshopBooking->status) }}</span>
                            </div>
                            <div class="text-white font-medium">
                                {{ $payment->order->workshopBooking->date_range_label }}
                            </div>
                            @if ($payment->order->workshopBooking->vehicle_type)
                                <div class="text-zinc-200 text-xs font-semibold">Kendaraan: {{ $payment->order->workshopBooking->vehicle_type }}</div>
                            @endif
                            @if ($payment->order->workshopBooking->notes)
                                <div class="text-zinc-300 text-[11px]">Catatan: {{ $payment->order->workshopBooking->notes }}</div>
                            @endif
                            @if ($payment->order->workshopBooking->isConflictWithClosure())
                                <div class="rounded bg-rose-500/20 text-rose-300 p-1.5 text-[11px] font-semibold">
                                    ⚠️ Perhatian: Rentang pengerjaan ini berbenturan dengan Hari Libur Toko ({{ $payment->order->workshopBooking->closure_reason }})!
                                </div>
                            @endif
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span class="text-zinc-400">Waktu Order:</span>
                        <span class="text-zinc-300">{{ $payment->order->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    @if ($payment->paid_at)
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Waktu Pembayaran/Upload:</span>
                            <span class="text-zinc-300">{{ $payment->paid_at->format('d/m/Y H:i') }}</span>
                        </div>
                    @endif
                </div>

                <div class="flex items-baseline justify-between pt-1">
                    <span class="text-xs font-medium text-zinc-400">Total Nominal Tagihan:</span>
                    <span class="text-2xl font-extrabold text-amber-400 font-mono">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            {{-- Verification Action Box --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-6">
                <h2 class="text-base font-bold text-white">Tindakan Verifikasi</h2>

                @if ($payment->isPaid())
                    <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 p-4 text-xs text-emerald-300 text-center">
                        <p class="font-bold text-white">Pembayaran Ini Sudah Lunas</p>
                        <p class="mt-1">Diverifikasi oleh {{ $payment->verifier->name ?? 'Admin' }} pada {{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-' }}.</p>
                    </div>
                @elseif ($payment->isTransfer() && $payment->isPending())
                    <div class="rounded-xl border border-amber-500/20 bg-amber-500/10 p-4 text-xs text-amber-300 text-center">
                        <p class="font-semibold text-white">Menunggu Bukti Transfer Pelanggan</p>
                        <p class="mt-1 text-zinc-400">Tombol persetujuan akan aktif secara otomatis setelah pelanggan mengunggah bukti transfer.</p>
                    </div>
                @else
                    {{-- Approve Form --}}
                    <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" data-confirm="Apakah Anda yakin ingin menyetujui pembayaran pesanan ini sebagai LUNAS? Tindakan ini akan mengonfirmasi booking workshop dan menerbitkan dokumen nota resmi." data-confirm-title="Konfirmasi Persetujuan Pembayaran" data-confirm-btn="Ya, Setujui Pembayaran" data-confirm-type="success">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-xl bg-emerald-500 py-3 text-center text-xs font-bold uppercase tracking-wider text-zinc-950 hover:bg-emerald-400 transition"
                        >
                            @if ($payment->isCash())
                                ✓ Konfirmasi Tunai Diterima (Approve Cash)
                            @else
                                ✓ Setujui Transfer (Approve)
                            @endif
                        </button>
                    </form>

                    {{-- Reject Form (Only for waiting_verification transfer or rejectable states) --}}
                    @if ($payment->isWaitingVerification())
                        <div class="relative flex items-center justify-center">
                            <div class="border-t border-white/10 w-full"></div>
                            <span class="bg-zinc-900 px-3 text-[11px] text-zinc-500 uppercase tracking-widest absolute">atau</span>
                        </div>

                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="space-y-3" data-confirm="Apakah Anda yakin ingin menolak bukti pembayaran ini? Pelanggan akan diminta mengunggah ulang bukti transfer." data-confirm-title="Konfirmasi Tolak Pembayaran" data-confirm-btn="Ya, Tolak Pembayaran" data-confirm-type="danger">
                            @csrf

                            <div>
                                <label for="rejection_reason" class="block text-xs font-semibold text-rose-400 mb-1">
                                    Alasan Penolakan (Wajib Diisi):
                                </label>
                                <textarea
                                    id="rejection_reason"
                                    name="rejection_reason"
                                    rows="3"
                                    required
                                    minlength="3"
                                    maxlength="1000"
                                    placeholder="Contoh: Bukti transfer buram/terpotong, atau nominal transfer tidak sesuai tagihan."
                                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 placeholder-zinc-500 focus:border-rose-400 focus:outline-none"
                                >{{ old('rejection_reason', $payment->rejection_reason) }}</textarea>
                                @error('rejection_reason')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-rose-500/20 border border-rose-500/40 py-2.5 text-center text-xs font-bold uppercase tracking-wider text-rose-300 hover:bg-rose-500 hover:text-white transition"
                            >
                                ✕ Tolak Bukti Transfer (Reject)
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
