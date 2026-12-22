@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', 'Pembayaran Pesanan #' . $order->order_number)

@section('content')
@include('partials.light-surface')
<div class="ct-light">
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <nav class="mb-2 text-xs text-[#8E8E86]">
            <a href="{{ route('orders.index') }}" class="hover:text-[#556614]">&larr; Riwayat Pesanan</a>
            /
            <a href="{{ route('orders.show', $order) }}" class="hover:text-[#556614]">{{ $order->order_number }}</a>
            / Pembayaran
        </nav>
        <h1 class="text-2xl font-bold sm:text-3xl">Pembayaran Pesanan</h1>
        <p class="mt-1 text-xs text-[#66665E]">Selesaikan pembayaran untuk memproses pesanan #{{ $order->order_number }}</p>
    </div>
    <div class="flex items-center gap-2">
        <span class="rounded-full px-3 py-1 text-xs font-semibold border border-[#E6E7DF] bg-white text-[#3A3D33]">
            Metode: <strong class="text-[#141414]">{{ $payment->method_label }}</strong>
        </span>
        <span class="rounded-full px-3.5 py-1 text-xs font-semibold border {{ $payment->status_badge_class }}">
            Status: {{ $payment->status_label }}
        </span>
    </div>
</div>

{{-- Banner Lokasi Pengerjaan Bengkel (Nama & Kontak Customer) --}}
<div class="mb-6 rounded-2xl border border-[#E6E7DF] bg-gradient-to-r from-white via-white to-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-start sm:items-center gap-3.5">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#F6FBE3] text-[#556614] text-2xl font-bold border border-[#D5E59A]">
            📍
        </div>
        <div>
            <span class="text-xs uppercase tracking-wider text-[#556614] font-semibold block">Pengerjaan Layanan di Bengkel SCA Audio</span>
            <div class="flex flex-wrap items-center gap-2 mt-0.5 text-sm">
                <span class="font-bold text-[#141414]">{{ $order->customer_name }}</span>
                @if ($order->customer_phone)
                    <span class="text-[#66665E] font-mono">({{ $order->customer_phone }})</span>
                @endif
                @if ($order->queue_number)
                    <span class="rounded bg-[#EEF6D0] border border-[#D5E59A] px-2 py-0.5 text-[11px] font-bold font-mono text-[#556614]">
                        Antrean #{{ $order->formatted_queue_number }}
                    </span>
                @endif
                <span class="rounded bg-emerald-500/15 border border-emerald-500/30 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">
                    Workshop SCA Audio
                </span>
            </div>
        </div>
    </div>
    <div class="text-xs text-[#3A3D33] sm:text-right max-w-sm">
        <p>Lokasi: <strong class="text-[#141414]">SCA Audio Purwokerto</strong></p>
        <p class="text-[11px] text-[#66665E] mt-0.5">Saat kedatangan di bengkel, cukup sebutkan <strong>Nama</strong> atau <strong>Nomor WhatsApp</strong> Anda.</p>
    </div>
</div>

{{-- Status Notification Alerts --}}
@if ($payment->isPaid())
    <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-5 text-emerald-700">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-600 font-bold">✓</span>
            <div>
                <h2 class="text-base font-bold text-[#141414]">Pembayaran Telah Dikonfirmasi Lunas</h2>
                <p class="text-xs text-emerald-700 mt-0.5">
                    Pembayaran sebesar <strong class="text-[#141414]">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong> telah diverifikasi pada {{ $payment->verified_at ? $payment->verified_at->format('d/m/Y H:i') : '-' }} WIB.
                </p>
            </div>
        </div>
    </div>
@elseif ($payment->isWaitingVerification())
    <div class="mb-6 rounded-2xl border border-sky-500/30 bg-sky-500/10 p-5 text-sky-700">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-500/20 text-sky-600 font-bold">⏳</span>
            <div>
                <h2 class="text-base font-bold text-[#141414]">Menunggu Verifikasi Admin</h2>
                <p class="text-xs text-sky-700 mt-0.5">
                    Bukti transfer Anda telah berhasil dikirim pada {{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }} WIB. Tim kasir/admin CarTune SCA sedang meninjau mutasi rekening.
                </p>
            </div>
        </div>
    </div>
@elseif ($payment->isRejected())
    <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5 text-rose-700">
        <div class="flex items-start gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-500/20 text-rose-600 font-bold">✕</span>
            <div>
                <h2 class="text-base font-bold text-[#141414]">Bukti Transfer Ditolak</h2>
                <p class="text-xs text-rose-700 mt-1 font-medium">
                    Alasan Penolakan: <span class="text-[#141414] font-semibold underline decoration-rose-500">{{ $payment->rejection_reason }}</span>
                </p>
                <p class="text-xs text-rose-700 mt-2">
                    Silakan pastikan nominal dan kejelasan bukti transfer, lalu unggah ulang bukti pembayaran yang benar pada formulir di bawah.
                </p>
            </div>
        </div>
    </div>
@elseif ($payment->isCash())
    <div class="mb-6 rounded-2xl border border-[#D5E59A] bg-[#F6FBE3] p-5 text-[#556614]">
        <div class="flex items-center gap-3">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF6D0] text-[#556614] font-bold">💵</span>
            <div>
                <h2 class="text-base font-bold text-[#141414]">Menunggu Pembayaran Tunai (Cash) di Bengkel</h2>
                <p class="text-xs text-[#556614] mt-0.5">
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
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold uppercase text-[#66665E]">Ganti Metode Pembayaran</h3>
                    <span class="text-[11px] text-[#8E8E86]">Pilih metode yang Anda inginkan</span>
                </div>
                <form action="{{ route('payment.method', $order) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        name="payment_method"
                        value="transfer"
                        class="rounded-xl border p-3 text-left transition flex items-center justify-between {{ $payment->isTransfer() ? 'border-[#9BB824] bg-[#F6FBE3] text-[#556614]' : 'border-[#E6E7DF] bg-[#F7F7F2] text-[#66665E] hover:border-[#D8DACD] hover:text-[#141414]' }}"
                    >
                        <div>
                            <div class="text-xs font-bold">Transfer Bank</div>
                            <div class="text-[11px] text-[#8E8E86]">BCA, BRI, Mandiri</div>
                        </div>
                        @if ($payment->isTransfer())
                            <span class="text-[#556614] text-xs font-bold">✓ Aktif</span>
                        @endif
                    </button>

                    <button
                        type="submit"
                        name="payment_method"
                        value="cash"
                        class="rounded-xl border p-3 text-left transition flex items-center justify-between {{ $payment->isCash() ? 'border-[#9BB824] bg-[#F6FBE3] text-[#556614]' : 'border-[#E6E7DF] bg-[#F7F7F2] text-[#66665E] hover:border-[#D8DACD] hover:text-[#141414]' }}"
                    >
                        <div>
                            <div class="text-xs font-bold">Tunai (Cash)</div>
                            <div class="text-[11px] text-[#8E8E86]">Bayar di kasir bengkel</div>
                        </div>
                        @if ($payment->isCash())
                            <span class="text-[#556614] text-xs font-bold">✓ Aktif</span>
                        @endif
                    </button>
                </form>
            </div>
        @endif

        @if ($payment->isTransfer())
            {{-- Daftar Rekening Bank Aktif --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-bold text-[#141414]">Daftar Rekening Bank CarTune SCA</h2>
                        <p class="text-xs text-[#66665E] mt-0.5">Silakan lakukan transfer ke salah satu rekening resmi di bawah ini:</p>
                    </div>
                    <span class="rounded-full bg-[#F6FBE3] border border-[#D5E59A] px-2.5 py-0.5 text-[11px] font-semibold text-[#556614]">
                        Transfer Bank
                    </span>
                </div>

                @if ($activeBankAccounts->isEmpty())
                    <div class="rounded-xl border border-[#D5E59A] bg-[#F6FBE3] p-6 text-center text-[#556614] space-y-2">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#EEF6D0] text-[#556614] text-sm font-bold">!</span>
                        <h3 class="text-sm font-bold text-[#141414]">Rekening bank belum tersedia.</h3>
                        <p class="text-xs text-[#556614]">
                            Saat ini belum ada rekening bank aktif yang dapat digunakan. Silakan hubungi admin bengkel atau ganti metode ke pembayaran Tunai (Cash).
                        </p>
                    </div>
                @else
                    <div class="grid gap-3">
                        @foreach ($activeBankAccounts as $account)
                            <div class="rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] p-4 transition hover:border-[#D8DACD]">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span class="rounded bg-[#EEF6D0] border border-[#D5E59A] px-2 py-0.5 text-xs font-bold text-[#556614]">
                                                {{ $account->bank_name }}
                                            </span>
                                            <span class="text-xs text-[#66665E]">a.n. <strong class="text-[#24271D]">{{ $account->account_name }}</strong></span>
                                        </div>
                                        <div class="font-mono text-lg font-extrabold text-[#141414] tracking-wider pt-1">
                                            {{ $account->account_number }}
                                        </div>
                                    </div>
                                    <span class="text-[11px] text-emerald-600 font-medium bg-emerald-500/10 border border-emerald-500/20 rounded px-2 py-0.5">
                                        Aktif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Petunjuk Transfer Bank --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-3">
                <h3 class="text-sm font-bold text-[#24271D] flex items-center gap-2">
                    <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#D2FF28] text-xs font-bold text-zinc-950">i</span>
                    Petunjuk Pembayaran Transfer Bank
                </h3>
                <ol class="list-decimal list-inside space-y-2 text-xs text-[#66665E] leading-relaxed">
                    <li>Pilih salah satu rekening tujuan transfer di atas (BCA / BRI / Mandiri).</li>
                    <li>Lakukan transfer melalui ATM, Mobile Banking (BCA Mobile, Livin', BRImo), atau Internet Banking.</li>
                    <li>Pastikan nominal transfer tepat sebesar <strong class="text-[#556614] font-mono">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong> agar proses verifikasi cepat.</li>
                    <li>Simpan tangkapan layar (screenshot) atau foto struk bukti transfer yang jelas.</li>
                    <li>Pilih rekening yang Anda gunakan pada formulir di sebelah kanan lalu unggah bukti transfer tersebut.</li>
                </ol>
            </div>
        @else
            {{-- Panduan Pembayaran Tunai (Cash) --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#EEF6D0] text-[#556614] text-xl font-bold">
                        💵
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-[#141414]">Petunjuk Pembayaran Tunai (Cash di Bengkel)</h2>
                        <p class="text-xs text-[#66665E]">Pembayaran langsung saat Anda berada di bengkel.</p>
                    </div>
                </div>

                <div class="rounded-xl border border-[#D5E59A] bg-[#F6FBE3] p-4 text-xs text-[#3A3D33] space-y-2 leading-relaxed">
                    <p>
                        Anda memilih metode pembayaran <strong class="text-[#556614]">Tunai (Cash)</strong>. Anda tidak perlu mentransfer dana atau mengunggah bukti pembayaran secara online.
                    </p>
                    <div class="border-t border-[#E6E7DF] pt-2 space-y-1.5">
                        <p class="font-semibold text-[#141414]">Langkah-langkah:</p>
                        <p>1. Datang langsung ke workshop CarTune SCA di Purwokerto.</p>
                        <p>2. Tunjukkan nomor pesanan <strong class="text-[#556614] font-mono">{{ $order->order_number }}</strong> kepada kasir atau resepsionis bengkel.</p>
                        <p>3. Lakukan pembayaran tunai sebesar <strong class="text-[#141414]">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong>.</p>
                        <p>4. Staf kasir kami akan memverifikasi dan menandai pesanan Anda sebagai <strong class="text-emerald-600">Lunas</strong> di sistem.</p>
                    </div>
                </div>

                <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#EEEFE8] text-xs text-[#66665E]">
                    <p class="font-semibold text-[#3A3D33] mb-1">Alamat Bengkel {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}:</p>
                    <p>{{ \App\Models\BusinessSetting::get('address', 'Jl. Raya Purwokerto, Banyumas, Jawa Tengah') }} (Buka: {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin - Sabtu, 08:30 - 17:00 WIB') }})</p>
                </div>
            </div>
        @endif
    </div>

    {{-- Right Column: Payment Details & Proof Upload --}}
    <div class="lg:col-span-5 space-y-6">
        {{-- Summary Card --}}
        <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4">
            <h2 class="text-lg font-bold">Rincian Tagihan</h2>

            <div class="space-y-2 text-sm border-b border-[#E6E7DF] pb-4">
                <div class="flex justify-between text-[#66665E]">
                    <span>No. Pesanan</span>
                    <span class="font-mono font-semibold text-[#556614]">{{ $order->order_number }}</span>
                </div>
                @if ($order->queue_number)
                    <div class="flex justify-between items-center text-[#66665E] bg-[#F6FBE3] border border-[#D5E59A] px-3 py-1.5 rounded-lg">
                        <span class="text-xs font-semibold text-[#556614]">Nomor Antrean</span>
                        <span class="font-mono text-sm font-bold text-[#556614]">#{{ $order->formatted_queue_number }}</span>
                    </div>
                    @if ($order->service_date)
                        <div class="flex justify-between text-[#66665E] text-xs">
                            <span>Tanggal Layanan</span>
                            <span class="text-[#24271D] font-medium">{{ \Carbon\Carbon::parse($order->service_date)->translatedFormat('d F Y') }}</span>
                        </div>
                    @endif
                @endif
                <div class="flex justify-between text-[#66665E]">
                    <span>Nama Pemesan</span>
                    <span class="text-[#141414] font-medium">{{ $order->customer_name }}</span>
                </div>
                @if ($order->customer_phone)
                    <div class="flex justify-between text-[#66665E]">
                        <span>No. HP / WhatsApp</span>
                        <span class="font-mono text-[#24271D]">{{ $order->customer_phone }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-[#66665E]">
                    <span>Pengambilan</span>
                    <span class="text-emerald-600 font-medium">Pickup di Bengkel</span>
                </div>
                <div class="flex justify-between text-[#66665E]">
                    <span>Metode Pembayaran</span>
                    <span class="text-[#24271D] font-medium">{{ $payment->method_label }}</span>
                </div>
                @if ($payment->bank_name)
                    <div class="flex justify-between text-[#66665E]">
                        <span>Rekening Tujuan</span>
                        <span class="text-[#24271D] font-mono">{{ $payment->bank_name }} - {{ $payment->account_number }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-[#66665E] items-center">
                    <span>Status Pembayaran</span>
                    <span class="font-medium {{ $payment->status_badge_class }} rounded px-2 py-0.5 text-xs">
                        {{ $payment->status_label }}
                    </span>
                </div>
            </div>

            @if ($order->workshopBooking)
                <div class="rounded-xl bg-[#F6FBE3] border border-[#D5E59A] p-3 text-xs space-y-1">
                    <div class="flex items-center justify-between text-[#556614] font-semibold">
                        <span>🗓 Jadwal Workshop Audio</span>
                        <span class="rounded bg-[#EEF6D0] px-1.5 py-0.2 text-[10px]">{{ ucfirst($order->workshopBooking->status) }}</span>
                    </div>
                    <p class="text-[#141414] font-medium">
                        {{ $order->workshopBooking->date_range_label }}
                    </p>
                    @if ($order->workshopBooking->vehicle_type)
                        <p class="text-[#3A3D33] text-[11px]">{{ $order->workshopBooking->vehicle_type }}</p>
                    @endif
                    @if ($order->workshopBooking->notes)
                        <p class="text-[#66665E] text-[11px]">{{ $order->workshopBooking->notes }}</p>
                    @endif
                </div>
            @endif

            <div class="flex items-baseline justify-between pt-1">
                <span class="text-sm font-medium text-[#3A3D33]">Total Tagihan:</span>
                <span class="text-2xl font-extrabold text-[#556614] font-mono">
                    Rp {{ number_format($payment->amount, 0, ',', '.') }}
                </span>
            </div>
            <p class="text-[11px] text-[#66665E] italic">
                * Pastikan nominal pembayaran sama persis dengan angka di atas.
            </p>
        </div>

        {{-- Form Upload Bukti Transfer (Khusus Transfer) --}}
        @if ($payment->isTransfer())
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4">
                <h2 class="text-base font-bold text-[#24271D]">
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
                        <div class="flex items-center justify-between text-xs text-[#66665E]">
                            <span>Pratinjau Bukti:</span>
                            @if ($payment->bank_name)
                                <span class="font-mono text-[#3A3D33]">Ke: {{ $payment->bank_name }} ({{ $payment->account_number }})</span>
                            @endif
                        </div>
                        <div class="overflow-hidden rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] p-2 text-center">
                            <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank" rel="noopener noreferrer">
                                <img
                                    src="{{ asset('storage/' . $payment->proof_path) }}"
                                    alt="Bukti Transfer Pesanan {{ $order->order_number }}"
                                    class="mx-auto max-h-56 rounded object-contain hover:opacity-90 transition"
                                >
                            </a>
                            <p class="mt-2 text-[11px] text-[#8E8E86]">Klik gambar untuk melihat ukuran penuh</p>
                        </div>
                    </div>
                @endif

                {{-- Upload Form --}}
                @if (! $payment->isPaid())
                    @if ($activeBankAccounts->isEmpty())
                        <div class="rounded-lg bg-[#F6FBE3] border border-[#D5E59A] p-4 text-xs text-[#556614] text-center">
                            Belum dapat mengunggah bukti transfer karena belum ada rekening bank yang aktif. Silakan hubungi admin bengkel atau beralih ke metode Cash.
                        </div>
                    @else
                        <form action="{{ route('payment.proof', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            {{-- Pilih Rekening Bank Tujuan --}}
                            <div>
                                <label for="bank_account_id" class="block text-xs font-semibold uppercase text-[#66665E] mb-2">
                                    Pilih Rekening Bank Tujuan Transfer <span class="text-rose-600">*</span>
                                </label>
                                <select
                                    id="bank_account_id"
                                    name="bank_account_id"
                                    required
                                    class="w-full rounded-lg border border-[#E6E7DF] bg-[#F7F7F2] p-2.5 text-xs text-[#24271D] focus:border-[#9BB824] focus:outline-none"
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
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- File Bukti --}}
                            <div>
                                <label for="proof" class="block text-xs font-semibold uppercase text-[#66665E] mb-2">
                                    Pilih File Bukti Transfer (JPG, JPEG, PNG, WEBP — Maks. 2MB) <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="file"
                                    id="proof"
                                    name="proof"
                                    accept="image/jpeg,image/png,image/webp"
                                    required
                                    class="block w-full text-xs text-[#3A3D33] file:mr-3 file:rounded-lg file:border-0 file:bg-[#D2FF28] file:px-4 file:py-2 file:text-xs file:font-semibold file:text-zinc-950 hover:file:bg-[#C4F01A] file:cursor-pointer border border-[#E6E7DF] rounded-lg p-2 bg-[#F7F7F2] focus:outline-none focus:border-[#9BB824]"
                                >
                                @error('proof')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full rounded-xl bg-[#D2FF28] py-3 text-center text-sm font-bold text-zinc-950 hover:bg-[#C4F01A] transition"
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
                    <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 p-3 text-xs text-emerald-700 text-center">
                        Pembayaran telah diverifikasi lunas. Tidak memerlukan unggahan bukti lagi.
                    </div>
                @endif
            </div>
        @else
            {{-- Info Box for Cash --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-3 text-center">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#EEF6D0] text-[#556614] text-2xl font-bold">
                    💵
                </span>
                <h3 class="text-sm font-bold text-[#141414]">Pembayaran Tunai di Bengkel</h3>
                <p class="text-xs text-[#66665E] leading-relaxed">
                    Tidak perlu mengunggah bukti pembayaran. Tunjukkan nomor pesanan <strong class="text-[#556614]">{{ $order->order_number }}</strong> ke kasir CarTune SCA Purwokerto saat Anda melakukan pembayaran.
                </p>
                @if ($payment->isPaid())
                    <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 p-3 text-xs text-emerald-700">
                        Pembayaran tunai telah diterima dan dikonfirmasi lunas oleh staf bengkel.
                    </div>
                @else
                    <div class="rounded-lg bg-[#F6FBE3] border border-[#D5E59A] p-3 text-xs text-[#556614]">
                        Status saat ini: <strong>Menunggu Pembayaran Tunai</strong>
                    </div>
                @endif
            </div>
        @endif

        <div class="pt-2">
            <a
                href="{{ route('orders.show', $order) }}"
                class="block w-full rounded-lg border border-[#E6E7DF] py-2 text-center text-xs text-[#3A3D33] hover:bg-[#F4F5ED] transition"
            >
                &larr; Lihat Rincian Lengkap Pesanan
            </a>
        </div>
    </div>
</div>
</div>
@endsection
