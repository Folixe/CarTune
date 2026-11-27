<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    /**
     * Display listing of gallery items with search and filters.
     */
    public function index(Request $request)
    {
        $categories = GalleryCategory::ordered()->get();

        $galleryItems = GalleryItem::query()
            ->with('galleryCategory')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->search($request->search);
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->byCategory($request->category);
            })
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('is_active', $request->status === 'active');
            })
            ->when($request->filled('is_featured'), function ($q) use ($request) {
                $q->where('is_featured', $request->boolean('is_featured'));
            })
            ->orderBy('sort_order', 'asc')
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.gallery.index', compact('galleryItems', 'categories'));
    }

    /**
     * Show form for creating a new gallery item.
     */
    public function create()
    {
        $categories = GalleryCategory::active()->ordered()->get();
        return view('admin.gallery.create', compact('categories'));
    }

    /**
     * Store newly created gallery item.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'slug' => 'nullable|string|max:255|unique:gallery_items,slug',
            'description' => 'nullable|string|max:3000',
            'image' => 'required|image|mimes:jpeg,jpg,png,webp|max:5120',
            'gallery_category_id' => 'nullable|exists:gallery_categories,id',
            'category' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        // Resolve category name if category ID is provided
        if (!empty($validated['gallery_category_id'])) {
            $cat = GalleryCategory::find($validated['gallery_category_id']);
            if ($cat) {
                $validated['category'] = $cat->name;
            }
        }

        // Generate unique slug
        $slugBase = $validated['slug'] ?: ($validated['title'] ?: ($validated['category'] ?: 'foto-kegiatan'));
        $baseSlug = Str::slug($slugBase) ?: 'foto-galeri';
        $slug = $baseSlug;
        $counter = 1;
        while (GalleryItem::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        // Secure file upload: Laravel creates a cryptographically secure random hashed filename
        $imagePath = $request->file('image')->store('gallery', 'public');

        GalleryItem::create([
            'gallery_category_id' => $validated['gallery_category_id'] ?? null,
            'category' => $validated['category'] ?? null,
            'title' => $validated['title'] ?? null,
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured', false),
            'sort_order' => $validated['sort_order'],
            'published_at' => $validated['published_at'] ?? now(),
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Item galeri kegiatan berhasil ditambahkan.');
    }

    /**
     * Show form for editing existing gallery item.
     */
    public function edit(GalleryItem $galleryItem)
    {
        $categories = GalleryCategory::active()->ordered()->get();
        return view('admin.gallery.edit', compact('galleryItem', 'categories'));
    }

    /**
     * Update specified gallery item.
     */
    public function update(Request $request, GalleryItem $galleryItem)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('gallery_items', 'slug')->ignore($galleryItem->id)],
            'description' => 'nullable|string|max:3000',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'gallery_category_id' => 'nullable|exists:gallery_categories,id',
            'category' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'sort_order' => 'required|integer|min:0',
            'published_at' => 'nullable|date',
        ]);

        // Resolve category name
        if (!empty($validated['gallery_category_id'])) {
            $cat = GalleryCategory::find($validated['gallery_category_id']);
            if ($cat) {
                $validated['category'] = $cat->name;
            }
        } elseif (array_key_exists('gallery_category_id', $validated) && empty($validated['gallery_category_id'])) {
            $validated['category'] = null;
        }

        // Generate unique slug
        $slugBase = $validated['slug'] ?: ($validated['title'] ?: ($validated['category'] ?: $galleryItem->slug));
        $baseSlug = Str::slug($slugBase) ?: 'foto-galeri';
        $slug = $baseSlug;
        $counter = 1;
        while (GalleryItem::where('slug', $slug)->where('id', '!=', $galleryItem->id)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;

        $imagePath = $galleryItem->image_path;

        // Handle image replacement safely
        if ($request->hasFile('image')) {
            // Delete old file if present
            if ($galleryItem->image_path && Storage::disk('public')->exists($galleryItem->image_path)) {
                Storage::disk('public')->delete($galleryItem->image_path);
            }
            $imagePath = $request->file('image')->store('gallery', 'public');
        }

        $galleryItem->update([
            'gallery_category_id' => $validated['gallery_category_id'] ?? null,
            'category' => $validated['category'] ?? $galleryItem->category,
            'title' => $validated['title'] ?? null,
            'slug' => $validated['slug'],
            'description' => $validated['description'] ?? null,
            'image_path' => $imagePath,
            'is_active' => $request->boolean('is_active', false),
            'is_featured' => $request->boolean('is_featured', false),
            'sort_order' => $validated['sort_order'],
            'published_at' => $validated['published_at'] ?? null,
        ]);

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Item galeri berhasil diperbarui.');
    }

    /**
     * Delete gallery item and its stored image safely.
     */
    public function destroy(GalleryItem $galleryItem)
    {
        // Safe image removal to avoid orphan files
        if ($galleryItem->image_path && Storage::disk('public')->exists($galleryItem->image_path)) {
            Storage::disk('public')->delete($galleryItem->image_path);
        }

        $galleryItem->delete();

        return redirect()->route('admin.gallery.index')
            ->with('success', 'Item galeri berhasil dihapus.');
    }

    /**
     * Quick toggle active status.
     */
    public function toggleActive(GalleryItem $galleryItem)
    {
        $newStatus = !$galleryItem->is_active;
        $galleryItem->update(['is_active' => $newStatus]);

        $label = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.gallery.index')
            ->with('success', "Item galeri berhasil {$label}.");
    }
}
