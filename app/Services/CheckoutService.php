<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\Order\EmptyCartException;
use App\Exceptions\Order\InsufficientStockException;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
    ) {
    }

    public function checkout(): Order
    {
        return DB::transaction(function (): Order {
          
            $cartItems = CartItem::query()
                ->where('user_id', auth()->id())
                ->with('product')
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw new EmptyCartException('Cart is empty.');
            }

            $productIds = $cartItems->pluck('product_id')->all();
          
            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);

                if ($product === null) {
                    throw new InsufficientStockException('One of the products in the cart no longer exists.');
                }

                if ($product->stock_quantity < $cartItem->quantity) {
                    throw new InsufficientStockException(sprintf(
                        'Insufficient stock for product "%s". Requested %d, available %d.',
                        $product->name,
                        $cartItem->quantity,
                        $product->stock_quantity,
                    ));
                }
            }

            $totalAmount = 0;

            foreach ($cartItems as $cartItem) {
                $product = $products->get($cartItem->product_id);

                if ($product === null) {
                    continue;
                }

                $product->stock_quantity -= $cartItem->quantity;
                $product->save();

                $unitPrice = $product->price;
                $lineTotal = $unitPrice * $cartItem->quantity;

                $totalAmount += $lineTotal;
            }

            $order = Order::query()->create([
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'status' => OrderStatus::Completed,
            ]);

            $order->items()->createMany(
                $cartItems->map(static function (CartItem $cartItem) use ($products): array {
                    $product = $products->get($cartItem->product_id);

                    $unitPrice = $product?->price ?? 0;
                    $lineTotal = $unitPrice * $cartItem->quantity;

                    return [
                        'product_id' => $cartItem->product_id,
                        'quantity' => $cartItem->quantity,
                        'unit_price' => $unitPrice,
                        'total_price' => $lineTotal,
                    ];
                })->all(),
            );

            $this->cartService->clear();

            return $order->load('items.product');
        });
    }
}

