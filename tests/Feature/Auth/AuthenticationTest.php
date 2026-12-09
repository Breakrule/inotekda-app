<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200);
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $this->assertAuthenticated();
    // Regular users are redirected to inovasi.saya
    $response->assertRedirect(route('inovasi.saya', absolute: false));
});

test('super admin is redirected to dashboard after login', function () {
    $admin = User::factory()->create([
        'role' => 'super-admin',
    ]);

    $response = $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
            'captcha' => 10,
        ]);

    $this->assertAuthenticated();
    // Super admin is redirected to dashboard
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->withSession(['captcha_answer' => 10])
        ->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
            'captcha' => 10,
        ]);

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
