@php $in = 'w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none'; @endphp
<div class="max-w-3xl space-y-6 rounded-xl border border-white/10 bg-zinc-900/60 p-6">
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="name" class="block text-sm mb-1 text-zinc-400">Nama Layanan *</label>
            <input id="name" name="name" value="{{ old('name', $service->name ?? '') }}" required maxlength="255" placeholder="Contoh: Pasang TV Plafon, Audio Custom Full" class="{{ $in }}">
            @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="category" class="block text-sm mb-1 text-zinc-400">Kategori / Jenis Layanan</label>
            <input id="category" name="category" value="{{ old('category', $service->category ?? '') }}" maxlength="100" placeholder="Contoh: Audio, Peredaman, Fabrikasi Box" class="{{ $in }}">
            @error('category')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="pricing_type" class="block text-sm mb-1 text-zinc-400">Tipe Harga *</label>
            <select id="pricing_type" name="pricing_type" class="{{ $in }}">
                <option value="fixed" @selected(old('pricing_type', $service->pricing_type ?? 'fixed') === 'fixed')>Harga tetap</option>
                <option value="custom" @selected(old('pricing_type', $service->pricing_type ?? '') === 'custom')>Custom (konsultasi)</option>
            </select>
            @error('pricing_type')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="price" class="block text-sm mb-1 text-zinc-400">Harga Jasa (Rp)</label>
            <input id="price" type="number" name="price" min="0" step="1" value="{{ old('price', isset($service->price) ? (int) $service->price : '') }}" placeholder="Contoh: 500000" class="{{ $in }}">
            <p class="mt-1 text-xs text-zinc-500">Wajib diisi untuk tipe harga tetap.</p>
            @error('price')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- Phase 5: Konfigurasi Durasi & Kapasitas Workshop --}}
    <div class="rounded-xl border border-amber-500/20 bg-amber-500/5 p-4 space-y-4">
        <div class="border-b border-amber-500/20 pb-2">
            <h3 class="text-sm font-bold text-amber-300 flex items-center gap-2">
                <span>⏱</span> Pengaturan Durasi & Kapasitas Workshop (Phase 5)
            </h3>
            <p class="text-xs text-zinc-400 mt-0.5">Atur estimasi pengerjaan (1 hari, 7 hari, atau rentang 14–21 hari) dan kuota kapasitas harian mobil.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div>
                <label for="duration_days_min" class="block text-xs font-semibold text-zinc-300 mb-1">Durasi Min (Hari) *</label>
                <input id="duration_days_min" type="number" name="duration_days_min" min="1" max="365" value="{{ old('duration_days_min', $service->duration_days_min ?? 1) }}" required class="{{ $in }}">
                <p class="mt-1 text-[11px] text-zinc-500">TV = 1 hari, Audio = 7 hari</p>
                @error('duration_days_min')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="duration_days_max" class="block text-xs font-semibold text-zinc-300 mb-1">Durasi Max (Hari) *</label>
                <input id="duration_days_max" type="number" name="duration_days_max" min="1" max="365" value="{{ old('duration_days_max', $service->duration_days_max ?? 1) }}" required class="{{ $in }}">
                <p class="mt-1 text-[11px] text-zinc-500">Rentang maks (misal: Hiace = 21)</p>
                @error('duration_days_max')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="daily_capacity" class="block text-xs font-semibold text-zinc-300 mb-1">Kapasitas Harian (Mobil) *</label>
                <input id="daily_capacity" type="number" name="daily_capacity" min="1" max="20" value="{{ old('daily_capacity', $service->daily_capacity ?? 1) }}" required class="{{ $in }}">
                <p class="mt-1 text-[11px] text-zinc-500">TV = 3 mobil/hari, Custom = 1</p>
                @error('daily_capacity')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="vehicle_type_options" class="block text-xs font-semibold text-zinc-300 mb-1">Pilihan Tipe Kendaraan Khusus (opsional, pisahkan koma)</label>
            <input id="vehicle_type_options" name="vehicle_type_options" placeholder="Kosongkan untuk menggunakan master data Tipe Kendaraan" value="{{ old('vehicle_type_options', $service->vehicle_type_options ?? '') }}" class="{{ $in }}">
            <p class="mt-1 text-[11px] text-zinc-500">Jika dikosongkan, form booking otomatis menggunakan seluruh master data tipe kendaraan yang aktif.</p>
            @error('vehicle_type_options')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- Foto Layanan --}}
    <div>
        <label for="image" class="block text-sm mb-1 text-zinc-400">Foto Layanan (opsional)</label>
        @if (!empty($service?->image_path))
            <div class="mb-3 flex items-center gap-4 rounded-lg border border-white/10 bg-zinc-950 p-3">
                <img src="{{ Storage::url($service->image_path) }}" alt="{{ $service->name }}" class="h-16 w-16 rounded-md object-cover">
                <div>
                    <p class="text-xs font-medium text-zinc-300">Foto aktif saat ini</p>
                    <p class="text-[11px] text-zinc-500">Unggah file baru di bawah jika ingin mengganti.</p>
                </div>
            </div>
        @endif
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="{{ $in }} file:mr-3 file:rounded file:border-0 file:bg-amber-500 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-zinc-950 hover:file:bg-amber-400">
        <p class="mt-1 text-xs text-zinc-500">Format: JPG, PNG, WEBP. Maks 2MB.</p>
        @error('image')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="description" class="block text-sm mb-1 text-zinc-400">Deskripsi Layanan</label>
        <textarea id="description" name="description" rows="4" maxlength="5000" class="{{ $in }}">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>

    <div class="space-y-3 pt-2">
        <label class="flex items-center gap-2 text-sm text-zinc-300 cursor-pointer">
            <input type="hidden" name="requires_booking" value="0">
            <input type="checkbox" id="requires_booking" name="requires_booking" value="1" @checked(old('requires_booking', $service->requires_booking ?? true)) class="rounded border-white/20 text-amber-500 focus:ring-amber-500">
            <span>Membutuhkan Reservasi Workshop / Jadwal Pengerjaan</span>
        </label>

        <label class="flex items-center gap-2 text-sm text-zinc-300 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true)) class="rounded border-white/20 text-amber-500 focus:ring-amber-500">
            <span>Layanan Aktif (Dapat Dipesan Pelanggan)</span>
        </label>
    </div>

    <div class="flex gap-2 pt-2">
        <button id="service-submit" class="rounded-lg bg-amber-500 px-5 py-2 font-bold text-zinc-950 hover:bg-amber-400 transition">
            Simpan Layanan
        </button>
        <a href="{{ route('admin.services.index') }}" class="rounded-lg border border-white/10 px-5 py-2 text-sm text-zinc-300 hover:bg-white/5 transition">
            Batal
        </a>
    </div>
</div>
