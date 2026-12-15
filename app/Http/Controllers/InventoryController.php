<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Workshop;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryController extends Controller
{
    /**
     * Public catalog of items (barang) available for pickup at a workshop.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'workshop' => ['nullable', 'integer'],
            'in_stock' => ['nullable', 'boolean'],
        ]);

        $products = Product::availableForPickup()
            ->with(['category', 'workshop', 'images'])
            ->search($filters['search'] ?? null)
            ->when($filters['category'] ?? null, fn ($query, $categoryId) => $query->where('category_id', $categoryId))
            ->when($filters['workshop'] ?? null, fn ($query, $workshopId) => $query->where('workshop_id', $workshopId))
            ->when($request->boolean('in_stock'), fn ($query) => $query->where('stock', '>', 0))
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $workshops = Workshop::active()->orderBy('name')->get();

        return view('inventory.index', compact('products', 'categories', 'workshops'));
    }
}
