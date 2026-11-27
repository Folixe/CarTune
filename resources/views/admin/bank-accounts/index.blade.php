@extends('layouts.admin')
@section('title', 'Manajemen Rekening Bank')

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

    .sca-admin-banks {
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
        padding: 12px 26px;
        border-radius: 10px;
        border: 1px solid #C3F01C;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .sca-btn-primary:hover {
        background-color: #C5F41B;
        transform: translateY(-1px);
    }

    /* Top Summary Card (Master Data Rekening Transfer) */
    .sca-master-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 22px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    @media (min-width: 768px) {
        .sca-master-card {
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
        }
    }
    .sca-master-title {
        font-size: 16px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .sca-master-desc {
        font-size: 12.5px;
        color: #6B6C66;
        line-height: 1.5;
    }
    .sca-master-meta-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
    }
    .sca-master-stat-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        background: #F4F5ED;
        color: #4D4E48;
        border: 1px solid #E4E6DD;
    }
    .sca-master-right {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
        flex-shrink: 0;
    }
    @media (min-width: 768px) {
        .sca-master-right {
            align-items: center;
        }
    }
    .sca-pill-active-lg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 18px;
        border-radius: 9999px;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        background: #DFF0DE;
        color: #285E2E;
        min-width: 72px;
    }
    .sca-pill-inactive-lg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 18px;
        border-radius: 9999px;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        background: #EFEFE9;
        color: #6B6C66;
        min-width: 72px;
    }
    .sca-btn-outline-wide {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 28px;
        border-radius: 9px;
        border: 1px solid #E3E5DC;
        background: #FFFFFF;
        color: #141414;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        min-width: 148px;
        transition: all 0.15s ease;
    }
    .sca-btn-outline-wide:hover {
        background: #F4F5ED;
        border-color: #CFD1C6;
    }

    /* Main Table Card (Daftar Rekening Bank) */
    .sca-table-card {
        background: #FFFFFF;
        border: 1px solid #E5E6DF;
        border-radius: 18px;
        padding: 24px 26px 32px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    }
    .sca-card-title {
        font-size: 16.5px;
        font-weight: 800;
        color: #11120F;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .sca-card-subtitle {
        font-size: 12px;
        color: #7D7F76;
        margin-bottom: 20px;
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
        padding: 22px 12px;
        font-size: 12.5px;
        color: #141414;
        border-bottom: 1px solid #EFEFE9;
        vertical-align: middle;
    }
    .sca-table tbody tr:hover td {
        background-color: #FAFAF6;
    }

    .sca-bank-name {
        font-weight: 800;
        color: #11120F;
        font-size: 13px;
    }
    .sca-account-num {
        font-weight: 700;
        color: #11120F;
        font-size: 12.5px;
        letter-spacing: 0.01em;
    }
    .sca-account-holder {
        font-weight: 600;
        color: #2B2C28;
        font-size: 12.5px;
    }
    .sca-date-col {
        color: #7D7F76;
        font-size: 12px;
        white-space: nowrap;
    }

    /* Status Toggle Button inside Table */
    .sca-status-btn-active {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 20px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        background: #DFF0DE;
        color: #285E2E;
        border: 1px solid transparent;
        cursor: pointer;
        min-width: 82px;
        transition: all 0.15s ease;
    }
    .sca-status-btn-active:hover {
        background: #CFE7CE;
        border-color: #B4D8B2;
    }
    .sca-status-btn-inactive {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 20px;
        border-radius: 9999px;
        font-size: 11px;
        font-weight: 700;
        background: transparent;
        color: #2B2C28;
        border: 1px solid transparent;
        cursor: pointer;
        min-width: 82px;
        transition: all 0.15s ease;
    }
    .sca-status-btn-inactive:hover {
        background: #F4F5ED;
        border-color: #DFDFD6;
    }

    /* Row Action Buttons (Edit & Hapus) */
    .sca-action-row {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .sca-btn-row {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 18px;
        min-width: 72px;
        border-radius: 8px;
        border: 1px solid #E3E5DC;
        background: #FFFFFF;
        color: #141414;
        font-size: 11.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .sca-btn-row:hover {
        background: #F4F5ED;
        border-color: #C7C9BE;
    }
    .sca-btn-row-danger:hover {
        background: #FCE3E3;
        border-color: #F3BABA;
        color: #982B2B;
    }

    /* Footer Note */
    .sca-footer-note {
        margin-top: 14px;
        font-size: 12px;
        color: #6B6C66;
    }
</style>

@php
    $primaryActiveAccount = $bankAccounts->firstWhere('is_active', true) ?? $bankAccounts->first();
@endphp

<div class="sca-admin-banks">
    {{-- Page Header --}}
    <div class="sca-header-row">
        <div>
            <div class="sca-eyebrow">FINANCE OPERATIONS</div>
            <h1 class="sca-page-title">Manajemen Rekening Bank</h1>
            <p class="sca-page-subtitle">Kelola rekening tujuan transfer yang ditampilkan kepada pelanggan pada saat pembayaran.</p>
        </div>
        <div>
            <a href="{{ route('admin.bank-accounts.create') }}" class="sca-btn-primary">
                + Tambah Rekening Bank
            </a>
        </div>
    </div>

    {{-- Top Master Data Banner Card --}}
    <div class="sca-master-card">
        <div>
            <h2 class="sca-master-title">Master Data Rekening Transfer</h2>
            <p class="sca-master-desc">
                Rekening ini digunakan sebagai tujuan pembayaran transfer manual pelanggan. Pastikan nama dan nomor rekening sesuai.
            </p>
            <div class="sca-master-meta-row">
                <span class="sca-master-stat-chip">
                    <span style="width: 6px; height: 6px; border-radius: 9999px; background: {{ $activeCount > 0 ? '#285E2E' : '#85877F' }};"></span>
                    {{ $activeCount }} Rekening Aktif
                </span>
                <span class="sca-master-stat-chip">
                    Total: {{ $totalCount }} Rekening
                </span>
            </div>
        </div>

        <div class="sca-master-right">
            @if ($activeCount > 0)
                <span class="sca-pill-active-lg">AKTIF</span>
            @else
                <span class="sca-pill-inactive-lg">NONAKTIF</span>
            @endif

            @if ($primaryActiveAccount)
                <a href="{{ route('admin.bank-accounts.edit', $primaryActiveAccount) }}" class="sca-btn-outline-wide">
                    Ubah Data
                </a>
            @else
                <a href="{{ route('admin.bank-accounts.create') }}" class="sca-btn-outline-wide">
                    Ubah Data
                </a>
            @endif
        </div>
    </div>

    {{-- Main Bank Accounts List Card --}}
    <div class="sca-table-card">
        <h3 class="sca-card-title">Daftar Rekening Bank</h3>
        <p class="sca-card-subtitle">Rekening yang tersedia sebagai metode pembayaran pelanggan</p>

        @if ($bankAccounts->isEmpty())
            <div style="padding: 48px 20px; text-align: center; border: 1px dashed #E0E2D8; border-radius: 14px;">
                <p style="font-size: 14px; font-weight: 700; color: #3D3E39; margin-bottom: 4px;">Belum ada data rekening bank yang tersimpan.</p>
                <p style="font-size: 12.5px; color: #7D7F76; margin-bottom: 16px;">Tambahkan rekening bank resmi CarTune SCA agar pelanggan dapat melakukan pembayaran transfer.</p>
                <a href="{{ route('admin.bank-accounts.create') }}" class="sca-btn-primary">
                    + Tambah Rekening Pertama
                </a>
            </div>
        @else
            <div class="sca-table-wrap">
                <table class="sca-table">
                    <thead>
                        <tr>
                            <th>BANK</th>
                            <th>NOMOR REKENING</th>
                            <th>ATAS NAMA</th>
                            <th style="text-align: center;">STATUS</th>
                            <th>TANGGAL DIBUAT</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bankAccounts as $account)
                            <tr>
                                {{-- BANK --}}
                                <td>
                                    <span class="sca-bank-name">{{ $account->bank_name }}</span>
                                </td>

                                {{-- NOMOR REKENING --}}
                                <td>
                                    <span class="sca-account-num">{{ $account->account_number }}</span>
                                </td>

                                {{-- ATAS NAMA --}}
                                <td>
                                    <span class="sca-account-holder">{{ $account->account_name }}</span>
                                </td>

                                {{-- STATUS (Interactive Toggle Form) --}}
                                <td style="text-align: center;">
                                    <form method="POST" action="{{ route('admin.bank-accounts.toggle', $account) }}" style="display: inline-block; margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="{{ $account->is_active ? 'sca-status-btn-active' : 'sca-status-btn-inactive' }}"
                                            title="{{ $account->is_active ? 'Klik untuk menonaktifkan rekening ini' : 'Klik untuk mengaktifkan rekening ini' }}"
                                        >
                                            {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </form>
                                </td>

                                {{-- TANGGAL DIBUAT --}}
                                <td>
                                    <span class="sca-date-col">
                                        {{ $account->created_at ? $account->created_at->translatedFormat('d M Y') : '-' }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td>
                                    <div class="sca-action-row">
                                        {{-- Edit --}}
                                        <a href="{{ route('admin.bank-accounts.edit', $account) }}" class="sca-btn-row">
                                            Edit
                                        </a>

                                        {{-- Toggle Active Quick Button --}}
                                        <form method="POST" action="{{ route('admin.bank-accounts.toggle', $account) }}" style="display: inline-block; margin: 0;">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="sca-btn-row"
                                                title="{{ $account->is_active ? 'Nonaktifkan rekening ini' : 'Aktifkan rekening ini' }}"
                                            >
                                                {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        {{-- Hapus (Safe Delete with Modal Confirmation) --}}
                                        <form
                                            method="POST"
                                            action="{{ route('admin.bank-accounts.destroy', $account) }}"
                                            style="display: inline-block; margin: 0;"
                                            data-confirm="Apakah Anda yakin ingin menghapus rekening bank ini? Data yang dihapus tidak dapat dipulihkan."
                                            data-confirm-title="Hapus Rekening Bank"
                                            data-confirm-btn="Ya, Hapus"
                                            data-confirm-type="danger"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="sca-btn-row sca-btn-row-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($bankAccounts->hasPages())
                <div style="margin-top: 20px; padding-top: 14px; border-top: 1px solid #EFEFE9;">
                    {{ $bankAccounts->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Bottom Helper Note --}}
    <div class="sca-footer-note">
        Catatan: rekening yang berstatus aktif akan ditampilkan pada pilihan pembayaran transfer.
    </div>
</div>
@endsection
