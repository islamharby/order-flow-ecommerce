<?php

use App\Enums\OrderStatus;
use App\Exceptions\Order\EmptyCartException;
use App\Exceptions\Order\InsufficientStockException;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CheckoutService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->checkoutService = app(CheckoutService::class);
});

test('checkout throws EmptyCartException when cart is empty', function (): void {
    $this->actingAs($this->user);

    $this->checkoutService->checkout();
})->throws(EmptyCartException::class, 'Cart is empty.');

test('checkout throws InsufficientStockException when product stock is less than cart quantity', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 2, 'price' => 10]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    $this->checkoutService->checkout();
})->throws(InsufficientStockException::class);

test('checkout creates order and order items and clears cart', function (): void {
    $this->actingAs($this->user);
    $product = Product::factory()->create(['stock_quantity' => 10, 'price' => 25.50]);
    CartItem::query()->create([
        'user_id' => $this->user->id,
        'product_id' => $product->id,
        'quantity' => 2,
    ]);

    $order = $this->checkoutService->checkout();

    expect($order)->toBeInstanceOf(Order::class)
        ->and($order->user_id)->toBe($this->user->id)
        ->and($order->status)->toBe(OrderStatus::Completed)
        ->and((float) $order->total_amount)->toBe(51.0)
        ->and($order->items)->toHaveCount(1)
        ->and($order->items->first()->quantity)->toBe(2)
        ->and($order->items->first()->unit_price)->toBe('25.50');
    expect(CartItem::query()->where('user_id', $this->user->id)->count())->toBe(0);
    $product->refresh();
    expect($product->stock_quantity)->toBe(8);
});

test('checkout decrements product stock correctly for multiple items', function (): void {
    $this->actingAs($this->user);
    $p1 = Product::factory()->create(['stock_quantity' => 10, 'price' => 10]);
    $p2 = Product::factory()->create(['stock_quantity' => 5, 'price' => 20]);
    CartItem::query()->create(['user_id' => $this->user->id, 'product_id' => $p1->id, 'quantity' => 3]);
    CartItem::query()->create(['user_id' => $this->user->id, 'product_id' => $p2->id, 'quantity' => 2]);

    $order = $this->checkoutService->checkout();

    expect((float) $order->total_amount)->toBe(70.0) // 3*10 + 2*20
        ->and($order->items)->toHaveCount(2);
    $p1->refresh();
    $p2->refresh();
    expect($p1->stock_quantity)->toBe(7)
        ->and($p2->stock_quantity)->toBe(3);
});
