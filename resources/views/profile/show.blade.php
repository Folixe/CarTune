@extends('layouts.customer')
@section('title', 'Profil Saya')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    #customer-main-content {
        background-color: #F4F5ED !important;
        color: #141414 !important;
    }
    #customer-main-content > footer {
        background-color: #F4F5ED !important;
        border-top-color: #E5E6DD !important;
        color: #787870 !important;
    }

    .prf-wrapper {
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        color: #141414;
        max-width: 920px;
    }

    /* Page Header */
    .prf-eyebrow {
        font-size: 9.5px;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #556614;
    }
    .prf-title {
        margin-top: 0.2rem;
        font-size: clamp(1.5rem, 2.4vw, 1.95rem);
        font-weight: 800;
        color: #121212;
        letter-spacing: -0.025em;
        line-height: 1.2;
    }
    .prf-subtitle {
        margin-top: 0.3rem;
        font-size: 12px;
        color: #787870;
        line-height: 1.5;
    }

    /* 2-Column Forms Grid */
    .prf-grid {
        margin-top: 1.35rem;
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        align-items: stretch;
    }
    @media (min-width: 768px) {
        .prf-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    /* Form Card */
    .prf-card {
        background-color: #FFFFFF;
        border: 1px solid #E6E7DF;
        border-radius: 16px;
        padding: 1.65rem 1.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .prf-card-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #141414;
        line-height: 1.3;
    }
    .prf-card-sub {
        margin-top: 0.25rem;
        font-size: 10.5px;
        color: #888880;
        line-height: 1.45;
    }

    .prf-form {
        margin-top: 1.35rem;
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
        flex: 1;
    }

    .prf-label {
        display: block;
        font-size: 10px;
        font-weight: 800;
        color: #141414;
        margin-bottom: 0.45rem;
    }

    .prf-input-wrap {
        position: relative;
        width: 100%;
    }

    .prf-input {
        width: 100%;
        background-color: #FFFFFF;
        border: 1px solid #E2E4DA;
        border-radius: 9px;
        padding: 0.7rem 0.9rem;
        font-size: 11.5px;
        font-weight: 500;
        color: #262624;
        outline: none;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .prf-input::placeholder {
        color: #A3A39A;
    }
    .prf-input:focus {
        border-color: #9BB824;
        box-shadow: 0 0 0 3px rgba(210, 255, 40, 0.2);
    }

    .prf-eye-btn {
        position: absolute;
        right: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        background: transparent;
        border: none;
        cursor: pointer;
        padding: 0;
        color: #888880;
        transition: color 0.15s ease;
    }
    .prf-eye-btn:hover {
        color: #141414;
    }

    .prf-error {
        margin-top: 0.3rem;
        font-size: 10.5px;
        font-weight: 600;
        color: #E11D48;
    }

    .prf-btn-submit {
        margin-top: 0.45rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #D2FF28;
        color: #141414;
        font-size: 10.5px;
        font-weight: 800;
        padding: 0.75rem 1.65rem;
        min-width: 132px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .prf-btn-submit:hover {
        background-color: #c4f018;
    }

    /* Bottom Security Info Box */
    .prf-security-banner {
        margin-top: 1.25rem;
        background-color: #EBEDE2;
        border-radius: 14px;
        padding: 1.35rem 1.55rem;
        display: flex;
        align-items: flex-start;
        gap: 0.9rem;
    }
    .prf-security-dot {
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        background-color: #D2FF28;
        flex-shrink: 0;
        margin-top: 0.1rem;
    }
    .prf-security-title {
        font-size: 12px;
        font-weight: 800;
        color: #141414;
        line-height: 1.3;
    }
    .prf-security-text {
        margin-top: 0.25rem;
        font-size: 10.5px;
        color: #787870;
        line-height: 1.5;
    }
</style>

<div class="prf-wrapper">
    {{-- Page Header --}}
    <div>
        <div class="prf-eyebrow">AKUN SCA AUDIO</div>
        <h1 class="prf-title">Profil</h1>
        <p class="prf-subtitle">Kelola informasi pribadi dan preferensi akun SCA Audio Anda.</p>
    </div>

    {{-- 2-Column Cards Grid --}}
    <div class="prf-grid">
        {{-- LEFT CARD: Informasi Pribadi --}}
        <div class="prf-card">
            <div>
                <h2 class="prf-card-title">Informasi Pribadi</h2>
                <p class="prf-card-sub">Perbarui nama, email, dan nomor kontak Anda.</p>
            </div>

            <form method="POST" action="{{ route('profile.update') }}" class="prf-form">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="prf-label">Nama lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        class="prf-input"
                        placeholder="Masukkan nama lengkap"
                    >
                    @error('name')
                        <p class="prf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="prf-label">Alamat email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="prf-input"
                        placeholder="nama@email.com"
                    >
                    @error('email')
                        <p class="prf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="prf-label">Nomor telepon</label>
                    <input
                        id="phone"
                        type="text"
                        name="phone"
                        value="{{ old('phone', $user->phone) }}"
                        placeholder="+62 812 3456 7890"
                        class="prf-input"
                    >
                    @error('phone')
                        <p class="prf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div style="padding-top: 0.25rem;">
                    <button type="submit" id="save-profile-btn" class="prf-btn-submit">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- RIGHT CARD: Ubah Kata Sandi --}}
        <div class="prf-card">
            <div>
                <h2 class="prf-card-title">Ubah Kata Sandi</h2>
                <p class="prf-card-sub">Gunakan kata sandi yang kuat dan tidak digunakan ulang di layanan lain.</p>
            </div>

            <form method="POST" action="{{ route('profile.password.update') }}" class="prf-form">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="prf-label">Kata sandi saat ini</label>
                    <div class="prf-input-wrap">
                        <input
                            id="current_password"
                            type="password"
                            name="current_password"
                            required
                            placeholder="Masukkan kata sandi saat ini"
                            class="prf-input"
                            style="padding-right: 2.5rem;"
                        >
                        <button
                            type="button"
                            onclick="togglePasswordVisibility('current_password', this)"
                            aria-label="Show password"
                            class="prf-eye-btn"
                        >
                            <svg class="h-4 w-4 eye-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="h-4 w-4 eye-off-icon hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p class="prf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="prf-label">Kata sandi baru</label>
                    <div class="prf-input-wrap">
                        <input
                            id="new_password"
                            type="password"
                            name="password"
                            required
                            placeholder="Masukkan kata sandi baru"
                            class="prf-input"
                            style="padding-right: 2.5rem;"
                        >
                        <button
                            type="button"
                            onclick="togglePasswordVisibility('new_password', this)"
                            aria-label="Show password"
                            class="prf-eye-btn"
                        >
                            <svg class="h-4 w-4 eye-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="h-4 w-4 eye-off-icon hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="prf-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="prf-label">Konfirmasi kata sandi baru</label>
                    <div class="prf-input-wrap">
                        <input
                            id="new_password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            placeholder="Masukkan ulang kata sandi baru"
                            class="prf-input"
                            style="padding-right: 2.5rem;"
                        >
                        <button
                            type="button"
                            onclick="togglePasswordVisibility('new_password_confirmation', this)"
                            aria-label="Show password"
                            class="prf-eye-btn"
                        >
                            <svg class="h-4 w-4 eye-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg class="h-4 w-4 eye-off-icon hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div style="padding-top: 0.25rem;">
                    <button type="submit" id="change-password-btn" class="prf-btn-submit" style="min-width: 150px;">
                        Ubah kata sandi
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Bottom Security Info Banner --}}
    <div class="prf-security-banner">
        <span class="prf-security-dot"></span>
        <div>
            <div class="prf-security-title">Jaga keamanan akun</div>
            <p class="prf-security-text">
                Jangan pernah membagikan kata sandi Anda. Tim dukungan SCA Audio tidak akan memintanya melalui email atau chat.
            </p>
        </div>
    </div>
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
@endsection
