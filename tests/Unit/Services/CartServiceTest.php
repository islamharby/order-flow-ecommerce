<?php

use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->cartService = app(CartService::class);
});

test('listItems returns empty collection when cart is empty', function (): void {
    $this->actingAs($this->user);

    $items = $this->cartService->listItems();

    expect($items)->toBeInstanceOf(\Illuminate\Support\Collection::class)
        ->and($items->isEmpty())->toBeTrue();
});

test('addItem creates new cart item when product not in cart', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 5]);

    $this->cartService->addItem($product->id, 2);

    $cartItem = CartItem::query()
        ->where('user_id', $this->user->id)
        ->where('product_id', $product->id)
        ->first();
    expect($cartItem)->not->toBeNull()
        ->and($cartItem->quantity)->toBe(2);
});

test('addItem increments quantity when product already in cart', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 10]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->cartService->addItem($product->id, 3);

    $cartItem = CartItem::query()
        ->where('user_id', $this->user->id)
        ->where('product_id', $product->id)
        ->first();
    expect($cartItem->quantity)->toBe(4);
});

test('addItem does nothing when quantity is zero', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 5]);

    $this->cartService->addItem($product->id, 0);

    expect(CartItem::query()->where('user_id', $this->user->id)->count())->toBe(0);
});

test('addItem does nothing when quantity is negative', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 5]);

    $this->cartService->addItem($product->id, -1);

    expect(CartItem::query()->where('user_id', $this->user->id)->count())->toBe(0);
});

test('updateItem sets quantity when item exists', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 10]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $this->cartService->updateItem($product->id, 5);

    $cartItem = CartItem::query()
        ->where('user_id', $this->user->id)
        ->where('product_id', $product->id)
        ->first();
    expect($cartItem->quantity)->toBe(5);
});

test('updateItem removes item when quantity is zero', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 10]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $this->cartService->updateItem($product->id, 0);

    expect(CartItem::query()
        ->where('user_id', $this->user->id)
        ->where('product_id', $product->id)
        ->exists())->toBeFalse();
});

test('updateItem does nothing when item does not exist', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 10]);

    $this->cartService->updateItem($product->id, 3);

    expect(CartItem::query()->where('user_id', $this->user->id)->count())->toBe(0);
});

test('removeItem deletes cart item', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 5]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->cartService->removeItem($product->id);

    expect(CartItem::query()
        ->where('user_id', $this->user->id)
        ->where('product_id', $product->id)
        ->exists())->toBeFalse();
});

test('clear removes all cart items for user', function (): void {
    $this->actingAs($this->user);
    $p1 = Product::factory()->create(['stock_quantity' => 1]);
    $p2 = Product::factory()->create(['stock_quantity' => 1]);
    CartItem::query()->create(['user_id' => $this->user->id, 'product_id' => $p1->id, 'quantity' => 1]);
    CartItem::query()->create(['user_id' => $this->user->id, 'product_id' => $p2->id, 'quantity' => 1]);

    $this->cartService->clear();

    expect(CartItem::query()->where('user_id', $this->user->id)->count())->toBe(0);
});

test('listItems returns only current user cart items as CartItemData', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['name' => 'Item A', 'price' => 10, 'stock_quantity' => 5]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
    $otherUser = User::factory()->create();
    CartItem::query()->create([
        'user_id' => $otherUser->id,
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $items = $this->cartService->listItems();

    expect($items)->toHaveCount(1)
        ->and($items->first()->productId)->toBe($product->id)
        ->and($items->first()->quantity)->toBe(2)
        ->and($items->first()->productName)->toBe('Item A');
});
