@extends('layouts.admin')
@section('title', 'Galeri Kegiatan Bengkel')

@section('content')
<style>
    /* Override Admin Main Wrapper to match Light Canvas Design */
    #admin-main-wrapper {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #admin-default-header {
        display: none !important;
    }

    .sca-admin-gallery {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        color: #141414;
        max-width: 1220px;
    }

    /* Header Bar */
    .sca-header-row {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 22px;
    }
    @media (min-width: 768px) {
        .sca-header-row {
            flex-direction: row;
            align-items: flex-start;
            justify-content: space-between;
        }
    }
    .sca-eyebrow {
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #7D7F76;
        margin-bottom: 6px;
    }
    .sca-page-title {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #11120F;
        line-height: 1.15;
        margin-bottom: 6px;
    }
    .sca-page-subtitle {
        font-size: 13.5px;
        color: #6B6C66;
        line-height: 1.5;
    }

    /* Top Right Action Buttons */
    .sca-header-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .sca-btn-lime {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background-color: #D2FF28;
        color: #11120F;
        font-size: 12px;
        font-weight: 800;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-btn-lime:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Top Filter Toolbar Card */
    .sca-filter-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 16px;
        padding: 14px 18px;
        margin-bottom: 20px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-filter-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }
    .sca-search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 240px;
        max-width: 280px;
    }
    .sca-search-input {
        width: 100%;
        background-color: #F4F5ED;
        border: 1px solid #EAECE3;
        border-radius: 8px;
        padding: 8.5px 14px;
        font-size: 12px;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .sca-search-input::placeholder {
        color: #888A82;
    }
    .sca-search-input:focus {
        border-color: #B9BCAD;
        background-color: #FFFFFF;
    }

    /* Category Filter Tabs */
    .sca-cat-tabs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .sca-cat-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 18px;
        min-width: 96px;
        border-radius: 8px;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid #E3E5DC;
        background: #FFFFFF;
        color: #141414;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .sca-cat-tab:hover {
        background: #F4F5ED;
        border-color: #CFD1C6;
    }
    .sca-cat-tab.is-active {
        background: #D2FF28;
        border-color: #C3F01C;
        color: #11120F;
        font-weight: 800;
    }

    /* Secondary Status/Featured Filter Row */
    .sca-subfilter-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 1px solid #F1F2EC;
    }
    .sca-sub-pills {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }
    .sca-sub-pill {
        display: inline-flex;
        align-items: center;
        padding: 3.5px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        background: #F4F5ED;
        color: #5C5E57;
        border: 1px solid transparent;
        transition: all 0.15s ease;
    }
    .sca-sub-pill:hover {
        color: #141414;
        border-color: #DCDED4;
    }
    .sca-sub-pill.is-active {
        background: #E8F3DC;
        color: #2C5E1A;
        border-color: #C7E3AD;
        font-weight: 700;
    }

    /* Main Media Galeri Card */
    .sca-media-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 24px 26px 40px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        min-height: 480px;
    }
    .sca-card-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 20px;
    }

    /* 4-Column Media Grid */
    .sca-media-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 24px 20px;
    }
    @media (min-width: 640px) {
        .sca-media-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1024px) {
        .sca-media-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .sca-media-item {
        display: flex;
        flex-direction: column;
    }

    /* Dark Frame Thumbnail matching Screenshot */
    .sca-thumb-frame {
        position: relative;
        display: block;
        background-color: #0B0B0B;
        border-radius: 12px;
        padding: 12px;
        aspect-ratio: 16 / 10;
        text-decoration: none;
        overflow: hidden;
        margin-bottom: 12px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .sca-thumb-frame:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.12);
    }
    .sca-thumb-inner {
        position: relative;
        width: 100%;
        height: 100%;
        background-color: #1E2819;
        border-radius: 8px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .sca-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease, opacity 0.2s ease;
    }
    .sca-thumb-frame:hover .sca-thumb-img {
        transform: scale(1.03);
    }
    .sca-thumb-overlay-label {
        position: absolute;
        inset: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(18, 26, 14, 0.42);
        pointer-events: none;
        padding: 8px;
        text-align: center;
    }
    .sca-thumb-overlay-text {
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #D2FF28;
        text-shadow: 0 1px 2px rgba(0,0,0,0.65);
    }
    .sca-featured-badge {
        position: absolute;
        top: 8px;
        left: 8px;
        background: rgba(11, 11, 11, 0.82);
        color: #D2FF28;
        font-size: 9.5px;
        font-weight: 800;
        padding: 2px 7px;
        border-radius: 9999px;
        z-index: 2;
    }
    .sca-sort-badge {
        position: absolute;
        bottom: 6px;
        right: 8px;
        background: rgba(11, 11, 11, 0.72);
        color: #D5D6CF;
        font-size: 9.5px;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 6px;
        z-index: 2;
    }

    /* Item Metadata below Thumbnail */
    .sca-item-title {
        font-size: 12px;
        font-weight: 800;
        color: #11120F;
        line-height: 1.35;
        margin-bottom: 4px;
        text-decoration: none;
    }
    .sca-item-title:hover {
        color: #3B6E14;
    }

    .sca-item-meta-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 8px;
    }
    .sca-item-category {
        font-size: 11px;
        color: #7D7F76;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Status Pill Toggle Button */
    .sca-status-pill-active {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3.5px 16px;
        border-radius: 9999px;
        font-size: 10.5px;
        font-weight: 700;
        background: #DFF0DE;
        color: #285E2E;
        border: 1px solid transparent;
        cursor: pointer;
        min-width: 68px;
        transition: all 0.15s ease;
    }
    .sca-status-pill-active:hover {
        background: #CFE7CE;
        border-color: #B4D8B2;
    }
    .sca-status-pill-draft {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 3.5px 16px;
        border-radius: 9999px;
        font-size: 10.5px;
        font-weight: 700;
        background: #F4E7C3;
        color: #6B531A;
        border: 1px solid transparent;
        cursor: pointer;
        min-width: 68px;
        transition: all 0.15s ease;
    }
    .sca-status-pill-draft:hover {
        background: #EBDCAD;
        border-color: #DEC88B;
    }

    /* Bottom Action Links (Edit · Hapus · Pratinjau) */
    .sca-item-actions {
        display: flex;
        align-items: center;
        gap: 16px;
        font-size: 11px;
    }
    .sca-item-edit {
        font-weight: 800;
        color: #82A000;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .sca-item-edit:hover {
        color: #566B00;
        text-decoration: underline;
    }
    .sca-item-delete {
        background: none;
        border: none;
        padding: 0;
        font-size: 11px;
        font-weight: 600;
        color: #6B6C66;
        cursor: pointer;
        transition: color 0.15s ease;
    }
    .sca-item-delete:hover {
        color: #982B2B;
        text-decoration: underline;
    }
    .sca-item-preview {
        font-size: 10.5px;
        font-weight: 600;
        color: #888A82;
        text-decoration: none;
        margin-left: auto;
    }
    .sca-item-preview:hover {
        color: #141414;
        text-decoration: underline;
    }
</style>

@php
    $currentCategory = request('category', '');
    $currentStatus = request('status', '');
    $currentFeatured = request('is_featured', '');
@endphp

<div class="sca-admin-gallery">
    {{-- Page Header --}}
    <div class="sca-header-row">
        <div>
            <div class="sca-eyebrow">CONTENT MANAGEMENT</div>
            <h1 class="sca-page-title">Galeri Kegiatan Bengkel</h1>
            <p class="sca-page-subtitle">Kelola foto hasil pengerjaan, kategori galeri, status publikasi, dan urutan tampil di halaman pelanggan.</p>
        </div>
        <div class="sca-header-actions">
            <a href="{{ route('admin.gallery-categories.index') }}" class="sca-btn-lime">
                Kelola kategori
            </a>
            <a id="gallery-create-btn" href="{{ route('admin.gallery.create') }}" class="sca-btn-lime">
                + Tambah Foto Galeri
            </a>
        </div>
    </div>

    {{-- Top Filter & Category Toolbar Card --}}
    <div class="sca-filter-card">
        <div class="sca-filter-row">
            {{-- Search Input --}}
            <form method="GET" action="{{ route('admin.gallery.index') }}" class="sca-search-form">
                @if ($currentCategory !== '')
                    <input type="hidden" name="category" value="{{ $currentCategory }}">
                @endif
                @if ($currentStatus !== '')
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                @endif
                @if ($currentFeatured !== '')
                    <input type="hidden" name="is_featured" value="{{ $currentFeatured }}">
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul atau kategori..."
                    class="sca-search-input"
                >
            </form>

            {{-- Category Filter Buttons --}}
            <div class="sca-cat-tabs">
                <a href="{{ route('admin.gallery.index', array_filter(['search' => request('search'), 'status' => $currentStatus, 'is_featured' => $currentFeatured])) }}"
                   class="sca-cat-tab {{ $currentCategory === '' ? 'is-active' : '' }}">
                    Semua Foto
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('admin.gallery.index', array_filter(['category' => $cat->slug, 'search' => request('search'), 'status' => $currentStatus, 'is_featured' => $currentFeatured])) }}"
                       class="sca-cat-tab {{ $currentCategory === $cat->slug ? 'is-active' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Secondary Filter Row (Status & Featured filters preserved from existing project) --}}
        <div class="sca-subfilter-row">
            <div class="sca-sub-pills">
                <span style="font-size: 11px; font-weight: 700; color: #7D7F78; margin-right: 4px;">Status &amp; Tipe:</span>
                <a href="{{ route('admin.gallery.index', array_filter(['category' => $currentCategory, 'search' => request('search')])) }}"
                   class="sca-sub-pill {{ $currentStatus === '' && $currentFeatured === '' ? 'is-active' : '' }}">
                    Semua Status
                </a>
                <a href="{{ route('admin.gallery.index', array_filter(['category' => $currentCategory, 'status' => 'active', 'is_featured' => $currentFeatured, 'search' => request('search')])) }}"
                   class="sca-sub-pill {{ $currentStatus === 'active' ? 'is-active' : '' }}">
                    Aktif
                </a>
                <a href="{{ route('admin.gallery.index', array_filter(['category' => $currentCategory, 'status' => 'inactive', 'is_featured' => $currentFeatured, 'search' => request('search')])) }}"
                   class="sca-sub-pill {{ $currentStatus === 'inactive' ? 'is-active' : '' }}">
                    Draft / Nonaktif
                </a>
                <a href="{{ route('admin.gallery.index', array_filter(['category' => $currentCategory, 'status' => $currentStatus, 'is_featured' => '1', 'search' => request('search')])) }}"
                   class="sca-sub-pill {{ $currentFeatured === '1' ? 'is-active' : '' }}">
                    &#9733; Unggulan
                </a>
            </div>

            @if(request()->anyFilled(['search', 'category', 'status', 'is_featured']))
                <a href="{{ route('admin.gallery.index') }}" class="sca-sub-pill" style="background: #FCE3E3; color: #982B2B; font-weight: 700;">
                    Reset Filter &times;
                </a>
            @endif
        </div>
    </div>

    {{-- Main Media Galeri Card --}}
    <div class="sca-media-card">
        <h2 class="sca-card-title">Media Galeri</h2>

        @if ($galleryItems->isEmpty())
            <div style="padding: 64px 20px; text-align: center; border: 1px dashed #E2E4DA; border-radius: 14px;">
                <p style="font-size: 14px; font-weight: 700; color: #3D3E39; margin-bottom: 4px;">Belum ada foto kegiatan di galeri</p>
                <p style="font-size: 12.5px; color: #7D7F76; margin-bottom: 16px;">Klik tombol "+ Tambah Foto Galeri" untuk mengunggah dokumentasi pengerjaan workshop.</p>
                <a href="{{ route('admin.gallery.create') }}" class="sca-btn-lime">
                    + Tambah Foto Galeri
                </a>
            </div>
        @else
            <div class="sca-media-grid">
                @foreach ($galleryItems as $item)
                    <div class="sca-media-item">
                        {{-- Dark Frame Thumbnail --}}
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="sca-thumb-frame" title="Edit {{ $item->title ?: 'Foto Galeri' }}">
                            <div class="sca-thumb-inner">
                                @if ($item->is_featured)
                                    <span class="sca-featured-badge">&#9733; Unggulan</span>
                                @endif

                                @if ($item->image_url)
                                    <img
                                        src="{{ $item->image_url }}"
                                        alt="{{ $item->title ?? 'Galeri SCA Audio' }}"
                                        class="sca-thumb-img"
                                        loading="lazy"
                                    >
                                @endif

                                <div class="sca-thumb-overlay-label">
                                    <span class="sca-thumb-overlay-text">SCA AUDIO / PROJECT</span>
                                </div>

                                <span class="sca-sort-badge" title="Urutan tampil">#{{ $item->sort_order }}</span>
                            </div>
                        </a>

                        {{-- Title --}}
                        <a href="{{ route('admin.gallery.edit', $item) }}" class="sca-item-title">
                            {{ $item->title ?: '(Tanpa Judul)' }}
                        </a>

                        {{-- Category & Status Toggle Pill --}}
                        <div class="sca-item-meta-row">
                            <span class="sca-item-category">{{ $item->category_name }}</span>

                            <form method="POST" action="{{ route('admin.gallery.toggle', $item) }}" style="display: inline-block; margin: 0;">
                                @csrf
                                @method('PATCH')
                                <button
                                    type="submit"
                                    class="{{ $item->is_active ? 'sca-status-pill-active' : 'sca-status-pill-draft' }}"
                                    title="Klik untuk mengubah status publikasi (Aktif / Draft)"
                                >
                                    {{ $item->is_active ? 'Aktif' : 'Draft' }}
                                </button>
                            </form>
                        </div>

                        {{-- Actions: Edit, Hapus, Pratinjau --}}
                        <div class="sca-item-actions">
                            <a href="{{ route('admin.gallery.edit', $item) }}" class="sca-item-edit">
                                Edit
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.gallery.destroy', $item) }}"
                                style="display: inline-block; margin: 0;"
                                data-confirm="Apakah Anda yakin ingin menghapus item galeri ini? File gambar juga akan dihapus dari server."
                                data-confirm-title="Hapus Item Galeri"
                                data-confirm-btn="Ya, Hapus"
                                data-confirm-type="danger"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="sca-item-delete">
                                    Hapus
                                </button>
                            </form>

                            <a href="{{ route('gallery.show', $item->slug) }}" target="_blank" rel="noopener" class="sca-item-preview" title="Lihat di halaman galeri publik">
                                Pratinjau &#8599;
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($galleryItems->hasPages())
                <div style="margin-top: 28px; padding-top: 16px; border-top: 1px solid #EFEFE9;">
                    {{ $galleryItems->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
