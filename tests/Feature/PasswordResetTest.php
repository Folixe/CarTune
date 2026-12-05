<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_follow_the_reset_notification_and_use_the_token_once(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->get(route('login'))->assertOk()->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk()->assertSee('Kirim tautan reset');
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class);
        $notification = Notification::sent($user, ResetPassword::class)->sole();
        $this->get($notification->toMail($user)->actionUrl)->assertOk()->assertSee($user->email);

        $credentials = [
            'email' => $user->email,
            'token' => $notification->token,
            'password' => 'New-password-2026',
            'password_confirmation' => 'New-password-2026',
        ];
        $this->post(route('password.update'), array_merge($credentials, ['password_confirmation' => 'mismatch']))
            ->assertSessionHasErrors('password');
        $this->post(route('password.update'), $credentials)->assertRedirect(route('login'))->assertSessionHas('success');
        $this->assertTrue(Hash::check($credentials['password'], $user->fresh()->password));
        $this->post(route('password.update'), $credentials)->assertSessionHasErrors('email');
        $this->post(route('login'), ['email' => $user->email, 'password' => $credentials['password']]);
        $this->assertAuthenticatedAs($user);
    }

    public function test_unknown_email_receives_the_same_confirmation(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $this->post(route('password.email'), ['email' => $user->email])->assertSessionHas('status');
        $message = session('status');
        $this->post(route('password.email'), ['email' => 'unknown@example.com'])
            ->assertRedirect(route('password.request'))->assertSessionHas('status', $message);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => 'unknown@example.com']);
    }

    public function test_expired_link_cannot_change_the_password(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);
        $this->travel(config('auth.passwords.users.expire') + 1)->minutes();
        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'New-password-2026',
            'password_confirmation' => 'New-password-2026',
        ])->assertSessionHasErrors('email');
        $this->assertSame($user->password, $user->fresh()->password);
    }
}
