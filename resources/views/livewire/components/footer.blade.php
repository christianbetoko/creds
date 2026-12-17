@php
    $shortName = $entreprise?->sigle ?: 'CREDS';
    $fullName = $entreprise?->name ?: __('Centre de Recherche en Environnement et Développement Social');
    $socialLinks = \App\Models\SocialLink::forSite();
    $columns = [
        __('Le CREDS') => [
            [__('Présentation'), route('presentation')],
            [__('Vision & mission'), route('vision')],
            [__('Gouvernance'), route('gouvernance')],
            [__('Équipe'), route('equipe')],
            [__('Ancrage à l’UNIKIN'), route('ancrage-unikin')],
        ],
        __('Recherche & formation') => [
            [__('Axes de recherche'), route('navigation.axes-recherche')],
            [__('Programmes'), route('navigation.programmes')],
            [__('Projets'), route('navigation.projets')],
            [__('Chercheurs'), route('navigation.chercheurs')],
            [__('Formations'), route('navigation.formations')],
        ],
        __('Ressources') => [
            [__('Actualités'), route('navigation.actualites')],
            [__('Agenda'), route('navigation.agenda')],
            [__('Publications'), route('navigation.articles')],
            [__('Bibliothèque'), route('navigation.bibliotheque')],
            [__('FAQ'), route('navigation.faq')],
        ],
    ];
@endphp
<footer class="rs-footer-area rs-footer-one has-theme-green cf-footer">
    {{-- Filigrane CREDS (décoratif) --}}
    <div class="cf-watermark" aria-hidden="true">
        <img src="{{ asset('creds.png') }}" alt="">
    </div>
    <div class="container">
        {{-- Bandeau newsletter --}}
        <div class="cf-newsletter">
            <div class="cf-newsletter-text">
                <span class="cf-newsletter-icon" aria-hidden="true"><i class="ri-mail-send-line"></i></span>
                <div>
                    <h2 class="cf-newsletter-title">{{ __('Restez informé des activités du CREDS') }}</h2>
                    <p>{{ __('Publications, événements, formations et appels : recevez l’essentiel dans votre boîte e-mail.') }}</p>
                </div>
            </div>
            <div class="cf-newsletter-form">
                <livewire:newsletter-signup input-id="footer-newsletter-email" :privacy="__('Désinscription possible à tout moment. Voir notre politique de confidentialité.')" />
            </div>
        </div>

        <div class="cf-main">
            {{-- Identité et coordonnées --}}
            <div class="cf-brand">
                <a href="{{ route('home') }}" class="cf-logo" aria-label="{{ __('Accueil') }} - {{ $shortName }}">
                    @if (filled($entreprise?->logo_white) || filled($entreprise?->logo))
                        <img src="{{ asset('storage/'.($entreprise->logo ?: $entreprise->logo_white)) }}" alt="{{ $shortName }}">
                    @else
                        <span>{{ $shortName }}</span>
                    @endif
                </a>
                <p class="cf-fullname">{{ $fullName }}</p>
                <p class="cf-description">{{ __('Le CREDS conduit des activités de recherche, de formation et d’expertise en environnement et développement social.') }}</p>

                <ul class="cf-contact">
                    @if (filled($entreprise?->address))
                        <li><i class="ri-map-pin-line" aria-hidden="true"></i><span>{{ $entreprise->address }}</span></li>
                    @endif
                    @if (filled($entreprise?->phone))
                        <li><i class="ri-phone-line" aria-hidden="true"></i><a href="tel:{{ preg_replace('/[^\d+]/', '', $entreprise->phone) }}">{{ $entreprise->phone }}</a></li>
                    @endif
                    @if (filled($entreprise?->email))
                        <li><i class="ri-mail-line" aria-hidden="true"></i><a href="mailto:{{ $entreprise->email }}">{{ $entreprise->email }}</a></li>
                    @endif
                </ul>

                @if ($socialLinks->isNotEmpty())
                    <div class="cf-social">
                        <span class="cf-social-title">{{ __('Retrouvez le CREDS en ligne :') }}</span>
                        @include('partials.social-links', ['socialLinks' => $socialLinks, 'class' => 'rs-footer-social theme-social has-radius-none has-medium has-theme-green-two creds-social-icons'])
                    </div>
                @endif
            </div>

            {{-- Liens --}}
            <nav class="cf-links" aria-label="{{ __('Liens du pied de page') }}">
                @foreach ($columns as $title => $links)
                    <div class="cf-col">
                        <h3 class="cf-col-title">{{ $title }}</h3>
                        <ul>
                            @foreach ($links as [$label, $url])
                                <li><a href="{{ $url }}">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
                <div class="cf-col cf-cta">
                    <h3 class="cf-col-title">{{ __('Participer') }}</h3>
                    <p>{{ __('Chercheurs, institutions et partenaires : rejoignez le réseau du CREDS.') }}</p>
                    <a href="{{ route('adhesion') }}" class="cf-btn cf-btn-primary"><i class="ri-user-add-line" aria-hidden="true"></i> {{ __('Adhérer au CREDS') }}</a>
                    <a href="{{ route('contact') }}" class="cf-btn cf-btn-ghost"><i class="ri-chat-3-line" aria-hidden="true"></i> {{ __('Nous contacter') }}</a>
                </div>
            </nav>
        </div>

        {{-- Barre du bas --}}
        <div class="cf-bottom">
            <p>© {{ now()->year }} {{ $shortName }} · {{ __('Université de Kinshasa') }}. {{ __('Tous droits réservés.') }}
                @if ($entreprise?->show_developer_credit ?? true)
                <span class="cf-credit">{{ __('Développé par') }} <a href="https://www.christianbetoko.dev" target="_blank" rel="noopener">Christian Betoko</a></span>
                @endif
            </p>
            <ul>
                <li><a href="{{ route('mentions-legales') }}">{{ __('Mentions légales') }}</a></li>
                <li><a href="{{ route('politique-confidentialite') }}">{{ __('Politique de confidentialité') }}</a></li>
                <li><a href="{{ route('plan-du-site') }}">{{ __('Plan du site') }}</a></li>
                <li><a href="{{ route('contact') }}">{{ __('Contact') }}</a></li>
            </ul>
        </div>
    </div>

    <style>
        .cf-footer{padding-top:clamp(48px,6vw,72px)}
        .cf-footer{position:relative;overflow:hidden}
        .cf-footer .container{position:relative;z-index:1}
        .cf-watermark{position:absolute;right:-60px;bottom:-40px;width:clamp(240px,26vw,420px);pointer-events:none;z-index:0}
        .cf-watermark img{width:100%;height:auto;filter:brightness(0) invert(1);opacity:.06}
        .cf-footer a{transition:color .2s,opacity .2s,background-color .2s,border-color .2s}

        .cf-newsletter{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px 40px;align-items:center;padding:28px 32px;border:1px solid rgba(255,255,255,.14);border-radius:var(--cx-r-md);background:rgba(255,255,255,.07)}
        .cf-newsletter-text{display:flex;gap:18px;align-items:flex-start}
        .cf-newsletter-icon{flex:0 0 52px;height:52px;border-radius:var(--cx-r-sm);display:grid;place-items:center;background:rgba(255,255,255,.12);color:#fff;font-size:24px}
        .cf-newsletter-title{color:#fff;font-size:clamp(19px,2vw,23px);line-height:1.3;margin:0 0 6px}
        .cf-newsletter-text p{color:rgba(255,255,255,.78);margin:0;font-size:15px;line-height:1.6}
        .cf-newsletter-form .hm-nl-form{display:flex;gap:10px;flex-wrap:wrap}
        .cf-newsletter-form input[type=email]{flex:1;min-width:200px;border:0;border-radius:var(--cx-r-pill);padding:14px 20px;color:#111;background:#fff}
        .cf-newsletter-form .hm-nl-hp{position:absolute;left:-9999px;opacity:0}
        .cf-newsletter-form button{border:0;border-radius:var(--cx-r-pill);padding:13px 24px;font-weight:600;background:var(--cx-yellow);color:var(--cx-ink);display:inline-flex;align-items:center;gap:8px}
        .cf-newsletter-form button:hover{background:var(--cx-yellow-hover)}
        .cf-newsletter-form .hm-nl-privacy{color:rgba(255,255,255,.65);font-size:13px;margin:10px 4px 0}
        .cf-newsletter-form .hm-nl-err{color:#ffd1d1;font-size:14px;margin:8px 4px 0}
        .cf-newsletter-form .hm-nl-ok{color:#fff;margin:0;font-weight:600}

        .cf-main{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,2.3fr);gap:clamp(36px,5vw,72px);padding:clamp(44px,5vw,64px) 0 clamp(36px,4vw,52px)}
        .cf-logo{display:inline-flex;align-items:center;margin-bottom:18px;padding:12px 18px;background:#fff;border-radius:var(--cx-r-sm);box-shadow:0 10px 26px -12px rgba(0,0,0,.45);transition:transform .25s}
        .cf-logo:hover{transform:translateY(-2px)}
        .cf-logo img{width:150px;max-width:100%;height:auto}
        .cf-logo span{color:var(--rs-theme-blue,var(--cx-blue));font-size:28px;font-weight:700}
        .cf-fullname{color:#fff;font-weight:600;font-size:15px;line-height:1.5;margin:0 0 10px}
        .cf-description{color:rgba(255,255,255,.75);font-size:14.5px;line-height:1.7;margin:0 0 22px;max-width:40ch}
        .cf-contact{list-style:none;padding:0;margin:0 0 24px;display:grid;gap:12px}
        .cf-contact li{display:flex;gap:12px;align-items:flex-start;color:rgba(255,255,255,.85);font-size:14.5px;line-height:1.5}
        .cf-contact i{flex:0 0 32px;height:32px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.1);color:var(--cx-yellow);font-size:15px;margin-top:-4px}
        .cf-contact a{color:rgba(255,255,255,.9);overflow-wrap:anywhere}
        .cf-contact a:hover{color:var(--cx-yellow)}
        .cf-social-title{display:block;color:rgba(255,255,255,.75);font-size:14px;margin-bottom:12px}
        .creds-social-icons a i{font-size:18px;line-height:1;color:#fff}

        .cf-links{display:grid;grid-template-columns:repeat(3,minmax(0,1fr)) minmax(190px,1.35fr);gap:clamp(20px,3vw,40px)}
        .cf-col-title{color:#fff;font-size:18px;margin:0 0 18px;padding-bottom:12px;position:relative}
        .cf-col-title::after{content:"";position:absolute;left:0;bottom:0;width:32px;height:2px;border-radius:2px;background:var(--cx-yellow)}
        .cf-col ul{list-style:none;padding:0;margin:0;display:grid;gap:11px}
        .cf-col ul a{color:rgba(255,255,255,.75);font-size:14.5px}
        .cf-col ul a:hover{color:#fff;padding-left:2px}
        .cf-cta p{color:rgba(255,255,255,.75);font-size:14.5px;line-height:1.6;margin:0 0 16px}
        .cf-btn{display:flex;align-items:center;justify-content:center;gap:8px;border-radius:var(--cx-r-pill);padding:11px 18px;font-weight:600;font-size:14.5px;margin-bottom:10px;white-space:nowrap}
        .cf-btn-primary{background:var(--cx-yellow);color:var(--cx-ink)}
        .cf-btn-primary:hover{background:var(--cx-yellow-hover);color:var(--cx-ink)}
        .cf-btn-ghost{border:1px solid rgba(255,255,255,.35);color:#fff}
        .cf-btn-ghost:hover{background:rgba(255,255,255,.1);color:#fff}

        .cf-bottom{display:flex;flex-wrap:wrap;gap:12px 28px;justify-content:space-between;align-items:center;padding:22px 0 26px;border-top:1px solid rgba(255,255,255,.12)}
        .cf-bottom p{margin:0;color:rgba(255,255,255,.7);font-size:14px}
        .cf-bottom ul{list-style:none;display:flex;flex-wrap:wrap;gap:8px 24px;margin:0;padding:0}
        .cf-bottom a{color:rgba(255,255,255,.75);font-size:14px}
        .cf-bottom a:hover{color:#fff}
        .cf-credit{display:block;margin-top:4px;font-size:13px;color:rgba(255,255,255,.55)}
        .cf-bottom .cf-credit a{font-size:13px;font-weight:600;color:var(--cx-yellow)}
        .cf-bottom .cf-credit a:hover{color:#fff;text-decoration:underline}

        @media (max-width:1199px){
            .cf-main{grid-template-columns:minmax(0,1fr)}
            .cf-description{max-width:60ch}
        }
        @media (max-width:991px){
            .cf-newsletter{grid-template-columns:minmax(0,1fr)}
            .cf-links{grid-template-columns:repeat(3,minmax(0,1fr))}
            .cf-cta{grid-column:1/-1;max-width:420px}
        }
        @media (max-width:575px){
            .cf-watermark{right:-50px;bottom:60px;width:220px}
            .cf-newsletter{padding:22px 20px}
            .cf-links{grid-template-columns:repeat(2,minmax(0,1fr))}
            .cf-bottom{justify-content:center;text-align:center}
            .cf-bottom ul{justify-content:center}
        }
    </style>
</footer>
