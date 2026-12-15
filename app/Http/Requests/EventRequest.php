<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    /** Nezaškrtnutý checkbox prohlížeč neposílá, proto se doplní jako false. */
    protected function prepareForValidation(): void
    {
        $this->merge(['published' => $this->input('published', false)]);
    }

    /** @return array<string, ValidationRule|array<mixed>|string> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['required', 'integer', 'min:'.$this->minimumCapacity(), 'max:1000000'],
            'published' => ['boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $minimum = $this->minimumCapacity();

        return $minimum > 1
            ? ['capacity.min' => "Kapacita nesmí být nižší než počet už registrovaných ({$minimum})."]
            : [];
    }

    /** Kapacita je nejméně 1 a při úpravě neklesne pod počet registrovaných. */
    private function minimumCapacity(): int
    {
        $event = $this->route('event');

        return $event instanceof Event ? max(1, $event->registeredCount()) : 1;
    }
}
