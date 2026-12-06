<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessages\Pages\ListContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ContactMessageResourceTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_listed_read_and_marked_as_read_in_filament(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->actingAs(User::factory()->create());

        $contactMessage = ContactMessage::create([
            'first_name' => 'Amina',
            'last_name' => 'Mukendi',
            'email' => 'amina@example.test',
            'message' => 'Je souhaite obtenir des informations sur vos programmes.',
            'status' => 'new',
        ]);

        Livewire::test(ListContactMessages::class)
            ->assertCanSeeTableRecords([$contactMessage])
            ->callTableAction('view', $contactMessage)
            ->assertSee($contactMessage->message)
            ->callTableAction('markAsRead', $contactMessage);

        $this->assertDatabaseHas('contact_messages', [
            'id' => $contactMessage->id,
            'status' => 'read',
        ]);
    }
}
