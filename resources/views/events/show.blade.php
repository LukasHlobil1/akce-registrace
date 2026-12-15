@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <p><a href="{{ route('events.index') }}">Zpět na seznam akcí</a></p>

    <div class="detail">
        <section>
            <h1>{{ $event->title }}</h1>
            <dl class="facts">
                <div><dt>Kdy</dt><dd>{{ $event->starts_at->translatedFormat('l j. n. Y, G:i') }}</dd></div>
                <div><dt>Kde</dt><dd>{{ $event->location }}</dd></div>
                <div><dt>Kapacita</dt><dd><x-capacity :event="$event" /></dd></div>
            </dl>
        </section>

        <section class="panel">
            <h2>Registrace</h2>
            @if ($event->isOpenForRegistration())
                <form method="post" action="{{ route('events.registrations.store', $event) }}" novalidate>
                    @csrf
                    <x-field name="name" label="Jméno a příjmení" autocomplete="name" required maxlength="255" />
                    <x-field name="email" label="E-mail" type="email" autocomplete="email" required maxlength="255" />
                    <button class="btn btn-primary">Zaregistrovat se</button>
                </form>
            @elseif ($event->hasStarted())
                <p>Registrace je uzavřena, akce už začala.</p>
            @else
                <p>Registrace je uzavřena, kapacita akce je naplněna.</p>
            @endif
        </section>
    </div>
@endsection
