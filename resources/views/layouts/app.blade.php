<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="site-header">
    <div class="wrap">
        <a href="{{ route('events.index') }}" class="brand">Akce a registrace</a>
        <nav aria-label="Hlavní navigace">
            <a href="{{ route('events.index') }}" @if (request()->routeIs('events.index', 'events.show')) aria-current="page" @endif>Akce</a>
            <a href="{{ route('admin.events.index') }}" @if (request()->routeIs('admin.*', 'events.create', 'events.edit')) aria-current="page" @endif>Správa</a>
        </nav>
    </div>
</header>
<main class="wrap">
    @if (session('success'))
        <p class="flash flash-success" role="status">{{ session('success') }}</p>
    @endif
    @error('event')
        <p class="flash flash-error" role="alert">{{ $message }}</p>
    @enderror

    @yield('content')
</main>
</body>
</html>
