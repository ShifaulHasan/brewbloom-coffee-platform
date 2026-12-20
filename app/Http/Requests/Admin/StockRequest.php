<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'is_sold_out' => ['required', 'boolean'],
            'stock_note' => ['nullable', 'string', 'max:160'],
        ];
    }
}