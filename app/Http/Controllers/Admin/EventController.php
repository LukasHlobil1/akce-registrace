<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    /** Přehled všech akcí včetně nepublikovaných a proběhlých. */
    public function index(): View
    {
        $events = Event::query()
            ->withCount('registrations')
            ->orderByDesc('starts_at')
            ->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    /** Detail pro správce se seznamem registrovaných. */
    public function show(Event $event): View
    {
        $event->loadCount('registrations');
        $registrations = $event->registrations()->orderBy('registered_at')->orderBy('id')->get();

        return view('admin.events.show', compact('event', 'registrations'));
    }
}
