<?php

use App\Exceptions\Order\EmptyCartException;
use App\Exceptions\Order\InsufficientStockException;
use App\Exceptions\Order\OrderAlreadyRefundedException;
use App\Exceptions\Order\OrderException;
use App\Exceptions\Order\OrderNotRefundableException;

test('OrderException is RuntimeException', function (): void {
    $e = new OrderException('test');

    expect($e)->toBeInstanceOf(\RuntimeException::class)
        ->and($e->getMessage())->toBe('test');
});

test('EmptyCartException extends OrderException', function (): void {
    $e = new EmptyCartException('Cart is empty.');

    expect($e)->toBeInstanceOf(OrderException::class)
        ->and($e->getMessage())->toBe('Cart is empty.');
});

test('InsufficientStockException extends OrderException', function (): void {
    $e = new InsufficientStockException('Insufficient stock.');

    expect($e)->toBeInstanceOf(OrderException::class)
        ->and($e->getMessage())->toBe('Insufficient stock.');
});

test('OrderNotRefundableException extends OrderException', function (): void {
    $e = new OrderNotRefundableException('Only completed orders can be refunded.');

    expect($e)->toBeInstanceOf(OrderException::class);
});

test('OrderAlreadyRefundedException extends OrderException', function (): void {
    $e = new OrderAlreadyRefundedException('Order has already been refunded.');

    expect($e)->toBeInstanceOf(OrderException::class);
});
