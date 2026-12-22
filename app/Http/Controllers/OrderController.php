<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Bump when resources/views/orders/pdf/document.blade.php changes so cached PDFs are regenerated.
     */
    private const PDF_LAYOUT_VERSION = 'a4-normal-v2';

    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['payment', 'items', 'workshop'])
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Enforce ownership: customer can only view their own order
        abort_unless(
            $order->user_id === auth()->id() || auth()->user()->isAdmin(),
            403,
            'Anda tidak berwenang melihat pesanan ini.'
        );

        $order->load(['items.product', 'items.service', 'payment', 'workshop']);

        return view('orders.show', compact('order'));
    }

    public function downloadDocument(Order $order)
    {
        // 1. Ownership & Admin Authorization check
        abort_unless(
            $order->user_id === auth()->id() || auth()->user()->isAdmin(),
            403,
            'Anda tidak berwenang mengakses dokumen pesanan ini.'
        );

        // 2. Strict Payment Verification Check
        $payment = $order->payment;
        if (! $payment || ! $payment->isPaid()) {
            abort(403, 'Nota dan tiket pengambilan hanya dapat diunduh setelah pembayaran berhasil diverifikasi.');
        }

        // 3. Sanitize filename
        $safeOrderNumber = preg_replace('/[^A-Za-z0-9_-]/', '-', $order->order_number);
        $filename = "CarTune-SCA-{$safeOrderNumber}.pdf";

        // 4. Version-aware storage caching (Filesystem Storage to support raw PDF binary safely without database charset issues)
        $versionKey = md5(implode(':', [
            self::PDF_LAYOUT_VERSION,
            $order->updated_at?->timestamp ?? 0,
            $payment->updated_at?->timestamp ?? 0,
            $order->workshopBooking?->updated_at?->timestamp ?? 0,
        ]));

        $cacheDir = 'order_docs';
        $cachePath = "{$cacheDir}/{$order->id}_{$versionKey}.pdf";

        if (Storage::disk('local')->exists($cachePath)) {
            $pdfContent = Storage::disk('local')->get($cachePath);
        } else {
            // Eager load snapshot data & relations for template
            $order->load([
                'items.product',
                'items.service',
                'payment.bankAccount',
                'workshopBooking',
                'user',
            ]);

            // Generate 2-page PDF (Nota + Tiket Pengambilan)
            $pdf = Pdf::loadView('orders.pdf.document', compact('order', 'payment'));
            $pdf->setPaper('a4', 'portrait');

            $pdfContent = $pdf->output();

            try {
                // Invalidate any older cached versions for this order
                $oldFiles = Storage::disk('local')->files($cacheDir);
                foreach ($oldFiles as $oldFile) {
                    if (str_starts_with(basename($oldFile), "{$order->id}_")) {
                        Storage::disk('local')->delete($oldFile);
                    }
                }

                Storage::disk('local')->put($cachePath, $pdfContent);
            } catch (\Throwable $e) {
                Log::warning('Could not cache order PDF to disk: '.$e->getMessage());
            }
        }

        // 5. Response: Default inline (stream directly into browser tab's PDF viewer)
        // If ?download=1 is explicitly passed, fallback to attachment download
        $disposition = request()->boolean('download') ? 'attachment' : 'inline';

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'Cache-Control' => 'private, no-cache, must-revalidate',
        ]);
    }
}
