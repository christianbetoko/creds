<main class="bg-primary" x-data="{ doc: null }" @keydown.escape.window="doc = null">
    @php
        $shareUrl = route('publications.show', $publication->slug);
        $shareDescription = \Illuminate\Support\Str::limit(trim(strip_tags((string) $publication->abstract)), 200) ?: $publication->title;
        $shareImage = $publication->coverUrl() ?? asset('creds.png');
        $c = [
            'breadcrumb_label' => __('Publications scientifiques'),
            'title' => $publication->title,
            'subtitle' => trim(($publication->type?->name ?? '').($publication->year ? ' · '.$publication->year : '')),
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:site_name" content="CREDS">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:title" content="{{ $publication->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $shareImage }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $publication->title }}">
        <meta name="twitter:description" content="{{ $shareDescription }}">
        <meta name="twitter:image" content="{{ $shareImage }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .pbd-side{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;position:sticky;top:100px}
        .pbd-side ul{list-style:none;padding:0;margin:0 0 18px;display:flex;flex-direction:column;gap:14px}
        .pbd-side li{display:flex;gap:12px;font-size:15px}
        .pbd-side li i{color:var(--rs-theme-blue);font-size:20px}
        .pbd-share a{display:inline-flex;width:40px;height:40px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;align-items:center;justify-content:center;margin-right:8px;font-size:18px}
        .pbd-kw{display:inline-block;background:rgba(7,40,100,.08);color:var(--rs-theme-blue);border-radius:var(--cx-r-pill);padding:3px 12px;font-size:13px;margin:0 6px 6px 0}
        .rs-modal{position:fixed;inset:0;background:rgba(0,0,0,.85);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px}
        .rs-modal .box{width:min(1100px,100%);height:90vh;background:#fff;border-radius:var(--cx-r-sm);display:flex;flex-direction:column;overflow:hidden}
        .rs-modal .head{display:flex;align-items:center;justify-content:space-between;padding:12px 18px;border-bottom:1px solid var(--rs-border-primary)}
        .rs-modal .head strong{color:#000}
        .rs-modal iframe{flex:1;width:100%;border:0}
        .rs-modal .close{background:none;border:0;font-size:28px;cursor:pointer;color:#000;line-height:1}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    @if ($publication->coverUrl())
                        <img src="{{ $publication->coverUrl() }}" alt="{{ $publication->title }}" class="mb-30" style="border-radius:var(--cx-r-md);max-height:420px;max-width:100%;object-fit:cover">
                    @endif

                    <span class="cp-eyebrow">{{ $publication->type?->name }}</span>
                    <h2 class="cp-title">{{ $publication->title }}</h2>
                    @if ($publication->authors)<p><strong>{{ $publication->authors }}</strong></p>@endif
                    @if ($publication->members->isNotEmpty())
                        <p class="small">{{ __('Chercheurs du CREDS :') }}
                            @foreach ($publication->members as $author)
                                <a href="{{ $author->profileUrl() }}">{{ $author->name }}</a>@if (! $loop->last), @endif
                            @endforeach
                        </p>
                    @endif

                    @if ($publication->abstract)
                        <h3 class="cp-title" style="font-size:24px">{{ __('Résumé') }}</h3>
                        <p style="white-space:pre-line">{{ $publication->abstract }}</p>
                    @endif

                    @if ($publication->keywordList())
                        <div class="mb-30">
                            @foreach ($publication->keywordList() as $k)<span class="pbd-kw">{{ $k }}</span>@endforeach
                        </div>
                    @endif

                    <div class="cp-card cp-card-light mb-30">
                        <strong class="d-block mb-1">{{ __('Comment citer') }}</strong>
                        <span>{{ $publication->citation() }}</span>
                    </div>

                    <div>
                        @if ($publication->isReadable())
                            <button type="button" class="cp-btn cp-btn-primary" @click="doc = '{{ route('publications.read', $publication) }}'"><i class="ri-book-open-line"></i> {{ __('Lire en ligne') }}</button>
                        @endif
                        @if ($publication->file || $publication->url)
                            <a class="cp-btn cp-btn-outline" href="{{ route('publications.download', $publication) }}" @if (! $publication->file) target="_blank" rel="noopener" @endif>{{ $publication->file ? __('Télécharger') : __('Consulter') }}</a>
                        @endif
                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="pbd-side">
                        <ul>
                            @if ($publication->year)<li><i class="ri-calendar-line"></i><span>{{ $publication->year }}</span></li>@endif
                            @if ($publication->source)<li><i class="ri-book-2-line"></i><span>{{ $publication->source }}</span></li>@endif
                            @if ($publication->program)<li><i class="ri-stack-line"></i><span><a href="{{ route('programs.show', $publication->program->slug) }}">{{ __('Programme :number', ['number' => $publication->program->number]) }} — {{ $publication->program->title }}</a></span></li>@endif
                            @if ($publication->programme)<li><i class="ri-flask-line"></i><span>{{ $publication->programme }}</span></li>@endif
                            @if ($publication->doi)<li><i class="ri-links-line"></i><span><a href="{{ $publication->doiUrl() }}" target="_blank" rel="noopener">{{ __('DOI :') }} {{ $publication->doi }}</a></span></li>@endif
                            @if ($publication->identifier)<li><i class="ri-barcode-line"></i><span>{{ $publication->identifier }}</span></li>@endif
                            @if ($publication->downloads > 0)<li><i class="ri-download-2-line"></i><span>{{ __(':count téléchargement(s)', ['count' => $publication->downloads]) }}</span></li>@endif
                        </ul>

                        <div class="pbd-share">
                            <strong class="d-block mb-2">{{ __('Partager') }}</strong>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('Facebook') }}"><i class="ri-facebook-fill"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($publication->title) }}" target="_blank" rel="noopener" aria-label="{{ __('X') }}"><i class="ri-twitter-x-fill"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('LinkedIn') }}"><i class="ri-linkedin-fill"></i></a>
                            <a href="https://wa.me/?text={{ urlencode($publication->title.' '.$shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('WhatsApp') }}"><i class="ri-whatsapp-fill"></i></a>
                        </div>
                    </aside>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <h3 class="cp-title mt-50" style="font-size:24px">{{ __('Publications liées') }}</h3>
                <div class="row g-3">
                    @foreach ($related as $r)
                        <div class="col-md-4">
                            <a class="cp-card cp-card-light d-block" style="height:100%" href="{{ route('publications.show', $r->slug) }}">
                                <strong>{{ $r->title }}</strong>
                                <div class="small">{{ $r->authors }} {{ $r->year ? '· '.$r->year : '' }}</div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="rs-modal" x-show="doc" x-cloak x-transition @click.self="doc = null">
        <div class="box">
            <div class="head"><strong>{{ $publication->title }}</strong><button type="button" class="close" @click="doc = null" aria-label="{{ __('Fermer') }}">{{ __('×') }}</button></div>
            <template x-if="doc"><iframe :src="doc" title="{{ __('Lecteur de document') }}"></iframe></template>
        </div>
    </div>
</main>
