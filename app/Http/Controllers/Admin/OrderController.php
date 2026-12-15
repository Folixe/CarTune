<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\InventoryOrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function recordBoxPrice(Request $request, Order $order): RedirectResponse
    {
        $detail = $order->customDetail;
        abort_unless($order->isCustom() && $order->status === 'completed' && $detail?->custom_type === 'boks_subwoofer'
            && ($detail->box_estimate['spec']['scope'] ?? null) === 'custom', 422);
        $values = $request->validate([
            'settled_price' => ['required', 'integer', 'between:1,1000000000'],
            'actual_design' => ['required', 'in:sealed,ported'],
            'actual_finish' => ['required', 'in:karpet,vinil,polos'],
            'box_only_confirmed' => ['accepted'],
            'agreed_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today', 'after_or_equal:'.$order->created_at->toDateString()],
        ]);
        $detail->box_training_example = [
            'id_pekerjaan_anonim' => 'CTB-'.$detail->getKey(),
            'tanggal_persetujuan' => $values['agreed_on'],
            'model_mobil' => $detail->vehicle_model,
            'diameter_subwoofer_inci' => (string) $detail->box_estimate['spec']['size'],
            'jenis_boks' => $values['actual_design'], 'finishing' => $values['actual_finish'],
            'jumlah_subwoofer' => '1', 'perlu_pemasangan_di_mobil' => '0',
            'cakupan_disepakati' => 'boks_saja', 'harga_boks_dan_jasa_disepakati_idr' => (string) $values['settled_price'],
        ];
        $detail->save();

        return back()->with('success', 'Harga pekerjaan terverifikasi tersimpan untuk pelatihan.');
    }

    /**
     * Display a listing of orders for admin with type & status filtering.
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        $status = $request->get('status', 'all');
        $search = $request->get('search');

        $query = Order::with(['user', 'payment', 'workshopBooking', 'workshop', 'customDetail.images', 'items'])
            ->withCount('items');

        // Filter by Order Type: all, service, custom, product
        if ($type === 'service') {
            $query->whereNotIn('order_type', ['custom', 'product']);
        } elseif ($type === 'custom') {
            $query->where('order_type', 'custom');
        } elseif ($type === 'product') {
            $query->where('order_type', 'product');
        }

        // Filter by Order Status
        $validStatuses = ['pending', 'pending_payment', 'paid', 'processing', 'ready_for_pickup', 'completed', 'cancelled'];
        if ($status !== 'all' && in_array($status, $validStatuses, true)) {
            $query->where('status', $status);
        }

        // Search by order_number, customer name, phone, or custom vehicle
        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('shipping_name', 'like', "%{$search}%")
                    ->orWhere('shipping_phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('customDetail', function ($cq) use ($search) {
                        $cq->where('vehicle_brand', 'like', "%{$search}%")
                            ->orWhere('vehicle_model', 'like', "%{$search}%")
                            ->orWhere('custom_type', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->latest('created_at')->paginate(15)->withQueryString();

        $counts = [
            'all' => Order::count(),
            'service' => Order::whereNotIn('order_type', ['custom', 'product'])->count(),
            'custom' => Order::where('order_type', 'custom')->count(),
            'product' => Order::where('order_type', 'product')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'type', 'status', 'search', 'counts'));
    }

    /**
     * Display the specified order details for admin.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'payment.bankAccount',
            'items.product',
            'items.service',
            'workshopBooking',
            'workshop',
            'customDetail.images',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status using existing order lifecycle.
     */
    public function updateStatus(Request $request, Order $order, InventoryOrderService $inventoryOrders): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,pending_payment,paid,processing,ready_for_pickup,completed,cancelled'],
        ]);

        if ($order->isProductOrder()) {
            $order = $inventoryOrders->changeStatus($order, $validated['status']);
            $stockNote = $order->status === 'cancelled' ? ' Stok barang telah dikembalikan.' : '';

            return redirect()->route('admin.orders.show', $order)
                ->with('success', "Status pesanan #{$order->order_number} berhasil diperbarui menjadi {$order->status_label}.{$stockNote}");
        }

        $order->update([
            'status' => $validated['status'],
            'status_changed_at' => $order->status !== $validated['status'] ? now() : $order->status_changed_at,
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', "Status pesanan #{$order->order_number} berhasil diperbarui menjadi {$order->status_label}.");
    }
}
