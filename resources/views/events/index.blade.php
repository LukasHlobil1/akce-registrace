@extends('layouts.app')

@section('title', 'Nadcházející akce')

@section('content')
    <h1>Nadcházející akce</h1>

    <form class="filters" method="get" action="{{ route('events.index') }}">
        <div class="field">
            <label for="month">Měsíc</label>
            <select id="month" name="month">
                <option value="">Všechny měsíce</option>
                @foreach ($months as $value => $label)
                    <option value="{{ $value }}" @selected($value === $month)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="field">
            <label for="location">Místo</label>
            <select id="location" name="location">
                <option value="">Všechna místa</option>
                @foreach ($locations as $item)
                    <option value="{{ $item }}" @selected($item === $location)>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Filtrovat</button>
        @if ($month || $location)
            <a class="btn" href="{{ route('events.index') }}">Zrušit filtr</a>
        @endif
    </form>

    @if ($events->isEmpty())
        <p class="panel empty">
            {{ $month || $location ? 'Filtru neodpovídá žádná akce. Zkuste jiný měsíc nebo místo.' : 'Momentálně nejsou vypsané žádné akce.' }}
        </p>
    @else
        <div class="event-grid">
            @foreach ($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
        {{ $events->links('partials.pagination') }}
    @endif
@endsection
