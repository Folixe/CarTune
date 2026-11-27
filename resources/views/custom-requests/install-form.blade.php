<fieldset id="install-estimator" hidden disabled class="cr-section" data-url="{{ route('custom-request.install-estimate') }}">
    <legend class="cr-sec-title">Estimasi biaya barang &amp; custom pemasangan</legend>
    <p class="cr-sec-sub">Pilih komponen, kelas perangkat, luas area, dan desain interior tambahan untuk menghitung rekomendasi harga barang dan jasa bengkel.</p>

    <button type="button" id="read-install-spec" class="cr-btn-back mt-2">Isi spesifikasi dari deskripsi</button>
    <p id="read-install-feedback" role="status" class="cr-sec-sub"></p>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-3.5">
        <div>
            <label class="cr-field-label" for="install_supplies_own">Kepemilikan perangkat</label>
            <select class="cr-input" name="install_supplies_own" id="install_supplies_own">
                <option value="0" @selected(old('install_supplies_own', '0') === '0')>Beli / rekomendasi perangkat dari bengkel</option>
                <option value="1" @selected(old('install_supplies_own') === '1')>Perangkat sudah saya miliki (jasa pasang saja)</option>
            </select>
        </div>

        <div id="install-tier-wrap">
            <label class="cr-field-label" for="install_component_tier">Kelas / tier perangkat</label>
            <select class="cr-input" name="install_component_tier" id="install_component_tier">
                @foreach (\App\Services\CustomInstallationEstimator::COMPONENT_TIERS as $value => $label)
                    <option value="{{ $value }}" @selected(old('install_component_tier', 'mid') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="cr-field-label" for="install_speaker_pairs">Jumlah pasang speaker pintu / pilar</label>
            <select class="cr-input" name="install_speaker_pairs" id="install_speaker_pairs">
                @for ($i = 0; $i <= 4; $i++)
                    <option value="{{ $i }}" @selected((int) old('install_speaker_pairs', 0) === $i)>
                        {{ $i === 0 ? 'Tidak ada' : "{$i} pasang (" . ($i * 2) . " speaker)" }}
                    </option>
                @endfor
            </select>
        </div>

        <div>
            <label class="cr-field-label" for="install_subwoofer_count">Jumlah unit subwoofer</label>
            <select class="cr-input" name="install_subwoofer_count" id="install_subwoofer_count">
                @for ($i = 0; $i <= 2; $i++)
                    <option value="{{ $i }}" @selected((int) old('install_subwoofer_count', 0) === $i)>
                        {{ $i === 0 ? 'Tidak ada' : "{$i} unit subwoofer" }}
                    </option>
                @endfor
            </select>
        </div>

        <div>
            <label class="cr-field-label" for="install_damping_scope">Pemasangan peredam kabin</label>
            <select class="cr-input" name="install_damping_scope" id="install_damping_scope">
                @foreach (\App\Services\CustomInstallationEstimator::DAMPING_SCOPES as $value => $label)
                    <option value="{{ $value }}" @selected(old('install_damping_scope', 'none') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="cr-field-label" for="install_area_m2">Luas area kabin / peredam (m², opsional)</label>
            <input class="cr-input" type="number" step="0.5" min="0.5" max="25" name="install_area_m2" id="install_area_m2" value="{{ old('install_area_m2') }}" placeholder="Contoh: 3.5 (kosongkan jika pakai paket pintu)">
        </div>

        <div class="sm:col-span-2">
            <label class="cr-field-label" for="install_interior_design">Desain interior tambahan</label>
            <select class="cr-input" name="install_interior_design" id="install_interior_design">
                @foreach (\App\Services\CustomInstallationEstimator::INTERIOR_DESIGNS as $value => $label)
                    <option value="{{ $value }}" @selected(old('install_interior_design', 'none') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="mt-3.5">
        <span class="cr-field-label">Perangkat elektronik tambahan</span>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            @foreach ([
                'install_has_amplifier' => 'Power Amplifier',
                'install_has_head_unit' => 'Head Unit Android / Double Din',
                'install_has_dsp' => 'Processor / DSP + Tuning RTA',
            ] as $field => $label)
                <label class="cr-radio-pill">
                    <input type="checkbox" name="{{ $field }}" id="{{ $field }}" value="1" @checked(old($field))>
                    <span class="cr-radio-pill-title">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <button type="button" class="cr-btn-back mt-3.5" id="check-install-price">Hitung estimasi pemasangan</button>
    <input type="hidden" name="install_estimate_token" value="">
    <div id="install-price-result" class="mt-3.5" role="status" aria-live="polite"></div>
</fieldset>
<script defer src="{{ asset('js/install-estimate.js') }}"></script>
