<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryDummySeeder extends Seeder
{
    /**
     * Run dummy gallery seeder for development/testing only.
     * Note: Per instructions, this is kept separate from DatabaseSeeder.php.
     */
    public function run(): void
    {
        $dummy1x1Png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

        $items = [
            [
                'title' => 'Instalasi 3-Way Active DSP Helix pada Honda Civic',
                'category_slug' => 'instalasi-audio',
                'description' => 'Pemasangan speaker 3-way pilar custom dengan amplifikasi aktif 6 channel dan prosesor Helix DSP Pro. Soundstage akurat dan detail vokal prima.',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Fabrikasi Box Subwoofer Sudut Bagasi Pajero Sport',
                'category_slug' => 'custom-audio',
                'description' => 'Pembuatan box subwoofer fiberglass custom 10 inch di sisi samping bagasi tanpa mengurangi kapasitas kargo bagasi keluarga.',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Pemasangan Roof Monitor 12 Inch Android Innova Zenix',
                'category_slug' => 'instalasi-tv',
                'description' => 'Pemasangan monitor plafon ultra-slim resolusi Full HD dengan koneksi HDMI dan sistem Android mandiri untuk hiburan baris belakang.',
                'is_featured' => false,
                'sort_order' => 3,
            ],
            [
                'title' => 'Peredaman Full Kabin 4 Pintu & Lantai Toyota Fortuner',
                'category_slug' => 'interior',
                'description' => 'Aplikasi 3 lapis peredam butyl rubber dan acoustic foam untuk mereduksi road noise dan meningkatkan kekedapan kabin hingga 6dB.',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Proses Tuning Akustik Menggunakan Mikrofon RTA & Software SMAART',
                'category_slug' => 'workshop',
                'description' => 'Dokumentasi teknisi sedang melakukan pengukuran respon frekuensi kabin secara presisi menggunakan mikrofon referensi RTA.',
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'title' => 'Before & After: Restorasi Wiring Audio Berantakan Jadi Rapi Berstandar',
                'category_slug' => 'before-after',
                'description' => 'Perbandingan instalasi kabel sebelumnya yang tanpa sekring dan tidak rapi, kini telah ditata dengan sleeve braided, terminal press, dan fuse block aman.',
                'is_featured' => true,
                'sort_order' => 6,
            ],
        ];

        Storage::disk('public')->makeDirectory('gallery');

        foreach ($items as $idx => $data) {
            $cat = GalleryCategory::where('slug', $data['category_slug'])->first();
            $filename = 'gallery/dummy_' . Str::slug($data['title']) . '.png';

            Storage::disk('public')->put($filename, $dummy1x1Png);

            GalleryItem::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'gallery_category_id' => $cat?->id,
                    'category' => $cat?->name,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'image_path' => $filename,
                    'is_active' => true,
                    'is_featured' => $data['is_featured'],
                    'sort_order' => $data['sort_order'],
                    'published_at' => now()->subDays(6 - $idx),
                ]
            );
        }
    }
}
