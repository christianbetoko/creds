<div id="inscription">
    @if ($submitted)
        <div class="alert alert-success" role="status">
            {{ __('Merci ! Votre demande d’inscription a bien été enregistrée. L’équipe du CREDS vous contactera pour la confirmer.') }}
        </div>
    @elseif (! $event->registrationOpen())
        <p class="mb-0">{{ __('Les inscriptions sont closes pour cet événement.') }}</p>
    @elseif ($event->isFull())
        <p class="mb-0">{{ __('Cet événement est complet.') }}</p>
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
                    <textarea class="form-control" rows="3" wire:model="message" placeholder="{{ __('Message (facultatif)') }}" maxlength="1000"></textarea>
                    @error('message') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="col-12">
                    <button type="submit" class="cp-btn cp-btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">{{ __('S’inscrire') }}</span>
                        <span wire:loading wire:target="submit">{{ __('Envoi…') }}</span>
                    </button>
                    @if ($event->seatsLeft() !== null)
                        <span class="small ms-3">{{ __(':count place(s) restante(s)', ['count' => $event->seatsLeft()]) }}</span>
                    @endif
                </div>
            </div>
        </form>
    @endif
</div>
