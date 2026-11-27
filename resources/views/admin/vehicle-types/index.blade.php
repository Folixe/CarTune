@extends('layouts.admin')
@section('title', 'Master Data Tipe Kendaraan')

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

    .sca-admin-vtypes {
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

    /* Primary Lime Button */
    .sca-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background-color: #D2FF28;
        color: #11120F;
        font-size: 12.5px;
        font-weight: 800;
        padding: 12px 28px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        text-decoration: none;
        white-space: nowrap;
        min-width: 210px;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-btn-primary:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Top 3 Summary Cards */
    .sca-stat-grid {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 22px;
        max-width: 780px;
    }
    @media (min-width: 640px) {
        .sca-stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }
    .sca-stat-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 14px;
        padding: 16px 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 92px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-stat-label {
        font-size: 10.5px;
        font-weight: 600;
        color: #7D7F76;
        margin-bottom: 8px;
    }
    .sca-stat-bottom {
        display: flex;
        align-items: baseline;
        gap: 18px;
        flex-wrap: wrap;
    }
    .sca-stat-value {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #11120F;
        line-height: 1.1;
    }
    .sca-stat-caption {
        font-size: 11px;
        font-weight: 500;
        color: #7D7F76;
    }

    /* Main Table Card (Daftar Tipe Kendaraan) */
    .sca-table-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 24px 26px 36px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-card-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 14px;
    }

    /* Search Form */
    .sca-search-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }
    .sca-search-input {
        width: 100%;
        max-width: 240px;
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
    .sca-search-reset {
        font-size: 11.5px;
        font-weight: 700;
        color: #982B2B;
        text-decoration: none;
        padding: 6px 10px;
        border-radius: 6px;
        background: #FCE3E3;
    }

    /* Table */
    .sca-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .sca-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }
    .sca-table th {
        padding: 12px 12px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #7D7F78;
        border-bottom: 1px solid #EAECE4;
        white-space: nowrap;
    }
    .sca-table th:first-child,
    .sca-table td:first-child {
        padding-left: 4px;
    }
    .sca-table th:last-child,
    .sca-table td:last-child {
        padding-right: 4px;
    }
    .sca-table td {
        padding: 18px 12px;
        font-size: 12.5px;
        color: #141414;
        border-bottom: 1px solid #EFEFE9;
        vertical-align: middle;
    }
    .sca-table tbody tr:hover td {
        background-color: #FAFAF6;
    }

    .sca-vt-name {
        font-weight: 800;
        color: #11120F;
        font-size: 12.5px;
    }
    .sca-vt-slug {
        color: #888A82;
        font-size: 12px;
    }
    .sca-vt-desc {
        font-weight: 600;
        color: #2B2C28;
        font-size: 12px;
    }

    /* Status Pill Toggle Button */
    .sca-status-pill-active {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 18px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        background: #DFF0DE;
        color: #285E2E;
        border: 1px solid transparent;
        cursor: pointer;
        min-width: 72px;
        transition: all 0.15s ease;
    }
    .sca-status-pill-active:hover {
        background: #CFE7CE;
        border-color: #B4D8B2;
    }
    .sca-status-pill-inactive {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 18px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        background: #EFEFE9;
        color: #6B6C66;
        border: 1px solid transparent;
        cursor: pointer;
        min-width: 72px;
        transition: all 0.15s ease;
    }
    .sca-status-pill-inactive:hover {
        background: #E2E3DC;
        border-color: #CFD1C6;
    }

    /* Action Links (Edit & Hapus) */
    .sca-action-links {
        display: inline-flex;
        align-items: center;
        gap: 28px;
    }
    .sca-link-edit {
        font-size: 11.5px;
        font-weight: 800;
        color: #A2C700;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .sca-link-edit:hover {
        color: #789400;
        text-decoration: underline;
    }
    .sca-link-delete {
        background: none;
        border: none;
        padding: 0;
        font-size: 11.5px;
        font-weight: 800;
        color: #B83A3A;
        cursor: pointer;
        transition: color 0.15s ease;
    }
    .sca-link-delete:hover {
        color: #872020;
        text-decoration: underline;
    }
</style>

@php
    $allVehicleTypes = \App\Models\VehicleType::all(['id', 'is_active', 'description']);
    $totalVehicleTypesCount = $allVehicleTypes->count();
    $activeVehicleTypesCount = $allVehicleTypes->where('is_active', true)->count();

    $sampleModelsCount = 0;
    foreach ($allVehicleTypes as $item) {
        if (!empty($item->description)) {
            $parts = array_filter(array_map('trim', preg_split('/[,\/]+/', $item->description)));
            $sampleModelsCount += max(1, count($parts));
        }
    }
@endphp

<div class="sca-admin-vtypes">
    {{-- Page Header --}}
    <div class="sca-header-row">
        <div>
            <div class="sca-eyebrow">VEHICLE MASTER DATA</div>
            <h1 class="sca-page-title">Master Data Tipe Kendaraan</h1>
            <p class="sca-page-subtitle">Kelola tipe kendaraan dan contoh model untuk membantu penentuan kompatibilitas jasa audio.</p>
        </div>
        <div>
            <a id="vehicle-type-create" href="{{ route('admin.vehicle-types.create') }}" class="sca-btn-primary">
                + Tambah Tipe Kendaraan
            </a>
        </div>
    </div>

    {{-- Top 3 Summary Cards --}}
    <div class="sca-stat-grid">
        <div class="sca-stat-card">
            <div class="sca-stat-label">Tipe kendaraan</div>
            <div class="sca-stat-bottom">
                <span class="sca-stat-value">{{ str_pad((string) $totalVehicleTypesCount, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="sca-stat-caption">Terdaftar</span>
            </div>
        </div>

        <div class="sca-stat-card">
            <div class="sca-stat-label">Model contoh</div>
            <div class="sca-stat-bottom">
                <span class="sca-stat-value">{{ str_pad((string) $sampleModelsCount, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="sca-stat-caption">Kendaraan terkait</span>
            </div>
        </div>

        <div class="sca-stat-card">
            <div class="sca-stat-label">Status aktif</div>
            <div class="sca-stat-bottom">
                <span class="sca-stat-value">{{ str_pad((string) $activeVehicleTypesCount, 2, '0', STR_PAD_LEFT) }}</span>
                <span class="sca-stat-caption">Dapat dipilih pelanggan</span>
            </div>
        </div>
    </div>

    {{-- Main Card: Daftar Tipe Kendaraan --}}
    <div class="sca-table-card">
        <h2 class="sca-card-title">Daftar Tipe Kendaraan</h2>

        {{-- Search Form --}}
        <form method="GET" action="{{ route('admin.vehicle-types.index') }}" class="sca-search-row">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari tipe kendaraan..."
                class="sca-search-input"
            >
            @if (request('search'))
                <a href="{{ route('admin.vehicle-types.index') }}" class="sca-search-reset">
                    Reset &times;
                </a>
            @endif
        </form>

        {{-- Vehicle Types Table --}}
        <div class="sca-table-wrap">
            <table class="sca-table">
                <thead>
                    <tr>
                        <th>TIPE KENDARAAN</th>
                        <th>SLUG</th>
                        <th>DESKRIPSI / CONTOH MODEL</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vehicleTypes as $vt)
                        <tr>
                            {{-- TIPE KENDARAAN --}}
                            <td>
                                <span class="sca-vt-name">{{ $vt->name }}</span>
                            </td>

                            {{-- SLUG --}}
                            <td>
                                <span class="sca-vt-slug">{{ $vt->slug }}</span>
                            </td>

                            {{-- DESKRIPSI / CONTOH MODEL --}}
                            <td>
                                <span class="sca-vt-desc">{{ $vt->description ?: '—' }}</span>
                            </td>

                            {{-- STATUS (Toggle Form) --}}
                            <td>
                                <form method="POST" action="{{ route('admin.vehicle-types.toggle', $vt) }}" style="display: inline-block; margin: 0;">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="{{ $vt->is_active ? 'sca-status-pill-active' : 'sca-status-pill-inactive' }}"
                                        title="{{ $vt->is_active ? 'Klik untuk menonaktifkan tipe kendaraan' : 'Klik untuk mengaktifkan tipe kendaraan' }}"
                                    >
                                        {{ $vt->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="sca-action-links">
                                    <a href="{{ route('admin.vehicle-types.edit', $vt) }}" class="sca-link-edit">
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.vehicle-types.destroy', $vt) }}"
                                        style="display: inline-block; margin: 0;"
                                        data-confirm="Hapus tipe kendaraan ini? Jika terdapat riwayat booking pelanggan, sistem akan menonaktifkannya."
                                        data-confirm-title="Hapus Tipe Kendaraan"
                                        data-confirm-btn="Ya, Hapus"
                                        data-confirm-type="danger"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="sca-link-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 48px 20px; text-align: center; color: #7D7F76;">
                                Belum ada tipe kendaraan yang didaftarkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($vehicleTypes->hasPages())
            <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid #EFEFE9;">
                {{ $vehicleTypes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
