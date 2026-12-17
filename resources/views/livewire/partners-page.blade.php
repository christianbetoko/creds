<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .cp-partner { background:#fff; border:1px solid var(--rs-border-primary); border-radius:var(--cx-r-md); padding:28px 24px; height:100%; text-align:center; transition:.25s; display:flex; flex-direction:column; align-items:center; }
        .cp-partner:hover { transform:translateY(-6px); box-shadow:0 18px 40px rgba(14,56,120,.12); border-color:var(--rs-theme-blue); }
        .cp-partner-logo { width:120px; height:120px; border-radius:50%; background:var(--rs-theme-light-cyan); display:flex; align-items:center; justify-content:center; overflow:hidden; margin-bottom:16px; padding:14px; }
        .cp-partner-logo img { max-width:100%; max-height:100%; object-fit:contain; }
        .cp-partner-logo span { font-family:var(--rs-ff-title); font-weight:700; font-size:28px; color:var(--rs-theme-blue); }
        .cp-partner h3 { font-size:20px; margin:0 0 4px; font-family:var(--rs-ff-title); }
        .cp-partner .country { font-size:14px; color:var(--rs-text-secondary); margin-bottom:10px; }
        .cp-partner p { font-size:15px; }
        .cp-tag { display:inline-block; background:var(--rs-theme-light-cyan); color:var(--rs-theme-blue); border-radius:var(--cx-r-pill); padding:5px 14px; font-size:13px; font-weight:600; margin-bottom:12px; }
        .cp-partner a.site { margin-top:auto; font-weight:600; color:var(--rs-theme-blue); }
        .cp-catnav { display:flex; flex-wrap:wrap; gap:10px; justify-content:center; }
        .cp-catnav a { border:2px solid var(--rs-theme-blue); color:var(--rs-theme-blue); border-radius:var(--cx-r-pill); padding:9px 20px; font-weight:600; transition:.25s; }
        .cp-catnav a:hover, .cp-catnav a.active { background:var(--rs-theme-blue); color:#fff; }
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title mb-3">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    @if (filled($category?->description))
                        <p>{{ $category->description }}</p>
                    @endif
                </div>
            </div>

            @if ($types->isNotEmpty())
                <div class="text-center mt-4">
                    <strong class="d-block mb-2">{{ $c['types_title'] }}</strong>
                    <div class="d-flex flex-wrap gap-2 justify-content-center">
                        @foreach ($types as $type)
                            <span class="cp-chip" title="{{ $type->description }}">{{ $type->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <section class="cp-soft section-space">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="cp-title">{{ $c['list_title'] }}</h2>
            </div>

            @if ($partners->isEmpty())
                <p class="text-center cp-empty">{{ $c['empty_text'] }}</p>
            @else
                <div class="row g-4 justify-content-center">
                    @foreach ($partners as $partner)
                        <div class="col-sm-6 col-lg-4">
                            <article class="cp-partner">
                                <div class="cp-partner-logo">
                                    @if ($partner->logoUrl())
                                        <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" loading="lazy">
                                    @else
                                        <span>{{ $partner->initials() }}</span>
                                    @endif
                                </div>
                                <h3>{{ $partner->name }}@if ($partner->acronym) ({{ $partner->acronym }})@endif</h3>
                                @if ($partner->country)<div class="country"><i class="ri-map-pin-line"></i> {{ $partner->country }}</div>@endif
                                @if ($partner->partnership_type)
                                    <span class="cp-tag">{{ $types->firstWhere('slug', $partner->partnership_type)?->name ?? $partner->partnership_type }}</span>
                                @endif
                                @if ($partner->description)<p>{{ $partner->description }}</p>@endif
                                @if ($partner->website)
                                    <a class="site" href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer">{{ $c['website_label'] }} <i class="ri-external-link-line"></i></a>
                                @endif
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-space">
        <div class="container">
            <h3 class="cp-title text-center mb-4" style="font-size:24px">{{ $c['others_title'] }}</h3>
            <nav class="cp-catnav">
                @foreach ($categories as $cat)
                    @if (Route::has($cat->slug))
                        <a href="{{ route($cat->slug) }}" class="{{ $cat->slug === $slug ? 'active' : '' }}">{{ $cat->name }}</a>
                    @endif
                @endforeach
            </nav>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-8">
                        <h2 class="cp-title mb-2">{{ $c['cta_title'] }}</h2>
                        <p class="mb-0">{{ $c['cta_text'] }}</p>
                    </div>
                    <div class="col-lg-4 d-flex justify-content-lg-end">
                        <a class="cp-btn cp-btn-primary" href="#formulaire">{{ $c['cta_button'] }} <i class="ri-arrow-right-line"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section-space-bottom" id="formulaire">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <h2 class="cp-title text-center">{{ $c['form_title'] }}</h2>
                    <p class="text-center">{{ $c['form_text'] }}</p>
                    <div style="background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px">
                        <livewire:collaboration-form kind="partnership" :page="$slug" :key="'collab-partner-'.$slug" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
