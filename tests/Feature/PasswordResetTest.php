<?php

use App\Mail\NotificationMail;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;

uses(RefreshDatabase::class);

/*
|--------------------------------------------------------------------------
| User side
|--------------------------------------------------------------------------
*/

it('renders the forgot password screen', function () {
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Forgot password?');
});

it('emails a branded reset link to a user', function () {
    Mail::fake();

    $user = User::factory()->create(['email' => 'member@example.com']);

    $this->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(DB::table('password_reset_tokens')->where('email', $user->email)->exists())->toBeTrue();

    Mail::assertSent(NotificationMail::class, function (NotificationMail $mail) use ($user) {
        return $mail->hasTo($user->email)
            && str_contains($mail->ctaUrl, '/reset-password/');
    });
});

it('shows an error when the email is not registered', function () {
    Mail::fake();

    $this->post(route('password.email'), ['email' => 'nobody@example.com'])
        ->assertSessionHasErrors('email');

    Mail::assertNothingSent();
});

it('renders the user reset form for a token', function () {
    $user = User::factory()->create();
    $token = Password::broker()->createToken($user);

    $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
        ->assertOk()
        ->assertSee('Set a new password')
        ->assertSee($token, false);
});

it('resets a user password with a valid token', function () {
    $user = User::factory()->create();
    $token = Password::broker()->createToken($user);

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])
        ->assertRedirect(route('login'))
        ->assertSessionHas('status');

    expect(Hash::check('new-password-123', $user->fresh()->password))->toBeTrue();
    expect(DB::table('password_reset_tokens')->where('email', $user->email)->exists())->toBeFalse();
});

it('rejects a user reset with an invalid token', function () {
    $user = User::factory()->create(['password' => 'old-password']);

    $this->post(route('password.store'), [
        'token' => 'not-a-real-token',
        'email' => $user->email,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ])->assertSessionHasErrors('email');

    expect(Hash::check('old-password', $user->fresh()->password))->toBeTrue();
});

it('lets a user sign in with the new password after resetting', function () {
    $user = User::factory()->create();
    $user->forceFill(['email_verified_at' => now()])->save();
    $token = Password::broker()->createToken($user);

    $this->post(route('password.store'), [
        'token' => $token,
        'email' => $user->email,
        'password' => 'new-password-123',
        'password_confirmation' => 'new-password-123',
    ]);

    $this->post(route('login'), [
        'email' => $user->email,
        'password' => 'new-password-123',
    ]);

    $this->assertAuthenticated();
});

/*
|--------------------------------------------------------------------------
| Admin side
|--------------------------------------------------------------------------
*/

function makeAdmin(string $email = 'admin@uniqueequitymarkets.com', string $password = 'password'): Admin
{
    return Admin::create([
        'name' => 'Unique Equity Markets Admin',
        'email' => $email,
        'password' => $password,
        'role' => 'super',
    ]);
}

it('renders the admin forgot password screen', function () {
    $this->get(route('admin.password.request'))
        ->assertOk()
        ->assertSee('Forgot password?');
});

it('links to the admin forgot password screen from the console login', function () {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertSee(route('admin.password.request'), false);
});

it('emails a branded reset link to an admin', function () {
    Mail::fake();

    $admin = makeAdmin();

    $this->post(route('admin.password.email'), ['email' => $admin->email])
        ->assertRedirect()
        ->assertSessionHas('status');

    expect(DB::table('admin_password_reset_tokens')->where('email', $admin->email)->exists())->toBeTrue();

    Mail::assertSent(NotificationMail::class, function (NotificationMail $mail) use ($admin) {
        return $mail->hasTo($admin->email)
            && str_contains($mail->ctaUrl, '/admin/reset-password/');
    });
});

it('renders the admin reset form for a token', function () {
    $admin = makeAdmin();
    $token = Password::broker('admins')->createToken($admin);

    $this->get(route('admin.password.reset', ['token' => $token, 'email' => $admin->email]))
        ->assertOk()
        ->assertSee('Set a new password')
        ->assertSee($token, false);
});

it('resets an admin password and allows signing in to the console', function () {
    $admin = makeAdmin();
    $token = Password::broker('admins')->createToken($admin);

    $this->post(route('admin.password.store'), [
        'token' => $token,
        'email' => $admin->email,
        'password' => 'new-admin-pass-123',
        'password_confirmation' => 'new-admin-pass-123',
    ])
        ->assertRedirect(route('admin.login'))
        ->assertSessionHas('status');

    expect(Hash::check('new-admin-pass-123', $admin->fresh()->password))->toBeTrue();

    $this->post(route('admin.login'), [
        'email' => $admin->email,
        'password' => 'new-admin-pass-123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticated('admin');
});

it('rejects an admin reset with an invalid token', function () {
    $admin = makeAdmin();

    $this->post(route('admin.password.store'), [
        'token' => 'not-a-real-token',
        'email' => $admin->email,
        'password' => 'new-admin-pass-123',
        'password_confirmation' => 'new-admin-pass-123',
    ])->assertSessionHasErrors('email');

    expect(Hash::check('password', $admin->fresh()->password))->toBeTrue();
});

it('keeps the user and admin brokers isolated', function () {
    $user = User::factory()->create(['email' => 'shared@example.com']);
    $admin = makeAdmin('shared@example.com');

    $userToken = Password::broker()->createToken($user);

    // A token minted for the user must not reset the admin account.
    $this->post(route('admin.password.store'), [
        'token' => $userToken,
        'email' => 'shared@example.com',
        'password' => 'new-admin-pass-123',
        'password_confirmation' => 'new-admin-pass-123',
    ])->assertSessionHasErrors('email');

    expect(Hash::check('password', $admin->fresh()->password))->toBeTrue();
});

it('does not email a reset link for an unknown admin', function () {
    Mail::fake();

    $this->post(route('admin.password.email'), ['email' => 'ghost@uniqueequitymarkets.com'])
        ->assertSessionHasErrors('email');

    Mail::assertNothingSent();
});
