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
                                    <li class="rs-breadcumb-item">{{ __('Actualités & Médias') }}</li>
                                </ul>
                            </nav>
                        </div>
                        <div class="rs-breadcrumb-title-wrapper">
                            <h1 class="rs-breadcrumb-title">{{ __('Actualités & Médias') }}</h1>
                            <span class="rs-breadcrumb-line"></span>
                        </div>
                        <p class="rs-breadcrumb-desc">{{ __('Une présence scientifique vivante : recherche, publications, formations, partenariats, distinctions et conférences du CREDS.') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="rs-postbox-area section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-xl-8 col-lg-8 rs-blog-two has-theme-green">
                    @if ($activeCategory || trim($search) !== '')
                        <p class="mb-30">
                            {{ __(':count résultat(s)', ['count' => $articles->total()]) }}
                            @if ($activeCategory) · {{ $activeCategory->name }} @endif
                            @if (trim($search) !== '') · « {{ $search }} » @endif
                            — <a href="{{ route('navigation.actualites') }}">{{ __('Voir toutes les actualités') }}</a>
                        </p>
                    @endif

                    <div class="rs-postbox-wrapper">
                        @forelse ($articles as $article)
                            <article class="rs-postbox-item" wire:key="article-{{ $article->id }}">
                                @if ($article->imageUrl())
                                    <div class="rs-postbox-thumb">
                                        <a href="{{ route('actualites.show', $article->slug) }}">
                                            <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}">
                                        </a>
                                    @if ($article->category)
                                        <div class="rs-postbox-tag">
                                            <a href="{{ route('navigation.actualites', ['category' => $article->category->slug]) }}">{{ $article->category->name }}</a>
                                        </div>
                                    @endif
                                    </div>
                                @endif
                                <div class="rs-postbox-content">
                                    <div class="rs-postbox-meta-list">
                                        @if ($article->author)
                                            <span class="rs-postbox-meta-item"><i class="ri-user-3-line"></i>{{ $article->author }}</span>
                                        @endif
                                        @if ($article->published_at)
                                            <span class="rs-postbox-meta-item"><i class="ri-calendar-line"></i>{{ $article->published_at->translatedFormat('j F Y') }}</span>
                                        @endif
                                        @if (! $article->imageUrl() && $article->category)
                                            <span class="rs-postbox-meta-item"><i class="ri-price-tag-3-line"></i>{{ $article->category->name }}</span>
                                        @endif
                                    </div>
                                    <h3 class="rs-postbox-title">
                                        <a href="{{ route('actualites.show', $article->slug) }}">{{ $article->title }}</a>
                                    </h3>
                                    <div class="rs-postbox-text">
                                        <p>{{ $article->summary() }}</p>
                                    </div>
                                    <div class="rs-postbox-btn">
                                        <a class="rs-btn has-icon has-text is-text-blue" href="{{ route('actualites.show', $article->slug) }}">{{ __('Lire la suite') }}
                                            <span class="icon-box">
                                                <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                                <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><path d="M31.71,15.29l-10-10L20.29,6.71,28.59,15H0v2H28.59l-8.29,8.29,1.41,1.41,10-10A1,1,0,0,0,31.71,15.29Z"></path></svg>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <p>{{ __('Aucune actualité publiée pour le moment.') }}</p>
                        @endforelse
                    </div>

                    @if ($articles->hasPages())
                        <div class="pagination-wrapper mt-40">
                            {{ $articles->links('pagination.creds') }}
                        </div>
                    @endif
                </div>

                <div class="col-xl-4 col-lg-4">
                    @include('partials.actualites-sidebar')
                </div>
            </div>
        </div>
    </section>
</main>
