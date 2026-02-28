<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('store cart item requires product_id and quantity', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.store'), []);

    $response->assertSessionHasErrors(['product_id', 'quantity']);
});

test('store cart item product_id must exist', function (): void {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.store'), [
        'product_id' => 99999,
        'quantity' => 1,
    ]);

    $response->assertSessionHasErrors('product_id');
});

test('store cart item quantity must be at least 1', function (): void {
    $user = User::factory()->create();
    $product = Product::factory()->create();

    $response = $this->actingAs($user)->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 0,
    ]);

    $response->assertSessionHasErrors('quantity');
});
