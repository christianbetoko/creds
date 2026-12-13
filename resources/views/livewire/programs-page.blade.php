<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center mb-40">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            @if ($programs->isEmpty())
                <p class="cp-empty text-center">{{ $c['empty_text'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($programs as $p)
                        <div class="col-lg-6">
                            <article class="ct-card">
                                <span class="ct-num">{{ str_pad((string) $p->number, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3><a href="{{ route('programs.show', $p->slug) }}">{{ $p->title }}</a></h3>
                                @if ($p->summary)<p style="margin:0;font-size:15px">{{ $p->summaryText(200) }}</p>@endif
                                <div class="ct-meta">
                                    @if ($p->leader)<span><i class="ri-user-star-line"></i> {{ $p->leader }}</span>@endif
                                    <span><i class="ri-flask-line"></i> {{ __(':count projet(s)', ['count' => $p->projects_count]) }}</span>
                                </div>
                                <a class="cp-link" href="{{ route('programs.show', $p->slug) }}">{{ $c['explore_label'] }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-cta">
        <div class="container text-center">
            <h2>{{ $c['cta_title'] }}</h2>
            <p>{{ $c['cta_text'] }}</p>
            <a class="cp-btn cp-btn-outline" href="{{ route('navigation.projets') }}">{{ $c['cta_button'] }}</a>
        </div>
    </section>
</main>
