@props(['event'])

@php($remaining = $event->remainingCapacity())

<div {{ $attributes->class(['capacity', 'full' => $remaining === 0]) }}>
    <progress max="{{ $event->capacity }}" value="{{ min($event->capacity, $event->registeredCount()) }}" aria-label="Obsazenost"></progress>
    <span><strong>{{ trans_choice('events.remaining', $remaining) }}</strong>{{ $remaining === 0 ? ', kapacita' : ' z' }} {{ $event->capacity }}</span>
</div>
