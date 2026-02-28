<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest cannot access cart', function (): void {
    $response = $this->get(route('cart.show'));

    $response->assertRedirect(route('login'));
});

test('authenticated user can view empty cart', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get(route('cart.show'));

    $response->assertStatus(200);
    $response->assertViewIs('user.cart.show');
    $response->assertViewHas(['items', 'totalAmount']);
    expect($response->viewData('totalAmount'))->toBe(0.0);
});

test('authenticated user can add item to cart', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $response = $this->actingAs($user)->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $response->assertRedirect(route('cart.show'));
    $response->assertSessionHas('success', 'Item added to cart.');
    expect(CartItem::query()->where('user_id', $user->id)->count())->toBe(1);
});

test('cart store validates product_id and quantity', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.store'), [
        'product_id' => 99999,
        'quantity' => 0,
    ]);

    $response->assertSessionHasErrors(['product_id', 'quantity']);
});

test('authenticated user can update cart item quantity', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 10]);
    CartItem::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response = $this->actingAs($user)->put(route('cart.update', $product), [
        'quantity' => 5,
    ]);

    $response->assertRedirect(route('cart.show'));
    $item = CartItem::query()->where('user_id', $user->id)->where('product_id', $product->id)->first();
    expect($item->quantity)->toBe(5);
});

test('authenticated user can remove item from cart', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create(['stock_quantity' => 5]);
    CartItem::query()->create([
        'user_id' => $user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $response = $this->actingAs($user)->delete(route('cart.destroy', $product));

    $response->assertRedirect(route('cart.show'));
    expect(CartItem::query()->where('user_id', $user->id)->count())->toBe(0);
});
