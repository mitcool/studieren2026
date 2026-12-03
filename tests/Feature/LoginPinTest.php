<?php

namespace Tests\Feature;

use App\Mail\LoginPinEmail;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LoginPinTest extends TestCase
{
    use DatabaseTransactions;

    private string $pin = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->app['env'] = 'local'; // skip reCAPTCHA
        $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);
        Mail::fake();
    }

    private function makeUser(): User
    {
        $user = new User();
        $user->forceFill([
            'name' => 'Pin Test',
            'phone' => '',
            'email' => 'pin-test-'.uniqid().'@example.com',
            'password' => password_hash('secret123', PASSWORD_BCRYPT),
        ])->save();
        return $user;
    }

    private function passwordStep(User $user): void
    {
        $this->post('/login-post', ['email' => $user->email, 'password' => 'secret123'])
            ->assertRedirect(route('login-pin'));
        $this->assertGuest();
        Mail::assertSent(LoginPinEmail::class, function ($mail) use ($user) {
            $this->pin = $mail->pin;
            return $mail->hasTo($user->email);
        });
    }

    public function test_wrong_password_sends_no_pin(): void
    {
        $user = $this->makeUser();
        $this->post('/login-post', ['email' => $user->email, 'password' => 'wrong'])->assertRedirect('login');
        Mail::assertNothingSent();
        $this->get('/login/verify')->assertRedirect(route('login'));
    }

    public function test_correct_pin_logs_in(): void
    {
        $user = $this->makeUser();
        $this->passwordStep($user);
        $this->assertMatchesRegularExpression('/^\d{6}$/', $this->pin);

        $this->get('/login/verify')->assertOk()->assertSee('Enter verification code');
        $this->post('/login/verify', ['pin' => $this->pin])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_pin_is_rejected_and_locks_after_max_attempts(): void
    {
        $user = $this->makeUser();
        $this->passwordStep($user);
        $wrong = $this->pin === '000000' ? '111111' : '000000';

        for ($i = 1; $i < 5; $i++) {
            $this->post('/login/verify', ['pin' => $wrong])->assertRedirect(route('login-pin'));
        }
        $this->post('/login/verify', ['pin' => $wrong])->assertRedirect(route('login'));
        $this->post('/login/verify', ['pin' => $this->pin])->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_admin_pages_require_login(): void
    {
        foreach (['/admin/dashboard', '/admin/programs', '/admin/faq', '/admin/legal/texts', '/admin/meta/texts', '/admin/password', '/admin/calculator'] as $uri) {
            $this->get($uri)->assertRedirect(route('login'));
        }
        $this->post('/change/text', [])->assertRedirect(route('login'));
        $this->post('/admin/password/change', [])->assertRedirect(route('login'));
    }

    public function test_pin_expires_after_10_minutes(): void
    {
        $user = $this->makeUser();
        $this->passwordStep($user);

        $this->travel(11)->minutes();
        $this->post('/login/verify', ['pin' => $this->pin])->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
