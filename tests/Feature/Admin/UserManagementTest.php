<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

function userPayload(array $overrides = []): array
{
    return array_merge([
        'name' => 'New Admin',
        'email' => 'new@example.com',
        'password' => 'secret-pass-123',
        'password_confirmation' => 'secret-pass-123',
    ], $overrides);
}

test('guests cannot reach user management', function () {
    $user = User::factory()->create();

    $this->get('/admin/users')->assertRedirect('/login');
    $this->get('/admin/users/create')->assertRedirect('/login');
    $this->post('/admin/users', userPayload())->assertRedirect('/login');
    $this->get("/admin/users/{$user->id}/edit")->assertRedirect('/login');
    $this->put("/admin/users/{$user->id}", userPayload())->assertRedirect('/login');
    $this->delete("/admin/users/{$user->id}")->assertRedirect('/login');

    expect(User::count())->toBe(1);
});

test('users are listed without a delete button for yourself', function () {
    $me = User::factory()->create();
    $other = User::factory()->create();

    $this->actingAs($me)->get('/admin/users')
        ->assertOk()
        ->assertSee($me->email)
        ->assertSee($other->email)
        ->assertSee('data-delete-user="'.$other->id.'"', false)
        ->assertDontSee('data-delete-user="'.$me->id.'"', false);
});

test('create and edit forms render', function () {
    $me = User::factory()->create();

    $this->actingAs($me)->get('/admin/users/create')->assertOk();
    $this->actingAs($me)->get("/admin/users/{$me->id}/edit")->assertOk()->assertSee($me->email);
});

test('a created user can log in', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/users', userPayload())
        ->assertSessionHasNoErrors()
        ->assertRedirect('/admin/users');

    $this->post('/logout');
    $this->post('/login', ['email' => 'new@example.com', 'password' => 'secret-pass-123']);
    $this->assertAuthenticatedAs(User::firstWhere('email', 'new@example.com'));
});

test('creating a user rejects invalid input', function (array $overrides, string $field) {
    $me = User::factory()->create(['email' => 'taken@example.com']);

    $this->actingAs($me)->post('/admin/users', userPayload($overrides))->assertSessionHasErrors($field);
    expect(User::count())->toBe(1);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'invalid email' => [['email' => 'nope'], 'email'],
    'duplicate email' => [['email' => 'taken@example.com'], 'email'],
    'missing password' => [['password' => '', 'password_confirmation' => ''], 'password'],
    'unconfirmed password' => [['password_confirmation' => 'different'], 'password'],
    'short password' => [['password' => 'short', 'password_confirmation' => 'short'], 'password'],
]);

test('a blank password keeps the current one', function () {
    $user = User::factory()->create();

    $this->actingAs(User::factory()->create())
        ->put("/admin/users/{$user->id}", ['name' => 'Renamed', 'email' => $user->email, 'password' => '', 'password_confirmation' => ''])
        ->assertSessionHasNoErrors()
        ->assertRedirect('/admin/users');

    $user->refresh();
    expect($user->name)->toBe('Renamed')
        ->and(Hash::check('password', $user->password))->toBeTrue();
});

test('changing a password replaces it and invalidates remember-me logins', function () {
    $user = User::factory()->create();
    $token = $user->remember_token;

    $this->actingAs(User::factory()->create())
        ->put("/admin/users/{$user->id}", userPayload(['email' => $user->email]))
        ->assertSessionHasNoErrors();

    $user->refresh();
    expect(Hash::check('secret-pass-123', $user->password))->toBeTrue()
        ->and($user->remember_token)->not->toBe($token);
});

test('updating rejects an email used by someone else', function () {
    $me = User::factory()->create();
    $user = User::factory()->create();

    $this->actingAs($me)
        ->put("/admin/users/{$user->id}", ['name' => 'X', 'email' => $me->email])
        ->assertSessionHasErrors('email');
});

test('another user can be deleted', function () {
    $user = User::factory()->create();

    $this->actingAs(User::factory()->create())->delete("/admin/users/{$user->id}")->assertRedirect('/admin/users');
    $this->assertModelMissing($user);
});

test('you cannot delete your own account from user management', function () {
    $me = User::factory()->create();

    $this->actingAs($me)->delete("/admin/users/{$me->id}")
        ->assertRedirect('/admin/users')
        ->assertSessionHas('error');
    $this->assertModelExists($me);
});
