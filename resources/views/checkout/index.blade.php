@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', 'Checkout Jasa & Booking Workshop')

@section('content')
@include('partials.light-surface')
<div class="ct-light">
<div class="mb-6">
    <h1 class="text-2xl sm:text-3xl font-bold">Checkout Jasa / Booking Workshop</h1>
    <p class="mt-1 text-xs sm:text-sm text-[#66665E]">Pastikan rincian layanan, data pemesan, dan jadwal pengerjaan workshop Anda sudah benar.</p>
</div>

{{-- Banner Peringatan Toko Libur / Tutup Hari Ini --}}
@if ($todayClosure)
    <div class="mb-6 rounded-2xl border border-rose-500/30 bg-rose-500/10 p-5 text-rose-700">
        <div class="flex items-start gap-3">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-500/20 text-rose-600 font-bold">✕</span>
            <div>
                <h2 class="text-base font-bold text-[#141414]">Operasional Toko Sedang Tutup / Libur Hari Ini</h2>
                <p class="text-xs text-rose-700 mt-1 leading-relaxed">
                    Toko sedang tutup pada hari ini (<strong>{{ $todayClosure->date->translatedFormat('d F Y') }}</strong>):
                    <span class="font-semibold text-[#141414]">{{ $todayClosure->reason }}</span>.
                    Operasional checkout ditutup sementara. Isi keranjang Anda tetap aman tersimpan, silakan selesaikan checkout pada hari lain saat toko beroperasi.
                </p>
            </div>
        </div>
    </div>
@endif

@php $in = 'w-full rounded-lg border border-[#E6E7DF] bg-[#F7F7F2] px-3 py-2 text-sm focus:border-[#9BB824] focus:outline-none'; @endphp

<form method="POST" action="{{ route('checkout.store') }}">
    @csrf
    <div class="grid gap-8 lg:grid-cols-3">
        {{-- Formulir Data Pengiriman / Catatan / Workshop --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- 1. Informasi Pembeli --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-[#E6E7DF] pb-3">
                    <h2 class="text-base font-bold text-[#141414] flex items-center gap-2">
                        <span>👤</span> Informasi Pembeli
                    </h2>
                    <span class="rounded bg-[#EEF6D0] px-2 py-0.5 text-xs font-semibold text-[#556614]">Kontak Pemesan</span>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="customer_name" class="block text-xs font-medium text-[#66665E] mb-1">Nama Lengkap *</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name', old('shipping_name', $user->name)) }}" required class="{{ $in }}" placeholder="Nama Anda">
                        @error('customer_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        @error('shipping_name')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="customer_phone" class="block text-xs font-medium text-[#66665E] mb-1">Nomor WhatsApp / Telepon *</label>
                        <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone', old('shipping_phone', $user->phone)) }}" required class="{{ $in }}" placeholder="Contoh: 081234567890">
                        <p class="mt-1 text-[11px] text-[#8E8E86]">Digunakan untuk konfirmasi pesanan dan verifikasi jadwal pengerjaan di bengkel.</p>
                        @error('customer_phone')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                        @error('shipping_phone')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            {{-- 2. Lokasi Pengerjaan Bengkel --}}
            <div class="rounded-2xl border border-[#D5E59A] bg-white p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-[#E6E7DF] pb-3">
                    <h2 class="text-base font-bold text-[#141414] flex items-center gap-2">
                        <span>📍</span> Lokasi Pengerjaan Bengkel
                    </h2>
                    <span class="rounded bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                        Pengerjaan di Workshop
                    </span>
                </div>

                <div class="rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] p-4 space-y-3 text-xs">
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#EEF6D0] text-[#556614] text-xl">
                            🏢
                        </div>
                        <div class="space-y-1">
                            <h3 class="text-sm font-bold text-[#141414]">{{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} — {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</h3>
                            <p class="text-[#3A3D33] leading-relaxed">
                                📍 {{ \App\Models\BusinessSetting::get('shop_address', 'Jl. Moch. Besar No. 12, Kutasari, Purwokerto, Jawa Tengah') }}
                            </p>
                            <p class="text-[#66665E]">
                                Jam Operasional: <strong class="text-[#24271D]">{{ \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB') }}</strong>
                                @if($wa = \App\Models\BusinessSetting::get('whatsapp_number'))
                                    &bull; WhatsApp: <strong class="text-emerald-600">{{ $wa }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="border-t border-[#EEEFE8] pt-3 grid gap-2 sm:grid-cols-2 text-[#66665E]">
                        <div class="flex items-center gap-2">
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span>Pengerjaan langsung oleh teknisi audio profesional</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[#556614] font-bold">✓</span>
                            <span>Nota &amp; Tiket PDF tersedia setelah pembayaran diverifikasi</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-[#F7F7F2] p-3 text-xs text-[#66665E] leading-relaxed border border-[#EEEFE8]">
                    Layanan dikerjakan langsung di workshop <strong>{{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</strong> sesuai jadwal yang dipilih. Cukup sebutkan <strong>Nama</strong> dan <strong>Nomor WhatsApp / Nomor Pesanan</strong> Anda kepada staf bengkel saat kedatangan.
                </div>
            </div>

            {{-- Phase 5: Penjadwalan Workshop & Estimasi Durasi Multi-day --}}
            @if ($hasService)
                <div class="rounded-2xl border border-[#D5E59A] bg-white p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-[#E6E7DF] pb-3">
                        <div>
                            <h2 class="text-base font-bold text-[#141414] flex items-center gap-2">
                                <span>🗓</span> Jadwal Pengerjaan Workshop Audio <span class="text-rose-600">*</span>
                            </h2>
                            <p class="text-xs text-[#66665E] mt-0.5">
                                Durasi dan kapasitas pengerjaan dihitung otomatis berdasarkan jenis layanan bengkel audio.
                            </p>
                        </div>
                        <span class="rounded bg-[#EEF6D0] border border-[#D5E59A] px-2.5 py-0.5 text-xs font-semibold text-[#556614]">
                            Wajib Dipilih
                        </span>
                    </div>

                    {{-- Service Duration Info Banner --}}
                    @if ($primaryService)
                        <div class="rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] p-4 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold text-[#141414]">{{ $primaryService->name }}</span>
                                <span class="rounded bg-[#EEF6D0] px-2 py-0.5 text-[11px] font-bold text-[#556614]">
                                    Estimasi: {{ $primaryService->duration_label }}
                                </span>
                            </div>
                            <p class="text-xs text-[#66665E] leading-relaxed">
                                Kapasitas bengkel: <strong class="text-[#24271D]">{{ $primaryService->daily_capacity }} mobil/hari</strong> untuk pekerjaan ini.
                                @if ($primaryService->duration_days_min > 1)
                                    Pekerjaan ini merupakan pengerjaan multi-hari (durasi {{ $primaryService->duration_days_min }}–{{ $primaryService->duration_days_max }} hari) yang menggunakan kapasitas workshop selama rentang pengerjaan penuh.
                                @else
                                    Pekerjaan ringan selesai dalam 1 hari kerja workshop.
                                @endif
                            </p>
                        </div>
                    @endif

                    {{-- Vehicle Type Selection --}}
                    <div>
                        <label for="vehicle_type" class="block text-xs font-semibold uppercase text-[#66665E] mb-1.5">
                            Pilih Tipe Kendaraan Anda <span class="text-rose-600">*</span>
                        </label>
                        <select id="vehicle_type" name="vehicle_type" class="{{ $in }}">
                            @if (!empty($vehicleTypes) && $vehicleTypes->isNotEmpty())
                                @foreach ($vehicleTypes as $vt)
                                    <option value="{{ $vt->name }}" @selected(old('vehicle_type') === $vt->name)>{{ $vt->name }}</option>
                                @endforeach
                            @elseif ($primaryService && !empty($primaryService->vehicle_types_list))
                                @foreach ($primaryService->vehicle_types_list as $vType)
                                    <option value="{{ $vType }}" @selected(old('vehicle_type') === $vType)>{{ $vType }}</option>
                                @endforeach
                            @else
                                <option value="Mobil Pribadi (Sedan/Hatchback/SUV/MPV)">Mobil Pribadi (Sedan / Hatchback / SUV / MPV)</option>
                                <option value="Mobil Niaga (Hiace/Elf/Blind Van)">Mobil Niaga (Toyota Hiace / Isuzu Elf / Blind Van)</option>
                            @endif
                        </select>
                        <p class="mt-1 text-[11px] text-[#8E8E86]">Membantu bengkel menyiapkan ruang stall dan alokasi teknisi.</p>
                        @error('vehicle_type')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Customer Calendar Grid: Start Date Selection --}}
                    <div class="space-y-3">
                        <label class="block text-xs font-semibold uppercase text-[#66665E]">
                            Pilih Tanggal Mulai Pengerjaan (Customer Calendar):
                        </label>

                        @if ($candidateDates->isEmpty())
                            <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-xs text-rose-700">
                                Tidak ada tanggal workshop yang tersedia saat ini.
                            </div>
                        @else
                            <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3 max-h-96 overflow-y-auto pr-1">
                                @php $hasChecked = false; @endphp
                                @foreach ($candidateDates as $cd)
                                    @php
                                        $isSelected = old('booking_start_date') === $cd['date'] || (!$hasChecked && $cd['is_available']);
                                        if ($isSelected && $cd['is_available']) {
                                            $hasChecked = true;
                                        }
                                    @endphp
                                    <label class="relative flex flex-col justify-between rounded-xl border p-3.5 transition {{ $cd['is_available'] ? 'cursor-pointer border-[#E6E7DF] bg-[#F7F7F2] hover:border-[#9BB824] has-[:checked]:border-[#9BB824] has-[:checked]:bg-[#F6FBE3]' : 'cursor-not-allowed border-[#EEEFE8] bg-[#F7F7F2] opacity-60' }}">
                                        <div class="flex items-start gap-2.5">
                                            @if ($cd['is_available'])
                                                <input
                                                    type="radio"
                                                    name="booking_start_date"
                                                    value="{{ $cd['date'] }}"
                                                    @checked($isSelected)
                                                    class="mt-1 text-[#556614] focus:ring-[#9BB824]"
                                                >
                                            @else
                                                <span class="text-rose-500 text-xs mt-0.5">✕</span>
                                            @endif
                                            <div class="space-y-1">
                                                <span class="text-xs font-bold text-[#141414] block">
                                                    {{ $cd['date_formatted'] }}
                                                </span>
                                                <span class="text-[11px] text-[#66665E] block font-normal">
                                                    {{ $cd['day_name'] }}
                                                </span>
                                                <span class="inline-block rounded px-2 py-0.5 text-[10px] font-bold border {{ $cd['badge_class'] }}">
                                                    {{ $cd['status_label'] }}
                                                </span>
                                                @if (!$cd['is_available'] && $cd['reason'])
                                                    <span class="block text-[10px] text-rose-700 mt-1 leading-tight">
                                                        {{ $cd['reason'] }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        @endif

                        @error('booking_start_date')
                            <p class="mt-1 text-xs text-rose-600 font-semibold">{{ $message }}</p>
                        @enderror
                        @error('workshop_slot_id')
                            <p class="mt-1 text-xs text-rose-600 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Workshop Notes --}}
                    <div>
                        <label for="workshop_notes" class="block text-xs font-medium text-[#66665E] mb-1">
                            Catatan Pemasangan / Detail Kendaraan (opsional)
                        </label>
                        <textarea
                            id="workshop_notes"
                            name="workshop_notes"
                            rows="2"
                            placeholder="Contoh: Honda Jazz 2018 (Plat R 1234 AB), kabel speaker sudah ada atau pasang full set baru"
                            class="{{ $in }}"
                        >{{ old('workshop_notes') }}</textarea>
                        @error('workshop_notes')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            @endif

            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6">
                <label for="notes" class="block text-xs font-medium text-[#66665E] mb-1">Catatan Tambahan untuk Pesanan (opsional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Contoh: Harap konfirmasi via WhatsApp sebelum pengerjaan, atau instruksi khusus lainnya." class="{{ $in }}">{{ old('notes') }}</textarea>
                @error('notes')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
            </div>

            {{-- Pilihan Metode Pembayaran --}}
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4">
                <div class="border-b border-[#E6E7DF] pb-3">
                    <h2 class="text-base font-bold text-[#141414]">Metode Pembayaran *</h2>
                    <p class="text-xs text-[#66665E] mt-0.5">Pilih metode penyelesaian pembayaran pesanan Anda.</p>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <label class="relative flex flex-col justify-between rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] p-4 cursor-pointer hover:border-[#9BB824] transition has-[:checked]:border-[#9BB824] has-[:checked]:bg-[#F6FBE3]">
                        <div class="flex items-start gap-3">
                            <input
                                type="radio"
                                name="payment_method"
                                value="transfer"
                                {{ old('payment_method', 'transfer') === 'transfer' ? 'checked' : '' }}
                                class="mt-1 text-[#556614] focus:ring-[#9BB824]"
                            >
                            <div>
                                <span class="text-sm font-bold text-[#141414] block">Transfer Bank</span>
                                <span class="text-xs text-[#66665E] mt-1 block">
                                    Transfer ke rekening bank resmi bengkel (BCA, BRI, dll) dan unggah bukti transfer.
                                </span>
                            </div>
                        </div>
                    </label>

                    <label class="relative flex flex-col justify-between rounded-xl border border-[#E6E7DF] bg-[#F7F7F2] p-4 cursor-pointer hover:border-[#9BB824] transition has-[:checked]:border-[#9BB824] has-[:checked]:bg-[#F6FBE3]">
                        <div class="flex items-start gap-3">
                            <input
                                type="radio"
                                name="payment_method"
                                value="cash"
                                {{ old('payment_method') === 'cash' ? 'checked' : '' }}
                                class="mt-1 text-[#556614] focus:ring-[#9BB824]"
                            >
                            <div>
                                <span class="text-sm font-bold text-[#141414] block">Tunai (Cash di Bengkel)</span>
                                <span class="text-xs text-[#66665E] mt-1 block">
                                    Bayar tunai langsung di kasir bengkel CarTune SCA saat pengerjaan atau pengambilan.
                                </span>
                            </div>
                        </div>
                    </label>
                </div>
                @error('payment_method')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Kolom Ringkasan --}}
        <div>
            <div class="rounded-2xl border border-[#E6E7DF] bg-white p-6 space-y-4 sticky top-20">
                <h2 class="text-lg font-bold">Ringkasan Pesanan</h2>

                <div class="divide-y divide-[#EEEFE8] max-h-72 overflow-y-auto pr-1">
                    @foreach ($cart->items as $item)
                        <div class="py-2.5 flex justify-between gap-2 text-xs">
                            <div>
                                <p class="font-semibold text-[#24271D]">{{ $item->name }}</p>
                                <p class="text-[#8E8E86]">
                                    <span class="rounded px-1.5 py-0.2 bg-emerald-500/15 text-emerald-600">
                                        Layanan
                                    </span>
                                    &times; {{ $item->quantity }}
                                </p>
                            </div>
                            <div class="text-right whitespace-nowrap font-medium text-[#3A3D33]">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#E6E7DF] pt-4 space-y-2 text-sm">
                    <div class="flex justify-between text-[#66665E]">
                        <span>Subtotal</span>
                        <span class="text-[#24271D] font-semibold">Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#66665E]">
                        <span>Lokasi Pengerjaan</span>
                        <span class="text-emerald-600 font-medium">Workshop SCA Audio</span>
                    </div>
                    <div class="border-t border-[#E6E7DF] pt-3 flex justify-between text-base font-bold">
                        <span>Total Tagihan</span>
                        <span class="text-[#556614]">Rp {{ number_format($cart->subtotal(), 0, ',', '.') }}</span>
                    </div>
                </div>

                @if ($todayClosure)
                    <button
                        type="button"
                        disabled
                        class="w-full rounded-lg bg-[#E5E6DD] border border-rose-500/30 py-3 text-center font-bold text-rose-700 cursor-not-allowed"
                    >
                        ✕ Toko Tutup — Checkout Tidak Tersedia
                    </button>
                    <p class="text-center text-xs text-rose-600">
                        Operasional toko sedang libur hari ini. Anda belum dapat checkout pesanan baru.
                    </p>
                @else
                    <button id="checkout-submit" type="submit" class="w-full rounded-lg bg-[#D2FF28] py-3 text-center font-bold text-zinc-950 hover:bg-[#C4F01A] transition">
                        Konfirmasi & Buat Pesanan &rarr;
                    </button>

                    <p class="text-center text-xs text-[#8E8E86]">
                        Status awal pesanan adalah <span class="text-[#556614] font-medium">Menunggu Pembayaran</span>.
                    </p>
                @endif
            </div>
        </div>
    </div>
</form>
</div>
@endsection
