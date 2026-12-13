<?php

namespace App\Http\Controllers;

use App\Livewire\InstitutionalPage;
use App\Livewire\LegalPage;
use App\Models\Article;
use App\Models\Entry;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\Project;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Models\Training;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

/** Plan du site pour les moteurs de recherche : /sitemap.xml (cahier des charges, PAGE 41 — SEO). */
class SitemapController extends Controller
{
    public function __invoke()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), fn () => $this->build());

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    private function build(): string
    {
        $urls = [['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily']];

        // Pages de menu et pages institutionnelles.
        $slugs = array_merge(array_keys(config('navigation', [])), InstitutionalPage::PAGES, LegalPage::PAGES, ['contact', 'adhesion', 'plan-du-site']);
        foreach (array_unique($slugs) as $slug) {
            $name = Route::has($slug) ? $slug : (Route::has('navigation.'.$slug) ? 'navigation.'.$slug : null);
            if ($name) {
                $urls[] = ['loc' => route($name), 'priority' => '0.7', 'changefreq' => 'weekly'];
            }
        }

        $add = function ($items, string $route, string $priority = '0.6') use (&$urls) {
            foreach ($items as $item) {
                $urls[] = ['loc' => route($route, $item->slug), 'lastmod' => $item->updated_at?->toAtomString(), 'priority' => $priority, 'changefreq' => 'monthly'];
            }
        };

        $add(Program::published()->get(['slug', 'updated_at']), 'programs.show', '0.8');
        $add(Project::published()->get(['slug', 'updated_at']), 'projects.show', '0.7');
        $add(Publication::published()->get(['slug', 'updated_at']), 'publications.show', '0.7');
        $add(TeamMember::active()->whereNotNull('slug')->get(['slug', 'updated_at']), 'researchers.show');
        $add(Training::published()->get(['slug', 'updated_at']), 'trainings.show');
        $add(Event::published()->get(['slug', 'updated_at']), 'events.show');
        $add(Article::published()->get(['slug', 'updated_at']), 'actualites.show');
        $add(Opportunity::published()->get(['slug', 'updated_at']), 'opportunities.show', '0.5');
        $add(Entry::published()->get(['slug', 'updated_at']), 'entries.show', '0.5');

        $lines = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
        foreach ($urls as $url) {
            $lines[] = '  <url><loc>'.e($url['loc']).'</loc>'
                .(! empty($url['lastmod']) ? '<lastmod>'.$url['lastmod'].'</lastmod>' : '')
                .'<changefreq>'.$url['changefreq'].'</changefreq><priority>'.$url['priority'].'</priority></url>';
        }
        $lines[] = '</urlset>';

        return implode("\n", $lines);
    }
}
