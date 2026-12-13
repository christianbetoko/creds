<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <span class="cp-eyebrow">{{ $c['mandate_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['mandate_title'] }}</h2>
                    <p>{{ $c['mandate_text'] }}</p>
                    <p class="cp-empty">{{ $c['functioning'] }}</p>
                </div>
                <div class="col-lg-5">
                    <div class="cp-obj">
                        <span class="cp-icon"><i class="ri-compass-3-line" aria-hidden="true"></i></span>
                        <h3>{{ $c['attributions_title'] }}</h3>
                        <ul class="cp-list">
                            @foreach (preg_split('/\R/', (string) $c['attributions']) as $line)
                                @if (filled(trim($line)))<li>{{ trim($line) }}</li>@endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <h2 class="cp-title text-center mb-40">{{ $c['members_title'] }}</h2>
            @if ($members->isEmpty())
                <p class="cp-empty text-center">{{ $c['members_empty'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($members as $m)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <article class="cp-member">
                                <div class="cp-member-photo">
                                    @if ($m->photoUrl())
                                        <img src="{{ $m->photoUrl() }}" alt="{{ $m->name }}" loading="lazy">
                                    @else
                                        <div class="cp-member-initials" aria-hidden="true">{{ $m->initials() }}</div>
                                    @endif
                                </div>
                                <div class="cp-member-body">
                                    <h3><a href="{{ $m->profileUrl() }}" style="color:inherit">{{ $m->name }}</a></h3>
                                    @if ($m->role)<span class="cp-member-role">{{ $m->role }}</span>@endif
                                    @if ($m->grade)<p class="cp-member-meta">{{ $m->grade }}</p>@endif
                                    @if ($m->institution)<p class="cp-member-meta">{{ $m->institution }}</p>@endif
                                    @if ($m->expertise)<p class="cp-member-meta"><i class="ri-focus-3-line"></i> {{ $m->expertise }}</p>@endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <h2 class="cp-title text-center mb-40">{{ $c['compare_title'] }}</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="cp-card">
                        <span class="cp-icon"><i class="ri-compass-3-line" aria-hidden="true"></i></span>
                        <h3>{{ __('Conseil scientifique') }}</h3>
                        <p class="mb-0">{{ $c['compare_council'] }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="cp-card">
                        <span class="cp-icon"><i class="ri-git-branch-line" aria-hidden="true"></i></span>
                        <h3>{{ __('Comité scientifique') }}</h3>
                        <p class="mb-0">{{ $c['compare_committee'] }}</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-40">
                <a class="cp-btn cp-btn-primary" href="{{ route('gouvernance') }}">{{ __('Voir toute la gouvernance') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="cp-cta">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <h2 class="mb-2">{{ $c['cta_title'] }}</h2>
                        <p class="mb-0">{{ $c['cta_text'] }}</p>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-lg-end">
                        <a class="cp-btn cp-btn-primary" href="{{ route('contact') }}">{{ $c['cta_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
            @if ($c['updated_note'])
                <p class="text-center small mt-20" style="color:var(--rs-text-secondary)"><i class="ri-time-line"></i> {{ $c['updated_note'] }}</p>
            @endif
        </div>
    </section>
</main>
