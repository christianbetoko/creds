<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <style>
        .im-stat{height:100%;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:22px;display:flex;gap:16px;align-items:center;transition:.25s}
        a.im-stat:hover{border-color:var(--rs-theme-green-two);transform:translateY(-4px)}
        .im-stat strong{display:block;font-family:var(--rs-ff-title);font-size:34px;line-height:1;color:var(--rs-theme-blue)}
        .im-stat span{font-size:14px;color:var(--rs-text-secondary)}
        .im-table{width:100%;background:#fff;border-radius:var(--cx-r-sm);overflow:hidden;border:1px solid var(--cx-border)}
        .im-table th{background:var(--rs-theme-blue);color:#fff;font-weight:600;padding:12px 16px;font-size:14px}
        .im-table td{padding:12px 16px;border-top:1px solid var(--cx-soft);color:#000;font-size:15px}
        .im-table td.v{font-weight:700;color:var(--rs-theme-blue);white-space:nowrap}
        .im-domain{display:inline-block;background:rgba(21,166,86,.12);color:var(--rs-theme-green-two);font-weight:600;font-size:12px;border-radius:var(--cx-r-pill);padding:3px 12px}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center mb-40">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>
            <h3 class="cp-title text-center mb-30" style="font-size:26px">{{ $c['domains_title'] }}</h3>
            @include('livewire.institutional._cards', ['items' => $c['domains'], 'col' => 'col-lg-4 col-md-6'])
        </div>
    </section>

    <section class="section-space hm-soft" style="background:var(--cx-soft)">
        <div class="container">
            <h2 class="cp-title text-center">{{ $c['live_title'] }}</h2>
            <p class="text-center small mb-40" style="color:var(--rs-text-secondary)"><i class="ri-time-line"></i> {{ $c['live_note'] }} {{ __('Situation au :date.', ['date' => now()->translatedFormat(__('j F Y'))]) }}</p>
            <div class="row g-3">
                @foreach ($live as [$icon, $value, $label, $url])
                    <div class="col-xl-3 col-md-6">
                        @if ($url)<a class="im-stat" href="{{ $url }}">@else<div class="im-stat">@endif
                            <span class="cp-icon"><i class="{{ $icon }}" aria-hidden="true"></i></span>
                            <div><strong>{{ number_format($value, 0, ',', ' ') }}</strong><span>{{ $label }}</span></div>
                        @if ($url)</a>@else</div>@endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <h2 class="cp-title text-center">{{ $c['indicators_title'] }}</h2>
                    <p class="text-center mb-30">{{ $c['indicators_text'] }}</p>
                    @php($indicators = collect($c['indicators'] ?? [])->filter(fn ($i) => filled($i['name'] ?? null)))
                    @if ($indicators->isEmpty())
                        <p class="cp-empty text-center">{{ $c['indicators_empty'] }}</p>
                    @else
                        <div class="table-responsive">
                            <table class="im-table">
                                <thead><tr><th scope="col">{{ __('Domaine') }}</th><th scope="col">{{ __('Indicateur') }}</th><th scope="col">{{ __('Valeur') }}</th><th scope="col">{{ __('Année') }}</th></tr></thead>
                                <tbody>
                                    @foreach ($indicators->groupBy(fn ($i) => $i['domain'] ?? '') as $domain => $rows)
                                        @foreach ($rows as $row)
                                            <tr>
                                                <td>@if ($loop->first)<span class="im-domain">{{ $domain }}</span>@endif</td>
                                                <td>{{ $row['name'] }}</td>
                                                <td class="v">{{ $row['value'] ?? '' }}</td>
                                                <td>{{ $row['year'] ?? '' }}</td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if ($stories->isNotEmpty())
        <section class="section-space-bottom">
            <div class="container">
                <h2 class="cp-title text-center mb-40">{{ $c['stories_title'] }}</h2>
                <div class="row g-4">
                    @foreach ($stories as $story)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                @if ($story->imageUrl())<img class="ct-thumb" src="{{ $story->imageUrl() }}" alt="{{ $story->title }}" loading="lazy">@endif
                                <h3><a href="{{ route('entries.show', $story->slug) }}">{{ $story->title }}</a></h3>
                                @if ($story->location)<div class="ct-meta"><span><i class="ri-map-pin-line"></i> {{ $story->location }}</span></div>@endif
                                <p style="margin:0;font-size:15px">{{ \Illuminate\Support\Str::limit(strip_tags((string) ($story->summary ?: $story->body)), 140) }}</p>
                                <a class="cp-link" href="{{ route('entries.show', $story->slug) }}">{{ __('Lire l’histoire') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                @if ($report && ($report->file || $report->url))
                    <a class="cp-btn cp-btn-primary" href="{{ route('resources.download', $report) }}">{{ $c['cta_button'] }} <i class="ri-download-2-line" aria-hidden="true"></i></a>
                @endif
                <a class="cp-btn" style="border:2px solid #fff;color:#fff" href="{{ route('rapport-annuel') }}">{{ __('Rapport annuel & transparence') }}</a>
            </div>
        </div>
    </section>
</main>
