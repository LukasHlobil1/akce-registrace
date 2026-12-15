<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistrationRequest;
use App\Models\Event;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    public function store(RegistrationRequest $request, Event $event, RegistrationService $service): RedirectResponse
    {
        abort_unless($event->published, 404);

        $registration = $service->register($event, $request->validated('name'), $request->validated('email'));

        return redirect()->route('events.show', $event)
            ->with('success', "Registrace proběhla úspěšně. Těšíme se na vás, {$registration->name}!");
    }
}
