@php
    $in = 'w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 focus:border-amber-500 focus:outline-none';
    $currentCat = $product?->category;
@endphp
<div class="max-w-3xl space-y-5 rounded-xl border border-white/10 bg-zinc-900/60 p-6">
    <div>
        <label for="name" class="block text-sm mb-1 text-zinc-400">Nama Produk *</label>
        <input id="name" name="name" value="{{ old('name', $product->name ?? '') }}" required maxlength="255" class="{{ $in }}">
        @error('name')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="category_id" class="block text-sm mb-1 text-zinc-400">Kategori</label>
        <select id="category_id" name="category_id" class="{{ $in }}">
            <option value="">— Tanpa kategori —</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id ?? '') == $cat->id)>{{ $cat->name }}</option>
            @endforeach
            @if ($currentCat && ! $categories->contains('id', $currentCat->id))
                <option value="{{ $currentCat->id }}" @selected(old('category_id', $product->category_id) == $currentCat->id)>{{ $currentCat->name }} (nonaktif)</option>
            @endif
        </select>
        @error('category_id')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="workshop_id" class="block text-sm mb-1 text-zinc-400">Bengkel Pengambilan</label>
        <select id="workshop_id" name="workshop_id" class="{{ $in }}">
            <option value="">Belum ditentukan (tidak tampil di katalog barang)</option>
            @foreach ($workshops as $workshop)
                <option value="{{ $workshop->id }}" @selected(old('workshop_id', $product->workshop_id ?? '') == $workshop->id)>{{ $workshop->name }}{{ $workshop->is_active ? '' : ' (nonaktif)' }}</option>
            @endforeach
        </select>
        @error('workshop_id')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="price" class="block text-sm mb-1 text-zinc-400">Harga (Rp) *</label>
            <input id="price" type="number" name="price" min="0" step="1" value="{{ old('price', isset($product) ? (int) $product->price : '') }}" required class="{{ $in }}">
            @error('price')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="stock" class="block text-sm mb-1 text-zinc-400">Stok *</label>
            <input id="stock" type="number" name="stock" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required class="{{ $in }}">
            @error('stock')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label for="description" class="block text-sm mb-1 text-zinc-400">Deskripsi</label>
        <textarea id="description" name="description" rows="6" maxlength="5000" class="{{ $in }}">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="images" class="block text-sm mb-1 text-zinc-400">{{ isset($product) ? 'Tambah Gambar' : 'Gambar Produk' }} (JPG/PNG/WEBP, maks 2MB, maks 10 file)</label>
        <input id="images" type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-zinc-400 file:mr-3 file:rounded-md file:border-0 file:bg-zinc-800 file:px-3 file:py-2 file:text-zinc-200">
        @error('images')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
        @error('images.*')<p class="mt-1 text-xs text-rose-400">{{ $message }}</p>@enderror
    </div>
    <label class="flex items-center gap-2 text-sm">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $product->is_active ?? true))> Status Aktif
    </label>
    <div class="flex gap-2">
        <button id="product-submit" class="rounded-lg bg-amber-500 px-5 py-2 font-semibold text-zinc-950 hover:bg-amber-400">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="rounded-lg border border-white/10 px-5 py-2 hover:bg-white/5">Batal</a>
    </div>
</div>
