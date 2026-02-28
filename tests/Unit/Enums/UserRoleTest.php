<?php

use App\Enums\UserRole;

test('UserRole has expected cases and values', function (): void {
    expect(UserRole::Admin->value)->toBe('admin')
        ->and(UserRole::User->value)->toBe('user');
});
