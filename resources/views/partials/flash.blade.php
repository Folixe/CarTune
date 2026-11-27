@if (session('success'))
    <div class="mb-6 rounded-lg border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-xs sm:text-sm text-emerald-300 break-words">{{ session('success') }}</div>
@endif
@if (session('warning'))
    <div class="mb-6 rounded-lg border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-xs sm:text-sm text-amber-300 break-words">{{ session('warning') }}</div>
@endif
@if (session('error'))
    <div class="mb-6 rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs sm:text-sm text-rose-300 break-words">{{ session('error') }}</div>
@endif
@if ($errors->any())
    <div class="mb-6 rounded-lg border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-xs sm:text-sm text-rose-300 break-words">
        <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
        <ul class="list-disc pl-5 space-y-0.5">
            @foreach ($errors->all() as $error)<li class="break-words">{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif
