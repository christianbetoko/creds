<?php

namespace Tests\Feature;

use App\Livewire\ActualiteComments;
use App\Models\Article;
use App\Models\ArticleComment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ActualiteCommentsTest extends TestCase
{
    use RefreshDatabase;

    private function article(): Article
    {
        return Article::create([
            'title' => 'Climat au Congo',
            'slug' => 'climat-au-congo',
            'excerpt' => 'Un extrait partageable',
            'content' => '<p>Contenu</p>',
            'image' => 'articles/photo.jpg',
            'is_published' => true,
            'published_at' => now()->subDay(),
        ]);
    }

    public function test_detail_page_exposes_share_metadata_and_buttons(): void
    {
        $article = $this->article();

        $this->get(route('actualites.show', $article->slug))
            ->assertOk()
            ->assertSee('<meta property="og:title" content="Climat au Congo">', false)
            ->assertSee('<meta property="og:description" content="Un extrait partageable">', false)
            ->assertSee('<meta property="og:image" content="'.asset('storage/articles/photo.jpg').'">', false)
            ->assertSee('twitter:card', false)
            ->assertSee('Partager l’actualité', false)
            ->assertSee('facebook.com/sharer', false);
    }

    public function test_visitor_comment_is_hidden_until_approved(): void
    {
        $article = $this->article();

        Livewire::test(ActualiteComments::class, ['article' => $article])
            ->set('author_name', 'Jean')
            ->set('author_email', 'jean@example.com')
            ->set('body', 'Très bon article')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSet('submitted', true)
            ->assertDontSee('Très bon article');

        $comment = ArticleComment::firstOrFail();
        $this->assertFalse($comment->is_approved);

        $this->get(route('actualites.show', $article->slug))->assertDontSee('Très bon article');

        $comment->update(['is_approved' => true]);

        $this->get(route('actualites.show', $article->slug))->assertSee('Très bon article');
    }

    public function test_comment_is_validated_and_honeypot_is_ignored(): void
    {
        $article = $this->article();

        Livewire::test(ActualiteComments::class, ['article' => $article])
            ->call('submit')
            ->assertHasErrors(['author_name', 'author_email', 'body']);

        Livewire::test(ActualiteComments::class, ['article' => $article])
            ->set('author_name', 'Bot')
            ->set('author_email', 'bot@example.com')
            ->set('body', 'Spam spam')
            ->set('website', 'http://spam')
            ->call('submit');

        $this->assertSame(0, ArticleComment::count());
    }
}
