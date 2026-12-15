<?php

namespace App\Http\Controllers;

use App\Models\CustomOrderDetail;
use App\Models\CustomOrderImage;
use App\Models\Order;
use App\Services\BoxPriceEstimator;
use App\Services\CustomInstallationEstimator;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomRequestController extends Controller
{
    public function estimateBox(Request $request, BoxPriceEstimator $estimator): JsonResponse
    {
        abort_if($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'custom_type' => ['required', 'in:boks_subwoofer'],
            'vehicle_model' => ['required', 'string', 'max:100'],
            'vehicle_brand' => ['nullable', 'string', 'max:100'],
            'vehicle_year' => ['nullable', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'description' => ['nullable', 'string', 'max:5000'],
            ...BoxPriceEstimator::rules(),
        ]);
        $estimate = $estimator->estimate($data);
        $token = Crypt::encryptString(json_encode([
            'signature' => $this->estimateSignature($request), 'estimate' => $estimate,
        ], JSON_THROW_ON_ERROR));

        return response()->json(['estimate' => $estimate, 'token' => $token,
            'html' => view('custom-requests.box-result', compact('estimate'))->render()]);
    }

    private function estimateSignature(Request $request): string
    {
        $values = [$request->user()->getAuthIdentifier()];
        foreach (['custom_type', 'vehicle_brand', 'vehicle_model', 'vehicle_year', 'description',
            'box_scope', 'box_size', 'box_design', 'box_finish', 'box_width', 'box_height', 'box_depth'] as $field) {
            $values[] = (string) $request->input($field, '');
        }

        return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
    }

    private function submittedEstimate(Request $request, array $validated): ?array
    {
        if ($validated['custom_type'] !== 'boks_subwoofer' || ! isset($validated['box_scope'])) {
            return null;
        }
        if ($request->filled('estimate_token')) {
            try {
                $preview = json_decode(Crypt::decryptString($validated['estimate_token']), true);
                if (($preview['signature'] ?? null) === $this->estimateSignature($request)) {
                    return $preview['estimate'];
                }
            } catch (DecryptException) {
                // A manual request can still be submitted without a verified preview.
            }
        }

        return ['kind' => 'review', 'spec' => BoxPriceEstimator::specifications($validated),
            'note' => 'Spesifikasi diajukan untuk penawaran teknisi.'];
    }

    public function estimateInstallation(Request $request, CustomInstallationEstimator $estimator): JsonResponse
    {
        abort_if($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'custom_type' => ['required', 'in:'.implode(',', CustomInstallationEstimator::SUPPORTED_TYPES)],
            'vehicle_type' => ['required', 'in:mobil_pribadi,mobil_niaga,lainnya'],
            ...CustomInstallationEstimator::rules(),
        ]);

        $estimate = $estimator->estimate($data);
        $token = Crypt::encryptString(json_encode([
            'signature' => $this->installEstimateSignature($request),
            'estimate' => $estimate,
        ], JSON_THROW_ON_ERROR));

        return response()->json([
            'estimate' => $estimate,
            'token' => $token,
            'html' => view('custom-requests.install-result', compact('estimate'))->render(),
        ]);
    }

    private function installEstimateSignature(Request $request): string
    {
        $interior = (string) $request->input('install_interior_design', '');
        if ($interior === '') {
            $interior = $request->boolean('install_custom_panel') ? 'door_pod' : 'none';
        }

        $area = $request->input('install_area_m2');
        $normalizedArea = ($area !== null && $area !== '') ? (string) ((float) $area) : '';

        $values = [
            $request->user()->getAuthIdentifier(),
            (string) $request->input('custom_type', ''),
            (string) $request->input('vehicle_type', ''),
            $request->boolean('install_supplies_own') ? '1' : '0',
            (string) $request->input('install_component_tier', 'mid'),
            (string) $request->input('install_sound_character', 'balanced'),
            (string) ((int) $request->input('install_speaker_pairs', 0)),
            (string) ((int) $request->input('install_subwoofer_count', 0)),
            $request->boolean('install_has_amplifier') ? '1' : '0',
            $request->boolean('install_has_head_unit') ? '1' : '0',
            $request->boolean('install_has_dsp') ? '1' : '0',
            $request->boolean('install_has_camera_360') ? '1' : '0',
            $request->boolean('install_has_dashcam') ? '1' : '0',
            $request->boolean('install_has_ambient_light') ? '1' : '0',
            $request->boolean('install_is_3way') ? '1' : '0',
            (string) $request->input('install_damping_scope', 'none'),
            $normalizedArea,
            $interior,
        ];

        return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR));
    }

    private function submittedInstallEstimate(Request $request, array $validated): ?array
    {
        if (! in_array($validated['custom_type'], CustomInstallationEstimator::SUPPORTED_TYPES, true)
            || ! isset($validated['install_supplies_own'])) {
            return null;
        }

        if ($request->filled('install_estimate_token')) {
            try {
                $preview = json_decode(Crypt::decryptString($validated['install_estimate_token']), true);
                if (($preview['signature'] ?? null) === $this->installEstimateSignature($request)) {
                    return $preview['estimate'];
                }
            } catch (DecryptException) {
                // Allow manual submission without verified preview.
            }
        }

        return [
            'kind' => 'review',
            'spec' => CustomInstallationEstimator::specifications($validated),
            'note' => 'Spesifikasi pemasangan diajukan untuk penawaran teknisi.',
        ];
    }

    /**
     * Show the custom request application form.
     */
    public function create()
    {
        $user = auth()->user();

        // Admin does not use customer submission form
        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('info', 'Admin mengelola pesanan custom melalui menu Pesanan.');
        }

        return view('custom-requests.create', compact('user'));
    }

    /**
     * Store a newly created custom request as a new Order directly.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun admin tidak dapat membuat pesanan custom.');
        }

        $validated = $request->validate([
            // Customer Info
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],

            // Vehicle Info
            'vehicle_brand' => ['required', 'string', 'max:100'],
            'vehicle_model' => ['required', 'string', 'max:100'],
            'vehicle_year' => ['nullable', 'integer', 'min:1950', 'max:'.(date('Y') + 1)],
            'vehicle_type' => ['required', 'string', 'in:mobil_pribadi,mobil_niaga,lainnya'],
            'vehicle_type_other' => ['required_if:vehicle_type,lainnya', 'nullable', 'string', 'max:100'],

            // Custom Type
            'custom_type' => ['required', 'string', 'in:boks_subwoofer,custom_audio,upgrade_audio,custom_interior,soundproofing,instalasi_perangkat,tuning_dsp,aksesori_kamera,lainnya'],
            ...($request->input('custom_type') === 'boks_subwoofer' && $request->has('box_scope') ? BoxPriceEstimator::rules() : []),
            ...($request->input('custom_type') !== 'boks_subwoofer' && in_array($request->input('custom_type'), CustomInstallationEstimator::SUPPORTED_TYPES, true) && $request->has('install_supplies_own') ? CustomInstallationEstimator::rules() : []),
            'estimate_token' => ['nullable', 'string', 'max:30000'],
            'install_estimate_token' => ['nullable', 'string', 'max:30000'],
            'custom_type_other' => ['required_if:custom_type,lainnya', 'nullable', 'string', 'max:100'],

            // Request Details
            'description' => ['required', 'string', 'min:10', 'max:5000'],

            // Estimated Budget (Optional)
            'budget_range' => ['nullable', 'string', 'in:under_3m,3m_5m,5m_10m,10m_20m,above_20m,undecided'],

            // Upload Reference Photos (Max 5 images, max 2MB each)
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['file', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ], [
            'customer_name.required' => 'Nama lengkap pemesan wajib diisi.',
            'customer_phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'vehicle_brand.required' => 'Merk kendaraan wajib diisi (misal: Toyota, Honda).',
            'vehicle_model.required' => 'Model/tipe kendaraan wajib diisi (misal: Avanza, Jazz).',
            'vehicle_year.integer' => 'Tahun kendaraan harus berupa angka tahun yang valid.',
            'vehicle_type.required' => 'Pilih jenis kendaraan Anda.',
            'vehicle_type_other.required_if' => 'Mohon jelaskan jenis kendaraan Anda jika memilih opsi Lainnya.',
            'custom_type.required' => 'Pilih jenis kebutuhan custom Anda.',
            'custom_type_other.required_if' => 'Mohon jelaskan jenis custom yang diinginkan jika memilih opsi Lainnya.',
            'description.required' => 'Deskripsi kebutuhan custom wajib dijelaskan.',
            'description.min' => 'Deskripsi kebutuhan minimal 10 karakter.',
            'images.max' => 'Maksimal 5 foto referensi yang dapat diunggah.',
            'images.*.image' => 'File yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap gambar maksimal 2 MB.',
        ]);

        $uploadedPaths = [];

        try {
            $order = DB::transaction(function () use ($validated, $request, $user, &$uploadedPaths) {
                // 1. Generate unique server-side order number
                do {
                    $orderNumber = 'CT-'.date('Ymd').'-'.strtoupper(Str::random(5));
                } while (Order::where('order_number', $orderNumber)->exists());

                // 2. Create Order record with type custom and initial status pending
                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => $orderNumber,
                    'order_type' => 'custom',
                    'pickup_code' => null,
                    'status' => 'pending',
                    'subtotal' => 0,
                    'shipping_cost' => 0,
                    'total' => 0,
                    'requires_shipping' => false,
                    'shipping_name' => trim($validated['customer_name']),
                    'shipping_phone' => trim($validated['customer_phone']),
                    'shipping_address' => null,
                    'shipping_city' => null,
                    'shipping_postal_code' => null,
                    'queue_number' => null, // Scheduled later when date is arranged
                    'service_date' => null,
                    'notes' => null,
                ]);

                // 3. Create CustomOrderDetail record
                $customDetail = CustomOrderDetail::create([
                    'order_id' => $order->id,
                    'vehicle_brand' => trim($validated['vehicle_brand']),
                    'vehicle_model' => trim($validated['vehicle_model']),
                    'vehicle_year' => ! empty($validated['vehicle_year']) ? (int) $validated['vehicle_year'] : null,
                    'vehicle_type' => $validated['vehicle_type'],
                    'vehicle_type_other' => $validated['vehicle_type'] === 'lainnya' ? trim($validated['vehicle_type_other'] ?? '') : null,
                    'custom_type' => $validated['custom_type'],
                    'custom_type_other' => $validated['custom_type'] === 'lainnya' ? trim($validated['custom_type_other'] ?? '') : null,
                    'description' => trim($validated['description']),
                    'budget_range' => $validated['budget_range'] ?? 'undecided',
                    'box_estimate' => $this->submittedEstimate($request, $validated),
                    'install_estimate' => $this->submittedInstallEstimate($request, $validated),
                ]);

                // 4. Save uploaded images
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $file) {
                        if ($file && $file->isValid()) {
                            $storedPath = $file->store('custom_orders', 'public');
                            $uploadedPaths[] = $storedPath;

                            CustomOrderImage::create([
                                'custom_order_detail_id' => $customDetail->id,
                                'image_path' => $storedPath,
                                'original_name' => $file->getClientOriginalName(),
                            ]);
                        }
                    }
                }

                // If user doesn't have phone set, update profile phone
                if (empty($user->phone) && ! empty($validated['customer_phone'])) {
                    $user->update(['phone' => trim($validated['customer_phone'])]);
                }

                return $order;
            });

            return redirect()->route('orders.show', $order)
                ->with('success', 'Pesanan Custom Request berhasil dibuat. Silakan pantau perkembangan pesanan Anda melalui halaman Pesanan.');
        } catch (\Throwable $e) {
            // Clean up any uploaded files if transaction failed
            foreach ($uploadedPaths as $path) {
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }

            Log::error('Failed to submit Custom Request order: '.$e->getMessage(), [
                'exception' => $e,
                'user_id' => $user->id,
            ]);

            return back()->withInput()->with('error', 'Terjadi kendala saat menyimpan pesanan Custom Request Anda. Silakan coba kembali.');
        }
    }
}
