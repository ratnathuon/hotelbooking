<?php

use App\Enums\UserRole;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('user model role helpers identify admin, user, and owner roles', function () {
    $admin = User::factory()->admin()->create();
    $owner = User::factory()->owner()->create();
    $user = User::factory()->create();

    expect($admin->isAdmin())->toBeTrue()
        ->and($admin->canAccessBackend())->toBeTrue()
        ->and($admin->hasRole(UserRole::Admin))->toBeTrue()
        ->and($owner->isOwner())->toBeTrue()
        ->and($owner->canAccessBackend())->toBeTrue()
        ->and($owner->hasRole('admin', 'owner'))->toBeTrue()
        ->and($user->isUser())->toBeTrue()
        ->and($user->canAccessBackend())->toBeFalse()
        ->and($user->hasRole(UserRole::Admin))->toBeFalse();
});

test('newly registered users receive the user role', function () {
    $response = $this->post('/register', [
        'name' => 'New Guest',
        'email' => 'guest@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
    ]);

    $response->assertRedirect('/home');

    $registered = User::where('email', 'guest@example.com')->firstOrFail();

    expect($registered->role)->toBe(UserRole::User);
});

test('guests are redirected to login for protected backend routes', function () {
    $this->get(route('services.index'))->assertRedirect(route('login'));
    $this->get(route('users.index'))->assertRedirect(route('login'));
});

test('standard user role cannot access backend routes', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('services.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('room-types.index'))
        ->assertForbidden();

    $this->actingAs($user)
        ->get(route('users.index'))
        ->assertForbidden();
});

test('owner role can access hotel management routes but not admin user management', function () {
    $owner = User::factory()->owner()->create();

    $this->actingAs($owner)
        ->get(route('services.index'))
        ->assertOk();

    $this->actingAs($owner)
        ->get(route('room-types.index'))
        ->assertOk();

    $this->actingAs($owner)
        ->get(route('users.index'))
        ->assertForbidden();
});

test('admin role can access all backend routes and update user roles', function () {
    $admin = User::factory()->admin()->create();
    $targetUser = User::factory()->create();

    $this->actingAs($admin)
        ->get(route('services.index'))
        ->assertOk();

    $this->actingAs($admin)
        ->get(route('users.index'))
        ->assertOk()
        ->assertSee($targetUser->email);

    $this->actingAs($admin)
        ->patch(route('users.update_role', $targetUser), [
            'role' => UserRole::Owner->value,
        ])
        ->assertRedirect(route('users.index'));

    expect($targetUser->fresh()->role)->toBe(UserRole::Owner);

    $this->actingAs($admin)
        ->patch(route('users.update_role', $admin), [
            'role' => UserRole::User->value,
        ])
        ->assertSessionHasErrors('role');

    expect($admin->fresh()->role)->toBe(UserRole::Admin);
});

test('database seeder creates admin, owner, and user accounts', function () {
    $this->seed(DatabaseSeeder::class);

    expect(User::where('email', 'ratnathuon@gmail.com')->first()?->role)->toBe(UserRole::Admin)
        ->and(User::where('email', 'owner@example.com')->first()?->role)->toBe(UserRole::Owner)
        ->and(User::where('email', 'moysivelang@gmail.com')->first()?->role)->toBe(UserRole::User);
});
