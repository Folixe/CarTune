<?php

namespace App\Services;

use Illuminate\Support\Str;

class BoxPriceEstimator
{
    public function __construct(private readonly ?string $modelPath = null) {}

    public const ARTIFACT = 'models/box-prices.json';

    public const DESIGNS = [
        'bebas' => 'Minta saran teknisi',
        'sealed' => 'Sealed (tertutup — bass rapat & presisi)',
        'ported' => 'Ported (dengan saluran udara — bass dalam)',
        'bandpass' => 'Bandpass (4th/6th Order — output maksimal)',
        'stealth' => 'Stealth / Tanam Ban Serep (hemat ruang)',
        'underseat' => 'Kolong Jok Slim (kompak di bawah kursi)',
    ];

    public const FINISHES = [
        'bebas' => 'Minta saran teknisi',
        'karpet' => 'Karpet Akustik',
        'vinil' => 'Vinil / Kulit Sintetis',
        'akrilik_led' => 'Akrilik + LED Ambient',
        'cat_duco' => 'Cat Duco / Piano Gloss',
        'polos' => 'Tanpa lapisan',
    ];

    public const SCOPES = [
        'custom' => 'Buat boks sesuai desain',
        'model' => 'Bandingkan boks jadi untuk mobil saya',
        'universal' => 'Bandingkan boks jadi universal',
    ];

    public static function rules(): array
    {
        return [
            'box_scope' => ['required', 'in:'.implode(',', array_keys(self::SCOPES))],
            'box_size' => ['required', 'integer', 'between:6,24'],
            'box_design' => ['required', 'in:'.implode(',', array_keys(self::DESIGNS))],
            'box_finish' => ['required', 'in:'.implode(',', array_keys(self::FINISHES))],
            'box_width' => ['nullable', 'required_with:box_height,box_depth', 'numeric', 'between:1,300'],
            'box_height' => ['nullable', 'required_with:box_width,box_depth', 'numeric', 'between:1,300'],
            'box_depth' => ['nullable', 'required_with:box_width,box_height', 'numeric', 'between:1,300'],
        ];
    }

    public static function normalized(string $value): string
    {
        return Str::slug($value, '');
    }

    public static function key(string $vehicle, int $size, string $design, string $finish): string
    {
        return implode('|', [self::normalized($vehicle), $size, $design, $finish]);
    }

    public static function specifications(array $input): array
    {
        return [
            'scope' => $input['box_scope'],
            'size' => (int) $input['box_size'],
            'design' => $input['box_design'],
            'finish' => $input['box_finish'],
            'dimensions_cm' => ($input['box_scope'] === 'custom' && isset($input['box_width']))
                ? [(float) $input['box_width'], (float) $input['box_height'], (float) $input['box_depth']] : null,
        ];
    }

    public function estimate(array $input): array
    {
        $file = $this->modelPath ?? resource_path(self::ARTIFACT);
        $model = is_readable($file) ? json_decode(file_get_contents($file), true) : null;
        $spec = self::specifications($input);
        $base = ['spec' => $spec, 'version' => $model['version'] ?? null];
        if ($spec['dimensions_cm'] && isset($model['rates']['mdf_18mm'])) {
            [$w, $h, $d] = $spec['dimensions_cm'];
            $area = 2 * ($w * $h + $w * $d + $h * $d) / 10000;
            $sheetArea = 1.22 * 2.44;
            $mdf = $model['rates']['mdf_18mm'];
            $base['material'] = ['area_m2' => round($area, 3), 'low' => (int) round($area * $mdf['low'] / $sheetArea),
                'high' => (int) round($area * $mdf['high'] / $sheetArea), 'source' => $mdf['source']];
            $fabrication = $model['rates']['fabrikasi_'.$spec['design']] ?? match ($spec['design']) {
                'bandpass' => ['low' => 450000, 'high' => 750000, 'source' => 'Tarif fabrikasi bandpass'],
                'stealth' => ['low' => 550000, 'high' => 950000, 'source' => 'Tarif fabrikasi boks stealth'],
                'underseat' => ['low' => 350000, 'high' => 550000, 'source' => 'Tarif fabrikasi boks kolong'],
                default => null,
            };
            $finish = $spec['finish'] === 'polos'
                ? ['low' => 0, 'high' => 0, 'source' => 'Tanpa lapisan']
                : ($model['rates']['finishing_'.$spec['finish']] ?? match ($spec['finish']) {
                    'akrilik_led' => ['low' => 350000, 'high' => 650000, 'source' => 'Finishing akrilik & LED'],
                    'cat_duco' => ['low' => 400000, 'high' => 750000, 'source' => 'Finishing cat duco gloss'],
                    default => null,
                });
            if ($fabrication && $finish) {
                $lines = [['name' => 'Papan MDF 18 mm', ...$base['material']],
                    ['name' => 'Fabrikasi termasuk potong, rakit, lem serta komponen internal', ...$fabrication],
                    ['name' => 'Finishing', 'low' => (int) round($area * $finish['low']), 'high' => (int) round($area * $finish['high']), 'source' => $finish['source']]];

                return $base + ['kind' => 'tariff', 'lines' => $lines, 'low' => array_sum(array_column($lines, 'low')),
                    'high' => array_sum(array_column($lines, 'high')), 'note' => 'Perkiraan satu boks persegi panjang dari ukuran luar dan tarif bahan serta jasa. Teknisi memeriksa rancangan, susut bahan dan kebutuhan tambahan sebelum memberikan harga final.'];
            }
        }
        if (! isset($model['groups'])) {
            return $base + ['kind' => 'review', 'note' => 'Model sedang tidak tersedia. Teknisi tetap dapat meninjau permintaan Anda.'];
        }

        $custom = $spec['scope'] === 'custom';
        $vehicle = $spec['scope'] === 'universal' ? '' : $input['vehicle_model'];
        $key = self::key($vehicle, $spec['size'], $spec['design'], $spec['finish']);
        $group = $model['groups'][$custom ? 'transactions' : 'market'][$key] ?? null;

        if ($group && (! $custom || $group['count'] >= 3)) {
            $note = $custom
                ? 'Berdasarkan pekerjaan boks sejenis yang disepakati bengkel. Pemasangan dan perangkat dihitung terpisah.'
                : 'Acuan boks jadi dari toko. Periksa kecocokan generasi dan dimensi kendaraan bersama teknisi. Pembuatan sesuai ukuran, perangkat dan pemasangan dihitung terpisah.';

            return $base + $group + ['kind' => $custom ? 'workshop' : 'market', 'note' => $note];
        }

        if ($custom && in_array($spec['size'], [10, 12], true)) {
            return $base + [
                'kind' => 'guide',
                'low' => 500000,
                'high' => 3000000,
                'note' => 'Panduan umum pembuatan satu boks dari OJC Auto Course. Tarif spesifik untuk desain ini masih memerlukan penawaran teknisi. Perangkat dan pemasangan kendaraan belum dihitung.',
                'sources' => [['title' => 'OJC Auto Course', 'url' => 'https://ojcautocourse.com/audio-mobil/']],
            ];
        }

        return $base + ['kind' => 'review', 'note' => 'Pembanding untuk kombinasi ini belum cukup. Kirim permintaan untuk mendapatkan penawaran teknisi.'];
    }
}
