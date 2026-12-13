<div class="hm-nl">
    @if ($submitted)
        <p class="hm-nl-ok" role="status"><i class="ri-checkbox-circle-line"></i> {{ __($success) }}</p>
    @else
        <form wire:submit="subscribe" class="hm-nl-form" novalidate>
            <label for="{{ $inputId }}" class="visually-hidden">{{ __('Adresse e-mail') }}</label>
            <input id="{{ $inputId }}" type="email" wire:model="email" placeholder="{{ __('Votre adresse e-mail') }}" autocomplete="email" required>
            <input type="text" wire:model="website" class="hm-nl-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <button type="submit" class="cp-btn cp-btn-primary" wire:loading.attr="disabled">
                {{ __($button) }} <i class="ri-send-plane-line" aria-hidden="true"></i>
            </button>
        </form>
        @error('email')<p class="hm-nl-err" role="alert">{{ $message }}</p>@enderror
        @if ($privacy)<p class="hm-nl-privacy">{{ $privacy }}</p>@endif
    @endif
</div>
