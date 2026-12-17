@push('meta')
    <meta name="description" content="{{ $c['meta_description'] }}">
@endpush

<main>
    @include('partials.page-styles')
    @include('partials.catalog-styles')
    <style>
        /* Chiffres clés */
        .hm-stats{padding:20px 0 110px}
        .hm-stats__panel{position:relative;display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:48px;align-items:center;padding:56px;border-radius:var(--cx-r-lg);background:radial-gradient(90% 120% at 0% 0%,rgba(21,166,86,.10) 0%,rgba(21,166,86,0) 55%),var(--cx-surface);border:1px solid var(--cx-border);overflow:hidden}
        .hm-stats__panel::before{content:"";position:absolute;right:-120px;top:-120px;width:340px;height:340px;border-radius:50%;background:radial-gradient(circle,rgba(21,166,86,.14),transparent 70%);pointer-events:none}
        .hm-stats__eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 16px;border-radius:var(--cx-r-pill);background:#fff;border:1px solid var(--cx-border);color:var(--rs-theme-green-two);font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        .hm-stats__title{font-size:clamp(32px,3.4vw,48px);line-height:1.1;color:var(--rs-theme-blue);margin:18px 0 14px}
        .hm-stats__text{font-size:18px;line-height:1.7;color:var(--rs-text-primary);margin:0 0 26px;max-width:420px}
        .hm-stats__note{display:inline-flex;align-items:center;gap:8px;margin:0;font-size:13px;color:var(--rs-text-secondary)}
        .hm-stats__note i{color:var(--rs-theme-green-two);font-size:16px}
        .hm-stats__grid{position:relative;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}
        .hm-stats__grid--1{grid-template-columns:1fr}
        .hm-stat{position:relative;display:flex;flex-direction:column;padding:26px 26px 24px;border-radius:var(--cx-r-md);background:#fff;border:1px solid var(--cx-border);box-shadow:0 18px 40px -30px rgba(0,58,101,.45);color:inherit;overflow:hidden;transition:transform .3s,box-shadow .3s,border-color .3s}
        .hm-stat::after{content:"";position:absolute;left:0;bottom:0;height:4px;width:36%;background:var(--rs-theme-green-two);border-radius:0 4px 0 0;transition:width .4s}
        .hm-stat:nth-child(4n+1),.hm-stat:nth-child(4n+4){background:linear-gradient(150deg,var(--rs-theme-blue) 0%,var(--cx-blue-2) 100%);border-color:transparent}
        .hm-stat:nth-child(4n+1) .hm-stat__number,.hm-stat:nth-child(4n+4) .hm-stat__number,.hm-stat:nth-child(4n+1) .hm-stat__label,.hm-stat:nth-child(4n+4) .hm-stat__label{color:#fff}
        .hm-stat:nth-child(4n+1) .hm-stat__icon,.hm-stat:nth-child(4n+4) .hm-stat__icon{background:rgba(255,255,255,.12);color:var(--cx-green-light)}
        .hm-stat:nth-child(4n+1) .hm-stat__more,.hm-stat:nth-child(4n+4) .hm-stat__more{color:var(--cx-green-light)}
        .hm-stat:nth-child(4n+1)::after,.hm-stat:nth-child(4n+4)::after{background:var(--rs-theme-yellow,var(--cx-yellow))}
        a.hm-stat:hover{transform:translateY(-6px);box-shadow:0 26px 50px -28px rgba(0,58,101,.6)}
        a.hm-stat:hover::after{width:100%}
        .hm-stat__icon{width:52px;height:52px;border-radius:var(--cx-r-sm);display:grid;place-items:center;background:rgba(21,166,86,.1);color:var(--rs-theme-green-two);font-size:24px;margin-bottom:22px}
        .hm-stat__number{font-family:var(--rs-ff-title);font-size:clamp(42px,4.2vw,60px);font-weight:700;line-height:1;color:var(--rs-theme-blue);font-variant-numeric:tabular-nums;letter-spacing:-.02em}
        .hm-stat__label{margin-top:8px;font-size:16px;font-weight:600;color:var(--rs-title-primary)}
        .hm-stat__more{display:inline-flex;align-items:center;gap:6px;margin-top:16px;font-size:14px;font-weight:600;color:var(--rs-theme-green-two)}
        .hm-stat__more i{transition:transform .25s}
        a.hm-stat:hover .hm-stat__more i{transform:translateX(4px)}
        @media (max-width:1199px){.hm-stats__panel{padding:44px;gap:36px}}
        @media (max-width:991px){.hm-stats__panel{grid-template-columns:1fr;padding:36px 28px}.hm-stats__text{max-width:none}}
        @media (max-width:575px){.hm-stats{padding-bottom:70px}.hm-stats__panel{padding:28px 18px;border-radius:var(--cx-r-lg)}.hm-stats__grid{gap:12px}.hm-stat{padding:20px 18px}.hm-stat__icon{width:44px;height:44px;font-size:20px;margin-bottom:16px}.hm-stat__label{font-size:14px}}

        /* Slider : casse naturelle du texte et titre réduit pour laisser voir l'image */
        .rs-banner-seven .rs-banner-title,.rs-banner-seven .rs-banner-subtitle{text-transform:none}
        .rs-banner-seven .rs-banner-bg-thumb::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,rgba(6,24,18,.55) 0%,rgba(6,24,18,.25) 40%,rgba(6,24,18,0) 65%);pointer-events:none}
        @media (max-width:767px){.rs-banner-seven .rs-banner-bg-thumb::after{background:linear-gradient(180deg,rgba(6,24,18,.15) 0%,rgba(6,24,18,.55) 100%)}}
        .rs-banner-seven .rs-banner-title{margin:14px 0 28px;max-width:860px}
        .rs-banner-seven .rs-banner-title .banner-title-primary{font-size:clamp(30px,3.4vw,54px);line-height:1.15;margin-bottom:0;text-shadow:0 2px 18px rgba(0,0,0,.35)}
        .rs-banner-seven .rs-banner-subtitle{font-size:clamp(15px,1.3vw,19px);max-width:720px;text-shadow:0 1px 10px rgba(0,0,0,.4)}
        @media (max-width:767px){.rs-banner-seven .rs-banner-title .banner-title-primary{font-size:28px}.rs-banner-seven .rs-banner-title{margin:10px 0 22px}}

        .slide-cta {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 18px;
            min-height: 58px;
            padding: 7px 7px 7px 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.42);
            border-radius: var(--cx-r-pill);
            background: rgba(15, 34, 30, 0.34);
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.16);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 0.08em;
            line-height: 1;
            text-transform: uppercase;
            text-decoration: none;
            transition: transform 0.35s ease, border-color 0.35s ease, background 0.35s ease, box-shadow 0.35s ease;
        }

        .slide-cta::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg, transparent 25%, rgba(255, 255, 255, 0.22) 48%, transparent 70%);
            transform: translateX(-120%);
            transition: transform 0.65s ease;
        }

        .slide-cta__label,
        .slide-cta__icon {
            position: relative;
            z-index: 1;
        }

        .slide-cta__icon {
            display: grid;
            width: 44px;
            height: 44px;
            flex: 0 0 44px;
            place-items: center;
            border-radius: 50%;
            background: var(--rs-theme-green-two);
            color: #08231c;
            transition: transform 0.35s ease, background 0.35s ease, color 0.35s ease;
        }

        .slide-cta__icon svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            transition: transform 0.35s ease;
        }

        .slide-cta:hover {
            transform: translateY(-3px);
            border-color: var(--rs-theme-green-two);
            background: #fff;
            box-shadow: 0 18px 42px rgba(0, 0, 0, 0.22);
            color: #16352d;
        }

        .slide-cta:hover::before {
            transform: translateX(120%);
        }

        .slide-cta:hover .slide-cta__icon {
            background: #16352d;
            color: #fff;
            transform: rotate(-8deg);
        }

        .slide-cta:hover .slide-cta__icon svg {
            transform: translateX(3px);
        }

        .slide-cta:focus-visible {
            outline: 3px solid #fff;
            outline-offset: 4px;
        }

        @media (max-width: 575.98px) {
            .slide-cta {
                min-height: 52px;
                gap: 13px;
                padding: 6px 6px 6px 18px;
                font-size: 12px;
            }

            .slide-cta__icon {
                width: 40px;
                height: 40px;
                flex-basis: 40px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .slide-cta,
            .slide-cta::before,
            .slide-cta__icon,
            .slide-cta__icon svg {
                transition: none;
            }
        }

        /* Accueil : sections ajoutées (cahier des charges, PAGE 05) */
        .hm-actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:22px}
        .hm-slogan{font-size:22px;margin-top:22px}
        .hm-head{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;flex-wrap:wrap;margin-bottom:34px}
        .hm-head .cp-title{margin-bottom:6px}
        .hm-soft{background:var(--cx-soft)}
        .hm-note{margin:22px 0 0;font-size:13px;color:var(--rs-text-secondary);font-style:italic}
        .hm-prog{display:flex;align-items:center;gap:14px;height:100%;padding:18px;border-radius:var(--cx-r-sm);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);color:#fff;font-weight:500;line-height:1.35;transition:.25s}
        .hm-prog b{flex:0 0 42px;height:42px;border-radius:50%;background:var(--rs-theme-green-two);color:#fff;display:flex;align-items:center;justify-content:center;font-family:var(--rs-ff-title);font-size:15px}
        .hm-prog:hover{background:#fff;color:var(--rs-theme-blue);transform:translateY(-3px)}
        .cp-band .hm-head p{color:#fff;opacity:.9}
        .hm-event{display:flex;gap:18px;height:100%;background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:22px;transition:transform .25s,box-shadow .25s}
        .hm-event:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .hm-event-date{flex:0 0 74px;height:80px;border-radius:var(--cx-r-sm);background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));color:#fff;text-align:center;display:flex;flex-direction:column;justify-content:center;line-height:1.1}
        .hm-event-date strong{font-size:28px;font-family:var(--rs-ff-title)}
        .hm-event-date span{font-size:12px;text-transform:uppercase;letter-spacing:.05em}
        .hm-event-body{display:flex;flex-direction:column;gap:8px;flex:1}
        .hm-event-body h3{font-size:18px;margin:0}
        .hm-event-body h3 a{color:var(--rs-title-primary)}
        .hm-event-type{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--rs-theme-green-two)}
        .hm-event .cp-link{margin-top:auto;padding:4px 0 0;background:none;border:0;justify-content:flex-start}
        .hm-event .cp-link:hover{background:none;color:var(--rs-theme-green-two)}
        .hm-partners{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:16px}
        .hm-partner{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;height:110px;padding:14px;background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-sm);text-align:center;transition:.25s}
        .hm-partner:hover{border-color:var(--rs-theme-green-two);box-shadow:0 12px 26px rgba(0,58,101,.1)}
        .hm-partner img{max-width:100%;max-height:70px;object-fit:contain;filter:grayscale(1);opacity:.8;transition:.25s}
        .hm-partner:hover img{filter:none;opacity:1}
        .hm-partner-initials{width:46px;height:46px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
        .hm-partner-name{font-size:13px;color:var(--rs-title-primary);font-weight:600;line-height:1.2}
        .hm-btn-light{border:2px solid #fff;color:#fff}
        .hm-btn-light:hover{background:#fff;color:var(--rs-theme-blue)}
        .hm-nl-box{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:var(--cx-r-md);padding:28px}
        .hm-nl-box h3{color:#fff;margin-bottom:6px}
        .hm-nl-form{display:flex;gap:10px;flex-wrap:wrap}
        .hm-nl-form input[type=email]{flex:1;min-width:200px;border:0;border-radius:var(--cx-r-pill);padding:14px 20px;color:#000}
        .hm-nl-hp{position:absolute;left:-9999px;opacity:0}
        .hm-nl-ok{margin:0;font-weight:600}
        .hm-nl-err{margin:8px 0 0;color:#ffd6d1;font-size:14px}
        .hm-nl-privacy{margin:12px 0 0;font-size:13px;opacity:.85}
    </style>

        <!-- banner area start -->
        <section class="rs-banner-area rs-banner-seven rs-swiper">
            <div class="rs-banner-slider-wrapper">
                <div class="swiper" data-clone-slides="false" data-loop="true" data-speed="2000" data-autoplay="true" data-no-pause="true" data-dots-dynamic="false" data-center-mode="false" data-effect="fade" data-no-gap="true" data-auto-height="true" data-observer="true" data-observe-parents="true" data-delay="3000" data-item="1">
                    <div class="swiper-wrapper">
                       @if($slides->isNotEmpty())
                       @foreach ($slides as $slide )
                        <div class="swiper-slide">
                            <div class="rs-banner-item-wrapper">
                                <div class="rs-banner-bg-thumb include-bg" data-background="{{ asset('storage/' . $slide->image) }}"></div>
                                <div class="rs-banner-wrapper">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-xl-10">
                                                <span class="rs-banner-subtitle">
                                       {{ $slide->description }}
                                    </span>
                                                <{{ $loop->first ? 'h1' : 'h2' }} class="rs-banner-title">
                                                    <span class="banner-title-primary">{{ $slide->name }}</span>
                                                   {{--  <span class="banner-title-secondary">
                                          <img class="rs-banner-shape" src="{{ asset('assets/images/shape/logo-white-two.webp') }}"
                                             alt="image">
                                          School</span> --}}
                                                </{{ $loop->first ? 'h1' : 'h2' }}>
                                                <div class="rs-banner-btn">
                                                    <a class="slide-cta" href="{{ $slide->link ?: route('presentation') }}" aria-label="{{ __('En savoir plus') }}">
                                                        <span class="slide-cta__label">{{ __('En savoir plus') }}</span>
                                                        <span class="slide-cta__icon" aria-hidden="true">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                                <path d="M13.172 12l-4.95-4.95 1.414-1.414L16 12l-6.364 6.364-1.414-1.414z"/>
                                                            </svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       @endforeach
                       @else
                        <div class="swiper-slide">
                            <div class="rs-banner-item-wrapper">
                                <div class="rs-banner-bg-thumb include-bg" data-background="{{ \App\Models\StaticPage::imageUrl($c['hero_image']) }}"></div>
                                <div class="rs-banner-wrapper">
                                    <div class="container-fluid">
                                        <div class="row">
                                            <div class="col-xl-10">
                                                <span class="rs-banner-subtitle">{{ $c['hero_subtitle'] }}</span>
                                                <h1 class="rs-banner-title">
                                                    <span class="banner-title-primary">{{ $c['hero_title'] }}</span>
                                                </h1>
                                                <div class="rs-banner-btn">
                                                    <a class="slide-cta" href="{{ route('presentation') }}">
                                                        <span class="slide-cta__label">{{ __('En savoir plus') }}</span>
                                                        <span class="slide-cta__icon" aria-hidden="true">
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M13.172 12l-4.95-4.95 1.414-1.414L16 12l-6.364 6.364-1.414-1.414z"/></svg>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                       @endif
                    </div>
                    <!-- If we need navigation buttons -->
                    <div class="rs-banner-navigation">
                        <button class="swiper-button-prev rs-swiper-btn has-theme-green-two"><i
                        class="ri-arrow-left-s-line"></i></button>
                        <button class="swiper-button-next rs-swiper-btn has-theme-green-two"><i
                        class="ri-arrow-right-s-line"></i></button>
                    </div>
                    <!-- if we need pagination -->
                    <div class="rs-banner-pagination d-block d-md-none">
                        <div class="swiper-pagination rs-pagination has-theme-green-two"></div>
                    </div>
                </div>
            </div>
        </section>
        <!-- banner area end -->
         <!-- piliers d'action : chevauchent le bas du slider -->
        @php
            $pillars = [
            ['icon' => 'bi-search', 'title' => __('Recherche'), 'text' => __('Le CREDS mène des recherches et développe des projets sur les enjeux de l’environnement et du développement social.'), 'url' => route('navigation.axes-recherche'),
                'links' => [[__('Axes'), route('navigation.axes-recherche')], [__('8 programmes'), route('navigation.programmes')], [__('Projets'), route('navigation.projets')]]],
            ['icon' => 'bi-mortarboard', 'title' => __('Formations'), 'text' => __('Des formations, certificats et activités pédagogiques pour renforcer les compétences et accompagner les parcours.'), 'url' => route('navigation.formations'),
                'links' => [[__('Formations'), route('navigation.formations')], [__('Certificats'), route('navigation.certificats')], [__('Mentorat'), route('navigation.mentorat')]]],
            ['icon' => 'bi-gear', 'title' => __('Expertise & Services'), 'text' => __('Des études, audits, évaluations et appuis techniques au service des institutions et des projets.'), 'url' => route('navigation.etudes'),
                'links' => [[__('Études'), route('navigation.etudes')], [__('Audits'), route('navigation.audits')], [__('Évaluation'), route('navigation.evaluation')], [__('Appui technique'), route('navigation.appui-technique')]]],
            ['icon' => 'bi-people', 'title' => __('Impact'), 'text' => __('Des actions menées avec les communautés pour valoriser les savoirs endogènes et contribuer aux politiques publiques.'), 'url' => route('navigation.histoires-impact'),
                'links' => [[__('Recherche-action'), route('navigation.recherche-action')], [__('Savoirs endogènes'), route('navigation.savoirs-endogenes')], [__('Sensibilisation'), route('navigation.sensibilisation')], [__('Politiques publiques'), route('navigation.politiques-publiques')]]],
            ];
        @endphp
        <section class="hm-pillars" aria-label="{{ __('Domaines d’action du CREDS') }}">
            <div class="container">
                <div class="row g-4">
                    @foreach ($pillars as $i => $pillar)
                        <div class="col-xl-3 col-md-6">
                            <article class="hm-pillar wow fadeInUp" data-wow-delay="{{ 0.1 + $i * 0.1 }}s" data-wow-duration=".8s">
                                <div class="hm-pillar-head">
                                    <span class="hm-pillar-icon" aria-hidden="true"><i class="bi {{ $pillar['icon'] }}"></i></span>
                                    <h2 class="hm-pillar-title"><a href="{{ $pillar['url'] }}">{{ $pillar['title'] }}</a></h2>
                                </div>
                                <p class="hm-pillar-text">{{ $pillar['text'] }}</p>
                                <ul class="hm-pillar-links">
                                    @foreach ($pillar['links'] as [$label, $url])
                                        <li><a href="{{ $url }}">{{ $label }}</a></li>
                                    @endforeach
                                </ul>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <style>
            .hm-pillars{position:relative;z-index:5;margin-top:-84px}
            .hm-pillar{position:relative;height:100%;display:flex;flex-direction:column;gap:14px;padding:26px 22px 22px;background:#fff;border-radius:var(--cx-r-md);border:1px solid rgba(15,61,46,.08);box-shadow:0 18px 45px -20px rgba(15,61,46,.35);transition:transform .25s ease,box-shadow .25s ease;overflow:hidden}
            .hm-pillar::before{content:"";position:absolute;inset:0 0 auto 0;height:4px;background:linear-gradient(90deg,var(--rs-theme-green,var(--cx-green)),var(--cx-yellow));transform:scaleX(.18);transform-origin:left;transition:transform .35s ease}
            .hm-pillar:hover{transform:translateY(-6px);box-shadow:0 26px 55px -22px rgba(15,61,46,.45)}
            .hm-pillar:hover::before{transform:scaleX(1)}
            .hm-pillar-head{display:flex;align-items:center;gap:14px}
            .hm-pillar-icon{flex:0 0 52px;height:52px;border-radius:var(--cx-r-sm);display:grid;place-items:center;background:rgba(31,157,85,.1);color:var(--rs-theme-green,var(--cx-green));font-size:24px;transition:background .25s,color .25s}
            .hm-pillar:hover .hm-pillar-icon{background:var(--rs-theme-green,var(--cx-green));color:#fff}
            .hm-pillar-title{font-size:20px;line-height:1.25;margin:0}
            .hm-pillar-title a{color:inherit}
            .hm-pillar-title a:hover{color:var(--rs-theme-green,var(--cx-green))}
            .hm-pillar-text{margin:0;font-size:15px;line-height:1.65;color:#5b6660;flex:1}
            .hm-pillar-links{list-style:none;margin:0;padding:14px 0 0;border-top:1px dashed rgba(15,61,46,.15);display:flex;flex-wrap:wrap;gap:6px}
            .hm-pillar-links li{display:inline-flex;width:auto;margin:0;padding:0;float:none}
            .hm-pillar-links a{display:inline-flex;align-items:center;gap:3px;padding:4px 10px;border-radius:var(--cx-r-pill);background:#f3f6f4;color:#24443a;font-size:12.5px;font-weight:500;transition:background .2s,color .2s}
            .hm-pillar-links a::after{content:"\2192";font-size:12px;opacity:.55}
            .hm-pillar-links a:hover{background:var(--rs-theme-green,var(--cx-green));color:#fff}
            .hm-pillar-links a:hover::after{opacity:1}
            @media (max-width:1199px){.hm-pillars{margin-top:-60px}}
            @media (max-width:767px){.hm-pillars{margin-top:-36px}.hm-pillar{padding:24px 22px 20px}}
        </style>
        <!-- piliers d'action end -->

        <!-- intro area start : le CREDS en 20 secondes (PAGE 05) -->
        <section class="section-space hm-intro">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 order-lg-2">
                        <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                        <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                        <p>{{ $c['intro_text'] }}</p>
                        <blockquote class="cp-quote hm-slogan">{{ $c['slogan'] }}</blockquote>
                        <div class="hm-actions">
                            <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['btn_research'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                            <a class="cp-btn cp-btn-outline" href="{{ route('navigation.formations') }}">{{ $c['btn_trainings'] }}</a>
                            <a class="cp-btn cp-btn-outline" href="{{ route('navigation.articles') }}">{{ $c['btn_publications'] }}</a>
                            <a class="cp-btn cp-btn-outline" href="{{ route('contact') }}">{{ $c['btn_collaborate'] }}</a>
                        </div>
                    </div>
                    <div class="col-lg-6 order-lg-1">
                        <div class="cp-photo">
                            <img src="{{ \App\Models\StaticPage::imageUrl($c['intro_image']) }}" alt="{{ $c['intro_title'] }}" loading="lazy">
                            @if ($c['intro_badge'])
                                <div class="cp-badge"><strong>{{ __('CREDS') }}</strong><span>{{ $c['intro_badge'] }}</span></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- intro area end -->

        @if ($stats->isNotEmpty())
        <!-- counter area start -->
        <section class="hm-stats" aria-labelledby="hm-stats-title">
            <div class="container">
                <div class="hm-stats__panel">
                    <div class="hm-stats__intro">
                        <span class="hm-stats__eyebrow"><i class="bi bi-bar-chart-line" aria-hidden="true"></i>{{ $c['stats_eyebrow'] }}</span>
                        <h2 id="hm-stats-title" class="hm-stats__title">{{ $c['stats_title'] }}</h2>
                        <p class="hm-stats__text">{{ $c['stats_text'] }}</p>
                        @if ($c['stats_note'])
                            <p class="hm-stats__note"><i class="ri-shield-check-line" aria-hidden="true"></i>{{ $c['stats_note'] }}</p>
                        @endif
                    </div>
                    <div class="hm-stats__grid hm-stats__grid--{{ min($stats->count(), 4) }}">
                        @foreach ($stats as $stat)
                            @php $tag = $stat->link ? 'a' : 'div'; @endphp
                            <{{ $tag }} class="hm-stat" @if ($stat->link) href="{{ $stat->link }}" @endif style="--i: {{ $loop->index }}">
                                <span class="hm-stat__icon"><i class="{{ $stat->icon }}" aria-hidden="true"></i></span>
                                <span class="hm-stat__number" data-count="{{ $stat->display_value }}">{{ $stat->display_value }}</span>
                                <span class="hm-stat__label">{{ $stat->title }}</span>
                                @if ($stat->link)
                                    <span class="hm-stat__more">{{ __('Découvrir') }} <i class="ri-arrow-right-line" aria-hidden="true"></i></span>
                                @endif
                            </{{ $tag }}>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
        <script>
            (function () {
                const nums = document.querySelectorAll('.hm-stat__number[data-count]');
                if (!nums.length || !('IntersectionObserver' in window) || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                const run = el => {
                    const target = parseInt(el.dataset.count, 10) || 0, t0 = performance.now(), dur = 1400;
                    const step = now => {
                        const k = Math.min((now - t0) / dur, 1);
                        el.textContent = Math.round(target * (1 - Math.pow(1 - k, 3))).toLocaleString(document.documentElement.lang || 'fr');
                        if (k < 1) requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                };
                const io = new IntersectionObserver(entries => entries.forEach(e => {
                    if (e.isIntersecting) { run(e.target); io.unobserve(e.target); }
                }), { threshold: .4 });
                nums.forEach(el => { el.textContent = '0'; io.observe(el); });
            })();
        </script>
        <!-- counter area end -->
        @endif

        @if ($programs->isNotEmpty())
        <!-- programmes area start (PAGE 15) -->
        <section class="section-space cp-band">
            <div class="container">
                <div class="hm-head">
                    <div>
                        <span class="cp-eyebrow">{{ $c['programs_eyebrow'] }}</span>
                        <h2 class="cp-title">{{ $c['programs_title'] }}</h2>
                        <p class="mb-0">{{ $c['programs_text'] }}</p>
                    </div>
                    <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['programs_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="row g-3">
                    @foreach ($programs as $program)
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <a class="hm-prog" href="{{ route('programs.show', $program->slug) }}">
                                <b>{{ str_pad((string) $program->number, 2, '0', STR_PAD_LEFT) }}</b>
                                <span>{{ $program->title }}</span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- programmes area end -->
        @endif

        @if ($projects->isNotEmpty())
        <!-- projects area start (PAGE 16) -->
        <section class="section-space">
            <div class="container">
                <div class="hm-head">
                    <div>
                        <span class="cp-eyebrow">{{ $c['projects_eyebrow'] }}</span>
                        <h2 class="cp-title mb-0">{{ $c['projects_title'] }}</h2>
                    </div>
                    <a class="cp-btn cp-btn-outline" href="{{ route('navigation.projets') }}">{{ $c['projects_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($projects as $project)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                @if ($project->imageUrl())<img class="ct-thumb" src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" loading="lazy">@endif
                                <span class="ct-status {{ $project->status === 'completed' ? 'muted' : ($project->status === 'upcoming' ? 'soon' : '') }}">{{ $project->statusLabel() }}</span>
                                <h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($project->program)<span><i class="ri-stack-line"></i> {{ __('Programme :number', ['number' => $project->program->number]) }}</span>@endif
                                    @if ($project->location)<span><i class="ri-map-pin-line"></i> {{ $project->location }}</span>@endif
                                    @if ($project->period())<span><i class="ri-calendar-line"></i> {{ $project->period() }}</span>@endif
                                </div>
                                <p style="margin:0;font-size:15px">{{ $project->summaryText(140) }}</p>
                                <a class="cp-link" href="{{ route('projects.show', $project->slug) }}">{{ __('En savoir plus') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- projects area end -->
        @endif

        @if ($publications->isNotEmpty())
        <!-- publications area start (PAGE 20) -->
        <section class="section-space hm-soft">
            <div class="container">
                <div class="hm-head">
                    <div>
                        <span class="cp-eyebrow">{{ $c['publications_eyebrow'] }}</span>
                        <h2 class="cp-title mb-0">{{ $c['publications_title'] }}</h2>
                    </div>
                    <a class="cp-btn cp-btn-outline" href="{{ route('navigation.articles') }}">{{ $c['publications_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($publications as $item)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                @if ($item->type)<span class="ct-tag">{{ $item->type->name }}</span>@endif
                                <h3><a href="{{ route('publications.show', $item->slug) }}">{{ $item->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($item->year)<span><i class="ri-calendar-line"></i> {{ $item->year }}</span>@endif
                                    @if ($item->authors)<span><i class="ri-user-line"></i> {{ \Illuminate\Support\Str::limit($item->authors, 60) }}</span>@endif
                                </div>
                                @if ($item->abstract)<p style="margin:0;font-size:15px">{{ \Illuminate\Support\Str::limit(strip_tags($item->abstract), 140) }}</p>@endif
                                <a class="cp-link" href="{{ route('publications.show', $item->slug) }}">{{ __('Lire la fiche') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- publications area end -->
        @endif

        @if ($events->isNotEmpty())
        <!-- events area start (PAGE 22) -->
        <section class="section-space">
            <div class="container">
                <div class="hm-head">
                    <div>
                        <span class="cp-eyebrow">{{ $c['events_eyebrow'] }}</span>
                        <h2 class="cp-title mb-0">{{ $c['events_title'] }}</h2>
                    </div>
                    <a class="cp-btn cp-btn-outline" href="{{ route('navigation.agenda') }}">{{ $c['events_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($events as $event)
                        @php($type = $eventTypes[$event->event_type] ?? null)
                        <div class="col-lg-4 col-md-6">
                            <article class="hm-event">
                                <div class="hm-event-date" aria-hidden="true">
                                    <strong>{{ $event->starts_at->format('d') }}</strong>
                                    <span>{{ $event->starts_at->translatedFormat('M Y') }}</span>
                                </div>
                                <div class="hm-event-body">
                                    <span class="hm-event-type"><i class="{{ $type->icon ?? 'ri-calendar-event-line' }}"></i> {{ $type->name ?? $event->event_type }}</span>
                                    <h3><a href="{{ route('events.show', $event->slug) }}">{{ $event->title }}</a></h3>
                                    <div class="ct-meta">
                                        <span><i class="ri-time-line"></i> {{ $event->dateRangeLabel() }}@if ($event->timeLabel()) · {{ $event->timeLabel() }}@endif</span>
                                        <span><i class="{{ $event->is_online ? 'ri-live-line' : 'ri-map-pin-line' }}"></i> {{ $event->is_online ? __('En ligne') : ($event->location ?: __('Lieu à préciser')) }}</span>
                                    </div>
                                    @if ($event->registrationOpen())
                                        <a class="cp-link" href="{{ route('events.show', $event->slug) }}#inscription">{{ __('S’inscrire') }} <i class="ri-arrow-right-line"></i></a>
                                    @else
                                        <a class="cp-link" href="{{ route('events.show', $event->slug) }}">{{ __('Détails') }} <i class="ri-arrow-right-line"></i></a>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- events area end -->
        @endif

        @if ($articles->isNotEmpty())
        <!-- news area start (PAGE 29) -->
        <section class="section-space hm-soft">
            <div class="container">
                <div class="hm-head">
                    <div>
                        <span class="cp-eyebrow">{{ $c['news_eyebrow'] }}</span>
                        <h2 class="cp-title mb-0">{{ $c['news_title'] }}</h2>
                    </div>
                    <a class="cp-btn cp-btn-outline" href="{{ route('navigation.actualites') }}">{{ $c['news_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                </div>
                <div class="row g-4">
                    @foreach ($articles as $article)
                        <div class="col-lg-4 col-md-6">
                            <article class="ct-card">
                                @if ($article->imageUrl())<img class="ct-thumb" src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" loading="lazy">@endif
                                @if ($article->category)<span class="ct-tag">{{ $article->category->name }}</span>@endif
                                <h3><a href="{{ route('actualites.show', $article->slug) }}">{{ $article->title }}</a></h3>
                                @if ($article->published_at)
                                    <div class="ct-meta"><span><i class="ri-calendar-line"></i> {{ $article->published_at->translatedFormat('j F Y') }}</span></div>
                                @endif
                                <p style="margin:0;font-size:15px">{{ $article->summary(130) }}</p>
                                <a class="cp-link" href="{{ route('actualites.show', $article->slug) }}">{{ __('Lire la suite') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!-- news area end -->
        @endif

        @if ($partners->isNotEmpty())
        <!-- partners area start (PAGE 27) -->
        <section class="section-space">
            <div class="container">
                <div class="text-center mb-40">
                    <span class="cp-eyebrow">{{ $c['partners_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['partners_title'] }}</h2>
                </div>
                <div class="hm-partners">
                    @foreach ($partners as $partner)
                        @php($label = $partner->name.($partner->acronym ? ' ('.$partner->acronym.')' : ''))
                        @if ($partner->website)
                            <a class="hm-partner" href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" title="{{ $label }}">
                        @else
                            <div class="hm-partner" title="{{ $label }}">
                        @endif
                            @if ($partner->logoUrl())
                                <img src="{{ $partner->logoUrl() }}" alt="{{ $label }}" loading="lazy">
                            @else
                                <span class="hm-partner-initials" aria-hidden="true">{{ $partner->initials() }}</span>
                                <span class="hm-partner-name">{{ $partner->acronym ?: $partner->name }}</span>
                            @endif
                        @if ($partner->website)</a>@else</div>@endif
                    @endforeach
                </div>
            </div>
        </section>
        <!-- partners area end -->
        @endif

        <!-- partnership + newsletter area start -->
        <section class="section-space-bottom">
            <div class="container">
                <div class="cp-cta">
                    <div class="row g-5 align-items-center">
                        <div class="col-lg-6">
                            <h2 class="mb-2">{{ $c['partnership_title'] }}</h2>
                            <p>{{ $c['partnership_text'] }}</p>
                            <div class="hm-actions">
                                <a class="cp-btn cp-btn-primary" href="{{ route('universites') }}#formulaire">{{ $c['partnership_button'] }} <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
                                <a class="cp-btn hm-btn-light" href="{{ route('navigation.etudes') }}#formulaire">{{ $c['partnership_button_two'] }}</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="hm-nl-box">
                                <h3>{{ $c['newsletter_title'] }}</h3>
                                <p>{{ $c['newsletter_text'] }}</p>
                                <livewire:newsletter-signup :button="$c['newsletter_button']" :success="$c['newsletter_success']" :privacy="$c['newsletter_privacy']" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- partnership + newsletter area end -->

    </main>
