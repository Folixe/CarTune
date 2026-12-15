<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.google' => [
            'client_id' => 'test-client',
            'client_secret' => 'test-secret',
            'redirect_uri' => 'http://localhost/auth/google/callback',
        ]]);
        Role::findOrCreate('pembeli');
        Http::preventStrayRequests();
    }

    /**
     * Start the flow and return the callback URL Google would redirect back to.
     *
     * @param  array<string, string>  $callbackQuery
     */
    private function start(string $intent = 'register', array $callbackQuery = ['code' => 'test-code']): string
    {
        $response = $this->post(route('google.redirect', $intent))->assertRedirect();
        $url = $response->headers->get('Location');
        $this->assertSame('accounts.google.com', parse_url($url, PHP_URL_HOST));
        parse_str(parse_url($url, PHP_URL_QUERY), $query);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame(rtrim(strtr(base64_encode(hash('sha256', session('google.oauth.verifier'), true)), '+/', '-_'), '='), $query['code_challenge']);

        return route('google.callback', [...$callbackQuery, 'state' => $query['state']]);
    }

    /**
     * @param  array<string, mixed>  $profile
     */
    private function provider(array $profile = []): void
    {
        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'test-token']),
            'https://openidconnect.googleapis.com/v1/userinfo' => Http::response([
                'sub' => 'account-123', 'email' => 'owner@example.org', 'email_verified' => true, 'name' => 'Owner', ...$profile,
            ]),
        ]);
    }

    public function test_registration_and_returning_login(): void
    {
        $this->provider();
        $this->get($this->start())->assertRedirectToRoute('dashboard');
        $user = User::where('google_id', 'account-123')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->isCustomer());
        $this->assertFalse($user->isAdmin());
        $this->assertNotNull($user->email_verified_at);
        $this->assertSame('Owner', $user->name);
        $this->post(route('logout'));
        $this->get($this->start('login'))->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_login_button_registers_unknown_email(): void
    {
        $this->provider();
        $this->get($this->start('login'))->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs(User::where('email', 'owner@example.org')->sole());
    }

    public function test_verified_existing_account_is_linked_and_logged_in(): void
    {
        $existing = User::factory()->create(['email' => 'Owner@example.org']);
        $existing->assignRole('pembeli');
        $this->provider();
        $this->get($this->start('login'))->assertRedirectToRoute('dashboard');
        $this->assertAuthenticatedAs($existing);
        $this->assertSame('account-123', $existing->fresh()->google_id);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_unverified_existing_account_is_not_linked(): void
    {
        $existing = User::factory()->unverified()->create(['email' => 'owner@example.org']);
        $this->provider();
        $this->get($this->start())->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['google' => 'Email ini sudah terdaftar. Silakan masuk menggunakan email dan kata sandi Anda.']);
        $this->assertGuest();
        $this->assertNull($existing->fresh()->google_id);
    }

    public function test_email_linked_to_another_google_account_is_rejected(): void
    {
        $existing = User::factory()->create(['email' => 'owner@example.org']);
        $existing->forceFill(['google_id' => 'other-account'])->save();
        $this->provider();
        $this->get($this->start('login'))->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['google' => 'Email ini sudah terhubung dengan akun Google lain. Masuk dengan akun Google tersebut atau gunakan email dan kata sandi.']);
        $this->assertGuest();
        $this->assertSame('other-account', $existing->fresh()->google_id);
    }

    public function test_cancelled_consent_stops_before_token_exchange(): void
    {
        Http::fake();
        $this->get($this->start('login', ['error' => 'access_denied']))->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['google' => 'Proses masuk dengan Google dibatalkan. Silakan coba lagi atau gunakan email dan kata sandi.']);
        Http::assertNothingSent();
        $this->assertGuest();
    }

    public function test_missing_email_is_rejected(): void
    {
        $this->provider(['email' => null]);
        $this->get($this->start())->assertRedirectToRoute('register')
            ->assertSessionHasErrors(['google' => 'Akun Google Anda tidak menyediakan email yang terverifikasi. Gunakan akun Google lain atau daftar dengan email dan kata sandi.']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_unverified_email_and_replay_are_rejected(): void
    {
        $this->provider(['email_verified' => false]);
        $callback = $this->start();
        $this->get($callback)->assertSessionHasErrors('google');
        $this->get($callback)->assertSessionHasErrors('google');
        Http::assertSentCount(2);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_failed_token_exchange_is_reported(): void
    {
        Http::fake(['https://oauth2.googleapis.com/token' => Http::response(['error' => 'invalid_grant'], 400)]);
        $this->get($this->start('login'))->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['google' => 'Autentikasi Google belum berhasil. Silakan coba lagi.']);
        $this->assertDatabaseCount('users', 0);
        $this->assertGuest();
    }

    public function test_invalid_and_expired_state_stop_before_token_exchange(): void
    {
        Http::fake();
        $this->start();
        $this->get(route('google.callback', ['state' => 'wrong', 'code' => 'code']))->assertSessionHasErrors('google');
        $callback = $this->start();
        $this->travel(11)->minutes();
        $this->get($callback)->assertSessionHasErrors('google');
        Http::assertNothingSent();
        $this->assertGuest();
    }

    public function test_redirect_uri_defaults_to_the_callback_route(): void
    {
        config(['services.google.redirect_uri' => '']);
        $this->provider();
        $response = $this->post(route('google.redirect', 'login'))->assertRedirect();
        parse_str(parse_url($response->headers->get('Location'), PHP_URL_QUERY), $query);
        $this->assertSame(route('google.callback'), $query['redirect_uri']);

        $this->get(route('google.callback', ['code' => 'test-code', 'state' => $query['state']]))->assertRedirectToRoute('dashboard');
        Http::assertSent(fn ($request) => $request->url() === 'https://oauth2.googleapis.com/token'
            && $request['redirect_uri'] === route('google.callback'));
    }

    public function test_missing_credentials_are_reported_without_leaking_values(): void
    {
        Log::spy();
        config(['services.google.client_id' => 'visible-client', 'services.google.client_secret' => null]);
        Http::fake();

        $this->post(route('google.redirect', 'login'))->assertRedirectToRoute('login')
            ->assertSessionHasErrors(['google' => 'Layanan Google belum dikonfigurasi. Silakan gunakan email dan kata sandi.']);

        Http::assertNothingSent();
        Log::shouldHaveReceived('warning')->once()->withArgs(fn (string $message) => str_contains($message, 'GOOGLE_CLIENT_SECRET')
            && ! str_contains($message, 'GOOGLE_CLIENT_ID') && ! str_contains($message, 'visible-client'));
    }

    public function test_missing_credentials_keep_registration_available(): void
    {
        config(['services.google.client_secret' => null]);
        $this->post(route('google.redirect', 'register'))->assertRedirectToRoute('register')->assertSessionHasErrors('google');
        $this->followingRedirects()->post(route('google.redirect', 'login'))->assertOk()
            ->assertSee('Layanan Google belum dikonfigurasi')
            ->assertDontSee('Terdapat kesalahan input pada form');
        $this->get(route('register'))->assertOk()->assertSee('Lanjutkan dengan Google');
        $this->get(route('login'))->assertOk()->assertSee('Lanjutkan dengan Google');
    }
}
