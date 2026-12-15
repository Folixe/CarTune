<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GoogleAuthController extends Controller
{
    private const MESSAGE_NOT_CONFIGURED = 'Layanan Google belum dikonfigurasi. Silakan gunakan email dan kata sandi.';

    private const MESSAGE_FAILED = 'Autentikasi Google belum berhasil. Silakan coba lagi.';

    private const MESSAGE_CANCELLED = 'Proses masuk dengan Google dibatalkan. Silakan coba lagi atau gunakan email dan kata sandi.';

    private const MESSAGE_EMAIL_UNAVAILABLE = 'Akun Google Anda tidak menyediakan email yang terverifikasi. Gunakan akun Google lain atau daftar dengan email dan kata sandi.';

    private const MESSAGE_LINKED_ELSEWHERE = 'Email ini sudah terhubung dengan akun Google lain. Masuk dengan akun Google tersebut atau gunakan email dan kata sandi.';

    private const MESSAGE_PASSWORD_ACCOUNT = 'Email ini sudah terdaftar. Silakan masuk menggunakan email dan kata sandi Anda.';

    /**
     * Start the Google OAuth flow (authorization code + PKCE).
     */
    public function redirect(Request $request, string $intent): RedirectResponse
    {
        $google = $this->googleConfig();
        if (! $google) {
            return $this->fail($intent, self::MESSAGE_NOT_CONFIGURED);
        }

        $state = Str::random(64);
        $verifier = Str::random(64);
        $request->session()->put('google.oauth', [
            'state' => $state,
            'verifier' => $verifier,
            'intent' => $intent,
            'redirect_uri' => $google['redirect_uri'],
            'expires' => now()->addMinutes(10)->timestamp,
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $google['client_id'],
            'redirect_uri' => $google['redirect_uri'],
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'code_challenge_method' => 'S256',
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='),
        ]));
    }

    /**
     * Handle Google's redirect, then sign in, link, or register the user.
     */
    public function callback(Request $request): RedirectResponse
    {
        $flow = $request->session()->pull('google.oauth');
        $intent = $flow['intent'] ?? 'login';
        $state = $request->query('state');
        if (! $flow || $flow['expires'] <= now()->timestamp || ! is_string($state) || ! hash_equals($flow['state'], $state)) {
            return $this->fail($intent, self::MESSAGE_FAILED);
        }

        if ($request->has('error')) {
            return $this->fail($intent, $request->query('error') === 'access_denied' ? self::MESSAGE_CANCELLED : self::MESSAGE_FAILED);
        }

        $code = $request->query('code');
        if (! is_string($code) || $code === '') {
            return $this->fail($intent, self::MESSAGE_FAILED);
        }

        $google = $this->googleConfig();
        if (! $google || ! is_string($flow['redirect_uri'] ?? null)) {
            return $this->fail($intent, self::MESSAGE_FAILED);
        }

        $profile = $this->fetchProfile($google, $code, $flow['verifier'], $flow['redirect_uri']);
        $subject = $profile?->json('sub');
        if (! $profile || ! is_string($subject) || $subject === '' || strlen($subject) > 255) {
            return $this->fail($intent, self::MESSAGE_FAILED);
        }

        $email = $profile->json('email');
        if ($profile->json('email_verified') !== true || ! is_string($email) || strlen($email) > 255 || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->fail($intent, self::MESSAGE_EMAIL_UNAVAILABLE);
        }

        $email = Str::lower($email);
        $user = User::where('google_id', $subject)->first();

        if (! $user) {
            $existing = User::whereRaw('lower(email) = ?', [$email])->first();

            if ($existing && $existing->google_id !== null) {
                return $this->fail($intent, self::MESSAGE_LINKED_ELSEWHERE);
            }

            if ($existing && $existing->email_verified_at === null) {
                return $this->fail('login', self::MESSAGE_PASSWORD_ACCOUNT);
            }

            try {
                $user = $existing
                    ? $this->linkGoogleAccount($existing, $subject)
                    : $this->registerGoogleUser($subject, $email, $profile->json('name'));
            } catch (UniqueConstraintViolationException) {
                return $this->fail($intent, self::MESSAGE_FAILED);
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectAfterLogin($user);
    }

    /**
     * Resolve the Google OAuth settings. The redirect URI defaults to the named callback route, so
     * only GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET are required.
     *
     * @return array{client_id: string, client_secret: string, redirect_uri: string}|null
     */
    private function googleConfig(): ?array
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');
        $missing = array_keys(array_filter([
            'GOOGLE_CLIENT_ID' => ! is_string($clientId) || trim($clientId) === '',
            'GOOGLE_CLIENT_SECRET' => ! is_string($clientSecret) || trim($clientSecret) === '',
        ]));

        if ($missing !== []) {
            Log::warning('Google login is not configured; missing environment variables: '.implode(', ', $missing).'.');

            return null;
        }

        $redirectUri = config('services.google.redirect_uri');

        return [
            'client_id' => trim($clientId),
            'client_secret' => trim($clientSecret),
            'redirect_uri' => is_string($redirectUri) && trim($redirectUri) !== '' ? trim($redirectUri) : route('google.callback'),
        ];
    }

    /**
     * Exchange the authorization code and fetch the OpenID profile. Tokens are used once and never stored.
     *
     * @param  array{client_id: string, client_secret: string, redirect_uri: string}  $google
     */
    private function fetchProfile(array $google, string $code, string $verifier, string $redirectUri): ?Response
    {
        try {
            $token = Http::asForm()->withoutRedirecting()->timeout(10)->post('https://oauth2.googleapis.com/token', [
                'client_id' => $google['client_id'],
                'client_secret' => $google['client_secret'],
                'redirect_uri' => $redirectUri,
                'grant_type' => 'authorization_code',
                'code' => $code,
                'code_verifier' => $verifier,
            ]);
            $accessToken = $token->json('access_token');
            if (! $token->successful() || ! is_string($accessToken) || $accessToken === '') {
                return null;
            }

            $profile = Http::withToken($accessToken)->withoutRedirecting()->timeout(10)
                ->get('https://openidconnect.googleapis.com/v1/userinfo');
        } catch (ConnectionException) {
            return null;
        }

        return $profile->successful() ? $profile : null;
    }

    /**
     * Link Google to an account whose email ownership was already verified.
     */
    private function linkGoogleAccount(User $user, string $subject): User
    {
        $user->google_id = $subject;
        $user->save();

        return $user;
    }

    private function registerGoogleUser(string $subject, string $email, mixed $name): User
    {
        return DB::transaction(function () use ($subject, $email, $name): User {
            $user = new User([
                'name' => Str::substr(is_string($name) && trim($name) !== '' ? trim($name) : Str::before($email, '@'), 0, 255),
                'email' => $email,
                'password' => Str::random(64),
            ]);
            $user->google_id = $subject;
            $user->email_verified_at = now();
            $user->save();
            $user->assignRole('pembeli');

            return $user;
        });
    }

    /**
     * Mirror the redirect rules of the password login.
     */
    private function redirectAfterLogin(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        $intended = session()->get('url.intended');
        if ($intended && $intended !== url('/') && $intended !== route('home')) {
            return redirect()->intended(route('dashboard'));
        }
        session()->forget('url.intended');

        return redirect()->route('dashboard');
    }

    private function fail(string $route, string $message): RedirectResponse
    {
        return to_route($route)->withErrors(['google' => $message]);
    }
}
