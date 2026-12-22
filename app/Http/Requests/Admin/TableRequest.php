<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:50', Rule::unique('restaurant_tables', 'name')->ignore($this->route('table'))],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'A table with this name already exists.',
            'capacity.max' => 'A table can seat up to 20 guests.',
        ];
    }

    public function tableData(): array
    {
        return [
            'name' => $this->validated('name'),
            'capacity' => (int) $this->validated('capacity'),
            'is_active' => $this->boolean('is_active'),
        ];
    }
}