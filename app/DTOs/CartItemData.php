<?php

namespace App\DTOs;

use App\Models\CartItem;

readonly class CartItemData
{
    public function __construct(
        public int $productId,
        public int $quantity,
        public ?string $productName = null,
        public ?string $productPrice = null,
    ) {
    }

    public static function fromModel(CartItem $cartItem): self
    {
        $product = $cartItem->relationLoaded('product') ? $cartItem->product : null;

        return new self(
            productId: $cartItem->product_id,
            quantity: $cartItem->quantity,
            productName: $product?->name,
            productPrice: $product?->price !== null ? (string) $product->price : null,
        );
    }

    public function lineTotal(): ?string
    {
        if ($this->productPrice === null) {
            return null;
        }

        return number_format((float) $this->productPrice * $this->quantity, 2, '.', '');
    }
}
