@extends('layouts.auth')
@section('title', isset($token) ? 'Atur kata sandi baru' : (session('status') ? 'Periksa email Anda' : 'Lupa kata sandi'))

@push('styles')
<style>
    #cartune-confirm-modal { background: rgb(17 17 17 / 55%); }
    #cartune-confirm-card {
        background: #f7f7f2;
        border: 1px solid #deded6;
        box-shadow: 0 20px 60px rgb(17 17 17 / 20%);
    }
    #cartune-confirm-title { color: #141414; }
    #cartune-confirm-message { color: #50504b; overflow-wrap: anywhere; }
    #cartune-confirm-icon-wrapper { background: #edfac4; color: #354600; border-color: #d5e8a2; }
    #cartune-confirm-icon-wrapper svg { color: inherit; }
    #cartune-confirm-btn { background: #d2ff28; color: #141414; font-weight: 700; }
    #cartune-confirm-btn:hover { background: #c5f21d; }
    #cartune-confirm-cancel { background: white; color: #272723; border-color: #cecec5; }
    #cartune-confirm-cancel:hover { background: #ebebe5; }
    #cartune-confirm-card button:focus-visible, .recovery-action:focus-visible {
        outline: 2px solid #445900;
        outline-offset: 3px;
    }
    .recovery-mark {
        display: inline-grid;
        place-items: center;
        width: 3rem;
        height: 3rem;
        margin-bottom: 1.25rem;
        border-radius: 50%;
        background: #d2ff28;
        color: #141414;
    }
    .recovery-action { display: block; text-align: center; text-decoration: none; }
</style>
@endpush

@section('content')
    @if (isset($token) || session('status'))
        <span class="recovery-mark" aria-hidden="true">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                @isset($token)
                    <rect x="5" y="10" width="14" height="11" rx="3"/>
                    <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 5v2"/>
                @else
                    <rect x="2" y="4" width="20" height="16" rx="3"/>
                    <path d="m3 6 9 7 9-7"/>
                @endisset
            </svg>
        </span>
    @endif
    <h1 class="login-heading">@yield('title')</h1>
    @if (!isset($token) && session('status'))
        <p class="login-subheading" role="status">Jika alamat email Anda terdaftar, buka tautan di email untuk mengatur kata sandi baru.</p>
        @if (app()->environment('local') && config('mail.default') === 'smtp' && config('mail.mailers.smtp.host') === '127.0.0.1' && (int) config('mail.mailers.smtp.port') === 1025)
            <a class="login-submit-btn recovery-action" href="http://127.0.0.1:8025" target="_blank" rel="noopener noreferrer">Buka kotak masuk Mailpit</a>
        @endif
        <div class="login-register-row"><a href="{{ route('password.request') }}">Gunakan alamat email lain</a></div>
    @else
    <p class="login-subheading">{{ isset($token) ? 'Pilih kata sandi baru untuk akun Anda.' : 'Masukkan alamat email yang digunakan saat mendaftar.' }}</p>
    <form method="POST" action="{{ route(isset($token) ? 'password.update' : 'password.email') }}" class="login-form"
          @unless(isset($token)) id="recovery-request" @endunless>
        @csrf
        <div class="login-field">
            <label for="email" class="login-label">Alamat email</label>
            <input id="email" class="login-input" name="email" type="email" value="{{ old('email', $email ?? '') }}" autocomplete="email" required autofocus>
            @error('email') <p class="login-error-text">{{ $message }}</p> @enderror
        </div>
        @isset($token)
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="login-field">
                <label for="password" class="login-label">Kata sandi baru</label>
                <input id="password" class="login-input" name="password" type="password" autocomplete="new-password" required>
                @error('password') <p class="login-error-text">{{ $message }}</p> @enderror
            </div>
            <div class="login-field">
                <label for="password_confirmation" class="login-label">Konfirmasi kata sandi baru</label>
                <input id="password_confirmation" class="login-input" name="password_confirmation" type="password" autocomplete="new-password" required>
            </div>
        @endisset
        <button class="login-submit-btn" type="submit">{{ isset($token) ? 'Simpan kata sandi' : 'Kirim tautan reset' }}</button>
    </form>
    @endif
    <div class="login-register-row"><a href="{{ route('login') }}">Kembali ke login</a></div>
    @unless(isset($token) || session('status'))
        <script>
            document.getElementById('recovery-request').addEventListener('submit', function (event) {
                event.preventDefault();
                window.showConfirm({
                    title: 'Ganti kata sandi?',
                    message: 'Kirim tautan untuk mengganti kata sandi akun ' + this.elements.email.value.trim() + '?',
                    confirmText: 'Ya, kirim tautan',
                    type: 'info',
                    onConfirm: ({ setLoading }) => {
                        setLoading(true);
                        this.submit();
                    }
                });
            });
        </script>
    @endunless
@endsection
