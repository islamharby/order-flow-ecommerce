<?php

use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot checkout', function (): void {
    $response = $this->post(route('checkout.store'));

    $response->assertRedirect(route('login'));
});

test('checkout with empty cart redirects with error', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('checkout.store'));

    $response->assertRedirect(route('cart.show'));
    $response->assertSessionHas('error', 'Cart is empty.');
});

test('checkout with insufficient stock redirects with error', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 1, 'price' => 10]);
    CartItem::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    $response = $this->actingAs($user)->post(route('checkout.store'));

    $response->assertRedirect(route('cart.show'));
    $response->assertSessionHas('error');
});

test('successful checkout creates order and redirects to dashboard', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 25]);
    CartItem::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response = $this->actingAs($user)->post(route('checkout.store'));

    $response->assertRedirect(route('user.dashboard'));
    $response->assertSessionHas('success', 'Order placed successfully.');
    expect(Order::query()->where('user_id', $user->id)->count())->toBe(1);
    expect(CartItem::query()->where('user_id', $user->id)->count())->toBe(0);
});
