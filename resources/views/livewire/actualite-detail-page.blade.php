<main class="bg-primary">
    @php
        $shareUrl = route('actualites.show', $article->slug);
        $shareTitle = $article->title;
        $shareDescription = $article->summary(200);
        $shareImage = $article->imageUrl() ?? asset('creds.png');
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:site_name" content="CREDS">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:title" content="{{ $shareTitle }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $shareImage }}">
        @if ($article->published_at)
            <meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">
        @endif
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $shareTitle }}">
        <meta name="twitter:description" content="{{ $shareDescription }}">
        <meta name="twitter:image" content="{{ $shareImage }}">
    @endpush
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
                                    <li class="rs-breadcumb-item">
                                        <a href="{{ route('navigation.actualites') }}">{{ __('Actualités & Médias') }}</a>
                                        <span class="rs-breadcrumb-icon">
                                            <svg class="e-font-icon-svg e-fas-angle-double-right" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg"><path d="M224.3 273l-136 136c-9.4 9.4-24.6 9.4-33.9 0l-22.6-22.6c-9.4-9.4-9.4-24.6 0-33.9l96.4-96.4-96.4-96.4c-9.4-9.4-9.4-24.6 0-33.9L54.3 103c9.4-9.4 24.6-9.4 33.9 0l136 136c9.5 9.4 9.5 24.6.1 34zm192-34l-136-136c-9.4-9.4-24.6-9.4-33.9 0l-22.6 22.6c-9.4 9.4-9.4 24.6 0 33.9l96.4 96.4-96.4 96.4c-9.4 9.4-9.4 24.6 0 33.9l22.6 22.6c9.4 9.4 24.6 9.4 33.9 0l136-136c9.4-9.2 9.4-24.4 0-33.8z"></path></svg>
                                        </span>
                                    </li>
                                    <li class="rs-breadcumb-item">{{ $article->category?->name ?? __('Actualité') }}</li>
                                </ul>
                            </nav>
                        </div>
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">{{ $article->title }}</h1>
                            <span class="rs-breadcrumb-line"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-postbox-area section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-8 col-lg-7">
                    <div class="rs-postbox-details-wrapper">
                        @if ($article->imageUrl())
                            <div class="rs-postbox-details-thumb mb-30">
                                <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}">
                            </div>
                        @endif

                        <div class="rs-postbox-meta-list mb-20">
                            @if ($article->author)
                                <span class="rs-postbox-meta-item"><i class="ri-user-3-line"></i>{{ $article->author }}</span>
                            @endif
                            @if ($article->published_at)
                                <span class="rs-postbox-meta-item"><i class="ri-calendar-line"></i>{{ $article->published_at->translatedFormat('j F Y') }}</span>
                            @endif
                            @if ($article->category)
                                <span class="rs-postbox-meta-item"><i class="ri-price-tag-3-line"></i>{{ $article->category->name }}</span>
                            @endif
                        </div>

                        <div class="rs-postbox-details-content">
                            @if ($article->excerpt)
                                <p><strong>{{ $article->excerpt }}</strong></p>
                            @endif

                            {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($article->content)->toHtml() !!}

                            @if ($article->video_url)
                                <p class="mt-30">
                                    <a class="rs-btn has-icon has-text is-text-blue" href="{{ $article->video_url }}" target="_blank" rel="noopener noreferrer">{{ __('Voir la vidéo / écouter le podcast') }}</a>
                                </p>
                            @endif

                            <div class="rs-postbox-details-social">
                            @if ($article->category)
                                <div class="rs-postbox-details-tags tagcloud">
                                    <span>{{ __('Rubrique :') }}</span>
                                    <a href="{{ route('navigation.actualites', ['category' => $article->category->slug]) }}">{{ $article->category->name }}</a>
                                </div>
                            @endif
                            </div>

                            <div class="rs-postbox-details-share mt-30" x-data="{ copied: false }">
                                <strong class="me-2">{{ __('Partager l’actualité :') }}</strong>
                                <a class="rs-btn has-text is-text-blue me-2" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer">{{ __('Facebook') }}</a>
                                <a class="rs-btn has-text is-text-blue me-2" href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&amp;text={{ urlencode($shareTitle) }}" target="_blank" rel="noopener noreferrer">{{ __('X') }}</a>
                                <a class="rs-btn has-text is-text-blue me-2" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer">{{ __('LinkedIn') }}</a>
                                <a class="rs-btn has-text is-text-blue me-2" href="https://wa.me/?text={{ urlencode($shareTitle.' '.$shareUrl) }}" target="_blank" rel="noopener noreferrer">{{ __('WhatsApp') }}</a>
                                <a class="rs-btn has-text is-text-blue me-2" href="mailto:?subject={{ rawurlencode($shareTitle) }}&amp;body={{ rawurlencode($shareDescription."\n\n".$shareUrl) }}">{{ __('E-mail') }}</a>
                                <button type="button" class="rs-btn has-text is-text-blue" style="border:0;background:none"
                                    x-on:click="navigator.clipboard.writeText(@js($shareUrl)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })">
                                    <span x-show="!copied">{{ __('Copier le lien') }}</span>
                                    <span x-show="copied" x-cloak>{{ __('Lien copié ✓') }}</span>
                                </button>
                            </div>

                            <livewire:actualite-comments :article="$article" :key="'comments-'.$article->id" />

                            <p class="mt-30"><a href="{{ route('navigation.actualites') }}">{{ __('← Voir toutes les actualités') }}</a></p>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-5">
                    @include('partials.actualites-sidebar')
                </div>
            </div>
        </div>
    </section>
</main>
