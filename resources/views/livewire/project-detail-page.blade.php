<main class="bg-primary">
    @php
        $shareUrl = route('projects.show', $project->slug);
        $shareDescription = $project->summaryText(200) ?: $project->title;
        $c = [
            'breadcrumb_label' => __('Projets'),
            'title' => $project->title,
            'subtitle' => trim($project->statusLabel().($project->program ? ' · '.$project->program->title : '')),
        ];
        $sections = [
            'Contexte' => $project->context,
            'Objectifs' => $project->objectives,
            'Méthodologie' => $project->methodology,
            'Résultats' => $project->results,
            'Impact' => $project->impact,
        ];
    @endphp
    @push('meta')
        <meta name="description" content="{{ $shareDescription }}">
        <link rel="canonical" href="{{ $shareUrl }}">
        <meta property="og:type" content="article">
        <meta property="og:title" content="{{ $project->title }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ $shareUrl }}">
        <meta property="og:image" content="{{ $project->imageUrl() ?? asset('creds.png') }}">
    @endpush

    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8 ct-prose">
                    @if ($project->imageUrl())
                        <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" class="w-100 mb-30" style="border-radius:var(--cx-r-md);max-height:420px;object-fit:cover">
                    @endif
                    @if ($project->summary)<p style="font-size:18px">{{ $project->summary }}</p>@endif
                    @foreach ($sections as $label => $text)
                        @if (filled($text))<h3>{{ $label }}</h3><p>{{ $text }}</p>@endif
                    @endforeach
                </div>
                <div class="col-lg-4">
                    <aside class="ct-side">
                        <ul>
                            <li><i class="ri-flag-line"></i><span><strong>{{ __('Statut') }}</strong><br>{{ $project->statusLabel() }}</span></li>
                            @if ($project->program)<li><i class="ri-stack-line"></i><span><strong>{{ __('Programme') }}</strong><br><a href="{{ route('programs.show', $project->program->slug) }}">{{ $project->program->title }}</a></span></li>@endif
                            @if ($project->location)<li><i class="ri-map-pin-line"></i><span><strong>{{ __('Localisation') }}</strong><br>{{ $project->location }}</span></li>@endif
                            @if ($project->period())<li><i class="ri-calendar-line"></i><span><strong>{{ __('Période') }}</strong><br>{{ $project->period() }}</span></li>@endif
                            @if ($project->team)<li><i class="ri-team-line"></i><span><strong>{{ __('Équipe') }}</strong><br><span style="white-space:pre-line">{{ $project->team }}</span></span></li>@endif
                            @if ($project->partners)<li><i class="ri-hand-heart-line"></i><span><strong>{{ __('Partenaires') }}</strong><br><span style="white-space:pre-line">{{ $project->partners }}</span></span></li>@endif
                            @if ($project->funding)<li><i class="ri-coin-line"></i><span><strong>{{ __('Financement') }}</strong><br>{{ $project->funding }}</span></li>@endif
                        </ul>
                        @include('partials.member-list', ['members' => $project->members, 'title' => __('Chercheurs du CREDS')])
                        <a class="cp-btn cp-btn-primary w-100 justify-content-center" href="{{ route('navigation.projets') }}">{{ __('Tous les projets') }}</a>
                    </aside>
                </div>
            </div>
        </div>
    </section>
</main>
