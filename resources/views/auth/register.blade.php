<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create your account — {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}</title>
    <meta name="description" content="Daftar akun pelanggan {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}">
    @include('partials.assets')
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body.reg-page {
            margin: 0;
            min-height: 100vh;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #F7F7F2;
            color: #141414;
            -webkit-font-smoothing: antialiased;
        }
        .reg-split {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: 100%;
        }
        @media (min-width: 1024px) {
            .reg-split {
                flex-direction: row;
            }
        }

        /* Left Visual Panel */
        .reg-left {
            position: relative;
            background-color: #111111;
            overflow: hidden;
            padding: 2.25rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            min-height: 240px;
        }
        @media (min-width: 640px) {
            .reg-left {
                padding: 2.75rem 2.75rem;
                min-height: 280px;
            }
        }
        @media (min-width: 1024px) {
            .reg-left {
                width: 39%;
                min-height: 100vh;
                padding: 2.65rem 2.85rem;
                flex-shrink: 0;
            }
        }

        .reg-pattern-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .reg-left-vignette {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 25% 25%, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.55) 100%),
                linear-gradient(180deg, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.1) 40%, rgba(0, 0, 0, 0.35) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .reg-left-content {
            position: relative;
            z-index: 2;
        }

        .reg-brand {
            display: inline-block;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: #D4FF2A;
            text-decoration: none;
            text-transform: uppercase;
            line-height: 1;
        }

        .reg-hero-title {
            margin-top: 2.25rem;
            font-size: 2.15rem;
            font-weight: 700;
            line-height: 1.14;
            letter-spacing: -0.025em;
            color: #FFFFFF;
            max-width: 10ch;
        }
        @media (min-width: 1024px) {
            .reg-hero-title {
                margin-top: 3.6rem;
                font-size: 2.65rem;
            }
        }

        /* Right Form Panel */
        .reg-right {
            flex: 1;
            background-color: #F7F7F2;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 1.5rem 1.75rem;
        }
        @media (min-width: 640px) {
            .reg-right {
                padding: 3.25rem 3rem 2rem;
            }
        }
        @media (min-width: 1024px) {
            .reg-right {
                padding: 4.75rem 5.5rem 2.25rem;
            }
        }

        .reg-form-container {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }
        @media (min-width: 1024px) {
            .reg-form-container {
                margin-left: 2.5rem;
                margin-right: auto;
            }
        }

        .reg-heading {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111111;
            letter-spacing: -0.025em;
            margin: 0;
            line-height: 1.2;
        }

        .reg-subheading {
            margin: 0.45rem 0 0;
            font-size: 0.8125rem;
            color: #767672;
            line-height: 1.45;
        }

        .reg-form {
            margin-top: 1.85rem;
        }

        .reg-field {
            margin-bottom: 1.25rem;
        }

        .reg-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #1C1C1A;
            margin-bottom: 0.45rem;
            letter-spacing: -0.005em;
        }

        .reg-input-wrap {
            position: relative;
        }

        .reg-input {
            width: 100%;
            background-color: #FFFFFF;
            border: 1px solid #E5E5DF;
            border-radius: 0.55rem;
            padding: 0.78rem 0.95rem;
            font-size: 0.8125rem;
            color: #141414;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .reg-input::placeholder {
            color: #9A9A94;
        }
        .reg-input:focus {
            border-color: #141414;
            box-shadow: 0 0 0 2px rgba(212, 255, 42, 0.35);
        }
        .reg-input.is-invalid {
            border-color: #E11D48;
        }

        .reg-eye-btn {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            padding: 0.25rem;
            color: #8E8E88;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.15s ease;
        }
        .reg-eye-btn:hover {
            color: #141414;
        }

        .reg-error-text {
            margin-top: 0.35rem;
            font-size: 0.72rem;
            color: #E11D48;
            font-weight: 500;
        }

        /* Checkbox Row */
        .reg-terms-row {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            margin-top: 1.35rem;
            margin-bottom: 1.35rem;
        }

        .reg-checkbox {
            appearance: none;
            -webkit-appearance: none;
            width: 15px;
            height: 15px;
            border-radius: 4px;
            border: 1.5px solid #D0D0C8;
            background-color: #FFFFFF;
            cursor: pointer;
            position: relative;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .reg-checkbox:checked {
            background-color: #D2FF28;
            border-color: #BCE81E;
        }
        .reg-checkbox:checked::after {
            content: '';
            position: absolute;
            left: 4px;
            top: 1px;
            width: 4px;
            height: 8px;
            border: solid #141414;
            border-width: 0 1.75px 1.75px 0;
            transform: rotate(45deg);
        }

        .reg-terms-label {
            font-size: 0.7rem;
            color: #84847E;
            cursor: pointer;
            user-select: none;
            line-height: 1.35;
        }

        /* Submit Button */
        .reg-submit-btn {
            width: 100%;
            background-color: #D2FF28;
            color: #141414;
            font-weight: 700;
            font-size: 0.78rem;
            padding: 0.85rem 1.25rem;
            border: none;
            border-radius: 0.55rem;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease;
            text-align: center;
        }
        .reg-submit-btn:hover {
            background-color: #C5F21D;
        }
        .reg-submit-btn:active {
            transform: scale(0.995);
        }

        .reg-google-btn { margin-top: 1.25rem; background: #fff; border: 1px solid #D0D0C8; }
        .reg-google-btn:hover { background: #F0F0EA; }

        /* Login Link */
        .reg-login-row {
            margin-top: 1.15rem;
            text-align: center;
            font-size: 0.72rem;
            font-weight: 700;
            color: #1C1C1A;
        }
        .reg-login-row a {
            color: #1C1C1A;
            text-decoration: none;
        }
        .reg-login-row a:hover {
            text-decoration: underline;
        }

        /* Bottom Caption */
        .reg-footer-note {
            width: 100%;
            max-width: 440px;
            margin: 2.5rem auto 0;
            font-size: 0.65rem;
            color: #9A9A94;
        }
        @media (min-width: 1024px) {
            .reg-footer-note {
                margin-left: 2.5rem;
                margin-right: auto;
            }
        }
    </style>
</head>
<body class="reg-page">
    <div class="reg-split">
        {{-- Left Column: Speaker Pad Texture & Brand Headline --}}
        <aside class="reg-left">
            <svg class="reg-pattern-bg" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
                <defs>
                    <linearGradient id="padGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#2c2c2c" />
                        <stop offset="45%" stop-color="#191919" />
                        <stop offset="100%" stop-color="#0d0d0d" />
                    </linearGradient>
                    <linearGradient id="rimLight" x1="15%" y1="5%" x2="85%" y2="95%">
                        <stop offset="0%" stop-color="#565656" stop-opacity="0.7" />
                        <stop offset="40%" stop-color="#292929" stop-opacity="0.2" />
                        <stop offset="100%" stop-color="#050505" stop-opacity="0.9" />
                    </linearGradient>
                    <pattern id="speakerPads" width="66" height="66" patternUnits="userSpaceOnUse" patternTransform="rotate(-8)">
                        <rect width="66" height="66" fill="#090909" />
                        <circle cx="33" cy="33" r="31.5" fill="#050505" />
                        <circle cx="33" cy="33" r="29.5" fill="url(#padGrad)" stroke="url(#rimLight)" stroke-width="1.2" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#speakerPads)" />
            </svg>
            <div class="reg-left-vignette"></div>

            <div class="reg-left-content">
                <a href="{{ route('home') }}" class="reg-brand">
                    SCA AUDIO
                </a>
                <h2 class="reg-hero-title">
                    Start your<br>sound journey.
                </h2>
            </div>
        </aside>

        {{-- Right Column: Registration Form --}}
        <main class="reg-right">
            <div class="reg-form-container">
                @include('partials.auth-back-button')
                <h1 class="reg-heading">Create your account</h1>
                <p class="reg-subheading">Isi beberapa informasi dan akun Anda siap digunakan.</p>

                <form method="POST" action="{{ route('google.redirect', 'register') }}">
                    @csrf
                    <button type="submit" class="reg-submit-btn reg-google-btn">Lanjutkan dengan Google</button>
                    @error('google')
                        <p role="alert" class="reg-error-text">{{ $message }}</p>
                    @enderror
                </form>
                <p class="reg-subheading">Dengan mendaftar melalui Google, Anda menyetujui Ketentuan Layanan dan Kebijakan Privasi.</p>

                <form id="register-form" method="POST" action="{{ route('register') }}" class="reg-form">
                    @csrf

                    {{-- Full Name --}}
                    <div class="reg-field">
                        <label for="name" class="reg-label">Full name</label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Andika Prastawa"
                            required
                            autocomplete="name"
                            class="reg-input @error('name') is-invalid @enderror"
                        >
                        @error('name')
                            <p class="reg-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email Address --}}
                    <div class="reg-field">
                        <label for="email" class="reg-label">Email address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@example.com"
                            required
                            autocomplete="email"
                            class="reg-input @error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <p class="reg-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Phone Number --}}
                    <div class="reg-field">
                        <label for="phone" class="reg-label">Phone number</label>
                        <input
                            id="phone"
                            type="tel"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="08xx xxxx xxxx"
                            autocomplete="tel"
                            class="reg-input @error('phone') is-invalid @enderror"
                        >
                        @error('phone')
                            <p class="reg-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="reg-field">
                        <label for="password" class="reg-label">Password</label>
                        <div class="reg-input-wrap">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="Create a strong password"
                                required
                                autocomplete="new-password"
                                class="reg-input @error('password') is-invalid @enderror"
                                style="padding-right: 2.5rem;"
                                oninput="syncPasswordConfirmation(this.value)"
                            >
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('password', this)"
                                aria-label="Show password"
                                class="reg-eye-btn"
                            >
                                <svg class="h-4 w-4 eye-icon" style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                <svg class="h-4 w-4 eye-off-icon hidden" style="width: 16px; height: 16px;" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        {{-- Synced password_confirmation for backend 'confirmed' validation rule --}}
                        <input type="hidden" id="password_confirmation" name="password_confirmation">
                        @error('password')
                            <p class="reg-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Terms Agreement Checkbox --}}
                    <div class="reg-terms-row">
                        <input
                            id="terms_agreement"
                            type="checkbox"
                            class="reg-checkbox"
                            checked
                            required
                        >
                        <label for="terms_agreement" class="reg-terms-label">
                            Saya menyetujui Ketentuan Layanan dan Kebijakan Privasi.
                        </label>
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit" id="register-submit" class="reg-submit-btn">
                        Create account
                    </button>

                    {{-- Login Link --}}
                    <div class="reg-login-row">
                        Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
                    </div>
                </form>
            </div>

            <div class="reg-footer-note">
                &copy; {{ date('Y') }} {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} &middot; {{ \App\Models\BusinessSetting::get('shop_tagline', 'SCA Audio Purwokerto') }}
            </div>
        </main>
    </div>

    <script>
        function syncPasswordConfirmation(val) {
            const confirmInput = document.getElementById('password_confirmation');
            if (confirmInput) {
                confirmInput.value = val;
            }
        }

        document.getElementById('register-form').addEventListener('submit', function () {
            const pwd = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            if (pwd && confirmInput) {
                confirmInput.value = pwd.value;
            }
        });

        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            if (!input) return;
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            const eyeIcon = btn.querySelector('.eye-icon');
            const eyeOffIcon = btn.querySelector('.eye-off-icon');
            if (eyeIcon && eyeOffIcon) {
                eyeIcon.classList.toggle('hidden', isPassword);
                eyeOffIcon.classList.toggle('hidden', !isPassword);
            }
        }
    </script>
    @include('partials.notifications')
</body>
</html>
