@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <p><a href="{{ route('admin.events.index') }}">Zpět na správu akcí</a></p>

    <div class="page-head">
        <h1>{{ $event->title }}</h1>
        <div class="actions">
            @if ($event->published)
                <a class="btn" href="{{ route('events.show', $event) }}">Veřejný detail</a>
            @endif
            <a class="btn" href="{{ route('events.edit', $event) }}">Upravit</a>
            <form method="post" action="{{ route('events.destroy', $event) }}"
                  onsubmit="return confirm('Opravdu smazat akci i se všemi registracemi?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Smazat</button>
            </form>
        </div>
    </div>

    <dl class="facts panel">
        <div><dt>Kdy</dt><dd>{{ $event->starts_at->translatedFormat('l j. n. Y, G:i') }}</dd></div>
        <div><dt>Kde</dt><dd>{{ $event->location }}</dd></div>
        <div><dt>Stav</dt><dd>{{ $event->published ? 'Publikováno' : 'Nepublikováno' }}</dd></div>
        <div><dt>Kapacita</dt><dd><x-capacity :event="$event" /></dd></div>
    </dl>

    <h2>Registrovaní návštěvníci ({{ $registrations->count() }})</h2>
    @if ($registrations->isEmpty())
        <p class="panel empty">Zatím se nikdo nezaregistroval.</p>
    @else
        <div class="panel table-scroll">
            <table>
                <thead><tr><th>Jméno</th><th>E-mail</th><th>Registrováno</th></tr></thead>
                <tbody>
                @foreach ($registrations as $registration)
                    <tr>
                        <td>{{ $registration->name }}</td>
                        <td>{{ $registration->email }}</td>
                        <td class="nowrap">{{ $registration->registered_at->format('j. n. Y G:i') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
