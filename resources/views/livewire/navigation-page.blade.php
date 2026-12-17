<style>
    .creds-worksite {
        --worksite-ink: #143b34;
        --worksite-green: var(--cx-green-dark);
        --worksite-lime: #b7d96b;
        --worksite-yellow: #f2b844;
        --worksite-muted: var(--cx-muted);
        color: var(--worksite-ink);
    }

    .creds-worksite-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 0 76px;
        background:
            radial-gradient(ellipse at 86% 12%, rgba(183, 217, 107, .16), transparent 30%),
            linear-gradient(125deg, #102e2a 0%, #17463b 58%, #1c5942 100%);
        color: #fff;
    }

    .creds-worksite-hero::before,
    .creds-worksite-hero::after {
        position: absolute;
        right: -7%;
        bottom: -180px;
        width: 65%;
        height: 340px;
        border: 1px solid rgba(255, 255, 255, .09);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .creds-worksite-hero::after {
        right: -2%;
        bottom: -220px;
        width: 70%;
        height: 390px;
    }

    .creds-worksite-caution {
        position: absolute;
        z-index: 1;
        inset: 0 0 auto;
        height: 8px;
        background: repeating-linear-gradient(135deg, var(--worksite-yellow) 0 14px, #17342d 14px 28px);
    }

    .creds-worksite-breadcrumb {
        position: relative;
        z-index: 1;
        margin-bottom: 48px;
        color: rgba(255, 255, 255, .68);
        font-size: .88rem;
    }

    .creds-worksite-breadcrumb a {
        color: #fff;
        text-decoration: none;
    }

    .creds-worksite-breadcrumb a:hover {
        color: var(--worksite-lime);
    }

    .creds-worksite-copy,
    .creds-worksite-visual {
        position: relative;
        z-index: 1;
    }

    .creds-worksite-status {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        padding: 9px 14px;
        border: 1px solid rgba(242, 184, 68, .55);
        border-radius: var(--cx-r-pill);
        background: rgba(242, 184, 68, .1);
        color: #ffda8b;
        font-size: .73rem;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .creds-worksite-status span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--worksite-yellow);
        box-shadow: 0 0 0 5px rgba(242, 184, 68, .15);
        animation: creds-worksite-pulse 1.8s ease-out infinite;
    }

    .creds-worksite-kicker {
        margin-bottom: 12px;
        color: var(--worksite-lime);
        font-size: .83rem;
        font-weight: 700;
        letter-spacing: .14em;
        text-transform: uppercase;
    }

    .creds-worksite-title {
        max-width: 620px;
        margin: 0 0 20px;
        color: #fff;
        font-size: clamp(2.7rem, 5vw, 4.65rem);
        font-weight: 800;
        letter-spacing: -.055em;
        line-height: 1.02;
    }

    .creds-worksite-title span {
        display: block;
        color: var(--worksite-yellow);
    }

    .creds-worksite-intro {
        max-width: 540px;
        margin-bottom: 26px;
        color: rgba(255, 255, 255, .76);
        font-size: 1.05rem;
        line-height: 1.75;
    }

    .creds-worksite-steps {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 25px;
    }

    .creds-worksite-step {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 11px;
        border: 1px solid rgba(255, 255, 255, .16);
        border-radius: 8px;
        color: rgba(255, 255, 255, .58);
        font-size: .78rem;
    }

    .creds-worksite-step.is-complete {
        border-color: rgba(183, 217, 107, .35);
        color: #d7edaa;
    }

    .creds-worksite-step.is-current {
        border-color: var(--worksite-yellow);
        background: rgba(242, 184, 68, .12);
        color: #ffda8b;
    }

    .creds-worksite-buttons {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .creds-worksite-button {
        display: inline-flex;
        min-height: 48px;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 12px 19px;
        border: 1px solid var(--worksite-yellow);
        border-radius: 6px;
        background: var(--worksite-yellow);
        color: #172f29;
        font-weight: 800;
        text-decoration: none;
        transition: transform .2s ease, background .2s ease;
    }

    .creds-worksite-button:hover {
        transform: translateY(-2px);
        background: #ffd16b;
        color: #172f29;
    }

    .creds-worksite-button.is-secondary {
        border-color: rgba(255, 255, 255, .35);
        background: transparent;
        color: #fff;
    }

    .creds-worksite-button.is-secondary:hover {
        background: rgba(255, 255, 255, .1);
        color: #fff;
    }

    .creds-worksite-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 32px;
        color: rgba(255, 255, 255, .67);
        font-size: .78rem;
    }

    .creds-worksite-brand img {
        width: 43px;
        height: 43px;
        padding: 5px;
        border-radius: 50%;
        background: #fff;
        object-fit: contain;
    }

    .creds-worksite-brand strong {
        display: block;
        color: #fff;
        font-size: .85rem;
        letter-spacing: .08em;
    }

    .creds-worksite-visual {
        max-width: 650px;
        margin-left: auto;
        padding: 15px;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: var(--cx-r-lg);
        background: rgba(255, 255, 255, .08);
        box-shadow: 0 28px 70px rgba(0, 0, 0, .28);
        transform: rotate(1deg);
    }

    .creds-worksite-visual img {
        display: block;
        width: 100%;
        border-radius: var(--cx-r-sm);
    }

    .creds-worksite-visual-caption {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 13px 5px 1px;
        color: rgba(255, 255, 255, .7);
        font-size: .73rem;
        letter-spacing: .08em;
        text-transform: uppercase;
    }

    .creds-worksite-visual-caption strong {
        color: var(--worksite-lime);
        font-size: .7rem;
    }

    .creds-worksite-info {
        padding: 72px 0 80px;
        background: #f5f7f3;
    }

    .creds-worksite-info-heading {
        max-width: 660px;
        margin: 0 auto 34px;
        text-align: center;
    }

    .creds-worksite-info-heading span {
        color: var(--worksite-green);
        font-size: .76rem;
        font-weight: 800;
        letter-spacing: .13em;
        text-transform: uppercase;
    }

    .creds-worksite-info-heading h2 {
        margin: 9px 0 10px;
        color: var(--worksite-ink);
        font-size: clamp(1.8rem, 3vw, 2.6rem);
        font-weight: 800;
    }

    .creds-worksite-info-heading p {
        margin: 0;
        color: var(--worksite-muted);
        line-height: 1.7;
    }

    .creds-worksite-card {
        height: 100%;
        padding: 25px;
        border: 1px solid #e3e9e1;
        border-radius: var(--cx-r-sm);
        background: #fff;
        box-shadow: 0 12px 30px rgba(20, 59, 52, .045);
    }

    .creds-worksite-card-icon {
        display: grid;
        width: 45px;
        height: 45px;
        margin-bottom: 16px;
        place-items: center;
        border-radius: var(--cx-r-sm);
        background: #edf4e5;
        color: var(--worksite-green);
        font-size: 1.3rem;
    }

    .creds-worksite-card h3 {
        margin-bottom: 8px;
        color: var(--worksite-ink);
        font-size: 1.05rem;
        font-weight: 800;
    }

    .creds-worksite-card p {
        margin: 0;
        color: var(--worksite-muted);
        font-size: .93rem;
        line-height: 1.65;
    }

    @keyframes creds-worksite-pulse {
        0% { box-shadow: 0 0 0 0 rgba(242, 184, 68, .35); }
        70% { box-shadow: 0 0 0 8px rgba(242, 184, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(242, 184, 68, 0); }
    }

    @media (max-width: 991.98px) {
        .creds-worksite-hero {
            padding-bottom: 55px;
        }

        .creds-worksite-breadcrumb {
            margin-bottom: 35px;
        }

        .creds-worksite-visual {
            margin: 28px auto 0;
            transform: none;
        }
    }

    @media (max-width: 575.98px) {
        .creds-worksite-hero {
            padding-top: 24px;
        }

        .creds-worksite-title {
            font-size: 2.65rem;
        }

        .creds-worksite-button {
            width: 100%;
        }

        .creds-worksite-visual-caption {
            align-items: flex-start;
            flex-direction: column;
            gap: 4px;
        }

        .creds-worksite-info {
            padding: 52px 0;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .creds-worksite-status span {
            animation: none;
        }
    }
</style>

<main class="creds-worksite">
    <section class="creds-worksite-hero">
        <div class="creds-worksite-caution" aria-hidden="true"></div>
        <div class="container">
            <nav aria-label="{{ __('Fil d’Ariane') }}" class="creds-worksite-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
                <span aria-hidden="true"> / </span>
                <span>{{ $page['category'] }}</span>
                <span aria-hidden="true"> / </span>
                <span aria-current="page">{{ $page['title'] }}</span>
            </nav>

            <div class="row align-items-center g-4 g-xl-5">
                <div class="col-lg-6">
                    <div class="creds-worksite-copy">
                        <div class="creds-worksite-status">
                            <span aria-hidden="true"></span>
                            {{ __('Chantier numérique en cours') }}
                        </div>

                        <p class="creds-worksite-kicker">{{ __('CREDS') }} <span aria-hidden="true">/</span> {{ $page['category'] }}</p>
                        <h1 class="creds-worksite-title">
                            {{ $page['title'] }}
                            <span>{{ __('prend forme.') }}</span>
                        </h1>
                        <p class="creds-worksite-intro">
                            {{ __('Nous préparons cette rubrique pour vous présenter les activités, les ressources et les projets du CREDS. Revenez bientôt découvrir son contenu.') }}
                        </p>

                        <div class="creds-worksite-steps" aria-label="{{ __('Étapes de réalisation') }}">
                            <span class="creds-worksite-step is-complete"><i class="ri-check-line" aria-hidden="true"></i> {{ __('Conception') }}</span>
                            <span class="creds-worksite-step is-current" aria-current="step"><i class="ri-tools-line" aria-hidden="true"></i> {{ __('Mise en place') }}</span>
                            <span class="creds-worksite-step"><i class="ri-flag-line" aria-hidden="true"></i> {{ __('Publication') }}</span>
                        </div>

                        <div class="creds-worksite-buttons">
                            <a class="creds-worksite-button" href="{{ route('home') }}">
                                {{ __('Retour à l’accueil') }}
                                <i class="ri-arrow-right-line" aria-hidden="true"></i>
                            </a>
                            <a class="creds-worksite-button is-secondary" href="{{ route('contact') }}">
                                {{ __('Nous contacter') }}
                            </a>
                        </div>

                        <div class="creds-worksite-brand">
                            <img src="{{ asset('creds.png') }}" alt="{{ __('Logo du CREDS') }}">
                            <div>
                                <strong>{{ __('CREDS') }}</strong>
                                {{ __('Recherche · Formation · Expertise') }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="creds-worksite-visual">
                        <img
                            src="{{ asset('assets/images/construction-site.svg') }}"
                            alt="{{ __('Illustration d’un bâtiment en construction, d’une grue et de barrières de chantier') }}"
                            width="900"
                            height="640"
                        >
                        <div class="creds-worksite-visual-caption">
                            <span>{{ __('Votre espace CREDS') }}</span>
                            <strong>{{ __('En préparation') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="creds-worksite-info">
        <div class="container">
            <div class="creds-worksite-info-heading">
                <span>{{ __('Le projet avance') }}</span>
                <h2>{{ __('Un espace utile se prépare') }}</h2>
                <p>{{ __('Cette page accueillera bientôt les informations et les ressources liées à « :title ».', ['title' => $page['title']]) }}</p>
            </div>

            <div class="row g-3 g-lg-4">
                <div class="col-md-4">
                    <article class="creds-worksite-card">
                        <div class="creds-worksite-card-icon"><i class="ri-draft-line" aria-hidden="true"></i></div>
                        <h3>{{ __('Contenus en préparation') }}</h3>
                        <p>{{ __('Les informations de cette rubrique sont en cours de structuration.') }}</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="creds-worksite-card">
                        <div class="creds-worksite-card-icon"><i class="ri-seedling-line" aria-hidden="true"></i></div>
                        <h3>{{ __('Recherche en action') }}</h3>
                        <p>{{ __('Le CREDS poursuit ses activités de recherche, de formation et d’expertise.') }}</p>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="creds-worksite-card">
                        <div class="creds-worksite-card-icon"><i class="ri-chat-3-line" aria-hidden="true"></i></div>
                        <h3>{{ __('Une question ?') }}</h3>
                        <p><a href="{{ route('contact') }}">{{ __('Contactez l’équipe du CREDS') }}</a> {{ __('pour toute demande d’information.') }}</p>
                    </article>
                </div>
            </div>
        </div>
    </section>
</main>
