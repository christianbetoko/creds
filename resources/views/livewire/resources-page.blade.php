<main class="bg-primary" x-data="{ doc: null, title: '' }" @keydown.escape.window="doc = null">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .rs-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;display:flex;flex-direction:column;gap:10px;height:100%;transition:transform .25s,box-shadow .25s}
        .rs-card:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .rs-cover{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:var(--cx-r-sm)}
        .rs-ico{width:54px;height:54px;border-radius:var(--cx-r-sm);background:rgba(7,40,100,.08);color:var(--rs-theme-blue);display:flex;align-items:center;justify-content:center;font-size:28px}
        .rs-card h3{font-size:20px;margin:0;color:var(--rs-title-primary)}
        .rs-meta{font-size:13px;color:var(--rs-text-secondary);display:flex;gap:10px;flex-wrap:wrap}
        .rs-tag{background:rgba(7,40,100,.08);color:var(--rs-theme-blue);border-radius:var(--cx-r-pill);font-size:12px;font-weight:600;padding:3px 12px;align-self:flex-start}
        .rs-card .cp-link{margin-top:auto;padding-top:6px}
        .rs-bar{display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin:34px 0 18px}
        .rs-bar input,.rs-bar select{border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-pill);padding:11px 20px;background:#fff;min-width:220px}
        .rs-bar input{flex:1;max-width:420px}
        .rs-filter{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:34px}
        .rs-filter button{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);cursor:pointer;transition:.2s}
        .rs-filter button.active,.rs-filter button:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
        .rs-modal{position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px}
        .rs-modal .box{width:min(1100px,100%);height:90vh;background:#fff;border-radius:var(--cx-r-sm);display:flex;flex-direction:column;overflow:hidden}
        .rs-modal .head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-bottom:1px solid var(--rs-border-primary)}
        .rs-modal .head strong{color:#000}
        .rs-modal iframe{flex:1;width:100%;border:0}
        .rs-modal .close{background:none;border:0;font-size:28px;cursor:pointer;color:#000;line-height:1}
        .rs-actions{display:flex;gap:16px;flex-wrap:wrap;margin-top:auto;padding-top:6px}
        .rs-actions .cp-link{margin:0;padding:0;background:none;border:0;cursor:pointer;justify-content:flex-start}
        .rs-actions .cp-link:hover{background:none;color:var(--rs-theme-green-two)}
    </style>

    <section class="section-space" id="catalogue">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <div class="mt-20">
                        @if (! empty($c['btn1']))<a class="cp-btn cp-btn-primary" href="#catalogue-liste">{{ $c['btn1'] }}</a>@endif
                        @if (! empty($c['btn2']))<a class="cp-btn cp-btn-outline" href="#catalogue-liste">{{ $c['btn2'] }}</a>@endif
                    </div>
                </div>
            </div>

            @if (! empty($c['highlights']))
                <div class="row g-4 mt-30 justify-content-center">
                    @foreach ($c['highlights'] as $h)
                        <div class="col-lg-4 col-md-6">
                            <div class="cp-card cp-card-light" style="height:100%">
                                <div class="cp-icon"><i class="{{ $h['icon'] ?? 'ri-file-line' }}"></i></div>
                                <h4>{{ $h['title'] ?? '' }}</h4>
                                <p style="margin:0">{{ $h['text'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if (! empty($c['band_title']) || ! empty($c['band_text']))
        <section class="cp-band" style="padding:50px 0">
            <div class="container text-center">
                @if (! empty($c['band_title']))<h3 style="color:#fff">{{ $c['band_title'] }}</h3>@endif
                @if (! empty($c['band_text']))<p style="color:#fff;margin:0 auto;max-width:760px">{{ $c['band_text'] }}</p>@endif
            </div>
        </section>
    @endif

    <section class="section-space" id="catalogue-liste">
        <div class="container">
            <h2 class="cp-title text-center">{{ $c['catalogue_title'] }}</h2>

            <div class="rs-bar">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}">
                @if ($years->isNotEmpty())
                    <select wire:model.live="year" aria-label="{{ __('Année') }}">
                        <option value="">{{ __('Toutes les années') }}</option>
                        @foreach ($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
                    </select>
                @endif
            </div>

            @if ($showTypes)
                <div class="rs-filter">
                    <button type="button" wire:click="$set('type','')" @class(['active' => $type === ''])>{{ $c['filter_all'] }}</button>
                    @foreach ($types as $key => [$label, $icon])
                        <button type="button" wire:click="$set('type','{{ $key }}')" wire:key="t-{{ $key }}" @class(['active' => $type === $key])><i class="{{ $icon }}"></i> {{ $label }}</button>
                    @endforeach
                </div>
            @endif

            @if ($items->isEmpty())
                <div class="cp-empty text-center">{{ $c['empty_text'] }}</div>
            @else
                <div class="row g-4">
                    @foreach ($items as $item)
                        <div class="col-lg-4 col-md-6" wire:key="d-{{ $item->id }}">
                            <article class="rs-card">
                                @if ($item->coverUrl())
                                    <img class="rs-cover" src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" loading="lazy">
                                @else
                                    <div class="rs-ico"><i class="{{ $item->typeIcon() }}"></i></div>
                                @endif
                                <span class="rs-tag">{{ $item->typeLabel() }}</span>
                                <h3>{{ $item->title }}</h3>
                                <div class="rs-meta">
                                    @if ($item->year)<span><i class="ri-calendar-line"></i> {{ $item->year }}</span>@endif
                                    @if ($item->author)<span><i class="ri-user-line"></i> {{ $item->author }}</span>@endif
                                    @if ($item->downloads > 0)<span><i class="ri-download-2-line"></i> {{ $item->downloads }}</span>@endif
                                </div>
                                @if ($item->description)<p style="margin:0;font-size:15px">{{ \Illuminate\Support\Str::limit($item->description, 150) }}</p>@endif
                                @if ($item->targetUrl())
                                    <div class="rs-actions">
                                        @if ($item->isReadable())
                                            <button type="button" class="cp-link" @click="doc = '{{ route('resources.read', $item) }}'; title = @js($item->title)"><i class="ri-book-open-line"></i> {{ __('Lire en ligne') }}</button>
                                        @endif
                                        <a class="cp-link" href="{{ route('resources.download', $item) }}" @if (! $item->file) target="_blank" rel="noopener" @endif>
                                            {{ $item->file ? __('Télécharger') : __('Consulter') }} <i class="ri-arrow-right-line"></i>
                                        </a>
                                    </div>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('contact') }}">{{ $c['cta_button'] }}</a>
                <a class="cp-btn" style="border:2px solid #fff;color:#fff" href="{{ route('navigation.faq') }}">{{ __('FAQ') }}</a>
            </div>
        </div>
    </section>
    <div class="rs-modal" x-show="doc" x-cloak x-transition @click.self="doc = null">
        <div class="box">
            <div class="head"><strong x-text="title"></strong><button type="button" class="close" @click="doc = null" aria-label="{{ __('Fermer') }}">{{ __('×') }}</button></div>
            <template x-if="doc"><iframe :src="doc" title="{{ __('Lecteur de document') }}"></iframe></template>
        </div>
    </div>
</main>
