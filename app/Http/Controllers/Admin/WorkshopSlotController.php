<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopClosure;
use App\Models\WorkshopBooking;
use App\Models\WorkshopSlot;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WorkshopSlotController extends Controller
{
    public function index(Request $request)
    {
        $selectedDate = $request->get('date') ? Carbon::parse($request->get('date'))->toDateString() : null;

        $query = WorkshopSlot::with(['bookings.order.user'])->orderBy('date')->orderBy('start_time');

        if ($selectedDate) {
            $query->whereDate('date', $selectedDate);
        } else {
            // Default show from today onwards
            $query->whereDate('date', '>=', now()->toDateString());
        }

        $slots = $query->paginate(20)->withQueryString();

        // Check if selected date is a shop closure
        $closureForDate = $selectedDate ? ShopClosure::getClosureForDate($selectedDate) : null;

        // Statistics
        $totalSlotsCount = WorkshopSlot::count();
        $activeSlotsCount = WorkshopSlot::where('is_active', true)->count();
        $upcomingClosuresCount = ShopClosure::whereDate('date', '>=', now()->toDateString())->count();

        // Admin Calendar: Search for Active Jobs within the 14-day window
        $startCalendar = $selectedDate ? Carbon::parse($selectedDate) : now()->startOfDay();
        $windowStart = $startCalendar->copy()->startOfDay();
        $windowEnd = $startCalendar->copy()->addDays(13)->endOfDay();
        $windowStartDateStr = $windowStart->toDateString();
        $windowEndDateStr = $windowEnd->toDateString();

        // Fetch all active bookings that overlap with the 14-day window in one query
        $activeBookingsInWindow = WorkshopBooking::query()
            ->active()
            ->where(function ($q) use ($windowStartDateStr, $windowEndDateStr) {
                $q->where(function ($sub) use ($windowStartDateStr, $windowEndDateStr) {
                    $sub->whereNotNull('start_date')
                        ->whereDate('start_date', '<=', $windowEndDateStr)
                        ->whereDate('end_date', '>=', $windowStartDateStr);
                })->orWhere(function ($sub) use ($windowStartDateStr, $windowEndDateStr) {
                    $sub->whereNull('start_date')
                        ->whereDate('booking_date', '>=', $windowStartDateStr)
                        ->whereDate('booking_date', '<=', $windowEndDateStr);
                });
            })
            ->with(['order.user', 'service'])
            ->get();

        $calendarDays = collect();

        for ($i = 0; $i < 14; $i++) {
            $curr = $startCalendar->copy()->addDays($i);
            $dateStr = $curr->toDateString();

            // Filter active bookings that cover this specific day (handles multi-day and single-day jobs)
            $bookingsForDay = $activeBookingsInWindow->filter(function ($booking) use ($dateStr) {
                $start = $booking->start_date ? $booking->start_date->toDateString() : ($booking->booking_date ? $booking->booking_date->toDateString() : null);
                $end = $booking->end_date ? $booking->end_date->toDateString() : $start;

                if (!$start) {
                    return false;
                }

                return $start <= $dateStr && $end >= $dateStr;
            });

            // Only display dates that have active workshop jobs. Dates without active jobs are omitted.
            if ($bookingsForDay->isEmpty()) {
                continue;
            }

            $statusInfo = WorkshopSlot::getDateStatus($dateStr);

            $formattedBookings = $bookingsForDay->map(function ($booking) use ($curr) {
                $start = $booking->start_date ?: $booking->booking_date;
                $end = $booking->end_date ?: $start;

                $startDateCarbon = $start ? Carbon::parse($start)->startOfDay() : null;
                $currDateCarbon = Carbon::parse($curr)->startOfDay();
                $endDateCarbon = $end ? Carbon::parse($end)->startOfDay() : $startDateCarbon;

                $dayIndex = $startDateCarbon ? ((int) $startDateCarbon->diffInDays($currDateCarbon) + 1) : 1;
                $totalDays = $booking->duration_days ?: ($startDateCarbon && $endDateCarbon ? ((int) $startDateCarbon->diffInDays($endDateCarbon) + 1) : 1);

                return [
                    'order_number' => $booking->order?->order_number,
                    'queue_number' => $booking->queue_number ?? $booking->order?->queue_number,
                    'formatted_queue_number' => $booking->formatted_queue_number ?: $booking->order?->formatted_queue_number,
                    'customer_name' => $booking->order?->customer_name ?? ($booking->order?->user?->name ?? 'Customer'),
                    'service_name' => $booking->service_name ?: ($booking->service?->name ?? 'Layanan'),
                    'vehicle_type' => $booking->vehicle_type ?? 'Mobil',
                    'day_progress' => "Hari ke-{$dayIndex} dari {$totalDays} hari",
                    'status' => $booking->status,
                ];
            })->values();

            $calendarDays->push([
                'date' => $curr,
                'date_str' => $dateStr,
                'date_formatted' => $curr->translatedFormat('d M Y'),
                'day_name' => $curr->translatedFormat('l'),
                'is_today' => $curr->isToday(),
                'status' => $statusInfo['status'],
                'label' => $statusInfo['label'],
                'badge_class' => $statusInfo['badge_class'],
                'capacity' => $statusInfo['capacity'],
                'booked' => $statusInfo['booked'],
                'available' => $statusInfo['available'],
                'reason' => $statusInfo['reason'],
                'active_bookings' => $formattedBookings,
            ]);
        }

        return view('admin.workshop-slots.index', compact(
            'slots',
            'selectedDate',
            'closureForDate',
            'totalSlotsCount',
            'activeSlotsCount',
            'upcomingClosuresCount',
            'calendarDays'
        ));
    }

    public function create(Request $request)
    {
        $defaultDate = $request->get('date', now()->addDay()->toDateString());
        return view('admin.workshop-slots.create', compact('defaultDate'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'date.required' => 'Tanggal slot/jadwal wajib diisi.',
            'capacity.required' => 'Kapasitas pengerjaan harian wajib diisi.',
            'capacity.min' => 'Kapasitas minimal 1 mobil.',
        ]);

        $slot = WorkshopSlot::create([
            'date' => $validated['date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'capacity' => $validated['capacity'],
            'is_active' => $request->boolean('is_active', true),
            'notes' => $validated['notes'] ?? null,
        ]);

        $msg = "Jadwal/Kapasitas workshop tanggal {$slot->date->format('d/m/Y')} ({$slot->capacity} unit) berhasil disimpan.";

        if ($slot->isClosed()) {
            $closure = ShopClosure::getClosureForDate($slot->date);
            $msg .= " Catatan: Tanggal ini sedang ditandai sebagai Toko Libur ({$closure?->reason}). Slot tidak akan dapat dipilih oleh customer kecuali libur dihapus.";
        }

        return redirect()->route('admin.workshop-slots.index', ['date' => $slot->date->toDateString()])
            ->with('success', $msg);
    }

    public function edit(WorkshopSlot $workshopSlot)
    {
        $workshopSlot->load(['bookings.order.user']);
        return view('admin.workshop-slots.edit', compact('workshopSlot'));
    }

    public function update(Request $request, WorkshopSlot $workshopSlot)
    {
        $validated = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i'],
            'capacity' => ['required', 'integer', 'min:' . max(1, $workshopSlot->bookedCount()), 'max:50'],
            'is_active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'capacity.min' => "Kapasitas minimal {$workshopSlot->bookedCount()} karena sudah ada booking terdaftar.",
        ]);

        $workshopSlot->update([
            'date' => $validated['date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'capacity' => $validated['capacity'],
            'is_active' => $request->boolean('is_active'),
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.workshop-slots.index', ['date' => $workshopSlot->date->toDateString()])
            ->with('success', "Jadwal/Kapasitas workshop ({$workshopSlot->date->format('d/m/Y')}) berhasil diperbarui.");
    }

    public function destroy(WorkshopSlot $workshopSlot)
    {
        $hasBookings = $workshopSlot->bookings()->exists();
        $date = $workshopSlot->date->toDateString();

        // Soft delete ensures historical booking references remain intact
        $workshopSlot->update(['is_active' => false]);
        $workshopSlot->delete();

        if ($hasBookings) {
            return redirect()->route('admin.workshop-slots.index', ['date' => $date])
                ->with('success', "Slot berhasil dinonaktifkan dan diarsipkan (soft delete). Histori booking yang terdaftar tetap aman.");
        }

        return redirect()->route('admin.workshop-slots.index', ['date' => $date])
            ->with('success', 'Slot workshop berhasil dihapus.');
    }

    public function toggleActive(WorkshopSlot $workshopSlot)
    {
        $workshopSlot->update([
            'is_active' => !$workshopSlot->is_active,
        ]);

        $status = $workshopSlot->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('admin.workshop-slots.index', ['date' => $workshopSlot->date->toDateString()])
            ->with('success', "Jadwal workshop tanggal {$workshopSlot->date->format('d/m/Y')} berhasil {$status}.");
    }
}
