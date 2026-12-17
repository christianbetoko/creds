<main class="bg-primary">
    @php
        $shareUrl = route('opportunities.show', $opportunity->slug);
        $shareDescription = $opportunity->summaryText(200) ?: $opportunity->title;
        $shareImage = $opportunity->imageUrl() ?? asset('creds.png');
        $c = [
            'breadcrumb_label' => __('Opportunités & Carrières'),
            'title' => $opportunity->title,
            'subtitle' => trim(($opportunity->type?->name ?? '').($opportunity->organisation ? ' · '.$opportunity->organisation : '')),
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:site_name" content="CREDS">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:title" content="{{ $opportunity->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $shareImage }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $opportunity->title }}">
        <meta name="twitter:description" content="{{ $shareDescription }}">
        <meta name="twitter:image" content="{{ $shareImage }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .opd-side{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;position:sticky;top:100px}
        .opd-side ul{list-style:none;padding:0;margin:0 0 18px;display:flex;flex-direction:column;gap:14px}
        .opd-side li{display:flex;gap:12px;font-size:15px}
        .opd-side li i{color:var(--rs-theme-blue);font-size:20px}
        .opd-share a{display:inline-flex;width:40px;height:40px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;align-items:center;justify-content:center;margin-right:8px;font-size:18px}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    @if ($opportunity->imageUrl())
                        <img src="{{ $opportunity->imageUrl() }}" alt="{{ $opportunity->title }}" class="w-100 mb-30" style="border-radius:var(--cx-r-md);max-height:420px;object-fit:cover">
                    @endif

                    <span class="cp-eyebrow">{{ $opportunity->type?->name }}</span>
                    <h2 class="cp-title">{{ $opportunity->title }}</h2>
                    @if ($opportunity->summary)<p style="font-size:18px">{{ $opportunity->summary }}</p>@endif
                    @if ($opportunity->description)<div class="mb-30">{!! str((string) $opportunity->description)->sanitizeHtml() !!}</div>@endif

                    @if ($opportunity->eligibility)
                        <h3 class="cp-title" style="font-size:24px">{{ __('Conditions d’éligibilité') }}</h3>
                        <p class="mb-30" style="white-space:pre-line">{{ $opportunity->eligibility }}</p>
                    @endif
                    @if ($opportunity->how_to_apply)
                        <h3 class="cp-title" style="font-size:24px">{{ __('Comment postuler') }}</h3>
                        <p class="mb-30" style="white-space:pre-line">{{ $opportunity->how_to_apply }}</p>
                    @endif

                    @unless ($opportunity->isClosed())
                        @if ($opportunity->apply_url)
                            <a class="cp-btn cp-btn-primary" href="{{ $opportunity->apply_url }}" target="_blank" rel="noopener">{{ __('Postuler en ligne (site externe)') }}</a>
                        @elseif ($opportunity->apply_email && ! $opportunity->accepts_applications)
                            <a class="cp-btn cp-btn-primary" href="mailto:{{ $opportunity->apply_email }}">{{ __('Postuler par e-mail') }}</a>
                        @endif
                        @if ($opportunity->accepts_applications)
                            <a class="cp-btn cp-btn-primary" href="#candidature">{{ __('Postuler') }}</a>
                        @endif
                    @endunless
                    @if ($opportunity->fileUrl())
                        <a class="cp-btn cp-btn-outline" href="{{ $opportunity->fileUrl() }}" target="_blank" rel="noopener">{{ __('Télécharger l’appel') }}</a>
                    @endif

                    @if ($opportunity->accepts_applications)
                        <div class="cp-card cp-card-light mt-40">
                            <h3 class="cp-title" style="font-size:24px">{{ __('Déposer ma candidature') }}</h3>
                            <livewire:opportunity-application-form :opportunity="$opportunity" :key="'apply-'.$opportunity->id" />
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <aside class="opd-side">
                        @if ($opportunity->isClosed())<p class="cp-badge mb-3"><span>{{ __('Clôturé') }}</span></p>@endif
                        <ul>
                            @if ($opportunity->deadline)<li><i class="ri-calendar-line"></i><span>{{ __('Date limite : :date', ['date' => $opportunity->deadline->translatedFormat(__('j F Y'))]) }}</span></li>@endif
                            @if ($opportunity->organisation)<li><i class="ri-building-line"></i><span>{{ $opportunity->organisation }}</span></li>@endif
                            @if ($opportunity->location)<li><i class="ri-map-pin-line"></i><span>{{ $opportunity->location }}</span></li>@endif
                        </ul>
                        <div class="opd-share">
                            <strong class="d-block mb-2">{{ __('Partager') }}</strong>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('Facebook') }}"><i class="ri-facebook-fill"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($opportunity->title) }}" target="_blank" rel="noopener" aria-label="{{ __('X') }}"><i class="ri-twitter-x-fill"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('LinkedIn') }}"><i class="ri-linkedin-fill"></i></a>
                            <a href="https://wa.me/?text={{ urlencode($opportunity->title.' '.$shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('WhatsApp') }}"><i class="ri-whatsapp-fill"></i></a>
                        </div>
                    </aside>
                </div>
            </div>

            @if ($related->isNotEmpty())
                <h3 class="cp-title mt-50" style="font-size:24px">{{ __('Autres opportunités ouvertes') }}</h3>
                <div class="row g-3">
                    @foreach ($related as $r)
                        <div class="col-md-4">
                            <a class="cp-card cp-card-light d-block" style="height:100%" href="{{ route('opportunities.show', $r->slug) }}">
                                <strong>{{ $r->title }}</strong>
                                <div class="small">{{ $r->deadline?->translatedFormat('j F Y') }}</div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</main>
