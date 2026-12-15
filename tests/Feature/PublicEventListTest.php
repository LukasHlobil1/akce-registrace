<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class PublicEventListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2027-01-10 12:00'));
    }

    public function test_home_page_redirects_to_event_list(): void
    {
        $this->get('/')->assertRedirect('/events');
    }

    public function test_list_shows_only_published_future_events(): void
    {
        Event::factory()->create(['title' => 'Budoucí publikovaná']);
        Event::factory()->unpublished()->create(['title' => 'Tajná příprava']);
        Event::factory()->past()->create(['title' => 'Minulá akce']);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Budoucí publikovaná')
            ->assertDontSee('Tajná příprava')
            ->assertDontSee('Minulá akce');
    }

    public function test_unpublished_event_detail_is_not_public(): void
    {
        $event = Event::factory()->unpublished()->create();

        $this->get(route('events.show', $event))->assertNotFound();
    }

    public function test_events_are_filtered_by_month_including_its_edges(): void
    {
        Event::factory()->create(['title' => 'Konec ledna', 'starts_at' => '2027-01-31 23:59']);
        Event::factory()->create(['title' => 'Začátek února', 'starts_at' => '2027-02-01 00:00']);
        Event::factory()->create(['title' => 'Konec února', 'starts_at' => '2027-02-28 23:59']);
        Event::factory()->create(['title' => 'Začátek března', 'starts_at' => '2027-03-01 00:00']);

        $this->get(route('events.index', ['month' => '2027-02']))
            ->assertSee('Začátek února')
            ->assertSee('Konec února')
            ->assertDontSee('Konec ledna')
            ->assertDontSee('Začátek března');
    }

    public function test_events_are_filtered_by_location_and_filters_combine(): void
    {
        Event::factory()->create(['title' => 'Únor Brno', 'location' => 'Brno', 'starts_at' => '2027-02-10 18:00']);
        Event::factory()->create(['title' => 'Březen Brno', 'location' => 'Brno', 'starts_at' => '2027-03-10 18:00']);
        Event::factory()->create(['title' => 'Únor Praha', 'location' => 'Praha', 'starts_at' => '2027-02-10 18:00']);

        $this->get(route('events.index', ['location' => 'Brno']))
            ->assertSee('Únor Brno')->assertSee('Březen Brno')->assertDontSee('Únor Praha');

        $this->get(route('events.index', ['location' => 'Brno', 'month' => '2027-02']))
            ->assertSee('Únor Brno')->assertDontSee('Březen Brno')->assertDontSee('Únor Praha');
    }

    public function test_invalid_month_returns_to_unfiltered_list(): void
    {
        $this->get(route('events.index', ['month' => 'nesmysl']))->assertRedirect(route('events.index'));
    }

    public function test_card_shows_remaining_capacity(): void
    {
        Event::factory()->has(Registration::factory()->count(3))->create(['capacity' => 5]);

        $this->get(route('events.index'))->assertSee('Zbývají 2 místa');
    }
}
