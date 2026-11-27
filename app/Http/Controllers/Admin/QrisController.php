<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Qris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class QrisController extends Controller
{
    public function index()
    {
        $qrises = Qris::orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->paginate(15);

        $activeCount = Qris::where('is_active', true)->count();
        $totalCount = Qris::count();

        return view('admin.qris.index', compact('qrises', 'activeCount', 'totalCount'));
    }

    public function create()
    {
        return view('admin.qris.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['required', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama QRIS wajib diisi.',
            'image.required' => 'File gambar QRIS wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format file yang diterima: JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran file gambar QRIS maksimal 2MB.',
        ]);

        $path = $request->file('image')->store('qris', 'public');

        // If explicitly checked OR this is the first QRIS, make it active
        $shouldActivate = $request->boolean('is_active') || Qris::where('is_active', true)->doesntExist();

        DB::transaction(function () use ($validated, $path, $shouldActivate) {
            if ($shouldActivate) {
                Qris::where('is_active', true)->update(['is_active' => false]);
            }

            Qris::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'image_path' => $path,
                'is_active' => $shouldActivate,
            ]);
        });

        return redirect()->route('admin.qris.index')
            ->with('success', 'Data QRIS berhasil ditambahkan.');
    }

    public function edit(Qris $qris)
    {
        return view('admin.qris.edit', compact('qris'));
    }

    public function update(Request $request, Qris $qris)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama QRIS wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format file yang diterima: JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran file gambar QRIS maksimal 2MB.',
        ]);

        $newImagePath = null;
        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('qris', 'public');
        }

        $isRequestingActive = $request->boolean('is_active');

        // Prevent deactivating the only active QRIS
        if ($qris->is_active && !$isRequestingActive && Qris::where('is_active', true)->count() <= 1) {
            return back()->withInput()->with('error', 'Tidak dapat menonaktifkan QRIS ini. Minimal harus ada satu QRIS aktif.');
        }

        DB::transaction(function () use ($qris, $validated, $newImagePath, $isRequestingActive) {
            $oldPath = $qris->image_path;

            if ($isRequestingActive) {
                Qris::where('id', '!=', $qris->id)->where('is_active', true)->update(['is_active' => false]);
            }

            $updateData = [
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'is_active' => $isRequestingActive,
            ];

            if ($newImagePath) {
                $updateData['image_path'] = $newImagePath;
            }

            $qris->update($updateData);

            if ($newImagePath && $oldPath && $oldPath !== $newImagePath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }
        });

        return redirect()->route('admin.qris.index')
            ->with('success', 'Data QRIS berhasil diperbarui.');
    }

    public function destroy(Qris $qris)
    {
        // Safe delete rule: Block delete if this QRIS is currently active
        if ($qris->is_active) {
            return redirect()->route('admin.qris.index')
                ->with('error', 'QRIS aktif tidak dapat dihapus sebelum mengganti QRIS aktif.');
        }

        $imagePath = $qris->image_path;
        $qris->delete();

        if ($imagePath && Storage::disk('public')->exists($imagePath)) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()->route('admin.qris.index')
            ->with('success', 'Data QRIS berhasil dihapus.');
    }

    public function toggleActive(Qris $qris)
    {
        // If already active, prevent deactivating the only one
        if ($qris->is_active) {
            return redirect()->route('admin.qris.index')
                ->with('error', 'QRIS aktif tidak dapat dinonaktifkan secara manual. Silakan aktifkan QRIS lain sebagai pengganti.');
        }

        // Activate this QRIS and deactivate all others in a transaction
        DB::transaction(function () use ($qris) {
            Qris::where('id', '!=', $qris->id)->where('is_active', true)->update(['is_active' => false]);
            $qris->update(['is_active' => true]);
        });

        return redirect()->route('admin.qris.index')
            ->with('success', "QRIS \"{$qris->name}\" berhasil diaktifkan sebagai QRIS utama.");
    }
}
