<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Ukázková data pokrývají všechny stavy: volno, poslední místa, plno, nepublikováno, proběhlo.
     * Termíny se počítají od dneška, takže seznam není nikdy prázdný.
     */
    public function run(): void
    {
        // [název, místo, za kolik dní, hodina, kapacita, počet registrací, publikováno]
        $events = [
            ['Úvod do Laravelu', 'Praha', 6, 17, 20, 8, true],
            ['Večer deskových her', 'Brno', 11, 18, 12, 10, true],
            ['Kurz první pomoci', 'Olomouc', 19, 9, 8, 8, true],
            ['Jazzový koncert', 'Praha', 27, 20, 80, 31, true],
            ['Fotografická procházka', 'Plzeň', 38, 10, 15, 14, true],
            ['Přednáška o kyberbezpečnosti', 'Brno', 45, 16, 60, 12, true],
            ['Keramická dílna', 'Olomouc', 58, 14, 10, 3, true],
            ['Běžecký závod', 'Ostrava', 72, 9, 150, 47, true],
            ['Připravovaný letní festival', 'Praha', 90, 15, 300, 0, false],
            ['Podzimní setkání', 'Brno', -30, 17, 25, 18, true],
        ];

        foreach ($events as [$title, $location, $days, $hour, $capacity, $registered, $published]) {
            $event = Event::create([
                'title' => $title,
                'location' => $location,
                'starts_at' => now()->addDays($days)->setTime($hour, 0),
                'capacity' => $capacity,
                'published' => $published,
            ]);

            Registration::factory()->count($registered)->for($event)->create([
                'registered_at' => now()->subDays(max(1, 1 - $days)),
            ]);
        }
    }
}
