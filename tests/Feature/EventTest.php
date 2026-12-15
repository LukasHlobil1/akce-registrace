<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class EventTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, mixed> */
    private function validData(array $overrides = []): array
    {
        return [
            'title' => 'Jarní koncert',
            'location' => 'Praha',
            'starts_at' => now()->addMonth()->format('Y-m-d\TH:i'),
            'capacity' => 50,
            'published' => '1',
            ...$overrides,
        ];
    }

    public function test_event_can_be_created(): void
    {
        $response = $this->post(route('events.store'), $this->validData());

        $event = Event::sole();
        $response->assertRedirect(route('admin.events.show', $event));
        $this->assertSame('Jarní koncert', $event->title);
        $this->assertSame('Praha', $event->location);
        $this->assertSame(50, $event->capacity);
        $this->assertTrue($event->published);
    }

    public function test_event_without_published_flag_is_saved_as_unpublished(): void
    {
        $data = $this->validData();
        unset($data['published']);

        $this->post(route('events.store'), $data)->assertSessionHasNoErrors();

        $this->assertFalse(Event::sole()->published);
    }

    public function test_event_can_be_updated(): void
    {
        $event = Event::factory()->create();

        $this->put(route('events.update', $event), $this->validData(['title' => 'Nový název', 'published' => '0']))
            ->assertRedirect(route('admin.events.show', $event));

        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Nový název', 'published' => false]);
    }

    public function test_event_can_be_deleted_with_its_registrations(): void
    {
        $event = Event::factory()->has(Registration::factory()->count(2))->create();

        $this->delete(route('events.destroy', $event))->assertRedirect(route('admin.events.index'));

        $this->assertDatabaseCount('events', 0);
        $this->assertDatabaseCount('registrations', 0);
    }

    #[DataProvider('invalidEventData')]
    public function test_invalid_event_is_rejected(string $field, mixed $value): void
    {
        $this->post(route('events.store'), $this->validData([$field => $value]))
            ->assertSessionHasErrors($field);

        $this->assertDatabaseCount('events', 0);
    }

    /** @return array<string, array{string, mixed}> */
    public static function invalidEventData(): array
    {
        return [
            'chybí název' => ['title', ''],
            'chybí místo' => ['location', ''],
            'chybí začátek' => ['starts_at', ''],
            'neplatný začátek' => ['starts_at', 'včera večer'],
            'nulová kapacita' => ['capacity', 0],
            'záporná kapacita' => ['capacity', -5],
            'desetinná kapacita' => ['capacity', 1.5],
        ];
    }

    public function test_minimum_capacity_is_one(): void
    {
        $this->post(route('events.store'), $this->validData(['capacity' => 1]))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('events', ['capacity' => 1]);
    }

    public function test_capacity_cannot_drop_below_number_of_registrations(): void
    {
        $event = Event::factory()->has(Registration::factory()->count(3))->create(['capacity' => 5]);

        $this->put(route('events.update', $event), $this->validData(['capacity' => 2]))
            ->assertSessionHasErrors('capacity');
        $this->put(route('events.update', $event), $this->validData(['capacity' => 3]))
            ->assertSessionHasNoErrors();

        $this->assertSame(3, $event->fresh()->capacity);
    }

    public function test_admin_pages_render_and_show_unpublished_event_and_registrations(): void
    {
        $event = Event::factory()->unpublished()->has(Registration::factory(['email' => 'jana@example.com']))->create();

        $this->get(route('admin.events.index'))->assertOk()->assertSee($event->title)->assertSee('Nepublikováno');
        $this->get(route('admin.events.show', $event))->assertOk()->assertSee('jana@example.com');
        $this->get(route('events.create'))->assertOk();
        $this->get(route('events.edit', $event))->assertOk()->assertSee($event->title);
    }
}
