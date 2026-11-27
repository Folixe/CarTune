@extends('layouts.admin')
@section('title', 'Tambah Rekening Bank')

@section('actions')
<a href="{{ route('admin.bank-accounts.index') }}" class="rounded-lg border border-white/10 px-3.5 py-1.5 text-xs text-zinc-300 hover:bg-white/5 transition">
    &larr; Kembali
</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6 md:p-8 space-y-6">
        <div>
            <h2 class="text-lg font-bold text-white">Tambah Rekening Baru</h2>
            <p class="text-xs text-zinc-400 mt-1">
                Masukkan informasi rekening bank resmi CarTune SCA untuk menerima transfer pembayaran pesanan.
            </p>
        </div>

        <form action="{{ route('admin.bank-accounts.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Nama Bank --}}
            <div>
                <label for="bank_name" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Nama Bank <span class="text-rose-400">*</span>
                </label>
                <input
                    type="text"
                    id="bank_name"
                    name="bank_name"
                    value="{{ old('bank_name') }}"
                    required
                    placeholder="Contoh: BCA, BRI, MANDIRI, BNI"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:border-amber-400 focus:outline-none uppercase"
                >
                @error('bank_name')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nomor Rekening --}}
            <div>
                <label for="account_number" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Nomor Rekening <span class="text-rose-400">*</span>
                </label>
                <input
                    type="text"
                    id="account_number"
                    name="account_number"
                    value="{{ old('account_number') }}"
                    required
                    placeholder="Contoh: 1234567890"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:border-amber-400 focus:outline-none font-mono"
                >
                @error('account_number')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Pemilik Rekening (Atas Nama) --}}
            <div>
                <label for="account_name" class="block text-xs font-semibold uppercase text-zinc-400 mb-1.5">
                    Nama Pemilik Rekening (Atas Nama) <span class="text-rose-400">*</span>
                </label>
                <input
                    type="text"
                    id="account_name"
                    name="account_name"
                    value="{{ old('account_name', 'SCA Audio Purwokerto') }}"
                    required
                    placeholder="Contoh: SCA Audio Purwokerto"
                    class="w-full rounded-lg border border-white/10 bg-zinc-950 p-2.5 text-sm text-zinc-200 placeholder-zinc-500 focus:border-amber-400 focus:outline-none"
                >
                @error('account_name')
                    <p class="mt-1 text-xs text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Checkbox Status Aktif --}}
            <div class="rounded-xl border border-white/10 bg-zinc-950/60 p-4">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="mt-0.5 rounded border-zinc-700 text-amber-500 focus:ring-amber-500 h-4 w-4 bg-zinc-900"
                    >
                    <div>
                        <span class="text-sm font-semibold text-zinc-200">Aktifkan Rekening Ini</span>
                        <p class="text-xs text-zinc-400 mt-0.5">
                            Jika dicentang, rekening ini akan langsung muncul sebagai opsi rekening transfer bagi pelanggan saat melakukan pembayaran.
                        </p>
                    </div>
                </label>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center gap-3 pt-2">
                <button
                    type="submit"
                    class="rounded-xl bg-amber-500 px-6 py-2.5 text-xs font-bold uppercase tracking-wider text-zinc-950 hover:bg-amber-400 transition"
                >
                    Simpan Rekening
                </button>
                <a
                    href="{{ route('admin.bank-accounts.index') }}"
                    class="rounded-xl border border-white/10 px-5 py-2.5 text-xs text-zinc-400 hover:bg-white/5 transition"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
