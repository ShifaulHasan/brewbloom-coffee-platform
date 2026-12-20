<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ! $this->user()?->isAdmin();
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(response()->json([
            'message' => 'Admin accounts manage the shop and cannot place orders. Sign in with a customer account to order.',
        ], 403));
    }

    public function rules(): array
    {
        $option = fn (string $type) => Rule::exists('customization_options', 'id')
            ->where('type', $type)
            ->where('is_active', true);

        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size_id' => ['nullable', 'integer', $option('size')],
            'milk_id' => ['nullable', 'integer', $option('milk')],
            'sugar_id' => ['nullable', 'integer', $option('sugar')],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.exists' => 'This item is no longer on the menu.',
            'size_id.exists' => 'That size is not available. Please pick another.',
            'milk_id.exists' => 'That milk type is not available. Please pick another.',
            'sugar_id.exists' => 'That sugar level is not available. Please pick another.',
            'quantity.max' => 'You can order up to 10 of the same cup at a time.',
        ];
    }
}
