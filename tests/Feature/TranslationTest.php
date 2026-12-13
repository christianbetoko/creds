<?php

namespace Tests\Feature;

use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\StaticPage;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TranslationTest extends TestCase
{
    use RefreshDatabase;

    private function article(array $attributes = []): Article
    {
        $category = ArticleCategory::create(['name' => 'Test traduction', 'slug' => 'test-traduction', 'is_active' => true]);

        return Article::create([
            'title' => 'Titre français',
            'slug' => 'titre-francais',
            'article_category_id' => $category->id,
            'excerpt' => 'Résumé français',
            'is_published' => true,
            'published_at' => now()->subDay(),
            ...$attributes,
        ]);
    }

    public function test_english_value_is_shown_on_the_public_site_in_english(): void
    {
        $article = $this->article(['title_en' => 'English title']);

        app()->setLocale('en');
        $this->assertSame('English title', $article->fresh()->title);

        app()->setLocale('fr');
        $this->assertSame('Titre français', $article->fresh()->title);
    }

    public function test_french_value_is_the_fallback_when_no_translation(): void
    {
        $article = $this->article();

        app()->setLocale('en');

        $this->assertSame('Titre français', $article->fresh()->title);
        $this->assertSame('Résumé français', $article->fresh()->excerpt);
    }

    public function test_admin_keeps_editing_french_fields_when_the_session_is_in_english(): void
    {
        $article = $this->article(['title_en' => 'English title']);

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Filament::setServingStatus();
        $this->actingAs(User::factory()->create());
        app()->setLocale('en');

        Livewire::test(EditArticle::class, ['record' => $article->getRouteKey()])
            ->assertSchemaStateSet(['title' => 'Titre français', 'title_en' => 'English title'])
            ->fillForm(['title_en' => 'Updated English title'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'title' => 'Titre français',
            'title_en' => 'Updated English title',
        ]);
    }

    public function test_switching_language_translates_the_interface(): void
    {
        $this->withSession(['locale' => 'en'])->get('/')->assertOk()->assertSee('Home - CREDS', false);
        $this->withSession(['locale' => 'fr'])->get('/')->assertOk()->assertSee('Accueil - CREDS', false);
    }

    public function test_static_page_uses_english_saved_text_then_translated_default(): void
    {
        StaticPage::create(['slug' => 'presentation', 'title' => 'Présentation', 'content' => ['en' => ['title' => 'About CREDS']]]);

        app()->setLocale('en');
        $content = StaticPage::contentFor('presentation');

        $this->assertSame('About CREDS', $content['title']);
        $this->assertSame('Our values', $content['values_title']);
        $this->assertSame('Integrity', $content['values'][1]['name']);

        app()->setLocale('fr');
        $this->assertSame('Présentation', StaticPage::contentFor('presentation')['title']);
    }
}
