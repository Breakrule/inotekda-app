<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Honeypot Field Tests
|--------------------------------------------------------------------------
*/

test('login form rejects honeypot field when filled', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'website' => 'http://spam-site.com',
            'captcha' => 10,
        ]);

    $response->assertSessionHasErrors('website');
    $this->assertGuest();
});

test('login form accepts empty honeypot field', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'website' => '',
            'captcha' => 10,
        ]);

    $response->assertSessionHasNoErrors('website');
    $this->assertAuthenticated();
});

/*
|--------------------------------------------------------------------------
| Math CAPTCHA Tests
|--------------------------------------------------------------------------
*/

test('login page displays captcha field', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
    $response->assertSee('captcha');
    $response->assertSessionHas('captcha_a');
    $response->assertSessionHas('captcha_b');
    $response->assertSessionHas('captcha_answer');
});

test('captcha values are simple addition', function () {
    $this->get('/login');

    $a = session('captcha_a');
    $b = session('captcha_b');

    expect($a)->toBeBetween(1, 9);
    expect($b)->toBeBetween(1, 9);
    expect(session('captcha_answer'))->toBe($a + $b);
});

test('login rejects wrong captcha answer', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 99,
        ]);

    $response->assertSessionHasErrors('captcha');
    $this->assertGuest();
});

test('login rejects missing captcha', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

    $response->assertSessionHasErrors('captcha');
    $this->assertGuest();
});

test('login accepts correct captcha answer', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $response->assertSessionHasNoErrors('captcha');
    $this->assertAuthenticated();
});

/*
|--------------------------------------------------------------------------
| Email Verification Tests
|--------------------------------------------------------------------------
*/

test('unverified users cannot login', function () {
    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $response->assertRedirect(route('verification.notice'));
    $response->assertSessionHas('status', 'Silakan verifikasi email Anda terlebih dahulu.');
    $this->assertGuest();
});

test('verified users can login successfully', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $response->assertRedirect();
    $this->assertAuthenticated();
});

/*
|--------------------------------------------------------------------------
| Last Login Tracking Tests
|--------------------------------------------------------------------------
*/

test('last login timestamp is updated on successful login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'last_login_at' => null,
    ]);

    expect($user->last_login_at)->toBeNull();

    $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $user->refresh();
    expect($user->last_login_at)->not->toBeNull();
    expect($user->last_login_at->isToday())->toBeTrue();
});

test('last login IP is updated on successful login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'last_login_ip' => null,
    ]);

    expect($user->last_login_ip)->toBeNull();

    $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $user->refresh();
    expect($user->last_login_ip)->not->toBeNull();
});

/*
|--------------------------------------------------------------------------
| Password Strength Validation Tests
|--------------------------------------------------------------------------
*/

test('password must be at least 8 characters', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'short',
            'website' => '',
            'captcha' => 10,
        ]);

    $response->assertSessionHasErrors('password');
    $this->assertGuest();
});

test('password with 8 or more characters is accepted', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'password' => Hash::make('validpassword123'),
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'validpassword123',
            'website' => '',
            'captcha' => 10,
        ]);

    $response->assertSessionHasNoErrors('password');
    $this->assertAuthenticated();
});

/*
|--------------------------------------------------------------------------
| Role-Based Redirect Tests
|--------------------------------------------------------------------------
*/

test('super admin is redirected to dashboard after login', function () {
    $admin = User::factory()->create([
        'email_verified_at' => now(),
        'role' => 'super-admin',
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'website' => '',
            'captcha' => 10,
        ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
});

test('regular user is redirected to inovasi saya after login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'role' => 'user',
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'website' => '',
            'captcha' => 10,
        ]);

    $response->assertRedirect(route('inovasi.saya'));
    $this->assertAuthenticated();
});

/*
|--------------------------------------------------------------------------
| Activity Logging Tests
|--------------------------------------------------------------------------
*/

test('successful login is logged in activity log', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'website' => '',
            'captcha' => 10,
        ]);

    $this->assertDatabaseHas('activity_log', [
        'description' => 'User logged in successfully',
        'causer_id' => $user->id,
    ]);
});

test('logout is logged in activity log', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $this->actingAs($user)->post('/logout');

    $this->assertDatabaseHas('activity_log', [
        'description' => 'User logged out',
        'causer_id' => $user->id,
    ]);
});

/*
|--------------------------------------------------------------------------
| Rate Limiting Tests
|--------------------------------------------------------------------------
*/

test('login is rate limited after too many attempts', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    for ($i = 0; $i < 6; $i++) {
        $this->withSession(['captcha_answer' => 10])
            ->post('/login', [
                'email' => $user->email,
                'password' => 'wrongpassword',
                'captcha' => 10,
            ]);
    }

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'wrongpassword',
            'captcha' => 10,
        ]);

    $response->assertStatus(429);
});

/*
|--------------------------------------------------------------------------
| Session Security Tests
|--------------------------------------------------------------------------
*/

test('session is regenerated after login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $oldSessionId = session()->getId();

    $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'website' => '',
            'captcha' => 10,
        ]);

    expect(session()->getId())->not->toBe($oldSessionId);
});

test('CSRF token is regenerated after login', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    $oldToken = csrf_token();

    $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'website' => '',
            'captcha' => 10,
        ]);

    expect(csrf_token())->not->toBe($oldToken);
});