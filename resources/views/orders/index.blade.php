@extends(auth()->check() && auth()->user()->hasRole('pembeli') ? 'layouts.customer' : 'layouts.app')
@section('title', 'Riwayat Pesanan — CarTune SCA')

@section('content')
<style>
    #customer-main-content, main:has(.order-history) {
        background: #F4F5ED;
        color: #141414;
    }
    #customer-main-content > footer {
        border-color: #DEE0D4;
        color: #62645B;
    }
    .order-history { min-width: 0; color: #141414; }
    .order-history .history-muted { color: #60635A; }
    .order-history .history-empty {
        background: white;
        border: 1px solid #DFE1D6;
        border-radius: 16px;
        padding: clamp(3rem, 7vw, 6rem) 1.25rem;
    }
    .order-history .history-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #D2FF28;
        color: #141414;
        border-radius: 9px;
        font-weight: 700;
        padding: .72rem 1.2rem;
    }
    .order-history .history-action:hover { background: #C1EC20; }
    .order-history a:focus-visible { outline: 2px solid #738C14; outline-offset: 3px; }
    .order-history .history-panel { background: #141510; color: #F5F6F0; }
    .order-history .history-thead { background: #20221B; color: #CDD0C2; }
    .order-history .history-accent { color: #D2FF28; }
    .order-history .history-chip { background: #2A301A; color: #DAF88A; border-color: #465329; }
    .order-history .history-secondary { background: #ECEEE4; border-color: #D9DCCF; color: #33362B; }
    .order-history .history-secondary:hover { background: #D2FF28; color: #141414; }
</style>
<div class="order-history">
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold">Riwayat Pesanan</h1>
        <p class="mt-1 text-xs sm:text-sm history-muted">Daftar transaksi pemesanan layanan audio mobil Anda.</p>
    </div>
    @if ($orders->isNotEmpty())
        <a href="{{ route('services.index') }}" class="history-action text-sm">Pesan Layanan</a>
    @endif
</div>

@if ($orders->isEmpty())
    <div class="history-empty text-center">
        <p class="text-base sm:text-lg font-bold">Belum ada riwayat pesanan.</p>
        <p class="mt-1 text-xs sm:text-sm history-muted">Seluruh pemesanan jasa yang Anda buat akan muncul di halaman ini.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('services.index') }}" class="history-action text-sm">
                Pesan Layanan
            </a>
        </div>
    </div>
@else
    {{-- Desktop / Tablet Table View --}}
    <div class="hidden md:block overflow-x-auto rounded-xl border border-white/10 history-panel">
        <table class="w-full text-left text-sm">
            <thead class="border-b border-white/10 history-thead text-xs uppercase">
                <tr>
                    <th class="px-4 py-3">No. Pesanan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Item</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Total</th>
                    <th class="px-4 py-3">Status Pesanan</th>
                    <th class="px-4 py-3">Status Pembayaran</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
                @foreach ($orders as $order)
                    <tr class="hover:bg-white/[0.02]">
                        <td class="px-4 py-4 whitespace-nowrap">
                            <div class="font-mono font-bold history-accent">{{ $order->order_number }}</div>
                            @if ($order->queue_number)
                                <div class="mt-1">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold font-mono history-chip border">
                                        Antrean #{{ $order->formatted_queue_number }}
                                    </span>
                                </div>
                            @endif
                            <div class="mt-0.5 text-[11px] text-zinc-400 flex items-center gap-1">
                                <span>📍 {{ $order->workshop?->name ?? 'SCA Audio Purwokerto' }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-4 text-xs text-zinc-400 whitespace-nowrap">
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-4 text-zinc-300">
                            @if ($order->isCustom())
                                <div class="font-medium text-white">{{ $order->customDetail?->custom_type_label ?? 'Custom Request' }}</div>
                                <div class="text-[11px] text-zinc-400 mt-0.5">🚗 {{ $order->customDetail?->vehicle_full_title ?? '-' }}</div>
                            @else
                                <div>{{ $order->items_count }} item</div>
                                @if ($primaryItem = $order->items->first())
                                    <div class="text-[11px] text-zinc-400 truncate max-w-[200px] mt-0.5">{{ $primaryItem->item_name }}</div>
                                @endif
                            @endif
                        </td>
                        <td class="px-4 py-4">
                            @if ($order->isCustom())
                                <span class="rounded bg-purple-500/15 border border-purple-500/30 px-2 py-0.5 text-xs font-semibold text-purple-300">
                                    Custom
                                </span>
                            @elseif ($order->isHybrid())
                                <span class="rounded history-chip px-2 py-0.5 text-xs font-semibold history-accent">
                                    Hybrid
                                </span>
                            @elseif ($order->isProductOnly())
                                <span class="rounded bg-sky-500/15 px-2 py-0.5 text-xs font-semibold text-sky-400">
                                    Produk
                                </span>
                            @else
                                <span class="rounded bg-emerald-500/15 px-2 py-0.5 text-xs font-semibold text-emerald-400">
                                    Layanan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-4 font-semibold whitespace-nowrap">
                            @if ($order->isCustom() && !$order->isPriceDetermined())
                                <span class="history-accent text-xs italic font-normal">Menunggu Penawaran</span>
                            @else
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            @endif
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium border {{ $order->status_badge_class }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">
                            @if ($order->payment)
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-medium border {{ $order->payment->status_badge_class }}">
                                    {{ $order->payment->status_label }}
                                </span>
                            @elseif ($order->isProductOrder())
                                <span class="rounded-full bg-sky-500/15 border border-sky-500/30 px-2.5 py-0.5 text-xs text-sky-300">
                                    Bayar di Bengkel
                                </span>
                            @elseif ($order->isCustom())
                                <span class="rounded-full bg-zinc-800/80 border border-white/10 px-2.5 py-0.5 text-xs text-zinc-400">
                                    Belum Ditentukan
                                </span>
                            @else
                                <span class="rounded-full bg-zinc-800 border border-white/10 px-2.5 py-0.5 text-xs text-zinc-400">
                                    Menunggu Pembayaran
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-right whitespace-nowrap space-x-1">
                            @if ($order->payment && $order->payment->isPaid())
                                <a href="{{ route('orders.document', $order) }}" target="_blank" rel="noopener noreferrer" class="rounded bg-emerald-500/20 border border-emerald-500/30 px-2.5 py-1 text-xs font-semibold text-emerald-300 hover:bg-emerald-400 hover:text-zinc-950 transition inline-flex items-center gap-1" title="Unduh Nota & Tiket Pengambilan (PDF)">
                                    <span>📄</span> Unduh Nota &amp; Tiket
                                </a>
                            @elseif ($order->isServiceOrder() && (!$order->payment || !$order->payment->isPaid()))
                                <a href="{{ route('payment.show', $order) }}" class="rounded history-secondary border px-2.5 py-1 text-xs font-semibold  transition">
                                    Bayar Pesanan
                                </a>
                            @endif
                            <a href="{{ route('orders.show', $order) }}" class="rounded border border-white/10 px-2.5 py-1 text-xs text-zinc-300 hover:bg-white/5 hover:text-white transition">
                                Rincian &rarr;
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Mobile Card List View --}}
    <div class="block md:hidden space-y-3.5">
        @foreach ($orders as $order)
            <div class="rounded-xl border border-white/10 history-panel p-4 space-y-3">
                <div class="flex items-start justify-between gap-2 border-b border-white/5 pb-2.5">
                    <div>
                        <span class="font-mono font-bold history-accent text-sm block">
                            {{ $order->order_number }}
                        </span>
                        @if ($order->queue_number)
                            <span class="mt-1 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold font-mono history-chip border">
                                Antrean #{{ $order->formatted_queue_number }}
                            </span>
                        @endif
                        <span class="text-[11px] text-zinc-400 block mt-0.5">
                            📍 {{ $order->workshop?->name ?? 'SCA Audio Purwokerto' }}
                        </span>
                        <span class="text-[11px] text-zinc-500 block mt-0.5">
                            {{ $order->created_at->format('d/m/Y H:i') }} WIB
                        </span>
                    </div>
                    @if ($order->isCustom())
                        <span class="rounded bg-purple-500/15 border border-purple-500/30 px-2 py-0.5 text-[10px] font-semibold text-purple-300">
                            Custom
                        </span>
                    @elseif ($order->isHybrid())
                        <span class="rounded history-chip px-2 py-0.5 text-[10px] font-semibold history-accent">
                            Hybrid
                        </span>
                    @elseif ($order->isProductOnly())
                        <span class="rounded bg-sky-500/15 px-2 py-0.5 text-[10px] font-semibold text-sky-400">
                            Produk
                        </span>
                    @else
                        <span class="rounded bg-emerald-500/15 px-2 py-0.5 text-[10px] font-semibold text-emerald-400">
                            Layanan
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div>
                        <span class="text-zinc-500 block">Kategori / Item:</span>
                        <span class="text-zinc-200 font-medium">
                            @if ($order->isCustom())
                                {{ $order->customDetail?->custom_type_label ?? 'Custom' }}
                            @else
                                {{ $order->items_count }} item
                            @endif
                        </span>
                    </div>
                    <div>
                        <span class="text-zinc-500 block">Total Pesanan:</span>
                        @if ($order->isCustom() && !$order->isPriceDetermined())
                            <span class="history-accent font-medium italic text-[11px]">Menunggu Penawaran</span>
                        @else
                            <span class="history-accent font-bold">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>

                @if ($order->isCustom())
                    <div class="text-xs bg-zinc-950/60 p-2 rounded-lg border border-white/5 text-zinc-300 space-y-0.5">
                        <span class="text-zinc-500 block text-[10px] uppercase font-semibold">Kendaraan:</span>
                        <div class="font-medium">🚗 {{ $order->customDetail?->vehicle_full_title ?? '-' }}</div>
                    </div>
                @endif

                <div class="space-y-1.5 border-t border-white/5 pt-2.5 text-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-400">Pengambilan:</span>
                        <span class="text-zinc-200 font-medium">{{ $order->workshop?->name ?? 'SCA Audio Purwokerto' }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-400">Status Pesanan:</span>
                        <span class="rounded-full px-2 py-0.5 text-[10px] font-medium border {{ $order->status_badge_class }}">
                            {{ $order->status_label }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-zinc-400">Pembayaran:</span>
                        @if ($order->payment)
                            <span class="rounded-full px-2 py-0.5 text-[10px] font-medium border {{ $order->payment->status_badge_class }}">
                                {{ $order->payment->status_label }}
                            </span>
                        @elseif ($order->isProductOrder())
                            <span class="rounded-full bg-sky-500/15 border border-sky-500/30 px-2 py-0.5 text-[10px] text-sky-300">
                                Bayar di Bengkel
                            </span>
                        @elseif ($order->isCustom())
                            <span class="rounded-full bg-zinc-800/80 border border-white/10 px-2 py-0.5 text-[10px] text-zinc-400">
                                Belum Ditentukan
                            </span>
                        @else
                            <span class="rounded-full bg-zinc-800 border border-white/10 px-2 py-0.5 text-[10px] text-zinc-400">
                                Menunggu Pembayaran
                            </span>
                        @endif
                    </div>
                </div>

                @if ($order->isServiceOrder() && (!$order->payment || !$order->payment->isPaid()))
                    <div class="text-[10px] text-zinc-400 italic text-center py-1 bg-zinc-950/40 rounded border border-white/5">
                        Nota &amp; tiket tersedia setelah pembayaran diverifikasi.
                    </div>
                @elseif ($order->isCustom() && !$order->isPriceDetermined())
                    <div class="text-[10px] history-accent italic text-center py-1 history-chip rounded border">
                        Menunggu review &amp; penawaran biaya dari tim teknisi SCA Audio.
                    </div>
                @endif

                <div class="pt-2 flex flex-col sm:flex-row gap-2">
                    @if ($order->payment && $order->payment->isPaid())
                        <a href="{{ route('orders.document', $order) }}" target="_blank" rel="noopener noreferrer" class="flex-1 text-center rounded bg-emerald-500/20 border border-emerald-500/30 px-3 py-2 text-xs font-semibold text-emerald-300 hover:bg-emerald-400 hover:text-zinc-950 transition inline-flex items-center justify-center gap-1.5">
                            <span>📄</span> Unduh Nota &amp; Tiket (PDF)
                        </a>
                    @elseif ($order->isServiceOrder() && (!$order->payment || !$order->payment->isPaid()))
                        <a href="{{ route('payment.show', $order) }}" class="flex-1 text-center rounded history-secondary border px-3 py-2 text-xs font-semibold  transition">
                            Bayar Pesanan
                        </a>
                    @endif
                    <a href="{{ route('orders.show', $order) }}" class="flex-1 text-center rounded border border-white/10 px-3 py-2 text-xs text-zinc-300 hover:bg-white/5 hover:text-white transition">
                        Rincian Pesanan &rarr;
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endif
</div>
@endsection
