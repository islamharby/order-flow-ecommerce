<?php

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('products index returns only in-stock products ordered by name', function (): void {
    Product::factory()->create(['name' => 'Banana', 'stock_quantity' => 5]);
    Product::factory()->create(['name' => 'Apple', 'stock_quantity' => 3]);
    Product::factory()->create(['name' => 'Out of stock', 'stock_quantity' => 0]);

    $response = $this->get(route('products.index'));

    $response->assertStatus(200);
    $response->assertViewIs('user.products.index');
    $response->assertViewHas('products');
    $products = $response->viewData('products');
    expect($products)->toHaveCount(2)
        ->and($products->first()->name)->toBe('Apple')
        ->and($products->last()->name)->toBe('Banana');
});
