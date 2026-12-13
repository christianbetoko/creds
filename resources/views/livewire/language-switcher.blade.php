<div class="d-inline-flex gap-1" role="group" aria-label="{{ __('Language switcher') }}">
    <button
        type="button"
        wire:click="setLanguage('fr')"
        aria-pressed="{{ $locale === 'fr' ? 'true' : 'false' }}"
        class="btn btn-sm {{ $locale === 'fr' ? 'btn-primary active' : 'btn-outline-secondary' }}"
    >
        {{ __('FR') }}
    </button>
    <button
        type="button"
        wire:click="setLanguage('en')"
        aria-pressed="{{ $locale === 'en' ? 'true' : 'false' }}"
        class="btn btn-sm {{ $locale === 'en' ? 'btn-primary active' : 'btn-outline-secondary' }}"
    >
        {{ __('EN') }}
    </button>
</div>