<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('update cart item quantity cannot exceed product stock', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 5, 'name' => 'Test Product']);
    CartItem::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response = $this->actingAs($user)->put(route('cart.update', $product), [
        'quantity' => 10,
    ]);

    $response->assertSessionHasErrors('quantity');
});

test('update cart item quantity can be zero', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 5]);
    CartItem::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response = $this->actingAs($user)->put(route('cart.update', $product), [
        'quantity' => 0,
    ]);

    $response->assertRedirect(route('cart.show'));
    expect(CartItem::query()->where('user_id', $user->id)->count())->toBe(0);
});
