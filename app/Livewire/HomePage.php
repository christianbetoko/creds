<?php

namespace App\Livewire;

use App\Models\Article;
use App\Models\Event;
use App\Models\EventType;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Project;
use App\Models\Publication;
use App\Models\Slide;
use App\Models\Stat;
use App\Models\StaticPage;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {

        // Textes et images modifiables dans Filament (Pages statiques > Accueil).
        $c = StaticPage::contentFor('accueil');

        return view('livewire.home-page', [
            'c' => $c,
            'slides' => Slide::where('status', true)->get(),
            'stats' => Stat::where('status', true)->get(),

            // Les 8 programmes scientifiques (PAGE 15).
            'programs' => Program::published()->orderBy('sort_order')->orderBy('number')->get(),

            // Projets mis en avant : d'abord ceux cochés « mis en avant », puis les plus récents.
            'projects' => Project::published()->with('program')
                ->orderByDesc('is_featured')->latest()->take(3)->get(),

            'publications' => Publication::published()->with('type')
                ->orderByDesc('published_at')->orderByDesc('year')->latest()->take(3)->get(),

            'events' => Event::published()->upcoming()->orderBy('starts_at')->take(3)->get(),
            'eventTypes' => EventType::all()->keyBy('slug'),

            'articles' => Article::published()->with('category')
                ->orderByDesc('published_at')->latest()->take(3)->get(),

            // Le logo n'est affiché que si le partenaire l'a autorisé (voir Partner::logoUrl()).
            'partners' => Partner::active()->orderBy('sort_order')->orderBy('name')->take(12)->get(),
        ])->title(__('Accueil').' - CREDS');
    }
}
