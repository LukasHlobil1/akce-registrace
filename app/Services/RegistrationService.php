<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    /**
     * Zaregistruje návštěvníka a pohlídá termín, duplicitní e-mail a kapacitu.
     *
     * Řádek akce se v transakci zamkne, aby dva současné požadavky
     * nemohly obsadit stejné poslední místo.
     *
     * @throws ValidationException
     */
    public function register(Event $event, string $name, string $email): Registration
    {
        try {
            return DB::transaction(function () use ($event, $name, $email) {
                $event = Event::query()->lockForUpdate()->findOrFail($event->id);

                if ($event->hasStarted()) {
                    $this->fail('event', 'Registrace je uzavřena, akce už začala.');
                }

                if ($event->registrations()->where('email', $email)->exists()) {
                    $this->failDuplicate();
                }

                if ($event->isFull()) {
                    $this->fail('event', 'Registrace je uzavřena, kapacita akce je naplněna.');
                }

                return $event->registrations()->create([
                    'name' => $name,
                    'email' => $email,
                    'registered_at' => now(),
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            // Pojistka: souběžný požadavek se stejným e-mailem zachytí unikátní index.
            $this->failDuplicate();
        }
    }

    private function failDuplicate(): never
    {
        $this->fail('email', 'Tento e-mail je na akci už registrován.');
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
