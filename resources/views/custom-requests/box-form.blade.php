<fieldset id="box-estimator" hidden disabled class="cr-section" data-url="{{ route('custom-request.box-estimate') }}">
    <legend class="cr-sec-title">Estimasi boks subwoofer</legend>
    <p class="cr-sec-sub">Hitung acuan biaya untuk satu boks. Perangkat audio dan biaya pasang di mobil ditawarkan terpisah.</p>
    <button type="button" id="read-box-spec" class="cr-btn-back">Isi spesifikasi dari deskripsi</button>
    <p id="read-box-feedback" role="status" class="cr-sec-sub"></p>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-3.5">
        @foreach (['box_scope' => ['Kebutuhan', \App\Services\BoxPriceEstimator::SCOPES],
                   'box_design' => ['Desain akustik', \App\Services\BoxPriceEstimator::DESIGNS],
                   'box_finish' => ['Finishing', \App\Services\BoxPriceEstimator::FINISHES]] as $field => [$label, $choices])
            <div>
                <label class="cr-field-label" for="{{ $field }}">{{ $label }}</label>
                <select class="cr-input" name="{{ $field }}" id="{{ $field }}">
                    @foreach ($choices as $value => $text)
                        <option value="{{ $value }}" @selected(old($field) === $value)>{{ $text }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
        <div>
            <label class="cr-field-label" for="box_size">Diameter subwoofer (inci)</label>
            <input class="cr-input" type="number" min="6" max="24" required id="box_size" name="box_size" value="{{ old('box_size', 10) }}">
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
<script defer src="{{ asset('js/box-estimate.js') }}"></script>
