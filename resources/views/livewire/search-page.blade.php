<main class="bg-primary">
    @push('meta')
        <meta name="robots" content="noindex, follow">
    @endpush
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .sr-box{display:flex;gap:10px;max-width:760px;margin:0 auto;background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-pill);padding:8px 8px 8px 24px;box-shadow:0 14px 34px rgba(7,40,100,.08)}
        .sr-box i.lead{font-size:22px;color:var(--rs-theme-blue);align-self:center}
        .sr-box input{flex:1;border:0;outline:0;font-size:18px;background:transparent;min-width:0}
        .sr-box button{border:0}
        .sr-tabs{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:30px 0 40px}
        .sr-tabs button{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 16px;font-size:14px;color:var(--rs-title-primary);transition:.2s;display:inline-flex;align-items:center;gap:6px}
        .sr-tabs button b{background:rgba(7,40,100,.08);border-radius:var(--cx-r-pill);padding:0 8px;font-size:12px}
        .sr-tabs button.active,.sr-tabs button:hover{background:var(--rs-theme-blue);border-color:var(--rs-theme-blue);color:#fff}
        .sr-tabs button.active b,.sr-tabs button:hover b{background:rgba(255,255,255,.2)}
        .sr-group{margin-bottom:44px}
        .sr-group h2{display:flex;align-items:center;gap:10px;font-size:22px;color:var(--rs-theme-blue);margin:0 0 16px;padding-bottom:10px;border-bottom:2px solid var(--cx-border)}
        .sr-group h2 i{color:var(--rs-theme-green-two)}
        .sr-group h2 small{font-size:14px;font-weight:500;color:var(--rs-text-secondary)}
        .sr-item{display:block;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-sm);padding:18px 22px;margin-bottom:12px;transition:.2s}
        .sr-item:hover{border-color:var(--rs-theme-green-two);box-shadow:0 12px 26px rgba(0,58,101,.08);transform:translateX(4px)}
        .sr-item h3{font-size:18px;margin:0 0 4px;color:var(--rs-title-primary)}
        .sr-item .sr-meta{font-size:13px;color:var(--rs-theme-green-two);font-weight:600;margin-bottom:6px}
        .sr-item p{margin:0;font-size:15px;color:var(--rs-text-primary)}
        .sr-item mark{background:rgba(21,166,86,.18);color:inherit;padding:0 2px;border-radius:3px}
        .sr-empty{text-align:center;max-width:620px;margin:20px auto 0}
        .sr-empty i{font-size:54px;color:var(--rs-theme-blue);opacity:.35}
        .sr-suggest{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin-top:18px}
        .sr-suggest a{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 16px;font-size:14px;color:var(--rs-title-primary)}
        .sr-suggest a:hover{background:var(--rs-theme-blue);color:#fff}
    </style>

    <section class="section-space">
        <div class="container">
            <form class="sr-box" role="search" wire:submit="$refresh">
                <i class="ri-search-line lead" aria-hidden="true"></i>
                <label for="sr-q" class="visually-hidden">{{ __('Rechercher sur le site') }}</label>
                <input id="sr-q" type="search" wire:model.live.debounce.400ms="q" placeholder="{{ __('Programme, projet, publication, chercheur…') }}" autocomplete="off" autofocus>
                <button type="submit" class="cp-btn cp-btn-primary">{{ __('Rechercher') }}</button>
            </form>

            <div wire:loading.delay class="text-center mt-20" style="width:100%"><small>{{ __('Recherche en cours…') }}</small></div>

            @if (! $search->isValid())
                <div class="sr-empty">
                    <i class="ri-search-eye-line" aria-hidden="true"></i>
                    <p class="mt-10">{{ __('Saisissez au moins :count caractères pour lancer la recherche.', ['count' => \App\Services\SiteSearch::MIN_LENGTH]) }}</p>
                    <div class="sr-suggest">
                        <a href="{{ route('navigation.programmes') }}">{{ __('Les 8 programmes') }}</a>
                        <a href="{{ route('navigation.projets') }}">{{ __('Projets') }}</a>
                        <a href="{{ route('navigation.articles') }}">{{ __('Publications') }}</a>
                        <a href="{{ route('navigation.chercheurs') }}">{{ __('Chercheurs') }}</a>
                        <a href="{{ route('navigation.formations') }}">{{ __('Formations') }}</a>
                        <a href="{{ route('navigation.agenda') }}">{{ __('Agenda') }}</a>
                    </div>
                </div>
            @elseif ($total === 0)
                <div class="sr-empty">
                    <i class="ri-file-search-line" aria-hidden="true"></i>
                    <h3 class="mt-10">{{ __('Aucun résultat pour « :q »', ['q' => trim($q)]) }}</h3>
                    <p>{{ __('Vérifiez l’orthographe, essayez un mot plus général ou moins de mots.') }}</p>
                    <div class="sr-suggest">
                        <a href="{{ route('navigation.bibliotheque') }}">{{ __('Bibliothèque') }}</a>
                        <a href="{{ route('navigation.faq') }}">{{ __('FAQ') }}</a>
                        <a href="{{ route('contact') }}">{{ __('Nous contacter') }}</a>
                    </div>
                </div>
            @else
                @if (count($results) > 1)
                    <div class="sr-tabs" role="tablist" aria-label="{{ __('Filtrer par rubrique') }}">
                        <button type="button" wire:click="$set('group', '')" @class(['active' => $group === ''])>{{ __('Tout') }} <b>{{ $total }}</b></button>
                        @foreach ($results as $key => $items)
                            <button type="button" wire:click="$set('group', '{{ $key }}')" @class(['active' => $group === $key])>
                                <i class="{{ $groups[$key][1] }}" aria-hidden="true"></i> {{ $groups[$key][0] }} <b>{{ $items->count() }}</b>
                            </button>
                        @endforeach
                    </div>
                @else
                    <div class="mb-40"></div>
                @endif

                <div class="row justify-content-center">
                    <div class="col-xl-9">
                        @foreach ($shown as $key => $items)
                            <section class="sr-group" wire:key="sr-{{ $key }}">
                                <h2><i class="{{ $groups[$key][1] }}" aria-hidden="true"></i> {{ $groups[$key][0] }} <small>({{ $items->count() }})</small></h2>
                                @foreach ($items as $item)
                                    <a class="sr-item" href="{{ $item['url'] }}">
                                        <h3>{!! $search->highlight($item['title']) !!}</h3>
                                        @if ($item['meta'])<div class="sr-meta">{{ $item['meta'] }}</div>@endif
                                        @if ($item['excerpt'])<p>{!! $search->highlight($item['excerpt']) !!}</p>@endif
                                    </a>
                                @endforeach
                            </section>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</main>
