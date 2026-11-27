<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota & Tiket Pengambilan — {{ $order->order_number }}</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }

        body {
            font-family: 'DejaVu Sans', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.45;
            color: #27272a;
            margin: 0;
            padding: 0;
        }

        .page {
            position: relative;
            width: 100%;
        }

        .page-break {
            page-break-after: always;
        }

        /* Header Branding */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #e4e4e7;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .brand-title {
            font-size: 20px;
            font-weight: bold;
            color: #09090b;
            letter-spacing: 0.5px;
            margin: 0;
        }

        .brand-subtitle {
            font-size: 11px;
            font-weight: 600;
            color: #f59e0b;
            margin: 2px 0 4px 0;
        }

        .brand-contact {
            font-size: 9.5px;
            color: #71717a;
            line-height: 1.35;
        }

        .doc-badge {
            text-align: right;
            vertical-align: top;
        }

        .doc-type {
            font-size: 14px;
            font-weight: bold;
            color: #09090b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .doc-status {
            display: inline-block;
            margin-top: 5px;
            padding: 3px 10px;
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Metadata Two-Column Grid */
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }

        .meta-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 10px 12px;
            vertical-align: top;
        }

        .meta-box h4 {
            margin: 0 0 6px 0;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
        }

        .meta-row {
            margin-bottom: 3px;
            font-size: 10.5px;
        }

        .meta-label {
            color: #64748b;
            display: inline-block;
            width: 110px;
        }

        .meta-value {
            font-weight: 600;
            color: #0f172a;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .items-table th {
            background-color: #09090b;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 7px 10px;
            text-align: left;
        }

        .items-table th.text-right {
            text-align: right;
        }

        .items-table th.text-center {
            text-align: center;
        }

        .items-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e4e4e7;
            font-size: 10px;
            vertical-align: middle;
        }

        .items-table td.text-right {
            text-align: right;
        }

        .items-table td.text-center {
            text-align: center;
        }

        .item-type-badge {
            display: inline-block;
            padding: 1px 6px;
            font-size: 8.5px;
            font-weight: bold;
            border-radius: 3px;
            text-transform: uppercase;
        }

        .type-product {
            background-color: #e0f2fe;
            color: #0369a1;
        }

        .type-service {
            background-color: #fef3c7;
            color: #92400e;
        }

        /* Totals Area */
        .summary-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }

        .summary-notes {
            vertical-align: top;
            width: 55%;
            padding-right: 15px;
        }

        .summary-totals {
            vertical-align: top;
            width: 45%;
        }

        .notes-card {
            background-color: #fafafa;
            border: 1px solid #f4f4f5;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 9.5px;
            color: #52525b;
        }

        .notes-card strong {
            color: #18181b;
        }

        .totals-table {
            width: 100%;
            border-collapse: collapse;
        }

        .totals-table td {
            padding: 4px 6px;
            font-size: 10.5px;
        }

        .totals-table tr.total-row {
            border-top: 2px solid #09090b;
            font-size: 12px;
            font-weight: bold;
            color: #09090b;
        }

        .totals-table tr.total-row td {
            padding-top: 6px;
        }

        /* Payment Details Box */
        .payment-box {
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background-color: #f8fafc;
            padding: 10px 12px;
            margin-bottom: 14px;
        }

        .payment-box-title {
            font-size: 10.5px;
            font-weight: bold;
            color: #0f172a;
            margin: 0 0 6px 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .payment-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .payment-grid td {
            font-size: 10px;
            padding: 2px 0;
        }

        /* Page 1 Footer */
        .footer-note {
            border-top: 1px dashed #d4d4d8;
            padding-top: 8px;
            font-size: 8.5px;
            color: #71717a;
            text-align: center;
            line-height: 1.4;
        }

        /* ========================================================
           PAGE 2 — TIKET PENGAMBILAN (WORKSHOP PICKUP PASS)
           ======================================================== */
        .ticket-header {
            text-align: center;
            border-bottom: 2px solid #f59e0b;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .ticket-super {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #d97706;
            text-transform: uppercase;
            margin-bottom: 2px;
        }

        .ticket-title {
            font-size: 22px;
            font-weight: 900;
            color: #09090b;
            letter-spacing: 1px;
            margin: 0;
        }

        .ticket-subtitle {
            font-size: 10px;
            color: #71717a;
            margin-top: 3px;
        }

        /* Big Pickup Pass Box */
        .pickup-hero-card {
            border: 2px dashed #f59e0b;
            background-color: #fffbeb;
            border-radius: 10px;
            padding: 16px 20px;
            text-align: center;
            margin-bottom: 16px;
        }

        .pickup-hero-label {
            font-size: 11px;
            font-weight: 700;
            color: #b45309;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 4px;
        }

        .pickup-hero-code {
            font-family: 'DejaVu Sans', 'Courier New', monospace;
            font-size: 38px;
            font-weight: 900;
            color: #09090b;
            letter-spacing: 8px;
            margin: 6px 0;
        }

        .pickup-hero-instruction {
            font-size: 10px;
            color: #92400e;
            font-weight: 600;
        }

        /* Ticket Info Grid */
        .ticket-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .ticket-card {
            background-color: #ffffff;
            border: 1px solid #e4e4e7;
            border-radius: 8px;
            padding: 10px 14px;
            vertical-align: top;
            width: 48%;
        }

        .ticket-card h4 {
            margin: 0 0 6px 0;
            font-size: 10.5px;
            font-weight: bold;
            color: #09090b;
            text-transform: uppercase;
            border-bottom: 1px solid #f4f4f5;
            padding-bottom: 4px;
        }

        .ticket-card-content {
            font-size: 10px;
            line-height: 1.5;
            color: #3f3f46;
        }

        .ticket-card-content strong {
            color: #09090b;
        }

        /* Workshop Booking Card (if exists) */
        .workshop-schedule-card {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 14px;
        }

        .workshop-schedule-card h4 {
            margin: 0 0 6px 0;
            font-size: 11px;
            font-weight: bold;
            color: #166534;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Pickup Items Checklist Table */
        .pickup-items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .pickup-items-table th {
            background-color: #27272a;
            color: #ffffff;
            font-size: 9.5px;
            padding: 6px 10px;
            text-align: left;
            text-transform: uppercase;
        }

        .pickup-items-table td {
            padding: 6px 10px;
            border-bottom: 1px solid #e4e4e7;
            font-size: 10px;
        }

        .rules-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 8px 12px;
            font-size: 9px;
            color: #475569;
            line-height: 1.45;
            margin-top: 10px;
        }

        .rules-box ol {
            margin: 4px 0 0 16px;
            padding: 0;
        }
    </style>
</head>
<body>

    {{-- ======================================================== --}}
    {{-- BAGIAN 1 — NOTA PESANAN (INVOICE / RECEIPT)              --}}
    {{-- ======================================================== --}}
    <div class="page">
        {{-- Header Branding --}}
        <table class="header-table">
            <tr>
                <td style="width: 60%; vertical-align: top;">
                    <h1 class="brand-title">{{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}</h1>
                    <div class="brand-subtitle">{{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</div>
                    <div class="brand-contact">
                        {{ \App\Models\BusinessSetting::get('shop_address', 'Jl. Moch. Besar No. 12, Kutasari, Purwokerto, Jawa Tengah') }}<br>
                        Telepon/WA: {{ \App\Models\BusinessSetting::get('whatsapp_number', '0812-3456-7890') }} | Jam Operasional: {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB') }}
                    </div>
                </td>
                <td class="doc-badge" style="width: 40%;">
                    <div class="doc-type">Nota Pesanan</div>
                    <div style="font-size: 9.5px; color: #71717a; margin-top: 2px;">
                        No: <strong style="color: #09090b; font-size: 11px;">{{ $order->order_number }}</strong>
                    </div>
                    @if ($order->queue_number)
                        <div style="font-size: 10px; color: #d97706; margin-top: 3px; font-weight: bold;">
                            No. Antrean: <strong style="font-family: monospace; font-size: 13px; color: #09090b;">#{{ $order->formatted_queue_number }}</strong>
                        </div>
                    @endif
                    <div class="doc-status">
                        LUNAS &bull; TERVERIFIKASI
                    </div>
                </td>
            </tr>
        </table>

        {{-- Metadata Order & Customer --}}
        <table class="meta-table">
            <tr>
                <td class="meta-box" style="width: 48%;">
                    <h4>Informasi Pesanan</h4>
                    <div class="meta-row">
                        <span class="meta-label">Nomor Pesanan:</span>
                        <span class="meta-value">{{ $order->order_number }}</span>
                    </div>
                    @if ($order->queue_number)
                        <div class="meta-row">
                            <span class="meta-label">Nomor Antrean:</span>
                            <span class="meta-value" style="color: #d97706; font-weight: bold;">#{{ $order->formatted_queue_number }}</span>
                        </div>
                        <div class="meta-row">
                            <span class="meta-label">Tanggal Layanan:</span>
                            <span class="meta-value">{{ \Carbon\Carbon::parse($order->service_date ?: $order->workshopBooking?->booking_date)->translatedFormat('d F Y') }}</span>
                        </div>
                    @endif
                    <div class="meta-row">
                        <span class="meta-label">Tanggal Pesanan:</span>
                        <span class="meta-value">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Status Pesanan:</span>
                        <span class="meta-value">{{ $order->status_label }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Lokasi Pengerjaan:</span>
                        <span class="meta-value" style="color: #16a34a;">Workshop SCA Audio</span>
                    </div>
                </td>
                <td style="width: 4%;"></td>
                <td class="meta-box" style="width: 48%;">
                    <h4>Informasi Pelanggan</h4>
                    <div class="meta-row">
                        <span class="meta-label">Nama Pelanggan:</span>
                        <span class="meta-value">{{ $order->customer_name }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">No. WhatsApp / Telp:</span>
                        <span class="meta-value">{{ $order->customer_phone ?: ($order->user?->phone ?? '-') }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Email Akun:</span>
                        <span class="meta-value">{{ $order->user?->email ?? '-' }}</span>
                    </div>
                    <div class="meta-row">
                        <span class="meta-label">Lokasi Workshop:</span>
                        <span class="meta-value">SCA Audio Purwokerto</span>
                    </div>
                </td>
            </tr>
        </table>

        {{-- Tabel Item Pesanan (Historical Snapshot) --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;" class="text-center">No</th>
                    <th style="width: 48%;">Jasa / Layanan</th>
                    <th style="width: 14%;" class="text-center">Tipe</th>
                    <th style="width: 8%;" class="text-center">Qty</th>
                    <th style="width: 12%;" class="text-right">Harga</th>
                    <th style="width: 13%;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $item->item_name }}</strong>
                        </td>
                        <td class="text-center">
                            @if ($item->isProduct())
                                <span class="item-type-badge type-product">Produk</span>
                            @else
                                <span class="item-type-badge type-service">Layanan / Jasa</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Subtotal & Total --}}
        <table class="summary-table">
            <tr>
                <td class="summary-notes">
                    @if ($order->notes)
                        <div class="notes-card">
                            <strong>Catatan Pemesan:</strong><br>
                            {{ $order->notes }}
                        </div>
                    @else
                        <div class="notes-card">
                            <strong>Informasi Pengerjaan Workshop:</strong><br>
                            Layanan dikerjakan langsung oleh teknisi profesional di workshop SCA Audio Purwokerto sesuai jadwal yang telah dikonfirmasi.
                        </div>
                    @endif
                </td>
                <td class="summary-totals">
                    <table class="totals-table">
                        <tr>
                            <td class="meta-label">Subtotal Layanan:</td>
                            <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total Tagihan:</td>
                            <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Payment Details Snapshot --}}
        @if ($payment)
            <div class="payment-box">
                <div class="payment-box-title">Rincian Pembayaran (Terverifikasi)</div>
                <table class="payment-grid">
                    <tr>
                        <td style="width: 25%; color: #64748b;">Metode Pembayaran:</td>
                        <td style="width: 25%; font-weight: bold;">{{ $payment->method_label }}</td>
                        <td style="width: 25%; color: #64748b;">Status Pembayaran:</td>
                        <td style="width: 25%; font-weight: bold; color: #166534;">{{ $payment->status_label }}</td>
                    </tr>
                    <tr>
                        <td style="color: #64748b;">Jumlah Dibayar:</td>
                        <td style="font-weight: bold;">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td style="color: #64748b;">Waktu Verifikasi:</td>
                        <td style="font-weight: bold;">
                            {{ $payment->verified_at ? $payment->verified_at->translatedFormat('d M Y, H:i') . ' WIB' : ($payment->paid_at ? $payment->paid_at->translatedFormat('d M Y, H:i') . ' WIB' : '-') }}
                        </td>
                    </tr>
                    @if ($payment->isTransfer())
                        <tr>
                            <td style="color: #64748b;">Bank Tujuan:</td>
                            <td style="font-weight: bold;">{{ $payment->bank_name ?: '-' }}</td>
                            <td style="color: #64748b;">No. Rekening / A.N:</td>
                            <td style="font-weight: bold;">{{ $payment->account_number ?: '-' }} ({{ $payment->account_name ?: '-' }})</td>
                        </tr>
                    @endif
                </table>
            </div>
        @endif

        {{-- Footer Nota --}}
        <div class="footer-note">
            Nota ini merupakan bukti transaksi pembayaran yang sah di CarTune SCA.<br>
            Untuk informasi jadwal pengerjaan dan serah terima kendaraan di bengkel, silakan gunakan <strong>Tiket Pengerjaan Workshop</strong> pada halaman berikutnya.
        </div>
    </div>

    {{-- Page Break --}}
    <div class="page-break"></div>

    {{-- ======================================================== --}}
    {{-- BAGIAN 2 — TIKET & INFORMASI PENGERJAAN WORKSHOP         --}}
    {{-- ======================================================== --}}
    <div class="page">
        {{-- Ticket Header --}}
        <div class="ticket-header">
            <div class="ticket-super">CarTune SCA &bull; Workshop Service Ticket</div>
            <h2 class="ticket-title">TIKET PENGERJAAN WORKSHOP</h2>
            <div class="ticket-subtitle">Tunjukkan lembar tiket ini kepada staf bengkel saat kedatangan atau serah terima pengerjaan</div>
        </div>

        @if ($order->queue_number)
            {{-- Big Daily Queue Number Card --}}
            <div style="border: 2px solid #f59e0b; background-color: #fffbeb; border-radius: 10px; padding: 14px 20px; text-align: center; margin-bottom: 14px;">
                <div style="font-size: 11px; font-weight: bold; color: #b45309; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 3px;">
                    NOMOR ANTREAN LAYANAN WORKSHOP
                </div>
                <div style="font-family: 'DejaVu Sans', 'Courier New', monospace; font-size: 38px; font-weight: 900; color: #09090b; letter-spacing: 6px; margin: 4px 0;">
                    #{{ $order->formatted_queue_number }}
                </div>
                <div style="font-size: 10px; color: #92400e; font-weight: 600;">
                    Tanggal Layanan: <strong>{{ \Carbon\Carbon::parse($order->service_date ?: $order->workshopBooking?->booking_date)->translatedFormat('l, d F Y') }}</strong> &bull; Nomor Order: <strong>{{ $order->order_number }}</strong>
                </div>
            </div>
        @endif

        {{-- Hero Identification Card --}}
        <div class="pickup-hero-card">
            <div class="pickup-hero-label">IDENTITAS PEMESAN LAYANAN</div>
            <div class="pickup-hero-name" style="font-size: 20px; font-weight: 800; color: #09090b; margin: 4px 0;">
                {{ $order->customer_name }}
            </div>
            <div class="pickup-hero-instruction">
                No. HP / WhatsApp: <strong>{{ $order->customer_phone ?: ($order->user?->phone ?? '-') }}</strong> &bull; No. Pesanan: <strong>{{ $order->order_number }}</strong> &bull; Status: <strong>LUNAS</strong>
            </div>
        </div>

        {{-- Two-Column Ticket Info Grid --}}
        <table class="ticket-grid">
            <tr>
                <td class="ticket-card">
                    <h4>Identitas Pelanggan</h4>
                    <div class="ticket-card-content">
                        <strong>Nama Pemesan:</strong><br>
                        {{ $order->customer_name }}<br><br>
                        @if ($order->queue_number)
                            <strong>Nomor Antrean:</strong><br>
                            <span style="font-family: monospace; font-size: 12px; font-weight: bold; color: #d97706;">#{{ $order->formatted_queue_number }}</span> (Tgl Layanan: {{ \Carbon\Carbon::parse($order->service_date ?: $order->workshopBooking?->booking_date)->translatedFormat('d/m/Y') }})<br><br>
                        @endif
                        <strong>No. WhatsApp / Telepon:</strong><br>
                        {{ $order->customer_phone ?: ($order->user?->phone ?? '-') }}<br><br>
                        <strong>Tanggal Pesanan:</strong><br>
                        {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </div>
                </td>
                <td style="width: 4%;"></td>
                <td class="ticket-card">
                    <h4>Lokasi Workshop Pengerjaan</h4>
                    <div class="ticket-card-content">
                        <strong>{{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} — {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}</strong><br>
                        📍 {{ \App\Models\BusinessSetting::get('shop_address', 'Jl. Moch. Besar No. 12, Kutasari, Purwokerto, Jawa Tengah') }}<br><br>
                        <strong>Jam Operasional:</strong><br>
                        {{ \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB') }}<br><br>
                        <strong>Kontak Bengkel:</strong><br>
                        WhatsApp: {{ \App\Models\BusinessSetting::get('whatsapp_number', '0812-3456-7890') }}
                    </div>
                </td>
            </tr>
        </table>

        {{-- Workshop Scheduling Info (if order includes workshop service) --}}
        @if ($order->workshopBooking)
            <div class="workshop-schedule-card">
                <h4>📅 Informasi Pengerjaan Workshop (Jasa Audio)</h4>
                <table style="width: 100%; font-size: 10px; border-collapse: collapse;">
                    <tr>
                        <td style="width: 25%; color: #166534; font-weight: 600;">Jasa / Layanan:</td>
                        <td style="width: 75%; font-weight: bold; color: #09090b;">{{ $order->workshopBooking->service_name }}</td>
                    </tr>
                    <tr>
                        <td style="color: #166534; font-weight: 600;">Tanggal Pengerjaan:</td>
                        <td style="font-weight: bold; color: #09090b;">{{ $order->workshopBooking->date_range_label }}</td>
                    </tr>
                    @if ($order->workshopBooking->duration_days)
                        <tr>
                            <td style="color: #166534; font-weight: 600;">Estimasi Durasi:</td>
                            <td style="font-weight: bold; color: #09090b;">{{ $order->workshopBooking->duration_days }} Hari ({{ $order->workshopBooking->time_range }})</td>
                        </tr>
                    @endif
                    @if ($order->workshopBooking->vehicle_type)
                        <tr>
                            <td style="color: #166534; font-weight: 600;">Kendaraan:</td>
                            <td style="font-weight: bold; color: #09090b;">{{ $order->workshopBooking->vehicle_type }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        @endif

        {{-- Checklist Jasa yang Dikerjakan --}}
        <div style="margin-top: 10px;">
            <div style="font-size: 11px; font-weight: bold; color: #09090b; margin-bottom: 6px; text-transform: uppercase;">
                Daftar Jasa / Layanan Pengerjaan:
            </div>
            <table class="pickup-items-table">
                <thead>
                    <tr>
                        <th style="width: 8%; text-align: center;">Cek</th>
                        <th style="width: 62%;">Nama Jasa / Layanan</th>
                        <th style="width: 15%; text-align: center;">Tipe</th>
                        <th style="width: 15%; text-align: center;">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td style="text-align: center; font-size: 13px;">[ &nbsp; ]</td>
                            <td><strong>{{ $item->item_name }}</strong></td>
                            <td style="text-align: center;">{{ $item->isProduct() ? 'Produk' : 'Jasa Workshop' }}</td>
                            <td style="text-align: center; font-weight: bold;">{{ $item->quantity }} layanan</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Tanda Tangan & Serah Terima --}}
        <table style="width: 100%; margin-top: 18px; border-collapse: collapse;">
            <tr>
                <td style="width: 45%; text-align: center; font-size: 10px; color: #52525b; vertical-align: top;">
                    Pelanggan Pemesan,<br><br><br><br>
                    ( <strong>{{ $order->customer_name }}</strong> )
                </td>
                <td style="width: 10%;"></td>
                <td style="width: 45%; text-align: center; font-size: 10px; color: #52525b; vertical-align: top;">
                    Staf / Teknisi Bengkel SCA,<br><br><br><br>
                    ( .................................................. )
                </td>
            </tr>
        </table>

        {{-- Ketentuan Pengerjaan --}}
        <div class="rules-box">
            <strong>Petunjuk & Ketentuan Pengerjaan Workshop:</strong>
            <ol>
                <li>Tiket ini merupakan tanda bukti sah pemesanan layanan workshop yang telah lunas diverifikasi.</li>
                <li>Harap datang ke bengkel sesuai tanggal pengerjaan yang tertera di atas.</li>
                <li>Saat kedatangan atau serah terima kendaraan, cukup sebutkan <strong>Nama Pelanggan</strong> atau <strong>Nomor WhatsApp</strong> dan <strong>Nomor Pesanan</strong> yang tertera.</li>
            </ol>
        </div>
    </div>

</body>
</html>
