<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .nl-box{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:34px;box-shadow:0 14px 34px rgba(7,40,100,.08)}
        .nl-box input[type=text],.nl-box input[type=email]{width:100%;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-sm);padding:13px 16px;margin-bottom:6px}
        .nl-hp{position:absolute;left:-9999px;opacity:0}
        .nl-err{color:#c0392b;font-size:13px;margin-bottom:10px;display:block}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <div class="row g-3 mt-10">
                        @foreach ($c['benefits'] as $b)
                            <div class="col-sm-6">
                                <div class="cp-card cp-card-light" style="height:100%">
                                    <div class="cp-icon"><i class="{{ $b['icon'] ?? 'ri-mail-line' }}"></i></div>
                                    <h5>{{ $b['title'] ?? '' }}</h5>
                                    <p style="margin:0;font-size:14px">{{ $b['text'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="nl-box">
                        <h3 style="color:var(--rs-title-primary)">{{ $c['form_title'] }}</h3>
                        @if ($submitted)
                            <div class="cp-soft" role="status"><i class="ri-checkbox-circle-line"></i> {{ $c['success'] }}</div>
                        @else
                            <form wire:submit="subscribe">
                                <input type="text" wire:model="name" placeholder="{{ __('Votre nom (facultatif)') }}" aria-label="{{ __('Nom') }}">
                                @error('name')<span class="nl-err">{{ $message }}</span>@enderror
                                <input type="email" wire:model="email" placeholder="{{ __('Votre adresse e-mail') }}" aria-label="{{ __('Adresse e-mail') }}" required>
                                @error('email')<span class="nl-err">{{ $message }}</span>@enderror
                                <input type="text" wire:model="website" class="nl-hp" tabindex="-1" autocomplete="off" aria-hidden="true">
                                <button type="submit" class="cp-btn cp-btn-primary" wire:loading.attr="disabled">{{ $c['button'] }}</button>
                                <p style="font-size:13px;margin:14px 0 0">{{ $c['privacy'] }}</p>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
