<?php

use App\Enums\OrderStatus;

test('OrderStatus has expected cases and values', function (): void {
    expect(OrderStatus::Completed->value)->toBe('completed')
        ->and(OrderStatus::Refunded->value)->toBe('refunded');
});

test('OrderStatus cases can be used in array_column for enum values', function (): void {
    $values = array_column(OrderStatus::cases(), 'value');

    expect($values)->toContain('completed', 'refunded')
        ->and($values)->toHaveCount(2);
});
