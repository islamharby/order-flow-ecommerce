<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin middleware allows admin user', function (): void {
    $admin = User::factory()->admin()->create();

    $response = $this->actingAs($admin)->get(route('admin.orders.index'));

    $response->assertStatus(200);
});

test('admin middleware blocks non-admin user with 403', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('admin.orders.index'));

    $response->assertStatus(403);
    $response->assertSee('Unauthorized');
});
