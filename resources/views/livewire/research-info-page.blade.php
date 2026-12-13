<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            @if (! empty($c['blocks']))
                <h3 class="cp-title text-center mt-50 mb-30" style="font-size:26px">{{ $c['blocks_title'] }}</h3>
                <div class="row g-4 justify-content-center">
                    @foreach ($c['blocks'] as $b)
                        <div class="col-lg-4 col-md-6">
                            <div class="cp-card cp-card-light" style="height:100%">
                                <div class="cp-icon"><i class="{{ $b['icon'] ?? 'ri-file-line' }}"></i></div>
                                <h5>{{ $b['name'] ?? '' }}</h5>
                                <p style="margin:0;font-size:14px">{{ $b['text'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($programs->isNotEmpty())
                <h3 class="cp-title text-center mt-60 mb-30" style="font-size:26px">{{ $c['programs_title'] }}</h3>
                <div class="row g-4">
                    @foreach ($programs as $p)
                        <div class="col-lg-6">
                            <article class="ct-card">
                                <span class="ct-num">{{ str_pad((string) $p->number, 2, '0', STR_PAD_LEFT) }}</span>
                                <h3><a href="{{ route('programs.show', $p->slug) }}">{{ $p->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($p->leader)<span><i class="ri-user-star-line"></i> {{ $p->leader }}</span>@endif
                                </div>
                                <p style="margin:0;font-size:15px;white-space:pre-line">{{ $p->team ?: $c['empty_team'] }}</p>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif

            @php
                $buttons = collect([1, 2, 3])->filter(fn ($i) => ! empty($c['btn'.$i.'_label'] ?? null));
            @endphp
            @if ($buttons->isNotEmpty())
                <div class="text-center mt-50 d-flex gap-3 justify-content-center flex-wrap">
                    @foreach ($buttons as $i)
                        <a class="cp-btn {{ $i === 1 ? 'cp-btn-primary' : 'cp-btn-outline' }}" href="{{ str_starts_with($c['btn'.$i.'_url'], '#') ? $c['btn'.$i.'_url'] : url($c['btn'.$i.'_url']) }}">{{ $c['btn'.$i.'_label'] }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</main>
