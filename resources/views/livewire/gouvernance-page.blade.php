<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .cp-orgimg { background:#fff; border:1px solid var(--rs-border-primary); border-radius:var(--cx-r-md); padding:14px; box-shadow:0 14px 40px rgba(14,56,120,.08); }
        .cp-orgimg img { width:100%; height:auto; border-radius:var(--cx-r-sm); display:block; }
        .cp-orgimg a.zoom { display:block; cursor:zoom-in; }
        .cp-note { display:flex; gap:14px; background:#fff8e6; border:1px solid #f1d48a; border-radius:var(--cx-r-sm); padding:16px 20px; margin-top:22px; }
        .cp-note i { font-size:24px; color:#c98a00; }
        .cp-note strong { display:block; font-family:var(--rs-ff-title); }
        .cp-note p { margin:0; font-size:15px; }
        .cp-dir { background:#fff; border:1px solid var(--rs-border-primary); border-top:4px solid var(--rs-theme-blue); border-radius:var(--cx-r-md); padding:28px; height:100%; }
        .cp-dir h3 { font-size:22px; margin:14px 0 8px; font-family:var(--rs-ff-title); }
        .cp-dir p { margin:0; }
        .cp-organ { background:#fff; border-radius:var(--cx-r-md); padding:32px; height:100%; border:1px solid var(--rs-border-primary); }
        .cp-organ.is-1 { border-top:5px solid var(--rs-theme-blue); }
        .cp-organ.is-2 { border-top:5px solid var(--rs-theme-green-two); }
        .cp-organ h3 { font-size:26px; margin:0; font-family:var(--rs-ff-title); }
        .cp-organ .role { color:var(--rs-theme-blue); font-weight:600; margin:2px 0 14px; }
        .cp-unit { background:#fff; border:1px solid var(--rs-border-primary); border-radius:var(--cx-r-sm); overflow:hidden; height:100%; }
        .cp-unit summary { list-style:none; cursor:pointer; display:flex; gap:14px; align-items:center; padding:18px 20px; font-family:var(--rs-ff-title); font-weight:600; }
        .cp-unit summary::-webkit-details-marker { display:none; }
        .cp-unit summary .chev { margin-left:auto; transition:transform .2s; color:var(--rs-theme-blue); }
        .cp-unit[open] summary .chev { transform:rotate(180deg); }
        .cp-unit[open] { border-color:var(--rs-theme-blue); box-shadow:0 10px 30px rgba(14,56,120,.1); }
        .cp-unit .body { padding:0 20px 20px; }
        .cp-unit .body p { font-size:15px; }
        .cp-subtitle { font-family:var(--rs-ff-title); font-size:22px; margin:0 0 20px; display:flex; align-items:center; gap:12px; }
        .cp-subtitle::after { content:""; flex:1; height:1px; background:var(--rs-border-primary); }
    </style>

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
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cp-soft section-space">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['org_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['org_title'] }}</h2>
            </div>
            @if (filled($orgImage))
                <figure class="cp-orgimg mb-0">
                    <a class="zoom" href="{{ $orgImage }}" target="_blank" rel="noopener">
                        <img src="{{ $orgImage }}" alt="{{ $c['org_title'] }}" loading="lazy">
                    </a>
                    <figcaption class="text-center mt-3" style="font-size:14px">{{ $c['org_caption'] }}</figcaption>
                </figure>
                <div class="text-center mt-4">
                    <a class="cp-btn cp-btn-primary" href="{{ $orgImage }}" download>
                        <i class="ri-download-2-line"></i> {{ $c['download_label'] }}
                    </a>
                </div>
            @endif
            <div class="cp-note">
                <i class="ri-information-line"></i>
                <div>
                    <strong>{{ $c['org_note_title'] }}</strong>
                    <p>{{ $c['org_note'] }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['direction_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['direction_title'] }}</h2>
            </div>
            @php($dirIcons = ['ri-user-star-line', 'ri-user-settings-line', 'ri-file-list-3-line'])
            <div class="row g-4">
                @foreach ($c['direction'] as $item)
                    <div class="col-lg-4">
                        <div class="cp-dir">
                            <span class="cp-icon"><i class="{{ $dirIcons[$loop->index] ?? 'ri-user-line' }}"></i></span>
                            <h3>{{ $item['name'] ?? '' }}</h3>
                            <p>{{ $item['text'] ?? '' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="cp-soft section-space">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['organs_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['organs_title'] }}</h2>
                <p class="mx-auto" style="max-width:760px">{{ $c['organs_intro'] }}</p>
            </div>
            <div class="row g-4">
                @foreach ($c['organs'] as $organ)
                    <div class="col-lg-6">
                        <div class="cp-organ is-{{ $loop->iteration }}">
                            <h3>{{ $organ['name'] ?? '' }}</h3>
                            <div class="role">{{ $organ['role'] ?? '' }}</div>
                            <p>{{ $organ['text'] ?? '' }}</p>
                            <ul class="cp-list">
                                @foreach (preg_split('/\r\n|\r|\n/', (string) ($organ['items'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                            @if (\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($organ['name'] ?? ''), 'conseil'))
                                <a class="cp-btn cp-btn-outline mt-2" href="{{ route('conseil-scientifique') }}">{{ __('Mandat et membres du Conseil') }} <i class="ri-arrow-right-line"></i></a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <div class="text-center mb-5">
                <span class="cp-eyebrow">{{ $c['units_eyebrow'] }}</span>
                <h2 class="cp-title">{{ $c['units_title'] }}</h2>
                <p class="mx-auto" style="max-width:760px">{{ $c['units_intro'] }}</p>
            </div>

            @foreach ([['core_label', 'core_units', 'ri-building-2-line'], ['cross_label', 'cross_units', 'ri-links-line']] as [$labelKey, $listKey, $icon])
                <h3 class="cp-subtitle {{ $loop->first ? '' : 'mt-5' }}">{{ $c[$labelKey] }}</h3>
                <div class="row g-3">
                    @foreach ($c[$listKey] as $unit)
                        <div class="col-lg-6">
                            <details class="cp-unit">
                                <summary>
                                    <span class="cp-icon" style="margin:0"><i class="{{ $icon }}"></i></span>
                                    <span>{{ $unit['name'] ?? '' }}</span>
                                    <i class="ri-arrow-down-s-line chev"></i>
                                </summary>
                                <div class="body">
                                    <p>{{ $unit['text'] ?? '' }}</p>
                                    <ul class="cp-list">
                                        @foreach (preg_split('/\r\n|\r|\n/', (string) ($unit['items'] ?? ''), -1, PREG_SPLIT_NO_EMPTY) as $line)
                                            <li>{{ $line }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </details>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </section>

    <section class="cp-band section-space">
        <div class="container position-relative text-center" style="z-index:1">
            <span class="cp-eyebrow" style="color:var(--cx-green-light)">{{ $c['programmes_eyebrow'] }}</span>
            <h2 class="cp-title">{{ $c['programmes_title'] }}</h2>
            <p class="mx-auto" style="max-width:780px">{{ $c['programmes_text'] }}</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.programmes') }}">{{ $c['programmes_button'] }} <i class="ri-arrow-right-line"></i></a>
                <a class="cp-btn cp-btn-outline" href="{{ route('equipe') }}">{{ $c['members_button'] }} <i class="ri-team-line"></i></a>
            </div>
        </div>
    </section>
</main>
