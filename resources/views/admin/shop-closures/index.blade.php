@extends('layouts.admin')
@section('title', 'Jadwal Toko Libur / Tutup')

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

    .sca-admin-closures {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        color: #141414;
        max-width: 1220px;
    }

    /* Header Bar */
    .sca-header-row {
        display: flex;
        flex-direction: column;
        gap: 16px;
        margin-bottom: 20px;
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
        cursor: pointer;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-btn-primary:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Dark Policy Banner */
    .sca-policy-banner {
        background-color: #0F100D;
        border-radius: 14px;
        padding: 18px 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.06);
    }
    .sca-policy-title {
        font-size: 12.5px;
        font-weight: 800;
        color: #D2FF28;
        margin-bottom: 4px;
    }
    .sca-policy-desc {
        font-size: 12px;
        color: #D5D6CF;
        line-height: 1.5;
    }

    /* Main 2-Column Grid */
    .sca-closures-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 20px;
        align-items: start;
    }
    @media (min-width: 1024px) {
        .sca-closures-grid {
            grid-template-columns: 400px minmax(0, 1fr);
        }
    }

    /* Cards */
    .sca-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 24px 24px 28px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-card-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 18px;
    }

    /* Form Controls */
    .sca-form-group {
        margin-bottom: 16px;
    }
    .sca-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #6B6C66;
        margin-bottom: 6px;
    }
    .sca-input {
        width: 100%;
        background-color: #F4F5ED;
        border: 1px solid #EAECE3;
        border-radius: 9px;
        padding: 11px 14px;
        font-size: 12.5px;
        font-weight: 600;
        color: #141414;
        outline: none;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .sca-input::placeholder {
        color: #888A82;
        font-weight: 500;
    }
    .sca-input:focus {
        border-color: #B9BCAD;
        background-color: #FFFFFF;
    }
    .sca-input-readonly {
        background-color: #F4F5ED;
        color: #3D3E39;
        cursor: default;
    }
    .sca-error-msg {
        font-size: 11.5px;
        font-weight: 600;
        color: #B83A3A;
        margin-top: 5px;
    }

    .sca-submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #11120F;
        font-size: 12px;
        font-weight: 800;
        padding: 12px 26px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        cursor: pointer;
        min-width: 185px;
        margin-top: 6px;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-submit-btn:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Right List Rows */
    .sca-closure-list {
        display: flex;
        flex-direction: column;
    }
    .sca-closure-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
        padding: 18px 4px;
        border-bottom: 1px solid #EFEFE9;
        align-items: center;
    }
    @media (min-width: 640px) {
        .sca-closure-row {
            grid-template-columns: 125px minmax(0, 1fr) 95px auto auto;
            gap: 14px;
        }
    }
    .sca-closure-row:first-child {
        padding-top: 8px;
    }

    .sca-date-text {
        font-size: 12.5px;
        font-weight: 800;
        color: #11120F;
        white-space: nowrap;
    }
    .sca-day-sub {
        font-size: 11px;
        color: #7D7F76;
        margin-top: 2px;
    }
    .sca-reason-text {
        font-size: 12.5px;
        font-weight: 600;
        color: #252622;
    }
    .sca-conflict-warn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 4px;
        padding: 2px 8px;
        border-radius: 9999px;
        font-size: 10.5px;
        font-weight: 700;
        background: #FBF1CE;
        color: #7E5A17;
    }
    .sca-type-text {
        font-size: 12px;
        color: #7D7F76;
        white-space: nowrap;
    }

    /* Status Pill Badges */
    .sca-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 16px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        min-width: 82px;
        white-space: nowrap;
    }
    .sca-pill-scheduled {
        background: #DFF0DE;
        color: #285E2E;
    }
    .sca-pill-today {
        background: #FCE3E3;
        color: #982B2B;
    }
    .sca-pill-past {
        background: #EFEFE9;
        color: #6B6C66;
    }

    /* Inline Action Links (Edit · Hapus) */
    .sca-inline-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 5px;
        font-size: 11.5px;
        color: #6B6C66;
        white-space: nowrap;
    }
    .sca-inline-link {
        color: #4D4E48;
        font-weight: 600;
        text-decoration: none;
        transition: color 0.15s ease;
    }
    .sca-inline-link:hover {
        color: #11120F;
        text-decoration: underline;
    }
    .sca-inline-del {
        background: none;
        border: none;
        padding: 0;
        color: #6B6C66;
        font-size: 11.5px;
        font-weight: 600;
        cursor: pointer;
        transition: color 0.15s ease;
    }
    .sca-inline-del:hover {
        color: #982B2B;
        text-decoration: underline;
    }

    /* Footer Note */
    .sca-footer-note {
        margin-top: 14px;
        font-size: 12px;
        color: #6B6C66;
    }
</style>

<div class="sca-admin-closures">
    {{-- Page Header --}}
    <div class="sca-header-row">
        <div>
            <div class="sca-eyebrow">WORKSHOP AVAILABILITY</div>
            <h1 class="sca-page-title">Jadwal Toko Libur / Tutup</h1>
            <p class="sca-page-subtitle">Atur hari ketika toko atau workshop tidak menerima booking agar pelanggan tidak memilih slot yang tutup.</p>
        </div>
        <div>
            <a href="{{ route('admin.shop-closures.create') }}" class="sca-btn-primary">
                + Tambah Jadwal Libur
            </a>
        </div>
    </div>

    {{-- Dark Policy Banner --}}
    <div class="sca-policy-banner">
        <div class="sca-policy-title">Kebijakan Operasional Toko Libur</div>
        <div class="sca-policy-desc">
            Tanggal libur akan menonaktifkan slot workshop agar pelanggan tidak dapat membuat booking pada periode tersebut.
        </div>
    </div>

    {{-- 2-Column Layout: Form (Left) & Schedule List (Right) --}}
    <div class="sca-closures-grid">
        {{-- Left Card: Tambah Jadwal Tutup --}}
        <div class="sca-card">
            <h2 class="sca-card-title">Tambah Jadwal Tutup</h2>

            <form action="{{ route('admin.shop-closures.store') }}" method="POST">
                @csrf

                {{-- Tanggal mulai (bound to `date`) --}}
                <div class="sca-form-group">
                    <label for="closure-date" class="sca-label">Tanggal mulai</label>
                    <input
                        type="date"
                        id="closure-date"
                        name="date"
                        value="{{ old('date', now()->addDay()->toDateString()) }}"
                        required
                        class="sca-input"
                        onchange="var endInput = document.getElementById('closure-date-end'); if(endInput) endInput.value = this.value;"
                    >
                    @error('date')
                        <div class="sca-error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal selesai (visual mirror of single-day closure date) --}}
                <div class="sca-form-group">
                    <label for="closure-date-end" class="sca-label">Tanggal selesai</label>
                    <input
                        type="date"
                        id="closure-date-end"
                        value="{{ old('date', now()->addDay()->toDateString()) }}"
                        readonly
                        tabindex="-1"
                        class="sca-input sca-input-readonly"
                        title="Sistem penutupan menggunakan tanggal harian yang sama dengan tanggal mulai"
                    >
                </div>

                {{-- Alasan tutup (bound to `reason`) --}}
                <div class="sca-form-group">
                    <label for="closure-reason" class="sca-label">Alasan tutup</label>
                    <input
                        type="text"
                        id="closure-reason"
                        name="reason"
                        value="{{ old('reason') }}"
                        placeholder="Libur operasional"
                        required
                        maxlength="255"
                        class="sca-input"
                    >
                    @error('reason')
                        <div class="sca-error-msg">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jenis penutupan --}}
                <div class="sca-form-group">
                    <label for="closure-type" class="sca-label">Jenis penutupan</label>
                    <input
                        type="text"
                        id="closure-type"
                        value="Seluruh hari"
                        readonly
                        tabindex="-1"
                        class="sca-input sca-input-readonly"
                    >
                </div>

                <button type="submit" class="sca-submit-btn">
                    Simpan Jadwal Tutup
                </button>
            </form>
        </div>

        {{-- Right Card: Jadwal Libur Mendatang --}}
        <div class="sca-card">
            <h2 class="sca-card-title">Jadwal Libur Mendatang</h2>

            @if ($closures->isEmpty())
                <div style="padding: 44px 16px; text-align: center; border: 1px dashed #E2E4DA; border-radius: 12px;">
                    <p style="font-size: 13.5px; font-weight: 700; color: #3D3E39; margin-bottom: 4px;">Belum ada jadwal hari libur toko.</p>
                    <p style="font-size: 12px; color: #7D7F76;">Toko beroperasi normal setiap hari kerja. Gunakan formulir di samping untuk menambahkan jadwal tutup.</p>
                </div>
            @else
                <div class="sca-closure-list">
                    @foreach ($closures as $closure)
                        @php
                            $dateKey = $closure->date->format('Y-m-d');
                            $conflictsCount = $bookingConflicts[$dateKey] ?? $closure->conflicts_count;
                            $isPast = $closure->date->isPast() && !$closure->date->isToday();
                            $isToday = $closure->date->isToday();

                            if ($isToday) {
                                $pillClass = 'sca-pill-today';
                                $pillLabel = 'Hari Ini';
                            } elseif ($isPast) {
                                $pillClass = 'sca-pill-past';
                                $pillLabel = 'Selesai';
                            } else {
                                $pillClass = 'sca-pill-scheduled';
                                $pillLabel = 'Terjadwal';
                            }
                        @endphp
                        <div class="sca-closure-row">
                            {{-- Date --}}
                            <div>
                                <div class="sca-date-text">{{ $closure->date->translatedFormat('d M Y') }}</div>
                                <div class="sca-day-sub">{{ $closure->date->translatedFormat('l') }}</div>
                            </div>

                            {{-- Reason & Booking Conflict Alert --}}
                            <div>
                                <div class="sca-reason-text">{{ $closure->reason }}</div>
                                @if ($conflictsCount > 0)
                                    <div class="sca-conflict-warn">
                                        <span>&#9888;</span> {{ $conflictsCount }} booking terdaftar
                                    </div>
                                @endif
                            </div>

                            {{-- Closure Type --}}
                            <div>
                                <span class="sca-type-text">Seharian</span>
                            </div>

                            {{-- Status Pill --}}
                            <div>
                                <span class="sca-pill {{ $pillClass }}">
                                    {{ $pillLabel }}
                                </span>
                            </div>

                            {{-- Actions (Edit · Hapus) --}}
                            <div class="sca-inline-actions">
                                <a href="{{ route('admin.shop-closures.edit', $closure) }}" class="sca-inline-link">Edit</a>
                                <span>&middot;</span>
                                <form
                                    method="POST"
                                    action="{{ route('admin.shop-closures.destroy', $closure) }}"
                                    style="display: inline; margin: 0;"
                                    data-confirm="Apakah Anda yakin ingin menghapus jadwal libur tanggal {{ $closure->date->format('d/m/Y') }}?"
                                    data-confirm-title="Hapus Jadwal Libur"
                                    data-confirm-btn="Ya, Hapus"
                                    data-confirm-type="danger"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="sca-inline-del">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($closures->hasPages())
                    <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid #EFEFE9;">
                        {{ $closures->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- Bottom Helper Note --}}
    <div class="sca-footer-note">
        Catatan: tanggal yang ditutup tidak akan ditawarkan pada kalender booking pelanggan.
    </div>
</div>
@endsection
