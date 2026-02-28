<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $product = $this->route('product');
        $max = $product?->stock_quantity ?? 0;

        return [
            'quantity' => ['required', 'integer', 'min:0', 'max:' . max(0, $max)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $product = $this->route('product');

        return [
            'quantity.max' => $product
                ? sprintf('Quantity cannot exceed available stock (%d) for "%s".', $product->stock_quantity, $product->name)
                : 'Quantity exceeds available stock.',
        ];
    }
}

