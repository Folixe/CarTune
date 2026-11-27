<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'price' => 'nullable|numeric|min:0',
            'pricing_type' => 'required|in:fixed,custom',
            'duration_minutes' => 'nullable|integer|min:1',
            'duration_days_min' => 'nullable|integer|min:1',
            'duration_days_max' => 'nullable|integer|min:1',
            'duration_unit' => 'nullable|string|max:20',
            'daily_capacity' => 'nullable|integer|min:1',
            'vehicle_type_options' => 'nullable|string|max:500',
            'requires_booking' => 'boolean',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $validated['duration_days_min'] = $validated['duration_days_min'] ?? 1;
        $validated['duration_days_max'] = max($validated['duration_days_min'], $validated['duration_days_max'] ?? $validated['duration_days_min']);
        $validated['duration_unit'] = $validated['duration_unit'] ?? 'hari';
        $validated['daily_capacity'] = $validated['daily_capacity'] ?? 1;
        $validated['requires_booking'] = $request->boolean('requires_booking', true);
        $validated['is_active'] = $request->boolean('is_active');

        // Fixed price services must have a price
        if ($validated['pricing_type'] === 'fixed' && (!array_key_exists('price', $validated) || $validated['price'] === null || $validated['price'] === '')) {
            return back()->withErrors(['price' => 'Harga wajib diisi untuk jasa dengan harga tetap.'])
                ->withInput();
        }

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure unique slug
        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Service::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        // Null out price for custom pricing
        if ($validated['pricing_type'] === 'custom') {
            $validated['price'] = null;
        }

        if ($request->hasFile('image')) {
            $validated['image_path'] = $request->file('image')->store('services', 'public');
        }

        Service::create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:5000',
            'price' => 'nullable|numeric|min:0',
            'pricing_type' => 'required|in:fixed,custom',
            'duration_minutes' => 'nullable|integer|min:1',
            'duration_days_min' => 'nullable|integer|min:1',
            'duration_days_max' => 'nullable|integer|min:1',
            'duration_unit' => 'nullable|string|max:20',
            'daily_capacity' => 'nullable|integer|min:1',
            'vehicle_type_options' => 'nullable|string|max:500',
            'requires_booking' => 'boolean',
            'is_active' => 'boolean',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $validated['duration_days_min'] = $validated['duration_days_min'] ?? 1;
        $validated['duration_days_max'] = max($validated['duration_days_min'], $validated['duration_days_max'] ?? $validated['duration_days_min']);
        $validated['duration_unit'] = $validated['duration_unit'] ?? 'hari';
        $validated['daily_capacity'] = $validated['daily_capacity'] ?? 1;
        $validated['requires_booking'] = $request->boolean('requires_booking', true);
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['pricing_type'] === 'fixed' && (!array_key_exists('price', $validated) || $validated['price'] === null || $validated['price'] === '')) {
            return back()->withErrors(['price' => 'Harga wajib diisi untuk jasa dengan harga tetap.'])
                ->withInput();
        }

        $validated['slug'] = Str::slug($validated['name']);

        $originalSlug = $validated['slug'];
        $counter = 1;
        while (Service::where('slug', $validated['slug'])->where('id', '!=', $service->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        if ($validated['pricing_type'] === 'custom') {
            $validated['price'] = null;
        }

        if ($request->hasFile('image')) {
            if ($service->image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($service->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('services', 'public');
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->orderItems()->exists() || $service->workshopBookings()->exists()) {
            $service->update(['is_active' => false]);
            return redirect()->route('admin.services.index')
                ->with('info', 'Layanan memiliki riwayat pesanan/booking. Demi integritas histori transaksi, layanan dinonaktifkan alih-alih dihapus permanen.');
        }

        if ($service->image_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($service->image_path);
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    public function toggleActive(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);

        $status = $service->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.services.index')
            ->with('success', "Layanan berhasil {$status}.");
    }
}
