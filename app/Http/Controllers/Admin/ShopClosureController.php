<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopClosure;
use App\Models\WorkshopBooking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShopClosureController extends Controller
{
    public function index()
    {
        $closures = ShopClosure::orderByDesc('date')->paginate(15);

        // Precompute conflict counts for existing bookings on each closure date
        $closureDates = $closures->pluck('date')->map(fn ($d) => $d->format('Y-m-d'))->toArray();
        $bookingConflicts = WorkshopBooking::whereIn('booking_date', $closureDates)
            ->where('status', '!=', 'cancelled')
            ->selectRaw('booking_date, count(*) as count')
            ->groupBy('booking_date')
            ->pluck('count', 'booking_date')
            ->toArray();

        return view('admin.shop-closures.index', compact('closures', 'bookingConflicts'));
    }

    public function create()
    {
        return view('admin.shop-closures.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date', 'unique:shop_closures,date'],
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'date.required' => 'Tanggal libur toko wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',
            'date.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur toko.',
            'reason.required' => 'Alasan libur toko wajib diisi.',
            'reason.max' => 'Alasan libur maksimal 255 karakter.',
        ]);

        $closure = ShopClosure::create($validated);

        // Check if there are existing active bookings on this new holiday (conflict alert)
        $conflicts = WorkshopBooking::whereDate('booking_date', $closure->date)
            ->where('status', '!=', 'cancelled')
            ->count();

        $msg = "Jadwal toko libur pada tanggal {$closure->date->format('d/m/Y')} berhasil ditambahkan.";
        if ($conflicts > 0) {
            $msg .= " PERHATIAN: Terdapat {$conflicts} booking workshop yang sudah terdaftar pada tanggal ini.";
        }

        return redirect()->route('admin.shop-closures.index')->with('success', $msg);
    }

    public function edit(ShopClosure $shopClosure)
    {
        $conflicts = WorkshopBooking::whereDate('booking_date', $shopClosure->date)
            ->where('status', '!=', 'cancelled')
            ->with(['order.user'])
            ->get();

        return view('admin.shop-closures.edit', compact('shopClosure', 'conflicts'));
    }

    public function update(Request $request, ShopClosure $shopClosure)
    {
        $validated = $request->validate([
            'date' => [
                'required',
                'date',
                Rule::unique('shop_closures', 'date')->ignore($shopClosure->id),
            ],
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'date.required' => 'Tanggal libur toko wajib diisi.',
            'date.unique' => 'Tanggal ini sudah terdaftar sebagai hari libur toko.',
            'reason.required' => 'Alasan libur toko wajib diisi.',
        ]);

        $shopClosure->update($validated);

        return redirect()->route('admin.shop-closures.index')
            ->with('success', "Jadwal toko libur pada tanggal {$shopClosure->date->format('d/m/Y')} berhasil diperbarui.");
    }

    public function destroy(ShopClosure $shopClosure)
    {
        $dateFormatted = $shopClosure->date->format('d/m/Y');
        $shopClosure->delete();

        return redirect()->route('admin.shop-closures.index')
            ->with('success', "Jadwal libur tanggal {$dateFormatted} berhasil dihapus.");
    }
}
