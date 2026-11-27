<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkshopBooking;
use App\Models\WorkshopSlot;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Grouped Counts for Performance (Avoid N+1 queries)
        $orderCountsByStatus = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        $paymentCountsByStatus = Payment::selectRaw('payment_status, count(*) as count')
            ->groupBy('payment_status')
            ->pluck('count', 'payment_status');

        $paymentCountsByMethod = Payment::selectRaw('payment_method, count(*) as count')
            ->groupBy('payment_method')
            ->pluck('count', 'payment_method');

        // 2. Main Statistic Cards (Service-focused)
        $stats = [
            'total_orders' => Order::count(),
            'orders_today' => Order::whereDate('created_at', now()->toDateString())->count(),
            'active_workshop_jobs' => WorkshopBooking::active()->count(),
            'active_services' => Service::where('is_active', true)->count(),
            'total_services' => Service::count(),
        ];

        // 3. Pekerjaan Workshop Aktif (Recent up to 5)
        $activeWorkshopBookings = WorkshopBooking::active()
            ->with(['order.user', 'service'])
            ->orderBy('start_date')
            ->orderBy('booking_date')
            ->take(5)
            ->get()
            ->map(function ($booking) {
                $start = $booking->start_date ?: $booking->booking_date;
                $end = $booking->end_date ?: $start;
                $startDateCarbon = $start ? Carbon::parse($start)->startOfDay() : null;
                $currDateCarbon = now()->startOfDay();
                $endDateCarbon = $end ? Carbon::parse($end)->startOfDay() : $startDateCarbon;

                $dayIndex = $startDateCarbon && $currDateCarbon->gte($startDateCarbon)
                    ? min((int) $startDateCarbon->diffInDays($currDateCarbon) + 1, $booking->duration_days ?: 1)
                    : 1;
                $totalDays = $booking->duration_days ?: ($startDateCarbon && $endDateCarbon ? ((int) $startDateCarbon->diffInDays($endDateCarbon) + 1) : 1);

                $booking->computed_day_progress = "Hari ke-{$dayIndex} dari {$totalDays}";
                return $booking;
            });

        // 6. Kapasitas Workshop Hari Ini (using Phase 5 scheduling engine)
        $todayWorkshopStatus = WorkshopSlot::getDateStatus(now()->toDateString());

        // 7. Pesanan Terbaru (5 latest orders)
        $recentOrders = Order::with(['user', 'payment', 'items', 'workshopBooking'])
            ->latest()
            ->take(5)
            ->get();

        // 8. Ringkasan Pesanan (Order Status Breakdown)
        $orderStatusSummary = [
            'pending_payment' => [
                'label' => 'Menunggu Pembayaran',
                'count' => (int) $orderCountsByStatus->get('pending_payment', 0),
                'class' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
            ],
            'paid' => [
                'label' => 'Sudah Dibayar',
                'count' => (int) $orderCountsByStatus->get('paid', 0),
                'class' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
            ],
            'processing' => [
                'label' => 'Diproses',
                'count' => (int) $orderCountsByStatus->get('processing', 0),
                'class' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30',
            ],
            'ready_for_pickup' => [
                'label' => 'Siap Diambil',
                'count' => (int) $orderCountsByStatus->get('ready_for_pickup', 0),
                'class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            ],
            'completed' => [
                'label' => 'Selesai',
                'count' => (int) $orderCountsByStatus->get('completed', 0),
                'class' => 'bg-zinc-800 text-zinc-300 border-white/10',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'count' => (int) $orderCountsByStatus->get('cancelled', 0),
                'class' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
            ],
        ];

        // 9. Ringkasan Pembayaran (Payment Status & Method Breakdown)
        $paymentStatusSummary = [
            'waiting_verification' => [
                'label' => 'Menunggu Verifikasi',
                'count' => (int) $paymentCountsByStatus->get('waiting_verification', 0),
                'class' => 'bg-sky-500/15 text-sky-300 border-sky-500/30',
            ],
            'paid' => [
                'label' => 'Pembayaran Berhasil',
                'count' => (int) $paymentCountsByStatus->get('paid', 0),
                'class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            ],
            'pending' => [
                'label' => 'Menunggu Pembayaran',
                'count' => (int) $paymentCountsByStatus->get('pending', 0),
                'class' => 'bg-amber-500/15 text-amber-300 border-amber-500/30',
            ],
            'rejected' => [
                'label' => 'Ditolak',
                'count' => (int) $paymentCountsByStatus->get('rejected', 0),
                'class' => 'bg-rose-500/15 text-rose-300 border-rose-500/30',
            ],
        ];

        $paymentMethodSummary = [
            'transfer' => [
                'label' => 'Transfer Bank',
                'count' => (int) $paymentCountsByMethod->get('transfer', 0),
                'class' => 'bg-indigo-500/15 text-indigo-300 border-indigo-500/30',
            ],
            'cash' => [
                'label' => 'Tunai (Cash)',
                'count' => (int) $paymentCountsByMethod->get('cash', 0),
                'class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30',
            ],
        ];

        return view('admin.dashboard', compact(
            'stats',
            'activeWorkshopBookings',
            'todayWorkshopStatus',
            'recentOrders',
            'orderStatusSummary',
            'paymentStatusSummary',
            'paymentMethodSummary'
        ));
    }
}
