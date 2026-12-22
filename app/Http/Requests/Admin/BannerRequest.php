<?php

namespace App\Http\Requests\Admin;

use App\Models\Banner;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:80'],
            'subtitle' => ['nullable', 'string', 'max:160'],
            'button_text' => ['nullable', 'string', 'max:30'],
            'button_url' => ['nullable', 'required_with:button_text', Rule::in(array_keys(Banner::DESTINATIONS))],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.max' => 'Keep the headline under 80 characters so it fits the hero.',
            'subtitle.max' => 'Keep the supporting line under 160 characters.',
            'button_url.required_with' => 'Choose where the button goes.',
            'button_url.in' => 'Choose one of the destinations in the list.',
        ];
    }

    public function bannerData(): array
    {
        $v = $this->validated();

        return [
            'title' => $v['title'],
            'subtitle' => $v['subtitle'] ?? null,
            'button_text' => $v['button_text'] ?? null,
            'button_url' => ($v['button_text'] ?? null) ? $v['button_url'] : null,
            'sort_order' => (int) ($v['sort_order'] ?? 0),
            'is_active' => $this->boolean('is_active'),
        ];
    }
}