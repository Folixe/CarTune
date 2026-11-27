@php
    $rupiah = fn ($value) => 'Rp'.number_format($value, 0, ',', '.');
    $range = fn ($low, $high) => $low === $high ? $rupiah($low) : $rupiah($low).' – '.$rupiah($high);
    $spec = $estimate['spec'];
    $heading = match ($estimate['kind']) {
        'market' => 'Harga pembanding boks jadi', 'workshop' => 'Estimasi dari transaksi bengkel',
        'guide' => 'Kisaran umum pembuatan boks', 'tariff' => 'Estimasi bahan dan pengerjaan boks', default => 'Perlu tinjauan teknisi'
    };
@endphp
<div style="background:#f3f5ec;color:#192516;border:1px solid #dce3cd;border-radius:12px;padding:16px;line-height:1.55">
    <strong>{{ $heading }}</strong>
    @if (isset($estimate['low']))
        <div style="font-size:1.25rem;font-weight:750">{{ $range($estimate['low'], $estimate['high']) }}</div>
    @endif
    <p>{{ \App\Services\BoxPriceEstimator::SCOPES[$spec['scope']] }} · {{ $spec['size'] }} inci
        · Desain: {{ \App\Services\BoxPriceEstimator::DESIGNS[$spec['design']] }}
        · Finishing: {{ \App\Services\BoxPriceEstimator::FINISHES[$spec['finish']] }}</p>
    @if (!empty($spec['dimensions_cm']))
        <p>Ukuran luar (L × T × D) {{ implode(' × ', $spec['dimensions_cm']) }} cm.</p>
    @endif
    <p>{{ $estimate['note'] }}</p>
    @if (isset($estimate['count']))
        <p>{{ $estimate['count'] }} {{ $estimate['kind'] === 'market' ? 'penawaran toko' : 'transaksi bengkel' }}.
            @if ($estimate['count'] > 1) Median {{ $rupiah($estimate['point']) }}. @endif</p>
    @endif
    @if (isset($estimate['lines']))
        <ul>
            @foreach ($estimate['lines'] as $line)
                <li>{{ $line['name'] }} · {{ $range($line['low'], $line['high']) }}</li>
            @endforeach
        </ul>
    @elseif (isset($estimate['material']))
        <p><strong>Acuan bahan MDF saja</strong> · {{ number_format($estimate['material']['area_m2'], 3, ',', '.') }} m²
            · {{ $range($estimate['material']['low'], $estimate['material']['high']) }}.
            Perhitungan enam sisi luar; potongan sisa, sekat dan port belum diperhitungkan.
            Angka ini merupakan rincian pembanding dan tidak ditambahkan ke kisaran boks.
            @if (str_starts_with($estimate['material']['source'], 'https://'))
                <a style="text-decoration:underline" href="{{ $estimate['material']['source'] }}" target="_blank" rel="noopener noreferrer">Harga papan MDF</a>
            @else
                Sumber bahan: {{ $estimate['material']['source'] }}.
            @endif
        </p>
    @endif
    @if (!empty($estimate['sources']))
        <details><summary>Sumber harga</summary>
            <ul>
                @foreach ($estimate['sources'] as $source)
                    <li><a style="text-decoration:underline" href="{{ $source['url'] }}" target="_blank" rel="noopener noreferrer">{{ $source['title'] }}</a></li>
                @endforeach
            </ul>
        </details>
    @endif
</div>
