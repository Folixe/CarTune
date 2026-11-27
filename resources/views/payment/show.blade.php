@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', 'Pembayaran Pesanan #' . $order->order_number)

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <nav class="mb-2 text-xs text-zinc-500">
            <a href="{{ route('orders.index') }}" class="hover:text-amber-400">&larr; Riwayat Pesanan</a>
            /
            <a href="{{ route('orders.show', $order) }}" class="hover:text-amber-400">{{ $order->order_number }}</a>
            / Pembayaran
        </nav>
        <h1 class="text-2xl font-bold sm:text-3xl">Pembayaran Pesanan</h1>
        <p class="mt-1 text-xs text-zinc-400">Selesaikan pembayaran untuk memproses pesanan #{{ $order->order_number }}</p>
    </div>
    <div class="flex items-center gap-2">
        <span class="rounded-full px-3 py-1 text-xs font-semibold border border-white/10 bg-zinc-900 text-zinc-300">
            Metode: <strong class="text-white">{{ $payment->method_label }}</strong>
        </span>
        <span class="rounded-full px-3.5 py-1 text-xs font-semibold border {{ $payment->status_badge_class }}">
            Status: {{ $payment->status_label }}
        </span>
    </div>
</div>

{{-- Banner Lokasi Pengerjaan Bengkel (Nama & Kontak Customer) --}}
<div class="mb-6 rounded-2xl border border-white/10 bg-gradient-to-r from-zinc-900 via-zinc-900/80 to-zinc-950 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-start sm:items-center gap-3.5">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400 text-2xl font-bold border border-amber-500/20">
            📍
        </div>
        <div>
            <span class="text-xs uppercase tracking-wider text-amber-300 font-semibold block">Pengerjaan Layanan di Bengkel SCA Audio</span>
            <div class="flex flex-wrap items-center gap-2 mt-0.5 text-sm">
                <span class="font-bold text-white">{{ $order->customer_name }}</span>
                @if ($order->customer_phone)
                    <span class="text-zinc-400 font-mono">({{ $order->customer_phone }})</span>
                @endif
                @if ($order->queue_number)
                    <span class="rounded bg-amber-500/20 border border-amber-500/30 px-2 py-0.5 text-[11px] font-bold font-mono text-amber-300">
                        Antrean #{{ $order->formatted_queue_number }}
                    </span>
                @endif
                <span class="rounded bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[11px] font-semibold text-emerald-300">
                    Workshop SCA Audio
                </span>
            </div>
        </div>
    </div>
    <div class="text-xs text-zinc-300 sm:text-right max-w-sm">
        <p>Lokasi: <strong class="text-white">SCA Audio Purwokerto</strong></p>
        <p class="text-[11px] text-zinc-400 mt-0.5">Saat kedatangan di bengkel, cukup sebutkan <strong>Nama</strong> atau <strong>Nomor WhatsApp</strong> Anda.</p>
    </div>
</div>

{{-- Status Notification Alerts --}}
@if ($payment->isPaid())
    <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5 text-emerald-300">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400 font-bold">✓</span>
            <div>
                <h2 class="text-base font-bold text-white">Pembayaran Telah Dikonfirmasi Lunas</h2>
                <p class="text-xs text-emerald-300 mt-0.5">
                    Pembayaran sebesar <strong class="text-white">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong> telah diverifikasi pada {{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-' }} WIB.
                </p>
            </div>
        </div>
    </div>
@elseif ($payment->isWaitingVerification())
    <div class="mb-6 rounded-2xl border border-sky-500/30 bg-sky-500/10 p-5 text-sky-300">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-500/20 text-sky-400 font-bold">⏳</span>
            <div>
                <h2 class="text-base font-bold text-white">Menunggu Verifikasi Admin</h2>
                <p class="text-xs text-sky-300 mt-0.5">
                    Bukti transfer Anda telah berhasil dikirim pada {{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }} WIB. Tim kasir/admin CarTune SCA sedang meninjau mutasi rekening.
                </p>
            </div>
        </div>
    </div>
@elseif ($payment->isRejected())
    <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5 text-rose-300">
        <div class="flex items-start gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-500/20 text-rose-400 font-bold">✕</span>
            <div>
                <h2 class="text-base font-bold text-white">Bukti Transfer Ditolak</h2>
                <p class="text-xs text-rose-200 mt-1 font-medium">
                    Alasan Penolakan: <span class="text-white font-semibold underline decoration-rose-500">{{ $payment->rejection_reason }}</span>
                </p>
                <p class="text-xs text-rose-300 mt-2">
                    Silakan pastikan nominal dan kejelasan bukti transfer, lalu unggah ulang bukti pembayaran yang benar pada formulir di bawah.
                </p>
            </div>
        </div>
    </div>
@elseif ($payment->isCash())
    <div class="mb-6 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-5 text-amber-300">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 font-bold">💵</span>
            <div>
                <h2 class="text-base font-bold text-white">Menunggu Pembayaran Tunai (Cash) di Bengkel</h2>
                <p class="text-xs text-amber-200 mt-0.5">
                    Silakan lakukan pembayaran langsung di kasir CarTune SCA saat Anda datang ke bengkel untuk pengerjaan layanan.
                </p>
            </div>
        </div>
    </div>
@endif

<div class="grid gap-8 lg:grid-cols-12">
    {{-- Left Column: Bank Accounts / Cash Instructions --}}
    <div class="lg:col-span-7 space-y-6">
        {{-- Switch Payment Method Box (Only if not paid and not waiting verification) --}}
        @if (!$payment->isPaid() && !$payment->isWaitingVerification())
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold uppercase text-zinc-400">Ganti Metode Pembayaran</h3>
                    <span class="text-[11px] text-zinc-500">Pilih metode yang Anda inginkan</span>
                </div>
                <form action="{{ route('payment.method', $order) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        name="payment_method"
                        value="transfer"
                        class="rounded-xl border p-3 text-left transition flex items-center justify-between {{ $payment->isTransfer() ? 'border-amber-500 bg-amber-500/10 text-amber-300' : 'border-white/10 bg-zinc-950 text-zinc-400 hover:border-white/20 hover:text-white' }}"
                    >
                        <div>
                            <div class="text-xs font-bold">Transfer Bank</div>
                            <div class="text-[11px] text-zinc-500">BCA, BRI, Mandiri</div>
                        </div>
                        @if ($payment->isTransfer())
                            <span class="text-amber-400 text-xs font-bold">✓ Aktif</span>
                        @endif
                    </button>

                    <button
                        type="submit"
                        name="payment_method"
                        value="cash"
                        class="rounded-xl border p-3 text-left transition flex items-center justify-between {{ $payment->isCash() ? 'border-amber-500 bg-amber-500/10 text-amber-300' : 'border-white/10 bg-zinc-950 text-zinc-400 hover:border-white/20 hover:text-white' }}"
                    >
                        <div>
                            <div class="text-xs font-bold">Tunai (Cash)</div>
                            <div class="text-[11px] text-zinc-500">Bayar di kasir bengkel</div>
                        </div>
                        @if ($payment->isCash())
                            <span class="text-amber-400 text-xs font-bold">✓ Aktif</span>
                        @endif
                    </button>
                </form>
            </div>
        @endif

        @if ($payment->isTransfer())
            {{-- Daftar Rekening Bank Aktif --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-white">Daftar Rekening Bank CarTune SCA</h2>
                        <p class="text-xs text-zinc-400 mt-0.5">Silakan lakukan transfer ke salah satu rekening resmi di bawah ini:</p>
                    </div>
                    <span class="rounded-full bg-amber-500/10 border border-amber-500/20 px-2.5 py-0.5 text-[11px] font-semibold text-amber-400">
                        Transfer Bank
                    </span>
                </div>

                @if ($activeBankAccounts->isEmpty())
                    <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 p-6 text-center text-amber-300 space-y-2">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 text-sm font-bold">!</span>
                        <h3 class="text-sm font-bold text-white">Rekening bank belum tersedia.</h3>
                        <p class="text-xs text-amber-200">
                            Saat ini belum ada rekening bank aktif yang dapat digunakan. Silakan hubungi admin bengkel atau ganti metode ke pembayaran Tunai (Cash).
                        </p>
                    </div>
                @else
                    <div class="grid gap-3">
                        @foreach ($activeBankAccounts as $account)
                            <div class="rounded-xl border border-white/10 bg-zinc-950/80 p-4 transition hover:border-white/20">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="rounded bg-amber-500/20 border border-amber-500/30 px-2 py-0.5 text-xs font-bold text-amber-300">
                                                {{ $account->bank_name }}
                                            </span>
                                            <span class="text-xs text-zinc-400">a.n. <strong class="text-zinc-200">{{ $account->account_name }}</strong></span>
                                        </div>
                                        <div class="font-mono text-lg font-extrabold text-white tracking-wider pt-1">
                                            {{ $account->account_number }}
                                        </div>
                                    </div>
                                    <span class="text-[11px] text-emerald-400 font-medium bg-emerald-500/10 border border-emerald-500/20 rounded px-2 py-0.5">
                                        Aktif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Petunjuk Transfer Bank --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-3">
                <h3 class="text-sm font-bold text-zinc-200 flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-amber-500 text-xs font-bold text-zinc-950">i</span>
                    Petunjuk Pembayaran Transfer Bank
                </h3>
                <ol class="list-decimal list-inside space-y-2 text-xs text-zinc-400 leading-relaxed">
                    <li>Pilih salah satu rekening tujuan transfer di atas (BCA / BRI / Mandiri).</li>
                    <li>Lakukan transfer melalui ATM, Mobile Banking (BCA Mobile, Livin', BRImo), atau Internet Banking.</li>
                    <li>Pastikan nominal transfer tepat sebesar <strong class="text-amber-400 font-mono">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong> agar proses verifikasi cepat.</li>
                    <li>Simpan tangkapan layar (screenshot) atau foto struk bukti transfer yang jelas.</li>
                    <li>Pilih rekening yang Anda gunakan pada formulir di sebelah kanan lalu unggah bukti transfer tersebut.</li>
                </ol>
            </div>
        @else
            {{-- Panduan Pembayaran Tunai (Cash) --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/15 text-amber-400 text-xl font-bold">
                        💵
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-white">Petunjuk Pembayaran Tunai (Cash di Bengkel)</h2>
                        <p class="text-xs text-zinc-400">Pembayaran langsung saat Anda berada di bengkel.</p>
                    </div>
                </div>

                <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4 text-xs text-zinc-300 space-y-2 leading-relaxed">
                    <p>
                        Anda memilih metode pembayaran <strong class="text-amber-400">Tunai (Cash)</strong>. Anda tidak perlu mentransfer dana atau mengunggah bukti pembayaran secara online.
                    </p>
                    <div class="border-t border-white/10 pt-2 space-y-1.5">
                        <p class="font-semibold text-white">Langkah-langkah:</p>
                        <p>1. Datang langsung ke workshop CarTune SCA di Purwokerto.</p>
                        <p>2. Tunjukkan nomor pesanan <strong class="text-amber-400 font-mono">{{ $order->order_number }}</strong> kepada kasir atau resepsionis bengkel.</p>
                        <p>3. Lakukan pembayaran tunai sebesar <strong class="text-white">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>.</p>
                        <p>4. Staf kasir kami akan memverifikasi dan menandai pesanan Anda sebagai <strong class="text-emerald-400">Lunas</strong> di sistem.</p>
                    </div>
                </div>

                <div class="rounded-xl bg-zinc-950 p-4 border border-white/5 text-xs text-zinc-400">
                    <p class="font-semibold text-zinc-300 mb-1">Alamat Bengkel {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}:</p>
                    <p>{{ \App\Models\BusinessSetting::get('address', 'Jl. Raya Purwokerto, Banyumas, Jawa Tengah') }} (Buka: {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin - Sabtu, 08:30 - 17:00 WIB') }})</p>
                </div>
            </div>
        @endif
    </div>

    {{-- Right Column: Payment Details & Proof Upload --}}
    <div class="lg:col-span-5 space-y-6">
        {{-- Summary Card --}}
        <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-4">
            <h2 class="text-lg font-bold">Rincian Tagihan</h2>

            <div class="space-y-2 text-sm border-b border-white/10 pb-4">
                <div class="flex justify-between text-zinc-400">
                    <span>No. Pesanan</span>
                    <span class="font-mono font-semibold text-amber-400">{{ $order->order_number }}</span>
                </div>
                @if ($order->queue_number)
                    <div class="flex justify-between items-center text-zinc-400 bg-amber-500/10 border border-amber-500/20 px-3 py-1.5 rounded-lg">
                        <span class="text-xs font-semibold text-amber-300">Nomor Antrean</span>
                        <span class="font-mono text-sm font-bold text-amber-400">#{{ $order->formatted_queue_number }}</span>
                    </div>
                    @if ($order->service_date)
                        <div class="flex justify-between text-zinc-400 text-xs">
                            <span>Tanggal Layanan</span>
                            <span class="text-zinc-200 font-medium">{{ \Carbon\Carbon::parse($order->service_date)->translatedFormat('d F Y') }}</span>
                        </div>
                    @endif
                @endif
                <div class="flex justify-between text-zinc-400">
                    <span>Nama Pemesan</span>
                    <span class="text-white font-medium">{{ $order->customer_name }}</span>
                </div>
                @if ($order->customer_phone)
                    <div class="flex justify-between text-zinc-400">
                        <span>No. HP / WhatsApp</span>
                        <span class="font-mono text-zinc-200">{{ $order->customer_phone }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-zinc-400">
                    <span>Pengambilan</span>
                    <span class="text-emerald-400 font-medium">Pickup di Bengkel</span>
                </div>
                <div class="flex justify-between text-zinc-400">
                    <span>Metode Pembayaran</span>
                    <span class="text-zinc-200 font-medium">{{ $payment->method_label }}</span>
                </div>
                @if ($payment->bank_name)
                    <div class="flex justify-between text-zinc-400">
                        <span>Rekening Tujuan</span>
                        <span class="text-zinc-200 font-mono">{{ $payment->bank_name }} - {{ $payment->account_number }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-zinc-400 items-center">
                    <span>Status Pembayaran</span>
                    <span class="font-medium {{ $payment->status_badge_class }} rounded px-2 py-0.5 text-xs">
                        {{ $payment->status_label }}
                    </span>
                </div>
            </div>

            @if ($order->workshopBooking)
                <div class="rounded-xl bg-amber-500/10 border border-amber-500/20 p-3 text-xs space-y-1">
                    <div class="flex items-center justify-between text-amber-300 font-semibold">
                        <span>🗓 Jadwal Workshop Audio</span>
                        <span class="rounded bg-amber-500/20 px-1.5 py-0.2 text-[10px]">{{ ucfirst($order->workshopBooking->status) }}</span>
                    </div>
                    <p class="text-white font-medium">
                        {{ $order->workshopBooking->date_range_label }}
                    </p>
                    @if ($order->workshopBooking->vehicle_type)
                        <p class="text-zinc-300 text-[11px]">{{ $order->workshopBooking->vehicle_type }}</p>
                    @endif
                    @if ($order->workshopBooking->notes)
                        <p class="text-zinc-400 text-[11px]">{{ $order->workshopBooking->notes }}</p>
                    @endif
                </div>
            @endif

            <div class="flex items-baseline justify-between pt-1">
                <span class="text-sm font-medium text-zinc-300">Total Tagihan:</span>
                <span class="text-2xl font-extrabold text-amber-400 font-mono">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </span>
            </div>
            <p class="text-[11px] text-zinc-400 italic">
                * Pastikan nominal pembayaran sama persis dengan angka di atas.
            </p>
        </div>

        {{-- Form Upload Bukti Transfer (Khusus Transfer) --}}
        @if ($payment->isTransfer())
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-4">
                <h2 class="text-base font-bold text-zinc-200">
                    @if ($payment->isPaid())
                        Bukti Transfer Terverifikasi
                    @elseif ($payment->isWaitingVerification())
                        Bukti Transfer yang Diunggah
                    @elseif ($payment->isRejected())
                        Unggah Ulang Bukti Transfer
                    @else
                        Unggah Bukti Transfer Bank
                    @endif
                </h2>

                {{-- Preview uploaded proof --}}
                @if ($payment->proof_path)
                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs text-zinc-400">
                            <span>Pratinjau Bukti:</span>
                            @if ($payment->bank_name)
                                <span class="font-mono text-zinc-300">Ke: {{ $payment->bank_name }} ({{ $payment->account_number }})</span>
                            @endif
                        </div>
                        <div class="overflow-hidden rounded-xl border border-white/10 bg-zinc-950 p-2 text-center">
                            <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" rel="noopener noreferrer">
                                <img
                                    src="{{ asset('storage/' . $payment->proof_path) }}"
                                    alt="Bukti Transfer Pesanan {{ $order->order_number }}"
                                    class="mx-auto max-h-56 rounded object-contain hover:opacity-90 transition"
                                >
                            </a>
                            <p class="mt-2 text-[11px] text-zinc-500">Klik gambar untuk melihat ukuran penuh</p>
                        </div>
                    </div>
                @endif

                {{-- Upload Form --}}
                @if (! $payment->isPaid())
                    @if ($activeBankAccounts->isEmpty())
                        <div class="rounded-lg bg-amber-500/10 border border-amber-500/20 p-4 text-xs text-amber-300 text-center">
                            Belum dapat mengunggah bukti transfer karena belum ada rekening bank yang aktif. Silakan hubungi admin bengkel atau beralih ke metode Cash.
                        </div>
                    @else
                        <form action="{{ route('payment.proof', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            {{-- Pilih Rekening Bank Tujuan --}}
                            <div>
                                <label for="bank_account_id" class="block text-xs font-semibold uppercase text-zinc-400 mb-2">
                                    Pilih Rekening Bank Tujuan Transfer <span class="text-rose-400">*</span>
                                </label>
                                <select
                                    id="bank_account_id"
                                    name="bank_account_id"
                                    required
                                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none"
                                >
                                    <option value="">-- Pilih Rekening Tujuan --</option>
                                    @foreach ($activeBankAccounts as $account)
                                        <option
                                            value="{{ $account->id }}"
                                            {{ (old('bank_account_id', $payment->bank_account_id) == $account->id) ? 'selected' : '' }}
                                        >
                                            {{ $account->bank_name }} — {{ $account->account_number }} (a.n. {{ $account->account_name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('bank_account_id')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- File Bukti --}}
                            <div>
                                <label for="proof" class="block text-xs font-semibold uppercase text-zinc-400 mb-2">
                                    Pilih File Bukti Transfer (JPG, JPEG, PNG, WEBP — Maks. 2MB) <span class="text-rose-400">*</span>
                                </label>
                                <input
                                    type="file"
                                    id="proof"
                                    name="proof"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    class="block w-full text-xs text-zinc-300 file:mr-3 file:rounded-lg file:border-0 file:bg-amber-500 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-zinc-950 hover:file:bg-amber-400 file:cursor-pointer border border-white/10 rounded-lg p-2 bg-zinc-950/80 focus:outline-none focus:border-amber-400"
                                >
                                @error('proof')
                                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-amber-500 py-3 text-center text-sm font-bold text-zinc-950 hover:bg-amber-400 transition"
                            >
                                @if ($payment->isWaitingVerification())
                                    Perbarui Bukti Transfer
                                @elseif ($payment->isRejected())
                                    Kirim Ulang Bukti Transfer
                                @else
                                    Kirim Bukti Transfer
                                @endif
                            </button>
                        </form>
                    @endif
                @else
                    <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 p-3 text-xs text-emerald-300 text-center">
                        Pembayaran telah diverifikasi lunas. Tidak memerlukan unggahan bukti lagi.
                    </div>
                @endif
            </div>
        @else
            {{-- Info Box for Cash --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 space-y-3 text-center">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 text-2xl font-bold">
                    💵
                </span>
                <h3 class="text-sm font-bold text-white">Pembayaran Tunai di Bengkel</h3>
                <p class="text-xs text-zinc-400 leading-relaxed">
                    Tidak perlu mengunggah bukti pembayaran. Tunjukkan nomor pesanan <strong class="text-amber-400">{{ $order->order_number }}</strong> ke kasir CarTune SCA Purwokerto saat Anda melakukan pembayaran.
                </p>
                @if ($payment->isPaid())
                    <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 p-3 text-xs text-emerald-300">
                        Pembayaran tunai telah diterima dan dikonfirmasi lunas oleh staf bengkel.
                    </div>
                @else
                    <div class="rounded-lg bg-amber-500/10 border border-amber-500/20 p-3 text-xs text-amber-300">
                        Status saat ini: <strong>Menunggu Pembayaran Tunai</strong>
                    </div>
                @endif
            </div>
        @endif

        <div class="pt-2">
            <a
                href="{{ route('orders.show', $order) }}"
                class="block w-full rounded-lg border border-white/10 py-2 text-center text-xs text-zinc-300 hover:bg-white/5 transition"
            >
                &larr; Lihat Rincian Lengkap Pesanan
            </a>
        </div>
    </div>
</div>
@endsection
