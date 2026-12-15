@csrf
<x-field name="title" label="Název" :value="$event->title" required maxlength="255" />
<x-field name="location" label="Místo" :value="$event->location" required maxlength="255" />
<div class="field-row">
    <x-field name="starts_at" label="Začátek" type="datetime-local" :value="$event->starts_at?->format('Y-m-d\TH:i')" required />
    <x-field name="capacity" label="Kapacita" type="number" :value="$event->capacity" required min="1" step="1" />
</div>
<div class="field">
    <input type="hidden" name="published" value="0">
    <label class="check">
        <input type="checkbox" name="published" value="1" @checked(old('published', $event->published))>
        Publikovat akci na veřejném seznamu
    </label>
    @error('published')
        <p class="error">{{ $message }}</p>
    @enderror
</div>
