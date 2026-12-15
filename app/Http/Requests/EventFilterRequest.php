<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EventFilterRequest extends FormRequest
{
    // Neplatný filtr v adrese vrátí návštěvníka na nefiltrovaný seznam.
    protected $redirectRoute = 'events.index';

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'month' => ['nullable', 'string', 'date_format:Y-m'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
