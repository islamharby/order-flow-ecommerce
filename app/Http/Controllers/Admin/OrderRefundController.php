<?php

namespace App\Http\Controllers\Admin;

use App\Exceptions\Order\OrderException;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\RefundService;
use Illuminate\Http\RedirectResponse;

class OrderRefundController extends Controller
{
    public function __construct(
        private readonly RefundService $refundService,
    ) {
    }

    public function __invoke(Order $order): RedirectResponse
    {
        try {
            $this->refundService->refund($order->id);
        } catch (OrderException $exception) {
            return redirect()->route('admin.orders.index')
                ->with('error', $exception->getMessage());
        }

        return redirect()->route('admin.orders.index')
            ->with('success', 'Order refunded.');
    }
}

