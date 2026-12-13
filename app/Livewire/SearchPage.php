<?php

namespace App\Livewire;

use App\Services\SiteSearch;
use Livewire\Attributes\Url;
use Livewire\Component;

/** Page de résultats de la recherche du menu : /recherche?q=... */
class SearchPage extends Component
{
    #[Url(as: 'q', except: '')]
    public string $q = '';

    #[Url(as: 'rubrique', except: '')]
    public string $group = '';

    public function updatedQ(): void
    {
        $this->group = '';
    }

    public function render()
    {
        $search = new SiteSearch($this->q);
        $results = $search->run();
        $groups = SiteSearch::groups();

        if ($this->group !== '' && ! isset($results[$this->group])) {
            $this->group = '';
        }

        $total = collect($results)->sum(fn ($items) => $items->count());

        return view('livewire.search-page', [
            'c' => [
                'breadcrumb_label' => __('Recherche'),
                'title' => __('Recherche'),
                'subtitle' => $search->isValid()
                    ? trans_choice(':count résultat pour « :q »|:count résultats pour « :q »', $total, ['q' => trim($this->q)])
                    : __('Recherchez dans les pages, programmes, projets, publications, chercheurs, formations, événements et actualités du CREDS.'),
            ],
            'search' => $search,
            'results' => $results,
            'shown' => $this->group !== '' ? [$this->group => $results[$this->group]] : $results,
            'groups' => $groups,
            'total' => $total,
        ])->title(($search->isValid() ? trim($this->q).' - ' : '').__('Recherche').' - CREDS');
    }
}
