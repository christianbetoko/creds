<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            <div class="ct-bar">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}">
            </div>

            @if ($members->isEmpty())
                <p class="cp-empty text-center">{{ $c['empty_text'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($members as $m)
                        <div class="col-xl-3 col-lg-4 col-md-6" wire:key="researcher-{{ $m->id }}">
                            <article class="ct-card text-center align-items-center">
                                @if ($m->photoUrl())
                                    <img src="{{ $m->photoUrl() }}" alt="{{ $m->name }}" loading="lazy" style="width:110px;height:110px;border-radius:50%;object-fit:cover">
                                @else
                                    <div style="width:110px;height:110px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700">{{ $m->initials() }}</div>
                                @endif
                                <h3><a href="{{ $m->profileUrl() }}">{{ $m->name }}</a></h3>
                                @if ($m->role)<p style="margin:0 0 6px;font-weight:600;color:var(--rs-theme-green-two,var(--cx-green))">{{ $m->role }}</p>@endif
                                @if ($m->grade)<span class="ct-tag">{{ $m->grade }}</span>@endif
                                @if ($m->institution)<div class="ct-meta justify-content-center">{{ $m->institution }}</div>@endif
                                @if ($m->expertise)<p style="margin:0;font-size:14px">{{ $m->expertise }}</p>@endif
                                <a class="cp-link justify-content-center" href="{{ $m->profileUrl() }}">{{ __('Voir le profil') }} <i class="ri-arrow-right-line"></i></a>
                                <div class="ct-share">
                                    @foreach ($m->socialLinks() as $l)
                                        <a href="{{ $l['url'] }}" @if (! str_starts_with($l['url'], 'mailto:')) target="_blank" rel="noopener" @endif aria-label="{{ $l['label'] }}" title="{{ $l['label'] }}"><i class="{{ $l['icon'] }}"></i></a>
                                    @endforeach
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-cta">
        <div class="container text-center">
            <h2>{{ $c['cta_title'] }}</h2>
            <p>{{ $c['cta_text'] }}</p>
            <a class="cp-btn cp-btn-outline" href="{{ route('navigation.articles') }}">{{ $c['cta_button'] }}</a>
        </div>
    </section>
</main>
