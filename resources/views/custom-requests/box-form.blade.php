@php
    $qBoxScope = old('box_scope', request('box_scope', 'custom'));
    $qBoxDesign = old('box_design', request('box_design', 'bebas'));
    $qBoxFinish = old('box_finish', request('box_finish', 'bebas'));
    $qBoxSize = (int) old('box_size', request('box_size', 10));
@endphp

<fieldset id="box-estimator" hidden disabled class="cr-section" data-url="{{ route('custom-request.box-estimate') }}">
    <legend class="cr-sec-title">Konfigurasi &amp; Estimasi Boks Subwoofer</legend>
    <p class="cr-sec-sub">Hitung acuan biaya untuk satu boks. Perangkat audio dan biaya pasang di mobil ditawarkan terpisah.</p>
    <button type="button" id="read-box-spec" class="cr-btn-back mt-2">✨ Isi spesifikasi dari deskripsi</button>
    <p id="read-box-feedback" role="status" class="cr-sec-sub"></p>

    {{-- Interactive Quick Size Pills --}}
    <div class="mt-3.5">
        <span class="cr-field-label">Pilih Cepat Diameter Subwoofer</span>
        <div class="flex flex-wrap gap-2" id="box-size-pills">
            @foreach ([8, 10, 12, 15, 18] as $sz)
                <button type="button" data-box-size-pill="{{ $sz }}"
                    class="rounded-full border px-3.5 py-1.5 text-xs font-extrabold transition cursor-pointer {{ $qBoxSize === $sz ? 'border-[#BCE622] bg-[#EEF6D0] text-[#141414]' : 'border-[#E2E4D8] bg-[#F6F7F0] text-[#555550] hover:border-[#C5CE9E]' }}">
                    {{ $sz }} Inci
                </button>
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-3.5">
        @foreach (['box_scope' => ['Kebutuhan', \App\Services\BoxPriceEstimator::SCOPES, $qBoxScope],
                   'box_design' => ['Desain akustik', \App\Services\BoxPriceEstimator::DESIGNS, $qBoxDesign],
                   'box_finish' => ['Finishing', \App\Services\BoxPriceEstimator::FINISHES, $qBoxFinish]] as $field => [$label, $choices, $selectedVal])
            <div>
                <label class="cr-field-label" for="{{ $field }}">{{ $label }}</label>
                <select class="cr-input" name="{{ $field }}" id="{{ $field }}">
                    @foreach ($choices as $value => $text)
                        <option value="{{ $value }}" @selected($selectedVal === $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <div>
            <label class="cr-field-label" for="box_size">Diameter subwoofer (inci)</label>
            <input class="cr-input" type="number" min="6" max="24" required id="box_size" name="box_size" value="{{ $qBoxSize }}">
        </div>
    </div>
    <fieldset id="box-dimensions" class="mt-3.5">
        <legend class="cr-field-label">Ukuran luar boks persegi panjang (opsional)</legend>
        <p class="cr-sec-sub">Isi ketiga ukuran untuk melihat perkiraan biaya papan MDF 18 mm.</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
            @foreach (['box_width' => 'Lebar', 'box_height' => 'Tinggi', 'box_depth' => 'Kedalaman'] as $field => $label)
                <div>
                    <label for="{{ $field }}" class="cr-field-label">{{ $label }} (cm)</label>
                    <input class="cr-input" id="{{ $field }}" name="{{ $field }}" type="number" min="1" max="300" step="0.1" value="{{ old($field) }}">
                </div>
            @endforeach
        </div>
    </fieldset>
    <button type="button" class="cr-btn-back mt-3.5" id="check-box-price">Cek estimasi biaya</button>
    <input type="hidden" name="estimate_token" value="">
    <div id="box-price-result" class="mt-3.5" role="status" aria-live="polite"></div>
</fieldset>
<script>
(() => {
    const pills = document.querySelectorAll('[data-box-size-pill]');
    const sizeInput = document.getElementById('box_size');
    if (!pills.length || !sizeInput) return;

    function syncPills() {
        const val = Number(sizeInput.value);
        pills.forEach(p => {
            const active = Number(p.dataset.boxSizePill) === val;
            p.classList.toggle('border-[#BCE622]', active);
            p.classList.toggle('bg-[#EEF6D0]', active);
            p.classList.toggle('text-[#141414]', active);
            p.classList.toggle('border-[#E2E4D8]', !active);
            p.classList.toggle('bg-[#F6F7F0]', !active);
            p.classList.toggle('text-[#555550]', !active);
        });
    }

    pills.forEach(p => {
        p.addEventListener('click', () => {
            sizeInput.value = p.dataset.boxSizePill;
            syncPills();
            sizeInput.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    sizeInput.addEventListener('input', syncPills);
})();
</script>
<script defer src="{{ asset('js/box-estimate.js') }}"></script>
