<?php

namespace App\Http\Controllers;

use App\Models\BusinessSetting;
use App\Models\GalleryItem;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::active()
            ->orderBy('name')
            ->get();

        // Gallery: 6 items (featured active first, fallback to latest active)
        $featuredGallery = GalleryItem::with('galleryCategory')
            ->published()
            ->featured()
            ->orderBy('sort_order', 'asc')
            ->latest('published_at')
            ->latest('created_at')
            ->take(6)
            ->get();

        $needed = 6 - $featuredGallery->count();
        if ($needed > 0) {
            $fallbackGallery = GalleryItem::with('galleryCategory')
                ->published()
                ->whereNotIn('id', $featuredGallery->pluck('id'))
                ->orderBy('sort_order', 'asc')
                ->latest('published_at')
                ->latest('created_at')
                ->take($needed)
                ->get();
            $galleryItems = $featuredGallery->concat($fallbackGallery);
        } else {
            $galleryItems = $featuredGallery;
        }

        $workshopLocation = [
            'shop_name' => BusinessSetting::get('shop_name', 'CarTune SCA'),
            'shop_tagline' => BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto'),
            'address' => BusinessSetting::get('address', 'Jl. Raya Purwokerto - Banyumas No. 88, Purwokerto, Jawa Tengah'),
            'operating_hours' => BusinessSetting::get('operating_hours', 'Senin – Sabtu: 08:30 – 17:00 WIB (Minggu Libur)'),
            'latitude' => BusinessSetting::get('latitude'),
            'longitude' => BusinessSetting::get('longitude'),
            'maps_url' => BusinessSetting::get('maps_url'),
        ];

        return view('welcome', compact('services', 'galleryItems', 'workshopLocation'));
    }
}
