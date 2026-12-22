@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', 'Rincian Pesanan #'.$order->order_number.' — CarTune SCA')

@section('content')
@include('partials.light-surface')
<div class="ct-light">
<div class="mb-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <nav class="mb-2 text-xs text-[#8E8E86]">
                <a href="{{ route('orders.index') }}" class="hover:text-[#556614]">&larr; Riwayat Pesanan</a> / <span class="break-all">{{ $order->order_number }}</span>
            </nav>
            <h1 class="text-xl sm:text-3xl font-bold break-all">Pesanan #{{ $order->order_number }}</h1>
            <p class="mt-1 text-xs text-[#66665E]">Dibuat pada {{ $order->created_at->format('d F Y, H:i') }} WIB</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            @if ($order->isCustom())
                <span class="rounded-full px-3 py-1 text-xs font-semibold bg-purple-500/15 text-purple-700 border border-purple-500/30">
                    Tipe: Custom Request
                </span>
            @endif
            @if ($order->payment && $order->payment->isPaid())
                <a href="{{ route('orders.document', $order) }}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-[#141414] px-3.5 py-1.5 text-xs font-bold text-[#D2FF28] hover:bg-black shadow-md shadow-black/10 transition inline-flex items-center gap-1.5">
                    <span>📄</span> Download Nota &amp; Tiket PDF
                </a>
            @endif
            <span class="rounded-full px-3.5 py-1 text-xs font-semibold border {{ $order->status_badge_class }}">
                Status: {{ $order->status_label }}
            </span>
        </div>
    </div>

    {{-- Banner Nomor Antrean Harian --}}
    @if ($order->queue_number)
        <div class="rounded-2xl border border-[#C9DD7A] bg-gradient-to-r from-[#EEF6D0] via-[#F6FBE3] to-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-[#EEF6D0] text-[#556614] text-3xl font-bold border border-[#D5E59A]">
                    🎫
                </div>
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-[#556614] block">Nomor Antrean Workshop</span>
                    <div class="text-3xl sm:text-4xl font-extrabold font-mono text-[#141414] tracking-wide mt-0.5">
                        #{{ $order->formatted_queue_number }}
                    </div>
                    <p class="text-xs text-[#66665E] mt-1">
                        Tanggal Layanan: <strong class="text-[#24271D]">{{ \Carbon\Carbon::parse($order->service_date ?: $order->workshopBooking?->booking_date)->translatedFormat('l, d F Y') }}</strong>
                    </p>
                </div>
            </div>
            <div class="text-xs text-[#66665E] sm:text-right max-w-xs">
                <span class="inline-block rounded-full bg-[#EEF6D0] border border-[#D5E59A] px-3 py-1 font-semibold text-[#556614] text-[11px]">
                    Antrean Harian Bengkel
                </span>
                <p class="mt-1 text-[11px] text-[#66665E] leading-relaxed">
                    Tunjukkan nomor antrean ini kepada teknisi/kasir saat tiba di workshop SCA Audio Purwokerto.
                </p>
            </div>
        </div>
    @endif

    {{-- Ringkasan Identitas Pengambilan Pesanan --}}
    <div class="rounded-2xl border border-[#E6E7DF] bg-gradient-to-r from-white via-white to-white p-4 sm:p-5">
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-xs">
            <div>
                <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">Nomor Pesanan</span>
                <span class="font-mono text-sm sm:text-base font-bold text-[#556614] block mt-0.5 break-all">{{ $order->order_number }}</span>
            </div>
            <div>
                <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">Nomor Antrean</span>
                <span class="font-mono text-sm sm:text-base font-bold text-[#556614] block mt-0.5">
                    {{ $order->queue_number ? '#'.$order->formatted_queue_number : '-' }}
                </span>
            </div>
            <div>
                <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">Nama Pemesan</span>
                <span class="text-sm sm:text-base font-semibold text-[#141414] block mt-0.5">{{ $order->customer_name }}</span>
            </div>
            <div>
                <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">No. HP / WhatsApp</span>
                <span class="font-mono text-sm sm:text-base font-semibold text-[#24271D] block mt-0.5">{{ $order->customer_phone ?: '-' }}</span>
            </div>
            <div>
                <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">Status Pembayaran</span>
                <span class="text-sm sm:text-base font-semibold text-emerald-600 block mt-0.5">
                    {{ $order->payment ? $order->payment->status_label : ($order->isProductOrder() ? 'Bayar di Bengkel' : '-') }}
                </span>
            </div>
        </div>
        <div class="mt-3 pt-3 border-t border-[#EEEFE8] flex flex-col sm:flex-row sm:items-center justify-between text-xs text-[#66665E] gap-2">
            <div>
                📍 {{ $order->isProductOrder() ? 'Lokasi Pengambilan' : 'Lokasi Workshop' }}: <strong class="text-[#24271D]">{{ $order->workshop?->name ?? 'SCA Audio Purwokerto' }}</strong>
            </div>
            <div class="text-[11px] text-[#8E8E86]">
                Cukup sebutkan <strong>Nama</strong> atau <strong>Nomor WhatsApp</strong> Anda kepada staf bengkel saat {{ $order->isProductOrder() ? 'mengambil barang' : 'kedatangan pengerjaan layanan' }}.
            </div>
        </div>
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    {{-- Kolom Kiri: Rincian Pesanan (Custom Request atau Item Layanan) --}}
    <div class="lg:col-span-2 space-y-6">
        @if ($order->isCustom())
            {{-- CARD KHUSUS CUSTOM REQUEST --}}
            <div class="rounded-2xl border border-purple-500/30 bg-white p-5 sm:p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6E7DF] pb-4">
                    <div>
                        <div class="inline-flex items-center gap-1.5 rounded-full bg-purple-500/10 border border-purple-500/30 px-2.5 py-0.5 text-xs font-semibold text-purple-700 mb-1">
                            <span>✨</span> Spesifikasi Modifikasi Custom
                        </div>
                        <h2 class="text-lg font-bold text-[#141414]">
                            {{ $order->customDetail?->custom_type_label ?? 'Custom Request' }}
                        </h2>
                    </div>
                    <span class="self-start sm:self-auto rounded-full px-3 py-1 text-xs font-semibold border {{ $order->status_badge_class }}">
                        {{ $order->status_label }}
                    </span>
                </div>

                {{-- Detail Kendaraan & Kategori --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#EEEFE8] space-y-2">
                        <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">Data Kendaraan</span>
                        <div class="text-sm font-bold text-[#141414]">
                            🚗 {{ $order->customDetail?->vehicle_full_title }}
                        </div>
                        <div class="text-[#66665E]">
                            Jenis Kendaraan: <strong class="text-[#24271D]">{{ $order->customDetail?->vehicle_type_label }}</strong>
                        </div>
                        @if ($order->customDetail?->vehicle_year)
                            <div class="text-[#66665E]">
                                Tahun Pembuatan: <strong class="text-[#24271D]">{{ $order->customDetail->vehicle_year }}</strong>
                            </div>
                        @endif
                    </div>

                    <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#EEEFE8] space-y-2">
                        <span class="text-[#8E8E86] block uppercase tracking-wider text-[10px] font-semibold">Kategori &amp; Perkiraan Anggaran</span>
                        <div class="text-sm font-bold text-[#556614]">
                            🛠️ {{ $order->customDetail?->custom_type_label }}
                        </div>
                        <div class="text-[#66665E]">
                            Estimasi Budget: <strong class="text-[#24271D]">{{ $order->customDetail?->budget_range_label }}</strong>
                        </div>
                        <p class="text-[11px] text-[#8E8E86] italic">
                            *Budget merupakan perkiraan acuan, bukan tagihan final.
                        </p>
                    </div>
                </div>

                {{-- Deskripsi Permintaan --}}
                <div class="space-y-2">
                    <span class="text-[#66665E] block uppercase tracking-wider text-[11px] font-semibold">Deskripsi Kebutuhan &amp; Konsep Ide:</span>
                    <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#EEEFE8] text-xs text-[#24271D] whitespace-pre-line leading-relaxed">
                        {{ $order->customDetail?->description }}
                    </div>
                </div>

                @if ($estimate = $order->customDetail?->box_estimate)
                    @include('custom-requests.box-result', ['estimate' => $estimate])
                @endif

                @if ($installEstimate = $order->customDetail?->install_estimate)
                    @include('custom-requests.install-result', ['estimate' => $installEstimate])
                @endif

                {{-- Galeri Foto Referensi --}}
                @if ($order->customDetail && $order->customDetail->images->isNotEmpty())
                    <div class="space-y-2.5 pt-2 border-t border-[#EEEFE8]">
                        <span class="text-[#66665E] block uppercase tracking-wider text-[11px] font-semibold">Foto Kendaraan &amp; Referensi Desain ({{ $order->customDetail->images->count() }}):</span>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                            @foreach ($order->customDetail->images as $img)
                                <a href="{{ $img->image_url }}" target="_blank" rel="noopener noreferrer" class="group relative rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] overflow-hidden aspect-square block hover:border-[#9BB824] transition" title="Klik untuk membuka ukuran penuh">
                                    <img src="{{ $img->image_url }}" alt="{{ $img->original_name ?? 'Foto Referensi' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-center justify-center text-white text-xs font-semibold">
                                        <span>🔍 Buka Foto</span>
                                    </div>
                                    @if ($img->original_name)
                                        <div class="absolute bottom-0 inset-x-0 bg-black/80 px-2 py-1 text-[9px] text-zinc-300 truncate">
                                            {{ $img->original_name }}
                                        </div>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @else
            {{-- Daftar Item Pesanan Layanan Standar --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-4 sm:p-6">
                <h2 class="text-base sm:text-lg font-bold mb-4">Item yang Dipesan</h2>

                {{-- Desktop / Tablet Table --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-[#E6E7DF] text-xs uppercase text-[#66665E]">
                            <tr>
                                <th class="pb-3">Item</th>
                                <th class="pb-3">Tipe</th>
                                <th class="pb-3">Harga</th>
                                <th class="pb-3">Jumlah</th>
                                <th class="pb-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EEEFE8]">
                            @foreach ($order->items as $item)
                                <tr>
                                    <td class="py-3.5 font-medium">
                                        {{ $item->item_name }}
                                    </td>
                                    <td class="py-3.5">
                                        <span class="rounded px-2 py-0.5 text-xs font-semibold {{ $item->isProduct() ? 'bg-sky-500/15 text-sky-600' : 'bg-emerald-500/15 text-emerald-600' }}">
                                            {{ $item->isProduct() ? 'Produk' : 'Layanan' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 whitespace-nowrap text-[#66665E]">
                                        Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5">
                                        {{ $item->quantity }}
                                    </td>
                                    <td class="py-3.5 text-right font-semibold whitespace-nowrap">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Stacked Cards --}}
                <div class="block sm:hidden space-y-3">
                    @foreach ($order->items as $item)
                        <div class="rounded-lg bg-[#F7F7F2] p-3.5 border border-[#EEEFE8] space-y-2 text-xs">
                            <div class="flex items-start justify-between gap-2">
                                <span class="font-medium text-[#141414] block">{{ $item->item_name }}</span>
                                <span class="rounded px-2 py-0.5 text-[10px] font-semibold shrink-0 {{ $item->isProduct() ? 'bg-sky-500/15 text-sky-600' : 'bg-emerald-500/15 text-emerald-600' }}">
                                    {{ $item->isProduct() ? 'Produk' : 'Layanan' }}
                                </span>
                            </div>
                            <div class="flex justify-between text-[#66665E] pt-1 border-t border-[#EEEFE8]">
                                <span>Harga &times; Qty:</span>
                                <span>Rp {{ number_format($item->price, 0, ',', '.') }} &times; {{ $item->quantity }}</span>
                            </div>
                            <div class="flex justify-between font-bold pt-1 border-t border-[#EEEFE8]">
                                <span class="text-[#3A3D33]">Subtotal:</span>
                                <span class="text-[#556614]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if ($order->isProductOrder())
        {{-- Lokasi Pengambilan Barang (Inventory) --}}
        <div class="rounded-2xl border border-[#D5E59A] bg-white p-4 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#E6E7DF] pb-3">
                <h2 class="text-base font-bold text-[#141414] flex items-center gap-2">
                    <span>📍</span> Ambil Barang di Bengkel
                </h2>
                <span class="rounded bg-sky-500/15 border border-sky-500/30 px-2.5 py-0.5 text-xs font-semibold text-sky-700">
                    Tanpa Pengiriman
                </span>
            </div>
            <div class="rounded-xl border border-[#EEEFE8] bg-[#F7F7F2] p-3.5 space-y-1.5 text-xs">
                <p class="text-sm font-semibold text-[#556614]">{{ $order->workshop?->name ?? '-' }}</p>
                <p class="text-[#3A3D33] leading-relaxed">📍 <strong>Alamat:</strong> {{ $order->workshop?->address ?? '-' }}</p>
                @if ($order->workshop?->opening_hours)
                    <p class="text-[#66665E]">🕒 <strong>Jam Buka:</strong> {{ $order->workshop->opening_hours }}</p>
                @endif
                @if ($order->workshop?->phone)
                    <p class="text-[#66665E]">📞 {{ $order->workshop->phone }}</p>
                @endif
                <p class="text-[#66665E] text-[11px] pt-1">
                    Datang ke bengkel setelah status pesanan menjadi <strong>Siap Diambil</strong>. Pembayaran dilakukan di bengkel saat pengambilan.
                </p>
            </div>
        </div>
        @else
        {{-- Informasi Lokasi Workshop SCA Audio Purwokerto --}}
        <div class="rounded-2xl border border-[#D5E59A] bg-white p-4 sm:p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-[#E6E7DF] pb-3">
                <h2 class="text-base font-bold text-[#141414] flex items-center gap-2">
                    <span>📍</span> Lokasi Pengerjaan Bengkel
                </h2>
                <span class="rounded bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                    Workshop SCA Audio
                </span>
            </div>

            <div class="grid gap-3 sm:grid-cols-2 text-xs">
                <div>
                    <span class="text-[#8E8E86] block">Pemesan / Kontak WhatsApp:</span>
                    <strong class="text-[#24271D] text-sm block mt-0.5">
                        {{ $order->customer_name }}
                        @if ($order->customer_phone)
                            <span class="text-xs text-[#66665E] font-normal">({{ $order->customer_phone }})</span>
                        @endif
                    </strong>
                </div>
                <div>
                    <span class="text-[#8E8E86] block">Lokasi Workshop:</span>
                    <strong class="text-[#556614] text-sm block mt-0.5">{{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} — {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</strong>
                </div>
            </div>

            <div class="rounded-xl border border-[#EEEFE8] bg-[#F7F7F2] p-3.5 space-y-1.5 text-xs">
                <p class="text-[#3A3D33] leading-relaxed">
                    📍 <strong>Alamat:</strong> {{ \App\Models\BusinessSetting::get('shop_address', 'Jl. Moch. Besar No. 12, Kutasari, Purwokerto, Jawa Tengah') }}
                </p>
                <p class="text-[#66665E]">
                    🕒 <strong>Jam Buka:</strong> {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB') }}
                    @if($wa = \App\Models\BusinessSetting::get('whatsapp_number'))
                        &bull; WhatsApp: <strong class="text-emerald-600">{{ $wa }}</strong>
                    @endif
                </p>
                <p class="text-[#66665E] text-[11px] pt-1">
                    Silakan datang langsung ke workshop sesuai jam operasional setelah status pembayaran terkonfirmasi.
                </p>
            </div>

            {{-- Backward compatibility: Historical shipping address for legacy orders --}}
            @if ($order->shipping_address)
                <div class="border-t border-[#E6E7DF] pt-3 text-xs text-[#66665E] space-y-1">
                    <span class="text-[11px] uppercase font-semibold text-[#8E8E86] block">Data Alamat Historis (Order Lama):</span>
                    <p>{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code ? '('.$order->shipping_postal_code.')' : '' }}</p>
                </div>
            @endif
        </div>
        @endif

        {{-- Phase 5: Jadwal Workshop Booking --}}
        @if ($order->workshopBooking)
            <div class="rounded-2xl border border-[#D5E59A] bg-white p-4 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-[#E6E7DF] pb-3">
                    <div>
                        <h2 class="text-base font-bold text-[#141414] flex items-center gap-2">
                            <span>🗓</span> Jadwal Pengerjaan Workshop Audio
                        </h2>
                        <span class="text-xs text-[#66665E] mt-0.5 block">{{ $order->workshopBooking->service_name ?: 'Layanan Bengkel Audio' }}</span>
                    </div>
                    <span class="self-start sm:self-auto rounded bg-[#EEF6D0] border border-[#D5E59A] px-2.5 py-0.5 text-xs font-semibold text-[#556614]">
                        {{ ucfirst($order->workshopBooking->status) }}
                    </span>
                </div>
                <div class="grid gap-3 sm:grid-cols-3 text-xs">
                    <div>
                        <span class="text-[#66665E] block">Nomor Antrean:</span>
                        <strong class="text-[#556614] text-xs sm:text-sm block mt-0.5 font-mono">
                            {{ ($order->workshopBooking->queue_number || $order->queue_number) ? '#'.($order->workshopBooking->formatted_queue_number ?: $order->formatted_queue_number) : '-' }}
                        </strong>
                    </div>
                    <div>
                        <span class="text-[#66665E] block">Jadwal / Rentang Pengerjaan:</span>
                        <strong class="text-[#141414] text-xs sm:text-sm block mt-0.5">{{ $order->workshopBooking->date_range_label }}</strong>
                    </div>
                    <div>
                        <span class="text-[#66665E] block">Estimasi Durasi & Kendaraan:</span>
                        <strong class="text-[#556614] text-xs sm:text-sm block mt-0.5">
                            {{ $order->workshopBooking->duration_days }} Hari
                            @if ($order->workshopBooking->vehicle_type)
                                &bull; <span class="text-[#24271D] font-normal">{{ $order->workshopBooking->vehicle_type }}</span>
                            @endif
                        </strong>
                    </div>
                </div>
                @if ($order->workshopBooking->notes)
                    <div class="border-t border-[#E6E7DF] pt-2 text-xs">
                        <span class="text-[#66665E] block">Catatan Pemasangan / Kendaraan:</span>
                        <p class="text-[#24271D] mt-0.5 break-words">{{ $order->workshopBooking->notes }}</p>
                    </div>
                @endif
                @if ($order->workshopBooking->isConflictWithClosure())
                    <div class="rounded-lg bg-rose-500/15 border border-rose-500/30 p-3 text-xs text-rose-700 leading-relaxed">
                        <strong class="block text-[#141414] font-semibold">Perhatian: Tanggal Bengkel Ditutup / Libur</strong>
                        Terdapat tanggal libur toko pada rentang pengerjaan pesanan ini ({{ $order->workshopBooking->closure_reason }}). Tim bengkel akan mengonfirmasi penyesuaian jadwal ke nomor Anda.
                    </div>
                @endif
            </div>
        @endif

        @if ($order->notes)
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-4 sm:p-6">
                <h3 class="text-xs uppercase text-[#8E8E86] font-bold mb-1">Catatan Tambahan:</h3>
                <p class="text-xs sm:text-sm text-[#3A3D33] whitespace-pre-line break-words">{{ $order->notes }}</p>
            </div>
        @endif
    </div>

    {{-- Kolom Ringkasan Pembayaran / Status Biaya --}}
    <div>
        <div class="rounded-2xl border border-[#E6E7DF] bg-white p-4 sm:p-6 space-y-4 lg:sticky lg:top-20">
            <h2 class="text-base sm:text-lg font-bold">Ringkasan Biaya</h2>

            @if ($order->isCustom())
                @php
                    $latestQuote = $order->quotes()->first();
                    $estimatedDays = $latestQuote && ($latestQuote->isSent() || $latestQuote->isAccepted())
                        ? $latestQuote->estimated_work_days : null;
                @endphp
                <p class="text-xs text-[#3A3D33]">
                    {{ $estimatedDays ? 'Estimasi pengerjaan dari admin: '.$estimatedDays.' hari kerja.' : 'Estimasi hari kerja menunggu konfirmasi admin.' }}
                </p>
            @endif
            @if ($order->isCustom() && !$order->isPriceDetermined())
                @if ($latestQuote && $latestQuote->isSent())
                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between text-[#66665E]">
                            <span>Penawaran Resmi (Revisi #{{ $latestQuote->revision }})</span>
                            <span class="text-[#556614] font-bold">Rp {{ number_format($latestQuote->amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="rounded-xl bg-[#F7F7F2] p-3.5 border border-[#D5E59A] text-xs space-y-2">
                            <div class="text-[#556614] font-semibold">Penawaran Menunggu Persetujuan Anda</div>
                            <p class="text-[#24271D] whitespace-pre-line leading-relaxed">{{ $latestQuote->scope_summary }}</p>
                            @if ($latestQuote->admin_notes)
                                <p class="text-[11px] text-[#66665E] border-t border-[#EEEFE8] pt-2">Catatan admin: {{ $latestQuote->admin_notes }}</p>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('orders.quotes.accept', [$order, $latestQuote]) }}">
                            @csrf
                            <button type="submit" class="w-full rounded-xl bg-emerald-500 py-2.5 text-center text-xs sm:text-sm font-bold text-zinc-950 hover:bg-emerald-400 transition">
                                Setujui Penawaran (ACC) &amp; Lanjut Bayar
                            </button>
                        </form>

                        <form method="POST" action="{{ route('orders.quotes.reject', [$order, $latestQuote]) }}" class="space-y-2 pt-1">
                            @csrf
                            <input type="text" name="customer_notes" placeholder="Catatan revisi jika menolak (opsional)..."
                                   class="w-full rounded-lg border border-[#E6E7DF] bg-[#F7F7F2] px-3 py-2 text-xs text-[#141414] focus:border-rose-400 focus:outline-none">
                            <button type="submit" class="w-full rounded-lg border border-rose-500/40 py-2 text-center text-xs font-semibold text-rose-700 hover:bg-rose-500/10 transition">
                                Tolak / Minta Revisi Penawaran
                            </button>
                        </form>
                    </div>
                @else
                    <div class="space-y-3 text-xs sm:text-sm">
                        <div class="flex justify-between text-[#66665E]">
                            <span>Estimasi Biaya</span>
                            <span class="text-[#556614] font-semibold italic">Belum Ditentukan</span>
                        </div>
                        <div class="flex justify-between text-[#66665E]">
                            <span>Lokasi Pengerjaan</span>
                            <span class="text-emerald-600 font-medium">Workshop SCA Audio</span>
                        </div>
                        <div class="border-t border-[#E6E7DF] pt-3 flex justify-between text-sm sm:text-base font-bold">
                            <span>Total Tagihan</span>
                            <span class="text-[#556614]">Menunggu Penawaran</span>
                        </div>
                    </div>

                    @if ($latestQuote && $latestQuote->isRejected())
                        <div class="rounded-xl bg-[#F7F7F2] p-4 border border-rose-500/20 text-xs space-y-2">
                            <div class="text-rose-700 font-semibold">Revisi Penawaran Diminta</div>
                            <p class="text-[11px] text-[#3A3D33] leading-relaxed">
                                Anda telah meminta revisi pada penawaran #{{ $latestQuote->revision }}. Admin SCA Audio akan meninjau catatan Anda dan mengirimkan penawaran terbaru.
                            </p>
                        </div>
                    @else
                        {{-- Custom Request Notice Card --}}
                        <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#D5E59A] text-xs space-y-2.5">
                            <div class="flex items-center gap-2 text-[#556614] font-semibold">
                                <span>💬</span> Menunggu Review Bengkel
                            </div>
                            <p class="text-[11px] text-[#3A3D33] leading-relaxed">
                                Pesanan Custom Request Anda telah tercatat. Tim teknisi SCA Audio Purwokerto akan mempelajari kebutuhan modifikasi kendaraan Anda dan segera mengirimkan penawaran resmi atau menghubungi nomor WhatsApp <strong class="text-[#141414]">{{ $order->customer_phone }}</strong>.
                            </p>
                            <div class="text-[10px] text-[#8E8E86] pt-1.5 border-t border-[#EEEFE8]">
                                Pembayaran akan dibuka setelah penawaran biaya resmi Anda setujui (ACC).
                            </div>
                        </div>
                    @endif
                @endif
            @elseif ($order->isProductOrder())
                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between text-[#66665E]">
                        <span>Subtotal</span>
                        <span class="text-[#24271D] font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#66665E]">
                        <span>Pengiriman</span>
                        <span class="text-emerald-600 font-medium">Ambil di bengkel</span>
                    </div>
                    <div class="border-t border-[#E6E7DF] pt-3 flex justify-between text-sm sm:text-base font-bold">
                        <span>Total Dibayar di Bengkel</span>
                        <span class="text-[#556614]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
                <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#EEEFE8] text-xs space-y-2">
                    <div class="flex justify-between items-center text-[#66665E]">
                        <span>Status:</span>
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold border {{ $order->status_badge_class }}">{{ $order->status_label }}</span>
                    </div>
                    @if ($order->status_changed_at)
                        <div class="flex justify-between text-[#66665E]">
                            <span>Diperbarui:</span>
                            <span class="text-[#24271D]">{{ $order->status_changed_at->format('d/m/Y H:i') }} WIB</span>
                        </div>
                    @endif
                    <p class="text-[11px] text-[#66665E] leading-relaxed pt-1 border-t border-[#EEEFE8]">
                        Tidak ada pembayaran online untuk pesanan barang. Bayar langsung kepada staf bengkel saat mengambil barang.
                    </p>
                </div>
            @else
                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex justify-between text-[#66665E]">
                        <span>Subtotal</span>
                        <span class="text-[#24271D] font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#66665E]">
                        <span>Lokasi Pengerjaan</span>
                        <span class="text-emerald-600 font-medium">Workshop SCA Audio</span>
                    </div>
                    <div class="border-t border-[#E6E7DF] pt-3 flex justify-between text-sm sm:text-base font-bold">
                        <span>Total Pembayaran</span>
                        <span class="text-[#556614]">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Payment Info & Actions (Phase 4) --}}
                <div class="rounded-xl bg-[#F7F7F2] p-4 border border-[#EEEFE8] text-xs space-y-3">
                    <div class="flex justify-between items-center text-[#66665E]">
                        <span>Metode:</span>
                        <span class="font-semibold text-[#24271D]">{{ $order->payment?->method_label ?? 'Transfer Bank' }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[#66665E]">
                        <span>Status:</span>
                        @if ($order->payment)
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold border {{ $order->payment->status_badge_class }}">
                                {{ $order->payment->status_label }}
                            </span>
                        @else
                            <span class="rounded-full bg-[#EEF6D0] border border-[#D5E59A] px-2.5 py-0.5 text-xs font-semibold text-[#556614]">
                                Menunggu Pembayaran
                            </span>
                        @endif
                    </div>

                    @if ($order->payment && $order->payment->isPaid())
                        <div class="rounded-lg bg-emerald-500/10 border border-emerald-500/20 p-3 text-emerald-700">
                            <strong class="block text-[#141414] font-semibold">Lunas Terverifikasi</strong>
                            Pembayaran telah disetujui pada {{ $order->payment->verified_at ? $order->payment->verified_at->format('d/m/Y H:i') : '-' }} WIB.
                        </div>
                        <a href="{{ route('orders.document', $order) }}" target="_blank" rel="noopener noreferrer" class="block w-full rounded-xl bg-[#141414] py-3 text-center text-sm font-bold text-[#D2FF28] hover:bg-black shadow-lg shadow-black/10 transition flex items-center justify-center gap-2">
                            <span>📄</span> Download Nota &amp; Tiket PDF
                        </a>
                    @else
                        <div class="rounded-lg bg-white border border-[#EEEFE8] p-3 text-xs text-[#66665E] space-y-1">
                            <div class="flex items-center gap-1.5 text-[#3A3D33] font-medium">
                                <span>ℹ️</span> Dokumen Pesanan
                            </div>
                            <p class="text-[11px] leading-relaxed">
                                Nota &amp; tiket pengambilan tersedia untuk diunduh setelah pembayaran berhasil diverifikasi oleh admin.
                            </p>
                        </div>
                    @endif

                    @if ($order->payment && $order->payment->isWaitingVerification())
                        <div class="rounded-lg bg-sky-500/10 border border-sky-500/20 p-3 text-sky-700">
                            <strong class="block text-[#141414] font-semibold">Menunggu Verifikasi</strong>
                            Bukti pembayaran telah berhasil dikirim dan sedang dalam antrean verifikasi oleh admin.
                        </div>
                        <a href="{{ route('payment.show', $order) }}" class="block w-full rounded-lg border border-sky-500/30 py-2.5 text-center text-xs font-medium text-sky-700 hover:bg-sky-500/10 transition">
                            Lihat / Perbarui Bukti Pembayaran
                        </a>
                    @elseif ($order->payment && $order->payment->isRejected())
                        <div class="rounded-lg bg-rose-500/10 border border-rose-500/20 p-3 text-rose-700 space-y-1">
                            <strong class="block text-[#141414] font-semibold">Pembayaran Ditolak</strong>
                            <p class="break-words">Alasan: <span class="text-rose-700 font-medium">{{ $order->payment->rejection_reason }}</span></p>
                        </div>
                        <a href="{{ route('payment.show', $order) }}" class="block w-full rounded-xl bg-rose-500 py-2.5 text-center text-xs font-bold text-[#141414] hover:bg-rose-400 transition">
                            Unggah Ulang Bukti Pembayaran &rarr;
                        </a>
                    @elseif (!$order->payment || !$order->payment->isPaid())
                        <a href="{{ route('payment.show', $order) }}" class="block w-full rounded-xl bg-[#D2FF28] py-3 text-center text-sm font-bold text-zinc-950 hover:bg-[#C4F01A] transition">
                            Selesaikan Pembayaran &rarr;
                        </a>
                    @endif
                </div>
            @endif

            <a href="{{ route('orders.index') }}" class="block w-full rounded-lg border border-[#E6E7DF] py-2.5 text-center text-xs sm:text-sm text-[#3A3D33] hover:bg-[#F4F5ED] transition">
                &larr; Kembali ke Daftar Pesanan
            </a>
        </div>
    </div>
</div>
</div>
@endsection
