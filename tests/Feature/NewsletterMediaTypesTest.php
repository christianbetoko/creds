<?php

namespace Tests\Feature;

use App\Mail\NewsletterMail;
use App\Mail\SubmissionMail;
use App\Models\Entreprise;
use App\Models\Event;
use App\Models\MediaItem;
use App\Models\MediaType;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Services\NewsletterSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class NewsletterMediaTypesTest extends TestCase
{
    use RefreshDatabase;

    public function test_newsletter_is_sent_to_active_subscribers_and_unsubscribe_works(): void
    {
        Mail::fake();

        NewsletterSubscriber::create(['email' => 'a@example.com', 'status' => 'subscribed', 'unsubscribe_token' => 'tok-a']);
        NewsletterSubscriber::create(['email' => 'b@example.com', 'status' => 'unsubscribed', 'unsubscribe_token' => 'tok-b']);
        NewsletterSubscriber::create(['email' => 'c@example.com', 'status' => 'subscribed', 'unsubscribe_token' => 'tok-c']);

        $campaign = NewsletterCampaign::create(['subject' => 'Bulletin', 'body' => '<p>Bonjour</p>']);
        app(NewsletterSender::class)->send($campaign);

        Mail::assertSent(NewsletterMail::class, 2);
        Mail::assertNotSent(NewsletterMail::class, fn ($m) => $m->hasTo('b@example.com'));
        $this->assertSame('sent', $campaign->fresh()->status);
        $this->assertSame(2, $campaign->fresh()->recipients_count);

        $this->get(route('newsletter.unsubscribe', 'tok-a'))->assertOk()->assertSee('Désabonnement confirmé');
        $this->assertSame('unsubscribed', NewsletterSubscriber::where('email', 'a@example.com')->value('status'));
        $this->get(route('newsletter.unsubscribe', 'inconnu'))->assertOk()->assertSee('Lien invalide');
    }

    public function test_media_types_are_managed_in_database(): void
    {
        MediaType::create(['slug' => 'webinaire', 'name' => 'Webinaires', 'icon' => 'ri-live-line', 'sort_order' => 9]);
        MediaItem::create(['type' => 'webinaire', 'title' => 'Session Zeta', 'is_published' => true]);
        MediaType::where('slug', 'video')->update(['is_active' => false]);

        $this->get(route('navigation.medias'))->assertOk()->assertSee('Webinaires')->assertSee('Session Zeta')
            ->assertDontSee('Vidéos');
    }

    public function test_event_registration_sends_confirmation(): void
    {
        Mail::fake();
        Entreprise::first()?->update(['email' => 'equipe@creds.test']);

        $event = Event::create([
            'title' => 'Atelier', 'slug' => 'atelier', 'event_type' => 'atelier',
            'starts_at' => now()->addWeek(), 'registration_enabled' => true, 'is_published' => true,
        ]);

        Livewire::test(\App\Livewire\EventRegistrationForm::class, ['event' => $event])
            ->set('name', 'Paul')->set('email', 'paul@example.com')
            ->call('submit')->assertHasNoErrors();

        Mail::assertSent(SubmissionMail::class, fn ($m) => $m->hasTo('paul@example.com') && str_contains(implode(' ', $m->lines), 'Atelier'));
    }
}
