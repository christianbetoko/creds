<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title mb-3">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>
        </div>
    </section>

    @php($groups = \App\Models\TeamGroup::active()->orderBy('sort_order')->orderBy('id')->get())
    @if ($members->isEmpty())
        <section class="section-space-bottom"><div class="container"><p class="text-center cp-empty">{{ $c['empty_text'] }}</p></div></section>
    @endif
    @foreach ($groups as $group)
        @php($list = $members->get($group->slug, collect()))
        @continue($list->isEmpty())
        <section class="{{ $loop->odd ? 'cp-soft' : '' }} section-space-bottom {{ $loop->first ? '' : 'pt-5' }}">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="cp-title">{{ $group->name }}</h2>
                    @if ($group->description)<p class="mt-2 mb-0">{{ $group->description }}</p>@endif
                </div>

                <div class="row g-4 justify-content-center">
                    @foreach ($list as $m)
                        <div class="col-sm-6 col-lg-4 col-xl-3">
                            <article class="cp-member">
                                    <div class="cp-member-photo">
                                        @if ($m->photoUrl())
                                            <img src="{{ $m->photoUrl() }}" alt="{{ $m->name }}" loading="lazy">
                                        @else
                                            <span class="cp-member-initials">{{ $m->initials() }}</span>
                                        @endif
                                    </div>
                                    <div class="cp-member-body">
                                        <h3><a href="{{ $m->profileUrl() }}" style="color:inherit">{{ $m->name }}</a></h3>
                                        @if ($m->role)<span class="cp-member-role">{{ $m->role }}</span>@endif
                                        @if ($m->grade)<p class="cp-member-meta">{{ $m->grade }}</p>@endif
                                        @if ($m->institution)<p class="cp-member-meta">{{ $m->institution }}</p>@endif
                                        @if ($m->expertise)<p class="cp-member-meta"><i class="ri-focus-3-line"></i> {{ $m->expertise }}</p>@endif
                                        @if ($m->bio)<p class="cp-member-bio">{{ \Illuminate\Support\Str::limit($m->bio, 140) }}</p>@endif
                                    </div>
                                    @if ($m->socialLinks())
                                        <ul class="cp-member-social">
                                            @foreach ($m->socialLinks() as $s)
                                                <li><a href="{{ $s['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $s['label'] }}" title="{{ $s['label'] }}"><i class="{{ $s['icon'] }}"></i></a></li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </article>
                            </div>
                        @endforeach
                    </div>
            </div>
        </section>
    @endforeach

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <h2 class="cp-title mb-2">{{ $c['cta_title'] }}</h2>
                        <p class="mb-0" style="opacity:.85">{{ $c['cta_text'] }}</p>
                    </div>
                    <div class="col-lg-5 d-flex flex-wrap gap-3 justify-content-lg-end">
                        <a class="cp-btn cp-btn-primary" href="{{ route('contact') }}">{{ $c['cta_button'] }} <i class="ri-arrow-right-line"></i></a>
                        <a class="cp-btn" style="border:2px solid #fff;color:#fff" href="{{ route('gouvernance') }}">{{ $c['cta_button_two'] }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
