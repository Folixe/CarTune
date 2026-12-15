@extends('layouts.admin')
@section('title', 'Bengkel')
@section('actions')
    <a id="workshop-create" href="{{ route('admin.workshops.create') }}" class="rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-zinc-950 hover:bg-amber-400">+ Tambah Bengkel</a>
@endsection
@section('content')
<form method="GET" action="{{ route('admin.workshops.index') }}" class="mb-4 flex flex-wrap gap-2">
    <input name="search" value="{{ request('search') }}" placeholder="Cari bengkel..." class="w-full max-w-xs rounded-lg border border-white/10 bg-zinc-900 px-3 py-2 text-sm">
    <button class="rounded-lg border border-white/10 px-4 text-sm hover:bg-white/5">Cari</button>
</form>
<div class="overflow-x-auto rounded-xl border border-white/10">
    <table class="w-full text-sm">
        <thead class="bg-zinc-900 text-left text-zinc-400">
            <tr><th class="px-4 py-3">Bengkel</th><th class="px-4 py-3">Kontak &amp; Jam</th><th class="px-4 py-3">Barang</th><th class="px-4 py-3">Pesanan</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr>
        </thead>
        <tbody class="divide-y divide-white/5">
        @forelse ($workshops as $workshop)
            <tr class="hover:bg-white/[0.02]">
                <td class="px-4 py-3">
                    <div class="font-medium">{{ $workshop->name }}</div>
                    <div class="text-xs text-zinc-400">{{ $workshop->address }}</div>
                </td>
                <td class="px-4 py-3 text-xs text-zinc-400">
                    <div>{{ $workshop->phone ?: '-' }}</div>
                    <div>{{ $workshop->opening_hours ?: '-' }}</div>
                </td>
                <td class="px-4 py-3">{{ $workshop->products_count }}</td>
                <td class="px-4 py-3">{{ $workshop->orders_count }}</td>
                <td class="px-4 py-3">
                    <form method="POST" action="{{ route('admin.workshops.toggle', $workshop) }}">@csrf @method('PATCH')
                        <button class="rounded-full px-2.5 py-0.5 text-xs {{ $workshop->is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-zinc-700/40 text-zinc-400' }}">{{ $workshop->is_active ? 'Aktif' : 'Nonaktif' }}</button>
                    </form>
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <a href="{{ route('admin.workshops.edit', $workshop) }}" class="text-amber-400 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.workshops.destroy', $workshop) }}" class="inline" data-confirm="Hapus bengkel ini? Bengkel yang masih punya barang atau pesanan akan dinonaktifkan." data-confirm-title="Hapus Bengkel" data-confirm-btn="Ya, Hapus" data-confirm-type="danger">@csrf @method('DELETE')
                        <button class="ml-3 text-rose-400 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-10 text-center text-zinc-500">Belum ada bengkel.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $workshops->links() }}</div>
@endsection
