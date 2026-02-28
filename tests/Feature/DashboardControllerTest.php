<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot access dashboard', function (): void {
    $response = $this->get(route('user.dashboard'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can access dashboard', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('user.dashboard'));

    $response->assertStatus(200);
    $response->assertViewIs('user.dashboard');
});
