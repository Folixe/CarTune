@php
    $qOwn = old('install_supplies_own', request('own', '0'));
    $qTier = old('install_component_tier', request('tier', 'mid'));
    $qChar = old('install_sound_character', request('char', 'balanced'));
    $qSpeaker = (int) old('install_speaker_pairs', request('speaker', 0));
    $qSub = (int) old('install_subwoofer_count', request('sub', 0));
    $qDamping = old('install_damping_scope', request('damping', 'none'));
    $qInterior = old('install_interior_design', request('interior', 'none'));

    $qAmp = (bool) old('install_has_amplifier', request('amp'));
    $qHu = (bool) old('install_has_head_unit', request('hu'));
    $qDsp = (bool) old('install_has_dsp', request('dsp'));
    $qThreeway = (bool) old('install_is_3way', request('threeway'));
    $qCam360 = (bool) old('install_has_camera_360', request('cam360'));
    $qDashcam = (bool) old('install_has_dashcam', request('dashcam'));
    $qAmbient = (bool) old('install_has_ambient_light', request('ambient'));
@endphp

<fieldset id="install-estimator" hidden disabled class="cr-section" data-url="{{ route('custom-request.install-estimate') }}">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <legend class="cr-sec-title">Konfigurasi &amp; Estimasi Custom</legend>
            <p class="cr-sec-sub" id="install-context-subtitle">Atur spesifikasi yang relevan di bawah, estimasi biaya akan terhitung otomatis.</p>
        </div>
        <button type="button" id="read-install-spec" class="rounded-full border border-[#141414]/20 bg-white px-3 py-1 text-[10.5px] font-bold text-[#141414] hover:bg-[#F7F7F2] transition cursor-pointer">
            ✨ Isi dari deskripsi
        </button>
    </div>

    {{-- Quick Presets --}}
    <div class="mt-3 flex flex-wrap items-center gap-1.5">
        <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#707068] mr-1">Preset Cepat:</span>
        <button type="button" class="cr-preset-chip rounded-full border border-[#D8DACD] bg-[#F4F5EC] px-2.5 py-1 text-[10.5px] font-bold text-[#141414] hover:border-[#9BB824] hover:bg-[#EEF6D0] transition cursor-pointer" data-cr-preset="sq">🎵 SQ Harian</button>
        <button type="button" class="cr-preset-chip rounded-full border border-[#D8DACD] bg-[#F4F5EC] px-2.5 py-1 text-[10.5px] font-bold text-[#141414] hover:border-[#9BB824] hover:bg-[#EEF6D0] transition cursor-pointer" data-cr-preset="sql">🔊 SQL Bass</button>
        <button type="button" class="cr-preset-chip rounded-full border border-[#D8DACD] bg-[#F4F5EC] px-2.5 py-1 text-[10.5px] font-bold text-[#141414] hover:border-[#9BB824] hover:bg-[#EEF6D0] transition cursor-pointer" data-cr-preset="silent">🔇 Kabin Senyap</button>
        <button type="button" class="cr-preset-chip rounded-full border border-[#D8DACD] bg-[#F4F5EC] px-2.5 py-1 text-[10.5px] font-bold text-[#141414] hover:border-[#9BB824] hover:bg-[#EEF6D0] transition cursor-pointer" data-cr-preset="smart">📷 Smart Cabin 360°</button>
    </div>
    <p id="read-install-feedback" role="status" class="cr-sec-sub mt-1"></p>

    {{-- 1. Sumber & Kelas Perangkat (Always Relevant) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-4">
        <div>
            <label class="cr-field-label" for="install_supplies_own">Kepemilikan perangkat / bahan</label>
            <select class="cr-input" name="install_supplies_own" id="install_supplies_own">
                <option value="0" @selected((string) $qOwn === '0')>Beli / rekomendasi dari bengkel</option>
                <option value="1" @selected((string) $qOwn === '1')>Sudah saya miliki (jasa pasang saja)</option>
            </select>
        </div>

        <div id="install-tier-wrap">
            <label class="cr-field-label" for="install_component_tier">Kelas / tier perangkat</label>
            <select class="cr-input" name="install_component_tier" id="install_component_tier">
                @foreach (\App\Services\CustomInstallationEstimator::COMPONENT_TIERS as $value => $label)
                    <option value="{{ $value }}" @selected($qTier === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- 2. Karakter Suara (Relevant for Audio & DSP) --}}
    <div class="mt-4" data-install-group="sound_char" data-relevant-for="custom_audio,upgrade_audio,tuning_dsp">
        <label class="cr-field-label" for="install_sound_character">Karakter Suara / Tujuan Tuning</label>
        <select class="sr-only" name="install_sound_character" id="install_sound_character">
            @foreach (\App\Services\CustomInstallationEstimator::SOUND_CHARACTERS as $value => $label)
                <option value="{{ $value }}" @selected($qChar === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2" id="install-char-pills">
            @foreach (\App\Services\CustomInstallationEstimator::SOUND_CHARACTERS as $value => $label)
                <button type="button" data-sync-select="install_sound_character" data-val="{{ $value }}"
                    class="cr-radio-pill text-left {{ $qChar === $value ? 'selected' : '' }}">
                    <span class="cr-radio-pill-title">{{ $label }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- 3. Speaker, Subwoofer & Perangkat Audio (Relevant for Audio, Upgrade, Instalasi, Tuning DSP) --}}
    <div class="mt-4" data-install-group="audio_hw" data-relevant-for="custom_audio,upgrade_audio,instalasi_perangkat,tuning_dsp">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div class="rounded-xl border border-[#E4E5DC] bg-[#F6F7F0] p-3 flex items-center justify-between gap-3">
                <div>
                    <label class="cr-field-label mb-0.5" for="install_speaker_pairs">Speaker pintu / pilar</label>
                    <div class="text-[11px] font-semibold text-[#66665E]" id="speaker-count-label">
                        {{ $qSpeaker === 0 ? 'Tidak ada' : "{$qSpeaker} pasang (" . ($qSpeaker * 2) . " speaker)" }}
                    </div>
                    <select class="sr-only" name="install_speaker_pairs" id="install_speaker_pairs">
                        @for ($i = 0; $i <= 4; $i++)
                            <option value="{{ $i }}" @selected($qSpeaker === $i)>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="cr-stepper-btn w-7 h-7 rounded-lg border border-[#D4D6C8] bg-white font-extrabold text-sm hover:border-[#141414] cursor-pointer" data-target="install_speaker_pairs" data-delta="-1" data-min="0" data-max="4">−</button>
                    <span class="w-5 text-center text-sm font-extrabold text-[#141414]" id="speaker-count-val">{{ $qSpeaker }}</span>
                    <button type="button" class="cr-stepper-btn w-7 h-7 rounded-lg border border-[#D4D6C8] bg-white font-extrabold text-sm hover:border-[#141414] cursor-pointer" data-target="install_speaker_pairs" data-delta="1" data-min="0" data-max="4">+</button>
                </div>
            </div>

            <div class="rounded-xl border border-[#E4E5DC] bg-[#F6F7F0] p-3 flex items-center justify-between gap-3">
                <div>
                    <label class="cr-field-label mb-0.5" for="install_subwoofer_count">Unit subwoofer</label>
                    <div class="text-[11px] font-semibold text-[#66665E]" id="sub-count-label">
                        {{ $qSub === 0 ? 'Tidak ada' : "{$qSub} unit subwoofer" }}
                    </div>
                    <select class="sr-only" name="install_subwoofer_count" id="install_subwoofer_count">
                        @for ($i = 0; $i <= 2; $i++)
                            <option value="{{ $i }}" @selected($qSub === $i)>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="cr-stepper-btn w-7 h-7 rounded-lg border border-[#D4D6C8] bg-white font-extrabold text-sm hover:border-[#141414] cursor-pointer" data-target="install_subwoofer_count" data-delta="-1" data-min="0" data-max="2">−</button>
                    <span class="w-5 text-center text-sm font-extrabold text-[#141414]" id="sub-count-val">{{ $qSub }}</span>
                    <button type="button" class="cr-stepper-btn w-7 h-7 rounded-lg border border-[#D4D6C8] bg-white font-extrabold text-sm hover:border-[#141414] cursor-pointer" data-target="install_subwoofer_count" data-delta="1" data-min="0" data-max="2">+</button>
                </div>
            </div>
        </div>

        <div class="mt-3.5">
            <span class="cr-field-label">Perangkat audio &amp; pemrosesan suara</span>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                @foreach ([
                    'install_has_amplifier' => ['Power Amplifier', $qAmp],
                    'install_has_head_unit' => ['Head Unit Android / Double Din', $qHu],
                    'install_has_dsp' => ['Processor / DSP + Tuning RTA', $qDsp],
                    'install_is_3way' => ['Upgrade Speaker 3-Way Aktif', $qThreeway],
                ] as $field => [$label, $checked])
                    <label class="cr-radio-pill {{ $checked ? 'selected' : '' }}">
                        <input type="checkbox" name="{{ $field }}" id="{{ $field }}" value="1" @checked($checked) onchange="this.closest('label').classList.toggle('selected', this.checked)">
                        <span class="cr-radio-pill-title">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 4. Kamera 360, Dashcam & Ambient Light (Relevant for Aksesori Kamera, Instalasi, Interior) --}}
    <div class="mt-4" data-install-group="camera_ambient" data-relevant-for="aksesori_kamera,instalasi_perangkat,custom_interior">
        <span class="cr-field-label">Kamera, Keamanan &amp; Pencahayaan Kabin</span>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
            @foreach ([
                'install_has_camera_360' => ['Kamera 360° Bird-View', $qCam360],
                'install_has_dashcam' => ['Dashcam Depan & Belakang', $qDashcam],
                'install_has_ambient_light' => ['Ambient Light RGB Kabin', $qAmbient],
            ] as $field => [$label, $checked])
                <label class="cr-radio-pill {{ $checked ? 'selected' : '' }}">
                    <input type="checkbox" name="{{ $field }}" id="{{ $field }}" value="1" @checked($checked) onchange="this.closest('label').classList.toggle('selected', this.checked)">
                    <span class="cr-radio-pill-title">{{ $label }}</span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- 5. Peredam Kabin (Relevant for Soundproofing) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 mt-4" data-install-group="damping" data-relevant-for="soundproofing">
        <div>
            <label class="cr-field-label" for="install_damping_scope">Pemasangan peredam kabin</label>
            <select class="cr-input" name="install_damping_scope" id="install_damping_scope">
                @foreach (\App\Services\CustomInstallationEstimator::DAMPING_SCOPES as $value => $label)
                    <option value="{{ $value }}" @selected($qDamping === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="cr-field-label" for="install_area_m2">Luas area kabin / peredam (m², opsional)</label>
            <input class="cr-input" type="number" step="0.5" min="0.5" max="25" name="install_area_m2" id="install_area_m2" value="{{ old('install_area_m2') }}" placeholder="Contoh: 3.5 (kosongkan jika pakai paket)">
        </div>
    </div>

    {{-- 6. Desain Interior & Fabrikasi Custom (Relevant for Custom Interior) --}}
    <div class="mt-4" data-install-group="interior" data-relevant-for="custom_interior">
        <label class="cr-field-label" for="install_interior_design">Desain interior &amp; fabrikasi custom</label>
        <select class="cr-input" name="install_interior_design" id="install_interior_design">
            @foreach (\App\Services\CustomInstallationEstimator::INTERIOR_DESIGNS as $value => $label)
                <option value="{{ $value }}" @selected($qInterior === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>

    {{-- Toggle Extra Options --}}
    <div class="mt-3.5">
        <button type="button" id="toggle-all-install-groups" class="text-[11px] font-bold text-[#556614] hover:underline cursor-pointer bg-transparent border-0 p-0">
            ＋ Tambah opsi lain (Peredam / Interior / Kamera / Audio)
        </button>
    </div>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <button type="button" class="cr-btn-back" id="check-install-price">Hitung estimasi pemasangan</button>
    </div>
    <input type="hidden" name="install_estimate_token" value="">
    <div id="install-price-result" class="mt-3.5" role="status" aria-live="polite"></div>
</fieldset>

<script>
(() => {
    const form = document.getElementById('custom-request-form');
    const panel = document.getElementById('install-estimator');
    const toggleBtn = document.getElementById('toggle-all-install-groups');
    if (!form || !panel) return;

    let showAllGroups = false;

    function updateRelevantGroups() {
        const type = form.elements.custom_type?.value || 'custom_audio';
        const groups = panel.querySelectorAll('[data-install-group]');
        let hiddenCount = 0;

        groups.forEach(g => {
            const relevant = (g.dataset.relevantFor || '').split(',').includes(type);
            const hasActiveValue =
                (g.dataset.installGroup === 'damping' && (form.elements.install_damping_scope?.value !== 'none' || form.elements.install_area_m2?.value)) ||
                (g.dataset.installGroup === 'interior' && form.elements.install_interior_design?.value !== 'none') ||
                (g.dataset.installGroup === 'camera_ambient' && (form.elements.install_has_camera_360?.checked || form.elements.install_has_dashcam?.checked || form.elements.install_has_ambient_light?.checked)) ||
                (g.dataset.installGroup === 'audio_hw' && (Number(form.elements.install_speaker_pairs?.value) > 0 || Number(form.elements.install_subwoofer_count?.value) > 0 || form.elements.install_has_amplifier?.checked || form.elements.install_has_head_unit?.checked || form.elements.install_has_dsp?.checked || form.elements.install_is_3way?.checked));

            const shouldShow = showAllGroups || relevant || hasActiveValue;
            g.hidden = !shouldShow;
            if (!shouldShow) hiddenCount++;
        });

        if (toggleBtn) {
            toggleBtn.style.display = hiddenCount > 0 || showAllGroups ? '' : 'none';
            toggleBtn.textContent = showAllGroups
                ? '− Sembunyikan opsi tambahan lainnya'
                : '＋ Tambah opsi lain (Peredam / Interior / Kamera / Audio)';
        }
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', () => {
            showAllGroups = !showAllGroups;
            updateRelevantGroups();
        });
    }

    form.addEventListener('change', (e) => {
        if (e.target.name === 'custom_type') {
            showAllGroups = false;
            updateRelevantGroups();
        }
    });

    // Sync interactive pill buttons with hidden selects
    panel.querySelectorAll('[data-sync-select]').forEach(btn => {
        btn.addEventListener('click', () => {
            const select = document.getElementById(btn.dataset.syncSelect);
            if (!select) return;
            select.value = btn.dataset.val;
            btn.parentElement.querySelectorAll('button').forEach(b => b.classList.toggle('selected', b === btn));
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    // Stepper buttons for speaker & subwoofer
    panel.querySelectorAll('.cr-stepper-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const select = document.getElementById(btn.dataset.target);
            if (!select) return;
            const min = Number(btn.dataset.min), max = Number(btn.dataset.max), delta = Number(btn.dataset.delta);
            const next = Math.max(min, Math.min(max, Number(select.value) + delta));
            select.value = String(next);
            if (btn.dataset.target === 'install_speaker_pairs') {
                document.getElementById('speaker-count-val').textContent = next;
                document.getElementById('speaker-count-label').textContent = next === 0 ? 'Tidak ada' : `${next} pasang (${next * 2} speaker)`;
            } else {
                document.getElementById('sub-count-val').textContent = next;
                document.getElementById('sub-count-label').textContent = next === 0 ? 'Tidak ada' : `${next} unit subwoofer`;
            }
            select.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    // Quick presets
    panel.querySelectorAll('[data-cr-preset]').forEach(btn => {
        btn.addEventListener('click', () => {
            const p = btn.dataset.crPreset;
            const setCheck = (id, val) => {
                const el = document.getElementById(id);
                if (el) { el.checked = val; el.closest('label')?.classList.toggle('selected', val); }
            };
            ['install_has_amplifier','install_has_head_unit','install_has_dsp','install_is_3way','install_has_camera_360','install_has_dashcam','install_has_ambient_light'].forEach(id => setCheck(id, false));

            if (p === 'sq') {
                form.elements.install_supplies_own.value = '0';
                form.elements.install_component_tier.value = 'mid';
                form.elements.install_sound_character.value = 'sq';
                form.elements.install_speaker_pairs.value = '1';
                form.elements.install_subwoofer_count.value = '0';
                form.elements.install_damping_scope.value = '2_doors';
                form.elements.install_interior_design.value = 'pilar_tweeter';
                setCheck('install_has_dsp', true);
            } else if (p === 'sql') {
                form.elements.install_supplies_own.value = '0';
                form.elements.install_component_tier.value = 'mid';
                form.elements.install_sound_character.value = 'sql';
                form.elements.install_speaker_pairs.value = '2';
                form.elements.install_subwoofer_count.value = '1';
                form.elements.install_damping_scope.value = '4_doors';
                form.elements.install_interior_design.value = 'none';
                setCheck('install_has_amplifier', true);
            } else if (p === 'silent') {
                form.elements.install_supplies_own.value = '0';
                form.elements.install_component_tier.value = 'mid';
                form.elements.install_sound_character.value = 'balanced';
                form.elements.install_speaker_pairs.value = '0';
                form.elements.install_subwoofer_count.value = '0';
                form.elements.install_damping_scope.value = 'full_cabin';
                form.elements.install_interior_design.value = 'none';
            } else if (p === 'smart') {
                form.elements.install_supplies_own.value = '0';
                form.elements.install_component_tier.value = 'mid';
                form.elements.install_sound_character.value = 'balanced';
                form.elements.install_speaker_pairs.value = '0';
                form.elements.install_subwoofer_count.value = '0';
                form.elements.install_damping_scope.value = 'none';
                form.elements.install_interior_design.value = 'none';
                setCheck('install_has_head_unit', true);
                setCheck('install_has_camera_360', true);
                setCheck('install_has_dashcam', true);
                setCheck('install_has_ambient_light', true);
            }

            const sp = Number(form.elements.install_speaker_pairs.value);
            const sb = Number(form.elements.install_subwoofer_count.value);
            document.getElementById('speaker-count-val').textContent = sp;
            document.getElementById('speaker-count-label').textContent = sp === 0 ? 'Tidak ada' : `${sp} pasang (${sp * 2} speaker)`;
            document.getElementById('sub-count-val').textContent = sb;
            document.getElementById('sub-count-label').textContent = sb === 0 ? 'Tidak ada' : `${sb} unit subwoofer`;
            const charVal = form.elements.install_sound_character.value;
            document.querySelectorAll('#install-char-pills button').forEach(b => b.classList.toggle('selected', b.dataset.val === charVal));

            updateRelevantGroups();
            form.elements.install_supplies_own.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    updateRelevantGroups();
})();
</script>
<script defer src="{{ asset('js/install-estimate.js') }}"></script>
