<div id="inscription">
    @if ($submitted)
        <div class="alert alert-success" role="status">
            {{ __('Merci ! Votre inscription a bien été enregistrée. L’équipe du CREDS vous contactera pour la confirmer.') }}
        </div>
    @elseif (! $training->canReceiveRegistrations())
        <p class="mb-0">{{ __('Les inscriptions sont closes pour cette session.') }}</p>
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
                    <input type="text" class="form-control" wire:model="profession" placeholder="{{ __('Profession / niveau d’études') }}" maxlength="150">
                    @error('profession') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-12">
                    <textarea class="form-control" rows="3" wire:model="message" placeholder="{{ __('Message ou motivation (facultatif)') }}" maxlength="2000"></textarea>
                    @error('message') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="col-12">
                    <button type="submit" class="cp-btn cp-btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">{{ __('Je m’inscris') }}</span>
                        <span wire:loading wire:target="submit">{{ __('Envoi…') }}</span>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
