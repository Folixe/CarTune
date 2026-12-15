(() => {
    const form = document.getElementById('custom-request-form');
    const panel = document.getElementById('install-estimator');
    if (!form || !panel) return;

    const button = document.getElementById('check-install-price');
    const result = document.getElementById('install-price-result');
    const tierWrap = document.getElementById('install-tier-wrap');
    const token = form.elements.install_estimate_token;
    const supportedTypes = ['custom_audio', 'upgrade_audio', 'custom_interior', 'soundproofing', 'instalasi_perangkat', 'tuning_dsp', 'aksesori_kamera'];
    const fields = [
        'custom_type',
        'vehicle_type',
        'install_supplies_own',
        'install_component_tier',
        'install_sound_character',
        'install_speaker_pairs',
        'install_subwoofer_count',
        'install_has_amplifier',
        'install_has_head_unit',
        'install_has_dsp',
        'install_is_3way',
        'install_has_camera_360',
        'install_has_dashcam',
        'install_has_ambient_light',
        'install_damping_scope',
        'install_area_m2',
        'install_interior_design',
    ];
    let pending = null;
    let debounceTimer = null;

    function hasAnySelection() {
        return Number(form.elements.install_speaker_pairs?.value || 0) > 0
            || Number(form.elements.install_subwoofer_count?.value || 0) > 0
            || form.elements.install_has_amplifier?.checked
            || form.elements.install_has_head_unit?.checked
            || form.elements.install_has_dsp?.checked
            || form.elements.install_is_3way?.checked
            || form.elements.install_has_camera_360?.checked
            || form.elements.install_has_dashcam?.checked
            || form.elements.install_has_ambient_light?.checked
            || (form.elements.install_damping_scope?.value || 'none') !== 'none'
            || (form.elements.install_area_m2?.value || '').trim() !== ''
            || (form.elements.install_interior_design?.value || 'none') !== 'none';
    }

    function refresh(event) {
        if (event && !fields.includes(event.target.name)) return;
        const visible = supportedTypes.includes(form.elements.custom_type.value);
        panel.hidden = panel.disabled = !visible;
        if (tierWrap && form.elements.install_supplies_own) {
            const own = form.elements.install_supplies_own.value === '1';
            tierWrap.hidden = own;
            form.elements.install_component_tier.disabled = own;
        }
        if (pending) pending.abort();
        pending = null;
        button.disabled = false;
        result.textContent = '';
        token.value = '';

        clearTimeout(debounceTimer);
        if (visible && hasAnySelection()) {
            debounceTimer = setTimeout(() => runEstimate(), 350);
        }
    }

    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    window.addEventListener('pageshow', event => {
        if (event.persisted) refresh();
    });
    refresh();

    document.getElementById('read-install-spec').addEventListener('click', () => {
        const description = form.elements.description.value.toLowerCase();
        let filled = 0;

        if (/\b(bawa sendiri|sudah punya|milik sendiri|punya sendiri)\b/.test(description)) {
            form.elements.install_supplies_own.value = '1';
            filled++;
        }

        if (/\b(speaker|coaxial|component|tweeter|pintu)\b/.test(description)) {
            form.elements.install_speaker_pairs.value = /\b(4 pintu|depan belakang|2 pasang)\b/.test(description) ? '2' : '1';
            filled++;
        }

        if (/\b(subwoofer|sub|bass)\b/.test(description)) {
            form.elements.install_subwoofer_count.value = /\b(2|dual|dobel)\b/.test(description) ? '2' : '1';
            filled++;
        }

        const checks = [
            ['install_has_amplifier', /\b(amplifier|power|monoblock|ampli)\b/],
            ['install_has_head_unit', /\b(head unit|headunit|android|double din|carplay)\b/],
            ['install_has_dsp', /\b(dsp|processor|tuning)\b/],
        ];
        for (const [name, pattern] of checks) {
            if (pattern.test(description)) {
                form.elements[name].checked = true;
                filled++;
            }
        }

        if (/\b(kosmetik|bagasi|akrilik|led)\b/.test(description)) {
            form.elements.install_interior_design.value = 'cosmetic_trunk';
            filled++;
        } else if (/\b(door pod|panel pintu)\b/.test(description)) {
            form.elements.install_interior_design.value = 'door_pod';
            filled++;
        } else if (/\b(pilar|pillar)\b/.test(description)) {
            form.elements.install_interior_design.value = 'pilar_tweeter';
            filled++;
        }

        const areaMatch = description.match(/(\d+(?:[.,]\d+)?)\s*m(?:2|²)/);
        if (areaMatch) {
            form.elements.install_area_m2.value = areaMatch[1].replace(',', '.');
            filled++;
        }

        if (/\b(full kabin|seluruh kabin|bagasi)\b/.test(description) && /\b(peredam|soundproof|damping)\b/.test(description)) {
            form.elements.install_damping_scope.value = 'full_cabin';
            filled++;
        } else if (/\b(4 pintu)\b/.test(description) && /\b(peredam|soundproof|damping)\b/.test(description)) {
            form.elements.install_damping_scope.value = '4_doors';
            filled++;
        } else if (/\b(peredam|soundproof|damping)\b/.test(description)) {
            form.elements.install_damping_scope.value = '2_doors';
            filled++;
        }

        refresh();
        document.getElementById('read-install-feedback').textContent = filled
            ? 'Spesifikasi pemasangan terisi dari deskripsi. Periksa kembali sebelum menghitung estimasi.'
            : 'Pilih komponen pemasangan secara manual atau lengkapi detail pada deskripsi.';
    });

    async function runEstimate() {
        for (const field of panel.querySelectorAll('input:not(:disabled), select:not(:disabled)')) {
            if (!field.reportValidity()) return;
        }

        const payload = {};
        for (const key of fields) {
            const field = form.elements[key];
            if (!field || field.disabled) continue;
            if (field.type === 'checkbox') {
                payload[key] = field.checked ? '1' : '0';
            } else {
                payload[key] = field.value;
            }
        }

        const request = new AbortController();
        pending = request;
        token.value = '';
        button.disabled = true;
        result.textContent = 'Menghitung estimasi pemasangan…';

        try {
            const response = await fetch(panel.dataset.url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': form.elements._token.value,
                },
                body: JSON.stringify(payload),
                signal: request.signal,
            });

            if (!response.ok) {
                if (response.status === 422) {
                    const error = await response.json();
                    throw new Error(Object.values(error.errors).flat().join(' '));
                }
                throw new Error('Estimasi pemasangan belum tersedia. Anda tetap dapat mengirim permintaan ke bengkel.');
            }

            const data = await response.json();
            if (pending !== request) return;
            result.innerHTML = data.html;
            token.value = data.token;
            window.dispatchEvent(new CustomEvent('cartune:estimate-updated', { detail: data.estimate }));
        } catch (error) {
            if (error.name === 'AbortError') return;
            result.textContent = error.message;
        } finally {
            if (pending === request) {
                pending = null;
                button.disabled = false;
            }
        }
    }

    button.addEventListener('click', () => {
        clearTimeout(debounceTimer);
        runEstimate();
    });
})();
