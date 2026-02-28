<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot refund order', function (): void {
    $user = User::factory()->create();
    $order = Order::query()->create([
        'user_id' => $user->id,
        'total_amount' => 50,
        'status' => OrderStatus::Completed,
    ]);

    $response = $this->post(route('admin.orders.refund', $order));

    $response->assertRedirect(route('login'));
});

test('regular user cannot refund order', function (): void {
    $user = User::factory()->create();
    $order = Order::query()->create([
        'user_id' => $user->id,
        'total_amount' => 50,
        'status' => OrderStatus::Completed,
    ]);

    $response = $this->actingAs($user)->post(route('admin.orders.refund', $order));

    $response->assertStatus(403);
});

test('admin can refund completed order', function (): void {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['stock_quantity' => 5, 'price' => 10]);
    $order = Order::query()->create([
        'user_id' => $admin->id,
        'total_amount' => 50,
        'status' => OrderStatus::Completed,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 5,
        'unit_price' => 10,
        'total_price' => 50,
    ]);

    $response = $this->actingAs($admin)->post(route('admin.orders.refund', $order));

    $response->assertRedirect(route('admin.orders.index'));
    $response->assertSessionHas('success', 'Order refunded.');
    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Refunded);
    $product->refresh();
    expect($product->stock_quantity)->toBe(10);
});

test('admin refunding already refunded order gets error', function (): void {
    $admin = User::factory()->admin()->create();
    $order = Order::query()->create([
        'user_id' => $admin->id,
        'total_amount' => 50,
        'status' => OrderStatus::Refunded,
    ]);

    $response = $this->actingAs($admin)->post(route('admin.orders.refund', $order));

    $response->assertRedirect(route('admin.orders.index'));
    $response->assertSessionHas('error', 'Order has already been refunded.');
});
