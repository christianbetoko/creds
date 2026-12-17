<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="cp-photo">
                        <img src="{{ $introImage }}" alt="{{ $c['intro_title'] }}" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title mb-3">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <a class="cp-btn cp-btn-outline mt-2" href="{{ route('presentation') }}">{{ $c['presentation_button'] }}</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['timeline_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['timeline_title'] }}</h2>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="cp-timeline">
                        @foreach ($c['timeline'] as $step)
                            <div class="cp-step">
                                <span class="cp-date">{{ $step['date'] ?? '' }}</span>
                                <h3>{{ $step['name'] ?? '' }}</h3>
                                @if (filled($step['text'] ?? null))
                                    <p>{{ $step['text'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <div class="text-center mb-5">
                <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['context_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['context_title'] }}</h2>
            </div>
            <div class="row g-4">
                @foreach ($c['context_items'] as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="cp-card" style="padding:26px">
                            <span class="cp-icon"><i class="ri-check-double-line"></i></span>
                            <p class="mb-0" style="color:#fff;font-weight:500">{{ $item['text'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5">
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['programmes_button'] }} <i class="ri-arrow-right-line"></i></a>
            </div>
        </div>
    </section>
</main>
