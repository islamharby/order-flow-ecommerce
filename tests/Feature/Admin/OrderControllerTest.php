<?php

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot access admin orders', function (): void {
    $response = $this->get(route('admin.orders.index'));

    $response->assertRedirect(route('login'));
});

test('regular user cannot access admin orders', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('admin.orders.index'));

    $response->assertStatus(403);
});

test('admin can view orders index', function (): void {
    $admin = User::factory()->admin()->create();
    Order::query()->create([
        'user_id' => $admin->id,
        'total_amount' => 100,
        'status' => \App\Enums\OrderStatus::Completed,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.orders.index'));

    $response->assertStatus(200);
    $response->assertViewIs('admin.orders.index');
    $response->assertViewHas('orders');
    expect($response->viewData('orders'))->toHaveCount(1);
});
