<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            'Speaker' => ['Speaker coaxial & component untuk pintu dan dashboard.', [
                ['Speaker Component 6.5" SCA Pro 2-Way', 1250000, 15, 'Speaker component 2-way 6.5 inch, tweeter silk dome, crossover pasif. Power 80W RMS.'],
                ['Speaker Coaxial 6x9" Venom VX69', 850000, 20, 'Coaxial 3-way 6x9 inch untuk deck belakang. Power 70W RMS, sensitivitas 91dB.'],
                ['Speaker Coaxial 4" Pioneer TS-A1070F', 450000, 25, 'Speaker coaxial 4 inch, cocok untuk dashboard mobil LCGC.'],
            ]],
            'Subwoofer' => ['Subwoofer untuk dentuman bass yang dalam.', [
                ['Subwoofer Kolong Aktif 10" Nakamichi NBF10', 1650000, 10, 'Subwoofer kolong aktif slim 10 inch, built-in amplifier, ideal untuk mobil kompak.'],
                ['Subwoofer 12" Dual Voice Coil Venom V12', 1950000, 8, 'Subwoofer 12 inch DVC 2+2 ohm, 400W RMS, membutuhkan box.'],
                ['Box Subwoofer 12" MDF Custom', 650000, 12, 'Box subwoofer MDF 18mm, port tuning 35Hz, dilapis karpet.'],
            ]],
            'Amplifier' => ['Power amplifier 2/4/5 channel dan monoblock.', [
                ['Power Amplifier 4 Channel SCA A4-80', 2100000, 7, 'Amplifier class AB 4x80W RMS @4 ohm, bridgeable, high/low pass filter.'],
                ['Monoblock Class D Venom D1000', 2450000, 5, 'Monoblock class D 1000W RMS @1 ohm untuk subwoofer, bass boost & remote level.'],
            ]],
            'Head Unit' => ['Head unit Android dan double din.', [
                ['Head Unit Android 9" 4/64GB CarPlay', 2750000, 9, 'Head unit Android 9 inch, RAM 4GB, ROM 64GB, wireless CarPlay & Android Auto, DSP 48 band.'],
                ['Head Unit Double Din Kenwood DMX', 3400000, 4, 'Double din 6.8 inch, Apple CarPlay/Android Auto, 13-band EQ, pre-out 3 jalur.'],
            ]],
            'Processor & DSP' => ['Digital Sound Processor untuk tuning presisi.', [
                ['DSP 8 Channel SCA Tune-8', 3200000, 6, 'Prosesor DSP 8 channel dengan time alignment, 31-band EQ per channel, tuning via aplikasi.'],
            ]],
            'Aksesoris & Peredam' => ['Kabel, peredam, dan aksesoris instalasi.', [
                ['Peredam Butyl Damping Mat 10 Lembar', 375000, 30, 'Peredam butyl 2.5mm, 10 lembar 50x40cm, mengurangi getaran dan noise kabin.'],
                ['Kabel Power Kit 4 Gauge OFC', 450000, 18, 'Paket instalasi amplifier: kabel power 4 AWG OFC, ground, fuse holder, kabel RCA.'],
            ]],
        ];

        foreach ($catalog as $categoryName => [$desc, $products]) {
            $category = Category::updateOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'description' => $desc, 'is_active' => true]
            );

            foreach ($products as [$name, $price, $stock, $description]) {
                Product::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'category_id' => $category->id,
                        'name' => $name,
                        'description' => $description,
                        'price' => $price,
                        'stock' => $stock,
                        'is_active' => true,
                    ]
                );
            }
        }

        $services = [
            ['Instalasi Speaker Pintu', 'fixed', 250000, 90, 'Pemasangan speaker coaxial/component di pintu depan atau belakang, termasuk bracket dan wiring rapi.'],
            ['Instalasi Subwoofer & Amplifier', 'fixed', 450000, 180, 'Instalasi subwoofer dan power amplifier, penarikan kabel power dari aki, setting gain dasar.'],
            ['Pemasangan Head Unit', 'fixed', 200000, 60, 'Pemasangan head unit Android/double din termasuk frame, soket, kamera mundur dan kontrol setir (jika tersedia).'],
            ['Tuning DSP Profesional', 'fixed', 750000, 120, 'Tuning DSP menggunakan RTA mikrofon: time alignment, crossover, dan equalizer untuk soundstage optimal.'],
            ['Pemasangan Peredam Kabin', 'fixed', 900000, 300, 'Pemasangan peredam pada 4 pintu dan bagasi untuk mengurangi noise dan meningkatkan kualitas bass.'],
            ['Paket Custom Audio Kompetisi', 'custom', null, null, 'Rancang sistem audio custom untuk SQ/SPL kompetisi. Harga ditentukan setelah konsultasi kebutuhan dan survei mobil.'],
            ['Pembuatan Custom Box & Panel', 'custom', null, null, 'Fabrikasi box subwoofer, door panel, dan pilar tweeter custom sesuai desain interior mobil.'],
        ];

        foreach ($services as [$name, $type, $price, $duration, $description]) {
            Service::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'pricing_type' => $type,
                    'price' => $price,
                    'duration_minutes' => $duration,
                    'description' => $description,
                    'is_active' => true,
                ]
            );
        }

        $vehicleTypes = [
            ['Mobil Pribadi (Sedan/Hatchback)', 'Sedan, hatchback, dan city car compact (Brio, Yaris, Civic, Mazda 3).'],
            ['MPV / SUV Medium', 'Mobil keluarga MPV dan SUV medium (Avanza, Innova, CR-V, Pajero, Fortuner).'],
            ['Mobil Niaga / Minibus (Hiace, Elf)', 'Minibus komersial dan niaga berkapasitas besar (Toyota Hiace Commuter/Premio, Isuzu Elf).'],
        ];

        foreach ($vehicleTypes as [$vtName, $vtDesc]) {
            \App\Models\VehicleType::firstOrCreate(
                ['slug' => Str::slug($vtName)],
                ['name' => $vtName, 'description' => $vtDesc, 'is_active' => true]
            );
        }
    }
}
