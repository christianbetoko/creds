<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 order-lg-2">
                    <div class="cp-photo">
                        <img src="{{ $missionImage }}" alt="{{ $c['mission_eyebrow'] }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6 order-lg-1">
                    <span class="cp-eyebrow">{{ $c['mission_eyebrow'] }}</span>
                    <blockquote class="cp-quote">{{ $c['mission_statement'] }}</blockquote>
                    <p>{{ $c['mission_text'] }}</p>
                    <a class="cp-btn cp-btn-primary mt-2" href="{{ route('programme-action') }}">{{ $c['strategy_button'] }} <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <div class="text-center mb-5">
                <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['pillars_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['pillars_title'] }}</h2>
            </div>
            @php($pillarIcons = ['ri-microscope-line', 'ri-graduation-cap-line', 'ri-government-line', 'ri-leaf-line'])
            <div class="row g-4">
                @foreach ($c['pillars'] as $pillar)
                    <div class="col-md-6 col-lg-3">
                        <div class="cp-card">
                            <span class="cp-icon"><i class="{{ $pillarIcons[$loop->index] ?? 'ri-star-line' }}"></i></span>
                            <h3 class="cp-title" style="font-size:22px">{{ $pillar['name'] ?? '' }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['objectives_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['objectives_title'] }}</h2>
            </div>
            @php($objectiveIcons = ['ri-flask-line', 'ri-presentation-line', 'ri-hand-heart-line'])
            <div class="row g-4">
                @foreach ($c['objectives'] as $objective)
                    @php($objectiveLines = preg_split('/\r\n|\r|\n/', (string) ($objective['items'] ?? ''), -1, PREG_SPLIT_NO_EMPTY))
                    {{-- Une famille longue (plus de 6 objectifs) occupe toute la largeur, sur deux colonnes. --}}
                    <div class="{{ count($objectiveLines) > 6 ? 'col-12' : 'col-lg-6' }}">
                        <div class="cp-obj">
                            <span class="cp-icon"><i class="{{ $objectiveIcons[$loop->index] ?? 'ri-star-line' }}"></i></span>
                            <h3>{{ $objective['name'] ?? '' }}</h3>
                            <ul class="cp-list {{ count($objectiveLines) > 6 ? 'cp-list--2col' : '' }}">
                                @foreach ($objectiveLines as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <h2 class="cp-title mb-2">{{ $c['next_title'] }}</h2>
                        <p class="mb-0" style="opacity:.85">{{ $c['next_text'] }}</p>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a class="cp-btn cp-btn-primary" href="{{ route('vision') }}">{{ $c['next_button'] }} <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
