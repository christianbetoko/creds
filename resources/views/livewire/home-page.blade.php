@push('meta')
    <meta name="description" content="{{ $c['meta_description'] }}">
@endpush

<main>
    @include('partials.page-styles')
    @include('partials.catalog-styles')
    <style>
        .slide-cta {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 18px;
            min-height: 58px;
            padding: 7px 7px 7px 24px;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.42);
            border-radius: 999px;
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
        .hm-soft{background:#f4f8fb}
        .hm-note{margin:22px 0 0;font-size:13px;color:var(--rs-text-secondary);font-style:italic}
        .hm-prog{display:flex;align-items:center;gap:14px;height:100%;padding:18px;border-radius:14px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);color:#fff;font-weight:500;line-height:1.35;transition:.25s}
        .hm-prog b{flex:0 0 42px;height:42px;border-radius:50%;background:var(--rs-theme-green-two);color:#fff;display:flex;align-items:center;justify-content:center;font-family:var(--rs-ff-title);font-size:15px}
        .hm-prog:hover{background:#fff;color:var(--rs-theme-blue);transform:translateY(-3px)}
        .cp-band .hm-head p{color:#fff;opacity:.9}
        .hm-event{display:flex;gap:18px;height:100%;background:#fff;border:1px solid var(--rs-border-primary);border-radius:16px;padding:22px;transition:transform .25s,box-shadow .25s}
        .hm-event:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .hm-event-date{flex:0 0 74px;height:80px;border-radius:14px;background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));color:#fff;text-align:center;display:flex;flex-direction:column;justify-content:center;line-height:1.1}
        .hm-event-date strong{font-size:28px;font-family:var(--rs-ff-title)}
        .hm-event-date span{font-size:12px;text-transform:uppercase;letter-spacing:.05em}
        .hm-event-body{display:flex;flex-direction:column;gap:8px;flex:1}
        .hm-event-body h3{font-size:18px;margin:0}
        .hm-event-body h3 a{color:var(--rs-title-primary)}
        .hm-event-type{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--rs-theme-green-two)}
        .hm-event .cp-link{margin-top:auto;padding:4px 0 0;background:none;border:0;justify-content:flex-start}
        .hm-event .cp-link:hover{background:none;color:var(--rs-theme-green-two)}
        .hm-partners{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:16px}
        .hm-partner{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;height:110px;padding:14px;background:#fff;border:1px solid var(--rs-border-primary);border-radius:14px;text-align:center;transition:.25s}
        .hm-partner:hover{border-color:var(--rs-theme-green-two);box-shadow:0 12px 26px rgba(0,58,101,.1)}
        .hm-partner img{max-width:100%;max-height:70px;object-fit:contain;filter:grayscale(1);opacity:.8;transition:.25s}
        .hm-partner:hover img{filter:none;opacity:1}
        .hm-partner-initials{width:46px;height:46px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px}
        .hm-partner-name{font-size:13px;color:var(--rs-title-primary);font-weight:600;line-height:1.2}
        .hm-btn-light{border:2px solid #fff;color:#fff}
        .hm-btn-light:hover{background:#fff;color:var(--rs-theme-blue)}
        .hm-nl-box{background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:18px;padding:28px}
        .hm-nl-box h3{color:#fff;margin-bottom:6px}
        .hm-nl-form{display:flex;gap:10px;flex-wrap:wrap}
        .hm-nl-form input[type=email]{flex:1;min-width:200px;border:0;border-radius:50px;padding:14px 20px;color:#000}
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
         <!-- program area start -->
        <section class="rs-program-area bg-primary rs-program-one has-theme-green-two">
            <div class="container">
                <div class="row g-5 has-space">
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="rs-program-item wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                            <div class="rs-program-shape">
                                <img src="{{ asset('assets/images/shape/three-line-shape.webp') }}" alt="">
                            </div>
                            <div class="rs-program-info">
                                <div class="rs-program-icon">
                                    <svg width="45" height="39" viewBox="0 0 45 39" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <circle cx="19" cy="16" r="8" stroke="black" stroke-width="2.5" />
                                        <path d="M25 22L33 30" stroke="black" stroke-width="2.5" stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div class="rs-program-content">
                                    <h5 class="rs-program-title">{{ __('Recherche') }}</h5>
                                    <p class="rs-program-desc">{{ __('Le CREDS mène des recherches et développe des projets sur les enjeux de l’environnement et du développement social.') }}</p>
                                    <div class="rs-accordion-item">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            <span class="open-icon">
                                    <svg class="e-font-icon-svg e-fas-chevron-down" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M207.029 381.476L12.686 187.132c-9.373-9.373-9.373-24.569 0-33.941l22.667-22.667c9.357-9.357 24.522-9.375 33.901-.04L224 284.505l154.745-154.021c9.379-9.335 24.544-9.317 33.901.04l22.667 22.667c9.373 9.373 9.373 24.569 0 33.941L240.971 381.476c-9.373 9.372-24.569 9.372-33.942 0z">
                                       </path>
                                    </svg> </span>
                                            <span class="close-icon">
                                    <svg class="e-font-icon-svg e-fas-chevron-up" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M240.971 130.524l194.343 194.343c9.373 9.373 9.373 24.569 0 33.941l-22.667 22.667c-9.357 9.357-24.522 9.375-33.901.04L224 227.495 69.255 381.516c-9.379 9.335-24.544 9.317-33.901-.04l-22.667-22.667c-9.373-9.373-9.373-24.569 0-33.941L207.03 130.525c9.372-9.373 24.568-9.373 33.941-.001z">
                                       </path>
                                    </svg> </span>
                                        </button>
                                        <div id="collapseOne" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <div class="rs-program-list">
                                                    <ul>
                                                        <li>
                                                            <a href="{{ route('navigation.axes-recherche') }}">
                                                                {{ __('Axes') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.programmes') }}">
                                                                {{ __('8 programmes') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.projets') }}">
                                                                {{ __('Projets') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="rs-program-item wow fadeInUp" data-wow-delay=".5s" data-wow-duration="1s">
                            <div class="rs-program-shape">
                                <img src="{{ asset('assets/images/shape/three-line-shape.webp') }}" alt="">
                            </div>
                            <div class="rs-program-info">
                                <div class="rs-program-icon">
                                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M24 5 1 17l23 12 18-9.39V33h4V17L24 5Zm-14 17.26V32.5C10 38.3 16.27 43 24 43s14-4.7 14-10.5V22.26l-14 7.3-14-7.3Z" fill="black" />
                                    </svg>
                                </div>
                                <div class="rs-program-content">
                                    <h5 class="rs-program-title">{{ __('Formations') }}</h5>
                                    <p class="rs-program-desc">{{ __('Des formations, certificats et activités pédagogiques pour renforcer les compétences et accompagner les parcours.') }}</p>
                                    <div class="rs-accordion-item">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                            <span class="open-icon">
                                    <svg class="e-font-icon-svg e-fas-chevron-down" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M207.029 381.476L12.686 187.132c-9.373-9.373-9.373-24.569 0-33.941l22.667-22.667c9.357-9.357 24.522-9.375 33.901-.04L224 284.505l154.745-154.021c9.379-9.335 24.544-9.317 33.901.04l22.667 22.667c9.373 9.373 9.373 24.569 0 33.941L240.971 381.476c-9.373 9.372-24.569 9.372-33.942 0z">
                                       </path>
                                    </svg> </span>
                                            <span class="close-icon">
                                    <svg class="e-font-icon-svg e-fas-chevron-up" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M240.971 130.524l194.343 194.343c9.373 9.373 9.373 24.569 0 33.941l-22.667 22.667c-9.357 9.357-24.522 9.375-33.901.04L224 227.495 69.255 381.516c-9.379 9.335-24.544 9.317-33.901-.04l-22.667-22.667c-9.373-9.373-9.373-24.569 0-33.941L207.03 130.525c9.372-9.373 24.568-9.373 33.941-.001z">
                                       </path>
                                    </svg> </span>
                                        </button>
                                        <div id="collapseTwo" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <div class="rs-program-list">
                                                    <ul>
                                                        <li>
                                                            <a href="{{ route('navigation.formations') }}" class="program-pill-btn">
                                                                {{ __('Formations') }}
                                                                <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14"
                                                      width="16" height="16">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg>
                                                </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.certificats') }}" class="program-pill-btn">
                                                                {{ __('Certificats') }}
                                                                <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14"
                                                      width="16" height="16">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg>
                                                </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.mentorat') }}" class="program-pill-btn">
                                                                {{ __('Mentorat') }}
                                                                <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14"
                                                      width="16" height="16">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg>
                                                </span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="rs-program-item wow fadeInUp" data-wow-delay=".7s" data-wow-duration="1s">
                            <div class="rs-program-shape">
                                <img src="{{ asset('assets/images/shape/three-line-shape.webp') }}" alt="">
                            </div>
                            <div class="rs-program-info">
                                <div class="rs-program-icon">
                                    <svg width="49" height="58" viewBox="0 0 49 58" fill="none" xmlns="http://www.w3.org/2000/svg" style="display: none;">
                                        <g clip-path="url(#clip0_1717_2)">
                                            <path d="M3.44514 24.9751C4.17484 25.0291 4.90804 25.0099 5.63394 24.9179C5.68234 24.914 5.73104 24.9177 5.77834 24.9287C5.93004 24.3568 5.97084 23.7611 5.89834 23.1739C5.85504 22.9298 5.75994 22.6978 5.61924 22.4936C5.47864 22.2894 5.29584 22.1178 5.08314 21.9903C4.92844 21.9035 4.75554 21.854 4.57834 21.8459H4.53314C4.50874 21.8459 4.48474 21.8499 4.46074 21.8515C4.43674 21.8531 4.40594 21.8539 4.38074 21.8579C4.35554 21.8619 4.31794 21.8695 4.28714 21.8767C4.25634 21.8839 4.23434 21.8871 4.20714 21.8947C4.17994 21.9023 4.14594 21.9159 4.11554 21.9275C4.08514 21.9391 4.06554 21.9451 4.04154 21.9563C4.01114 21.9699 3.98234 21.9863 3.95274 22.0023L3.92954 22.0151C3.91474 22.0235 3.89914 22.0307 3.88474 22.0395C3.85554 22.0579 3.82794 22.0795 3.79954 22.0991C3.77954 22.1135 3.75954 22.1271 3.73874 22.1427C3.71074 22.1655 3.68434 22.1907 3.65874 22.2151C3.64154 22.2315 3.62274 22.2463 3.60634 22.2631C3.57834 22.2919 3.55314 22.3227 3.52634 22.3531C3.51354 22.3687 3.49914 22.3827 3.48634 22.3987C3.44964 22.446 3.41584 22.4954 3.38514 22.5467C3.26374 22.7553 3.18234 22.9847 3.14514 23.2231C3.10674 23.4637 3.10024 23.7084 3.12594 23.9507C3.17324 24.3006 3.23924 24.6478 3.32354 24.9907C3.36324 24.9803 3.40404 24.975 3.44514 24.9751ZM2.32031 36.4219C2.49351 36.4827 2.66954 36.5351 2.84714 36.5819C2.90594 36.5971 2.96714 36.6071 3.02514 36.6219C3.14514 36.6491 3.26514 36.6763 3.38514 36.6967C3.45674 36.7087 3.52914 36.7151 3.60154 36.7247C3.71194 36.7391 3.82274 36.7539 3.93434 36.7623C4.01194 36.7683 4.08994 36.7695 4.16794 36.7723C4.27234 36.7763 4.37674 36.7799 4.48194 36.7787C4.59714 36.7787 4.71314 36.7691 4.82874 36.7611C4.91434 36.7551 4.99994 36.7515 5.08554 36.7419C5.20554 36.7283 5.32794 36.7067 5.44914 36.6859C5.52914 36.6723 5.60914 36.6619 5.69154 36.6459C5.82594 36.6175 5.95994 36.5791 6.09434 36.5411C6.16194 36.5223 6.22954 36.5079 6.29714 36.4863C6.49714 36.4219 6.69954 36.3479 6.89714 36.2619C6.51204 32.8115 6.12914 29.3625 5.74834 25.9147C5.25024 25.9772 4.74874 26.0086 4.24674 26.0087C3.95334 26.0087 3.66004 25.998 3.36674 25.9767C3.36034 25.9767 3.35514 25.9723 3.34914 25.9715C3.18194 27.6151 3.01474 29.2595 2.84994 30.9143C2.67354 32.7307 2.49431 34.5639 2.32031 36.4219ZM38.3199 26.4551C37.8983 22.2951 37.4805 18.1377 37.0667 13.9827C32.4255 15.6911 28.3099 17.1567 24.4999 18.4575C24.2857 18.5307 24.053 18.529 23.8399 18.4527C21.7199 17.6946 19.5999 16.9359 17.4799 16.1767L11.3199 13.9727C10.7547 18.1371 10.2799 22.3371 9.82714 26.7071C11.6159 29.5671 29.0599 35.9271 38.3199 26.4551Z" fill="black" />
                                            <path d="M3.94192 14.3166C3.92952 16.2766 3.91712 18.8526 3.90752 20.9418C4.11062 20.8795 4.32182 20.8473 4.53432 20.8462H4.61432C4.78092 20.8525 4.94612 20.8784 5.10672 20.9234C5.11592 18.8382 5.12832 16.273 5.14072 14.3234L5.16272 10.7066L11.4551 12.9602C15.6951 14.4762 19.9351 15.9936 24.1751 17.5122C26.3372 16.7744 28.4825 16.0245 30.6111 15.2626C31.6761 14.8826 32.7377 14.5002 33.7959 14.1154C34.854 13.7306 35.9097 13.344 36.9631 12.9554C38.9172 12.2373 40.8652 11.5145 42.8071 10.787C44.7489 10.0596 46.6889 9.3317 48.6271 8.6034C47.6447 8.2093 46.6587 7.8196 45.6691 7.4342C43.6899 6.66355 41.6988 5.90809 39.6959 5.16782C37.6929 4.42755 35.6819 3.69969 33.6627 2.98422C32.6533 2.62582 31.6424 2.27009 30.6299 1.91702C28.6051 1.21089 26.5761 0.513289 24.5431 -0.175781C16.3951 2.52822 8.35112 5.52422 0.371094 8.9922C1.57109 9.4222 2.76672 9.8486 3.96672 10.279L3.94192 14.3166ZM22.8871 57.9602C23.6831 57.4722 24.4791 56.9882 25.2631 56.4722C25.9551 56.9762 26.6071 57.5362 27.3631 58.1762C27.5407 56.1402 27.4867 54.4562 27.5027 52.4442H27.5083C32.5543 52.4362 37.3451 52.5906 41.7383 52.915C41.8195 52.9216 41.901 52.9079 41.9756 52.8753C42.0503 52.8426 42.1156 52.7919 42.1659 52.7278C43.2394 51.4641 43.8257 49.8583 43.8191 48.2002L45.8891 48.1718C46.0107 48.1701 46.1274 48.1241 46.2176 48.0426C46.3078 47.961 46.3652 47.8494 46.3791 47.7286C46.5514 46.1628 46.1667 44.5863 45.2927 43.2758C44.3576 41.9132 42.9409 40.9555 41.3279 40.5958C41.2834 40.5857 41.2379 40.5811 41.1923 40.5822C36.7779 40.7422 32.2723 40.8298 27.8039 40.8458C26.2295 40.8538 24.6371 40.8494 23.0707 40.8338C18.0063 40.7886 13.0591 40.6446 8.36752 40.4062C7.30412 40.3792 6.25342 40.6422 5.32822 41.167C4.40292 41.6917 3.63802 42.4585 3.11552 43.385C2.02989 45.3258 2.00829 47.9266 3.05952 50.1746C3.53372 51.28 4.34002 52.2104 5.36672 52.837C5.93882 53.1598 6.58422 53.3305 7.24112 53.3326C7.35712 53.3326 7.47232 53.3226 7.58752 53.3114C7.59872 53.3114 7.60832 53.3174 7.61912 53.3174H7.66152C12.6977 52.8955 17.7457 52.6267 22.7983 52.5114C22.7691 54.287 22.8359 55.9202 22.8871 57.9602ZM8.88032 47.9234C7.93712 47.9157 6.99322 47.9088 6.04872 47.9026C6.00042 47.3457 6.05612 46.7847 6.21312 46.2482C6.29672 45.9647 6.44312 45.7038 6.64162 45.4847C6.84002 45.2657 7.08522 45.0942 7.35912 44.983C7.56892 44.9101 7.79192 44.8828 8.01312 44.903C8.46712 44.9492 8.89312 45.1443 9.22472 45.4578C9.74322 45.997 10.0477 46.7065 10.0811 47.4538C10.0933 47.6135 10.0964 47.7738 10.0903 47.9338L8.88032 47.9234ZM8.31072 41.4034C8.53102 41.4169 8.74982 41.45 8.96432 41.5022C9.59042 41.6759 10.1749 41.9745 10.6825 42.3801C11.1901 42.7857 11.6103 43.2899 11.9179 43.8622C11.9399 43.8998 11.9579 43.9422 11.9799 43.9794C10.5359 43.9494 9.12272 43.921 8.06312 43.9042H8.05912C7.70862 43.8779 7.35652 43.924 7.02472 44.0398C6.60802 44.2016 6.23322 44.4555 5.92852 44.7825C5.62372 45.1095 5.39682 45.5012 5.26472 45.9282C5.03852 46.7428 4.97422 47.5937 5.07552 48.433C5.08382 48.5592 5.13962 48.6775 5.23172 48.7642C5.32392 48.8508 5.44542 48.8993 5.57192 48.8998C6.67242 48.9049 7.77232 48.9125 8.87152 48.9226L9.96672 48.931C9.91392 49.201 9.84432 49.491 9.75072 49.815C9.54592 50.513 9.18712 51.4978 8.44192 51.991C8.17542 52.1645 7.87252 52.274 7.55672 52.311C6.96682 52.3764 6.37122 52.2546 5.85432 51.963C5.01442 51.4327 4.35502 50.6602 3.96312 49.7474C3.04632 47.7874 3.05552 45.5358 3.98712 43.871C4.41602 43.1061 5.04502 42.4723 5.80672 42.0375C6.56832 41.6028 7.43392 41.3838 8.31072 41.4034ZM9.71752 52.1558C10.1795 51.54 10.5172 50.84 10.7115 50.095C10.8698 49.5711 10.9825 49.0344 11.0483 48.491C11.0953 48.1208 11.1052 47.7468 11.0779 47.3746C11.0253 46.4814 10.6861 45.629 10.1107 44.9438C10.8459 44.9582 11.6307 44.9742 12.4147 44.9906C12.7219 45.9391 12.8934 46.9262 12.9243 47.9226C12.9304 48.0505 12.9854 48.1712 13.078 48.2597C13.1705 48.3482 13.2934 48.3978 13.4215 48.3982C16.7643 48.411 20.2307 48.4086 23.9731 48.391C23.8879 48.2292 23.8145 48.0614 23.7535 47.889C23.6967 47.7267 23.6509 47.5607 23.6163 47.3922C20.1859 47.4078 16.9823 47.4106 13.8931 47.4002C13.8321 46.3449 13.6121 45.3047 13.2407 44.315C13.1127 43.989 12.9609 43.6728 12.7867 43.369C12.389 42.665 11.8593 42.0442 11.2267 41.5406C15.0519 41.7006 19.0183 41.8002 23.0615 41.8362C23.2779 41.8386 23.4975 41.8386 23.7147 41.8402C24.3034 42.3572 24.7909 42.9791 25.1523 43.6742C25.8324 43.2256 26.6443 43.0205 27.4559 43.0922C28.209 43.1701 28.9188 43.4821 29.4855 43.9842C29.1988 43.2063 28.7819 42.4828 28.2527 41.8446C32.5627 41.8246 36.9011 41.739 41.1571 41.5866C42.5016 41.8994 43.6808 42.7031 44.4635 43.8402C45.1215 44.8279 45.4548 45.9964 45.4167 47.1826L43.2631 47.2122C38.5875 47.2742 34.6075 47.3222 30.6499 47.353C30.6159 47.5225 30.5702 47.6895 30.5131 47.8526C30.4529 48.0253 30.3805 48.1935 30.2963 48.3558C34.2435 48.3262 38.1987 48.2794 42.8163 48.2182C42.8191 49.5549 42.3698 50.8532 41.5415 51.9022C37.3335 51.5986 32.7659 51.447 27.9699 51.449C28.4093 50.9228 28.7789 50.342 29.0695 49.721L29.0535 49.7322C28.4797 50.0872 27.8174 50.2732 27.1427 50.2686C26.3465 50.2729 25.5708 50.0167 24.9339 49.539C24.5371 50.2695 24.0254 50.9313 23.4183 51.499C23.2079 51.5034 22.9995 51.5082 22.7943 51.5138C18.4823 51.6046 14.0931 51.827 9.71752 52.1558Z" fill="black" />
                                            <path d="M24.8469 47.8834C24.9353 48.0618 25.0439 48.2294 25.1705 48.383C25.2331 48.4554 25.2999 48.5241 25.3705 48.5886C25.4105 48.6258 25.4457 48.6686 25.4881 48.7018C25.9154 49.0364 26.4345 49.2329 26.9762 49.2654C27.5179 49.2978 28.0567 49.1646 28.5209 48.8834C28.8307 48.6825 29.0929 48.4165 29.2893 48.1038C29.4337 47.8785 29.5446 47.6334 29.6185 47.3762C29.7456 46.9515 29.761 46.5011 29.6633 46.0686C29.5259 45.5445 29.2329 45.0744 28.8228 44.7202C28.4128 44.366 27.905 44.1444 27.3665 44.0846C27.2865 44.0774 27.2105 44.0742 27.1341 44.0742C26.5582 44.0764 25.9997 44.2717 25.5481 44.629C25.1613 44.9251 24.8634 45.3218 24.6869 45.7758C24.5045 46.2949 24.4905 46.8583 24.6469 47.3858C24.6975 47.5577 24.7645 47.7243 24.8469 47.8834Z" fill="black" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_1717_2">
                                                <rect width="49" height="58" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    <i class="ri-settings-3-line" aria-hidden="true" style="color: black; font-size: 50px; line-height: 1;"></i>
                                </div>
                                <div class="rs-program-content">
                                    <h5 class="rs-program-title">{{ __('Expertise & Services') }}</h5>
                                    <p class="rs-program-desc">{{ __('Des études, audits, évaluations et appuis techniques au service des institutions et des projets.') }}</p>
                                    <div class="rs-accordion-item">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                            <span class="open-icon">
                                    <svg class="e-font-icon-svg e-fas-chevron-down" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M207.029 381.476L12.686 187.132c-9.373-9.373-9.373-24.569 0-33.941l22.667-22.667c9.357-9.357 24.522-9.375 33.901-.04L224 284.505l154.745-154.021c9.379-9.335 24.544-9.317 33.901.04l22.667 22.667c9.373 9.373 9.373 24.569 0 33.941L240.971 381.476c-9.373 9.372-24.569 9.372-33.942 0z">
                                       </path>
                                    </svg> </span>
                                            <span class="close-icon">
                                    <svg class="e-font-icon-svg e-fas-chevron-up" viewBox="0 0 448 512"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path
                                          d="M240.971 130.524l194.343 194.343c9.373 9.373 9.373 24.569 0 33.941l-22.667 22.667c-9.357 9.357-24.522 9.375-33.901.04L224 227.495 69.255 381.516c-9.379 9.335-24.544 9.317-33.901-.04l-22.667-22.667c-9.373-9.373-9.373-24.569 0-33.941L207.03 130.525c9.372-9.373 24.568-9.373 33.941-.001z">
                                       </path>
                                    </svg> </span>
                                        </button>
                                        <div id="collapseThree" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <div class="rs-program-list">
                                                    <ul>
                                                        <li>
                                                            <a href="{{ route('navigation.etudes') }}">
                                                                {{ __('Études') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.audits') }}">
                                                                {{ __('Audits') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.evaluation') }}">
                                                                {{ __('Évaluation') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.appui-technique') }}">
                                                                {{ __('Appui technique') }} <span class="arrow-icon">
                                                   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                      <path
                                                         d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z">
                                                      </path>
                                                   </svg> </span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6">
                        <div class="rs-program-item wow fadeInUp" data-wow-delay=".9s" data-wow-duration="1s">
                            <div class="rs-program-shape">
                                <img src="{{ asset('assets/images/shape/three-line-shape.webp') }}" alt="">
                            </div>
                            <div class="rs-program-info">
                                <div class="rs-program-icon">
                                    <i class="ri-community-line" aria-hidden="true" style="color: black; font-size: 50px; line-height: 1;"></i>
                                </div>
                                <div class="rs-program-content">
                                    <h5 class="rs-program-title">{{ __('Impact') }}</h5>
                                    <p class="rs-program-desc">{{ __('Des actions menées avec les communautés pour valoriser les savoirs endogènes et contribuer aux politiques publiques.') }}</p>
                                    <div class="rs-accordion-item">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseImpact" aria-expanded="false" aria-controls="collapseImpact" aria-label="{{ __('Rubriques Impact') }}">
                                            <span class="open-icon">
                                                <svg class="e-font-icon-svg e-fas-chevron-down" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M207.029 381.476 12.686 187.132c-9.373-9.373-9.373-24.569 0-33.941l22.667-22.667c9.357-9.357 24.522-9.375 33.901-.04L224 284.505l154.745-154.021c9.379-9.335 24.544-9.317 33.901.04l22.667 22.667c9.373 9.373 9.373 24.569 0 33.941L240.971 381.476c-9.373 9.372-24.569 9.372-33.942 0z"></path>
                                                </svg>
                                            </span>
                                            <span class="close-icon">
                                                <svg class="e-font-icon-svg e-fas-chevron-up" viewBox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M240.971 130.524 435.314 324.868c9.373 9.373 9.373 24.569 0 33.941l-22.667 22.667c-9.357 9.357-24.522 9.375-33.901.04L224 227.495 69.255 381.516c-9.379 9.335-24.544 9.317-33.901-.04l-22.667-22.667c-9.373-9.373-9.373-24.569 0-33.941l194.343-194.344c9.372-9.373 24.568-9.373 33.941-.001z"></path>
                                                </svg>
                                            </span>
                                        </button>
                                        <div id="collapseImpact" class="accordion-collapse collapse">
                                            <div class="accordion-body">
                                                <div class="rs-program-list">
                                                    <ul>
                                                        <li>
                                                            <a href="{{ route('navigation.recherche-action') }}">
                                                                {{ __('Recherche-action') }} <span class="arrow-icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                                        <path d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z"></path>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.savoirs-endogenes') }}">
                                                                {{ __('Savoirs endogènes') }} <span class="arrow-icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                                        <path d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z"></path>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.sensibilisation') }}">
                                                                {{ __('Sensibilisation') }} <span class="arrow-icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                                        <path d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z"></path>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.politiques-publiques') }}">
                                                                {{ __('Politiques publiques') }} <span class="arrow-icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                                        <path d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z"></path>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="{{ route('navigation.histoires-impact') }}">
                                                                {{ __('Histoires d’impact') }} <span class="arrow-icon">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 18 14">
                                                                        <path d="M11.5908 13.8593H10.5176C10.3122 10.089 12.6466 8.11151 13.8261 7.53333H0V6.37722H13.8261C10.9952 4.82655 10.2975 1.82452 10.5191 0H11.5819C11.1221 4.49988 15.8553 6.37148 17.8797 6.37722V7.52259C12.0065 8.19889 11.3576 12.4215 11.5908 13.8593Z"></path>
                                                                    </svg>
                                                                </span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- program area end -->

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
        <div class="rs-counter-area section-space-bottom rs-counter-one">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="section-title-wrapper section-title-space text-center">
                            <span class="section-subtitle has-theme-green-two is-uppercase justify-content-center">
                                <i class="bi bi-bar-chart-line" aria-hidden="true" style="font-size: 20px;"></i>
                                {{ $c['stats_eyebrow'] }}
                            </span>
                            <h2 class="section-title rs-split-text-enable split-in-left">{{ $c['stats_title'] }}</h2>
                            <p class="section-desc">{{ $c['stats_text'] }}</p>
                        </div>
                        <div class="rs-counter-wrapper">
                            @foreach ($stats as $stat)
                                <div class="rs-counter-item">
                                    <div class="rs-counter-shape">
                                        <img src="{{ asset('assets/images/shape/three-line-shape.webp') }}" alt="">
                                    </div>
                                    <div class="rs-counter-icon">
                                        <i class="{{ $stat->icon }}" aria-hidden="true" style="color: var(--rs-theme-green); font-size: 33px; line-height: 1;"></i>
                                    </div>
                                    <div class="rs-counter-content">
                                        <div class="rs-counter-number-wrapper">
                                            <span class="rs-counter-number odometer" data-count="{{ $stat->display_value }}">00</span>
                                        </div>
                                        @if ($stat->link)
                                            <a class="rs-counter-title" href="{{ $stat->link }}">{{ $stat->title }}</a>
                                        @else
                                            <span class="rs-counter-title">{{ $stat->title }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if ($c['stats_note'])
                            <p class="hm-note text-center">{{ $c['stats_note'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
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
