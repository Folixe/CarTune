<?php

namespace App\Http\Controllers;

use App\Models\GalleryCategory;
use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display public gallery list with category filter and lightbox support.
     */
    public function index(Request $request)
    {
        $categories = GalleryCategory::active()->ordered()->get();

        $selectedCategory = $request->query('category');

        $query = GalleryItem::query()
            ->with('galleryCategory')
            ->published();

        if ($request->filled('category') && $request->category !== 'all') {
            $query->byCategory($request->category);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $galleryItems = $query
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order', 'asc')
            ->latest('published_at')
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('gallery.index', compact('galleryItems', 'categories', 'selectedCategory'));
    }

    /**
     * Display single gallery item detail.
     */
    public function show(GalleryItem $galleryItem)
    {
        // Guard against unauthorized view of unpublished/inactive items
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
        if (!$isAdmin && !$galleryItem->isPublished()) {
            abort(404);
        }

        $galleryItem->load('galleryCategory');

        // Related items from same category
        $relatedItems = GalleryItem::query()
            ->with('galleryCategory')
            ->published()
            ->where('id', '!=', $galleryItem->id)
            ->when($galleryItem->gallery_category_id, function ($q) use ($galleryItem) {
                $q->where('gallery_category_id', $galleryItem->gallery_category_id);
            })
            ->orderBy('sort_order', 'asc')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('gallery.show', compact('galleryItem', 'relatedItems'));
    }
}
