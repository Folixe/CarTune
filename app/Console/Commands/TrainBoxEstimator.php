<?php

namespace App\Console\Commands;

use App\Models\CustomOrderDetail;
use App\Services\BoxPriceEstimator;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use RuntimeException;
use SplFileObject;

class TrainBoxEstimator extends Command
{
    protected $signature = 'cartune:train-box-estimator {--market= : CSV penawaran toko} {--transactions= : CSV transaksi boks terverifikasi} {--from-orders : Gunakan transaksi terverifikasi dari aplikasi} {--rates= : CSV tarif bahan dan pengerjaan per satuan} {--output= : Lokasi artefak JSON}';

    protected $description = 'Latih regresi median per spesifikasi dan evaluasi harga pasar dengan menyisihkan satu toko per putaran';

    public function handle(): int
    {
        $directory = base_path('outputs/estimasi-boks-01/dataset');
        $output = $this->option('output') ?: resource_path(BoxPriceEstimator::ARTIFACT);
        try {
            $market = $this->market($this->option('market') ?: "$directory/harga-penawaran-boks.csv");
            if ($this->option('from-orders') && $this->option('transactions')) {
                throw new RuntimeException('Pilih satu sumber transaksi bengkel.');
            }
            $rawOrders = $this->option('from-orders')
                ? CustomOrderDetail::whereNotNull('box_training_example')->whereHas('order', fn ($q) => $q->where('status', 'completed'))
                    ->get(['box_training_example'])->pluck('box_training_example')->all()
                : $this->rows($this->option('transactions') ?: "$directory/template-transaksi-custom.csv", ['id_pekerjaan_anonim', 'tanggal_persetujuan', 'model_mobil', 'diameter_subwoofer_inci', 'jenis_boks', 'finishing', 'jumlah_subwoofer', 'perlu_pemasangan_di_mobil', 'cakupan_disepakati', 'harga_boks_dan_jasa_disepakati_idr']);
            $orders = $this->transactions($rawOrders);
            if (! $orders && is_file($output) && ! empty(json_decode(File::get($output), true)['transaction_count'])) {
                throw new RuntimeException('Sertakan CSV transaksi untuk mempertahankan data pelatihan bengkel.');
            }
            $groups = ['market' => $this->fit($market), 'transactions' => $this->fit($orders)];
            $rates = $this->rates($this->option('rates') ?: resource_path('models/tarif-boks.csv'));
            $evaluation = $this->evaluate($market);
            $model = [
                'algorithm' => 'group-median-v1',
                'version' => 'median-v1-'.substr(hash('sha256', json_encode([$groups, $rates], JSON_THROW_ON_ERROR)), 0, 12),
                'rates' => $rates,
                'listing_count' => count($market), 'transaction_count' => count($orders),
                'evaluation' => $evaluation, 'workshop_evaluation' => $this->evaluateWorkshop($orders), 'groups' => $groups,
            ];
            File::ensureDirectoryExists(dirname($output));
            File::replace($output, json_encode($model, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR).PHP_EOL);
            $this->info(sprintf('%s | %d listing | %d transaksi | uji lintas toko %d/%d | MAE %s rupiah',
                $model['version'], count($market), count($orders), $evaluation['predicted'], count($market), $evaluation['mae_idr'] ?? 'n/a'));
        } catch (\Exception $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    private function rows(string $file, array $required): array
    {
        $csv = new SplFileObject($file);
        $csv->setCsvControl(',', '"', '');
        $header = $csv->fgetcsv();
        $header[0] = ltrim((string) $header[0], "\xEF\xBB\xBF");
        if (array_diff($required, $header) || count(array_unique($header)) !== count($header)) {
            throw new RuntimeException("Kolom CSV tidak sesuai: $file");
        }
        $rows = [];
        while (! $csv->eof()) {
            $line = $csv->fgetcsv();
            if ($line === [null] || $line === false) {
                continue;
            }
            if (count($line) !== count($header)) {
                throw new RuntimeException('Jumlah kolom salah pada baris '.($csv->key() + 1));
            }
            $row = array_combine($header, array_map('trim', $line));
            $id = $row[$required[0]];
            if ($id === '' || isset($rows[$id])) {
                throw new RuntimeException("ID kosong atau duplikat: $id");
            }
            $rows[$id] = $row;
        }

        return $rows;
    }

    private function price(string $value): int
    {
        if (! ctype_digit($value) || (int) $value < 1 || (int) $value > 1000000000) {
            throw new RuntimeException("Harga rupiah tidak valid: $value");
        }

        return (int) $value;
    }

    private function rates(string $file): array
    {
        $rows = $this->rows($file, ['kode', 'satuan', 'minimum_idr', 'maksimum_idr', 'sumber']);
        $units = ['mdf_18mm' => 'lembar_122x244', 'fabrikasi_sealed' => 'boks', 'fabrikasi_ported' => 'boks',
            'finishing_karpet' => 'm2', 'finishing_vinil' => 'm2'];
        $rates = [];
        foreach ($rows as $code => $row) {
            if (($units[$code] ?? null) !== $row['satuan']) {
                throw new RuntimeException("Kode atau satuan tarif tidak sesuai: $code");
            }
            if ($row['minimum_idr'] === '' && $row['maksimum_idr'] === '') {
                continue;
            }
            $low = $this->price($row['minimum_idr']);
            $high = $this->price($row['maksimum_idr']);
            if ($low > $high || $row['sumber'] === '') {
                throw new RuntimeException("Periksa rentang dan sumber tarif: $code");
            }
            $rates[$code] = ['low' => $low, 'high' => $high, 'source' => $row['sumber']];
        }

        return $rates;
    }

    private function market(string $file): array
    {
        $data = $this->rows($file, ['id_observasi', 'jenis_harga', 'toko', 'model_mobil_di_listing', 'generasi_menurut_toko', 'pilihan_subwoofer_inci', 'jenis_akustik', 'finishing', 'harga_min_idr_per_boks', 'harga_maks_idr_per_boks', 'url_sumber']);
        $samples = [];
        foreach ($data as $row) {
            $low = $this->price($row['harga_min_idr_per_boks']);
            $high = $this->price($row['harga_maks_idr_per_boks']);
            if ($row['jenis_harga'] !== 'listing_boks_jadi' || ! $row['toko'] || $low > $high || ! str_starts_with($row['url_sumber'], 'https://')) {
                throw new RuntimeException('Listing tidak valid: '.$row['id_observasi']);
            }
            $designs = array_filter(['bebas', $row['jenis_akustik']]);
            $finish = $row['finishing'] === 'kulit sintetis' ? 'vinil' : $row['finishing'];
            $keys = [];
            foreach (explode('/', $row['model_mobil_di_listing']) as $vehicle) {
                foreach (explode('/', $row['pilihan_subwoofer_inci']) as $size) {
                    if (! ctype_digit(trim($size)) || (int) $size < 6 || (int) $size > 24) {
                        throw new RuntimeException('Ukuran subwoofer tidak valid.');
                    }
                    foreach ($designs as $design) {
                        foreach (array_filter(['bebas', $finish]) as $surface) {
                            $keys[] = BoxPriceEstimator::key($vehicle, (int) $size, $design, $surface);
                        }
                    }
                }
            }
            $title = implode(' · ', array_filter([$row['toko'], $row['model_mobil_di_listing'], $row['generasi_menurut_toko']]));
            $samples[] = ['keys' => array_unique($keys), 'low' => $low, 'high' => $high, 'seller' => $row['toko'],
                'source' => ['title' => $title, 'url' => $row['url_sumber']]];
        }
        if (! $samples) {
            throw new RuntimeException('Dataset listing kosong.');
        }

        return $samples;
    }

    private function transactions(array $data): array
    {
        $samples = [];
        foreach ($data as $row) {
            // Only compare completed negotiations for one enclosure without car installation or electronics.
            if ($row['cakupan_disepakati'] !== 'boks_saja' || $row['jumlah_subwoofer'] !== '1' || $row['perlu_pemasangan_di_mobil'] !== '0') {
                throw new RuntimeException('Transaksi di luar lingkup boks_saja: '.$row['id_pekerjaan_anonim']);
            }
            $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $row['tanggal_persetujuan']);
            $size = $row['diameter_subwoofer_inci'];
            if (! $date || $date->format('Y-m-d') !== $row['tanggal_persetujuan'] || $date > today()
                || ! BoxPriceEstimator::normalized($row['model_mobil']) || ! ctype_digit($size) || (int) $size < 6 || (int) $size > 24
                || ! in_array($row['jenis_boks'], ['sealed', 'ported'], true)
                || ! in_array($row['finishing'], ['karpet', 'vinil', 'polos'], true)) {
                throw new RuntimeException('Spesifikasi atau tanggal tidak valid: '.$row['id_pekerjaan_anonim']);
            }
            $price = $this->price($row['harga_boks_dan_jasa_disepakati_idr']);
            $samples[] = ['keys' => [BoxPriceEstimator::key($row['model_mobil'], (int) $size, $row['jenis_boks'], $row['finishing'])],
                'low' => $price, 'high' => $price, 'date' => $row['tanggal_persetujuan']];
        }

        return $samples;
    }

    private function fit(array $samples): array
    {
        $buckets = [];
        foreach ($samples as $sample) {
            foreach ($sample['keys'] as $key) {
                $buckets[$key][] = $sample;
            }
        }
        $groups = [];
        foreach ($buckets as $key => $rows) {
            $middle = collect($rows)->median(fn ($row) => ($row['low'] + $row['high']) / 2);
            $groups[$key] = ['point' => (int) round($middle), 'low' => min(array_column($rows, 'low')),
                'high' => max(array_column($rows, 'high')), 'count' => count($rows),
                'sources' => collect(array_column($rows, 'source'))->unique('url')->take(5)->values()->all()];
        }
        ksort($groups);

        return $groups;
    }

    private function evaluateWorkshop(array $orders): array
    {
        if (! $orders) {
            return ['method' => 'chronological_holdout', 'tested' => 0, 'predicted' => 0, 'mae_idr' => null];
        }
        usort($orders, fn ($a, $b) => $a['date'] <=> $b['date']);
        $cutoff = $orders[(int) floor(count($orders) * 0.8)]['date'];
        $groups = $this->fit(array_filter($orders, fn ($r) => $r['date'] < $cutoff));
        $test = array_filter($orders, fn ($r) => $r['date'] >= $cutoff);
        $errors = [];
        foreach ($test as $row) {
            $group = $groups[$row['keys'][0]] ?? null;
            if ($group && $group['count'] >= 3) {
                $errors[] = abs($row['low'] - $group['point']);
            }
        }

        return ['method' => 'chronological_holdout', 'cutoff' => $cutoff, 'tested' => count($test), 'predicted' => count($errors),
            'mae_idr' => $errors ? (int) round(array_sum($errors) / count($errors)) : null];
    }

    private function evaluate(array $market): array
    {
        $errors = [];
        $baselineErrors = [];
        foreach (array_unique(array_column($market, 'seller')) as $seller) {
            $train = array_filter($market, fn ($row) => $row['seller'] !== $seller);
            $groups = $this->fit($train);
            $baseline = collect($train)->median(fn ($r) => ($r['low'] + $r['high']) / 2);
            foreach ($market as $row) {
                if ($row['seller'] !== $seller) {
                    continue;
                }
                // One held-out listing counts once, even when it offers several fitments.
                $key = $row['keys'][0];
                if (isset($groups[$key])) {
                    $target = ($row['low'] + $row['high']) / 2;
                    $errors[] = abs($target - $groups[$key]['point']);
                    $baselineErrors[] = abs($target - $baseline);
                }
            }
        }

        return ['method' => 'leave-one-seller-out; first advertised model and diameter; unspecified finish/design',
            'predicted' => count($errors), 'total' => count($market),
            'mae_idr' => $errors ? (int) round(array_sum($errors) / count($errors)) : null,
            'baseline_mae_idr' => $errors ? (int) round(array_sum($baselineErrors) / count($errors)) : null];
    }
}
