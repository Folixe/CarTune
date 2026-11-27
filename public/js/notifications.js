/**
 * CarTune SCA - Centralized Notification & Modal System
 * Provides:
 *  - window.showToast(message, type, duration)
 *  - window.showConfirm(options)
 *  - window.showAlert(message, title, type)
 *  - Global declarative [data-confirm] interceptor for forms and buttons
 *  - Native alert() / prompt() / confirm() overrides
 */

(function () {
    'use strict';

    // Utility: HTML Escaping
    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    // Icons as SVG strings
    const ICONS = {
        logout: `
            <svg class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 4H5v16h5m4-12 4 4-4 4m-6-4h10" />
            </svg>
        `,
        success: `
            <svg class="h-5 w-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        `,
        error: `
            <svg class="h-5 w-5 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        `,
        warning: `
            <svg class="h-5 w-5 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        `,
        info: `
            <svg class="h-5 w-5 text-sky-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        `,
        danger: `
            <svg class="h-5 w-5 text-rose-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
        `
    };

    const THEME_CLASSES = {
        logout: {
            border: 'border-[#D2FF28]/30',
            bgBadge: 'bg-[#D2FF28]/10',
            textTitle: 'text-[#D2FF28]',
            btnBg: 'bg-[#D2FF28] hover:bg-[#C4F01E] text-[#111111] font-bold focus-visible:ring-2 focus-visible:ring-[#D2FF28] focus-visible:ring-offset-2 focus-visible:ring-offset-zinc-900'
        },
        success: {
            border: 'border-emerald-500/30',
            bgBadge: 'bg-emerald-500/15',
            textTitle: 'text-emerald-400',
            btnBg: 'bg-emerald-500 hover:bg-emerald-400 text-zinc-950 font-bold'
        },
        error: {
            border: 'border-rose-500/30',
            bgBadge: 'bg-rose-500/15',
            textTitle: 'text-rose-400',
            btnBg: 'bg-rose-600 hover:bg-rose-500 text-white font-bold'
        },
        danger: {
            border: 'border-rose-500/30',
            bgBadge: 'bg-rose-500/15',
            textTitle: 'text-rose-400',
            btnBg: 'bg-rose-600 hover:bg-rose-500 text-white font-bold'
        },
        warning: {
            border: 'border-amber-500/30',
            bgBadge: 'bg-amber-500/15',
            textTitle: 'text-amber-400',
            btnBg: 'bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold'
        },
        info: {
            border: 'border-sky-500/30',
            bgBadge: 'bg-sky-500/15',
            textTitle: 'text-sky-400',
            btnBg: 'bg-sky-500 hover:bg-sky-400 text-zinc-950 font-bold'
        }
    };

    /* -------------------------------------------------------------
     * 1. TOAST NOTIFICATIONS
     * ------------------------------------------------------------- */
    function ensureToastContainer() {
        let container = document.getElementById('cartune-toast-container');
        if (!container) {
            container = document.createElement('div');
            container.id = 'cartune-toast-container';
            container.className = 'fixed top-5 right-5 z-[9999] flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0';
            document.body.appendChild(container);
        }
        return container;
    }

    window.showToast = function (message, type = 'info', duration = 5000) {
        if (!message) return;
        const normalizedType = ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';
        const container = ensureToastContainer();
        const theme = THEME_CLASSES[normalizedType] || THEME_CLASSES.info;
        const iconSvg = ICONS[normalizedType] || ICONS.info;

        const toast = document.createElement('div');
        toast.className = `cartune-toast pointer-events-auto flex items-start gap-3 rounded-xl border ${theme.border} p-3.5 sm:p-4 shadow-2xl backdrop-blur-md bg-zinc-900/95 transition-all duration-300 ease-out transform translate-x-full opacity-0 max-w-sm w-full text-left relative overflow-hidden`;

        toast.innerHTML = `
            <div class="p-1 rounded-lg ${theme.bgBadge} shrink-0 mt-0.5">
                ${iconSvg}
            </div>
            <div class="flex-1 min-w-0 pr-2">
                <div class="text-xs sm:text-sm text-zinc-200 leading-snug break-words">${escapeHtml(message)}</div>
            </div>
            <button type="button" class="cartune-toast-close p-1 rounded-md text-zinc-400 hover:text-zinc-100 hover:bg-white/5 transition shrink-0 focus:outline-none" aria-label="Tutup Notifikasi">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        `;

        container.appendChild(toast);

        // Animate entrance
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
                toast.classList.add('translate-x-0', 'opacity-100');
            });
        });

        let timer = null;
        let remaining = duration;
        let startTime = Date.now();

        function startDismissTimer() {
            if (duration <= 0) return;
            startTime = Date.now();
            timer = setTimeout(dismiss, remaining);
        }

        function pauseDismissTimer() {
            if (!timer) return;
            clearTimeout(timer);
            remaining -= Date.now() - startTime;
            if (remaining < 500) remaining = 500;
        }

        function dismiss() {
            if (timer) clearTimeout(timer);
            toast.classList.remove('translate-x-0', 'opacity-100');
            toast.classList.add('translate-x-full', 'opacity-0');
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 300);
        }

        toast.addEventListener('mouseenter', pauseDismissTimer);
        toast.addEventListener('mouseleave', startDismissTimer);

        const closeBtn = toast.querySelector('.cartune-toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', dismiss);
        }

        startDismissTimer();
        return toast;
    };

    /* -------------------------------------------------------------
     * 2. CONFIRMATION MODAL
     * ------------------------------------------------------------- */
    let confirmResolver = null;
    let confirmCallback = null;

    window.showConfirm = function (options = {}) {
        const title = options.title || 'Konfirmasi Tindakan';
        const message = options.message || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
        const confirmText = options.confirmText || 'Ya, Lanjutkan';
        const cancelText = options.cancelText || 'Batal';
        const type = options.type || 'danger';
        confirmCallback = typeof options.onConfirm === 'function' ? options.onConfirm : null;

        const modal = document.getElementById('cartune-confirm-modal');
        const card = document.getElementById('cartune-confirm-card');
        const titleEl = document.getElementById('cartune-confirm-title');
        const messageEl = document.getElementById('cartune-confirm-message');
        const errorEl = document.getElementById('cartune-confirm-error');
        const iconWrapper = document.getElementById('cartune-confirm-icon-wrapper');
        const confirmBtn = document.getElementById('cartune-confirm-btn');
        const confirmBtnText = document.getElementById('cartune-confirm-btn-text');
        const spinner = document.getElementById('cartune-confirm-spinner');
        const cancelBtn = document.getElementById('cartune-confirm-cancel');

        if (!modal || !confirmBtn) {
            console.error('CarTune Confirm Modal elements not found in DOM.');
            return Promise.resolve(false);
        }

        // Apply Texts & Types
        titleEl.innerText = title;
        messageEl.innerText = message;
        confirmBtnText.innerText = confirmText;
        cancelBtn.innerText = cancelText;

        if (errorEl) {
            errorEl.classList.add('hidden');
            errorEl.innerText = '';
        }

        // Apply theme styling
        const theme = THEME_CLASSES[type] || THEME_CLASSES.danger;
        const iconSvg = ICONS[type] || ICONS.danger;

        if (iconWrapper) {
            iconWrapper.className = `flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl ${theme.bgBadge} ${theme.textTitle} border ${theme.border}`;
            iconWrapper.innerHTML = iconSvg;
        }

        // Reset button classes
        confirmBtn.className = `flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-xs sm:text-sm shadow-lg transition focus:outline-none ${theme.btnBg}`;
        confirmBtn.disabled = false;
        cancelBtn.disabled = false;
        if (spinner) spinner.classList.add('hidden');

        // Show Modal
        modal.classList.remove('hidden', 'pointer-events-none', 'opacity-0');
        modal.classList.add('flex', 'opacity-100');
        if (card) {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        }
        document.body.classList.add('overflow-hidden');

        // Focus confirm button for keyboard access
        setTimeout(() => confirmBtn.focus(), 50);

        return new Promise((resolve) => {
            confirmResolver = resolve;
        });
    };

    function closeConfirmModal(result = false) {
        const modal = document.getElementById('cartune-confirm-modal');
        const card = document.getElementById('cartune-confirm-card');
        if (!modal) return;

        if (card) {
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
        }
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');

        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');

            if (confirmResolver) {
                const res = confirmResolver;
                confirmResolver = null;
                res(result);
            }
        }, 150);
    }

    function initConfirmModalEvents() {
        const modal = document.getElementById('cartune-confirm-modal');
        const confirmBtn = document.getElementById('cartune-confirm-btn');
        const cancelBtn = document.getElementById('cartune-confirm-cancel');
        const spinner = document.getElementById('cartune-confirm-spinner');
        const errorEl = document.getElementById('cartune-confirm-error');

        if (!modal || !confirmBtn) return;

        // Cancel Button
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => closeConfirmModal(false));
        }

        // Backdrop click to cancel
        modal.addEventListener('click', (e) => {
            if (e.target === modal && !confirmBtn.disabled) {
                closeConfirmModal(false);
            }
        });

        // ESC key to cancel
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden') && !confirmBtn.disabled) {
                closeConfirmModal(false);
            }
        });

        // Confirm Button click
        confirmBtn.addEventListener('click', () => {
            if (confirmBtn.disabled) return;

            const modalHelper = {
                setLoading: function (loading = true) {
                    confirmBtn.disabled = loading;
                    if (cancelBtn) cancelBtn.disabled = loading;
                    if (spinner) {
                        if (loading) spinner.classList.remove('hidden');
                        else spinner.classList.add('hidden');
                    }
                    if (loading) {
                        confirmBtn.classList.add('opacity-75', 'cursor-not-allowed');
                    } else {
                        confirmBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                    }
                },
                setError: function (msg) {
                    if (errorEl) {
                        errorEl.innerText = msg;
                        errorEl.classList.remove('hidden');
                    }
                    modalHelper.setLoading(false);
                },
                closeModal: function () {
                    closeConfirmModal(true);
                }
            };

            if (confirmCallback) {
                confirmCallback(modalHelper);
            } else {
                modalHelper.setLoading(true);
                closeConfirmModal(true);
            }
        });
    }

    /* -------------------------------------------------------------
     * 3. ALERT MODAL
     * ------------------------------------------------------------- */
    let alertResolver = null;

    window.showAlert = function (messageOrOptions, title = 'Pemberitahuan', type = 'info') {
        let msg = '';
        let btnText = 'Saya Mengerti';

        if (typeof messageOrOptions === 'object' && messageOrOptions !== null) {
            msg = messageOrOptions.message || '';
            title = messageOrOptions.title || title;
            type = messageOrOptions.type || type;
            btnText = messageOrOptions.buttonText || btnText;
        } else {
            msg = String(messageOrOptions || '');
        }

        const modal = document.getElementById('cartune-alert-modal');
        const card = document.getElementById('cartune-alert-card');
        const titleEl = document.getElementById('cartune-alert-title');
        const messageEl = document.getElementById('cartune-alert-message');
        const iconWrapper = document.getElementById('cartune-alert-icon-wrapper');
        const okBtn = document.getElementById('cartune-alert-btn');

        if (!modal || !okBtn) {
            console.error('CarTune Alert Modal elements not found in DOM.');
            return Promise.resolve();
        }

        titleEl.innerText = title;
        messageEl.innerText = msg;
        okBtn.innerText = btnText;

        const normalizedType = ['success', 'error', 'warning', 'info'].includes(type) ? type : 'info';
        const theme = THEME_CLASSES[normalizedType] || THEME_CLASSES.info;
        const iconSvg = ICONS[normalizedType] || ICONS.info;

        if (iconWrapper) {
            iconWrapper.className = `flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl ${theme.bgBadge} ${theme.textTitle} border ${theme.border}`;
            iconWrapper.innerHTML = iconSvg;
        }

        modal.classList.remove('hidden', 'pointer-events-none', 'opacity-0');
        modal.classList.add('flex', 'opacity-100');
        if (card) {
            card.classList.remove('scale-95', 'opacity-0');
            card.classList.add('scale-100', 'opacity-100');
        }
        document.body.classList.add('overflow-hidden');

        setTimeout(() => okBtn.focus(), 50);

        return new Promise((resolve) => {
            alertResolver = resolve;
        });
    };

    function closeAlertModal() {
        const modal = document.getElementById('cartune-alert-modal');
        const card = document.getElementById('cartune-alert-card');
        if (!modal) return;

        if (card) {
            card.classList.remove('scale-100', 'opacity-100');
            card.classList.add('scale-95', 'opacity-0');
        }
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');

        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden', 'pointer-events-none');
            document.body.classList.remove('overflow-hidden');

            if (alertResolver) {
                const res = alertResolver;
                alertResolver = null;
                res();
            }
        }, 150);
    }

    function initAlertModalEvents() {
        const modal = document.getElementById('cartune-alert-modal');
        const okBtn = document.getElementById('cartune-alert-btn');
        if (!modal || !okBtn) return;

        okBtn.addEventListener('click', closeAlertModal);

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeAlertModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeAlertModal();
            }
        });
    }

    /* -------------------------------------------------------------
     * 4. DECLARATIVE DATA-CONFIRM INTERCEPTORS
     * ------------------------------------------------------------- */
    function initDeclarativeConfirm() {
        // Intercept form submissions
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || !form.hasAttribute('data-confirm')) return;

            if (form.dataset.confirmed === 'true') {
                delete form.dataset.confirmed;
                return;
            }

            e.preventDefault();

            const message = form.getAttribute('data-confirm') || 'Apakah Anda yakin ingin melanjutkan tindakan ini?';
            const title = form.getAttribute('data-confirm-title') || 'Konfirmasi Tindakan';
            const confirmBtn = form.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
            const cancelBtn = form.getAttribute('data-confirm-cancel') || 'Batal';
            const type = form.getAttribute('data-confirm-type') || 'danger';

            window.showConfirm({
                title: title,
                message: message,
                confirmText: confirmBtn,
                cancelText: cancelBtn,
                type: type,
                onConfirm: function ({ setLoading }) {
                    setLoading(true);
                    form.dataset.confirmed = 'true';
                    form.submit();
                }
            });
        }, true);

        // Intercept button/link clicks
        document.addEventListener('click', function (e) {
            const trigger = e.target.closest('[data-confirm]:not(form)');
            if (!trigger) return;

            if (trigger.dataset.confirmed === 'true') {
                delete trigger.dataset.confirmed;
                return;
            }

            e.preventDefault();

            const message = trigger.getAttribute('data-confirm') || 'Apakah Anda yakin?';
            const title = trigger.getAttribute('data-confirm-title') || 'Konfirmasi';
            const confirmBtn = trigger.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';
            const cancelBtn = trigger.getAttribute('data-confirm-cancel') || 'Batal';
            const type = trigger.getAttribute('data-confirm-type') || 'danger';

            window.showConfirm({
                title: title,
                message: message,
                confirmText: confirmBtn,
                cancelText: cancelBtn,
                type: type,
                onConfirm: function ({ setLoading }) {
                    setLoading(true);
                    trigger.dataset.confirmed = 'true';
                    if (trigger.tagName === 'A' && trigger.href) {
                        window.location.href = trigger.href;
                    } else if (trigger.type === 'submit' && trigger.form) {
                        trigger.form.dataset.confirmed = 'true';
                        trigger.form.submit();
                    } else {
                        trigger.click();
                    }
                }
            });
        }, true);
    }

    /* -------------------------------------------------------------
     * 5. NATIVE BROWSER POPUP OVERRIDES (SAFETY NET)
     * ------------------------------------------------------------- */
    window.alert = function (message) {
        window.showAlert(message, 'Pemberitahuan', 'info');
    };

    window.prompt = function (message) {
        console.warn('CarTune SCA: window.prompt() dinonaktifkan.');
        return null;
    };

    window.confirm = function (message) {
        console.warn('CarTune SCA: window.confirm() sinkronus dinonaktifkan. Gunakan window.showConfirm().');
        window.showConfirm({
            title: 'Konfirmasi Tindakan',
            message: message,
            confirmText: 'Ya, Lanjutkan',
            cancelText: 'Batal',
            type: 'warning'
        });
        return false;
    };

    // Initialize DOM event listeners
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            initConfirmModalEvents();
            initAlertModalEvents();
            initDeclarativeConfirm();
        });
    } else {
        initConfirmModalEvents();
        initAlertModalEvents();
        initDeclarativeConfirm();
    }
})();

