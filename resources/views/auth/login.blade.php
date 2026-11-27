<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Welcome back — {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }}</title>
    <meta name="description" content="Masuk ke akun {{ \App\Models\BusinessSetting::get('shop_name', 'CarTune SCA') }} untuk mengelola pesanan dan booking Anda.">
    @include('partials.assets')
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }
        body.login-page {
            margin: 0;
            min-height: 100vh;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, sans-serif;
            background-color: #F7F7F2;
            color: #141414;
            -webkit-font-smoothing: antialiased;
        }
        .login-split {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: 100%;
        }
        @media (min-width: 1024px) {
            .login-split {
                flex-direction: row;
            }
        }

        /* Left Visual Panel */
        .login-left {
            position: relative;
            background-color: #111111;
            overflow: hidden;
            padding: 2.25rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            min-height: 250px;
        }
        @media (min-width: 640px) {
            .login-left {
                padding: 2.75rem 2.75rem;
                min-height: 290px;
            }
        }
        @media (min-width: 1024px) {
            .login-left {
                width: 39%;
                min-height: 100vh;
                padding: 2.65rem 2.85rem;
                flex-shrink: 0;
            }
        }

        .login-pattern-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }

        .login-left-vignette {
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 25% 25%, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.55) 100%),
                linear-gradient(180deg, rgba(0, 0, 0, 0.25) 0%, rgba(0, 0, 0, 0.1) 40%, rgba(0, 0, 0, 0.35) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .login-left-content {
            position: relative;
            z-index: 2;
        }

        .login-brand {
            display: inline-block;
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            color: #D4FF2A;
            text-decoration: none;
            text-transform: uppercase;
            line-height: 1;
        }

        .login-hero-title {
            margin: 2.15rem 0 0;
            font-size: 2.15rem;
            font-weight: 700;
            line-height: 1.14;
            letter-spacing: -0.025em;
            color: #FFFFFF;
            max-width: 11ch;
        }
        @media (min-width: 1024px) {
            .login-hero-title {
                margin-top: 3.1rem;
                font-size: 2.65rem;
            }
        }

        .login-hero-sub {
            margin: 0.85rem 0 0;
            font-size: 0.78rem;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.62);
            max-width: 38ch;
        }

        /* Right Form Panel */
        .login-right {
            flex: 1;
            background-color: #F7F7F2;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.75rem 1.5rem 2.5rem;
        }
        @media (min-width: 640px) {
            .login-right {
                padding: 3.5rem 3rem;
            }
        }
        @media (min-width: 1024px) {
            .login-right {
                justify-content: flex-start;
                padding: 7.25rem 5.5rem 3rem;
            }
        }

        .login-form-container {
            width: 100%;
            max-width: 440px;
            margin: 0 auto;
        }
        @media (min-width: 1024px) {
            .login-form-container {
                margin-left: 2.5rem;
                margin-right: auto;
            }
        }

        .login-heading {
            font-size: 1.75rem;
            font-weight: 700;
            color: #111111;
            letter-spacing: -0.025em;
            margin: 0;
            line-height: 1.2;
        }

        .login-subheading {
            margin: 0.45rem 0 0;
            font-size: 0.8125rem;
            color: #767672;
            line-height: 1.45;
        }

        .login-form {
            margin-top: 2.15rem;
        }

        .login-field {
            margin-bottom: 1.25rem;
        }

        .login-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #1C1C1A;
            margin-bottom: 0.45rem;
            letter-spacing: -0.005em;
        }

        .login-input-wrap {
            position: relative;
        }

        .login-input {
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
        .login-input::placeholder {
            color: #9A9A94;
        }
        .login-input:focus {
            border-color: #141414;
            box-shadow: 0 0 0 2px rgba(212, 255, 42, 0.35);
        }
        .login-input.is-invalid {
            border-color: #E11D48;
        }

        .login-eye-btn {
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
        .login-eye-btn:hover {
            color: #141414;
        }

        .login-error-text {
            margin-top: 0.35rem;
            font-size: 0.72rem;
            color: #E11D48;
            font-weight: 500;
        }

        /* Forgot Password Row */
        .login-forgot-row {
            display: flex;
            justify-content: flex-end;
            margin-top: -0.55rem;
            margin-bottom: 1.15rem;
        }

        .login-forgot-link {
            font-size: 0.68rem;
            font-weight: 700;
            color: #1C1C1A;
            text-decoration: none;
            background: transparent;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        .login-forgot-link:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .login-submit-btn {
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
        .login-submit-btn:hover {
            background-color: #C5F21D;
        }
        .login-submit-btn:active {
            transform: scale(0.995);
        }

        /* Divider */
        .login-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            margin: 1.55rem auto;
            max-width: 175px;
        }
        .login-divider-line {
            flex: 1;
            height: 1px;
            background-color: #DCDCD4;
        }
        .login-divider-text {
            font-size: 0.68rem;
            color: #8A8A84;
            white-space: nowrap;
        }

        /* Google Button */
        .login-google-btn {
            width: 100%;
            background-color: #FFFFFF;
            color: #1C1C1A;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 0.82rem 1.25rem;
            border: 1px solid #E5E5DF;
            border-radius: 0.55rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .login-google-btn:hover {
            background-color: #FBFBFA;
            border-color: #D0D0C8;
        }

        /* Register Link */
        .login-register-row {
            margin-top: 1.65rem;
            text-align: center;
            font-size: 0.72rem;
            font-weight: 700;
            color: #1C1C1A;
        }
        .login-register-row a {
            color: #1C1C1A;
            text-decoration: none;
            margin-left: 0.15rem;
        }
        .login-register-row a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body class="login-page">
    <div class="login-split">
        {{-- Left Column: Speaker Pad Texture & Brand Headline --}}
        <aside class="login-left">
            <svg class="login-pattern-bg" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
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
            <div class="login-left-vignette"></div>

            <div class="login-left-content">
                <a href="{{ route('home') }}" class="login-brand">
                    SCA AUDIO
                </a>
                <h2 class="login-hero-title">
                    A deeper kind<br>of listening.
                </h2>
                <p class="login-hero-sub">
                    Satu akun untuk produk, jadwal kunjungan, dan riwayat garansi.
                </p>
            </div>
        </aside>

        {{-- Right Column: Login Form --}}
        <main class="login-right">
            <div class="login-form-container">
                <h1 class="login-heading">Welcome back</h1>
                <p class="login-subheading">Masuk untuk mengelola pesanan dan booking Anda.</p>

                <form method="POST" action="{{ route('login') }}" class="login-form">
                    @csrf

                    {{-- Email Address --}}
                    <div class="login-field">
                        <label for="email" class="login-label">Email address</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="name@example.com"
                            required
                            autofocus
                            autocomplete="email"
                            class="login-input @error('email') is-invalid @enderror"
                        >
                        @error('email')
                            <p class="login-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="login-field">
                        <label for="password" class="login-label">Password</label>
                        <div class="login-input-wrap">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                placeholder="••••••••••"
                                required
                                autocomplete="current-password"
                                class="login-input @error('password') is-invalid @enderror"
                                style="padding-right: 2.5rem;"
                            >
                            <button
                                type="button"
                                onclick="togglePasswordVisibility('password', this)"
                                aria-label="Show password"
                                class="login-eye-btn"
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
                        @error('password')
                            <p class="login-error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Forgot Password --}}
                    <div class="login-forgot-row">
                        <button
                            type="button"
                            class="login-forgot-link"
                            onclick="if (window.showToast) window.showToast('Silakan hubungi Admin SCA Audio untuk bantuan pemulihan kata sandi.', 'info');"
                        >
                            Forgot password?
                        </button>
                    </div>

                    {{-- Sign In Button --}}
                    <button type="submit" id="login-submit" class="login-submit-btn">
                        Sign in
                    </button>
                </form>

                {{-- Divider --}}
                <div class="login-divider">
                    <div class="login-divider-line"></div>
                    <span class="login-divider-text">or continue with</span>
                    <div class="login-divider-line"></div>
                </div>

                {{-- Continue with Google --}}
                <button
                    type="button"
                    id="google-login-button"
                    class="login-google-btn"
                    onclick="if (window.showToast) window.showToast('Autentikasi Google belum diaktifkan pada server ini.', 'info');"
                >
                    <span>Continue with Google</span>
                </button>

                {{-- Register Link --}}
                <div class="login-register-row">
                    New to SCA Audio? <a href="{{ route('register') }}">Create an account</a>
                </div>
            </div>
        </main>
    </div>

    <script>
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
