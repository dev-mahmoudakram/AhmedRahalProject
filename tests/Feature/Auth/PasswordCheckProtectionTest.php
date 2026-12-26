<?php

use App\Models\User;

test('the profile page and email change require a recent password confirmation', function () {
    $user = User::factory()->create();
    $email = $user->email;
    $this->actingAs($user);

    $this->get('/profile')->assertRedirect('/confirm-password');
    $this->patch('/profile', ['name' => 'X', 'email' => 'attacker@example.com'])->assertRedirect('/confirm-password');

    expect($user->refresh()->email)->toBe($email);
});

test('password checks are rate limited', function (string $method, string $uri, array $data) {
    $this->actingAs(User::factory()->create());

    foreach (range(1, 6) as $ignored) {
        $this->call($method, $uri, $data)->assertRedirect();
    }

    $this->call($method, $uri, $data)->assertTooManyRequests();
})->with([
    'confirm password' => ['POST', '/confirm-password', ['password' => 'wrong']],
    'change password' => ['PUT', '/password', ['current_password' => 'wrong', 'password' => 'new-pass-123', 'password_confirmation' => 'new-pass-123']],
    'delete account' => ['DELETE', '/profile', ['password' => 'wrong']],
]);
