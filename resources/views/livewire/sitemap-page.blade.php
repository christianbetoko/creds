@php
    $c = [
        'title' => __('Plan du site'),
        'subtitle' => __('Toutes les pages du site du CREDS, organisées comme le menu principal.'),
        'breadcrumb_label' => __('Plan du site'),
    ];
    $icons = ['ri-building-4-line', 'ri-flask-line', 'ri-earth-line', 'ri-book-open-line', 'ri-compass-3-line'];
    $count = collect($sections['menu'])->sum(fn ($s) => collect($s['groups'])->sum(fn ($g) => count($g['links'])));
@endphp
<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .sm-top{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px;margin-bottom:34px}
        .sm-search{position:relative;flex:1 1 340px;max-width:480px}
        .sm-search i{position:absolute;left:18px;top:50%;transform:translateY(-50%);color:var(--rs-text-secondary);font-size:18px}
        .sm-search input{width:100%;height:54px;border:1px solid var(--cx-border);border-radius:var(--cx-r-pill);background:#fff;padding:0 20px 0 48px;font-size:16px;transition:.2s}
        .sm-search input:focus{outline:0;border-color:var(--rs-theme-green-two);box-shadow:0 0 0 4px rgba(21,166,86,.12)}
        .sm-direct{display:flex;flex-wrap:wrap;gap:10px}
        .sm-chip{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:var(--cx-r-pill);background:#fff;border:1px solid var(--cx-border);color:var(--rs-theme-blue);font-weight:600;font-size:15px;transition:.2s}
        .sm-chip i{color:var(--rs-theme-green-two)}
        .sm-chip:hover{background:var(--rs-theme-blue);border-color:var(--rs-theme-blue);color:#fff}
        .sm-chip:hover i{color:#fff}
        .sm-section{background:#fff;border:1px solid var(--cx-border);border-radius:var(--cx-r-md);padding:30px 32px;margin-bottom:24px}
        .sm-head{display:flex;align-items:center;gap:16px;margin-bottom:24px;padding-bottom:18px;border-bottom:1px solid var(--cx-border)}
        .sm-head .sm-ico{flex:0 0 52px;height:52px;border-radius:var(--cx-r-sm);display:grid;place-items:center;background:linear-gradient(135deg,var(--rs-theme-blue),var(--cx-blue-2));color:#fff;font-size:24px}
        .sm-head h2{margin:0;font-size:24px;color:var(--rs-theme-blue)}
        .sm-head span{display:block;font-size:13px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--rs-theme-green-two)}
        .sm-groups{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:26px 30px}
        .sm-group h3{font-size:14px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--rs-title-primary);margin:0 0 10px}
        .sm-group ul{list-style:none;margin:0;padding:0}
        .sm-group a{display:flex;align-items:center;gap:8px;padding:6px 0;color:var(--rs-text-primary);font-size:15px;transition:.2s}
        .sm-group a::before{content:"";flex:0 0 6px;height:6px;border-radius:50%;background:#c9d6df;transition:.2s}
        .sm-group a:hover{color:var(--rs-theme-green-two);transform:translateX(3px)}
        .sm-group a:hover::before{background:var(--rs-theme-green-two)}
        .sm-programs{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px}
        .sm-program{display:flex;align-items:center;gap:14px;padding:14px 16px;border-radius:var(--cx-r-sm);background:var(--cx-soft);color:var(--rs-title-primary);font-weight:600;font-size:15px;line-height:1.35;transition:.2s}
        .sm-program b{flex:0 0 38px;height:38px;border-radius:50%;display:grid;place-items:center;background:var(--rs-theme-green-two);color:#fff;font-size:15px}
        .sm-program:hover{background:var(--rs-theme-blue);color:#fff}
        .sm-empty{display:none;text-align:center;padding:40px;color:var(--rs-text-secondary)}
        .sm-hidden{display:none!important}
        @media (max-width:575px){.sm-section{padding:22px 20px}.sm-head h2{font-size:20px}}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="sm-top">
                <label class="sm-search">
                    <i class="ri-search-line" aria-hidden="true"></i>
                    <input type="search" id="smFilter" placeholder="{{ __('Rechercher une page…') }}" aria-label="{{ __('Rechercher une page…') }}" autocomplete="off">
                </label>
                <div class="sm-direct">
                    @foreach ($sections['direct'] as $link)
                        <a class="sm-chip" href="{{ $link['url'] }}"><i class="ri-arrow-right-up-line" aria-hidden="true"></i>{{ $link['label'] }}</a>
                    @endforeach
                </div>
            </div>

            @foreach ($sections['menu'] as $i => $section)
                <section class="sm-section" data-sm-section>
                    <div class="sm-head">
                        <div class="sm-ico"><i class="{{ $icons[$i] ?? 'ri-folder-line' }}" aria-hidden="true"></i></div>
                        <div>
                            <span>{{ sprintf('%02d', $i + 1) }}</span>
                            <h2>{{ $section['title'] }}</h2>
                        </div>
                    </div>
                    <div class="sm-groups">
                        @foreach ($section['groups'] as $group)
                            <div class="sm-group" data-sm-group>
                                <h3>{{ $group['title'] }}</h3>
                                <ul>
                                    @foreach ($group['links'] as $link)
                                        <li data-sm-item><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach

            @if ($programs->isNotEmpty())
                <section class="sm-section" data-sm-section>
                    <div class="sm-head">
                        <div class="sm-ico"><i class="ri-microscope-line" aria-hidden="true"></i></div>
                        <div>
                            <span>{{ sprintf('%02d', count($sections['menu']) + 1) }}</span>
                            <h2>{{ __('Programmes scientifiques') }}</h2>
                        </div>
                    </div>
                    <div class="sm-programs" data-sm-group>
                        @foreach ($programs as $program)
                            <a class="sm-program" data-sm-item href="{{ route('programs.show', $program->slug) }}"><b>{{ $program->number }}</b>{{ $program->title }}</a>
                        @endforeach
                    </div>
                </section>
            @endif

            <section class="sm-section" data-sm-section>
                <div class="sm-head">
                    <div class="sm-ico"><i class="ri-information-line" aria-hidden="true"></i></div>
                    <div>
                        <span>{{ sprintf('%02d', count($sections['menu']) + ($programs->isNotEmpty() ? 2 : 1)) }}</span>
                        <h2>{{ __('Informations pratiques') }}</h2>
                    </div>
                </div>
                <div class="sm-direct" data-sm-group>
                    @foreach ($others as $link)
                        <a class="sm-chip" data-sm-item href="{{ $link['url'] }}"><i class="{{ $link['icon'] }}" aria-hidden="true"></i>{{ $link['label'] }}</a>
                    @endforeach
                </div>
            </section>

            <p class="sm-empty" id="smEmpty">{{ __('Aucune page ne correspond à votre recherche.') }}</p>
            <p class="text-center mt-4" style="color:var(--rs-text-secondary);font-size:14px">{{ __(':count pages dans le menu principal.', ['count' => $count]) }}</p>
        </div>
    </section>

    <script>
        (function () {
            const input = document.getElementById('smFilter');
            if (!input) return;
            const norm = s => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
            input.addEventListener('input', function () {
                const q = norm(this.value.trim());
                let any = false;
                document.querySelectorAll('[data-sm-section]').forEach(section => {
                    let sectionHit = false;
                    section.querySelectorAll('[data-sm-group]').forEach(group => {
                        let groupHit = false;
                        group.querySelectorAll('[data-sm-item]').forEach(item => {
                            const hit = !q || norm(item.textContent).includes(q);
                            item.classList.toggle('sm-hidden', !hit);
                            groupHit = groupHit || hit;
                        });
                        group.classList.toggle('sm-hidden', !groupHit);
                        sectionHit = sectionHit || groupHit;
                    });
                    section.classList.toggle('sm-hidden', !sectionHit);
                    any = any || sectionHit;
                });
                document.getElementById('smEmpty').style.display = any ? 'none' : 'block';
            });
        })();
    </script>
</main>
