@php $in = 'w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 focus:border-amber-500 focus:outline-none'; @endphp
<div class="max-w-2xl space-y-5 rounded-xl border border-white/10 bg-zinc-900/60 p-6">
    <div>
        <label for="name" class="block text-sm mb-1 text-zinc-400">Nama Kategori *</label>
        <input id="name" name="name" value="{{ old('name', $category->name ?? '') }}" required maxlength="255" class="{{ $in }}">
        @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="description" class="block text-sm mb-1 text-zinc-400">Deskripsi</label>
        <textarea id="description" name="description" rows="4" maxlength="1000" class="{{ $in }}">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))> Aktif
    </label>
    <div class="flex gap-2">
        <button id="category-submit" class="rounded-lg bg-amber-500 px-5 py-2 font-semibold text-zinc-950 hover:bg-amber-400">Simpan</button>
        <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-white/10 px-5 py-2 hover:bg-white/5">Batal</a>
    </div>
</div>
