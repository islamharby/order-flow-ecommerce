<?php

namespace App\Services;

use App\DTOs\CartItemData;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CartService
{
    public function listItems(): Collection
    {
        return CartItem::query()
            ->where('user_id', auth()->id())
            ->with('product')
            ->get()
            ->map(static fn (CartItem $item): CartItemData => CartItemData::fromModel($item));
    }

    public function addItem(int $productId, int $quantity): void
    {
        $product = Product::query()->findOrFail($productId);

        if ($quantity <= 0) {
            return;
        }

        $userId = auth()->id();

        DB::transaction(function () use ($userId, $productId, $quantity): void {
            $cartItem = CartItem::query()
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if ($cartItem !== null) {
                $cartItem->quantity += $quantity;
                $cartItem->save();
            } else {
                CartItem::query()->create([
                    'user_id' => $userId,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);
            }
        });
    }

    public function updateItem(int $productId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeItem($productId);

            return;
        }

        $userId = auth()->id();

        DB::transaction(function () use ($userId, $productId, $quantity): void {
            $cartItem = CartItem::query()
                ->where('user_id', $userId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if ($cartItem === null) {
                return;
            }

            $cartItem->quantity = $quantity;
            $cartItem->save();
        });
    }

    public function removeItem(int $productId): void
    {
        CartItem::query()
            ->where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->delete();
    }

    public function clear(): void
    {
        CartItem::query()
            ->where('user_id', auth()->id())
            ->delete();
    }
}

