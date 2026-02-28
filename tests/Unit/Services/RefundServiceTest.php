<?php

use App\Enums\OrderStatus;
use App\Exceptions\Order\OrderAlreadyRefundedException;
use App\Exceptions\Order\OrderNotRefundableException;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\RefundService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->user = User::factory()->create();
    $this->refundService = app(RefundService::class);
});

test('refund throws OrderAlreadyRefundedException when order is already refunded', function (): void {
    $product = Product::factory()->create(['stock_quantity' => 5, 'price' => 10]);
    $order = Order::query()->create([
        'user_id' => $this->user->id,
        'total_amount' => 50,
        'status' => OrderStatus::Refunded,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 5,
        'unit_price' => 10,
        'total_price' => 50,
    ]);

    $this->refundService->refund($order->id);
})->throws(OrderAlreadyRefundedException::class, 'Order has already been refunded.');

test('refund restores stock and sets order status to Refunded', function (): void {
    $product = Product::factory()->create(['stock_quantity' => 5, 'price' => 10]);
    $order = Order::query()->create([
        'user_id' => $this->user->id,
        'total_amount' => 50,
        'status' => OrderStatus::Completed,
    ]);
    $order->items()->create([
        'product_id' => $product->id,
        'quantity' => 5,
        'unit_price' => 10,
        'total_price' => 50,
    ]);

    $result = $this->refundService->refund($order->id);

    expect($result->status)->toBe(OrderStatus::Refunded);
    $product->refresh();
    expect($product->stock_quantity)->toBe(10);
});

test('refund with multiple items restores stock for each product', function (): void {
    $p1 = Product::factory()->create(['stock_quantity' => 10, 'price' => 10]);
    $p2 = Product::factory()->create(['stock_quantity' => 3, 'price' => 20]);
    $order = Order::query()->create([
        'user_id' => $this->user->id,
        'total_amount' => 70,
        'status' => OrderStatus::Completed,
    ]);
    $order->items()->create([
        'product_id' => $p1->id,
        'quantity' => 3,
        'unit_price' => 10,
        'total_price' => 30,
    ]);
    $order->items()->create([
        'product_id' => $p2->id,
        'quantity' => 2,
        'unit_price' => 20,
        'total_price' => 40,
    ]);

    $this->refundService->refund($order->id);

    $p1->refresh();
    $p2->refresh();
    expect($p1->stock_quantity)->toBe(13)
        ->and($p2->stock_quantity)->toBe(5);
});
