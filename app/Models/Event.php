<?php

namespace App\Models;

use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $title
 * @property string $location
 * @property Carbon $starts_at
 * @property int $capacity
 * @property bool $published
 */
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    protected $fillable = ['title', 'location', 'starts_at', 'capacity', 'published'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'capacity' => 'integer',
            'published' => 'boolean',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Počet registrací. Použije withCount/loadCount, pokud je už načtený. */
    public function registeredCount(): int
    {
        return $this->registrations_count ?? $this->registrations()->count();
    }

    public function remainingCapacity(): int
    {
        return max(0, $this->capacity - $this->registeredCount());
    }

    public function isFull(): bool
    {
        return $this->remainingCapacity() === 0;
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->lessThanOrEqualTo(now());
    }

    public function isOpenForRegistration(): bool
    {
        return $this->published && ! $this->hasStarted() && ! $this->isFull();
    }

    /** Akce, které smí vidět veřejnost v seznamu: publikované a budoucí. */
    public function scopePubliclyListed(Builder $query): Builder
    {
        return $query->where('published', true)->where('starts_at', '>', now());
    }

    /** Filtr podle měsíce ve formátu RRRR-MM. */
    public function scopeInMonth(Builder $query, string $month): Builder
    {
        $start = Carbon::createFromFormat('!Y-m', $month);

        return $query
            ->where('starts_at', '>=', $start)
            ->where('starts_at', '<', $start->copy()->addMonth());
    }
}
