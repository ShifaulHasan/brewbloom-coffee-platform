<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'regex:/^01[3-9][0-9]{8}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter an 11 digit mobile number that starts with 01, for example 01712345678.',
        ];
    }
}