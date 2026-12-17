<main class="bg-primary" x-data="{ video: null }" @keydown.escape.window="video = null">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .md-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);overflow:hidden;display:flex;flex-direction:column;height:100%;transition:transform .25s,box-shadow .25s}
        .md-card:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .md-thumb{position:relative;aspect-ratio:16/9;background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));display:flex;align-items:center;justify-content:center;color:#fff;font-size:56px;overflow:hidden}
        .md-thumb img{width:100%;height:100%;object-fit:cover}
        .md-play{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:rgba(7,25,70,.35);font-size:64px;color:#fff;border:0;width:100%;cursor:pointer}
        .md-badge{position:absolute;top:12px;left:12px;background:#fff;color:var(--rs-theme-blue);border-radius:var(--cx-r-pill);font-size:12px;font-weight:600;padding:4px 12px;display:inline-flex;gap:6px;align-items:center}
        .md-body{padding:22px;display:flex;flex-direction:column;gap:8px;flex:1}
        .md-body h3{font-size:20px;margin:0;color:var(--rs-title-primary)}
        .md-meta{font-size:13px;color:var(--rs-text-secondary)}
        .md-body .cp-link{margin-top:auto;padding-top:6px}
        .md-filter{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:34px}
        .md-filter button{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);cursor:pointer;transition:.2s}
        .md-filter button.active,.md-filter button:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
        .md-modal{position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px}
        .md-modal .box{width:min(960px,100%);aspect-ratio:16/9;position:relative}
        .md-modal iframe{width:100%;height:100%;border:0;border-radius:var(--cx-r-sm)}
        .md-modal .close{position:absolute;top:-44px;right:0;background:none;border:0;color:#fff;font-size:32px;cursor:pointer}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            <div class="md-filter mt-40">
                <button type="button" wire:click="$set('type','')" @class(['active' => $type === ''])>{{ $c['filter_all'] }}</button>
                @foreach ($types as $slug => [$label, $icon])
                    <button type="button" wire:click="$set('type','{{ $slug }}')" wire:key="t-{{ $slug }}" @class(['active' => $type === $slug])><i class="{{ $icon }}"></i> {{ $label }}</button>
                @endforeach
            </div>

            @if ($items->isEmpty())
                <div class="cp-empty text-center">{{ $c['empty_text'] }}</div>
            @else
                <div class="row g-4">
                    @foreach ($items as $item)
                        @php($yt = $item->youtubeId())
                        <div class="col-lg-4 col-md-6" wire:key="m-{{ $item->id }}">
                            <article class="md-card">
                                <div class="md-thumb">
                                    @if ($item->imageUrl())
                                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" loading="lazy">
                                    @else
                                        <i class="{{ $item->typeIcon() }}"></i>
                                    @endif
                                    @if ($yt)
                                        <button type="button" class="md-play" @click="video = '{{ $yt }}'" aria-label="{{ __('Lire la vidéo') }}"><i class="ri-play-circle-fill"></i></button>
                                    @endif
                                    <span class="md-badge"><i class="{{ $item->typeIcon() }}"></i>{{ $item->typeLabel() }}@if ($item->is_featured) · {{ $c['featured_label'] }}@endif</span>
                                </div>
                                <div class="md-body">
                                    <h3>{{ $item->title }}</h3>
                                    <div class="md-meta">
                                        @if ($item->published_at){{ $item->published_at->translatedFormat('j F Y') }}@endif
                                        @if ($item->source) · {{ $item->source }}@endif
                                    </div>
                                    @if ($item->summary)<p style="margin:0;font-size:15px">{{ \Illuminate\Support\Str::limit($item->summary, 150) }}</p>@endif
                                    @if ($yt)
                                        <a href="#" class="cp-link" @click.prevent="video = '{{ $yt }}'">{{ __('Regarder') }} <i class="ri-arrow-right-line"></i></a>
                                    @elseif ($item->targetUrl())
                                        <a href="{{ $item->targetUrl() }}" class="cp-link" target="_blank" rel="noopener">
                                            {{ $item->file && ! $item->url ? __('Télécharger') : ($item->type === 'podcast' ? __('Écouter') : __('Consulter')) }} <i class="ri-arrow-right-line"></i>
                                        </a>
                                    @endif
                                </div>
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
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.actualites') }}">{{ $c['cta_button'] }}</a>
                <a class="cp-btn" style="border:2px solid #fff;color:#fff" href="{{ route('contact') }}">{{ $c['cta_button2'] }}</a>
            </div>
        </div>
    </section>

    <div class="md-modal" x-show="video" x-cloak x-transition @click.self="video = null">
        <div class="box">
            <button type="button" class="close" @click="video = null" aria-label="{{ __('Fermer') }}">{{ __('×') }}</button>
            <template x-if="video">
                <iframe :src="'https://www.youtube-nocookie.com/embed/' + video + '?autoplay=1'" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            </template>
        </div>
    </div>
</main>
