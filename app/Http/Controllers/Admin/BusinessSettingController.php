<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BusinessSetting;
use Illuminate\Http\Request;

class BusinessSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'shop_name' => BusinessSetting::get('shop_name', 'CarTune SCA'),
            'shop_tagline' => BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto'),
            'whatsapp_number' => BusinessSetting::get('whatsapp_number', '081234567890'),
            'phone_number' => BusinessSetting::get('phone_number', '(0281) 123456'),
            'address' => BusinessSetting::get('address', 'Jl. Raya Purwokerto - Banyumas No. 88, Purwokerto, Jawa Tengah'),
            'latitude' => BusinessSetting::get('latitude', ''),
            'longitude' => BusinessSetting::get('longitude', ''),
            'operating_hours' => BusinessSetting::get('operating_hours', 'Senin – Sabtu: 08:30 – 17:00 WIB (Minggu Libur)'),
            'hero_title' => BusinessSetting::get('hero_title', 'Upgrade Tata Suara Mobil Anda dengan CarTune SCA'),
            'hero_subtitle' => BusinessSetting::get('hero_subtitle', 'Spesialis instalasi perangkat audio mobil, setting tuning DSP presisi, fabrikasi box custom, hingga peredaman kabin untuk menghadirkan kenyamanan akustik terbaik di perjalanan Anda.'),
            'about_summary' => BusinessSetting::get('about_summary', 'Melayani konsultasi konfigurasi audio mobil, pengujian RTA mikrofon akustik kabin, dan pemasangan bergaransi.'),
            'instagram_url' => BusinessSetting::get('instagram_url', 'https://instagram.com/scaaudio'),
            'maps_url' => BusinessSetting::get('maps_url', ''),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:100',
            'shop_tagline' => 'nullable|string|max:200',
            'whatsapp_number' => 'nullable|string|max:30',
            'phone_number' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'operating_hours' => 'nullable|string|max:255',
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:1000',
            'about_summary' => 'nullable|string|max:1000',
            'instagram_url' => 'nullable|string|max:255',
            'maps_url' => 'nullable|string|max:500',
        ]);

        foreach ($validated as $key => $value) {
            $group = in_array($key, ['hero_title', 'hero_subtitle', 'about_summary']) ? 'landing' : 'business';
            BusinessSetting::set($key, $value, $group);
        }

        BusinessSetting::clearCache();

        return redirect()->route('admin.settings.index')
            ->with('success', 'Informasi bisnis dan profil website berhasil diperbarui.');
    }
}
