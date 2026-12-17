@php($lines = fn ($text) => preg_split('/\r\n|\r|\n/', (string) $text, -1, PREG_SPLIT_NO_EMPTY))
<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    {{-- Introduction --}}
    <section class="section-space">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div class="cp-photo">
                        <img src="{{ \App\Models\StaticPage::imageUrl($c['intro_image']) }}" alt="{{ $c['intro_title'] }}" loading="lazy">
                        <div class="cp-badge"><strong>2026–2030</strong><span>{{ $c['title'] }}</span></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <div class="pa-vm">
                        <div><span><i class="ri-eye-line" aria-hidden="true"></i> {{ __('Vision') }}</span><p>{{ $c['vision_text'] }}</p></div>
                        <div><span><i class="ri-compass-3-line" aria-hidden="true"></i> {{ __('Mission') }}</span><p>{{ $c['mission_text'] }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Axes stratégiques --}}
    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <div class="text-center mb-5">
                <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ __('Programme d’action 2026–2030') }}</span>
                <h2 class="cp-title">{{ $c['axes_title'] }}</h2>
            </div>
            <nav class="pa-axes-nav" aria-label="{{ $c['axes_title'] }}">
                @foreach ($c['axes'] as $axis)
                    <a href="#axe-{{ $loop->iteration }}"><b>{{ $loop->iteration }}</b> {{ $axis['name'] ?? '' }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            @foreach ($c['axes'] as $axis)
                <article class="pa-axis" id="axe-{{ $loop->iteration }}">
                    <header class="pa-axis-head">
                        <span class="pa-axis-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="cp-icon"><i class="{{ $axis['icon'] ?? 'ri-flag-line' }}" aria-hidden="true"></i></span>
                        <div>
                            <span class="pa-axis-label">{{ __('Axe') }} {{ $loop->iteration }}</span>
                            <h2>{{ $axis['name'] ?? '' }}</h2>
                        </div>
                    </header>
                    @if (filled($axis['objective'] ?? null))
                        <p class="pa-axis-objective"><strong>{{ __('Objectif stratégique') }} :</strong> {{ $axis['objective'] }}</p>
                    @endif
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <h3>{{ __('Actions prioritaires') }}</h3>
                            <ul class="cp-list">@foreach ($lines($axis['actions'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul>
                        </div>
                        <div class="col-lg-5">
                            <div class="pa-results">
                                <h3>{{ __('Résultats attendus') }}</h3>
                                <ul class="cp-list">@foreach ($lines($axis['results'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Plan opérationnel --}}
    @if (! empty($c['plan']))
        <section class="section-space-bottom">
            <div class="container">
                <h2 class="cp-title text-center mb-5">{{ $c['plan_title'] }}</h2>
                <ol class="pa-timeline">
                    @foreach ($c['plan'] as $step)
                        <li>
                            <span class="pa-period">{{ $step['period'] ?? '' }}</span>
                            <h3>{{ $step['name'] ?? '' }}</h3>
                            <ul>@foreach ($lines($step['items'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- Indicateurs --}}
    @if (! empty($c['indicators']))
        <section class="section-space-bottom">
            <div class="container">
                <h2 class="cp-title text-center mb-5">{{ $c['indicators_title'] }}</h2>
                <div class="row g-4">
                    @foreach ($c['indicators'] as $family)
                        <div class="col-lg-3 col-md-6">
                            <div class="cp-obj">
                                <h3 style="margin-top:0">{{ $family['name'] ?? '' }}</h3>
                                <ul class="cp-list">@foreach ($lines($family['items'] ?? '') as $line)<li>{{ $line }}</li>@endforeach</ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Impacts --}}
    <section class="cp-band section-space">
        <div class="container position-relative" style="z-index:1">
            <h2 class="cp-title text-center mb-5">{{ $c['impacts_title'] }}</h2>
            <div class="row g-3">
                @foreach ($lines($c['impacts']) as $impact)
                    <div class="col-md-6 col-lg-4">
                        <div class="cp-card" style="padding:22px 24px;display:flex;gap:12px;align-items:flex-start">
                            <i class="ri-check-double-line" style="color:var(--cx-green-light);font-size:20px" aria-hidden="true"></i>
                            <p class="mb-0" style="color:#fff;font-weight:500">{{ $impact }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            @if (filled($c['conclusion']))
                <p class="pa-conclusion">{{ $c['conclusion'] }}</p>
            @endif
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['cta_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>

    <style>
        .pa-vm{display:grid;gap:14px;margin-top:22px}
        .pa-vm>div{padding:18px 20px;border-radius:var(--cx-r-sm);background:#fff;border:1px solid var(--cx-border)}
        .pa-vm span{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--rs-theme-green-two)}
        .pa-vm p{margin:6px 0 0;font-size:15px}
        .pa-axes-nav{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:12px}
        .pa-axes-nav a{display:flex;align-items:center;gap:12px;padding:16px 18px;border-radius:var(--cx-r-sm);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);color:#fff;font-weight:600;line-height:1.3;transition:.25s}
        .pa-axes-nav a:hover{background:rgba(255,255,255,.16);transform:translateY(-3px);color:#fff}
        .pa-axes-nav b{flex:0 0 34px;height:34px;border-radius:50%;display:grid;place-items:center;background:var(--cx-green-light);color:#063b2a}
        .pa-axis{scroll-margin-top:120px;padding:34px;border-radius:var(--cx-r-md);background:#fff;border:1px solid var(--cx-border);box-shadow:0 10px 30px rgba(0,58,101,.06)}
        .pa-axis+.pa-axis{margin-top:26px}
        .pa-axis-head{display:flex;align-items:center;gap:16px;margin-bottom:16px}
        .pa-axis-num{font-family:var(--rs-ff-title);font-size:48px;font-weight:700;line-height:1;color:rgba(0,58,101,.12)}
        .pa-axis-label{font-size:12px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--rs-theme-green-two)}
        .pa-axis h2{font-size:24px;margin:2px 0 0;color:var(--rs-theme-blue)}
        .pa-axis h3{font-size:18px;margin:0 0 8px;color:var(--rs-theme-blue)}
        .pa-axis-objective{padding:14px 18px;border-left:4px solid var(--rs-theme-green-two);background:rgba(31,157,85,.06);border-radius:0 12px 12px 0;margin-bottom:22px}
        .pa-results{height:100%;padding:20px 22px;border-radius:var(--cx-r-md);background:linear-gradient(135deg,rgba(31,157,85,.08),rgba(0,58,101,.05))}
        .pa-timeline{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:20px;counter-reset:step}
        .pa-timeline>li{position:relative;padding:26px 22px 22px;border-radius:var(--cx-r-md);background:#fff;border:1px solid var(--cx-border);border-top:4px solid var(--rs-theme-green-two)}
        .pa-period{display:inline-block;padding:4px 12px;border-radius:var(--cx-r-pill);background:rgba(0,58,101,.08);color:var(--rs-theme-blue);font-size:13px;font-weight:700}
        .pa-timeline h3{font-size:20px;margin:12px 0 10px;color:var(--rs-theme-blue)}
        .pa-timeline ul{margin:0;padding-left:18px;font-size:15px}
        .pa-timeline ul li{margin:4px 0}
        .pa-conclusion{max-width:900px;margin:40px auto 0;text-align:center;font-size:18px;line-height:1.7;color:rgba(255,255,255,.88);font-style:italic}
        @media (max-width:575px){.pa-axis{padding:24px 20px}.pa-axis-num{font-size:36px}}
    </style>
</main>
