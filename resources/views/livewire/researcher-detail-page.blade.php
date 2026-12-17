<main class="bg-primary">
    @php
        $profileUrl = route('researchers.show', $member->slug);
        $description = \Illuminate\Support\Str::limit(trim(collect([$member->grade, $member->expertise, $member->qualification ?: $member->bio])->filter()->implode(' — ')), 160) ?: $member->name;
        $isResearcher = $member->group === 'chercheur';
        $c = [
            'breadcrumb_label' => $isResearcher ? __('Nos chercheurs') : ($groupName ?: __('Équipe')),
            'title' => $member->name,
            'subtitle' => collect([$member->role, $member->grade])->filter()->implode(' · ') ?: ($groupName ?: 'CREDS'),
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $description }}">
        <link rel="canonical" href="{{ $profileUrl }}">
        <meta property="og:type" content="profile">
        <meta property="og:title" content="{{ $member->name }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ $profileUrl }}">
        <meta property="og:image" content="{{ $member->photoUrl() ?? asset('creds.png') }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <style>
        .rp-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:30px;text-align:center;position:sticky;top:110px}
        .rp-photo{width:180px;height:180px;margin:0 auto 18px;border-radius:50%;padding:6px;border:2px dashed rgba(21,166,86,.55)}
        .rp-photo img,.rp-photo div{width:100%;height:100%;border-radius:50%;object-fit:cover;object-position:top center}
        .rp-photo div{display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));color:#fff;font-family:var(--rs-ff-title);font-size:54px;font-weight:700}
        .rp-card h2{font-size:24px;color:var(--rs-theme-blue);margin:0 0 6px}
        .rp-card .ct-tag{display:inline-block;margin-bottom:6px}
        .rp-card p{margin:0 0 4px;font-size:14px;color:var(--rs-text-secondary)}
        .rp-links{display:flex;justify-content:center;flex-wrap:wrap;gap:8px;margin-top:18px;padding-top:16px;border-top:1px solid var(--cx-soft)}
        .rp-links a{width:38px;height:38px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;transition:.25s}
        .rp-links a:hover{background:var(--rs-theme-green-two);transform:translateY(-3px)}
        .rp-block{margin-bottom:38px}
        .rp-block > h3{display:flex;align-items:center;gap:10px;font-size:22px;color:var(--rs-theme-blue);margin:0 0 16px;padding-bottom:10px;border-bottom:2px solid var(--cx-border)}
        .rp-block > h3 i{color:var(--rs-theme-green-two)}
        .rp-chips{display:flex;flex-wrap:wrap;gap:10px}
        .rp-chips a{display:inline-flex;align-items:center;gap:10px;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-sm);padding:10px 16px;color:var(--rs-title-primary);font-weight:500;transition:.2s}
        .rp-chips a b{background:var(--rs-theme-blue);color:#fff;border-radius:50%;width:30px;height:30px;display:flex;align-items:center;justify-content:center;font-size:13px}
        .rp-chips a:hover{border-color:var(--rs-theme-green-two)}
        .rp-pub{display:block;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-sm);padding:16px 20px;margin-bottom:10px;transition:.2s}
        .rp-pub:hover{border-color:var(--rs-theme-green-two);transform:translateX(4px)}
        .rp-pub strong{display:block;color:var(--rs-title-primary)}
        .rp-pub span{font-size:13px;color:var(--rs-text-secondary)}
        @media(max-width:991px){.rp-card{position:static}}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <aside class="rp-card">
                        <div class="rp-photo">
                            @if ($member->photoUrl())
                                <img src="{{ $member->photoUrl() }}" alt="{{ $member->name }}">
                            @else
                                <div aria-hidden="true">{{ $member->initials() }}</div>
                            @endif
                        </div>
                        <h2>{{ $member->name }}</h2>
                        @if ($member->grade)<span class="ct-tag">{{ $member->grade }}</span>@endif
                        @if ($member->role)<p><strong>{{ $member->role }}</strong></p>@endif
                        @if ($member->institution)<p>{{ $member->institution }}</p>@endif
                        @if ($groupName)<p><i class="ri-team-line"></i> {{ $groupName }}</p>@endif
                        @if ($member->socialLinks())
                            <div class="rp-links">
                                @foreach ($member->socialLinks() as $l)
                                    <a href="{{ $l['url'] }}" @if (! str_starts_with($l['url'], 'mailto:')) target="_blank" rel="noopener noreferrer" @endif aria-label="{{ $l['label'] }}" title="{{ $l['label'] }}"><i class="{{ $l['icon'] }}" aria-hidden="true"></i></a>
                                @endforeach
                            </div>
                        @endif
                        <a class="cp-btn cp-btn-outline w-100 justify-content-center mt-20" href="{{ $isResearcher ? route('navigation.chercheurs') : route('equipe') }}">
                            <i class="ri-arrow-left-line" aria-hidden="true"></i> {{ $isResearcher ? __('Tous les chercheurs') : __('Toute l’équipe') }}
                        </a>
                    </aside>
                </div>

                <div class="col-lg-8">
                    @if ($member->expertise)
                        <div class="rp-block">
                            <h3><i class="ri-focus-3-line" aria-hidden="true"></i> {{ __('Domaines d’expertise') }}</h3>
                            <div class="rp-chips">
                                @foreach (preg_split('/\s*[,;]\s*/', $member->expertise) as $domain)
                                    @if (filled($domain))<span class="ct-tag" style="font-size:14px;padding:6px 14px">{{ $domain }}</span>@endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($member->qualification)
                        <div class="rp-block ct-prose">
                            <h3><i class="ri-award-line" aria-hidden="true"></i> {{ __('Synthèse de qualification') }}</h3>
                            <p>{{ $member->qualification }}</p>
                        </div>
                    @endif

                    @if ($member->bio)
                        <div class="rp-block ct-prose">
                            <h3><i class="ri-user-line" aria-hidden="true"></i> {{ __('Biographie') }}</h3>
                            <p>{{ $member->bio }}</p>
                        </div>
                    @endif

                    @if ($programs->isNotEmpty())
                        <div class="rp-block">
                            <h3><i class="ri-stack-line" aria-hidden="true"></i> {{ __('Programme(s) scientifique(s)') }}</h3>
                            <div class="rp-chips">
                                @foreach ($programs as $p)
                                    <a href="{{ route('programs.show', $p->slug) }}"><b>{{ str_pad((string) $p->number, 2, '0', STR_PAD_LEFT) }}</b> {{ $p->title }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($projects->isNotEmpty())
                        <div class="rp-block">
                            <h3><i class="ri-flask-line" aria-hidden="true"></i> {{ __('Projets') }}</h3>
                            <div class="row g-3">
                                @foreach ($projects as $project)
                                    <div class="col-md-6">
                                        <article class="ct-card">
                                            <span class="ct-status {{ $project->status === 'completed' ? 'muted' : ($project->status === 'upcoming' ? 'soon' : '') }}">{{ $project->statusLabel() }}</span>
                                            <h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                                            @if ($project->period())<div class="ct-meta"><span><i class="ri-calendar-line"></i> {{ $project->period() }}</span></div>@endif
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($publications->isNotEmpty())
                        <div class="rp-block">
                            <h3><i class="ri-book-open-line" aria-hidden="true"></i> {{ __('Publications (:count)', ['count' => $publications->count()]) }}</h3>
                            @foreach ($publications as $pub)
                                <a class="rp-pub" href="{{ route('publications.show', $pub->slug) }}">
                                    <strong>{{ $pub->title }}</strong>
                                    <span>{{ collect([$pub->type?->name, $pub->year, $pub->source])->filter()->implode(' · ') }}</span>
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if (! $member->expertise && ! $member->qualification && ! $member->bio && $programs->isEmpty() && $projects->isEmpty() && $publications->isEmpty())
                        <p class="cp-empty">{{ __('Le profil détaillé sera publié après validation.') }}</p>
                    @endif

                    <p class="small mt-30" style="color:var(--rs-text-secondary)"><i class="ri-time-line"></i> {{ __('Fiche mise à jour le :date', ['date' => $member->updated_at?->translatedFormat(__('j F Y'))]) }}</p>
                </div>
            </div>
        </div>
    </section>
</main>
