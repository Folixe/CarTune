<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota & Tiket Pengambilan — {{ $order->order_number }}</title>
    @php
        $shopName = \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA');
        $shopTagline = \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto');
        $shopAddress = \App\Models\BusinessSetting::get('shop_address', 'Jl. Moch. Besar No. 12, Kutasari, Purwokerto, Jawa Tengah');
        $shopWhatsapp = \App\Models\BusinessSetting::get('whatsapp_number', '0812-3456-7890');
        $operatingHours = \App\Models\BusinessSetting::get('operating_hours', 'Senin – Sabtu, 08:30 – 17:00 WIB');
        $customerPhone = $order->customer_phone ?: ($order->user?->phone ?? '-');
        $serviceDate = $order->queue_number
            ? \Carbon\Carbon::parse($order->service_date ?: $order->workshopBooking?->booking_date)
            : null;
    @endphp
    <style>
        /* A4 portrait, normal reading sizes (pt) and CarTune brand palette:
           ink #141414, lime #D2FF28, olive #556614, cream #F4F5EC. */
        @page {
            size: a4 portrait;
            margin: 13mm 15mm 12mm 15mm;
        }

        body {
            font-family: 'DejaVu Sans', Helvetica, Arial, sans-serif;
            font-size: 9.5pt;
            line-height: 1.3;
            color: #24271D;
            margin: 0;
            padding: 0;
        }

        table {
            border-collapse: collapse;
        }

        .page-break {
            page-break-after: always;
        }

        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .muted { color: #66665E; }

        /* Header */
        .brand-bar {
            width: 100%;
            background-color: #141414;
            color: #FFFFFF;
        }

        .brand-bar td {
            padding: 10pt 12pt;
            vertical-align: middle;
        }

        .brand-title {
            font-size: 17pt;
            font-weight: bold;
            color: #D2FF28;
            margin: 0;
            letter-spacing: 0.3pt;
        }

        .brand-subtitle {
            font-size: 9.5pt;
            font-weight: bold;
            color: #FFFFFF;
            margin-top: 1pt;
        }

        .brand-contact {
            font-size: 8pt;
            color: #C9CBC0;
            margin-top: 3pt;
            line-height: 1.4;
        }

        .doc-type {
            font-size: 13pt;
            font-weight: bold;
            color: #FFFFFF;
            text-transform: uppercase;
            letter-spacing: 1pt;
        }

        .doc-number {
            font-size: 9pt;
            color: #C9CBC0;
            margin-top: 2pt;
        }

        .doc-number strong {
            color: #FFFFFF;
            font-size: 10pt;
        }

        .doc-status {
            display: inline-block;
            margin-top: 6pt;
            padding: 3pt 9pt;
            background-color: #D2FF28;
            color: #141414;
            border-radius: 3pt;
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.5pt;
        }

        .accent-rule {
            height: 4pt;
            background-color: #D2FF28;
            margin-bottom: 12pt;
        }

        .section-title {
            font-size: 9pt;
            font-weight: bold;
            color: #556614;
            text-transform: uppercase;
            letter-spacing: 0.8pt;
            margin: 0 0 6pt 0;
        }

        /* Metadata */
        .meta-table {
            width: 100%;
            margin-bottom: 12pt;
        }

        .meta-box {
            background-color: #F7F7F2;
            border: 1pt solid #D8DACD;
            padding: 8pt 10pt;
            vertical-align: top;
            width: 48%;
        }

        .meta-row {
            width: 100%;
            font-size: 9pt;
        }

        .meta-row td {
            padding: 1pt 0;
            vertical-align: top;
        }

        .meta-label {
            color: #66665E;
            width: 34%;
            white-space: nowrap;
        }

        .meta-value {
            font-weight: bold;
            color: #141414;
        }

        /* Items */
        .items-table {
            width: 100%;
            margin-bottom: 14pt;
        }

        .items-table th {
            background-color: #141414;
            color: #FFFFFF;
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5pt;
            padding: 7pt 8pt;
            text-align: left;
        }

        .items-table td {
            padding: 6pt 8pt;
            border-bottom: 1pt solid #E6E7DF;
            font-size: 9pt;
            vertical-align: middle;
        }

        .items-table th.text-right,
        .items-table td.text-right { text-align: right; }

        .items-table th.text-center,
        .items-table td.text-center { text-align: center; }

        .item-type-badge {
            display: inline-block;
            padding: 1pt 6pt;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 2pt;
            text-transform: uppercase;
        }

        .type-product {
            background-color: #E5E6DD;
            color: #3A3D33;
        }

        .type-service {
            background-color: #EEF6D0;
            color: #556614;
        }

        /* Totals */
        .summary-table {
            width: 100%;
            margin-bottom: 12pt;
        }

        .summary-notes {
            vertical-align: top;
            width: 55%;
            padding-right: 14pt;
        }

        .summary-totals {
            vertical-align: top;
            width: 45%;
        }

        .notes-card {
            background-color: #F7F7F2;
            border-left: 3pt solid #D2FF28;
            padding: 8pt 10pt;
            font-size: 9pt;
            color: #3A3D33;
        }

        .notes-card strong {
            color: #141414;
        }

        .totals-table {
            width: 100%;
        }

        .totals-table td {
            padding: 4pt 6pt;
            font-size: 10pt;
        }

        .totals-table tr.total-row td {
            background-color: #141414;
            color: #D2FF28;
            font-size: 12pt;
            font-weight: bold;
            padding: 8pt 8pt;
        }

        /* Payment */
        .payment-box {
            border: 1pt solid #D8DACD;
            padding: 8pt 10pt;
            margin-bottom: 12pt;
        }

        .payment-grid {
            width: 100%;
        }

        .payment-grid td {
            font-size: 9pt;
            padding: 2pt 0;
            vertical-align: top;
        }

        .payment-grid .label {
            color: #66665E;
            width: 22%;
        }

        .payment-grid .value {
            font-weight: bold;
            color: #141414;
            width: 28%;
        }

        .footer-note {
            border-top: 1pt dashed #C8CCBB;
            padding-top: 9pt;
            font-size: 8.5pt;
            color: #66665E;
            text-align: center;
            line-height: 1.5;
        }

        /* Page 2 — workshop ticket */
        .ticket-header {
            text-align: center;
            padding-bottom: 7pt;
            margin-bottom: 10pt;
            border-bottom: 3pt solid #D2FF28;
        }

        .ticket-super {
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 1.5pt;
            color: #556614;
            text-transform: uppercase;
        }

        .ticket-title {
            font-size: 18pt;
            font-weight: bold;
            color: #141414;
            letter-spacing: 0.8pt;
            margin: 2pt 0 0 0;
        }

        .ticket-subtitle {
            font-size: 9pt;
            color: #66665E;
            margin-top: 3pt;
        }

        .queue-card {
            background-color: #141414;
            color: #FFFFFF;
            text-align: center;
            padding: 7pt 16pt;
            margin-bottom: 10pt;
        }

        .queue-label {
            font-size: 9pt;
            font-weight: bold;
            color: #D2FF28;
            letter-spacing: 1.5pt;
            text-transform: uppercase;
        }

        .queue-number {
            font-size: 26pt;
            font-weight: bold;
            color: #FFFFFF;
            letter-spacing: 5pt;
            margin: 2pt 0;
        }

        .queue-meta {
            font-size: 9pt;
            color: #C9CBC0;
        }

        .queue-meta strong {
            color: #FFFFFF;
        }

        .ticket-grid {
            width: 100%;
            margin-bottom: 10pt;
        }

        .ticket-card {
            border: 1pt solid #D8DACD;
            padding: 8pt 10pt;
            vertical-align: top;
            width: 48%;
        }

        .ticket-card h4 {
            margin: 0 0 6pt 0;
            font-size: 9pt;
            font-weight: bold;
            color: #141414;
            text-transform: uppercase;
            border-bottom: 1pt solid #E6E7DF;
            padding-bottom: 4pt;
        }

        .kv {
            font-size: 9pt;
            color: #3A3D33;
            margin-bottom: 4pt;
            line-height: 1.25;
        }

        .kv .k {
            display: block;
            font-size: 8pt;
            color: #66665E;
            text-transform: uppercase;
            letter-spacing: 0.3pt;
        }

        .kv .v {
            font-weight: bold;
            color: #141414;
        }

        .workshop-schedule-card {
            background-color: #F7F7F2;
            border-left: 3pt solid #D2FF28;
            padding: 7pt 10pt;
            margin-bottom: 10pt;
        }

        .workshop-schedule-card table {
            width: 100%;
            font-size: 9.5pt;
        }

        .workshop-schedule-card td {
            padding: 2pt 0;
        }

        .workshop-schedule-card .label {
            width: 28%;
            color: #556614;
            font-weight: bold;
        }

        .workshop-schedule-card .value {
            font-weight: bold;
            color: #141414;
        }

        .pickup-items-table {
            width: 100%;
            margin-bottom: 12pt;
        }

        .pickup-items-table th {
            background-color: #141414;
            color: #FFFFFF;
            font-size: 8.5pt;
            padding: 6pt 8pt;
            text-align: left;
            text-transform: uppercase;
        }

        .pickup-items-table td {
            padding: 6pt 8pt;
            border-bottom: 1pt solid #E6E7DF;
            font-size: 9.5pt;
        }

        .signature-table {
            width: 100%;
            margin-top: 4pt;
        }

        .signature-table td {
            width: 45%;
            text-align: center;
            font-size: 9.5pt;
            color: #3A3D33;
            vertical-align: top;
        }

        .signature-space {
            height: 26pt;
        }

        .rules-box {
            background-color: #F7F7F2;
            border: 1pt solid #E6E7DF;
            padding: 8pt 12pt;
            font-size: 8.5pt;
            color: #3A3D33;
            line-height: 1.4;
            margin-top: 10pt;
        }

        .rules-box ol {
            margin: 3pt 0 0 14pt;
            padding: 0;
        }
    </style>
</head>
<body>

    {{-- ======================================================== --}}
    {{-- BAGIAN 1 — NOTA PESANAN (INVOICE / RECEIPT)              --}}
    {{-- ======================================================== --}}
    <div>
        <table class="brand-bar">
            <tr>
                <td style="width: 60%;">
                    <h1 class="brand-title">{{ $shopName }}</h1>
                    <div class="brand-subtitle">{{ $shopTagline }}</div>
                    <div class="brand-contact">
                        {{ $shopAddress }}<br>
                        Telepon/WA: {{ $shopWhatsapp }} &bull; {{ $operatingHours }}
                    </div>
                </td>
                <td class="text-right" style="width: 40%;">
                    <div class="doc-type">Nota Pesanan</div>
                    <div class="doc-number">No: <strong>{{ $order->order_number }}</strong></div>
                    @if ($order->queue_number)
                        <div class="doc-number">No. Antrean: <strong>#{{ $order->formatted_queue_number }}</strong></div>
                    @endif
                    <div class="doc-status">LUNAS &bull; TERVERIFIKASI</div>
                </td>
            </tr>
        </table>
        <div class="accent-rule"></div>

        {{-- Metadata Order & Customer --}}
        <table class="meta-table">
            <tr>
                <td class="meta-box">
                    <div class="section-title">Informasi Pesanan</div>
                    <table class="meta-row">
                        <tr><td class="meta-label">No. Pesanan</td><td class="meta-value">{{ $order->order_number }}</td></tr>
                        @if ($order->queue_number)
                            <tr><td class="meta-label">No. Antrean</td><td class="meta-value" style="color: #556614;">#{{ $order->formatted_queue_number }}</td></tr>
                            <tr><td class="meta-label">Tgl Layanan</td><td class="meta-value">{{ $serviceDate->translatedFormat('d F Y') }}</td></tr>
                        @endif
                        <tr><td class="meta-label">Tgl Pesanan</td><td class="meta-value">{{ $order->created_at->translatedFormat('d M Y, H:i') }} WIB</td></tr>
                        <tr><td class="meta-label">Status</td><td class="meta-value">{{ $order->status_label }}</td></tr>
                        <tr><td class="meta-label">Lokasi</td><td class="meta-value">Workshop SCA Audio</td></tr>
                    </table>
                </td>
                <td style="width: 4%;"></td>
                <td class="meta-box">
                    <div class="section-title">Informasi Pelanggan</div>
                    <table class="meta-row">
                        <tr><td class="meta-label">Nama</td><td class="meta-value">{{ $order->customer_name }}</td></tr>
                        <tr><td class="meta-label">WhatsApp</td><td class="meta-value">{{ $customerPhone }}</td></tr>
                        <tr><td class="meta-label">Email</td><td class="meta-value">{{ $order->user?->email ?? '-' }}</td></tr>
                        <tr><td class="meta-label">Workshop</td><td class="meta-value">SCA Audio Purwokerto</td></tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Tabel Item Pesanan (Historical Snapshot) --}}
        <div class="section-title">Rincian Item</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 6%;" class="text-center">No</th>
                    <th style="width: 40%;">Jasa / Layanan</th>
                    <th style="width: 16%;" class="text-center">Tipe</th>
                    <th style="width: 8%;" class="text-center">Qty</th>
                    <th style="width: 15%;" class="text-right">Harga</th>
                    <th style="width: 15%;" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $item->item_name }}</strong></td>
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
                    <div class="notes-card">
                        @if ($order->notes)
                            <strong>Catatan Pemesan:</strong><br>
                            {{ $order->notes }}
                        @else
                            <strong>Informasi Pengerjaan Workshop:</strong><br>
                            Layanan dikerjakan langsung oleh teknisi profesional di workshop SCA Audio Purwokerto sesuai jadwal yang telah dikonfirmasi.
                        @endif
                    </div>
                </td>
                <td class="summary-totals">
                    <table class="totals-table">
                        <tr>
                            <td class="muted">Subtotal Layanan</td>
                            <td class="text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr class="total-row">
                            <td>Total Tagihan</td>
                            <td class="text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Payment Details Snapshot --}}
        @if ($payment)
            <div class="payment-box">
                <div class="section-title">Rincian Pembayaran (Terverifikasi)</div>
                <table class="payment-grid">
                    <tr>
                        <td class="label">Metode</td>
                        <td class="value">{{ $payment->method_label }}</td>
                        <td class="label">Status</td>
                        <td class="value" style="color: #556614;">{{ $payment->status_label }}</td>
                    </tr>
                    <tr>
                        <td class="label">Jumlah Dibayar</td>
                        <td class="value">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td class="label">Waktu Verifikasi</td>
                        <td class="value">
                            {{ $payment->verified_at ? $payment->verified_at->translatedFormat('d M Y, H:i') . ' WIB' : ($payment->paid_at ? $payment->paid_at->translatedFormat('d M Y, H:i') . ' WIB' : '-') }}
                        </td>
                    </tr>
                    @if ($payment->isTransfer())
                        <tr>
                            <td class="label">Bank Tujuan</td>
                            <td class="value">{{ $payment->bank_name ?: '-' }}</td>
                            <td class="label">No. Rek / A.N</td>
                            <td class="value">{{ $payment->account_number ?: '-' }} ({{ $payment->account_name ?: '-' }})</td>
                        </tr>
                    @endif
                </table>
            </div>
        @endif

        {{-- Footer Nota --}}
        <div class="footer-note">
            Nota ini merupakan bukti transaksi pembayaran yang sah di {{ $shopName }}.<br>
            Untuk jadwal pengerjaan dan serah terima kendaraan di bengkel, gunakan <strong>Tiket Pengerjaan Workshop</strong> pada halaman berikutnya.
        </div>
    </div>

    <div class="page-break"></div>

    {{-- ======================================================== --}}
    {{-- BAGIAN 2 — TIKET & INFORMASI PENGERJAAN WORKSHOP         --}}
    {{-- ======================================================== --}}
    <div>
        <div class="ticket-header">
            <div class="ticket-super">{{ $shopName }} &bull; Workshop Service Ticket</div>
            <h2 class="ticket-title">TIKET PENGERJAAN WORKSHOP</h2>
            <div class="ticket-subtitle">Tunjukkan tiket ini kepada staf bengkel saat kedatangan atau serah terima pengerjaan</div>
        </div>

        @if ($order->queue_number)
            <div class="queue-card">
                <div class="queue-label">Nomor Antrean Layanan Workshop</div>
                <div class="queue-number">#{{ $order->formatted_queue_number }}</div>
                <div class="queue-meta">
                    Tanggal Layanan: <strong>{{ $serviceDate->translatedFormat('l, d F Y') }}</strong> &bull; Nomor Order: <strong>{{ $order->order_number }}</strong>
                </div>
            </div>
        @endif

        <table class="ticket-grid">
            <tr>
                <td class="ticket-card">
                    <h4>Identitas Pelanggan</h4>
                    <div class="kv"><span class="k">Nama Pemesan</span><span class="v" style="font-size: 12pt;">{{ $order->customer_name }}</span></div>
                    <div class="kv"><span class="k">No. Pesanan &amp; Status</span><span class="v">{{ $order->order_number }}</span> &bull; LUNAS</div>
                    <div class="kv"><span class="k">No. WhatsApp / Telepon</span><span class="v">{{ $customerPhone }}</span></div>
                    <div class="kv"><span class="k">Tanggal Pesanan</span><span class="v">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</span></div>
                </td>
                <td style="width: 4%;"></td>
                <td class="ticket-card">
                    <h4>Lokasi Workshop Pengerjaan</h4>
                    <div class="kv"><span class="k">Bengkel</span><span class="v">{{ $shopName }} — {{ $shopTagline }}</span></div>
                    <div class="kv"><span class="k">Alamat</span>{{ $shopAddress }}</div>
                    <div class="kv"><span class="k">Jam Operasional</span>{{ $operatingHours }}</div>
                    <div class="kv"><span class="k">Kontak Bengkel</span>WhatsApp: {{ $shopWhatsapp }}</div>
                </td>
            </tr>
        </table>

        @if ($order->workshopBooking)
            <div class="workshop-schedule-card">
                <div class="section-title">Informasi Pengerjaan Workshop (Jasa Audio)</div>
                <table>
                    <tr>
                        <td class="label">Jasa / Layanan</td>
                        <td class="value">{{ $order->workshopBooking->service_name }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tanggal Pengerjaan</td>
                        <td class="value">{{ $order->workshopBooking->date_range_label }}</td>
                    </tr>
                    @if ($order->workshopBooking->duration_days)
                        <tr>
                            <td class="label">Estimasi Durasi</td>
                            <td class="value">{{ $order->workshopBooking->duration_days }} Hari ({{ $order->workshopBooking->time_range }})</td>
                        </tr>
                    @endif
                    @if ($order->workshopBooking->vehicle_type)
                        <tr>
                            <td class="label">Kendaraan</td>
                            <td class="value">{{ $order->workshopBooking->vehicle_type }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        @endif

        <div class="section-title">Daftar Jasa / Layanan Pengerjaan</div>
        <table class="pickup-items-table">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">Cek</th>
                    <th style="width: 58%;">Nama Jasa / Layanan</th>
                    <th style="width: 17%; text-align: center;">Tipe</th>
                    <th style="width: 17%; text-align: center;">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr>
                        <td style="text-align: center;">[ &nbsp; ]</td>
                        <td><strong>{{ $item->item_name }}</strong></td>
                        <td style="text-align: center;">{{ $item->isProduct() ? 'Produk' : 'Jasa Workshop' }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ $item->quantity }} layanan</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="signature-table">
            <tr>
                <td>
                    Pelanggan Pemesan,
                    <div class="signature-space"></div>
                    ( <strong>{{ $order->customer_name }}</strong> )
                </td>
                <td style="width: 10%;"></td>
                <td>
                    Staf / Teknisi Bengkel SCA,
                    <div class="signature-space"></div>
                    ( ........................................ )
                </td>
            </tr>
        </table>

        <div class="rules-box">
            <strong>Petunjuk &amp; Ketentuan Pengerjaan Workshop:</strong>
            <ol>
                <li>Tiket ini merupakan tanda bukti sah pemesanan layanan workshop yang telah lunas diverifikasi.</li>
                <li>Harap datang ke bengkel sesuai tanggal pengerjaan yang tertera di atas.</li>
                <li>Saat kedatangan atau serah terima kendaraan, cukup sebutkan <strong>Nama Pelanggan</strong> atau <strong>Nomor WhatsApp</strong> dan <strong>Nomor Pesanan</strong> yang tertera.</li>
            </ol>
        </div>
    </div>

</body>
</html>
