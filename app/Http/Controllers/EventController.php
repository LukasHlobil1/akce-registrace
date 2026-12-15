<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventFilterRequest;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class EventController extends Controller
{
    /** Veřejný seznam publikovaných budoucích akcí s filtrem podle měsíce a místa. */
    public function index(EventFilterRequest $request): View
    {
        $month = $request->validated('month');
        $location = $request->validated('location');

        $events = Event::query()
            ->publiclyListed()
            ->withCount('registrations')
            ->when($month, fn ($query) => $query->inMonth($month))
            ->when($location, fn ($query) => $query->where('location', $location))
            ->orderBy('starts_at')
            ->orderBy('id')
            ->paginate(9)
            ->withQueryString();

        // Filtry nabízejí jen měsíce a místa, ve kterých se opravdu něco koná.
        $months = Event::query()->publiclyListed()->orderBy('starts_at')->pluck('starts_at')
            ->mapWithKeys(fn (Carbon $date) => [$date->format('Y-m') => $date->translatedFormat('F Y')]);
        $locations = Event::query()->publiclyListed()->distinct()->orderBy('location')->pluck('location');

        return view('events.index', compact('events', 'months', 'locations', 'month', 'location'));
    }

    /** Veřejný detail. Nepublikovaná akce se tváří, že neexistuje. */
    public function show(Event $event): View
    {
        abort_unless($event->published, 404);

        $event->loadCount('registrations');

        return view('events.show', compact('event'));
    }

    public function create(): View
    {
        return view('events.create', ['event' => new Event]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $event = Event::create($request->validated());

        return redirect()->route('admin.events.show', $event)
            ->with('success', "Akce „{$event->title}“ byla vytvořena.");
    }

    public function edit(Event $event): View
    {
        return view('events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        return redirect()->route('admin.events.show', $event)
            ->with('success', 'Akce byla upravena.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', "Akce „{$event->title}“ byla smazána.");
    }
}
