<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    /* Warm off-white surface, matching the Layanan catalog */
    #customer-main-content, main:has(.inv-page) { background-color: #F7F7F2 !important; color: #141414 !important; }
    #customer-main-content > footer { background-color: #F7F7F2 !important; border-top-color: #E6E6DF !important; color: #70706A !important; }

    .inv-page { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif; color: #141414; min-width: 0; }
    .inv-page *, .inv-page *::before, .inv-page *::after { box-sizing: border-box; }
    .inv-page a { text-decoration: none; }
    .inv-page a:focus-visible, .inv-page button:focus-visible, .inv-page input:focus-visible, .inv-page select:focus-visible, .inv-page textarea:focus-visible { outline: 2px solid #738C14; outline-offset: 2px; }

    /* Header */
    .inv-header { display: flex; flex-direction: column; gap: 1rem; margin-bottom: 1.25rem; }
    @media (min-width: 768px) { .inv-header { flex-direction: row; align-items: flex-end; justify-content: space-between; } }
    .inv-eyebrow { display: inline-flex; align-items: center; gap: .4rem; background: #EEF2DE; color: #556614; font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; padding: .3rem .7rem; border-radius: 9999px; }
    .inv-eyebrow::before { content: ''; width: 6px; height: 6px; border-radius: 9999px; background: #9BC012; }
    .inv-title { margin: .6rem 0 0; font-size: clamp(1.6rem, 3vw, 2.1rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; color: #141414; }
    .inv-subtitle { margin: .4rem 0 0; font-size: 13px; color: #6E7368; line-height: 1.6; max-width: 640px; }
    .inv-breadcrumb { font-size: 11.5px; font-weight: 600; color: #657A16; }
    .inv-breadcrumb:hover { color: #141414; }

    /* Buttons */
    .inv-btn { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; border: none; cursor: pointer; font-family: inherit; font-weight: 800; font-size: 12px; border-radius: 9px; padding: .7rem 1.25rem; transition: background-color .15s ease, transform .1s ease, box-shadow .15s ease; white-space: nowrap; }
    .inv-btn:active { transform: scale(.98); }
    .inv-btn-lime { background: #D2FF28; color: #141414; }
    .inv-btn-lime:hover { background: #C4F018; box-shadow: 0 6px 18px -8px rgba(122, 150, 10, .6); }
    .inv-btn-dark { background: #141414; color: #D2FF28; }
    .inv-btn-dark:hover { background: #24261F; }
    .inv-btn-ghost { background: transparent; color: #4A4D44; border: 1px solid #DCDED2; }
    .inv-btn-ghost:hover { background: #ECEEE4; }
    .inv-btn-block { width: 100%; padding: .85rem 1rem; font-size: 13px; }
    .inv-btn-sm { padding: .5rem .8rem; font-size: 11px; border-radius: 8px; }
    .inv-count { display: inline-flex; min-width: 20px; height: 20px; padding: 0 6px; align-items: center; justify-content: center; border-radius: 9999px; background: #D2FF28; color: #141414; font-size: 10px; font-weight: 800; }
    .inv-link-danger { background: none; border: none; cursor: pointer; font-family: inherit; color: #B42318; font-size: 11px; font-weight: 700; padding: .35rem .2rem; }
    .inv-link-danger:hover { text-decoration: underline; }

    /* Pickup steps */
    .inv-steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .5rem; margin-bottom: 1.25rem; }
    @media (min-width: 768px) { .inv-steps { gap: .6rem; } }
    .inv-step { display: flex; flex-direction: column; align-items: center; text-align: center; gap: .4rem; background: #FFFFFF; border: 1px solid #E8E8E2; border-radius: 12px; padding: .65rem .4rem; }
    @media (min-width: 640px) { .inv-step { flex-direction: row; text-align: left; gap: .7rem; padding: .7rem .85rem; } }
    .inv-step-num { flex-shrink: 0; width: 28px; height: 28px; border-radius: 8px; background: #141414; color: #D2FF28; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 800; }
    .inv-step strong { display: block; font-size: 12px; color: #141414; line-height: 1.25; }
    .inv-step div > span { display: none; font-size: 11px; color: #74746E; margin-top: .05rem; }
    @media (min-width: 640px) { .inv-step div > span { display: block; } }

    /* Forms */
    .inv-panel { background: #FFFFFF; border: 1px solid #E8E8E2; border-radius: 16px; padding: 1rem; }
    @media (min-width: 640px) { .inv-panel { padding: 1.25rem 1.35rem; } }
    .inv-filter { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; margin-bottom: 1.5rem; }
    .inv-input, .inv-select, .inv-textarea { width: 100%; font-family: inherit; background: #F3F4EC; border: 1px solid #E2E4D8; border-radius: 9px; padding: .65rem .9rem; font-size: 12.5px; font-weight: 500; color: #141414; outline: none; transition: border-color .15s ease, background-color .15s ease; }
    .inv-input:focus, .inv-select:focus, .inv-textarea:focus { background: #FFFFFF; border-color: #9BC012; }
    .inv-input::placeholder, .inv-textarea::placeholder { color: #9A9D92; }
    .inv-filter .inv-input { flex: 1 1 260px; }
    .inv-filter .inv-select { flex: 1 1 150px; width: auto; }
    @media (min-width: 768px) { .inv-filter .inv-select { flex: 0 1 190px; } }
    .inv-check { display: inline-flex; align-items: center; gap: .45rem; font-size: 12px; font-weight: 600; color: #4A4D44; cursor: pointer; padding: .3rem .2rem; }
    .inv-check input { width: 16px; height: 16px; accent-color: #8DB00C; }
    .inv-label { display: block; font-size: 11.5px; font-weight: 700; color: #4A4D44; margin-bottom: .35rem; }
    .inv-error { margin-top: .35rem; font-size: 11.5px; font-weight: 600; color: #B42318; }
    .inv-alert { border-radius: 12px; padding: .85rem 1rem; font-size: 12px; line-height: 1.55; margin-bottom: 1rem; }
    .inv-alert-danger { background: #FDF0EE; border: 1px solid #F5C9C2; color: #9A2A1C; }
    .inv-alert-warn { background: #FBF6E4; border: 1px solid #EEDFAA; color: #7A5B07; }
    .inv-alert a { color: inherit; font-weight: 800; text-decoration: underline; }
    .inv-qty { width: 64px; text-align: center; padding-left: .4rem; padding-right: .4rem; }

    /* Product grid & cards */
    .inv-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 1.1rem; }
    .inv-card { background: #FFFFFF; border: 1px solid #E8E8E2; border-radius: 16px; padding: .8rem; display: flex; flex-direction: column; transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease; }
    .inv-card:hover { transform: translateY(-3px); border-color: #D7DBC6; box-shadow: 0 16px 32px -20px rgba(20, 20, 20, .35); }
    .inv-visual { position: relative; height: 170px; border-radius: 11px; overflow: hidden; background: radial-gradient(circle at 30% 20%, #2A2E22 0%, #141510 70%); display: flex; align-items: center; justify-content: center; }
    .inv-visual img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .inv-visual-empty { display: flex; flex-direction: column; align-items: center; gap: .45rem; color: #8E9384; font-size: 10.5px; font-weight: 600; }
    .inv-visual-empty svg { width: 34px; height: 34px; color: #D2FF28; opacity: .85; }
    .inv-stock-chip { position: absolute; top: .6rem; left: .6rem; font-size: 10px; font-weight: 800; padding: .28rem .6rem; border-radius: 9999px; background: #D2FF28; color: #141414; }
    .inv-stock-chip.is-low { background: #FFE9A8; color: #6B4E00; }
    .inv-stock-chip.is-out { background: #FDE2DE; color: #9A2A1C; }
    .inv-badge { display: inline-block; background: #EEF2DE; color: #556614; font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: .04em; padding: .25rem .6rem; border-radius: 9999px; }
    .inv-card-body { display: flex; flex-direction: column; flex: 1; padding: .8rem .2rem 0; }
    .inv-card-title { margin: .45rem 0 0; font-size: 14.5px; font-weight: 800; line-height: 1.3; color: #141414; }
    .inv-card-desc { margin: .35rem 0 0; font-size: 11.5px; color: #74746E; line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 3; line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    .inv-pickup { margin-top: .7rem; display: flex; align-items: flex-start; gap: .4rem; font-size: 11px; color: #5E6157; }
    .inv-pickup svg { width: 14px; height: 14px; flex-shrink: 0; color: #7A9612; margin-top: 1px; }
    .inv-pickup strong { color: #141414; font-weight: 700; }
    .inv-card-footer { margin-top: auto; padding-top: .85rem; }
    .inv-price-row { display: flex; align-items: flex-end; justify-content: space-between; gap: .5rem; padding-top: .75rem; border-top: 1px solid #F0F0EA; margin-top: .85rem; }
    .inv-price-label { font-size: 9.5px; color: #8A8A82; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; }
    .inv-price { font-size: 17px; font-weight: 800; color: #141414; letter-spacing: -.01em; }
    .inv-add { display: flex; gap: .45rem; margin-top: .7rem; }
    .inv-add .inv-btn { flex: 1; }

    /* Empty state & pagination */
    .inv-empty { background: #FFFFFF; border: 1px dashed #D6D8CC; border-radius: 16px; padding: 3.5rem 1.5rem; text-align: center; }
    .inv-empty h2 { margin: 0; font-size: 15px; font-weight: 800; color: #141414; }
    .inv-empty p { margin: .35rem 0 1.25rem; font-size: 12.5px; color: #70706A; }
    .inv-pagination { margin-top: 1.5rem; }

    /* Two-column layouts (cart, checkout) */
    .inv-layout { display: grid; grid-template-columns: 1fr; gap: 1.25rem; align-items: start; }
    @media (min-width: 1024px) { .inv-layout { grid-template-columns: minmax(0, 1fr) 340px; } }
    .inv-stack { display: flex; flex-direction: column; gap: 1.1rem; min-width: 0; }
    .inv-group-head { display: flex; align-items: center; gap: .7rem; padding-bottom: .85rem; border-bottom: 1px solid #F0F0EA; }
    .inv-group-icon { width: 36px; height: 36px; border-radius: 10px; background: #141414; color: #D2FF28; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .inv-group-icon svg { width: 18px; height: 18px; }
    .inv-group-head small { display: block; font-size: 10px; font-weight: 700; color: #8A8A82; text-transform: uppercase; letter-spacing: .06em; }
    .inv-group-head strong { display: block; font-size: 14px; font-weight: 800; color: #141414; }
    .inv-item { display: grid; grid-template-columns: 56px minmax(0, 1fr); gap: .85rem; padding: .95rem 0; border-bottom: 1px solid #F0F0EA; }
    .inv-item:last-child { border-bottom: none; padding-bottom: .2rem; }
    .inv-thumb { width: 56px; height: 56px; border-radius: 10px; overflow: hidden; background: #141510; display: flex; align-items: center; justify-content: center; color: #D2FF28; }
    .inv-thumb img { width: 100%; height: 100%; object-fit: cover; }
    .inv-thumb svg { width: 22px; height: 22px; opacity: .8; }
    .inv-item-name { font-size: 13px; font-weight: 800; color: #141414; line-height: 1.35; }
    .inv-item-meta { font-size: 11.5px; color: #74746E; margin-top: .15rem; }
    .inv-item-warn { margin-top: .35rem; font-size: 11px; font-weight: 700; color: #B42318; }
    .inv-item-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .6rem; margin-top: .65rem; }
    .inv-item-actions form { display: flex; align-items: center; gap: .4rem; margin: 0; }
    .inv-item-subtotal { font-size: 13.5px; font-weight: 800; color: #141414; }

    /* Dark summary card */
    .inv-summary { background: #141510; color: #F5F6F0; border-radius: 18px; padding: 1.35rem; position: relative; overflow: hidden; }
    @media (min-width: 1024px) { .inv-summary { position: sticky; top: 5.5rem; } }
    .inv-summary::after { content: ''; position: absolute; right: -60px; top: -60px; width: 160px; height: 160px; border-radius: 9999px; background: radial-gradient(circle, rgba(210, 255, 40, .18), transparent 70%); pointer-events: none; }
    .inv-summary h2 { margin: 0 0 1rem; font-size: 15px; font-weight: 800; color: #FFFFFF; }
    .inv-summary-row { display: flex; justify-content: space-between; gap: .75rem; font-size: 12px; color: #B8BCAE; padding: .3rem 0; }
    .inv-summary-row span:last-child { color: #F5F6F0; font-weight: 600; text-align: right; }
    .inv-summary-total { display: flex; justify-content: space-between; align-items: baseline; gap: .75rem; margin-top: .75rem; padding-top: .9rem; border-top: 1px solid rgba(255, 255, 255, .1); }
    .inv-summary-total span:first-child { font-size: 12px; font-weight: 700; color: #CDD0C2; }
    .inv-summary-total span:last-child { font-size: 22px; font-weight: 800; color: #D2FF28; letter-spacing: -.01em; }
    .inv-summary-note { margin: .9rem 0 1.1rem; font-size: 11px; line-height: 1.6; color: #A3A79A; }
    .inv-summary-note strong { color: #F5F6F0; }
    .inv-summary .inv-alert-warn { background: rgba(255, 233, 168, .12); border-color: rgba(255, 233, 168, .3); color: #FFE9A8; }

    /* Workshop choice cards (checkout) */
    .inv-choices { display: grid; grid-template-columns: 1fr; gap: .6rem; margin-top: .85rem; }
    @media (min-width: 640px) { .inv-choices { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .inv-choice { display: flex; gap: .7rem; align-items: flex-start; border: 1.5px solid #E2E4D8; border-radius: 12px; padding: .85rem; background: #FAFAF6; color: #141414; transition: border-color .15s ease, background-color .15s ease; }
    .inv-choice:hover { border-color: #B9CF5A; }
    .inv-choice.is-active { border-color: #9BC012; background: #F6FBE1; box-shadow: 0 0 0 3px rgba(210, 255, 40, .35); }
    .inv-radio { width: 18px; height: 18px; border-radius: 9999px; border: 2px solid #B5B8AB; flex-shrink: 0; margin-top: 1px; display: flex; align-items: center; justify-content: center; }
    .inv-choice.is-active .inv-radio { border-color: #7A9612; }
    .inv-choice.is-active .inv-radio::after { content: ''; width: 8px; height: 8px; border-radius: 9999px; background: #7A9612; }
    .inv-choice strong { display: block; font-size: 13px; font-weight: 800; }
    .inv-choice span { display: block; font-size: 11px; color: #74746E; margin-top: .15rem; line-height: 1.45; }
    .inv-detail { margin-top: .85rem; background: #F3F4EC; border-radius: 12px; padding: .85rem 1rem; display: grid; gap: .35rem; font-size: 12px; color: #4A4D44; }
    .inv-detail strong { color: #141414; }
    .inv-form-grid { display: grid; grid-template-columns: 1fr; gap: .9rem; }
    @media (min-width: 640px) { .inv-form-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .inv-section-title { margin: 0; font-size: 14px; font-weight: 800; color: #141414; }
    .inv-section-sub { margin: .2rem 0 0; font-size: 11.5px; color: #74746E; }
    .inv-summary-list { list-style: none; margin: 0; padding: 0; display: grid; gap: .55rem; }
    .inv-summary-list li { display: flex; justify-content: space-between; gap: .75rem; font-size: 12px; color: #CDD0C2; }
    .inv-summary-list li span:last-child { color: #F5F6F0; font-weight: 700; white-space: nowrap; }
    .inv-summary-list li.is-bad span:last-child { color: #FFB4A8; }

    /* Quantity stepper (− / +) */
    .inv-stepper { display: inline-flex; align-items: stretch; background: #F3F4EC; border: 1px solid #E2E4D8; border-radius: 9px; overflow: hidden; flex-shrink: 0; }
    .inv-stepper button { width: 32px; border: none; background: transparent; color: #141414; font-family: inherit; font-size: 16px; font-weight: 800; line-height: 1; cursor: pointer; transition: background-color .15s ease; }
    .inv-stepper button:hover:not(:disabled) { background: #D2FF28; }
    .inv-stepper button:disabled { color: #B9BCAF; cursor: not-allowed; }
    .inv-stepper input { width: 42px; border: none; background: #FFFFFF; text-align: center; font-family: inherit; font-size: 13px; font-weight: 800; color: #141414; padding: .45rem 0; outline: none; -moz-appearance: textfield; appearance: textfield; }
    .inv-stepper input::-webkit-outer-spin-button, .inv-stepper input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
    .inv-stepper:focus-within { border-color: #9BC012; }

    /* Stock indicator */
    .inv-stock { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-top: .7rem; font-size: 11px; color: #5E6157; }
    .inv-stock strong { color: #141414; font-weight: 800; }
    .inv-stock-dot { display: inline-block; width: 7px; height: 7px; border-radius: 9999px; background: #8DB00C; margin-right: .35rem; }
    .inv-stock.is-low .inv-stock-dot { background: #E0A500; }
    .inv-stock.is-out .inv-stock-dot { background: #D9381E; }
    .inv-stock.is-out, .inv-stock.is-out strong { color: #B42318; }
    .inv-qty-hint { font-size: 10.5px; color: #8A8A82; margin-top: .35rem; }
</style>

<script>
    // − / + buttons for quantity inputs; clamps to the input's min/max and
    // optionally submits the form (cart) after a short pause.
    (() => {
        if (window.__invStepperReady) { return; }
        window.__invStepperReady = true;

        const sync = (stepper) => {
            const input = stepper.querySelector('input');
            const value = Number(input.value) || 0;
            stepper.querySelector('[data-step="-1"]').disabled = value <= Number(input.min || 1);
            stepper.querySelector('[data-step="1"]').disabled = input.max !== '' && value >= Number(input.max);
        };

        document.addEventListener('click', (event) => {
            const button = event.target.closest('.inv-stepper [data-step]');
            if (! button) { return; }
            const stepper = button.closest('.inv-stepper');
            const input = stepper.querySelector('input');
            const min = Number(input.min || 1);
            const max = input.max !== '' ? Number(input.max) : Infinity;
            const next = Math.min(max, Math.max(min, (Number(input.value) || min) + Number(button.dataset.step)));
            input.value = next;
            sync(stepper);

            if (stepper.hasAttribute('data-autosubmit')) {
                clearTimeout(stepper.__timer);
                stepper.__timer = setTimeout(() => stepper.closest('form').requestSubmit(), 600);
            }
        });

        document.addEventListener('input', (event) => {
            const stepper = event.target.closest('.inv-stepper');
            if (stepper) { sync(stepper); }
        });

        document.addEventListener('change', (event) => {
            const stepper = event.target.closest('.inv-stepper[data-autosubmit]');
            if (stepper && event.target.checkValidity()) { stepper.closest('form').requestSubmit(); }
        });

        document.addEventListener('DOMContentLoaded', () => document.querySelectorAll('.inv-stepper').forEach(sync));
    })();
</script>
