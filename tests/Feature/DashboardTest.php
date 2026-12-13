<?php

namespace Tests\Feature;

use App\Filament\Widgets\ContentStatsWidget;
use App\Filament\Widgets\InboxStatsWidget;
use App\Filament\Widgets\LatestActivityWidget;
use App\Filament\Widgets\RequestsChartWidget;
use App\Filament\Widgets\TrafficStatsWidget;
use App\Filament\Widgets\VisitsChartWidget;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Program;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));

        ContactMessage::create(['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.org', 'message' => 'Bonjour', 'status' => 'new']);
        Event::create(['title' => 'Séminaire', 'slug' => 'seminaire', 'event_type' => 'conference_publique', 'starts_at' => now()->addWeek(), 'is_published' => true]);
        Program::create(['title' => 'Programme brouillon', 'slug' => 'programme-brouillon', 'is_published' => false]);
        DB::table('page_views')->insert(['date' => now()->toDateString(), 'path' => '/', 'views' => 12]);
    }

    public function test_admin_dashboard_renders_every_widget(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin')->assertOk();

        Livewire::test(InboxStatsWidget::class)->assertSee('À traiter')->assertSee('Messages de contact')->assertSee('Commentaires à modérer');
        Livewire::test(ContentStatsWidget::class)->assertSee('Événements')->assertSee('1 à venir')->assertSee('1 brouillon');
        Livewire::test(TrafficStatsWidget::class)->assertSee('12');
        Livewire::test(VisitsChartWidget::class)->assertOk();
        Livewire::test(RequestsChartWidget::class)->assertOk()->set('filter', '12')->assertOk();
        Livewire::test(LatestActivityWidget::class)->assertOk();
    }

    public function test_cards_follow_the_user_role(): void
    {
        $this->actingAs(User::factory()->role('contributor')->create());

        $this->get('/admin')->assertOk();

        // Contributeur : rubriques « research » et « publications » seulement.
        Livewire::test(InboxStatsWidget::class)->assertSee('Demandes de collaboration')->assertDontSee('Messages de contact');
        Livewire::test(ContentStatsWidget::class)->assertSee('Programmes scientifiques')->assertDontSee('Actualités');
        $this->assertFalse(TrafficStatsWidget::canView());
        $this->assertFalse(LatestActivityWidget::canView());
    }
}
