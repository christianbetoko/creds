<main class="bg-primary">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')
    @include('partials.catalog-styles')

    <section class="section-space">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-xl-8">
                    <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                    <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                    <p>{{ $c['intro_text'] }}</p>
                </div>
            </div>

            <div class="ct-bar gap-2 flex-wrap">
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $c['search_placeholder'] }}" aria-label="{{ $c['search_placeholder'] }}">
                <select wire:model.live="program" class="ct-bar-select form-select" style="max-width:260px;border-radius:999px" aria-label="{{ __('Programme') }}">
                    <option value="">{{ __('Tous les programmes') }}</option>
                    @foreach ($programs as $pr)<option value="{{ $pr->id }}">{{ $pr->title }}</option>@endforeach
                </select>
            </div>
            <div class="ct-nav">
                <button type="button" wire:click="$set('status','')" class="{{ $status === '' ? 'active' : '' }}">{{ $c['filter_all'] }}</button>
                @foreach (\App\Models\Project::STATUSES as $key => $label)
                    <button type="button" wire:click="$set('status','{{ $key }}')" class="{{ $status === $key ? 'active' : '' }}">{{ __($label) }}</button>
                @endforeach
            </div>

            @if ($projects->isEmpty())
                <p class="cp-empty text-center">{{ $c['empty_text'] }}</p>
            @else
                <div class="row g-4">
                    @foreach ($projects as $project)
                        <div class="col-lg-4 col-md-6" wire:key="project-{{ $project->id }}">
                            <article class="ct-card">
                                @if ($project->imageUrl())<img class="ct-thumb" src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" loading="lazy">@endif
                                <span class="ct-status {{ $project->status === 'completed' ? 'muted' : ($project->status === 'upcoming' ? 'soon' : '') }}">{{ $project->statusLabel() }}</span>
                                <h3><a href="{{ route('projects.show', $project->slug) }}">{{ $project->title }}</a></h3>
                                <div class="ct-meta">
                                    @if ($project->program)<span><i class="ri-stack-line"></i> {{ __('Programme :number', ['number' => $project->program->number]) }}</span>@endif
                                    @if ($project->location)<span><i class="ri-map-pin-line"></i> {{ $project->location }}</span>@endif
                                    @if ($project->period())<span><i class="ri-calendar-line"></i> {{ $project->period() }}</span>@endif
                                </div>
                                <p style="margin:0;font-size:15px">{{ $project->summaryText(150) }}</p>
                                <a class="cp-link" href="{{ route('projects.show', $project->slug) }}">{{ __('En savoir plus') }} <i class="ri-arrow-right-line"></i></a>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="cp-cta" id="formulaire">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-8">
                    <h2 class="text-center">{{ $c['form_title'] }}</h2>
                    <p class="text-center">{{ $c['form_text'] }}</p>
                    <div style="background:#fff;color:#000;border-radius:var(--cx-r-md);padding:24px">
                        <livewire:collaboration-form kind="project" page="projets" :key="'collab-projets'" />
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
