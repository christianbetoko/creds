<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .ev-card{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);overflow:hidden;display:flex;flex-direction:column;height:100%;transition:transform .25s,box-shadow .25s}
        .ev-card:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(7,40,100,.12)}
        .ev-media{position:relative;aspect-ratio:16/9;background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));display:flex;align-items:center;justify-content:center;color:#fff;font-size:54px;overflow:hidden}
        .ev-media img{width:100%;height:100%;object-fit:cover}
        .ev-date{position:absolute;top:14px;left:14px;background:#fff;border-radius:var(--cx-r-sm);text-align:center;padding:6px 12px;line-height:1.1;box-shadow:0 6px 16px rgba(0,0,0,.18)}
        .ev-date strong{display:block;font-size:24px;color:var(--rs-theme-blue);font-family:var(--rs-ff-title)}
        .ev-date span{font-size:12px;text-transform:uppercase;letter-spacing:.06em;color:#333}
        .ev-body{padding:22px;display:flex;flex-direction:column;gap:10px;flex:1}
        .ev-type{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--rs-theme-green-two)}
        .ev-body h3{font-size:20px;margin:0}
        .ev-body h3 a{color:var(--rs-title-primary)}
        .ev-meta{font-size:14px;color:var(--rs-text-secondary);display:flex;flex-direction:column;gap:4px}
        .ev-meta i{color:var(--rs-theme-blue);margin-right:6px}
        .ev-actions{margin-top:auto;display:flex;gap:10px;flex-wrap:wrap;padding-top:8px}
        .ev-filter{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:34px}
        .ev-filter button{border:1px solid var(--rs-border-primary);background:#fff;border-radius:var(--cx-r-pill);padding:8px 18px;font-size:14px;color:var(--rs-title-primary);cursor:pointer;transition:.2s}
        .ev-filter button.active,.ev-filter button:hover{background:var(--rs-theme-blue);color:#fff;border-color:var(--rs-theme-blue)}
        .ev-hero{background:linear-gradient(135deg,#0b2a6b,var(--rs-theme-blue));border-radius:var(--cx-r-md);color:#fff;padding:38px;display:grid;grid-template-columns:auto 1fr auto;gap:30px;align-items:center}
        .ev-hero *{color:#fff}
        .ev-hero .big{text-align:center;background:rgba(255,255,255,.12);border-radius:var(--cx-r-md);padding:16px 26px}
        .ev-hero .big strong{display:block;font-size:52px;line-height:1;font-family:var(--rs-ff-title)}
        .ev-hero h3{margin:6px 0 8px;font-size:26px}
        @media(max-width:767px){.ev-hero{grid-template-columns:1fr;text-align:center}}
        .ev-cal{background:#fff;border:1px solid var(--rs-border-primary);border-radius:var(--cx-r-md);padding:22px}
        .ev-cal-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .ev-cal-head h4{margin:0;text-transform:capitalize}
        .ev-cal-head button{border:1px solid var(--rs-border-primary);background:#fff;width:38px;height:38px;border-radius:50%;cursor:pointer}
        .ev-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:6px}
        .ev-dow{text-align:center;font-size:12px;font-weight:600;color:var(--rs-text-secondary);text-transform:uppercase;padding:4px 0}
        .ev-day{min-height:70px;border-radius:var(--cx-r-sm);background:#f5f8ff;padding:6px;font-size:13px;position:relative}
        .ev-day.empty{background:transparent}
        .ev-day.today{outline:2px solid var(--rs-theme-green-two)}
        .ev-day.has{background:var(--rs-theme-blue);color:#fff}
        .ev-day.has a{display:block;color:#fff;font-size:12px;line-height:1.25;margin-top:3px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        @media(max-width:767px){.ev-day{min-height:46px;font-size:12px}.ev-day.has a{display:none}.ev-day.has{font-weight:700}}
        .ev-past .ev-card{opacity:.9}
    </style>

    {{-- Introduction --}}
    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            @if ($next)
                <div class="ev-hero mt-40" wire:key="next-{{ $next->id }}">
                    <div class="big">
                        <strong>{{ $next->starts_at->format('d') }}</strong>
                        <span>{{ $next->starts_at->translatedFormat('F Y') }}</span>
                    </div>
                    <div>
                        <span style="text-transform:uppercase;letter-spacing:.08em;font-size:13px;opacity:.85">{{ $c['next_label'] }}</span>
                        <h3>{{ $next->title }}</h3>
                        <div class="ev-meta" style="color:#fff">
                            <span><i class="ri-time-line"></i>{{ $next->dateRangeLabel() }}@if ($next->timeLabel()) · {{ $next->timeLabel() }}@endif</span>
                            <span><i class="ri-map-pin-line"></i>{{ $next->is_online ? __('En ligne') : ($next->location ?: __('Lieu à préciser')) }}</span>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <a class="cp-btn cp-btn-primary" href="{{ route('events.show', $next->slug) }}">{{ $c['details_label'] }}</a>
                        @if ($next->registrationOpen())
                            <a class="cp-btn" style="border:2px solid #fff;color:#fff" href="{{ route('events.show', $next->slug) }}#inscription">{{ $c['register_label'] }}</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Liste à venir --}}
    <section class="section-space-bottom">
        <div class="container">
            <h2 class="cp-title text-center mb-30">{{ $c['upcoming_title'] }}</h2>

            @if ($types->count() > 1)
                <div class="ev-filter">
                    <button type="button" wire:click="$set('type','')" @class(['active' => $type === ''])>{{ $c['filter_all'] }}</button>
                    @foreach ($types as $t)
                        <button type="button" wire:click="$set('type','{{ $t->slug }}')" wire:key="f-{{ $t->id }}" @class(['active' => $type === $t->slug])><i class="{{ $t->icon }}"></i> {{ $t->name }}</button>
                    @endforeach
                </div>
            @endif

            @if ($upcoming->isEmpty())
                <div class="cp-empty text-center">{{ $c['empty_upcoming'] }}</div>
            @else
                <div class="row g-4">
                    @foreach ($upcoming as $event)
                        <div class="col-lg-4 col-md-6" wire:key="up-{{ $event->id }}">
                            @include('partials.event-card', ['event' => $event, 'typeMap' => $typeMap, 'c' => $c])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Calendrier mensuel --}}
    <section class="section-space-bottom">
        <div class="container">
            <div class="ev-cal">
                <div class="ev-cal-head">
                    <button type="button" wire:click="shiftMonth(-1)" aria-label="{{ __('Mois précédent') }}"><i class="ri-arrow-left-s-line"></i></button>
                    <div class="text-center">
                        <h4>{{ $c['calendar_title'] }} · {{ $monthStart->copy()->translatedFormat('F Y') }}</h4>
                        <button type="button" wire:click="today" style="width:auto;padding:0 14px;height:30px;border-radius:var(--cx-r-pill);margin-top:6px;font-size:13px">{{ __('Aujourd’hui') }}</button>
                    </div>
                    <button type="button" wire:click="shiftMonth(1)" aria-label="{{ __('Mois suivant') }}"><i class="ri-arrow-right-s-line"></i></button>
                </div>
                <div class="ev-grid">
                    @foreach ([__('Lun'),__('Mar'),__('Mer'),__('Jeu'),__('Ven'),__('Sam'),__('Dim')] as $d)
                        <div class="ev-dow">{{ $d }}</div>
                    @endforeach
                    @for ($i = 1; $i < $monthStart->dayOfWeekIso; $i++)
                        <div class="ev-day empty"></div>
                    @endfor
                    @for ($day = 1; $day <= $monthStart->daysInMonth; $day++)
                        @php
                            $key = $monthStart->copy()->day($day)->format('Y-m-d');
                            $dayEvents = $monthEvents->get($key);
                        @endphp
                        <div class="ev-day @if($dayEvents) has @endif @if($key === now()->format('Y-m-d')) today @endif">
                            {{ $day }}
                            @foreach ($dayEvents ?? [] as $de)
                                <a href="{{ route('events.show', $de->slug) }}" title="{{ $de->title }}">{{ $de->title }}</a>
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </section>

    {{-- Archives --}}
    <section class="section-space-bottom ev-past">
        <div class="container">
            <h2 class="cp-title text-center mb-30">{{ $c['past_title'] }}</h2>
            @if ($past->isEmpty())
                <div class="cp-empty text-center">{{ $c['empty_past'] }}</div>
            @else
                <div class="row g-4">
                    @foreach ($past as $event)
                        <div class="col-lg-4 col-md-6" wire:key="past-{{ $event->id }}">
                            @include('partials.event-card', ['event' => $event, 'typeMap' => $typeMap, 'c' => $c, 'archive' => true])
                        </div>
                    @endforeach
                </div>
            @endif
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
