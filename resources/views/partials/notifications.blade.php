{{-- Toast Container --}}
<div id="cartune-toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

{{-- Confirmation Modal --}}
<div id="cartune-confirm-modal" class="fixed inset-0 z-[10000] hidden items-center justify-center p-4 bg-black/80 backdrop-blur-sm transition-opacity duration-200 opacity-0 pointer-events-none" aria-modal="true" role="dialog">
    <div id="cartune-confirm-card" class="w-full max-w-md rounded-2xl border border-white/10 bg-zinc-900 p-5 sm:p-6 shadow-2xl transition-all duration-200 transform scale-95 opacity-0 space-y-4">
        <div class="flex items-start gap-3.5">
            <div id="cartune-confirm-icon-wrapper" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-500/15 text-rose-400 border border-rose-500/30">
                <svg class="h-5 w-5 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 id="cartune-confirm-title" class="text-base sm:text-lg font-bold text-white">Konfirmasi Tindakan</h3>
                <p id="cartune-confirm-message" class="mt-1 text-xs sm:text-sm text-zinc-300 leading-relaxed"></p>
            </div>
        </div>

        <div id="cartune-confirm-error" class="hidden rounded-xl bg-rose-500/15 border border-rose-500/30 p-3 text-xs text-rose-300"></div>

        <div class="pt-2 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2.5">
            <button id="cartune-confirm-cancel" type="button" class="w-full sm:w-auto rounded-xl border border-white/10 bg-zinc-800/80 hover:bg-zinc-800 hover:text-white px-4 py-2.5 text-xs sm:text-sm font-semibold text-zinc-300 transition focus:outline-none">
                Batal
            </button>
            <button id="cartune-confirm-btn" type="button" class="w-full sm:w-auto flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs sm:text-sm font-bold shadow-lg transition focus:outline-none bg-rose-600 hover:bg-rose-500 text-white">
                <svg id="cartune-confirm-spinner" class="hidden animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span id="cartune-confirm-btn-text">Ya, Lanjutkan</span>
            </button>
        </div>
    </div>
</div>

{{-- Alert Modal --}}
<div id="cartune-alert-modal" class="fixed inset-0 z-[10000] hidden items-center justify-center p-4 bg-black/80 backdrop-blur-sm transition-opacity duration-200 opacity-0 pointer-events-none" aria-modal="true" role="dialog">
    <div id="cartune-alert-card" class="w-full max-w-md rounded-2xl border border-white/10 bg-zinc-900 p-5 sm:p-6 shadow-2xl transition-all duration-200 transform scale-95 opacity-0 space-y-4">
        <div class="flex items-start gap-3.5">
            <div id="cartune-alert-icon-wrapper" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-sky-500/15 text-sky-400 border border-sky-500/30">
                <svg class="h-5 w-5 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 id="cartune-alert-title" class="text-base sm:text-lg font-bold text-white">Pemberitahuan</h3>
                <p id="cartune-alert-message" class="mt-1 text-xs sm:text-sm text-zinc-300 leading-relaxed"></p>
            </div>
        </div>

        <div class="pt-2 flex justify-end">
            <button id="cartune-alert-btn" type="button" class="w-full sm:w-auto rounded-xl bg-[#D2FF28] hover:bg-[#C4F01A] text-zinc-950 px-5 py-2.5 text-xs sm:text-sm font-bold shadow-lg shadow-[#D2FF28]/20 transition focus:outline-none">
                Saya Mengerti
            </button>
        </div>
    </div>
</div>

{{-- JavaScript Notification Engine --}}
<script src="{{ asset('js/notifications.js') }}"></script>

{{-- Automatic Laravel Flash Session Dispatcher --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    @if (session('success'))
        window.showToast(@json(session('success')), 'success');
    @endif
    @if (session('error'))
        window.showToast(@json(session('error')), 'error');
    @endif
    @if (session('warning'))
        window.showToast(@json(session('warning')), 'warning');
    @endif
    @if (session('info'))
        window.showToast(@json(session('info')), 'info');
    @endif
    @if (session('status'))
        window.showToast(@json(session('status')), 'info');
    @endif
    @if ($errors->has('google'))
        window.showToast(@json($errors->first('google')), 'error');
    @elseif ($errors->any())
        window.showToast(@json('Terdapat kesalahan input pada form (' . $errors->first() . ').'), 'error');
    @endif
});
</script>

