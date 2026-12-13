<?php

namespace App\Livewire;

use App\Models\Program;
use Livewire\Component;

/**
 * Plan du site pour les visiteurs (/plan-du-site).
 * La structure est lue dans le menu principal (nav-bar) : toute page ajoutée au menu
 * apparaît ici automatiquement, déjà traduite dans la langue active.
 */
class SitemapPage extends Component
{
    public function render()
    {
        return view('livewire.sitemap-page', [
            'sections' => $this->menuSections(),
            'programs' => Program::published()->orderBy('number')->get(),
            'others' => [
                ['label' => __('Adhérer au CREDS'), 'url' => route('adhesion'), 'icon' => 'ri-user-add-line'],
                ['label' => __('Devenir partenaire'), 'url' => route('universites').'#formulaire', 'icon' => 'ri-hand-heart-line'],
                ['label' => __('Mentions légales'), 'url' => route('mentions-legales'), 'icon' => 'ri-file-text-line'],
                ['label' => __('Politique de confidentialité'), 'url' => route('politique-confidentialite'), 'icon' => 'ri-shield-check-line'],
            ],
        ])->title(__('Plan du site').' - CREDS');
    }

    /**
     * Transforme le menu en sections : [titre, groupes => [titre, liens => [label, url]]].
     * Les entrées de premier niveau sans sous-menu (Accueil, Contact) forment la section « Accès direct ».
     */
    private function menuSections(): array
    {
        $html = view('livewire.components.nav-bar')->render();

        $dom = new \DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8"><div id="root">'.$html.'</div>');
        libxml_clear_errors();
        $xpath = new \DOMXPath($dom);

        $text = fn (?\DOMNode $n) => trim(preg_replace('/\s+/u', ' ', $n?->textContent ?? ''));
        $direct = [];
        $sections = [];

        foreach ($xpath->query('//ul[contains(@class,"creds-navbar")]/li') as $item) {
            $link = $xpath->query('./a', $item)->item(0);
            $groups = [];

            foreach ($xpath->query('.//li[contains(@class,"rs-menu-item")]', $item) as $group) {
                $links = [];
                foreach ($xpath->query('./ul/li/a', $group) as $a) {
                    $links[] = ['label' => $text($a), 'url' => $a->getAttribute('href')];
                }
                if ($links) {
                    $groups[] = ['title' => $text($xpath->query('./a', $group)->item(0)), 'links' => $links];
                }
            }

            if ($groups) {
                $sections[] = ['title' => $text($link), 'groups' => $groups];
            } elseif ($link && ! str_starts_with($link->getAttribute('href'), 'javascript')) {
                $direct[] = ['label' => $text($link), 'url' => $link->getAttribute('href')];
            }
        }

        return ['direct' => $direct, 'menu' => $sections];
    }
}
