<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Workshop;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InventoryDummySeeder extends Seeder
{
    /**
     * Seed six dummy items (barang) with photos so the /barang catalog has content,
     * and attach bundled photos to existing items (e.g. from CatalogSeeder) that have none.
     * Kept out of DatabaseSeeder on purpose (development data, like GalleryDummySeeder).
     * Photos come from Wikimedia Commons (public domain / CC0), see public/images/kredit-foto.html.
     */
    public function run(): void
    {
        $workshop = Workshop::active()->orderBy('id')->first() ?? Workshop::create([
            'name' => 'SCA Audio Purwokerto',
            'address' => 'Jl. Jenderal Sudirman, Purwokerto, Banyumas',
            'phone' => '081234567890',
            'opening_hours' => 'Senin â€“ Sabtu, 08:30 â€“ 17:00 WIB',
            'is_active' => true,
        ]);

        /** @var list<array{category: string, name: string, slug: string, price: int, stock: int, description: string}> $items */
        $items = [
            [
                'category' => 'Subwoofer',
                'name' => 'Subwoofer 10 Inch Dual Voice Coil',
                'slug' => 'subwoofer-10-inch-dual-voice-coil',
                'price' => 1450000,
                'stock' => 6,
                'description' => 'Subwoofer 10 inch DVC 2+2 ohm, 300W RMS, surround karet tebal. Cocok untuk box sealed maupun ported.',
            ],
            [
                'category' => 'Speaker',
                'name' => 'Speaker Midbass 6.5 Inch',
                'slug' => 'speaker-midbass-6-5-inch',
                'price' => 650000,
                'stock' => 12,
                'description' => 'Speaker midbass 6.5 inch cone polypropylene, 60W RMS, untuk pintu depan sebagai pengganti speaker bawaan.',
            ],
            [
                'category' => 'Speaker',
                'name' => 'Tweeter Silk Dome 1 Inch',
                'slug' => 'tweeter-silk-dome-1-inch',
                'price' => 350000,
                'stock' => 20,
                'description' => 'Tweeter silk dome 1 inch dengan suara treble halus, dilengkapi kapasitor crossover. Dijual sepasang.',
            ],
            [
                'category' => 'Amplifier',
                'name' => 'Power Amplifier 2 Channel 500 Watt',
                'slug' => 'power-amplifier-2-channel-500-watt',
                'price' => 1850000,
                'stock' => 5,
                'description' => 'Power amplifier class AB 2 channel, total 500W, bridgeable, crossover high/low pass dan bass boost.',
            ],
            [
                'category' => 'Head Unit',
                'name' => 'Head Unit Single Din CD MP3',
                'slug' => 'head-unit-single-din-cd-mp3',
                'price' => 950000,
                'stock' => 8,
                'description' => 'Head unit single din pemutar CD/MP3, radio FM, input AUX dan USB, pre-out RCA untuk amplifier eksternal.',
            ],
            [
                'category' => 'Amplifier',
                'name' => 'Modul Amplifier Subwoofer Aktif',
                'slug' => 'modul-amplifier-subwoofer-aktif',
                'price' => 1150000,
                'stock' => 4,
                'description' => 'Plate amplifier untuk membuat subwoofer aktif: kontrol level, cut-off 40â€“200 Hz, phase, dan input line.',
            ],
        ];

        foreach ($items as $item) {
            $slug = $item['slug'];
            $category = Category::firstOrCreate(
                ['slug' => Str::slug($item['category'])],
                ['name' => $item['category'], 'is_active' => true]
            );

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $category->id,
                    'workshop_id' => $workshop->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'is_active' => true,
                ]
            );

            $this->attachPhoto($product, $slug);
        }

        // Give CatalogSeeder's items a photo too, without touching any an admin already uploaded.
        Product::doesntHave('images')->each(fn (Product $product) => $this->attachPhoto($product, $product->slug));
    }

    /**
     * Copy the bundled photo onto the public disk, where admin uploads live, so it can be managed like one.
     */
    private function attachPhoto(Product $product, string $slug): void
    {
        $source = public_path("images/products/{$slug}.webp");
        if (! File::exists($source)) {
            return;
        }

        $path = "products/{$slug}.webp";
        Storage::disk('public')->put($path, File::get($source));
        $product->images()->firstOrCreate(['image_path' => $path], ['sort_order' => 0]);
    }
}
