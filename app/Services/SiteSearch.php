<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Entry;
use App\Models\Event;
use App\Models\Faq;
use App\Models\GalleryAlbum;
use App\Models\MediaItem;
use App\Models\Opportunity;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Project;
use App\Models\Publication;
use App\Models\ResourceDocument;
use App\Models\StaticPage;
use App\Models\TeamMember;
use App\Models\Training;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Recherche transversale dans tout le site (cahier des charges, PAGE 41).
 *
 * Chaque mot saisi doit apparaître dans au moins un des champs indexés d'une fiche
 * (recherche « tous les mots », insensible à l'ordre). Seuls les contenus publiés sont renvoyés.
 */
class SiteSearch
{
    public const MIN_LENGTH = 2;

    /** @var string[] */
    private array $terms = [];

    public function __construct(private string $query)
    {
        $this->query = trim(Str::limit(preg_replace('/\s+/', ' ', $query), 100, ''));
        $this->terms = collect(explode(' ', $this->query))
            ->map(fn ($t) => trim($t, " \t\"'.,;:!?()"))
            ->filter(fn ($t) => mb_strlen($t) >= self::MIN_LENGTH)
            ->unique()->take(6)->values()->all();
    }

    public function isValid(): bool
    {
        return $this->terms !== [];
    }

    public function terms(): array
    {
        return $this->terms;
    }

    /** Définition des rubriques : clé => [libellé, icône]. */
    public static function groups(): array
    {
        return [
            'pages' => [__('Pages du site'), 'ri-pages-line'],
            'programmes' => [__('Programmes scientifiques'), 'ri-stack-line'],
            'projets' => [__('Projets de recherche'), 'ri-flask-line'],
            'publications' => [__('Publications'), 'ri-book-open-line'],
            'chercheurs' => [__('Chercheurs et équipe'), 'ri-user-star-line'],
            'formations' => [__('Formations'), 'ri-graduation-cap-line'],
            'evenements' => [__('Événements'), 'ri-calendar-event-line'],
            'actualites' => [__('Actualités'), 'ri-newspaper-line'],
            'impact' => [__('Expertise & impact'), 'ri-community-line'],
            'opportunites' => [__('Opportunités'), 'ri-briefcase-line'],
            'ressources' => [__('Ressources & documents'), 'ri-folder-open-line'],
            'medias' => [__('Médias & galerie'), 'ri-image-line'],
            'partenaires' => [__('Partenaires'), 'ri-shake-hands-line'],
            'faq' => [__('Questions fréquentes'), 'ri-question-line'],
        ];
    }

    /**
     * Résultats regroupés par rubrique.
     *
     * @return array<string, Collection<int, array{title: string, url: string, excerpt: string, meta: ?string}>>
     */
    public function run(): array
    {
        if (! $this->isValid()) {
            return [];
        }

        $results = [
            'pages' => $this->pages(),
            'programmes' => $this->programs(),
            'projets' => $this->projects(),
            'publications' => $this->publications(),
            'chercheurs' => $this->people(),
            'formations' => $this->trainings(),
            'evenements' => $this->events(),
            'actualites' => $this->articles(),
            'impact' => $this->entries(),
            'opportunites' => $this->opportunities(),
            'ressources' => $this->resources(),
            'medias' => $this->medias(),
            'partenaires' => $this->partners(),
            'faq' => $this->faqs(),
        ];

        return array_filter($results, fn (Collection $items) => $items->isNotEmpty());
    }

    /* ------------------------------------------------------------------ */

    /** Chaque mot doit figurer dans au moins une des colonnes. */
    private function match(Builder $query, array $columns): Builder
    {
        foreach ($this->terms as $term) {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(function (Builder $q) use ($columns, $like) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', $like);
                }
            });
        }

        return $query;
    }

    /** Extrait centré sur le premier mot trouvé (texte brut, échappé à l'affichage). */
    public function excerpt(?string $text, int $length = 180): string
    {
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        if ($text === '' || mb_strlen($text) <= $length) {
            return $text;
        }

        $pos = null;
        foreach ($this->terms as $term) {
            $found = mb_stripos($text, $term);
            if ($found !== false && ($pos === null || $found < $pos)) {
                $pos = $found;
            }
        }

        $start = max(0, ($pos ?? 0) - (int) ($length / 3));
        $snippet = mb_substr($text, $start, $length);

        return ($start > 0 ? '… ' : '').trim($snippet).($start + $length < mb_strlen($text) ? ' …' : '');
    }

    /** Texte échappé avec les mots recherchés surlignés en <mark>. */
    public function highlight(string $text): string
    {
        $escaped = e($text);

        if ($this->terms === []) {
            return $escaped;
        }

        $pattern = '/('.implode('|', array_map(fn ($t) => preg_quote(e($t), '/'), $this->terms)).')/iu';

        return preg_replace($pattern, '<mark>$1</mark>', $escaped) ?? $escaped;
    }

    private function item(string $title, ?string $url, ?string $text, ?string $meta = null): ?array
    {
        if (! $url) {
            return null;
        }

        return ['title' => $title, 'url' => $url, 'excerpt' => $this->excerpt($text), 'meta' => $meta];
    }

    private function collect(iterable $items): Collection
    {
        return collect($items)->filter()->values();
    }

    private static function routeUrl(string $name, mixed $params = []): ?string
    {
        return Route::has($name) ? route($name, $params) : null;
    }

    /* ------------------------------------------------------------------ */

    /** Pages institutionnelles : titres du menu + textes des pages statiques (valeurs enregistrées ou par défaut). */
    private function pages(): Collection
    {
        $saved = StaticPage::query()->pluck('content', 'slug')
            ->map(fn ($c) => is_string($c) ? (json_decode($c, true) ?: []) : ($c ?: []));

        $pages = collect();

        foreach (config('static_pages', []) as $slug => $definition) {
            $content = [];
            foreach ($definition['fields'] ?? [] as $field) {
                if (($field['type'] ?? '') === 'image') {
                    continue;
                }
                $value = $saved[$slug][$field['key']] ?? null;
                $content[] = filled($value) ? $value : ($field['default'] ?? '');
            }

            $text = collect($content)->flatten()->filter(fn ($v) => is_string($v))->implode(' ');
            $title = $saved[$slug]['title'] ?? null ?: ($definition['title'] ?? $slug);
            $pages[$slug] = ['title' => $title, 'text' => $text, 'subtitle' => $saved[$slug]['subtitle'] ?? null ?: $this->defaultField($definition, 'subtitle')];
        }

        foreach (config('navigation', []) as $slug => $nav) {
            if (! isset($pages[$slug])) {
                $pages[$slug] = ['title' => $nav['title'] ?? $slug, 'text' => ($nav['category'] ?? '').' '.($nav['description'] ?? ''), 'subtitle' => $nav['description'] ?? null];
            }
        }

        return $this->collect($pages->map(function (array $page, string $slug) {
            $haystack = Str::lower(Str::ascii($page['title'].' '.$page['text']));
            foreach ($this->terms as $term) {
                if (! str_contains($haystack, Str::lower(Str::ascii($term)))) {
                    return null;
                }
            }

            $url = $slug === 'accueil' ? route('home') : (self::routeUrl($slug) ?? self::routeUrl('navigation.'.$slug));
            $titleMatch = collect($this->terms)->every(fn ($t) => str_contains(Str::lower(Str::ascii($page['title'])), Str::lower(Str::ascii($t))));

            $item = $this->item($page['title'], $url, $titleMatch && $page['subtitle'] ? $page['subtitle'] : $page['text'], __('Page'));

            return $item ? $item + ['score' => $titleMatch ? 0 : 1] : null;
        })->filter()->sortBy('score')->take(8)->map(fn ($i) => collect($i)->except('score')->all()));
    }

    private function defaultField(array $definition, string $key): ?string
    {
        return collect($definition['fields'] ?? [])->firstWhere('key', $key)['default'] ?? null;
    }

    private function programs(): Collection
    {
        return $this->collect($this->match(Program::published(), ['title', 'summary', 'problematic', 'leader', 'team', 'results'])
            ->orderBy('number')->limit(8)->get()
            ->map(fn (Program $p) => $this->item(__('Programme :number', ['number' => $p->number]).' — '.$p->title, route('programs.show', $p->slug), $p->summary ?: $p->problematic, $p->leader)));
    }

    private function projects(): Collection
    {
        return $this->collect($this->match(Project::published(), ['title', 'summary', 'context', 'objectives', 'methodology', 'location', 'team', 'partners', 'results', 'impact'])
            ->latest()->limit(8)->get()
            ->map(fn (Project $p) => $this->item($p->title, route('projects.show', $p->slug), $p->summary ?: $p->context, collect([$p->statusLabel(), $p->location])->filter()->implode(' · '))));
    }

    private function publications(): Collection
    {
        return $this->collect($this->match(Publication::published()->with('type'), ['title', 'authors', 'abstract', 'keywords', 'source', 'programme', 'doi'])
            ->orderByDesc('year')->latest()->limit(8)->get()
            ->map(fn (Publication $p) => $this->item($p->title, route('publications.show', $p->slug), $p->abstract ?: $p->authors, collect([$p->type?->name, $p->year, $p->authors])->filter()->implode(' · '))));
    }

    private function people(): Collection
    {
        return $this->collect($this->match(TeamMember::active(), ['name', 'role', 'grade', 'institution', 'expertise', 'qualification', 'bio'])
            ->orderBy('sort_order')->limit(8)->get()
            ->map(fn (TeamMember $m) => $this->item($m->name, $m->profileUrl(), $m->expertise ?: ($m->qualification ?: $m->bio), collect([$m->grade, $m->role])->filter()->implode(' · '))));
    }

    private function trainings(): Collection
    {
        return $this->collect($this->match(Training::published()->with('type'), ['title', 'summary', 'description', 'objectives', 'audience', 'trainer', 'location'])
            ->orderByDesc('start_date')->limit(8)->get()
            ->map(fn (Training $t) => $this->item($t->title, route('trainings.show', $t->slug), $t->summary ?: $t->description, collect([$t->type?->name, $t->dates()])->filter()->implode(' · '))));
    }

    private function events(): Collection
    {
        return $this->collect($this->match(Event::published(), ['title', 'summary', 'description', 'location'])
            ->orderByDesc('starts_at')->limit(8)->get()
            ->map(fn (Event $e) => $this->item($e->title, route('events.show', $e->slug), $e->summary ?: $e->description, $e->dateRangeLabel().($e->isPast() ? ' ('.__('passé').')' : ''))));
    }

    private function articles(): Collection
    {
        return $this->collect($this->match(Article::published()->with('category'), ['title', 'excerpt', 'content', 'author'])
            ->orderByDesc('published_at')->limit(8)->get()
            ->map(fn (Article $a) => $this->item($a->title, route('actualites.show', $a->slug), $a->excerpt ?: $a->content, collect([$a->category?->name, $a->published_at?->translatedFormat('j F Y')])->filter()->implode(' · '))));
    }

    private function entries(): Collection
    {
        return $this->collect($this->match(Entry::published()->with('type'), ['title', 'summary', 'body', 'location', 'beneficiaries', 'person'])
            ->orderByDesc('happened_at')->limit(8)->get()
            ->map(fn (Entry $e) => $this->item($e->title, route('entries.show', $e->slug), $e->summary ?: $e->body, collect([$e->type?->name, $e->location])->filter()->implode(' · '))));
    }

    private function opportunities(): Collection
    {
        return $this->collect($this->match(Opportunity::published()->with('type'), ['title', 'organisation', 'location', 'summary', 'description', 'eligibility'])
            ->orderByDesc('deadline')->limit(8)->get()
            ->map(fn (Opportunity $o) => $this->item($o->title, route('opportunities.show', $o->slug), $o->summary ?: $o->description,
                collect([$o->type?->name, $o->deadline ? ($o->isClosed() ? __('Clôturé') : __('Date limite : :date', ['date' => $o->deadline->translatedFormat('j F Y')])) : null])->filter()->implode(' · '))));
    }

    private function resources(): Collection
    {
        return $this->collect($this->match(ResourceDocument::published(), ['title', 'description', 'author'])
            ->orderByDesc('year')->limit(8)->get()
            ->map(fn (ResourceDocument $d) => $this->item($d->title, self::routeUrl('navigation.bibliotheque', ['q' => $d->title]), $d->description, collect([$d->author, $d->year])->filter()->implode(' · '))));
    }

    private function medias(): Collection
    {
        $items = $this->match(MediaItem::published(), ['title', 'summary', 'source'])->latest()->limit(5)->get()
            ->map(fn (MediaItem $m) => $this->item($m->title, $m->targetUrl() ?: self::routeUrl('navigation.medias'), $m->summary, $m->typeLabel()));

        $albums = $this->match(GalleryAlbum::published(), ['title', 'description'])->latest()->limit(4)->get()
            ->map(fn (GalleryAlbum $g) => $this->item($g->title, self::routeUrl('navigation.galerie'), $g->description, __('Album photo')));

        return $this->collect($items->concat($albums));
    }

    private function partners(): Collection
    {
        return $this->collect($this->match(Partner::active(), ['name', 'acronym', 'country', 'description'])
            ->orderBy('sort_order')->limit(8)->get()
            ->map(fn (Partner $p) => $this->item($p->name.($p->acronym ? ' ('.$p->acronym.')' : ''), self::routeUrl($p->category) ?? self::routeUrl('universites'), $p->description, $p->country)));
    }

    private function faqs(): Collection
    {
        return $this->collect($this->match(Faq::published(), ['question', 'answer'])
            ->orderBy('sort_order')->limit(8)->get()
            ->map(fn (Faq $f) => $this->item($f->question, self::routeUrl('navigation.faq'), $f->answer)));
    }
}
