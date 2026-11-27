@php $in = 'w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none'; @endphp
<div class="max-w-2xl space-y-5 rounded-xl border border-white/10 bg-zinc-900/60 p-6">
    <div>
        <label for="name" class="block text-sm mb-1 text-zinc-400">Nama Tipe Kendaraan *</label>
        <input id="name" name="name" value="{{ old('name', $vehicleType->name ?? '') }}" required maxlength="255" placeholder="Contoh: Mobil Pribadi (Sedan/Hatchback), SUV Medium, Mobil Niaga (Hiace)" class="{{ $in }}">
        @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="description" class="block text-sm mb-1 text-zinc-400">Deskripsi / Contoh Mobil</label>
        <textarea id="description" name="description" rows="3" maxlength="1000" placeholder="Keterangan kategori kendaraan atau contoh unit (misal: Toyota Hiace Commuter, Isuzu Elf, Honda HR-V, dsb.)" class="{{ $in }}">{{ old('description', $vehicleType->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>

    <label class="flex items-center gap-2 text-sm text-zinc-300 cursor-pointer">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $vehicleType->is_active ?? true)) class="rounded border-white/20 bg-zinc-950 text-amber-500 focus:ring-0">
        Status Aktif (dapat dipilih pelanggan di form booking)
    </label>

    <div class="flex gap-2 pt-2">
        <button id="vehicle-type-submit" class="rounded-lg bg-amber-500 px-5 py-2 font-semibold text-zinc-950 hover:bg-amber-400 transition">
            Simpan Tipe Kendaraan
        </button>
        <a href="{{ route('admin.vehicle-types.index') }}" class="rounded-lg border border-white/10 px-5 py-2 hover:bg-white/5 transition">
            Batal
        </a>
    </div>
</div>
