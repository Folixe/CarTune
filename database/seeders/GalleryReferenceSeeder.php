<?php

namespace Database\Seeders;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GalleryReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $categories = GalleryCategory::pluck('id', 'slug');
            $position = 100;
            foreach (config('gallery_photos') as $id => $photo) {
                $path = "images/gallery/{$id}.webp";
                $slug = 'inspirasi-'.Str::slug($photo['title']);
                $position++;
                if (GalleryItem::withTrashed()->where('image_path', $path)->orWhere('slug', $slug)->exists()) {
                    continue;
                }

                GalleryItem::create([
                    'gallery_category_id' => $categories[Str::slug($photo['category'])] ?? null,
                    'category' => $photo['category'],
                    'title' => $photo['title'],
                    'slug' => $slug,
                    'description' => $photo['description'],
                    'image_path' => $path,
                    'sort_order' => $position,
                    'is_active' => true,
                ]);
            }
        });
    }
}
