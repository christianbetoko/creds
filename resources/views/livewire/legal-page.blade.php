<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .lg-toc{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;position:sticky;top:110px}
        .lg-toc h2{font-size:15px;text-transform:uppercase;letter-spacing:.08em;color:var(--rs-text-secondary);margin:0 0 14px}
        .lg-toc ol{list-style:none;margin:0;padding:0;counter-reset:toc}
        .lg-toc li{counter-increment:toc}
        .lg-toc a{display:flex;gap:10px;padding:7px 0;font-size:15px;color:var(--rs-title-primary);border-bottom:1px dashed var(--cx-border);transition:.2s}
        .lg-toc li:last-child a{border-bottom:0}
        .lg-toc a::before{content:counter(toc, decimal-leading-zero);font-weight:700;color:var(--rs-theme-green-two);flex:0 0 22px}
        .lg-toc a:hover{color:var(--rs-theme-green-two)}
        .lg-other{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-top:18px;padding:14px 16px;border-radius:var(--cx-r-sm);background:rgba(21,166,86,.1);color:var(--rs-theme-blue);font-weight:600}
        .lg-other:hover{background:var(--rs-theme-blue);color:#fff}
        .lg-updated{display:inline-flex;align-items:center;gap:8px;background:rgba(21,166,86,.12);color:var(--rs-theme-green-two);font-weight:600;font-size:14px;border-radius:var(--cx-r-pill);padding:6px 16px;margin-bottom:18px}
        .lg-intro{font-size:18px;color:var(--rs-title-primary);margin-bottom:34px}
        .lg-section{background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:28px 30px;margin-bottom:20px;scroll-margin-top:120px}
        .lg-section h2{display:flex;align-items:baseline;gap:12px;font-size:22px;color:var(--rs-theme-blue);margin:0 0 14px}
        .lg-section h2 span{font-family:var(--rs-ff-title);font-size:15px;font-weight:700;color:var(--rs-theme-green-two)}
        .lg-section p{margin:0 0 10px;color:var(--rs-text-primary);line-height:1.75}
        .lg-section p:last-child{margin-bottom:0}
        .lg-contact{display:flex;flex-direction:column;gap:10px;margin:18px 0 0;padding:0;list-style:none}
        .lg-contact li{display:flex;gap:10px;font-size:15px;color:#000;word-break:break-word}
        .lg-contact i{color:var(--rs-theme-blue);font-size:18px}
        @media (max-width:991px){.lg-toc{position:static}}
        .lg-link{color:var(--rs-theme-green-two,var(--cx-green));font-weight:600;text-decoration:underline;text-underline-offset:3px}
    .lg-link:hover{color:var(--rs-theme-blue,var(--cx-blue-2))}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row g-5">
                <aside class="col-lg-4 order-lg-2">
                    <nav class="lg-toc" aria-label="{{ __('Sommaire') }}">
                        <h2>{{ __('Sommaire') }}</h2>
                        <ol>
                            @foreach ($sections as $section)
                                <li><a href="#{{ $section['anchor'] }}">{{ $section['name'] }}</a></li>
                            @endforeach
                        </ol>

                        <ul class="lg-contact">
                            <li><i class="ri-map-pin-line" aria-hidden="true"></i> {{ $entreprise?->address ?: 'Local n°13, Home 8, Plateau des étudiants, Université de Kinshasa, Lemba, Kinshasa, RDC' }}</li>
                            @php($email = $entreprise?->email ?: 'info@creds.cd')
                            <li><i class="ri-mail-line" aria-hidden="true"></i> <a href="mailto:{{ $email }}">{{ $email }}</a></li>
                            @if ($entreprise?->phone)
                                <li><i class="ri-phone-line" aria-hidden="true"></i> {{ $entreprise->phone }}</li>
                            @endif
                        </ul>

                        <a class="lg-other" href="{{ route($otherRoute) }}">{{ $otherTitle }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </nav>
                </aside>

                <div class="col-lg-8 order-lg-1">
                    @if ($c['updated_at'])
                        <span class="lg-updated"><i class="ri-time-line" aria-hidden="true"></i> {{ __('Dernière mise à jour : :date', ['date' => $c['updated_at']]) }}</span>
                    @endif
                    @if ($c['intro'])
                        <p class="lg-intro">{{ $c['intro'] }}</p>
                    @endif

                    @foreach ($sections as $i => $section)
                        <article class="lg-section" id="{{ $section['anchor'] }}">
                            <h2><span>{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span> {{ $section['name'] }}</h2>
                            @foreach ($section['paragraphs'] as $paragraph)
                                <p>{{ $paragraph }}</p>
                            @endforeach
                            @if (! empty($section['link']))
                                <p><a class="lg-link" href="{{ $section['link']['url'] }}" target="_blank" rel="noopener">{{ $section['link']['label'] }} <i class="ri-arrow-right-up-line" aria-hidden="true"></i></a></p>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <h2 class="mb-2">{{ $c['contact_title'] }}</h2>
                        <p class="mb-0">{{ $c['contact_text'] }}</p>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-lg-end">
                        <a class="cp-btn cp-btn-primary" href="{{ route('contact') }}">{{ $c['contact_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
