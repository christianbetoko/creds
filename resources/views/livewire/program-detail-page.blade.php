<main class="bg-primary">
    @php
        $shareUrl = route('programs.show', $program->slug);
        $shareDescription = $program->summaryText(200) ?: $program->title;
        $c = [
            'breadcrumb_label' => __('Programmes'),
            'title' => $program->title,
            'subtitle' => 'Programme '.$program->number,
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $program->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $program->imageUrl() ?? asset('creds.png') }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 ct-prose">
                    @if ($program->imageUrl())
                        <img src="{{ $program->imageUrl() }}" alt="{{ $program->title }}" class="w-100 mb-30" style="border-radius:var(--cx-r-md);max-height:420px;object-fit:cover">
                    @endif
                    @if ($program->summary)<p style="font-size:18px">{{ $program->summary }}</p>@endif
                    @php($toLines = fn ($text) => preg_split('/\r\n|\r|\n/', (string) $text, -1, PREG_SPLIT_NO_EMPTY))
                    @if ($program->objective)
                        <div class="pg-objective">
                            <span><i class="ri-focus-3-line" aria-hidden="true"></i> {{ __('Objectif général') }}</span>
                            <p>{{ $program->objective }}</p>
                        </div>
                    @endif
                    @if ($program->problematic)
                        <h3>{{ __('Contexte') }}</h3>
                        @foreach ($toLines($program->problematic) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                    @endif
                    @if ($program->themes)
                        <h3>{{ __('Thématiques prioritaires') }}</h3>
                        <ul class="pg-themes">
                            @foreach ($toLines($program->themes) as $theme)<li>{{ $theme }}</li>@endforeach
                        </ul>
                    @endif
                    @if ($program->results)
                        <h3>{{ __('Résultats attendus') }}</h3>
                        <ul class="cp-list mb-4">
                            @foreach ($toLines($program->results) as $result)<li>{{ $result }}</li>@endforeach
                        </ul>
                    @endif
                    <style>
                        .pg-objective{margin:8px 0 28px;padding:22px 24px;border-radius:var(--cx-r-md);background:linear-gradient(135deg,rgba(31,157,85,.1),rgba(0,58,101,.06));border-left:4px solid var(--rs-theme-green-two,var(--cx-green))}
                        .pg-objective span{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--rs-theme-green-two,var(--cx-green))}
                        .pg-objective p{margin:8px 0 0;font-size:18px;font-weight:500;color:var(--rs-theme-blue,var(--cx-blue))}
                        .pg-themes{list-style:none;margin:0 0 24px;padding:0;display:flex;flex-wrap:wrap;gap:8px}
                        .pg-themes li{padding:7px 14px;border-radius:var(--cx-r-pill);background:#fff;border:1px solid #e1e8e4;font-size:14px;color:#24443a}
                    </style>

                    <h3>{{ __('Projets du programme') }}</h3>
                    @forelse ($projects as $project)
                        <article class="ct-card mb-3">
                            <span class="ct-status {{ $project->status === 'completed' ? 'muted' : ($project->status === 'upcoming' ? 'soon' : '') }}">{{ $project->statusLabel() }}</span>
                            <h3 style="margin:0"><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                            <p style="margin:0;font-size:15px">{{ $project->summaryText(160) }}</p>
                        </article>
                    @empty
                        <p>{{ __('Aucun projet n’est publié pour ce programme pour le moment.') }}</p>
                    @endforelse

                    @if ($publications->isNotEmpty())
                        <h3>{{ __('Publications issues du programme') }}</h3>
                        @foreach ($publications as $pub)
                            <article class="ct-card mb-3">
                                @if ($pub->type)<span class="ct-tag">{{ $pub->type->name }}</span>@endif
                                <h3 style="margin:0"><a href="{{ route('publications.show', $pub->slug) }}">{{ $pub->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($pub->year)<span><i class="ri-calendar-line"></i> {{ $pub->year }}</span>@endif
                                    @if ($pub->authors)<span><i class="ri-user-line"></i> {{ $pub->authors }}</span>@endif
                                </div>
                            </article>
                        @endforeach
                        <a class="cp-btn cp-btn-outline" href="{{ route('navigation.articles', ['programme' => $program->id]) }}">{{ __('Toutes les publications du programme') }}</a>
                    @endif
                </div>
                <div class="col-lg-4">
                    <aside class="ct-side">
                        <ul>
                            @if ($program->leader)<li><i class="ri-user-star-line"></i><span><strong>{{ __('Responsable') }}</strong><br>{{ $program->leader }}</span></li>@endif
                            @if ($program->team)<li><i class="ri-team-line"></i><span><strong>{{ __('Équipe') }}</strong><br><span style="white-space:pre-line">{{ $program->team }}</span></span></li>@endif
                        </ul>
                        @include('partials.member-list', ['members' => $members, 'title' => __('Chercheurs du programme')])
                        <a class="cp-btn cp-btn-primary w-100 justify-content-center" href="{{ route('navigation.programmes') }}">{{ __('Tous les programmes') }}</a>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>
