<?php

namespace App\Livewire;

use App\Models\Entreprise;
use App\Models\StaticPage;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Pages légales (mentions légales, politique de confidentialité).
 * Textes modifiables dans Filament : Pages statiques > Mentions légales / Politique de confidentialité.
 */
class LegalPage extends Component
{
    public const PAGES = ['mentions-legales', 'politique-confidentialite'];

    public string $slug = '';

    public function mount(string $slug): void
    {
        abort_unless(in_array($slug, self::PAGES, true), 404);

        $this->slug = $slug;
    }

    public function render()
    {
        $c = StaticPage::contentFor($this->slug);

        // Chaque rubrique reçoit une ancre pour le sommaire.
        $sections = collect($c['sections'] ?? [])
            ->filter(fn ($s) => filled($s['name'] ?? null))
            ->values()
            ->map(fn ($s, $i) => [
                'name' => $s['name'],
                'anchor' => ($i + 1).'-'.Str::slug($s['name']),
                'paragraphs' => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($s['text'] ?? ''))))),
            ]);

        $other = $this->slug === 'mentions-legales' ? 'politique-confidentialite' : 'mentions-legales';

        return view('livewire.legal-page', [
            'c' => $c,
            'sections' => $sections,
            'entreprise' => Entreprise::query()->first(),
            'otherRoute' => $other,
            'otherTitle' => StaticPage::contentFor($other)['title'],
        ])->title($c['title'].' - CREDS');
    }
}
