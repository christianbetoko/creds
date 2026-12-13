<?php

namespace Tests\Feature;

use App\Filament\Support\Menu;
use App\Models\ContactMessage;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminNavigationTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, list<string>> label du groupe => libellés des entrées */
    private function navigationFor(User $user): array
    {
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Filament::setServingStatus();

        $menu = [];
        foreach (Filament::getNavigation() as $group) {
            /** @var NavigationGroup $group */
            $menu[(string) $group->getLabel()] = array_map(fn ($item) => $item->getLabel(), $group->getItems()->all());
        }

        return $menu;
    }

    public function test_admin_menu_follows_the_defined_group_order(): void
    {
        ContactMessage::create(['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@example.org', 'message' => 'Bonjour', 'status' => 'new']);

        $menu = $this->navigationFor(User::factory()->create());

        $expected = array_map(fn (NavigationGroup $g) => $g->getLabel(), Menu::groups());
        $this->assertSame($expected, array_values(array_filter(array_keys($menu), fn ($label) => $label !== '')));

        $this->assertSame('Messages de contact', $menu[Menu::DEMANDES][0]);
        $this->assertContains('Sauvegardes', $menu[Menu::PARAMETRES]);
        $this->assertContains('Rubriques des actualités', $menu[Menu::REFERENCES]);
    }

    public function test_contributor_only_sees_their_sections(): void
    {
        $menu = $this->navigationFor(User::factory()->role('contributor')->create());

        // Rubriques « research » et « publications » (config/roles.php) : seule la demande de collaboration est visible.
        $this->assertSame(['Demandes de collaboration'], $menu[Menu::DEMANDES]);
        $this->assertArrayNotHasKey(Menu::PARAMETRES, $menu);
        $this->assertArrayHasKey(Menu::RECHERCHE, $menu);
    }
}
