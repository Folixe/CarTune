<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryCategoryController extends Controller
{
    /**
     * Display listing of gallery categories.
     */
    public function index()
    {
        $categories = GalleryCategory::withCount('galleryItems')
            ->ordered()
            ->paginate(20);

        return view('admin.gallery-categories.index', compact('categories'));
    }

    /**
     * Store newly created category.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100|unique:gallery_categories,slug',
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $slugInput = $validated['slug'] ?? null;
        $baseSlug = Str::slug($slugInput ?: $validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (GalleryCategory::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;
        $validated['is_active'] = $request->boolean('is_active', true);

        GalleryCategory::create($validated);

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Kategori galeri berhasil ditambahkan.');
    }

    /**
     * Update category.
     */
    public function update(Request $request, GalleryCategory $galleryCategory)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('gallery_categories', 'slug')->ignore($galleryCategory->id)],
            'description' => 'nullable|string|max:500',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $slugInput = $validated['slug'] ?? null;
        $baseSlug = Str::slug($slugInput ?: $validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (GalleryCategory::where('slug', $slug)->where('id', '!=', $galleryCategory->id)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;
        $validated['is_active'] = $request->boolean('is_active', false);

        $galleryCategory->update($validated);

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Kategori galeri berhasil diperbarui.');
    }

    /**
     * Delete category safely.
     */
    public function destroy(GalleryCategory $galleryCategory)
    {
        if ($galleryCategory->galleryItems()->exists()) {
            $galleryCategory->update(['is_active' => false]);
            return redirect()->route('admin.gallery-categories.index')
                ->with('info', 'Kategori memiliki foto terkait. Kategori dinonaktifkan demi integritas data galeri.');
        }

        $galleryCategory->delete();

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Kategori galeri berhasil dihapus.');
    }

    /**
     * Quick toggle category active status.
     */
    public function toggleActive(GalleryCategory $galleryCategory)
    {
        $galleryCategory->update(['is_active' => !$galleryCategory->is_active]);

        return redirect()->route('admin.gallery-categories.index')
            ->with('success', 'Status kategori berhasil diperbarui.');
    }
}
