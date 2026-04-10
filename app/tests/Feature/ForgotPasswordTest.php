<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_page_can_be_rendered(): void
    {
        $response = $this->get(route('password.request'));

        $response
            ->assertOk()
            ->assertSee('Forgot your password?');
    }

    public function test_reset_link_can_be_requested_from_the_forgot_password_form(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post(route('password.email'), [
            'email' => $user->email,
        ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', trans(Password::RESET_LINK_SENT));

        Notification::assertSentTo(
            [$user],
            ResetPasswordNotification::class
        );
    }

    public function test_password_can_be_reset_with_a_valid_token_only_once(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password',
        ]);

        $token = Password::broker()->createToken($user);

        $firstResponse = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ]);

        $firstResponse
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('password.request'));

        $user->refresh();

        $this->assertTrue(Hash::check('new-password', $user->password));

        $secondResponse = $this->from(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'another-pass',
            'password_confirmation' => 'another-pass',
        ]);

        $secondResponse
            ->assertSessionHasErrors('email')
            ->assertRedirect(route('password.reset', [
                'token' => $token,
                'email' => $user->email,
            ]));

        $user->refresh();

        $this->assertTrue(Hash::check('new-password', $user->password));
    }

    public function test_reset_password_notification_contains_the_web_reset_link(): void
    {
        $user = User::factory()->create([
            'email' => 'reset@example.com',
        ]);

        $notification = new ResetPasswordNotification('sample-token');
        $mailMessage = $notification->toMail($user);
        $expectedUrl = URL::route('password.reset', [
            'token' => 'sample-token',
            'email' => 'reset@example.com',
        ]);
        $content = implode(' ', array_merge($mailMessage->introLines, $mailMessage->outroLines));

        $this->assertSame('Reset Password', $mailMessage->actionText);
        $this->assertSame($expectedUrl, $mailMessage->actionUrl);
        $this->assertStringContainsString('expire', $content);
        $this->assertStringContainsString('only be used once', $content);
    }
}
