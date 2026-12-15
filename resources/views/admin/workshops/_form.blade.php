@php
    $in = 'w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 focus:border-amber-500 focus:outline-none';
@endphp
<div class="max-w-3xl space-y-5 rounded-xl border border-white/10 bg-zinc-900/60 p-6">
    <div>
        <label for="name" class="block text-sm mb-1 text-zinc-400">Nama Bengkel *</label>
        <input id="name" name="name" value="{{ old('name', $workshop->name ?? '') }}" required maxlength="255" class="{{ $in }}">
        @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="address" class="block text-sm mb-1 text-zinc-400">Alamat *</label>
        <textarea id="address" name="address" rows="3" required maxlength="1000" class="{{ $in }}">{{ old('address', $workshop->address ?? '') }}</textarea>
        @error('address')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="phone" class="block text-sm mb-1 text-zinc-400">No. Telepon / WhatsApp</label>
            <input id="phone" name="phone" value="{{ old('phone', $workshop->phone ?? '') }}" maxlength="30" class="{{ $in }}">
            @error('phone')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="opening_hours" class="block text-sm mb-1 text-zinc-400">Jam Operasional</label>
            <input id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $workshop->opening_hours ?? '') }}" maxlength="255" placeholder="Senin – Sabtu, 08:30 – 17:00 WIB" class="{{ $in }}">
            @error('opening_hours')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $workshop->is_active ?? true))> Aktif (dapat dipilih sebagai tempat pengambilan)
    </label>
    <div class="flex gap-2">
        <button id="workshop-submit" class="rounded-lg bg-amber-500 px-5 py-2 font-semibold text-zinc-950 hover:bg-amber-400">Simpan</button>
        <a href="{{ route('admin.workshops.index') }}" class="rounded-lg border border-white/10 px-5 py-2 hover:bg-white/5">Batal</a>
    </div>
</div>
