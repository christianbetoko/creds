<div class="rs-sidebar-wrapper rs-sidebar-sticky">
    <div class="sidebar-widget mb-30">
        <h5 class="sidebar-widget-title">{{ __('Rechercher') }}</h5>
        <div class="sidebar-search">
            <form action="{{ route('navigation.actualites') }}" method="GET">
                <div class="sidebar-search-input">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Rechercher une actualité...') }}" maxlength="100">
                    <button type="submit" aria-label="{{ __('Rechercher') }}">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.11111 15.2222C12.0385 15.2222 15.2222 12.0385 15.2222 8.11111C15.2222 4.18375 12.0385 1 8.11111 1C4.18375 1 1 4.18375 1 8.11111C1 12.0385 4.18375 15.2222 8.11111 15.2222Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M16.9995 17L13.1328 13.1333" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if ($categories->isNotEmpty())
        <div class="sidebar-widget widget-categories mb-30">
            <h5 class="sidebar-widget-title">{{ __('Rubriques') }}</h5>
            <div class="sidebar-widget-content">
                <div class="list">
                    <ul>
                        @foreach ($categories as $item)
                            <li>
                                <a href="{{ route('navigation.actualites', ['category' => $item['category']->slug]) }}">
                                    {{ $item['category']->name }}
                                    <span>({{ $item['total'] }})</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if ($recent->isNotEmpty())
        <div class="sidebar-widget mb-30">
            <h5 class="sidebar-widget-title">{{ __('Articles récents') }}</h5>
            <div class="sidebar-widget-content">
                <div class="sidebar-blog-item-wrapper">
                    @foreach ($recent as $item)
                        <div class="sidebar-blog-item">
                            @if ($item->imageUrl())
                                <div class="sidebar-blog-thumb">
                                    <a href="{{ route('actualites.show', $item->slug) }}">
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                                    </a>
                                </div>
                            @endif
                            <div class="sidebar-blog-content">
                                @if ($item->published_at)
                                    <div class="sidebar-blog-meta">
                                        <i class="ri-calendar-line"></i>
                                        <span>{{ $item->published_at->translatedFormat('j F Y') }}</span>
                                    </div>
                                @endif
                                <h6 class="sidebar-blog-title">
                                    <a href="{{ route('actualites.show', $item->slug) }}">{{ $item->title }}</a>
                                </h6>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="sidebar-widget">
        <h5 class="sidebar-widget-title">{{ __('Newsletter') }}</h5>
        <div class="sidebar-widget-content">
            <p class="mb-20">{{ __('Recevez les actualités du CREDS directement dans votre boîte mail.') }}</p>
            <a class="rs-btn has-icon has-text is-text-blue" href="{{ route('navigation.newsletter') }}">{{ __('S’abonner à la newsletter') }}</a>
        </div>
    </div>
</div>
