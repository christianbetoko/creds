<?php

namespace Tests\Feature;

use App\Livewire\ContactPage;
use App\Mail\MessageConfirmationMail;
use App\Mail\MessageToCredsMail;
use App\Models\ContactMessage;
use App\Models\Entreprise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ContactPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_is_bound_to_livewire(): void
    {
        Livewire::test(ContactPage::class)
            ->assertSeeHtml('wire:submit="envoyer"')
            ->assertSeeHtml('wire:model.blur="first_name"')
            ->assertSeeHtml('wire:model.blur="last_name"')
            ->assertSeeHtml('wire:model.blur="email"')
            ->assertSeeHtml('wire:model.blur="message"')
            ->assertSeeHtml('wire:model="terms"');
    }

    public function test_valid_contact_form_saves_the_message_and_sends_both_emails(): void
    {
        Mail::fake();

        Entreprise::create([
            'name' => 'CREDS',
            'email' => 'contact@creds.test',
        ]);

        Livewire::test(ContactPage::class)
            ->set('first_name', 'Amina')
            ->set('last_name', 'Mukendi')
            ->set('email', 'amina@example.test')
            ->set('message', 'Bonjour, je souhaite obtenir des informations.')
            ->set('terms', true)
            ->call('envoyer')
            ->assertHasNoErrors()
            ->assertSet('first_name', null)
            ->assertSet('last_name', null)
            ->assertSet('email', null)
            ->assertSet('message', null)
            ->assertSet('terms', false);

        $this->assertDatabaseHas('contact_messages', [
            'first_name' => 'Amina',
            'last_name' => 'Mukendi',
            'email' => 'amina@example.test',
            'message' => 'Bonjour, je souhaite obtenir des informations.',
            'status' => 'new',
        ]);

        Mail::assertSent(MessageConfirmationMail::class);
        Mail::assertSent(MessageToCredsMail::class);
    }

    public function test_invalid_contact_form_does_not_save_or_send_email(): void
    {
        Mail::fake();

        Livewire::test(ContactPage::class)
            ->call('envoyer')
            ->assertHasErrors([
                'first_name',
                'last_name',
                'email',
                'message',
                'terms',
            ]);

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_valid_contact_form_completes_when_no_enterprise_email_is_configured(): void
    {
        Mail::fake();
        Log::spy();

        Livewire::test(ContactPage::class)
            ->set('first_name', 'Amina')
            ->set('last_name', 'Mukendi')
            ->set('email', 'amina@example.test')
            ->set('message', 'Bonjour, je souhaite obtenir des informations.')
            ->set('terms', true)
            ->call('envoyer')
            ->assertHasNoErrors();

        $this->assertSame(1, ContactMessage::count());
        Mail::assertSent(MessageConfirmationMail::class);
        Mail::assertNotSent(MessageToCredsMail::class);
        Log::shouldHaveReceived('warning')->once();
    }
}
