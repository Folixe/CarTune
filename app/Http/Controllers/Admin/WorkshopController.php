<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkshopController extends Controller
{
    public function index(Request $request): View
    {
        $workshops = Workshop::withCount(['products', 'orders'])
            ->when($request->string('search')->trim()->value(), function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.workshops.index', compact('workshops'));
    }

    public function create(): View
    {
        return view('admin.workshops.create', ['workshop' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Workshop::create($this->validated($request));

        return redirect()->route('admin.workshops.index')->with('success', 'Bengkel berhasil ditambahkan.');
    }

    public function edit(Workshop $workshop): View
    {
        return view('admin.workshops.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop): RedirectResponse
    {
        $workshop->update($this->validated($request));

        return redirect()->route('admin.workshops.index')->with('success', 'Bengkel berhasil diperbarui.');
    }

    public function destroy(Workshop $workshop): RedirectResponse
    {
        if ($workshop->orders()->exists() || $workshop->products()->exists()) {
            $workshop->update(['is_active' => false]);

            return redirect()->route('admin.workshops.index')
                ->with('info', 'Bengkel masih memiliki barang atau riwayat pesanan, sehingga dinonaktifkan alih-alih dihapus.');
        }

        $workshop->delete();

        return redirect()->route('admin.workshops.index')->with('success', 'Bengkel berhasil dihapus.');
    }

    public function toggleActive(Workshop $workshop): RedirectResponse
    {
        $workshop->update(['is_active' => ! $workshop->is_active]);
        $status = $workshop->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.workshops.index')->with('success', "Bengkel berhasil {$status}.");
    }

    /**
     * @return array{name: string, address: string, phone: string|null, opening_hours: string|null, is_active: bool}
     */
    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'opening_hours' => ['nullable', 'string', 'max:255'],
            'is_active' => ['boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        return $validated;
    }
}
