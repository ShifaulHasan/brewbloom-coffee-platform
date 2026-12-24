<?php

namespace App\Http\Requests;

use App\Services\ReservationService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Admin dokan chalay, table book kore na
        return $this->user() && ! $this->user()->isAdmin();
    }

    public function rules(): array
    {
        $service = app(ReservationService::class);

        return [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:' . $service->maxDate()],
            'start' => ['required', 'date_format:H:i', Rule::in($service->slotStarts())],
            'guests' => ['required', 'integer', 'min:1', 'max:20'],
            'table_id' => ['required', 'integer', 'exists:restaurant_tables,id'],
            'note' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.after_or_equal' => 'Pick today or a later day.',
            'date.before_or_equal' => 'You can book up to ' . config('brewbloom.reservation.max_days_ahead') . ' days ahead.',
            'start.in' => 'Choose one of the listed time slots.',
            'table_id.required' => 'Choose a table.',
            'note.max' => 'Keep the note under 200 characters.',
        ];
    }
}