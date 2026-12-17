<main class="bg-primary">
    <section class="rs-breadcrumb-area rs-breadcrumb-one rs-contact-breadcrumb p-relative">
        <div class="container-fluid g-0">
            <div class="row">
                <div class="col-xl-6 col-lg-10">
                    <div class="rs-breadcrumb-wrapper">
                        <div class="rs-breadcrumb-menu">
                            <nav>
                                <ul>
                                    <li class="rs-breadcumb-item">
                                        <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
                                        <span class="rs-breadcrumb-icon">
                                            <svg class="e-font-icon-svg e-fas-angle-double-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z"></path></svg>
                                        </span>
                                    </li>
                                    <li class="rs-breadcumb-item">{{ $c['breadcrumb_label'] }}</li>
                                </ul>
                            </nav>
                        </div>
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">{{ $c['title'] }}</h1>
                            <span class="rs-breadcrumb-line"></span>
                        </div>
                        <p class="rs-breadcrumb-desc">{{ $c['subtitle'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.page-styles')

    {{-- Identité --}}
    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="cp-photo">
                        <img src="{{ $identityImage }}" alt="{{ $entreprise?->name ?: 'CREDS' }}" loading="lazy">
                        <div class="cp-badge">
                            @if ($entreprise && filled($entreprise->logo))
                                <img src="{{ asset('storage/'.$entreprise->logo) }}" alt="{{ __('Logo du CREDS') }}" style="height:44px;width:auto;box-shadow:none;border-radius:0;margin-bottom:8px;filter:brightness(0) invert(1)" loading="lazy">
                            @else
                                <strong>{{ $entreprise?->sigle ?: 'CREDS' }}</strong>
                            @endif
                            <span>{{ $c['identity_badge'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['identity_eyebrow'] }}</span>
                    <h2 class="cp-title mb-3">{{ $entreprise?->name ?: __('Centre de Recherche en Environnement et Développement Social') }}</h2>
                    <p class="mb-2"><strong>{{ __('Acronyme :') }}</strong> {{ $entreprise?->sigle ?: 'CREDS' }}</p>
                    <p>{{ $c['intro'] }}</p>

                    <div class="row g-3 mt-1">
                        @if ($entreprise && filled($entreprise->address))
                            <div class="col-sm-6">
                                <div class="cp-info">
                                    <span class="cp-icon"><i class="ri-map-pin-2-line"></i></span>
                                    <div><h3>{{ __('Adresse') }}</h3><p>{{ $entreprise->address }}</p></div>
                                </div>
                            </div>
                        @endif
                        @if ($entreprise && filled($entreprise->phone))
                            <div class="col-sm-6">
                                <div class="cp-info">
                                    <span class="cp-icon"><i class="ri-phone-line"></i></span>
                                    <div><h3>{{ __('Téléphone') }}</h3><p><a href="tel:{{ $entreprise->phone }}">{{ $entreprise->phone }}</a></p></div>
                                </div>
                            </div>
                        @endif
                        @if ($entreprise && filled($entreprise->email))
                            <div class="col-sm-6">
                                <div class="cp-info">
                                    <span class="cp-icon"><i class="ri-mail-line"></i></span>
                                    <div><h3>{{ __('Courriel') }}</h3><p><a href="mailto:{{ $entreprise->email }}">{{ $entreprise->email }}</a></p></div>
                                </div>
                            </div>
                        @endif
                        @if ($entreprise && filled($entreprise->latitude) && filled($entreprise->longitude))
                            <div class="col-sm-6">
                                <div class="cp-info">
                                    <span class="cp-icon"><i class="ri-compass-3-line"></i></span>
                                    <div><h3>{{ __('Coordonnées') }}</h3><p>{{ $entreprise->latitude }}, {{ $entreprise->longitude }}</p></div>
                                </div>
                            </div>
                        @endif
                    </div>

                    @unless ($entreprise)
                        <p class="text-muted mt-3">{{ __('Les informations de présentation ne sont pas encore renseignées.') }}</p>
                    @endunless

                    <div class="mt-4 d-flex flex-wrap gap-3">
                        @if ($presentationUrl)
                            <a class="cp-btn cp-btn-primary" href="{{ $presentationUrl }}" target="_blank" rel="noopener" download><i class="ri-download-2-line"></i> {{ $c['download_label'] }}</a>
                        @endif
                        <a class="cp-btn {{ $presentationUrl ? '' : 'cp-btn-primary' }}" @if ($presentationUrl) style="border:2px solid var(--rs-theme-blue);color:var(--rs-theme-blue)" @endif href="{{ route('gouvernance') }}">{{ $c['governance_label'] }} <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision & mission --}}
    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <div class="text-center mb-5">
                <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['band_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['band_title'] }}</h2>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="cp-card">
                        <span class="cp-icon"><i class="ri-eye-line"></i></span>
                        <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['vision_label'] }}</span>
                        <p>{{ $c['vision_text'] }}</p>
                        <a href="{{ route('vision') }}">{{ $c['vision_link'] }}</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="cp-card">
                        <span class="cp-icon"><i class="ri-focus-3-line"></i></span>
                        <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['mission_label'] }}</span>
                        <p>{{ $c['mission_text'] }}</p>
                        <a href="{{ route('mission') }}">{{ $c['mission_link'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Contexte --}}
    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="cp-photo">
                        <img src="{{ $contextImage }}" alt="{{ $c['context_title'] }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <span class="cp-eyebrow">{{ $c['context_eyebrow'] }}</span>
                    <h2 class="cp-title mb-3">{{ $c['context_title'] }}</h2>
                    <p>{{ $c['context_text'] }}</p>
                    <a class="cp-btn cp-btn-primary mt-2" href="{{ route('historique') }}">{{ $c['context_button'] }} <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- Valeurs --}}
    <section class="section-space-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['values_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['values_title'] }}</h2>
            </div>
            @php($valueIcons = ['ri-medal-line', 'ri-shield-check-line', 'ri-links-line', 'ri-group-line', 'ri-lightbulb-flash-line', 'ri-earth-line'])
            <div class="row g-4">
                @foreach ($values as $value)
                    <div class="col-md-6 col-lg-4">
                        <div class="cp-value">
                            <span class="cp-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="cp-icon"><i class="{{ $valueIcons[$loop->index] ?? 'ri-star-line' }}"></i></span>
                            <h3>{{ $value['name'] ?? '' }}</h3>
                            <p>{{ $value['text'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Liens croisés --}}
    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <h2 class="cp-title mb-2">{{ $c['more_title'] }}</h2>
                        <p class="mb-0" style="opacity:.85">{{ $c['more_text'] }}</p>
                    </div>
                    <div class="col-lg-8">
                        <div class="row g-3">
                            @foreach ([['navigation.chercheurs', __('Chercheurs'), 'ri-user-search-line'], ['navigation.projets', __('Projets'), 'ri-flask-line'], ['navigation.articles', __('Publications'), 'ri-book-open-line'], ['navigation.formations', __('Formations'), 'ri-graduation-cap-line'], ['universites', __('Partenaires'), 'ri-community-line'], ['contact', __('Contact'), 'ri-mail-send-line']] as [$r, $label, $icon])
                                <div class="col-6 col-md-4">
                                    <a class="cp-link" href="{{ route($r) }}"><span><i class="{{ $icon }}"></i> {{ $label }}</span><i class="ri-arrow-right-line"></i></a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
