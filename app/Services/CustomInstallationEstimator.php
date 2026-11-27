<?php

namespace App\Services;

class CustomInstallationEstimator
{
    public const SUPPORTED_TYPES = [
        'custom_audio',
        'upgrade_audio',
        'custom_interior',
        'soundproofing',
        'instalasi_perangkat',
    ];

    public const DAMPING_SCOPES = [
        'none' => 'Tanpa peredam',
        '2_doors' => '2 pintu depan',
        '4_doors' => '4 pintu',
        'full_cabin' => 'Full kabin (4 pintu + bagasi)',
    ];

    public const COMPONENT_TIERS = [
        'entry' => 'Entry / Ekonomis',
        'mid' => 'Menengah / Harian (Mid)',
        'high' => 'Premium / Kompetisi (High)',
    ];

    public const INTERIOR_DESIGNS = [
        'none' => 'Standar OEM (tanpa ubahan interior)',
        'pilar_tweeter' => 'Custom Pilar Tweeter (A-Pillar)',
        'door_pod' => 'Custom Door Pod / Panel Pintu',
        'cosmetic_trunk' => 'Kosmetik Bagasi Full Custom (LED / Vinil)',
    ];

    /**
     * Validation rules for structured installation specification inputs.
     *
     * @return array<string, array<int, string>>
     */
    public static function rules(): array
    {
        return [
            'install_supplies_own' => ['required', 'boolean'],
            'install_component_tier' => ['nullable', 'in:'.implode(',', array_keys(self::COMPONENT_TIERS))],
            'install_speaker_pairs' => ['required', 'integer', 'between:0,4'],
            'install_subwoofer_count' => ['required', 'integer', 'between:0,2'],
            'install_has_amplifier' => ['nullable', 'boolean'],
            'install_has_head_unit' => ['nullable', 'boolean'],
            'install_has_dsp' => ['nullable', 'boolean'],
            'install_damping_scope' => ['required', 'in:'.implode(',', array_keys(self::DAMPING_SCOPES))],
            'install_area_m2' => ['nullable', 'numeric', 'between:0.5,25'],
            'install_interior_design' => ['nullable', 'in:'.implode(',', array_keys(self::INTERIOR_DESIGNS))],
            'install_custom_panel' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Normalize validated request input into a structured specification array.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function specifications(array $input): array
    {
        $interior = (string) ($input['install_interior_design'] ?? '');
        if ($interior === '') {
            $interior = ! empty($input['install_custom_panel']) ? 'door_pod' : 'none';
        }

        return [
            'custom_type' => (string) ($input['custom_type'] ?? 'custom_audio'),
            'vehicle_type' => (string) ($input['vehicle_type'] ?? 'mobil_pribadi'),
            'supplies_own' => (bool) ($input['install_supplies_own'] ?? false),
            'component_tier' => (string) ($input['install_component_tier'] ?? 'mid'),
            'speaker_pairs' => (int) ($input['install_speaker_pairs'] ?? 0),
            'subwoofer_count' => (int) ($input['install_subwoofer_count'] ?? 0),
            'has_amplifier' => (bool) ($input['install_has_amplifier'] ?? false),
            'has_head_unit' => (bool) ($input['install_has_head_unit'] ?? false),
            'has_dsp' => (bool) ($input['install_has_dsp'] ?? false),
            'damping_scope' => (string) ($input['install_damping_scope'] ?? 'none'),
            'area_m2' => isset($input['install_area_m2']) && $input['install_area_m2'] !== '' ? (float) $input['install_area_m2'] : null,
            'interior_design' => $interior,
        ];
    }

    /**
     * Calculate recommended goods + custom installation price range and duration.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function estimate(array $input): array
    {
        $spec = self::specifications($input);
        $laborLines = [];
        $goodsLines = [];
        $durationMinutes = 0;

        $tier = $spec['component_tier'];
        $tierPrices = $this->componentPriceTable($tier);

        if ($spec['speaker_pairs'] > 0) {
            $pairs = $spec['speaker_pairs'];
            $base = 250000 * $pairs;
            $laborLines[] = [
                'name' => "Instalasi speaker ({$pairs} pasang)",
                'low' => $base,
                'high' => (int) round($base * 1.15),
            ];
            $durationMinutes += 90 * $pairs;

            if (! $spec['supplies_own']) {
                $goodsLines[] = [
                    'name' => "Perangkat speaker ({$pairs} pasang · ".self::COMPONENT_TIERS[$tier].')',
                    'low' => $tierPrices['speaker'][0] * $pairs,
                    'high' => $tierPrices['speaker'][1] * $pairs,
                ];
            }
        }

        if ($spec['subwoofer_count'] > 0 && $spec['has_amplifier']) {
            $extraSub = ($spec['subwoofer_count'] - 1) * 150000;
            $laborLines[] = [
                'name' => "Instalasi subwoofer ({$spec['subwoofer_count']} unit) & power amplifier",
                'low' => 450000 + $extraSub,
                'high' => 550000 + $extraSub,
            ];
            $durationMinutes += 180 + (($spec['subwoofer_count'] - 1) * 45);
        } elseif ($spec['subwoofer_count'] > 0) {
            $subs = $spec['subwoofer_count'];
            $laborLines[] = [
                'name' => "Instalasi subwoofer ({$subs} unit)",
                'low' => 250000 * $subs,
                'high' => 325000 * $subs,
            ];
            $durationMinutes += 90 * $subs;
        } elseif ($spec['has_amplifier']) {
            $laborLines[] = [
                'name' => 'Instalasi power amplifier & penarikan kabel aki',
                'low' => 250000,
                'high' => 350000,
            ];
            $durationMinutes += 120;
        }

        if (! $spec['supplies_own'] && $spec['subwoofer_count'] > 0) {
            $subs = $spec['subwoofer_count'];
            $goodsLines[] = [
                'name' => "Perangkat subwoofer ({$subs} unit · ".self::COMPONENT_TIERS[$tier].')',
                'low' => $tierPrices['subwoofer'][0] * $subs,
                'high' => $tierPrices['subwoofer'][1] * $subs,
            ];
        }

        if (! $spec['supplies_own'] && $spec['has_amplifier']) {
            $goodsLines[] = [
                'name' => 'Perangkat power amplifier ('.self::COMPONENT_TIERS[$tier].')',
                'low' => $tierPrices['amplifier'][0],
                'high' => $tierPrices['amplifier'][1],
            ];
        }

        if ($spec['has_head_unit']) {
            $laborLines[] = [
                'name' => 'Pemasangan head unit (frame, soket & kamera mundur)',
                'low' => 200000,
                'high' => 300000,
            ];
            $durationMinutes += 60;

            if (! $spec['supplies_own']) {
                $goodsLines[] = [
                    'name' => 'Perangkat head unit ('.self::COMPONENT_TIERS[$tier].')',
                    'low' => $tierPrices['head_unit'][0],
                    'high' => $tierPrices['head_unit'][1],
                ];
            }
        }

        if ($spec['has_dsp']) {
            $laborLines[] = [
                'name' => 'Instalasi & tuning DSP profesional (RTA)',
                'low' => 750000,
                'high' => 950000,
            ];
            $durationMinutes += 120;

            if (! $spec['supplies_own']) {
                $goodsLines[] = [
                    'name' => 'Perangkat processor / DSP ('.self::COMPONENT_TIERS[$tier].')',
                    'low' => $tierPrices['dsp'][0],
                    'high' => $tierPrices['dsp'][1],
                ];
            }
        }

        if ($spec['damping_scope'] !== 'none' || $spec['area_m2'] !== null) {
            if ($spec['area_m2'] !== null) {
                $area = $spec['area_m2'];
                $laborLow = (int) round($area * 200000, -3);
                $laborHigh = (int) round($area * 275000, -3);
                $laborLines[] = [
                    'name' => 'Jasa pasang peredam / pelapis kabin ('.number_format($area, 1, ',', '.').' m²)',
                    'low' => $laborLow,
                    'high' => $laborHigh,
                ];
                $durationMinutes += (int) round($area * 60);

                if (! $spec['supplies_own']) {
                    // Based on CatalogSeeder: Butyl damping 10 sheets (50x40cm = 2 m2) = Rp375.000 (~Rp187.500/m2)
                    $goodsLines[] = [
                        'name' => 'Bahan peredam butyl ('.number_format($area, 1, ',', '.').' m²)',
                        'low' => (int) round($area * 185000, -3),
                        'high' => (int) round($area * 260000, -3),
                    ];
                }
            } else {
                [$dampingName, $dampingLow, $dampingHigh, $dampingMins, $matLow, $matHigh] = match ($spec['damping_scope']) {
                    '2_doors' => ['Pemasangan peredam kabin (2 pintu depan)', 450000, 550000, 150, 180000, 260000],
                    '4_doors' => ['Pemasangan peredam kabin (4 pintu)', 700000, 850000, 240, 350000, 480000],
                    'full_cabin' => ['Pemasangan peredam kabin (full 4 pintu + bagasi)', 900000, 1150000, 300, 525000, 750000],
                    default => ['Pemasangan peredam kabin', 450000, 900000, 180, 180000, 500000],
                };
                $laborLines[] = [
                    'name' => $dampingName,
                    'low' => $dampingLow,
                    'high' => $dampingHigh,
                ];
                $durationMinutes += $dampingMins;

                if (! $spec['supplies_own']) {
                    $goodsLines[] = [
                        'name' => 'Bahan peredam kabin ('.self::DAMPING_SCOPES[$spec['damping_scope']].')',
                        'low' => $matLow,
                        'high' => $matHigh,
                    ];
                }
            }
        }

        if ($spec['interior_design'] !== 'none') {
            [$designName, $designLow, $designHigh, $designMins] = match ($spec['interior_design']) {
                'pilar_tweeter' => ['Fabrikasi custom pilar tweeter (A-Pillar)', 500000, 900000, 180],
                'door_pod' => ['Fabrikasi custom door pod / panel pintu', 750000, 1350000, 240],
                'cosmetic_trunk' => ['Fabrikasi kosmetik bagasi full custom (LED / vinil)', 1500000, 3000000, 420],
                default => ['Fabrikasi desain interior custom', 500000, 1200000, 240],
            };
            $laborLines[] = [
                'name' => $designName,
                'low' => $designLow,
                'high' => $designHigh,
            ];
            $durationMinutes += $designMins;
        }

        if ($laborLines === []) {
            return [
                'kind' => 'review',
                'spec' => $spec,
                'note' => 'Pilih minimal satu komponen, luas area, atau desain interior agar sistem dapat menghitung estimasi biaya.',
            ];
        }

        // Add supporting wiring & consumables when active audio components are installed.
        $hasAudioWiring = $spec['speaker_pairs'] > 0 || $spec['subwoofer_count'] > 0 || $spec['has_amplifier'] || $spec['has_dsp'];
        if ($hasAudioWiring) {
            $laborLines[] = [
                'name' => 'Material pendukung instalasi (kabel, fuse, sekun & bracket)',
                'low' => 150000,
                'high' => 450000,
            ];
        }

        if ($spec['vehicle_type'] === 'mobil_niaga') {
            $baseLow = array_sum(array_column($laborLines, 'low'));
            $baseHigh = array_sum(array_column($laborLines, 'high'));
            $laborLines[] = [
                'name' => 'Penyesuaian kendaraan niaga / kabin besar (+15%–25%)',
                'low' => (int) round($baseLow * 0.15, -3),
                'high' => (int) round($baseHigh * 0.25, -3),
            ];
            $durationMinutes = (int) round($durationMinutes * 1.2);
        }

        $laborLow = array_sum(array_column($laborLines, 'low'));
        $laborHigh = array_sum(array_column($laborLines, 'high'));
        $goodsLow = array_sum(array_column($goodsLines, 'low'));
        $goodsHigh = array_sum(array_column($goodsLines, 'high'));

        $low = $laborLow + $goodsLow;
        $high = $laborHigh + $goodsHigh;
        $point = (int) round(($low + $high) / 2, -3);

        $ownershipNote = $spec['supplies_own']
            ? 'Perangkat audio disediakan pelanggan (estimasi barang Rp0); total mencakup jasa pemasangan, fabrikasi, dan material pendukung.'
            : 'Total estimasi menggabungkan acuan harga perangkat/bahan (kelas '.self::COMPONENT_TIERS[$tier].') dan jasa pemasangan di workshop.';

        $vehicleNote = $spec['vehicle_type'] === 'lainnya'
            ? ' Jenis kendaraan khusus dapat memengaruhi tingkat kesulitan pembongkaran saat survei teknisi.'
            : '';

        return [
            'kind' => 'tariff',
            'version' => 'install-tariff-v2',
            'spec' => $spec,
            'lines' => $laborLines,
            'goods_lines' => $goodsLines,
            'labor_low' => $laborLow,
            'labor_high' => $laborHigh,
            'goods_low' => $goodsLow,
            'goods_high' => $goodsHigh,
            'low' => $low,
            'point' => $point,
            'high' => $high,
            'duration_minutes' => $durationMinutes,
            'note' => $ownershipNote.$vehicleNote.' Harga resmi ditetapkan admin lewat penawaran sebelum pembayaran.',
        ];
    }

    /**
     * Component price ranges (IDR) grounded in CarTune catalog tiers.
     *
     * @return array<string, array{0: int, 1: int}>
     */
    private function componentPriceTable(string $tier): array
    {
        return match ($tier) {
            'entry' => [
                'speaker' => [450000, 650000],
                'subwoofer' => [850000, 1250000],
                'amplifier' => [1200000, 1700000],
                'head_unit' => [1500000, 2200000],
                'dsp' => [1800000, 2500000],
            ],
            'high' => [
                'speaker' => [1500000, 2500000],
                'subwoofer' => [2200000, 3500000],
                'amplifier' => [2800000, 4500000],
                'head_unit' => [4000000, 6500000],
                'dsp' => [4500000, 7000000],
            ],
            default => [
                'speaker' => [850000, 1250000],
                'subwoofer' => [1650000, 1950000],
                'amplifier' => [2100000, 2450000],
                'head_unit' => [2750000, 3400000],
                'dsp' => [3200000, 3800000],
            ],
        };
    }
}
