@php
    $rupiah = fn ($value) => 'Rp'.number_format($value, 0, ',', '.');
    $range = fn ($low, $high) => $low === $high ? $rupiah($low) : $rupiah($low).' – '.$rupiah($high);
    $spec = $estimate['spec'] ?? [];
    $duration = (int) ($estimate['duration_minutes'] ?? 0);
    $hours = intdiv($duration, 60);
    $mins = $duration % 60;
    $durationText = $hours > 0
        ? ($mins > 0 ? "{$hours} jam {$mins} menit" : "{$hours} jam")
        : "{$mins} menit";
@endphp
<div style="background:#f3f5ec;color:#192516;border:1px solid #dce3cd;border-radius:12px;padding:16px;line-height:1.55">
    <strong>{{ ($estimate['kind'] ?? '') === 'tariff' ? 'Rekomendasi estimasi biaya custom' : 'Perlu tinjauan teknisi' }}</strong>

    @if (isset($estimate['low'], $estimate['high']))
        <div style="font-size:1.25rem;font-weight:750;margin-top:4px">{{ $range($estimate['low'], $estimate['high']) }}</div>
    @endif

    @if ($duration > 0)
        <p style="margin-top:4px;font-size:0.875rem">
            Estimasi durasi pengerjaan: <strong>{{ $durationText }}</strong>
            &middot; Perangkat: <strong>{{ !empty($spec['supplies_own']) ? 'Disediakan pelanggan' : 'Beli / rekomendasi bengkel' }}</strong>
        </p>
    @endif

    @if (!empty($estimate['goods_lines']))
        <div style="margin-top:10px">
            <strong style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.04em">
                Estimasi Barang / Perangkat ({{ $range($estimate['goods_low'], $estimate['goods_high']) }})
            </strong>
            <ul style="margin:4px 0 8px;padding-left:18px;font-size:0.875rem">
                @foreach ($estimate['goods_lines'] as $line)
                    <li>{{ $line['name'] }} &middot; {{ $range($line['low'], $line['high']) }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!empty($estimate['lines']))
        <div style="margin-top:8px">
            <strong style="font-size:0.82rem;text-transform:uppercase;letter-spacing:0.04em">
                Estimasi Jasa Pemasangan &amp; Material ({{ $range($estimate['labor_low'] ?? $estimate['low'], $estimate['labor_high'] ?? $estimate['high']) }})
            </strong>
            <ul style="margin:4px 0 8px;padding-left:18px;font-size:0.875rem">
                @foreach ($estimate['lines'] as $line)
                    <li>{{ $line['name'] }} &middot; {{ $range($line['low'], $line['high']) }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (!empty($estimate['note']))
        <p style="font-size:0.85rem;margin-top:6px">{{ $estimate['note'] }}</p>
    @endif
</div>
