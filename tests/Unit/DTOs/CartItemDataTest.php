<?php

use App\DTOs\CartItemData;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
});

test('fromModel creates CartItemData with product loaded', function (): void {
    $product = Product::factory()->create([
        'name' => 'Test Product',
        'price' => 19.99,
        'stock_quantity' => 10,
    ]);
    $cartItem = CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 3,
    ]);
    $cartItem->setRelation('product', $product);

    $dto = CartItemData::fromModel($cartItem);

    expect($dto->productId)->toBe($product->id)
        ->and($dto->quantity)->toBe(3)
        ->and($dto->productName)->toBe('Test Product')
        ->and($dto->productPrice)->toBe('19.99');
});

test('lineTotal returns formatted total when productPrice is set', function (): void {
    $dto = new CartItemData(
        productId: 1,
        quantity: 2,
        productName: 'Foo',
        productPrice: '10.50',
    );

    expect($dto->lineTotal())->toBe('21.00');
});

test('lineTotal returns null when productPrice is null', function (): void {
    $dto = new CartItemData(
        productId: 1,
        quantity: 2,
        productName: 'Foo',
        productPrice: null,
    );

    expect($dto->lineTotal())->toBeNull();
});
