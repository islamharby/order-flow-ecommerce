<?php

namespace App\Http\Controllers\User;

use App\Exceptions\Order\OrderException;
use App\Http\Controllers\Controller;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CheckoutService $checkoutService,
    ) {
    }

    public function store(): RedirectResponse
    {
        try {
            $this->checkoutService->checkout();
        } catch (OrderException $exception) {
            return redirect()->route('cart.show')->with('error', $exception->getMessage());
        }

        return redirect()->route('user.dashboard')->with('success', 'Order placed successfully.');
    }
}

