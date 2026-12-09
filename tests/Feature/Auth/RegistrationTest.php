<?php

// Registration is disabled (SSO-only). Verify the routes return 404.

test('registration screen is not available', function () {
    $response = $this->get('/register');

    $response->assertStatus(404);
});

test('new users cannot register directly', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertGuest();
    $response->assertStatus(404);
});
