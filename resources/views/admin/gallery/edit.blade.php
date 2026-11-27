@extends('layouts.admin')
@section('title', 'Edit Foto Galeri')

@section('actions')
    <a href="{{ route('admin.gallery.index') }}" class="rounded-lg border border-white/10 bg-zinc-800 px-3.5 py-2 text-sm font-medium text-zinc-300 hover:bg-white/10 transition">
        &larr; Kembali
    </a>
@endsection

@section('content')
<div class="max-w-3xl">
    <form method="POST" action="{{ route('admin.gallery.update', $galleryItem) }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Upload / Ganti Foto --}}
        <div class="rounded-xl border border-white/10 bg-zinc-900/60 p-5 space-y-4">
            <h2 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                <span>📸</span> Foto Galeri
            </h2>

            {{-- Current Image Display --}}
            <div>
                <p class="text-xs text-zinc-400 mb-1.5 font-medium">Foto Saat Ini:</p>
                <div class="relative w-full max-w-md aspect-[16/10] rounded-lg overflow-hidden border border-white/10 bg-zinc-950">
                    <img id="current-image" src="{{ $galleryItem->image_url }}" alt="{{ $galleryItem->title }}" class="w-full h-full object-cover">
                </div>
            </div>

            <div>
                <label for="image" class="block text-xs font-medium text-zinc-300 mb-1">
                    Ganti Foto (Opsional — JPG, JPEG, PNG, WEBP — Maks. 5MB)
                </label>
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp,image/jpg"
                    onchange="previewGalleryImage(event)"
                    class="block w-full text-sm text-zinc-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-500 file:text-zinc-950 hover:file:bg-amber-400 cursor-pointer">
                <p class="mt-1 text-[11px] text-zinc-500">Biarkan kosong jika tidak ingin mengubah foto yang sudah ada.</p>
                @error('image')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- New Preview Container (shown only when a new file is selected) --}}
            <div id="new-preview-container" class="hidden">
                <p class="text-xs text-amber-400 mb-1 font-medium">Pratinjau Foto Baru:</p>
                <div class="relative w-full max-w-md aspect-[16/10] rounded-lg overflow-hidden border border-amber-500/30 bg-zinc-950">
                    <img id="new-image-preview" src="#" alt="Pratinjau Baru" class="w-full h-full object-cover">
                </div>
            </div>
        </div>

        {{-- Informasi Galeri --}}
        <div class="rounded-xl border border-white/10 bg-zinc-900/60 p-5 space-y-4">
            <h2 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                <span>📝</span> Informasi & Kategori
            </h2>

            {{-- Judul --}}
            <div>
                <label for="title" class="block text-xs font-medium text-zinc-300 mb-1">
                    Judul Kegiatan (Opsional)
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $galleryItem->title) }}" placeholder="Contoh: Instalasi Audio 3-Way Honda Civic Turbo"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none">
                @error('title')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Slug --}}
            <div>
                <label for="slug" class="block text-xs font-medium text-zinc-300 mb-1">
                    Slug URL
                </label>
                <input type="text" name="slug" id="slug" value="{{ old('slug', $galleryItem->slug) }}"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none font-mono">
                <p class="mt-1 text-[11px] text-zinc-500">URL publik: {{ url('/gallery') }}/<span class="text-amber-400">{{ $galleryItem->slug }}</span></p>
                @error('slug')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label for="gallery_category_id" class="block text-xs font-medium text-zinc-300 mb-1">
                    Kategori Kegiatan
                </label>
                <select name="gallery_category_id" id="gallery_category_id"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('gallery_category_id', $galleryItem->gallery_category_id) == $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                @error('gallery_category_id')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Caption / Deskripsi --}}
            <div>
                <label for="description" class="block text-xs font-medium text-zinc-300 mb-1">
                    Caption / Deskripsi Pengerjaan (Opsional)
                </label>
                <textarea name="description" id="description" rows="4" placeholder="Ceritakan proses instalasi, komponen yang dipasang, atau detail pengerjaan kendaraan..."
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-amber-500 focus:outline-none">{{ old('description', $galleryItem->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Pengaturan Publikasi --}}
        <div class="rounded-xl border border-white/10 bg-zinc-900/60 p-5 space-y-4">
            <h2 class="text-base font-semibold text-zinc-100 flex items-center gap-2">
                <span>⚙️</span> Pengaturan Tampilan & Publikasi
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Status Aktif --}}
                <div>
                    <label for="is_active" class="block text-xs font-medium text-zinc-300 mb-1">Status Publikasi</label>
                    <select name="is_active" id="is_active" class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
                        <option value="1" @selected(old('is_active', $galleryItem->is_active ? '1' : '0') == '1')>Active (Tampil di Website)</option>
                        <option value="0" @selected(old('is_active', $galleryItem->is_active ? '1' : '0') == '0')>Inactive (Disembunyikan)</option>
                    </select>
                    @error('is_active')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Urutan / Sort Order --}}
                <div>
                    <label for="sort_order" class="block text-xs font-medium text-zinc-300 mb-1">
                        Urutan Tampil (Sort Order)
                    </label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $galleryItem->sort_order) }}" min="0"
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
                    <p class="mt-1 text-[11px] text-zinc-500">Nilai lebih kecil (misal: 0, 1) akan ditampilkan lebih dahulu.</p>
                    @error('sort_order')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Published At --}}
                <div>
                    <label for="published_at" class="block text-xs font-medium text-zinc-300 mb-1">
                        Tanggal & Waktu Publikasi
                    </label>
                    <input type="datetime-local" name="published_at" id="published_at" 
                        value="{{ old('published_at', $galleryItem->published_at ? $galleryItem->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded-lg border border-white/10 bg-zinc-950 px-3 py-2 text-sm text-zinc-100 focus:border-amber-500 focus:outline-none">
                    @error('published_at')
                        <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Featured Checkbox --}}
                <div class="flex items-center pt-5 sm:pt-6">
                    <label class="relative flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $galleryItem->is_featured))
                            class="h-5 w-5 rounded border-white/20 bg-zinc-950 text-amber-500 focus:ring-amber-500 focus:ring-offset-zinc-900">
                        <div>
                            <span class="text-sm font-medium text-zinc-100">Jadikan Foto Unggulan (Featured)</span>
                            <p class="text-xs text-zinc-500">Foto unggulan diprioritaskan tampil di landing page dan bagian atas galeri.</p>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('admin.gallery.index') }}" class="rounded-lg border border-white/10 px-4 py-2 text-sm font-medium text-zinc-300 hover:bg-white/5 transition">
                Batal
            </a>
            <button type="submit" class="rounded-lg bg-amber-500 px-6 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400 transition">
                Perbarui Item Galeri
            </button>
        </div>
    </form>
</div>

<script>
function previewGalleryImage(event) {
    const input = event.target;
    const container = document.getElementById('new-preview-container');
    const preview = document.getElementById('new-image-preview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
