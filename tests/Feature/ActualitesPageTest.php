<?php

namespace Tests\Feature;

use App\Livewire\ActualitesPage;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ActualitesPageTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $attributes = []): Article
    {
        static $n = 0;
        $n++;

        return Article::create($attributes + [
            'title' => "Article $n",
            'slug' => "article-$n",
            'article_category_id' => ArticleCategory::where('slug', 'recherche')->value('id'),
            'content' => '<p>Contenu</p>',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_only_published_articles_are_listed(): void
    {
        $this->article(['title' => 'Visible']);
        $this->article(['title' => 'Brouillon', 'is_published' => false]);
        $this->article(['title' => 'Programmé', 'published_at' => now()->addDay()]);

        $this->get(route('navigation.actualites'))
            ->assertOk()
            ->assertSee('Visible')
            ->assertDontSee('Brouillon')
            ->assertDontSee('Programmé');
    }

    public function test_filters_by_category_and_search(): void
    {
        $this->article(['title' => 'Climat au Congo', 'article_category_id' => ArticleCategory::where('slug', 'conference')->value('id')]);
        $this->article(['title' => 'Nouveau partenariat', 'article_category_id' => ArticleCategory::where('slug', 'partenariat')->value('id')]);
        $this->article(['title' => 'Rubrique masquée', 'article_category_id' => ArticleCategory::create(['name' => 'Interne', 'slug' => 'interne', 'is_active' => false])->id]);

        Livewire::test(ActualitesPage::class)
            ->set('category', 'conference')
            ->assertViewHas('articles', fn ($a) => $a->pluck('title')->all() === ['Climat au Congo'])
            ->set('category', 'interne')
            ->assertViewHas('articles', fn ($a) => $a->count() === 3)
            ->set('category', '')
            ->set('search', 'partenariat')
            ->assertViewHas('articles', fn ($a) => $a->pluck('title')->all() === ['Nouveau partenariat']);
    }

    public function test_paginates_articles(): void
    {
        foreach (range(1, 7) as $i) {
            $this->article(['title' => "Titre $i", 'published_at' => now()->subMinutes($i)]);
        }

        Livewire::test(ActualitesPage::class)
            ->assertSee('Titre 1')
            ->assertDontSee('Titre 7')
            ->call('gotoPage', 2)
            ->assertSee('Titre 7');
    }

    public function test_detail_page_shows_published_article_and_hides_drafts(): void
    {
        $published = $this->article(['title' => 'Publié', 'slug' => 'publie']);
        $draft = $this->article(['title' => 'Caché', 'slug' => 'cache', 'is_published' => false]);

        $this->get(route('actualites.show', $published->slug))->assertOk()->assertSee('Publié');
        $this->get(route('actualites.show', $draft->slug))->assertNotFound();
    }
}
