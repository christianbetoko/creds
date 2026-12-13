<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EventsTest extends TestCase
{
    use RefreshDatabase;

    private function event(array $attrs = []): Event
    {
        return Event::create($attrs + [
            'title' => 'Événement Test',
            'slug' => 'evenement-test',
            'event_type' => 'conference_publique',
            'starts_at' => now()->addDays(10),
            'is_published' => true,
        ]);
    }

    public function test_agenda_separates_upcoming_and_archive_and_hides_unpublished(): void
    {
        $this->get(route('navigation.agenda'))->assertOk()->assertSee('Aucun événement n’est programmé');

        $this->event(['title' => 'Futur Alpha', 'slug' => 'futur-alpha']);
        $this->event(['title' => 'Passé Beta', 'slug' => 'passe-beta', 'starts_at' => now()->subDays(20)]);
        $this->event(['title' => 'Brouillon Gamma', 'slug' => 'brouillon', 'is_published' => false]);

        $this->get(route('navigation.agenda'))
            ->assertOk()
            ->assertSee('Futur Alpha')
            ->assertSee('Passé Beta')
            ->assertDontSee('Brouillon Gamma');
    }

    public function test_conferences_page_only_lists_conference_types(): void
    {
        $this->event(['title' => 'Conf Publique', 'slug' => 'conf-publique']);
        $this->event(['title' => 'Webinaire Zeta', 'slug' => 'web-zeta', 'event_type' => 'webinaire']);

        $this->get(route('navigation.conferences'))
            ->assertOk()
            ->assertSee('Conf Publique')
            ->assertDontSee('Webinaire Zeta');
    }

    public function test_detail_page_ics_and_unpublished_404(): void
    {
        $event = $this->event();
        $this->event(['slug' => 'cache', 'is_published' => false]);

        $this->get(route('events.show', $event->slug))->assertOk()->assertSee('og:title', false);
        $this->get(route('events.ics', $event->slug))->assertOk()->assertSee('BEGIN:VEVENT');
        $this->get(route('events.show', 'cache'))->assertNotFound();
    }

    public function test_registration_is_stored_and_duplicates_rejected(): void
    {
        $event = $this->event();

        Livewire::test(\App\Livewire\EventRegistrationForm::class, ['event' => $event])
            ->set('name', 'Paul')->set('email', 'paul@example.com')
            ->call('submit')->assertHasNoErrors();

        $this->assertSame('pending', EventRegistration::first()->status);

        Livewire::test(\App\Livewire\EventRegistrationForm::class, ['event' => $event])
            ->set('name', 'Paul')->set('email', 'paul@example.com')
            ->call('submit')->assertHasErrors('email');

        $this->assertSame(1, EventRegistration::count());
    }
}
