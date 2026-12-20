<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:120', Rule::unique('products', 'name')->ignore($product)],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'description' => ['nullable', 'string', 'max:500'],
            'base_price' => ['required', 'numeric', 'min:0', 'max:99999'],
            // Today's special chalu thakle special price dite-i hobe, ar ta sadharon daam-er cheye kom hote hobe
            'special_price' => ['nullable', 'required_if:is_special,1', 'numeric', 'min:0', 'lt:base_price'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
            'is_special' => ['nullable', 'boolean'],
            'is_customizable' => ['nullable', 'boolean'],
            'is_sold_out' => ['nullable', 'boolean'],
            'stock_note' => ['nullable', 'string', 'max:160'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'An item with this name already exists.',
            'special_price.required_if' => 'Enter a special price, or turn off Today’s special.',
            'special_price.lt' => 'The special price must be lower than the normal price.',
            'image.max' => 'The photo must be 2 MB or smaller.',
            'image.mimes' => 'Upload a JPG, PNG or WebP photo.',
        ];
    }

    /** Controller/Service-er jonno porishkar data */
    public function productData(): array
    {
        $v = $this->validated();
        $soldOut = $this->boolean('is_sold_out');

        return [
            'category_id' => $v['category_id'],
            'name' => $v['name'],
            'description' => $v['description'] ?? null,
            'base_price' => $v['base_price'],
            'special_price' => $v['special_price'] ?? null,
            'is_available' => $this->boolean('is_available'),
            'is_special' => $this->boolean('is_special') && isset($v['special_price']),
            'is_customizable' => $this->boolean('is_customizable'),
            'is_sold_out' => $soldOut,
            'stock_note' => $soldOut ? ($v['stock_note'] ?? null) : null,
        ];
    }
}