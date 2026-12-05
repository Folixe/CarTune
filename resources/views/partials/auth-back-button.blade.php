<style>
    .auth-back-button {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        min-height: 44px;
        margin-bottom: 1rem;
        color: #41413c;
        font-size: .875rem;
        font-weight: 600;
        text-decoration: none;
        background: transparent;
        border: 0;
        padding: 0;
        cursor: pointer;
    }
    .auth-back-button:not(:disabled):hover { color: #141414; text-decoration: underline; }
    .auth-back-button:focus-visible { outline: 2px solid #445900; outline-offset: 3px; }
    .auth-back-button:disabled { opacity: .55; cursor: default; }
</style>
<button type="button" id="auth-back-button" class="auth-back-button" disabled>
    Kembali
    <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none">
        <path d="m6 3.5 4.5 4.5L6 12.5" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>
<script>
    (() => {
        const button = document.getElementById('auth-back-button');
        const updateButton = () => {
            button.disabled = window.history.length < 2;
        };

        updateButton();
        window.addEventListener('pageshow', updateButton);
        button.addEventListener('click', () => window.history.back());
    })();
</script>
