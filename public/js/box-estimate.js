(() => {
    const form = document.getElementById('custom-request-form');
    const panel = document.getElementById('box-estimator');
    const dimensions = document.getElementById('box-dimensions');
    const button = document.getElementById('check-box-price');
    const result = document.getElementById('box-price-result');
    const token = form.elements.estimate_token;
    const fields = ['custom_type', 'vehicle_brand', 'vehicle_model', 'vehicle_year', 'description',
        'box_scope', 'box_size', 'box_design', 'box_finish', 'box_width', 'box_height', 'box_depth'];
    let pending = null;

    function refresh(event) {
        if (event && !fields.includes(event.target.name)) return;
        const visible = form.elements.custom_type.value === 'boks_subwoofer';
        panel.hidden = panel.disabled = !visible;
        dimensions.hidden = dimensions.disabled = form.elements.box_scope.value !== 'custom';
        if (pending) pending.abort();
        pending = null;
        button.disabled = false;
        result.textContent = '';
        token.value = '';
    }

    form.addEventListener('input', refresh);
    form.addEventListener('change', refresh);
    window.addEventListener('pageshow', event => {
        if (event.persisted) refresh();
    });
    refresh();

    document.getElementById('read-box-spec').addEventListener('click', () => {
        const description = form.elements.description.value.toLowerCase();
        const sizes = [...description.matchAll(/\b(\d{1,2})\s*(?:inci\b|inches\b|inch\b|["″])/g)]
            .map(match => Number(match[1])).filter(size => size >= 6 && size <= 24);
        const choices = {
            box_size: [...new Set(sizes)],
            box_design: Object.entries({sealed: /\b(sealed|tertutup)\b/, ported: /\bported\b/})
                .filter(([, expression]) => expression.test(description)).map(([value]) => value),
            box_finish: Object.entries({karpet: /\bkarpet\b/, vinil: /\b(vinil|vinyl|kulit sintetis)\b/,
                polos: /\b(polos|tanpa lapisan)\b/}).filter(([, expression]) => expression.test(description)).map(([value]) => value)
        };
        // Leave ambiguous or negated preferences for the customer to specify.
        if (/\b(tidak|bukan|jangan|tanpa karpet|tanpa vinil)\b/.test(description)) {
            choices.box_design = [];
            choices.box_finish = [];
        }
        let filled = 0;
        for (const [field, values] of Object.entries(choices)) {
            if (values.length === 1) {
                form.elements[field].value = values[0];
                filled++;
            }
        }
        refresh();
        document.getElementById('read-box-feedback').textContent = filled
            ? 'Periksa pilihan yang terisi sebelum menghitung estimasi.'
            : 'Isi diameter, desain, dan finishing secara manual atau tambahkan detail pada deskripsi.';
    });

    button.addEventListener('click', async () => {
        if (!form.elements.vehicle_model.reportValidity()) return;
        for (const field of panel.querySelectorAll('input:not(:disabled), select:not(:disabled)')) {
            if (!field.reportValidity()) return;
        }
        const sizeFields = [...dimensions.querySelectorAll('input')];
        if (!dimensions.disabled && sizeFields.some(f => f.value) && sizeFields.some(f => !f.value)) {
            result.textContent = 'Lengkapi lebar, tinggi dan kedalaman, atau kosongkan ketiganya.';
            sizeFields.find(f => !f.value).focus();
            return;
        }

        const payload = {};
        for (const key of fields) {
            const field = form.elements[key];
            if (field.matches?.(':disabled')) continue;
            payload[key] = field.value;
        }
        const request = new AbortController();
        pending = request;
        token.value = '';
        button.disabled = true;
        result.textContent = 'Menghitung estimasi…';
        try {
            const response = await fetch(panel.dataset.url, {
                method: 'POST',
                headers: {'Content-Type': 'application/json', Accept: 'application/json',
                    'X-CSRF-TOKEN': form.elements._token.value},
                body: JSON.stringify(payload),
                signal: request.signal
            });
            if (!response.ok) {
                if (response.status === 422) {
                    const error = await response.json();
                    throw new Error(Object.values(error.errors).flat().join(' '));
                }
                throw new Error('Estimasi belum tersedia. Anda tetap dapat mengirim permintaan ke bengkel.');
            }
            const data = await response.json();
            if (pending !== request) return;
            result.innerHTML = data.html;
            token.value = data.token;
            window.dispatchEvent(new CustomEvent('cartune:estimate-updated', { detail: data.estimate }));
        } catch (error) {
            if (pending === request) result.textContent = error instanceof TypeError
                ? 'Koneksi terputus. Coba lagi atau kirim permintaan untuk ditinjau teknisi.' : error.message;
        } finally {
            if (pending === request) {
                button.disabled = false;
                pending = null;
            }
        }
    });
})();
