@props(['event'])

{{-- Responzivní karta akce: na mobilu je datum nad obsahem, od 480 px vlevo vedle něj. --}}
<article {{ $attributes->class(['event-card', 'is-full' => $event->isFull()]) }}>
    <time class="event-date" datetime="{{ $event->starts_at->toIso8601String() }}">
        <span class="day">{{ $event->starts_at->format('j') }}.</span>
        <span class="month">{{ $event->starts_at->translatedFormat('M Y') }}</span>
        <span class="hour">{{ $event->starts_at->format('G:i') }}</span>
    </time>
    <div class="event-body">
        <h2><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h2>
        <p class="muted">{{ $event->location }}</p>
        <x-capacity :event="$event" />
    </div>
</article>
