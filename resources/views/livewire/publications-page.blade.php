<main class="bg-primary" x-data="{ doc: null, title: '' }" @keydown.escape.window="doc = null">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .pb-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;display:flex;flex-direction:column;gap:10px;height:100%;transition:transform .25s,box-shadow .25s}
        .pb-card:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .pb-card h3{font-size:20px;margin:0;color:var(--rs-title-primary)}
        .pb-card h3 a{color:inherit}
        .pb-cover{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:var(--cx-r-sm)}
        .pb-meta{font-size:13px;color:var(--rs-text-secondary);display:flex;gap:10px;flex-wrap:wrap}
        .pb-tag{background:rgba(7,40,100,.08);color:var(--rs-theme-blue);border-radius:var(--cx-r-pill);font-size:12px;font-weight:600;padding:3px 12px;align-self:flex-start}
        .pb-actions{display:flex;gap:16px;flex-wrap:wrap;margin-top:auto;padding-top:6px}
        .pb-actions .cp-link{margin:0;padding:0;background:none;border:0;cursor:pointer;justify-content:flex-start}
        .pb-actions .cp-link:hover{background:none;color:var(--rs-theme-green-two)}
        .pb-bar{display:flex;gap:12px;flex-wrap:wrap;justify-content:center;margin:34px 0 18px}
        .pb-bar input,.pb-bar select{border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-pill);padding:11px 20px;background:#fff;min-width:220px}
        .pb-bar input{flex:1;max-width:420px}
        .pb-nav{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:34px}
        .pb-nav a{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);transition:.2s}
        .pb-nav a.active,.pb-nav a:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
        .rs-modal{position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px}
        .rs-modal .box{width:min(1100px,100%);height:90vh;background:#fff;border-radius:var(--cx-r-sm);display:flex;flex-direction:column;overflow:hidden}
        .rs-modal .head{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 18px;border-bottom:1px solid var(--rs-border-primary)}
        .rs-modal .head strong{color:#000}
        .rs-modal iframe{flex:1;width:100%;border:0}
        .rs-modal .close{background:none;border:0;font-size:28px;cursor:pointer;color:#000;line-height:1}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <div class="mt-20">
                        <a class="cp-btn cp-btn-primary" href="#catalogue-liste">{{ $slug === 'revue' ? ($c['btn_issues'] ?? __('Consulter les numéros')) : __('Rechercher une publication') }}</a>
                        @if ($slug === 'revue')
                            <a class="cp-btn cp-btn-outline" href="#soumission">{{ $c['btn_submit'] ?? __('Soumettre un article') }}</a>
                        @endif
                    </div>
                </div>
            </div>

            @if ($slug === 'revue')
                <div class="row justify-content-center mt-30">
                    <div class="col-xl-8">
                        <div class="cp-card cp-card-light text-center">
                            <h4 style="margin-bottom:6px">{{ $c['journal_name'] }}</h4>
                            <p style="margin:0">{{ __('ISSN :') }} {{ $c['journal_issn'] }}</p>
                        </div>
                    </div>
                </div>
                @if (! empty($c['policies']))
                    <div class="row g-4 mt-20">
                        @foreach ($c['policies'] as $p)
                            <div class="col-lg-3 col-md-6">
                                <div class="cp-card cp-card-light" style="height:100%">
                                    <div class="cp-icon"><i class="{{ $p['icon'] ?? 'ri-file-line' }}"></i></div>
                                    <h5>{{ $p['name'] ?? '' }}</h5>
                                    <p style="margin:0;font-size:14px">{{ $p['text'] ?? '' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="section-space" id="catalogue-liste" style="padding-top:0">
        <div class="container">
            <div class="pb-nav">
                @foreach ($siblings as $s)
                    <a href="{{ route('navigation.'.$s->page) }}" @class(['active' => $s->slug === $slug])><i class="{{ $s->icon }}"></i> {{ $s->name }}</a>
                @endforeach
            </div>

            <div class="pb-bar">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}">
                @if ($years->isNotEmpty())
                    <select wire:model.live="year" aria-label="{{ __('Année') }}">
                        <option value="">{{ __('Toutes les années') }}</option>
                        @foreach ($years as $y)<option value="{{ $y }}">{{ $y }}</option>@endforeach
                    </select>
                @endif
                @if ($programs->isNotEmpty())
                    <select wire:model.live="program" aria-label="{{ __('Programme') }}">
                        <option value="">{{ __('Tous les programmes') }}</option>
                        @foreach ($programs as $pr)<option value="{{ $pr->id }}">{{ $pr->number }}. {{ \Illuminate\Support\Str::limit($pr->title, 45) }}</option>@endforeach
                    </select>
                @endif
                @if ($authors->isNotEmpty())
                    <select wire:model.live="author" aria-label="{{ __('Auteur') }}">
                        <option value="">{{ __('Tous les auteurs') }}</option>
                        @foreach ($authors as $au)<option value="{{ $au->id }}">{{ $au->name }}</option>@endforeach
                    </select>
                @endif
            </div>

            @if ($items->isEmpty())
                <div class="cp-empty text-center">{{ $c['empty_text'] }}</div>
            @else
                <div class="row g-4">
                    @foreach ($items as $item)
                        <div class="col-lg-4 col-md-6" wire:key="p-{{ $item->id }}">
                            <article class="pb-card">
                                @if ($item->coverUrl())
                                    <img class="pb-cover" src="{{ $item->coverUrl() }}" alt="{{ $item->title }}" loading="lazy">
                                @endif
                                <span class="pb-tag">{{ $item->type?->name }}</span>
                                <h3><a href="{{ route('publications.show', $item->slug) }}">{{ $item->title }}</a></h3>
                                <div class="pb-meta">
                                    @if ($item->year)<span><i class="ri-calendar-line"></i> {{ $item->year }}</span>@endif
                                    @if ($item->authors)<span><i class="ri-user-line"></i> {{ $item->authors }}</span>@endif
                                    @if ($item->program)<span><i class="ri-stack-line"></i> {{ __('Programme :number', ['number' => $item->program->number]) }}</span>@endif
                                </div>
                                @if ($item->abstract)<p style="margin:0;font-size:15px">{{ \Illuminate\Support\Str::limit($item->abstract, 150) }}</p>@endif
                                <div class="pb-actions">
                                    <a class="cp-link" href="{{ route('publications.show', $item->slug) }}">{{ __('Détails') }} <i class="ri-arrow-right-line"></i></a>
                                    @if ($item->isReadable())
                                        <button type="button" class="cp-link" @click="doc = '{{ route('publications.read', $item) }}'; title = @js($item->title)"><i class="ri-book-open-line"></i> {{ __('Lire en ligne') }}</button>
                                    @endif
                                    @if ($item->file || $item->url)
                                        <a class="cp-link" href="{{ route('publications.download', $item) }}" @if (! $item->file) target="_blank" rel="noopener" @endif>{{ $item->file ? __('Télécharger') : __('Consulter') }}</a>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if ($slug === 'revue')
        <section class="section-space-bottom" id="soumission">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-8">
                        <h2 class="cp-title text-center">{{ $c['submit_title'] ?? __('Soumettre un article') }}</h2>
                        <p class="text-center">{{ $c['submit_text'] ?? '' }}</p>
                        <div style="background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px">
                            <livewire:collaboration-form kind="article" page="revue" :key="'collab-revue'" />
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('contact') }}">{{ $c['cta_button'] }}</a>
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
