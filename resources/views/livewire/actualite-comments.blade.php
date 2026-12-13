<div class="rs-postbox-comments mt-50">
    <h4 class="mb-30">{{ __('Commentaires (:count)', ['count' => $comments->count()]) }}</h4>

    @forelse ($comments as $comment)
        <div class="mb-30 pb-20" wire:key="comment-{{ $comment->id }}" style="border-bottom: 1px solid rgba(0,0,0,.1)">
            <h6 class="mb-5">{{ $comment->author_name }}
                <small class="text-muted ms-2">{{ $comment->created_at->translatedFormat('j F Y') }}</small>
            </h6>
            <p style="white-space: pre-line">{{ $comment->body }}</p>
        </div>
    @empty
        <p>{{ __('Aucun commentaire pour le moment. Soyez le premier à réagir.') }}</p>
    @endforelse

    <h4 class="mt-40 mb-20">{{ __('Laisser un commentaire') }}</h4>

    @if ($submitted)
        <div class="alert alert-success" role="status">
            {{ __('Merci ! Votre commentaire a bien été reçu et sera publié après validation par l’équipe du CREDS.') }}
        </div>
    @endif

    <form wire:submit="submit" novalidate>
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" class="form-control" wire:model="author_name" placeholder="{{ __('Votre nom *') }}" maxlength="100" @error('author_name') aria-invalid="true" @enderror>
                @error('author_name') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="col-md-6">
                <input type="email" class="form-control" wire:model="author_email" placeholder="{{ __('Votre e-mail (non publié) *') }}" maxlength="150" @error('author_email') aria-invalid="true" @enderror>
                @error('author_email') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
            </div>
            <div class="col-12">
                <textarea class="form-control" rows="5" wire:model="body" placeholder="{{ __('Votre commentaire *') }}" maxlength="2000" @error('body') aria-invalid="true" @enderror></textarea>
                @error('body') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
            </div>
            <div style="position:absolute;left:-9999px" aria-hidden="true">
                <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
            </div>
            <div class="col-12">
                <button type="submit" class="rs-btn has-icon has-text is-text-blue" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="submit">{{ __('Envoyer le commentaire') }}</span>
                    <span wire:loading wire:target="submit">{{ __('Envoi…') }}</span>
                </button>
                <p class="small text-muted mt-10">{{ __('Les commentaires sont modérés avant publication.') }}</p>
            </div>
        </div>
    </form>
</div>
