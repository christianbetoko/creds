{{--
    Gabarit commun des pages d'erreur.
    Volontairement autonome : aucune requête en base, pas de Livewire ni de header dynamique,
    pour rester affichable même quand la base de données ou l'application est en panne (500, 503).
    Variables : $code, $icon, $eyebrow, $heading, $message, $tone (green|amber|red), $search (bool), $retry (bool).
--}}
@php
    $tone = $tone ?? 'green';
    $safe = fn (string $name, string $fallback = '/') => \Illuminate\Support\Facades\Route::has($name) ? route($name) : url($fallback);
    $home = $safe('home');
    $query = trim(preg_replace('/[^\pL\pN]+/u', ' ', (string) request()->path()));
    $links = [
        ['label' => __('Présentation'), 'url' => $safe('presentation', '/presentation'), 'icon' => 'ri-building-4-line'],
        ['label' => __('Programmes scientifiques'), 'url' => $safe('navigation.programmes', '/programmes'), 'icon' => 'ri-microscope-line'],
        ['label' => __('Chercheurs'), 'url' => $safe('navigation.chercheurs', '/chercheurs'), 'icon' => 'ri-team-line'],
        ['label' => __('Actualités'), 'url' => $safe('navigation.actualites', '/actualites'), 'icon' => 'ri-newspaper-line'],
        ['label' => __('Publications'), 'url' => $safe('navigation.articles', '/articles'), 'icon' => 'ri-book-open-line'],
        ['label' => __('Plan du site'), 'url' => $safe('plan-du-site', '/plan-du-site'), 'icon' => 'ri-road-map-line'],
    ];
@endphp
<!DOCTYPE html>
<!-- Conçu et développé par Christian Betoko — https://www.christianbetoko.dev -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} · {{ $heading }} - CREDS</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('creds.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bitter:wght@500;700;800&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('assets/css/vendor/remixicon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/creds.css') }}">
    <style>
        :root{--blue:var(--cx-blue);--blue-2:var(--cx-blue-2);--green:var(--cx-green);--green-soft:var(--cx-tint-green);--text:var(--cx-text);--title:var(--cx-title);--accent:var(--cx-green);--accent-soft:rgba(21,166,86,.12)}
        .tone-amber{--accent:#e09a00;--accent-soft:rgba(245,179,1,.16)}
        .tone-red{--accent:var(--cx-danger);--accent-soft:rgba(214,69,69,.12)}
        *{box-sizing:border-box}
        html,body{margin:0;min-height:100%}
        body{font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--text);background:var(--cx-bg);min-height:100vh;display:flex;flex-direction:column;overflow-x:hidden}
        a{color:inherit;text-decoration:none}
        .er-bg{position:fixed;inset:0;z-index:-1;overflow:hidden;background:radial-gradient(110% 90% at 0% 0%,#e8f3ea 0%,var(--cx-bg) 50%,#efebe1 100%)}
        .er-bg span{position:absolute;border-radius:50%;filter:blur(60px);opacity:.55;animation:er-float 14s ease-in-out infinite}
        .er-bg span:nth-child(1){width:420px;height:420px;background:#bfe8d1;top:-120px;right:-80px}
        .er-bg span:nth-child(2){width:360px;height:360px;background:#cfe0ee;bottom:-140px;left:-100px;animation-delay:-5s}
        .er-bg span:nth-child(3){width:220px;height:220px;background:var(--accent-soft);top:40%;left:46%;animation-delay:-9s}
        @keyframes er-float{50%{transform:translate(30px,-25px) scale(1.06)}}
        .er-top{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:22px clamp(18px,4vw,56px)}
        .er-logo{display:inline-flex;align-items:center;gap:12px;padding:8px 14px 8px 8px;background:#fff;border-radius:var(--cx-r-md);box-shadow:0 10px 30px -18px rgba(0,58,101,.45)}
        .er-logo img{width:44px;height:44px;object-fit:contain}
        .er-logo b{display:block;font-family:Bitter,Georgia,serif;font-size:18px;color:var(--blue);line-height:1}
        .er-logo small{display:block;font-size:12px;color:var(--text);margin-top:3px}
        .er-top-link{display:inline-flex;align-items:center;gap:6px;font-weight:600;font-size:14px;color:var(--blue);padding:10px 16px;border-radius:var(--cx-r-pill);background:rgba(255,255,255,.7);border:1px solid var(--cx-border);transition:.2s}
        .er-top-link:hover{background:var(--blue);color:#fff}
        .er-main{flex:1;display:flex;align-items:center;padding:20px clamp(18px,4vw,56px) 40px}
        .er-wrap{width:100%;max-width:1180px;margin:0 auto;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:56px;align-items:center}
        .er-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:7px 16px;border-radius:var(--cx-r-pill);background:#fff;border:1px solid var(--cx-border);color:var(--accent);font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
        .er-title{font-family:Bitter,Georgia,serif;font-size:clamp(32px,4.2vw,54px);line-height:1.08;color:var(--title);margin:20px 0 16px;letter-spacing:-.01em}
        .er-text{font-size:18px;line-height:1.7;margin:0 0 30px;max-width:540px}
        .er-actions{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:30px}
        .er-btn{display:inline-flex;align-items:center;gap:10px;height:52px;padding:0 24px;border-radius:var(--cx-r-pill);font-weight:600;font-size:15px;border:0;cursor:pointer;font-family:inherit;transition:transform .2s,box-shadow .2s,background .2s}
        .er-btn--primary{background:var(--green);color:#fff;box-shadow:0 14px 30px -14px rgba(21,166,86,.8)}
        .er-btn--primary:hover{transform:translateY(-2px);background:var(--cx-green-hover)}
        .er-btn--ghost{background:#fff;color:var(--blue);border:1px solid var(--cx-border)}
        .er-btn--ghost:hover{background:var(--blue);color:#fff;border-color:var(--blue)}
        .er-search{display:flex;max-width:520px;background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-pill);padding:6px;margin-bottom:30px;box-shadow:0 12px 30px -22px rgba(0,58,101,.5)}
        .er-search i{align-self:center;margin:0 4px 0 14px;font-size:18px;color:#8a9aa6}
        .er-search input{flex:1;min-width:0;border:0;outline:0;font:inherit;font-size:15px;padding:0 10px;background:transparent;color:var(--title)}
        .er-search button{height:44px;padding:0 20px;border-radius:var(--cx-r-pill);border:0;background:var(--blue);color:#fff;font:inherit;font-weight:600;cursor:pointer}
        .er-search button:hover{background:var(--blue-2)}
        .er-links-title{font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--title);margin:0 0 12px}
        .er-links{display:flex;flex-wrap:wrap;gap:8px;list-style:none;margin:0;padding:0}
        .er-links a{display:inline-flex;align-items:center;gap:7px;padding:8px 14px;border-radius:var(--cx-r-pill);background:rgba(255,255,255,.75);border:1px solid var(--cx-border);font-size:14px;font-weight:500;color:var(--title);transition:.2s}
        .er-links a i{color:var(--green)}
        .er-links a:hover{border-color:var(--green);color:var(--green)}
        .er-visual{position:relative;display:grid;place-items:center;aspect-ratio:1/1;max-width:500px;width:100%;margin-left:auto}
        .er-ring{position:absolute;inset:0;border-radius:50%;border:1.5px dashed rgba(0,58,101,.16);animation:er-spin 60s linear infinite}
        .er-ring--2{inset:12%;border-style:solid;border-color:rgba(21,166,86,.18);animation-duration:40s;animation-direction:reverse}
        .er-ring--2::before,.er-ring::before{content:"";position:absolute;top:-6px;left:50%;width:12px;height:12px;border-radius:50%;background:var(--green);box-shadow:0 0 0 6px rgba(21,166,86,.15)}
        .er-ring::before{background:var(--blue);box-shadow:0 0 0 6px rgba(0,58,101,.12)}
        @keyframes er-spin{to{transform:rotate(360deg)}}
        .er-disc{position:relative;width:70%;aspect-ratio:1/1;border-radius:50%;background:linear-gradient(150deg,var(--blue) 0%,var(--blue-2) 100%);display:grid;place-items:center;box-shadow:0 40px 80px -40px rgba(0,58,101,.8),inset 0 0 0 10px rgba(255,255,255,.06);overflow:hidden}
        .er-disc::after{content:"";position:absolute;inset:0;background:url("{{ asset('creds.png') }}") center/62% no-repeat;opacity:.07;filter:brightness(0) invert(1)}
        .er-code{position:relative;z-index:1;font-family:Bitter,Georgia,serif;font-weight:800;font-size:clamp(78px,10vw,138px);line-height:1;color:#fff;letter-spacing:-.03em;text-shadow:0 10px 30px rgba(0,0,0,.25)}
        .er-code em{font-style:normal;color:var(--cx-green-light)}
        .er-badge{position:absolute;z-index:2;display:grid;place-items:center;width:84px;height:84px;border-radius:var(--cx-r-lg);background:#fff;color:var(--accent);font-size:38px;box-shadow:0 20px 40px -20px rgba(0,58,101,.55);right:6%;bottom:12%;animation:er-bob 5s ease-in-out infinite}
        .er-badge::after{content:"";position:absolute;inset:-6px;border-radius:var(--cx-r-lg);border:2px solid var(--accent-soft)}
        @keyframes er-bob{50%{transform:translateY(-10px) rotate(-4deg)}}
        .er-leaf{position:absolute;left:4%;top:16%;width:62px;height:62px;border-radius:0 60% 0 60%;background:linear-gradient(135deg,#2fc073,var(--cx-green));box-shadow:0 16px 30px -16px rgba(21,166,86,.8);animation:er-bob 6s ease-in-out infinite reverse}
        .er-foot{padding:18px clamp(18px,4vw,56px) 26px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:10px;font-size:13px;color:#7a8a96}
        .er-foot a{color:var(--blue);font-weight:600}
        .er-in{animation:er-in .7s cubic-bezier(.2,.7,.2,1) both}
        .er-in:nth-child(2){animation-delay:.08s}.er-in:nth-child(3){animation-delay:.16s}.er-in:nth-child(4){animation-delay:.24s}.er-in:nth-child(5){animation-delay:.32s}.er-in:nth-child(6){animation-delay:.4s}
        @keyframes er-in{from{opacity:0;transform:translateY(18px)}}
        @media (max-width:991px){.er-wrap{grid-template-columns:minmax(0,1fr);gap:10px}.er-visual{order:-1;max-width:300px;margin:0 auto}.er-content{min-width:0;text-align:center}.er-text,.er-search{margin-left:auto;margin-right:auto}.er-actions,.er-links{justify-content:center}.er-badge{width:64px;height:64px;font-size:28px;border-radius:var(--cx-r-md)}.er-leaf{width:44px;height:44px}}
        @media (max-width:575px){.er-top-link span{display:none}.er-logo small{display:none}.er-btn{flex:1 1 100%;justify-content:center}.er-text{font-size:16px}.er-foot{justify-content:center;text-align:center}}
        @media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important}}
    </style>
</head>
<body class="tone-{{ $tone }}">
    <div class="er-bg" aria-hidden="true"><span></span><span></span><span></span></div>

    <header class="er-top">
        <a class="er-logo" href="{{ $home }}" aria-label="{{ __('Accueil') }} - CREDS">
            <img src="{{ asset('creds.png') }}" alt="">
            <span><b>CREDS</b><small>{{ __('Université de Kinshasa') }}</small></span>
        </a>
        <a class="er-top-link" href="{{ $safe('contact', '/contact') }}"><i class="ri-mail-line" aria-hidden="true"></i><span>{{ __('Contact') }}</span></a>
    </header>

    <main class="er-main">
        <div class="er-wrap">
            <div class="er-content">
                <span class="er-eyebrow er-in"><i class="{{ $icon }}" aria-hidden="true"></i>{{ __('Erreur') }} {{ $code }} · {{ $eyebrow }}</span>
                <h1 class="er-title er-in">{{ $heading }}</h1>
                <p class="er-text er-in">{{ $message }}</p>

                <div class="er-actions er-in">
                    @if (! empty($retry))
                        <button type="button" class="er-btn er-btn--primary" onclick="location.reload()"><i class="ri-refresh-line" aria-hidden="true"></i>{{ __('Réessayer') }}</button>
                        <a class="er-btn er-btn--ghost" href="{{ $home }}"><i class="ri-home-5-line" aria-hidden="true"></i>{{ __('Retour à l’accueil') }}</a>
                    @else
                        <a class="er-btn er-btn--primary" href="{{ $home }}"><i class="ri-home-5-line" aria-hidden="true"></i>{{ __('Retour à l’accueil') }}</a>
                        <button type="button" class="er-btn er-btn--ghost" onclick="history.length > 1 ? history.back() : location.assign('{{ $home }}')"><i class="ri-arrow-left-line" aria-hidden="true"></i>{{ __('Page précédente') }}</button>
                    @endif
                </div>

                @if (! empty($search) && \Illuminate\Support\Facades\Route::has('search'))
                    <form class="er-search er-in" action="{{ route('search') }}" method="GET" role="search">
                        <i class="ri-search-line" aria-hidden="true"></i>
                        <input type="search" name="q" value="{{ \Illuminate\Support\Str::limit($query, 60, '') }}" placeholder="{{ __('Rechercher sur le site…') }}" aria-label="{{ __('Rechercher sur le site') }}" minlength="2" maxlength="100" required>
                        <button type="submit">{{ __('Rechercher') }}</button>
                    </form>
                @endif

                @if (empty($retry))
                    <div class="er-in">
                        <p class="er-links-title">{{ __('Pages utiles') }}</p>
                        <ul class="er-links">
                            @foreach ($links as $link)
                                <li><a href="{{ $link['url'] }}"><i class="{{ $link['icon'] }}" aria-hidden="true"></i>{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="er-visual" aria-hidden="true">
                <span class="er-ring"></span>
                <span class="er-ring er-ring--2"></span>
                <span class="er-leaf"></span>
                <div class="er-disc">
                    <span class="er-code">{{ substr((string) $code, 0, 1) }}<em>{{ substr((string) $code, 1, 1) }}</em>{{ substr((string) $code, 2) }}</span>
                </div>
                <span class="er-badge"><i class="{{ $icon }}"></i></span>
            </div>
        </div>
    </main>

    <footer class="er-foot">
        <span>© {{ date('Y') }} CREDS · {{ __('Université de Kinshasa') }}</span>
        <span>{{ __('Besoin d’aide ?') }} <a href="{{ $safe('contact', '/contact') }}">{{ __('Contactez-nous') }}</a></span>
    </footer>
</body>
</html>
