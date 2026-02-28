<?php

namespace App\Http\Controllers\User;

use App\DTOs\CartItemData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {
    }

    public function show(): View
    {
        $items = $this->cartService->listItems();

        $totalAmount = $items->reduce(
            static function (float $carry, CartItemData $item): float {
                $lineTotal = $item->lineTotal();

                return $carry + ($lineTotal !== null ? (float) $lineTotal : 0);
            },
            0.0,
        );

        return view('user.cart.show', [
            'items' => $items,
            'totalAmount' => round($totalAmount, 2),
        ]);
    }

    public function store(StoreCartItemRequest $request): RedirectResponse
    {
        $this->cartService->addItem(
            productId: $request->integer('product_id'),
            quantity: $request->integer('quantity'),
        );

        return redirect()->route('cart.show')->with('success', 'Item added to cart.');
    }

    public function update(UpdateCartItemRequest $request, Product $product): RedirectResponse
    {
        $this->cartService->updateItem(
            productId: $product->id,
            quantity: $request->integer('quantity'),
        );

        return redirect()->route('cart.show');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cartService->removeItem($product->id);

        return redirect()->route('cart.show');
    }
}

