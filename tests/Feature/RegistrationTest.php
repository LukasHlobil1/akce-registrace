<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function register(Event $event, string $email = 'jana@example.com', string $name = 'Jana Nováková'): TestResponse
    {
        return $this->from(route('events.show', $event))
            ->post(route('events.registrations.store', $event), compact('name', 'email'));
    }

    public function test_visitor_can_register_from_event_detail(): void
    {
        $event = Event::factory()->create(['capacity' => 10]);

        $this->get(route('events.show', $event))->assertSee('Zaregistrovat se')->assertSee('Zbývá 10 míst');

        $this->register($event)->assertRedirect(route('events.show', $event))->assertSessionHasNoErrors();

        $registration = Registration::sole();
        $this->assertTrue($registration->event->is($event));
        $this->assertSame('jana@example.com', $registration->email);
        $this->assertNotNull($registration->registered_at);
        $this->get(route('events.show', $event))->assertSee('Zbývá 9 míst');
    }

    public function test_same_email_cannot_register_twice_for_one_event(): void
    {
        $event = Event::factory()->create();

        $this->register($event)->assertSessionHasNoErrors();
        $this->register($event)->assertSessionHasErrors('email');
        $this->register($event, 'JANA@Example.com')->assertSessionHasErrors('email');

        $this->assertDatabaseCount('registrations', 1);
    }

    public function test_same_email_can_register_for_different_events(): void
    {
        [$first, $second] = Event::factory()->count(2)->create();

        $this->register($first)->assertSessionHasNoErrors();
        $this->register($second)->assertSessionHasNoErrors();

        $this->assertDatabaseCount('registrations', 2);
    }

    public function test_registration_closes_when_capacity_is_full(): void
    {
        $event = Event::factory()->create(['capacity' => 2]);

        $this->register($event, 'prvni@example.com')->assertSessionHasNoErrors();
        $this->register($event, 'druhy@example.com')->assertSessionHasNoErrors();
        $this->register($event, 'treti@example.com')->assertSessionHasErrors('event');

        $this->assertDatabaseCount('registrations', 2);
        $this->get(route('events.show', $event))
            ->assertSee('kapacita akce je naplněna')
            ->assertDontSee('Zaregistrovat se');
    }

    public function test_cannot_register_for_unpublished_event(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->register($event)->assertNotFound();

        $this->assertDatabaseCount('registrations', 0);
    }

    public function test_cannot_register_for_past_event(): void
    {
        $event = Event::factory()->past()->create();

        $this->register($event)->assertSessionHasErrors('event');

        $this->assertDatabaseCount('registrations', 0);
        $this->get(route('events.show', $event))->assertOk()->assertDontSee('Zaregistrovat se');
    }

    #[DataProvider('invalidRegistrationData')]
    public function test_invalid_registration_is_rejected(string $field, string $name, string $email): void
    {
        $this->register(Event::factory()->create(), $email, $name)->assertSessionHasErrors($field);

        $this->assertDatabaseCount('registrations', 0);
    }

    /** @return array<string, array{string, string, string}> */
    public static function invalidRegistrationData(): array
    {
        return [
            'chybí jméno' => ['name', '', 'jana@example.com'],
            'chybí e-mail' => ['email', 'Jana', ''],
            'e-mail bez zavináče' => ['email', 'Jana', 'jana.example.com'],
            'e-mail bez domény' => ['email', 'Jana', 'jana@'],
        ];
    }
}
