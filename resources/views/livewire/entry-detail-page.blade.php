<main class="bg-primary">
    @php
        $shareUrl = route('entries.show', $entry->slug);
        $shareDescription = $entry->summaryText(200) ?: $entry->title;
        $c = [
            'breadcrumb_label' => $entry->type?->name ?? __('Initiatives'),
            'title' => $entry->title,
            'subtitle' => $entry->happened_at?->translatedFormat('F Y') ?? '',
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $entry->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $entry->imageUrl() ?? asset('creds.png') }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 ct-prose">
                    @if ($entry->imageUrl())
                        <img src="{{ $entry->imageUrl() }}" alt="{{ $entry->title }}" class="w-100 mb-30" style="border-radius:var(--cx-r-md);max-height:420px;object-fit:cover">
                    @endif
                    @if ($entry->summary)<p style="font-size:18px">{{ $entry->summary }}</p>@endif
                    @if ($entry->body)<p>{{ $entry->body }}</p>@endif
                    @if ($entry->fileUrl())
                        <p><a class="cp-btn cp-btn-outline" href="{{ $entry->fileUrl() }}" target="_blank" rel="noopener"><i class="ri-download-2-line"></i> {{ __('Télécharger le document') }}</a></p>
                    @endif
                    @if ($entry->url)
                        <p><a class="cp-btn cp-btn-outline" href="{{ $entry->url }}" target="_blank" rel="noopener"><i class="ri-external-link-line"></i> {{ __('En savoir plus') }}</a></p>
                    @endif
                </div>
                <div class="col-lg-4">
                    <aside class="ct-side">
                        <ul>
                            @if ($entry->type)<li><i class="ri-price-tag-3-line"></i><span><strong>{{ __('Catégorie') }}</strong><br>{{ $entry->type->name }}</span></li>@endif
                            @if ($entry->happened_at)<li><i class="ri-calendar-line"></i><span><strong>{{ __('Date') }}</strong><br>{{ $entry->happened_at->translatedFormat('F Y') }}</span></li>@endif
                            @if ($entry->location)<li><i class="ri-map-pin-line"></i><span><strong>{{ __('Lieu') }}</strong><br>{{ $entry->location }}</span></li>@endif
                            @if ($entry->beneficiaries)<li><i class="ri-group-line"></i><span><strong>{{ __('Bénéficiaires') }}</strong><br>{{ $entry->beneficiaries }}</span></li>@endif
                            @if ($entry->person)<li><i class="ri-user-voice-line"></i><span><strong>{{ $entry->person_role ?: __('Témoin') }}</strong><br>{{ $entry->person }}</span></li>@endif
                        </ul>
                        <div class="ct-share mb-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('Facebook') }}"><i class="ri-facebook-fill"></i></a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($entry->title) }}" target="_blank" rel="noopener" aria-label="{{ __('X') }}"><i class="ri-twitter-x-fill"></i></a>
                            <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener" aria-label="{{ __('LinkedIn') }}"><i class="ri-linkedin-fill"></i></a>
                        </div>
                        @if ($entry->type)
                            <a class="cp-btn cp-btn-primary w-100 justify-content-center" href="{{ route('navigation.'.$entry->type->page) }}">{{ __('Retour à :name', ['name' => $entry->type->name]) }}</a>
                        @endif
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>
