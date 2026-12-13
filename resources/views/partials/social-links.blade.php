{{--
    Réseaux sociaux officiels du CREDS (gérés dans Filament > Réseaux sociaux).
    Usage : @include('partials.social-links', ['class' => '...', 'linkClass' => '...'])
    N'affiche rien si aucun réseau n'est actif.
--}}
@php($socialLinks = $socialLinks ?? \App\Models\SocialLink::forSite())
@if ($socialLinks->isNotEmpty())
    <div class="{{ $class ?? 'creds-social' }}">
        @foreach ($socialLinks as $social)
            <a href="{{ $social->url }}" class="{{ $linkClass ?? '' }}" target="_blank" rel="noopener noreferrer me"
               aria-label="{{ $social->name() }} ({{ __('nouvel onglet') }})" title="{{ $social->name() }}">
                <i class="{{ $social->iconClass() }}" aria-hidden="true"></i>
                @if (! empty($withLabel))<span>{{ $social->name() }}</span>@endif
            </a>
        @endforeach
    </div>
@endif
