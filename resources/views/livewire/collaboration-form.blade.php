<div id="formulaire">
    @if ($submitted)
        <div class="alert alert-success" role="status">
            {{ __('Merci ! Votre demande a bien été enregistrée. L’équipe du CREDS vous répondra dans les meilleurs délais.') }}
        </div>
    @else
        <form wire:submit="submit" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model="name" placeholder="{{ __('Nom complet *') }}" maxlength="150">
                    @error('name') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <input type="email" class="form-control" wire:model="email" placeholder="{{ __('E-mail *') }}" maxlength="150">
                    @error('email') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model="phone" placeholder="{{ __('Téléphone') }}" maxlength="40">
                    @error('phone') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model="organisation" placeholder="{{ __('Institution / organisation') }}" maxlength="200">
                    @error('organisation') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-12">
                    <input type="text" class="form-control" wire:model="subject" placeholder="{{ \App\Models\CollaborationRequest::label($kind, 'subject', __('Objet')) }}" maxlength="200">
                    @error('subject') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-12">
                    <textarea class="form-control" rows="5" wire:model="message" placeholder="{{ \App\Models\CollaborationRequest::label($kind, 'message', __('Décrivez votre demande *')) }}" maxlength="4000"></textarea>
                    @error('message') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                @if (in_array($kind, \App\Models\CollaborationRequest::WITH_ATTACHMENT, true))
                    <div class="col-12">
                        <label class="form-label small" for="collab-attachment-{{ $kind }}">{{ \App\Models\CollaborationRequest::label($kind, 'attachment', __('Pièce jointe (facultatif)')) }}</label>
                        <input id="collab-attachment-{{ $kind }}" type="file" class="form-control" wire:model="attachment" accept=".pdf,.doc,.docx,.odt">
                        <div wire:loading wire:target="attachment" class="small mt-1">{{ __('Téléversement…') }}</div>
                        @error('attachment') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                    </div>
                @endif
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="col-12">
                    <button type="submit" class="cp-btn cp-btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">{{ \App\Models\CollaborationRequest::label($kind, 'button', __('Envoyer ma demande')) }}</span>
                        <span wire:loading wire:target="submit">{{ __('Envoi…') }}</span>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
