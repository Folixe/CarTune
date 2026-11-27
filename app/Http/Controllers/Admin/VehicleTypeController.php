<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleType;
use App\Models\WorkshopBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VehicleTypeController extends Controller
{
    public function index(Request $request)
    {
        $vehicleTypes = VehicleType::query()
            ->when($request->search, function ($q, $search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.vehicle-types.index', compact('vehicleTypes'));
    }

    public function create()
    {
        return view('admin.vehicle-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $originalSlug = $validated['slug'];
        $counter = 1;
        while (VehicleType::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        VehicleType::create($validated);

        return redirect()->route('admin.vehicle-types.index')
            ->with('success', 'Tipe kendaraan berhasil ditambahkan.');
    }

    public function edit(VehicleType $vehicleType)
    {
        return view('admin.vehicle-types.edit', compact('vehicleType'));
    }

    public function update(Request $request, VehicleType $vehicleType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $originalSlug = $validated['slug'];
        $counter = 1;
        while (VehicleType::where('slug', $validated['slug'])->where('id', '!=', $vehicleType->id)->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        $vehicleType->update($validated);

        return redirect()->route('admin.vehicle-types.index')
            ->with('success', 'Tipe kendaraan berhasil diperbarui.');
    }

    public function destroy(VehicleType $vehicleType)
    {
        $hasBookings = WorkshopBooking::where('vehicle_type', $vehicleType->name)->exists();

        if ($hasBookings) {
            $vehicleType->update(['is_active' => false]);
            return redirect()->route('admin.vehicle-types.index')
                ->with('info', "Tipe kendaraan '{$vehicleType->name}' memiliki riwayat booking workshop. Demi menjaga keutuhan histori transaksi pelanggan, tipe kendaraan dinonaktifkan alih-alih dihapus permanen.");
        }

        $vehicleType->delete();

        return redirect()->route('admin.vehicle-types.index')
            ->with('success', "Tipe kendaraan '{$vehicleType->name}' berhasil dihapus.");
    }

    public function toggleActive(VehicleType $vehicleType)
    {
        $vehicleType->update(['is_active' => !$vehicleType->is_active]);

        $status = $vehicleType->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('admin.vehicle-types.index')
            ->with('success', "Tipe kendaraan '{$vehicleType->name}' berhasil {$status}.");
    }
}
