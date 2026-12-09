<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

/*
|--------------------------------------------------------------------------
| Two-Factor Authentication Tests
|--------------------------------------------------------------------------
*/

// Helper to create a super admin with 2FA enabled
function createSuperAdminWith2FA(): array
{
    $google2fa = new Google2FA();
    $secret = $google2fa->generateSecretKey();

    $user = User::factory()->create([
        'role' => 'super-admin',
        'two_factor_secret' => $secret,
        'two_factor_enabled' => true,
    ]);

    return [$user, $secret];
}

// Helper to get login data with captcha
function loginData(string $email, string $password, array $extra = []): array
{
    return array_merge([
        'email' => $email,
        'password' => $password,
        'captcha' => '2', // We'll set captcha_answer in session
    ], $extra);
}

describe('Super Admin 2FA Login Flow', function () {

    test('super admin without 2FA can login normally', function () {
        $user = User::factory()->create([
            'role' => 'super-admin',
            'two_factor_enabled' => false,
        ]);

        $response = $this->withSession(['captcha_answer' => 2])
            ->post('/login', loginData($user->email, 'password'));

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    });

    test('super admin with 2FA enabled is redirected to challenge when no code provided', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->withSession(['captcha_answer' => 2])
            ->post('/login', loginData($user->email, 'password'));

        $response->assertRedirect(route('two-factor.challenge'));
        $this->assertGuest();
    });

    test('super admin with 2FA can login with valid code on login form', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $google2fa = new Google2FA();
        $validCode = $google2fa->getCurrentOtp($secret);

        $response = $this->withSession(['captcha_answer' => 2])
            ->post('/login', loginData($user->email, 'password', [
                'two_factor_code' => $validCode,
            ]));

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    });

    test('super admin with 2FA gets error for invalid code on login form', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->withSession(['captcha_answer' => 2])
            ->post('/login', loginData($user->email, 'password', [
                'two_factor_code' => '000000',
            ]));

        $response->assertSessionHasErrors('two_factor_code');
        $this->assertGuest();
    });
});

describe('2FA Challenge Page', function () {

    test('challenge page redirects to login without session data', function () {
        $response = $this->get('/two-factor-challenge');

        $response->assertRedirect(route('login'));
    });

    test('challenge page displays with valid session', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->withSession([
            'two_factor:user_id' => $user->id,
            'two_factor:remember' => false,
            'two_factor:expires' => now()->addMinutes(5)->timestamp,
        ])->get('/two-factor-challenge');

        $response->assertStatus(200);
        $response->assertViewIs('auth.two-factor-challenge');
    });

    test('challenge page redirects when session expired', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->withSession([
            'two_factor:user_id' => $user->id,
            'two_factor:remember' => false,
            'two_factor:expires' => now()->subMinutes(1)->timestamp,
        ])->get('/two-factor-challenge');

        $response->assertRedirect(route('login'));
    });

    test('valid code on challenge page completes login', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $google2fa = new Google2FA();
        $validCode = $google2fa->getCurrentOtp($secret);

        $response = $this->withSession([
            'two_factor:user_id' => $user->id,
            'two_factor:remember' => false,
            'two_factor:expires' => now()->addMinutes(5)->timestamp,
        ])->post('/two-factor-challenge', [
            'two_factor_code' => $validCode,
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
    });

    test('invalid code on challenge page shows error', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->withSession([
            'two_factor:user_id' => $user->id,
            'two_factor:remember' => false,
            'two_factor:expires' => now()->addMinutes(5)->timestamp,
        ])->post('/two-factor-challenge', [
            'two_factor_code' => '000000',
        ]);

        $response->assertSessionHasErrors('two_factor_code');
        $this->assertGuest();
    });
});

describe('Regular User Login (Unaffected by 2FA)', function () {

    test('regular user can login without 2FA requirement', function () {
        $user = User::factory()->create([
            'role' => 'user',
        ]);

        $response = $this->withSession(['captcha_answer' => 2])
            ->post('/login', loginData($user->email, 'password'));

        $response->assertRedirect(route('inovasi.saya', absolute: false));
        $this->assertAuthenticatedAs($user);
    });

    test('regular user with 2FA fields set still bypasses 2FA', function () {
        // Even if a regular user somehow has 2FA fields, they should not be challenged
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->create([
            'role' => 'user',
            'two_factor_secret' => $secret,
            'two_factor_enabled' => true,
        ]);

        $response = $this->withSession(['captcha_answer' => 2])
            ->post('/login', loginData($user->email, 'password'));

        $response->assertRedirect(route('inovasi.saya', absolute: false));
        $this->assertAuthenticatedAs($user);
    });
});

describe('2FA Setup and Management', function () {

    test('super admin can access 2FA setup page', function () {
        $user = User::factory()->create(['role' => 'super-admin']);

        $response = $this->actingAs($user)->get('/two-factor-setup');

        $response->assertStatus(200);
        $response->assertViewIs('profile.two-factor');
    });

    test('regular user cannot access 2FA setup page', function () {
        $user = User::factory()->create(['role' => 'user']);

        $response = $this->actingAs($user)->get('/two-factor-setup');

        $response->assertStatus(403);
    });

    test('super admin can generate 2FA secret', function () {
        $user = User::factory()->create([
            'role' => 'super-admin',
            'two_factor_enabled' => false,
        ]);

        $response = $this->actingAs($user)->post('/two-factor-setup/enable');

        $response->assertRedirect(route('two-factor.setup'));
        $response->assertSessionHas('status', 'two-factor-secret-generated');

        $user->refresh();
        expect($user->two_factor_secret)->not->toBeNull();
        expect($user->two_factor_enabled)->toBeFalse();
    });

    test('super admin can confirm and activate 2FA', function () {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->create([
            'role' => 'super-admin',
            'two_factor_secret' => $secret,
            'two_factor_enabled' => false,
        ]);

        $validCode = $google2fa->getCurrentOtp($secret);

        $response = $this->actingAs($user)->post('/two-factor-setup/confirm', [
            'two_factor_code' => $validCode,
        ]);

        $response->assertRedirect(route('two-factor.setup'));
        $response->assertSessionHas('success');

        $user->refresh();
        expect($user->two_factor_enabled)->toBeTrue();
    });

    test('super admin cannot activate 2FA with invalid code', function () {
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $user = User::factory()->create([
            'role' => 'super-admin',
            'two_factor_secret' => $secret,
            'two_factor_enabled' => false,
        ]);

        $response = $this->actingAs($user)->post('/two-factor-setup/confirm', [
            'two_factor_code' => '000000',
        ]);

        $response->assertRedirect(route('two-factor.setup'));
        $response->assertSessionHasErrors('two_factor_code');

        $user->refresh();
        expect($user->two_factor_enabled)->toBeFalse();
    });

    test('super admin can disable 2FA with password confirmation', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->actingAs($user)->post('/two-factor-setup/disable', [
            'password' => 'password',
        ]);

        $response->assertRedirect(route('two-factor.setup'));
        $response->assertSessionHas('success');

        $user->refresh();
        expect($user->two_factor_enabled)->toBeFalse();
        expect($user->two_factor_secret)->toBeNull();
    });

    test('super admin cannot disable 2FA with wrong password', function () {
        [$user, $secret] = createSuperAdminWith2FA();

        $response = $this->actingAs($user)->post('/two-factor-setup/disable', [
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('password');

        $user->refresh();
        expect($user->two_factor_enabled)->toBeTrue();
    });
});
