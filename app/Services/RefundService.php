<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\Order\OrderAlreadyRefundedException;
use App\Exceptions\Order\OrderNotRefundableException;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RefundService
{
    public function refund(int $orderId): Order
    {
        return DB::transaction(function () use ($orderId): Order {
          
            $order = Order::query()
                ->whereKey($orderId)
                ->lockForUpdate()
                ->with('items')
                ->firstOrFail();

            if ($order->status === OrderStatus::Refunded) {
                throw new OrderAlreadyRefundedException('Order has already been refunded.');
            }

            if ($order->status !== OrderStatus::Completed) {
                throw new OrderNotRefundableException('Only completed orders can be refunded.');
            }

            $productIds = $order->items->pluck('product_id')->unique()->all();

            $products = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($order->items as $item) {
                $product = $products->get($item->product_id);

                if ($product === null) {
                    continue;
                }

                $product->increment('stock_quantity', $item->quantity);
            }

            $order->status = OrderStatus::Refunded;
            $order->save();

            return $order->load('items.product');
        });
    }
}

