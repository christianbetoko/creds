<?php

namespace App\Livewire;

use App\Models\Article;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ActualiteComments extends Component
{
    public Article $article;

    #[Validate('required|string|max:100')]
    public string $author_name = '';

    #[Validate('required|email|max:150')]
    public string $author_email = '';

    #[Validate('required|string|min:3|max:2000')]
    public string $body = '';

    // Champ piège pour les robots : doit rester vide.
    public string $website = '';

    public bool $submitted = false;

    public function submit(): void
    {
        $this->validate();

        $key = 'article-comment:'.request()->ip();

        if ($this->website !== '') {
            $this->submitted = true;

            return;
        }

        if (RateLimiter::tooManyAttempts($key, 3)) {
            $this->addError('body', __('Trop de commentaires envoyés. Veuillez réessayer dans quelques minutes.'));

            return;
        }

        RateLimiter::hit($key, 600);

        $this->article->comments()->create([
            'author_name' => strip_tags($this->author_name),
            'author_email' => $this->author_email,
            'body' => strip_tags($this->body),
            'is_approved' => false,
        ]);

        $this->reset('author_name', 'author_email', 'body', 'website');
        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.actualite-comments', [
            'comments' => $this->article->comments()->approved()->oldest()->get(),
        ]);
    }
}
