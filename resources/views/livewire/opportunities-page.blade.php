<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .op-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:24px;display:flex;flex-direction:column;gap:10px;height:100%;transition:transform .25s,box-shadow .25s}
        .op-card:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .op-card h3{font-size:20px;margin:0}
        .op-card h3 a{color:var(--rs-title-primary)}
        .op-meta{font-size:13px;color:var(--rs-text-secondary);display:flex;gap:12px;flex-wrap:wrap}
        .op-tag{background:rgba(7,40,100,.08);color:var(--rs-theme-blue);border-radius:var(--cx-r-pill);font-size:12px;font-weight:600;padding:3px 12px;align-self:flex-start}
        .op-status{border-radius:var(--cx-r-pill);font-size:12px;font-weight:700;padding:3px 12px;align-self:flex-start;background:#e6f6ec;color:#116a2e}
        .op-status.closed{background:#f1f1f1;color:#555}
        .op-bar{display:flex;justify-content:center;margin:30px 0 18px}
        .op-bar input{border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-pill);padding:11px 20px;background:#fff;min-width:260px;flex:1;max-width:420px}
        .op-nav{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:34px}
        .op-nav a{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);transition:.2s}
        .op-nav a.active,.op-nav a:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
        .op-card .cp-link{margin-top:auto;padding:6px 0 0;background:none;justify-content:flex-start}
        .op-card .cp-link:hover{background:none;color:var(--rs-theme-green-two)}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                    <div class="mt-20"><a class="cp-btn cp-btn-primary" href="#opportunites-liste">{{ __('Voir les opportunités') }}</a></div>
                </div>
            </div>

            <div class="op-bar mt-40"><input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}"></div>
            <div class="op-nav">
                @foreach ($siblings as $s)
                    <a href="{{ route('navigation.'.$s->page) }}" @class(['active' => $s->slug === $slug])><i class="{{ $s->icon }}"></i> {{ $s->name }}</a>
                @endforeach
            </div>

            <div id="opportunites-liste">
                <h3 class="cp-title" style="font-size:26px">{{ $c['open_title'] }}</h3>
                @if ($open->isEmpty())
                    <div class="cp-empty text-center">{{ $c['empty_text'] }}</div>
                @else
                    <div class="row g-4">
                        @foreach ($open as $o)
                            @include('livewire.partials.opportunity-card', ['o' => $o])
                        @endforeach
                    </div>
                @endif

                @if ($closed->isNotEmpty())
                    <h3 class="cp-title mt-50" style="font-size:26px">{{ $c['closed_title'] }}</h3>
                    <div class="row g-4">
                        @foreach ($closed as $o)
                            @include('livewire.partials.opportunity-card', ['o' => $o])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.newsletter') }}">{{ $c['cta_button'] }}</a>
            </div>
        </div>
    </section>
</main>
