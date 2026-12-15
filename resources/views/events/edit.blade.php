@extends('layouts.app')

@section('title', 'Úprava akce')

@section('content')
    <h1>Úprava akce</h1>
    <form class="panel form" method="post" action="{{ route('events.update', $event) }}" novalidate>
        @method('PUT')
        @include('events._form')
        <div class="actions">
            <button class="btn btn-primary">Uložit změny</button>
            <a class="btn" href="{{ route('admin.events.show', $event) }}">Zrušit</a>
        </div>
    </form>
@endsection
