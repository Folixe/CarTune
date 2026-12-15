@extends('layouts.admin')
@section('title', 'Rincian Pesanan #' . $order->order_number)

@section('actions')
<a href="{{ route('admin.orders.index') }}" class="rounded-lg border border-white/10 px-3 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali ke Daftar Pesanan
</a>
@endsection

@section('content')
<div class="space-y-6 max-w-6xl">
    {{-- Header Banner --}}
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 sm:p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <nav class="mb-1 text-xs text-zinc-500">
                    <a href="{{ route('admin.orders.index') }}" class="hover:text-amber-400">Pesanan</a> / <span class="text-zinc-400">{{ $order->order_number }}</span>
                </nav>
                <div class="flex items-center gap-2 flex-wrap">
                    <h1 class="text-xl sm:text-2xl font-bold font-mono text-white">#{{ $order->order_number }}</h1>
                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold border {{ $order->order_type_badge_class }}">
                        {{ $order->order_type_label }}
                    </span>
                    @if ($order->queue_number)
                        <span class="rounded-full px-2.5 py-0.5 text-xs font-bold font-mono bg-amber-500/20 text-amber-300 border border-amber-500/30">
                            Antrean #{{ $order->formatted_queue_number }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-zinc-400 mt-1">
                    Dibuat pada {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB ({{ $order->created_at->diffForHumans() }})
                </p>
            </div>

            {{-- Status Update Form (Standard Order Lifecycle) --}}
            <div class="rounded-xl bg-zinc-950 p-3.5 border border-white/5 flex flex-col sm:flex-row sm:items-center gap-2.5">
                <div class="text-xs">
                    <span class="text-zinc-500 block text-[10px] uppercase font-semibold">Status Saat Ini:</span>
                    <span class="font-bold text-white">{{ $order->status_label }}</span>
                    @if ($order->status_changed_at)
                        <span class="block text-[10px] text-zinc-500">Sejak {{ $order->status_changed_at->format('d/m/Y H:i') }} WIB</span>
                    @endif
                    @error('status')<span role="alert" class="block text-[11px] text-rose-400">{{ $message }}</span>@enderror
                </div>
                @if ($order->isProductOrder() && $order->nextProductStatuses() === [])
                    <span class="text-xs text-zinc-500">Status final — tidak dapat diubah.</span>
                @else
                <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="flex items-center gap-2" data-confirm="{{ $order->isProductOrder() ? 'Perbarui status pesanan barang? Membatalkan pesanan akan mengembalikan stok.' : 'Apakah Anda yakin ingin memperbarui status pesanan ini?' }}" data-confirm-title="Perbarui Status Pesanan" data-confirm-btn="Ya, Perbarui" data-confirm-type="warning">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="rounded-lg border border-white/10 bg-zinc-900 px-2.5 py-1.5 text-xs text-zinc-200 focus:border-amber-400 focus:outline-none">
                        @php
                            $availableStatuses = $order->isProductOrder() ? array_intersect_key([
                                'processing' => 'Diproses',
                                'ready_for_pickup' => 'Siap Diambil',
                                'completed' => 'Selesai (Sudah Diambil & Dibayar)',
                                'cancelled' => 'Dibatalkan (Stok Dikembalikan)',
                            ], array_flip($order->nextProductStatuses())) : [
                                'pending' => 'Menunggu Review',
                                'pending_payment' => 'Menunggu Pembayaran',
                                'paid' => 'Sudah Dibayar',
                                'processing' => 'Diproses',
                                'ready_for_pickup' => 'Siap Diambil',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];
                        @endphp
                        @foreach ($availableStatuses as $st => $label)
                            <option value="{{ $st }}" {{ $order->status === $st ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                        Update Status
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Grid Layout: Customer Info & Order Details --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left 2 Columns: Main Order Information --}}
        <div class="lg:col-span-2 space-y-6">
            @if ($order->isCustom())
                {{-- DETAIL KHUSUS CUSTOM REQUEST --}}
                <div class="rounded-2xl border border-purple-500/30 bg-zinc-900/60 p-5 sm:p-6 space-y-5">
                    <div class="border-b border-white/10 pb-3 flex items-center justify-between">
                        <h2 class="text-base font-bold text-white flex items-center gap-2">
                            <span>🛠️</span> Spesifikasi Permintaan Custom
                        </h2>
                        <span class="rounded bg-purple-500/20 text-purple-300 px-2 py-0.5 text-xs font-semibold">
                            {{ $order->customDetail?->custom_type_label }}
                        </span>
                    </div>

                    {{-- Data Kendaraan --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="rounded-xl bg-zinc-950 p-4 border border-white/5 space-y-2">
                            <span class="text-zinc-500 block uppercase tracking-wider text-[10px] font-semibold">Informasi Kendaraan</span>
                            <div class="text-sm font-bold text-white">
                                🚗 {{ $order->customDetail?->vehicle_full_title }}
                            </div>
                            <div class="text-zinc-400">
                                Merk: <strong class="text-zinc-200">{{ $order->customDetail?->vehicle_brand }}</strong> &bull; Model: <strong class="text-zinc-200">{{ $order->customDetail?->vehicle_model }}</strong>
                            </div>
                            <div class="text-zinc-400">
                                Jenis: <strong class="text-zinc-200">{{ $order->customDetail?->vehicle_type_label }}</strong>
                            </div>
                            @if ($order->customDetail?->vehicle_year)
                                <div class="text-zinc-400">
                                    Tahun: <strong class="text-zinc-200">{{ $order->customDetail->vehicle_year }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="rounded-xl bg-zinc-950 p-4 border border-white/5 space-y-2">
                            <span class="text-zinc-500 block uppercase tracking-wider text-[10px] font-semibold">Kategori &amp; Anggaran</span>
                            <div class="text-sm font-bold text-amber-300">
                                {{ $order->customDetail?->custom_type_label }}
                            </div>
                            <div class="text-zinc-400">
                                Estimasi Budget Customer:
                                <strong class="text-white block mt-0.5">{{ $order->customDetail?->budget_range_label }}</strong>
                            </div>
                            <p class="text-[11px] text-zinc-500 italic">
                                *Budget ini merupakan estimasi awal dari customer dan bukan tagihan final.
                            </p>
                        </div>
                    </div>

                    {{-- Deskripsi Permintaan --}}
                    <div class="space-y-2">
                        <span class="text-zinc-400 block uppercase tracking-wider text-[11px] font-semibold">Deskripsi Kebutuhan &amp; Konsep Ide dari Customer:</span>
                        <div class="rounded-xl bg-zinc-950 p-4 border border-white/5 text-xs text-zinc-200 whitespace-pre-line leading-relaxed">
                            {{ $order->customDetail?->description }}
                        </div>
                    </div>

                    {{-- Foto Referensi --}}
                    @if ($estimate = $order->customDetail?->box_estimate)
                        @include('custom-requests.box-result', ['estimate' => $estimate])
                        @if ($order->status === 'completed' && $estimate['spec']['scope'] === 'custom')
                            @include('custom-requests.box-training-form', ['detail' => $order->customDetail])
                        @endif
                    @endif
                    @if ($installEstimate = $order->customDetail?->install_estimate)
                        @include('custom-requests.install-result', ['estimate' => $installEstimate])
                    @endif

                    {{-- Penawaran Harga Resmi Admin --}}
                    <div class="space-y-4 pt-4 border-t border-white/10">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-bold text-white">Penawaran Harga Resmi (Custom)</h3>
                            @if ($latestQuote = $order->quotes()->first())
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold border
                                    {{ $latestQuote->isAccepted() ? 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30' : ($latestQuote->isRejected() ? 'bg-rose-500/15 text-rose-300 border-rose-500/30' : 'bg-amber-500/15 text-amber-300 border-amber-500/30') }}">
                                    Revisi #{{ $latestQuote->revision }} &middot; {{ $latestQuote->status_label }}
                                </span>
                            @endif
                        </div>

                        @if ($order->quotes->isNotEmpty())
                            <div class="space-y-2.5">
                                @foreach ($order->quotes as $quote)
                                    <div class="rounded-xl bg-zinc-950 p-3.5 border {{ $quote->isAccepted() ? 'border-emerald-500/30' : ($quote->isSent() ? 'border-amber-500/30' : 'border-white/5') }} text-xs space-y-1.5">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold text-white">Revisi #{{ $quote->revision }} &mdash; Rp {{ number_format($quote->amount, 0, ',', '.') }}</span>
                                            <span class="text-[11px] text-zinc-400">{{ $quote->status_label }}</span>
                                        </div>
                                        <p class="text-zinc-300 whitespace-pre-line">{{ $quote->scope_summary }}</p>
                                        <p>Estimasi pengerjaan: {{ $quote->estimated_work_days ? $quote->estimated_work_days.' hari kerja' : 'Belum tercatat' }}</p>
                                        @if ($quote->admin_notes)
                                            <p class="text-[11px] text-zinc-400">Catatan admin: {{ $quote->admin_notes }}</p>
                                        @endif
                                        @if ($quote->customer_notes)
                                            <p class="text-[11px] text-rose-300">Catatan pelanggan: {{ $quote->customer_notes }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if (!in_array($order->status, ['completed', 'cancelled'], true) && !$order->acceptedQuote()->exists())
                            <form method="POST" action="{{ route('admin.orders.quotes.store', $order) }}" class="rounded-xl bg-zinc-950 p-4 border border-white/10 space-y-3">
                                @csrf
                                <div class="text-xs font-semibold text-amber-300">
                                    {{ $order->quotes->isNotEmpty() ? 'Kirim Revisi Penawaran Baru' : 'Kirim Penawaran Harga ke Pelanggan' }}
                                </div>
                                <div>
                                    <label for="quote_amount" class="block text-[11px] text-zinc-400 mb-1">Nominal Penawaran Resmi (Rp)</label>
                                    <input type="number" name="amount" id="quote_amount" min="1000" step="1000" required
                                           value="{{ old('amount') }}"
                                           placeholder="Contoh: 1250000"
                                           class="w-full rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-xs text-white focus:border-amber-400 focus:outline-none">
                                </div>
                                <div>
                                    <label for="quote_days" class="block text-[11px] text-zinc-400 mb-1">Estimasi pengerjaan (hari kerja)</label>
                                    <input type="number" name="estimated_work_days" id="quote_days" min="1" step="1" required value="{{ old('estimated_work_days') }}"
                                           aria-describedby="quote_days_hint" class="w-full rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-xs text-white">
                                    <p id="quote_days_hint" class="mt-1 text-xs text-zinc-400">Pertimbangkan volume pekerjaan dan antrean bengkel saat menyusun penawaran.</p>
                                    @error('estimated_work_days') <p class="text-xs text-rose-300">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="quote_scope" class="block text-[11px] text-zinc-400 mb-1">Rincian Lingkup Pekerjaan</label>
                                    <textarea name="scope_summary" id="quote_scope" rows="3" required
                                              placeholder="Jelaskan detail pekerjaan, komponen, dan jasa yang termasuk dalam penawaran ini..."
                                              class="w-full rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-xs text-white focus:border-amber-400 focus:outline-none">{{ old('scope_summary') }}</textarea>
                                </div>
                                <div>
                                    <label for="quote_admin_notes" class="block text-[11px] text-zinc-400 mb-1">Catatan Tambahan (Opsional)</label>
                                    <input type="text" name="admin_notes" id="quote_admin_notes"
                                           value="{{ old('admin_notes') }}"
                                           placeholder="Misalnya, ketentuan garansi instalasi."
                                           class="w-full rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-xs text-white focus:border-amber-400 focus:outline-none">
                                </div>
                                <button type="submit" class="w-full rounded-lg bg-amber-500 px-4 py-2 text-xs font-bold text-zinc-950 hover:bg-amber-400 transition">
                                    Kirim Penawaran ke Pelanggan
                                </button>
                            </form>
                        @endif
                    </div>
                    @if ($order->customDetail && $order->customDetail->images->isNotEmpty())
                        <div class="space-y-2.5 pt-2 border-t border-white/5">
                            <span class="text-zinc-400 block uppercase tracking-wider text-[11px] font-semibold">
                                Foto Kendaraan &amp; Referensi Desain yang Diunggah ({{ $order->customDetail->images->count() }}):
                            </span>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach ($order->customDetail->images as $img)
                                    <a href="{{ $img->image_url }}" target="_blank" rel="noopener noreferrer" class="group relative rounded-xl border border-white/10 bg-zinc-950 overflow-hidden aspect-square block hover:border-amber-400 transition" title="Buka gambar ukuran penuh">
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
                    @else
                        <div class="rounded-xl bg-zinc-950/60 p-3.5 border border-white/5 text-xs text-zinc-500 italic">
                            Customer tidak menyertakan unggahan foto pada pengajuan ini.
                        </div>
                    @endif
                </div>
            @else
                {{-- DETAIL LAYANAN REGULER --}}
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 sm:p-6 space-y-4">
                    <h2 class="text-base font-bold text-white mb-2">Item Layanan yang Dipesan</h2>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="border-b border-white/10 bg-zinc-950 text-zinc-400 uppercase tracking-wider">
                                <tr>
                                    <th class="px-4 py-2.5">Item</th>
                                    <th class="px-4 py-2.5">Tipe</th>
                                    <th class="px-4 py-2.5 text-right">Harga</th>
                                    <th class="px-4 py-2.5 text-center">Qty</th>
                                    <th class="px-4 py-2.5 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/5">
                                @foreach ($order->items as $item)
                                    <tr>
                                        <td class="px-4 py-3 font-medium text-white">{{ $item->item_name }}</td>
                                        <td class="px-4 py-3">
                                            <span class="rounded px-1.5 py-0.5 text-[10px] font-semibold bg-emerald-500/15 text-emerald-400">
                                                {{ $item->isProduct() ? 'Produk' : 'Layanan' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-right font-mono text-zinc-300">
                                            Rp {{ number_format($item->price, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                                        <td class="px-4 py-3 text-right font-mono font-bold text-white">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($order->isProductOrder())
                    <div class="rounded-2xl border border-sky-500/30 bg-zinc-900/60 p-5 sm:p-6 space-y-2 text-xs">
                        <h3 class="text-sm font-bold text-white border-b border-white/10 pb-2">Bengkel Pengambilan Barang</h3>
                        <p class="text-sm font-semibold text-amber-400">{{ $order->workshop?->name ?? '-' }}</p>
                        <p class="text-zinc-300">{{ $order->workshop?->address }}</p>
                        <p class="text-zinc-500">Stok sudah dipesankan saat checkout. Membatalkan pesanan mengembalikan stok; status Selesai berarti barang sudah diambil dan dibayar di bengkel.</p>
                    </div>
                @endif

                {{-- Jadwal Workshop Reguler jika ada --}}
                @if ($order->workshopBooking)
                    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 sm:p-6 space-y-3">
                        <div class="flex items-center justify-between border-b border-white/10 pb-2">
                            <h3 class="text-sm font-bold text-white">Jadwal Pengerjaan Workshop</h3>
                            <span class="rounded bg-amber-500/20 text-amber-300 px-2 py-0.5 text-xs font-semibold">
                                {{ ucfirst($order->workshopBooking->status) }}
                            </span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <span class="text-zinc-500 block">Rentang Tanggal:</span>
                                <strong class="text-white">{{ $order->workshopBooking->date_range_label }}</strong>
                            </div>
                            <div>
                                <span class="text-zinc-500 block">Durasi &amp; Kendaraan:</span>
                                <strong class="text-amber-400">{{ $order->workshopBooking->duration_days }} Hari &bull; {{ $order->workshopBooking->vehicle_type ?? 'Mobil' }}</strong>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            {{-- Catatan Tambahan Pemesan --}}
            @if ($order->notes)
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 space-y-1">
                    <h3 class="text-xs uppercase text-zinc-500 font-bold">Catatan Tambahan Customer:</h3>
                    <p class="text-xs text-zinc-300 whitespace-pre-line">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Right Column: Customer Contact Snapshot & Financial Summary --}}
        <div class="space-y-6">
            {{-- Customer Contact Card --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 space-y-3.5">
                <h3 class="text-sm font-bold text-white border-b border-white/10 pb-2.5">
                    Data Pelanggan (Snapshot)
                </h3>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-zinc-500 block text-[10px] uppercase font-semibold">Nama Lengkap</span>
                        <span class="text-white font-medium text-sm">{{ $order->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block text-[10px] uppercase font-semibold">No. HP / WhatsApp</span>
                        @if ($order->customer_phone)
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="font-mono text-zinc-200">{{ $order->customer_phone }}</span>
                                @php
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $order->customer_phone);
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                @endphp
                                <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($order->customer_name) }},%20kami%20dari%20SCA%20Audio%20Purwokerto%20terkait%20pesanan%20%23{{ $order->order_number }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="rounded bg-emerald-500/20 text-emerald-400 hover:bg-emerald-500/30 px-2 py-0.5 text-[10px] font-bold transition flex items-center gap-1">
                                    <span>💬 Chat WA</span>
                                </a>
                            </div>
                        @else
                            <span class="text-zinc-500">-</span>
                        @endif
                    </div>
                    <div>
                        <span class="text-zinc-500 block text-[10px] uppercase font-semibold">Akun Email</span>
                        <span class="text-zinc-300">{{ $order->user?->email ?? '-' }}</span>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Biaya & Pembayaran --}}
            <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-5 space-y-3.5">
                <h3 class="text-sm font-bold text-white border-b border-white/10 pb-2.5">
                    Informasi Biaya &amp; Pembayaran
                </h3>

                @if ($order->isCustom() && !$order->isPriceDetermined())
                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-zinc-400">
                            <span>Status Biaya:</span>
                            <span class="text-amber-400 font-semibold italic">Belum Ditentukan</span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Estimasi Budget User:</span>
                            <span class="text-zinc-200">{{ $order->customDetail?->budget_range_label ?? '-' }}</span>
                        </div>
                        <div class="border-t border-white/10 pt-2 flex justify-between font-bold">
                            <span class="text-zinc-300">Total Tagihan:</span>
                            <span class="text-amber-400 font-sans">Menunggu Penawaran</span>
                        </div>
                    </div>

                    <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-3 text-[11px] text-amber-200/90 leading-relaxed space-y-1">
                        <strong>Petunjuk Admin:</strong>
                        <p>Pesanan ini merupakan pengajuan custom baru. Silakan hubungi customer melalui WhatsApp di atas untuk mendiskusikan konsep audio/interior, rancangan perangkat, estimasi waktu pengerjaan, dan penawaran biaya.</p>
                    </div>
                @else
                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between text-zinc-400">
                            <span>Subtotal:</span>
                            <span class="font-mono text-zinc-200">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-white/10 pt-2 flex justify-between font-bold text-sm">
                            <span class="text-zinc-300">Total Tagihan:</span>
                            <span class="text-amber-400 font-mono">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-zinc-400 pt-1">
                            <span>Metode Pembayaran:</span>
                            <span class="text-white">{{ $order->payment?->method_label ?? ($order->isProductOrder() ? 'Bayar di Bengkel saat Pengambilan' : 'Transfer Bank') }}</span>
                        </div>
                        <div class="flex justify-between text-zinc-400">
                            <span>Status Pembayaran:</span>
                            <span class="rounded px-2 py-0.5 text-[10px] font-semibold border {{ $order->payment?->status_badge_class ?? 'bg-zinc-800 text-zinc-400 border-white/10' }}">
                                {{ $order->payment?->status_label ?? 'Belum Ada' }}
                            </span>
                        </div>
                    </div>
                    @if ($order->payment)
                        <div class="pt-2">
                            <a href="{{ route('admin.payments.show', $order->payment) }}" class="block w-full text-center rounded-lg border border-amber-500/30 bg-amber-500/10 py-2 text-xs font-semibold text-amber-300 hover:bg-amber-500/20 transition">
                                Lihat Rincian Pembayaran &rarr;
                            </a>
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

