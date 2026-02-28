<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest can see login form', function (): void {
    $response = $this->get(route('login'));

    $response->assertStatus(200);
    $response->assertViewIs('auth.login');
});

test('authenticated user is redirected from login', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('login'));

    $response->assertRedirect();
    // Guest middleware redirects authenticated users; destination may be home or dashboard
    expect($response->getTargetUrl())->not->toContain('/login');
});

test('authenticated admin is redirected from login', function (): void {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('login'));

    $response->assertRedirect();
    expect($response->getTargetUrl())->not->toContain('/login');
});

test('user can login with valid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'test@example.com',
    ]);

    $response = $this->post(route('login'), [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $response->assertRedirect(route('user.dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('login fails with invalid credentials', function (): void {
    User::factory()->create(['email' => 'test@example.com']);

    $response = $this->post(route('login'), [
        'email' => 'test@example.com',
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrors('email');
    $response->assertRedirect();
    $this->assertGuest();
});

test('authenticated user can logout', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));
    $this->assertGuest();
});
