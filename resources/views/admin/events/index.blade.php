@extends('layouts.app')

@section('title', 'Správa akcí')

@section('content')
    <div class="page-head">
        <h1>Správa akcí</h1>
        <a class="btn btn-primary" href="{{ route('events.create') }}">Nová akce</a>
    </div>

    @if ($events->isEmpty())
        <p class="panel empty">Zatím tu není žádná akce. Vytvořte první.</p>
    @else
        <div class="panel table-scroll">
            <table>
                <thead>
                <tr><th>Název</th><th>Místo</th><th>Začátek</th><th>Obsazeno</th><th>Stav</th><th><span class="sr-only">Možnosti</span></th></tr>
                </thead>
                <tbody>
                @foreach ($events as $event)
                    <tr>
                        <td><a href="{{ route('admin.events.show', $event) }}">{{ $event->title }}</a></td>
                        <td>{{ $event->location }}</td>
                        <td class="nowrap">{{ $event->starts_at->format('j. n. Y G:i') }}</td>
                        <td class="nowrap">{{ $event->registeredCount() }} / {{ $event->capacity }}</td>
                        <td class="nowrap">{{ ! $event->published ? 'Nepublikováno' : ($event->hasStarted() ? 'Proběhlo' : 'Publikováno') }}</td>
                        <td><a class="btn btn-sm" href="{{ route('events.edit', $event) }}" aria-label="Upravit akci {{ $event->title }}">Upravit</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        {{ $events->links('partials.pagination') }}
    @endif
@endsection
