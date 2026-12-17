<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .fq-item{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-sm);margin-bottom:14px;overflow:hidden}
        .fq-q{width:100%;text-align:left;background:none;border:0;padding:20px 24px;font-weight:600;font-size:18px;color:var(--rs-title-primary);display:flex;justify-content:space-between;gap:16px;cursor:pointer}
        .fq-q i{transition:transform .2s;color:var(--rs-theme-blue)}
        .fq-q.open i{transform:rotate(180deg)}
        .fq-a{padding:0 24px 22px}
        .fq-bar{display:flex;gap:12px;justify-content:center;margin:30px 0 16px}
        .fq-bar input{border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-pill);padding:11px 20px;background:#fff;width:100%;max-width:460px}
        .fq-filter{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:30px}
        .fq-filter button{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);cursor:pointer}
        .fq-filter button.active,.fq-filter button:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
    </style>

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            <div class="fq-bar">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}">
            </div>

            @if ($categories->isNotEmpty())
                <div class="fq-filter">
                    <button type="button" wire:click="$set('category','')" @class(['active' => $category === ''])>{{ $c['filter_all'] }}</button>
                    @foreach ($categories as $cat)
                        <button type="button" wire:click="$set('category', '{{ $cat->id }}')" wire:key="c-{{ $cat->id }}" @class(['active' => $category === (string) $cat->id])>{{ $cat->name }}</button>
                    @endforeach
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-xl-9" x-data="{ open: null }">
                    @forelse ($faqs as $faq)
                        <div class="fq-item" wire:key="f-{{ $faq->id }}">
                            <button type="button" class="fq-q" :class="{ open: open === {{ $faq->id }} }" @click="open = open === {{ $faq->id }} ? null : {{ $faq->id }}" :aria-expanded="open === {{ $faq->id }}">
                                <span>{{ $faq->question }}</span><i class="ri-arrow-down-s-line"></i>
                            </button>
                            <div class="fq-a" x-show="open === {{ $faq->id }}" x-cloak x-transition>{!! nl2br(e($faq->answer)) !!}</div>
                        </div>
                    @empty
                        <div class="cp-empty text-center">{{ $c['empty_text'] }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('contact') }}">{{ $c['cta_button'] }}</a>
            </div>
        </div>
    </section>
</main>
