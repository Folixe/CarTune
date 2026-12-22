<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GalleryCategorySeeder extends Seeder
{
    /**
     * Run the database seeds for gallery master categories.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Instalasi Audio', 'sort_order' => 1, 'description' => 'Pemasangan unit speaker, subwoofer, amplifier, dan kabel audio.'],
            ['name' => 'Custom Audio', 'sort_order' => 2, 'description' => 'Fabrikasi box custom, pilar 3-way, dan instalasi bagasi estetis.'],
            ['name' => 'Instalasi TV', 'sort_order' => 3, 'description' => 'Pemasangan roof monitor, headrest monitor, dan Android multimedia.'],
            ['name' => 'Interior', 'sort_order' => 4, 'description' => 'Kustomisasi panel interior, pencahayaan LED, dan peredaman kabin.'],
            ['name' => 'Workshop', 'sort_order' => 5, 'description' => 'Aktivitas kerja, kebersihan bengkel, alat ukur tuning RTA & kalibrasi.'],
            ['name' => 'Before & After', 'sort_order' => 6, 'description' => 'Perbandingan sebelum dan sesudah pengerjaan audio mobil.'],
            ['name' => 'Lainnya', 'sort_order' => 7, 'description' => 'Dokumentasi kegiatan dan acara bengkel SCA Audio.'],
        ];

        foreach ($categories as $cat) {
            GalleryCategory::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                    'sort_order' => $cat['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}

