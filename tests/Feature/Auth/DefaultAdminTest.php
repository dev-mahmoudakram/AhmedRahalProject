<?php

use App\Models\User;

beforeEach(fn () => config(['admin' => [
    'name' => 'Site Owner',
    'email' => 'Owner@Example.com',
    'password' => 'from-env-123',
]]));

test('the first login creates the default admin from the environment', function () {
    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'from-env-123'])
        ->assertRedirect('/dashboard');

    $user = User::sole();
    $this->assertAuthenticatedAs($user);
    expect($user->name)->toBe('Site Owner')
        ->and($user->email)->toBe('owner@example.com')
        ->and($user->password)->not->toBe('from-env-123');
});

test('a wrong password does not log in as the default admin', function () {
    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'wrong']);
    $this->assertGuest();
});

test('the default admin is not created when any user already exists', function () {
    User::factory()->create();

    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'from-env-123']);
    $this->assertGuest();
    expect(User::count())->toBe(1);
});

test('nothing is created when the email or password is not configured', function (string $key, ?string $value) {
    config(["admin.$key" => $value]);

    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'from-env-123']);
    $this->assertGuest();
    expect(User::count())->toBe(0);
})->with([['email', null], ['email', ''], ['password', null], ['password', '']]);

test('changing the environment password later does not affect the account', function () {
    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'from-env-123']);
    $this->post('/logout');
    config(['admin.password' => 'another-one-456']);

    $this->post('/login', ['email' => 'owner@example.com', 'password' => 'another-one-456']);
    $this->assertGuest();
});
