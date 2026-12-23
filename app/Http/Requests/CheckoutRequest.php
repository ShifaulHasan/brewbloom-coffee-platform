<?php

namespace App\Http\Requests;

use App\Services\SslCommerzService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Admin dokan chalay, order kore na
        return $this->user() && ! $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in(['cash', 'sslcommerz'])],
            'notes' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($this->input('payment_method') === 'sslcommerz' && ! app(SslCommerzService::class)->enabled()) {
                    $validator->errors()->add('payment_method', 'Online payment is not set up yet. Choose pay at the counter.');
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required' => 'Choose how you want to pay.',
            'notes.max' => 'Keep the note under 200 characters.',
        ];
    }
}