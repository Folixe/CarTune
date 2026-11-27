@extends('layouts.admin')
@section('title', 'Verifikasi Pembayaran')

@section('content')
<style>
    /* Override Admin Main Wrapper to match Light Canvas Design */
    #admin-main-wrapper {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #admin-default-header {
        display: none !important;
    }

    .sca-admin-payments {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        color: #141414;
        max-width: 1220px;
    }

    /* Header */
    .sca-eyebrow {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #3B6E14;
        margin-bottom: 6px;
    }
    .sca-page-title {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #11120F;
        line-height: 1.15;
        margin-bottom: 6px;
    }
    .sca-page-subtitle {
        font-size: 13.5px;
        color: #6B6C66;
        line-height: 1.5;
    }

    /* Top 4 Stat Cards */
    .sca-stat-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 16px;
        margin-top: 22px;
        margin-bottom: 22px;
    }
    @media (min-width: 640px) {
        .sca-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .sca-stat-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }
    .sca-stat-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 16px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 118px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        text-decoration: none;
        transition: border-color 0.15s ease, transform 0.15s ease;
    }
    .sca-stat-card:hover {
        border-color: #C7C9BE;
    }
    .sca-stat-card.is-active {
        border-color: #11120F;
        box-shadow: 0 0 0 1px #11120F;
    }
    .sca-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #6B6C66;
        margin-bottom: 8px;
    }
    .sca-stat-value {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #11120F;
        line-height: 1.1;
        margin-bottom: 10px;
    }
    .sca-stat-meta {
        font-size: 11.5px;
        font-weight: 700;
        color: #2D6A23;
    }

    /* Main Table Card */
    .sca-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 22px 24px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }

    /* Toolbar: Search & Filter Tabs */
    .sca-toolbar {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 18px;
    }
    @media (min-width: 1024px) {
        .sca-toolbar {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }

    .sca-search-form {
        position: relative;
        width: 100%;
        max-width: 360px;
    }
    .sca-search-input {
        width: 100%;
        background-color: #F4F5ED;
        border: 1px solid #EAECE3;
        border-radius: 10px;
        padding: 9px 14px 9px 34px;
        font-size: 12.5px;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .sca-search-input::placeholder {
        color: #888A82;
    }
    .sca-search-input:focus {
        border-color: #B9BCAD;
        background-color: #FFFFFF;
    }
    .sca-search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #888A82;
        pointer-events: none;
    }

    /* Status Filter Tabs */
    .sca-filter-tabs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .sca-tab-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 84px;
        padding: 8px 14px;
        border-radius: 9px;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #E3E5DC;
        background-color: #FFFFFF;
        color: #252622;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .sca-tab-btn:hover {
        background-color: #F4F5ED;
        border-color: #D2D4C9;
    }
    .sca-tab-btn.is-active {
        background-color: #0B0B0B;
        border-color: #0B0B0B;
        color: #D2FF28;
    }

    /* Secondary Method Filter Bar */
    .sca-subfilter-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding-bottom: 14px;
        margin-bottom: 6px;
        border-bottom: 1px solid #EFEFE9;
    }
    .sca-type-pills {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }
    .sca-type-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        background: #F4F5ED;
        color: #5C5E57;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }
    .sca-type-pill:hover {
        color: #141414;
        border-color: #DCDED4;
    }
    .sca-type-pill.is-active {
        background: #E8F3DC;
        color: #2C5E1A;
        border-color: #C7E3AD;
        font-weight: 700;
    }
    .sca-type-count {
        font-size: 10px;
        padding: 1px 5px;
        border-radius: 9999px;
        background: rgba(0,0,0,0.06);
    }

    /* Payments Table */
    .sca-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .sca-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .sca-table th {
        padding: 12px 12px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #7D7F78;
        border-bottom: 1px solid #EAECE4;
        white-space: nowrap;
    }
    .sca-table th:first-child,
    .sca-table td:first-child {
        padding-left: 4px;
    }
    .sca-table th:last-child,
    .sca-table td:last-child {
        padding-right: 4px;
        text-align: right;
    }
    .sca-table td {
        padding: 18px 12px;
        font-size: 12.5px;
        color: #141414;
        border-bottom: 1px solid #EFEFE9;
        vertical-align: middle;
    }
    .sca-table tbody tr:last-child td {
        border-bottom: 1px solid #EFEFE9;
    }
    .sca-table tbody tr:hover td {
        background-color: #FAFAF6;
    }

    /* Typography inside table */
    .sca-col-receipt {
        font-weight: 800;
        color: #11120F;
        font-size: 12.5px;
        letter-spacing: -0.01em;
    }
    .sca-col-subtext {
        font-size: 11px;
        color: #7A7C74;
        margin-top: 2px;
    }
    .sca-col-muted {
        color: #6E7068;
        font-size: 12px;
    }
    .sca-col-amount {
        font-weight: 800;
        color: #11120F;
        font-size: 12.5px;
        white-space: nowrap;
    }

    /* Status Pill Badges */
    .sca-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 14px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
        white-space: nowrap;
        min-width: 82px;
    }
    .sca-badge-paid {
        background-color: #DEEPE0;
        background: #E2F1E1;
        color: #2B6132;
    }
    .sca-badge-pending {
        background: #FBF1CE;
        color: #7E5A17;
    }
    .sca-badge-waiting {
        background: #FBF1CE;
        color: #7E5A17;
    }
    .sca-badge-rejected {
        background: #FCE3E3;
        color: #982B2B;
    }

    /* Action Links */
    .sca-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }
    .sca-action-link {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        font-size: 11.5px;
        font-weight: 700;
        color: #2C5E1A;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.15s ease, transform 0.15s ease;
    }
    .sca-action-link:hover {
        color: #18380D;
        transform: translateX(2px);
    }
    .sca-action-secondary {
        font-size: 11px;
        font-weight: 600;
        color: #7A7C74;
        text-decoration: none;
        white-space: nowrap;
        transition: color 0.15s ease;
    }
    .sca-action-secondary:hover {
        color: #141414;
    }

    /* Bottom Info Card (Receipt contents) */
    .sca-receipt-info-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 20px 24px;
        margin-top: 18px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-receipt-info-title {
        font-size: 15px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .sca-receipt-info-list {
        font-size: 12px;
        color: #6E7068;
        line-height: 1.6;
        margin-bottom: 6px;
    }
    .sca-receipt-info-note {
        font-size: 12px;
        font-weight: 700;
        color: #2D6A23;
        line-height: 1.5;
    }
</style>

<div class="sca-admin-payments">
    {{-- Page Header --}}
    <div>
        <div class="sca-eyebrow">PAYMENT OPERATIONS</div>
        <h1 class="sca-page-title">Verifikasi Pembayaran</h1>
        <p class="sca-page-subtitle">Periksa referensi transaksi dan bukti pembayaran, ubah status verifikasi, serta cetak nota untuk pesanan yang telah dibayar.</p>
    </div>

    {{-- Top 4 Summary Cards --}}
    <div class="sca-stat-grid">
        <a href="{{ route('admin.payments.index', ['status' => 'paid', 'method' => $method, 'search' => request('search')]) }}"
           class="sca-stat-card {{ $status === 'paid' ? 'is-active' : '' }}">
            <div class="sca-stat-label">Paid online / Lunas</div>
            <div class="sca-stat-value">{{ number_format($counts['paid']) }}</div>
            <div class="sca-stat-meta">Settled transactions</div>
        </a>

        <a href="{{ route('admin.payments.index', ['status' => 'pending', 'method' => $method, 'search' => request('search')]) }}"
           class="sca-stat-card {{ $status === 'pending' ? 'is-active' : '' }}">
            <div class="sca-stat-label">Awaiting payment</div>
            <div class="sca-stat-value">{{ number_format($counts['pending']) }}</div>
            <div class="sca-stat-meta">Booking not yet paid</div>
        </a>

        <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification', 'method' => $method, 'search' => request('search')]) }}"
           class="sca-stat-card {{ $status === 'waiting_verification' ? 'is-active' : '' }}">
            <div class="sca-stat-label">Menunggu verifikasi</div>
            <div class="sca-stat-value">{{ number_format($counts['waiting_verification']) }}</div>
            <div class="sca-stat-meta">Menunggu konfirmasi bukti pembayaran</div>
        </a>

        <a href="{{ route('admin.payments.index', ['status' => 'rejected', 'method' => $method, 'search' => request('search')]) }}"
           class="sca-stat-card {{ $status === 'rejected' ? 'is-active' : '' }}">
            <div class="sca-stat-label">Pembayaran ditolak</div>
            <div class="sca-stat-value">{{ number_format($counts['rejected']) }}</div>
            <div class="sca-stat-meta">Requires admin / customer review</div>
        </a>
    </div>

    {{-- Main Card --}}
    <div class="sca-card">
        {{-- Search & Status Filter Toolbar --}}
        <div class="sca-toolbar">
            <form method="GET" action="{{ route('admin.payments.index') }}" class="sca-search-form">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="method" value="{{ $method }}">
                <svg class="sca-search-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Receipt ID, booking ID, customer"
                    class="sca-search-input"
                >
            </form>

            {{-- Status Filter Tabs --}}
            <div class="sca-filter-tabs">
                <a href="{{ route('admin.payments.index', ['status' => 'all', 'method' => $method, 'search' => request('search')]) }}"
                   class="sca-tab-btn {{ $status === 'all' ? 'is-active' : '' }}">
                    Semua ({{ $counts['all'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['status' => 'waiting_verification', 'method' => $method, 'search' => request('search')]) }}"
                   class="sca-tab-btn {{ $status === 'waiting_verification' ? 'is-active' : '' }}">
                    Menunggu Verifikasi ({{ $counts['waiting_verification'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['status' => 'paid', 'method' => $method, 'search' => request('search')]) }}"
                   class="sca-tab-btn {{ $status === 'paid' ? 'is-active' : '' }}">
                    Paid ({{ $counts['paid'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['status' => 'pending', 'method' => $method, 'search' => request('search')]) }}"
                   class="sca-tab-btn {{ $status === 'pending' ? 'is-active' : '' }}">
                    Pending ({{ $counts['pending'] }})
                </a>
                <a href="{{ route('admin.payments.index', ['status' => 'rejected', 'method' => $method, 'search' => request('search')]) }}"
                   class="sca-tab-btn {{ $status === 'rejected' ? 'is-active' : '' }}">
                    Ditolak ({{ $counts['rejected'] }})
                </a>
            </div>
        </div>

        {{-- Secondary Bar: Payment Method Filter & Reset --}}
        <div class="sca-subfilter-bar">
            <div class="sca-type-pills">
                <span style="font-size: 11px; font-weight: 700; color: #7D7F78; margin-right: 4px;">Metode Pembayaran:</span>
                <a href="{{ route('admin.payments.index', ['status' => $status, 'method' => 'all', 'search' => request('search')]) }}"
                   class="sca-type-pill {{ $method === 'all' ? 'is-active' : '' }}">
                    Semua Metode
                    <span class="sca-type-count">{{ $counts['all'] }}</span>
                </a>
                <a href="{{ route('admin.payments.index', ['status' => $status, 'method' => 'transfer', 'search' => request('search')]) }}"
                   class="sca-type-pill {{ $method === 'transfer' ? 'is-active' : '' }}">
                    Transfer Bank
                    <span class="sca-type-count">{{ $counts['transfer'] }}</span>
                </a>
                <a href="{{ route('admin.payments.index', ['status' => $status, 'method' => 'cash', 'search' => request('search')]) }}"
                   class="sca-type-pill {{ $method === 'cash' ? 'is-active' : '' }}">
                    Tunai / Cash
                    <span class="sca-type-count">{{ $counts['cash'] }}</span>
                </a>
            </div>

            @if(request('search') || $method !== 'all' || $status !== 'all')
                <div class="sca-type-pills">
                    <a href="{{ route('admin.payments.index') }}"
                       class="sca-type-pill" style="color: #982B2B; background: #FCE3E3;">
                        Reset Filter &times;
                    </a>
                </div>
            @endif
        </div>

        {{-- Payments Table --}}
        @if ($payments->isEmpty())
            <div style="padding: 56px 20px; text-align: center;">
                <p style="font-size: 14px; font-weight: 700; color: #4A4B46; margin-bottom: 4px;">Tidak ada data pembayaran yang sesuai kriteria.</p>
                <p style="font-size: 12.5px; color: #85877F;">Coba ubah filter status, metode pembayaran, atau kata kunci pencarian.</p>
            </div>
        @else
            <div class="sca-table-wrap">
                <table class="sca-table">
                    <thead>
                        <tr>
                            <th>RECEIPT / BOOKING</th>
                            <th>CUSTOMER</th>
                            <th>METHOD</th>
                            <th>AMOUNT</th>
                            <th>PAYMENT STATUS</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payments as $payment)
                            @php
                                $order = $payment->order;
                                $receiptCode = 'INV-' . str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT);
                                $bookingNumber = $order?->order_number ?? '-';
                                $customerName = $order?->customer_name ?? ($order?->user?->name ?? 'Pelanggan');
                                $customerContact = $order?->customer_phone ?: ($order?->user?->email ?? '');

                                // Method display
                                if ($payment->isCash()) {
                                    $methodTitle = 'Tunai (Cash)';
                                    $methodDetail = 'Kasir Bengkel';
                                } else {
                                    $bankLabel = $payment->bank_name ?: ($payment->bankAccount->bank_name ?? 'Bank');
                                    $methodTitle = 'Transfer ' . $bankLabel;
                                    $methodDetail = $payment->account_number
                                        ? $payment->account_number . ($payment->proof_path ? ' · Ada Bukti' : '')
                                        : ($payment->proof_path ? 'Ada Bukti Transfer' : 'Belum unggah bukti');
                                }

                                // Status badge mapping matching screenshot
                                if ($payment->isPaid()) {
                                    $badgeClass = 'sca-badge-paid';
                                    $badgeText = 'Paid';
                                } elseif ($payment->isWaitingVerification()) {
                                    $badgeClass = 'sca-badge-waiting';
                                    $badgeText = 'Pending · Verifikasi';
                                } elseif ($payment->isRejected()) {
                                    $badgeClass = 'sca-badge-rejected';
                                    $badgeText = 'Rejected';
                                } else {
                                    $badgeClass = 'sca-badge-pending';
                                    $badgeText = 'Pending';
                                }

                                $timestampInfo = $payment->paid_at
                                    ? $payment->paid_at->format('d M Y · H:i')
                                    : ($payment->created_at ? $payment->created_at->format('d M Y · H:i') : '');
                            @endphp
                            <tr>
                                {{-- RECEIPT / BOOKING --}}
                                <td>
                                    <div class="sca-col-receipt">
                                        {{ $receiptCode }} &middot; {{ $bookingNumber }}
                                    </div>
                                    <div class="sca-col-subtext">
                                        @if ($order?->queue_number)
                                            <span>Antrean #{{ $order->formatted_queue_number }}</span>
                                            @if ($order->service_date)
                                                <span>&middot; {{ \Carbon\Carbon::parse($order->service_date)->format('d M Y') }}</span>
                                            @endif
                                        @elseif ($timestampInfo)
                                            <span>{{ $timestampInfo }}</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- CUSTOMER --}}
                                <td>
                                    <div style="font-weight: 600; color: #3D3E39; font-size: 12.5px;">{{ $customerName }}</div>
                                    @if ($customerContact)
                                        <div class="sca-col-subtext">{{ $customerContact }}</div>
                                    @endif
                                </td>

                                {{-- METHOD --}}
                                <td>
                                    <div class="sca-col-muted" style="font-weight: 600; color: #484A43;">{{ $methodTitle }}</div>
                                    <div class="sca-col-subtext">{{ $methodDetail }}</div>
                                </td>

                                {{-- AMOUNT --}}
                                <td>
                                    <div class="sca-col-amount">
                                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </div>
                                </td>

                                {{-- PAYMENT STATUS --}}
                                <td>
                                    <span class="sca-badge {{ $badgeClass }}" title="{{ $payment->status_label }}">
                                        {{ $badgeText }}
                                    </span>
                                </td>

                                {{-- ACTION --}}
                                <td>
                                    <div class="sca-action-group">
                                        @if ($payment->isPaid() && $order)
                                            <a href="{{ route('orders.document', $order) }}"
                                               target="_blank"
                                               rel="noopener"
                                               class="sca-action-link">
                                                Cetak nota <span>&rarr;</span>
                                            </a>
                                            <a href="{{ route('admin.payments.show', $payment) }}"
                                               class="sca-action-secondary">
                                                Detail
                                            </a>
                                        @else
                                            <a href="{{ route('admin.payments.show', $payment) }}"
                                               class="sca-action-link">
                                                Periksa <span>&rarr;</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($payments->hasPages())
                <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid #EFEFE9;">
                    {{ $payments->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Bottom Receipt Contents Info Card --}}
    <div class="sca-receipt-info-card">
        <div class="sca-receipt-info-title">Receipt contents</div>
        <div class="sca-receipt-info-list">
            Pelanggan &amp; kendaraan &middot; ID pesanan &middot; Rincian layanan &amp; jasa pasang &middot; Referensi pembayaran (Transfer / Cash) &middot; Status Paid &middot; Total pembayaran.
        </div>
        <div class="sca-receipt-info-note">
            Nota menjadi bukti pembayaran dan acuan penyerahan produk atau pengerjaan di workshop; bukan untuk pengiriman kurir.
        </div>
    </div>
</div>
@endsection
