@extends('layouts.app')

@section('title', 'Nová akce')

@section('content')
    <h1>Nová akce</h1>
    <form class="panel form" method="post" action="{{ route('events.store') }}" novalidate>
        @include('events._form')
        <div class="actions">
            <button class="btn btn-primary">Vytvořit akci</button>
            <a class="btn" href="{{ route('admin.events.index') }}">Zrušit</a>
        </div>
    </form>
@endsection
