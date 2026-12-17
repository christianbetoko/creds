<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="cp-photo">
                        <img src="{{ $visionImage }}" alt="{{ $c['vision_eyebrow'] }}" loading="lazy">
                        <div class="cp-badge"><strong>2026–2030</strong><span>{{ $c['vision_eyebrow'] }}</span></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['vision_eyebrow'] }}</span>
                    <blockquote class="cp-quote">{{ $c['vision_statement'] }}</blockquote>
                    <p>{{ $c['vision_text'] }}</p>
                    <a class="cp-btn cp-btn-primary mt-2" href="{{ route('programme-action') }}">{{ $c['strategy_button'] }} <i class="ri-arrow-right-line"></i></a>
                </div>
            </div>
        </div>
    </section>

    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <div class="text-center mb-5">
                <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['axes_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['axes_title'] }}</h2>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach ($c['axes'] as $axis)
                    <div class="col-md-6 col-lg-4">
                        <div class="cp-axis">
                            <span class="cp-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $axis['name'] ?? '' }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['programmes_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['programmes_title'] }}</h2>
            </div>
            <div class="row g-3">
                @foreach ($c['programmes'] as $programme)
                    <div class="col-md-6">
                        <div class="cp-chip"><b>{{ $loop->iteration }}</b><span>{{ $programme['name'] ?? '' }}</span></div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['programmes_button'] }} <i class="ri-arrow-right-line"></i></a>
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
                        <a class="cp-btn cp-btn-primary" href="{{ route('mission') }}">{{ $c['next_button'] }} <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
