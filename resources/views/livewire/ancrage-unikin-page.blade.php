<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
                <div class="col-lg-6">
                    <div class="cp-photo">
                        <img src="{{ $introImage }}" alt="{{ $c['intro_title'] }}" loading="lazy">
                        @if (filled($c['badge']))
                            <div class="cp-badge"><strong>{{ $c['badge'] }}</strong></div>
                        @endif
                    </div>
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
            @php($icons = ['ri-links-line', 'ri-map-pin-2-line', 'ri-government-line'])
            <div class="row g-4">
                @foreach ($c['pillars'] as $pillar)
                    <div class="col-lg-4">
                        <div class="cp-card">
                            <span class="cp-icon"><i class="{{ $icons[$loop->index] ?? 'ri-star-line' }}"></i></span>
                            <h3 class="cp-title" style="font-size:22px">{{ $pillar['name'] ?? '' }}</h3>
                            <p>{{ $pillar['text'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-7">
                    <span class="cp-eyebrow">{{ $c['sgr_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['sgr_title'] }}</h2>
                    <p>{{ $c['sgr_text'] }}</p>
                    <div class="d-flex gap-3 p-3 mt-3" style="background:#fff8e6;border:1px solid #f1d48a;border-radius:14px">
                        <i class="ri-information-line" style="font-size:24px;color:#c98a00"></i>
                        <p class="mb-0" style="font-size:15px">{{ $c['sgr_note'] }}</p>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="p-4" style="background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);box-shadow:0 14px 40px rgba(14,56,120,.08)">
                        <span class="cp-eyebrow">{{ $c['contact_eyebrow'] }}</span>
                        <h3 class="cp-title" style="font-size:24px">{{ $c['contact_title'] }}</h3>
                        <p><i class="ri-map-pin-line"></i> {{ $c['address'] }}</p>
                        @if (filled($c['email']))
                            <p><i class="ri-mail-line"></i> <a href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></p>
                        @endif
                        @foreach (preg_split('/\r\n|\r|\n/', (string) $c['phones'], -1, PREG_SPLIT_NO_EMPTY) as $phone)
                            <p><i class="ri-phone-line"></i> <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></p>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                    <a class="cp-btn cp-btn-primary" href="{{ route('gouvernance') }}">{{ $c['governance_button'] }} <i class="ri-arrow-right-line"></i></a>
                    <a class="cp-btn" style="border:2px solid #fff;color:#fff" href="{{ route('contact') }}">{{ $c['contact_button'] }} <i class="ri-mail-send-line"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>
