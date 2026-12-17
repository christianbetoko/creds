<!DOCTYPE html>
<!-- Conçu et développé par Christian Betoko — https://www.christianbetoko.dev -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="developer" content="Christian Betoko — https://www.christianbetoko.dev">
        <meta name="designer" content="Christian Betoko">
        <link rel="author" href="{{ asset('humans.txt') }}">

        <title>{{ $title ?? config('app.name') }}</title>
    @php
        // SEO : une page peut pousser ses propres balises (stack « meta »).
        // Sinon, la description vient du sous-titre de la page (stack « meta-description », via le fil d'Ariane),
        // et en dernier recours de la description de la page d'accueil.
        $pageMeta = trim($__env->yieldPushContent('meta'));
        $pageTitle = $title ?? config('app.name');
        $fallbackDescription = trim(strip_tags($__env->yieldPushContent('meta-description')))
            ?: (\App\Models\StaticPage::contentFor('accueil')['meta_description'] ?? '');
    @endphp
    {!! $pageMeta !!}
    @unless (str_contains($pageMeta, 'name="description"'))
        <meta name="description" content="{{ \Illuminate\Support\Str::limit($fallbackDescription, 160) }}">
    @endunless
    @unless (str_contains($pageMeta, 'rel="canonical"'))
        <link rel="canonical" href="{{ url()->current() }}">
    @endunless
    @unless (str_contains($pageMeta, 'property="og:title"'))
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($fallbackDescription, 200) }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('creds.png') }}">
    @endunless
    <meta property="og:site_name" content="CREDS — Université de Kinshasa">
    <meta property="og:locale" content="fr_FR">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Place favicon.ico in the root directory -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('creds.png')}}">
    <!-- CSS here -->
    <link rel="stylesheet" href="{{asset('assets/css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/vendor/animate.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/swiper.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/nice-select.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/flatpickr.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/plugins/nouislider.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/vendor/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/vendor/odometer.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/vendor/spacing.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/vendor/remixicon.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{asset('assets/css/main.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/css/creds.css') }}?v={{ filemtime(public_path('assets/css/creds.css')) }}">

        {{-- Données structurées : relie le site aux comptes officiels du CREDS (référencement). --}}
        @php($siteSocials = \App\Models\SocialLink::forSite())
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@'.'context' => 'https://schema.org',
            '@'.'type' => 'ResearchOrganization',
            'name' => __('Centre de recherche en environnement et développement social (CREDS)'),
            'alternateName' => 'CREDS',
            'url' => url('/'),
            'logo' => asset('creds.png'),
            'parentOrganization' => ['@'.'type' => 'CollegeOrUniversity', 'name' => __('Université de Kinshasa')],
            'sameAs' => $siteSocials->pluck('url')->values()->all() ?: null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
        @livewireStyles
    </head>
    <body class="rs-smoother-yes">
         <!-- preloader start -->
    <div id="pre-load" class="creds-preloader">
        <div id="loader" class="creds-loader" role="status" aria-live="polite">
            <div class="creds-loader__content">
                <div class="creds-loader__emblem" aria-hidden="true">
                    <img src="{{ asset('creds.png') }}" alt="">
                </div>
                <p class="creds-loader__title">{{ __('Chargement en cours') }}</p>
                <p class="creds-loader__subtitle">{{ __('Recherche, formation & expertise') }}</p>
                <div class="creds-loader__progress" aria-hidden="true">
                    <span></span>
                </div>
            </div>
        </div>
    </div>
    <!-- preloader end -->

    <!-- cursor start -->
    {{-- <div id="rs-mouse">
        <div id="cursor-ball"></div>
    </div> --}}

    <!-- cursor end -->
        <livewire:components.header />
        {{ $slot }}
<livewire:components.footer />

 <!-- back to top -->
    <div id="backtotop-wrap" class="rs-backtotop has-theme-green-two" style="background: var(--rs-theme-green-two);">
        <svg class="arrowicon" viewBox="0 0 24 24" width="18" height="18">
            <path d="M13 7.828V20h-2V7.828l-5.364 5.364-1.414-1.414L12 4l7.778 7.778-1.414 1.414L13 7.828z" fill="#000">
            </path>
        </svg>
        <svg class="scrollprogress" width="40" height="40">
            <circle class="progress-circle" cx="20" cy="20" r="18" stroke-width="2" fill="none" stroke="#fff" stroke-dasharray="113.1" stroke-dashoffset="113.1"></circle>
        </svg>
    </div>

    <!-- JS here -->
    <script src="{{ asset('assets/js/vendor/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/meanmenu.min.js')}}"></script>
    <script src="{{ asset('assets/js/plugins/swiper.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/wow.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/jarallax.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/magnific-popup.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/imagesloaded.pkgd.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/ajax-form.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/lenis.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/gsap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/rs-anim-int.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/rs-scroll-trigger.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/rs-splitText.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/jquery.appear.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/nice-select.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/flatpickr.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/nouislider.min.js') }}"></script>
    <script src="{{ asset('assets/js/vendor/odometer.min.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        @livewireScripts
    </body>
</html>
