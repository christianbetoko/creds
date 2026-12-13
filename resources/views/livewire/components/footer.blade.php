<footer class="rs-footer-area rs-footer-one has-theme-green">
        <div class="rs-footer-shape">
            <img src="assets/images/shape/arrow-shape.webp" alt="{{ __('image') }}">
        </div>
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="rs-footer-wrapper creds-footer-wrapper">
                        <div class="creds-footer-main">
                            <div class="rs-footer-left text-start creds-footer-brand">
                            <div class="rs-footer-widget footer-1-col-1">
                                <div class="rs-footer-widget-logo">
                                <a href="{{ route('home') }}">
                                    @if (filled($entreprise?->logo_white) || filled($entreprise?->logo))
                                        <img src="{{ asset('storage/' . ($entreprise->logo_white ?: $entreprise->logo)) }}" alt="{{ $entreprise->sigle ?: $entreprise->name }}" style="width: 140px; height: auto; max-width: 100%;">
                                    @else
                                        <span>{{ __('CREDS') }}</span>
                                    @endif
                                </a>
                                </div>
                                <p class="creds-footer-description">{{ __('Le CREDS conduit des activités de recherche, de formation et d’expertise en environnement et développement social.') }}</p>
                                <div class="rs-footer-widget-content">
                                    <div class="rs-footer-widget-contact-info w-100 flex-wrap creds-footer-contact">
                                    @if (filled($entreprise?->phone))
                                        <div class="rs-footer-content-item">
                                        <span>{{ __('Téléphone :') }}</span>
                                        <a href="tel:{{ $entreprise->phone }}">{{ $entreprise->phone }}</a>
                                        </div>
                                    @endif
                                    @if (filled($entreprise?->email))
                                        <div class="rs-footer-content-item">
                                        <span>{{ __('Courriel :') }}</span>
                                        <a href="mailto:{{ $entreprise->email }}">{{ $entreprise->email }}</a>
                                        </div>
                                    @endif
                                    @if (filled($entreprise?->address))
                                        <div class="rs-footer-content-item w-100">
                                            <span>{{ __('Adresse :') }}</span>
                                            <span>{{ $entreprise->address }}</span>
                                        </div>
                                    @endif
                                    </div>
                                    @php($socialLinks = \App\Models\SocialLink::forSite())
                                    @if ($socialLinks->isNotEmpty())
                                    <div class="rs-footer-widget-social creds-footer-social">
                                    <span class="rs-footer-social-title">{{ __('Retrouvez le CREDS en ligne :') }}</span>
                                        @include('partials.social-links', ['socialLinks' => $socialLinks, 'class' => 'rs-footer-social theme-social has-radius-none has-medium has-theme-green-two creds-social-icons'])
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="rs-footer-right">
                            <div class="rs-footer-widget-wrapper creds-footer-widget-wrapper">
                                <div class="rs-footer-widget footer-1-col-2">
                                    <h5 class="rs-footer-widget-title">{{ __('Le CREDS') }}</h5>
                                    <div class="rs-footer-widget-link has-theme-yellow">
                                        <ul>
                                            <li><a href="{{ route('presentation') }}">{{ __('Présentation') }}</a></li>
                                            <li><a href="{{ route('vision') }}">{{ __('Vision') }}</a></li>
                                            <li><a href="{{ route('mission') }}">{{ __('Mission') }}</a></li>
                                            <li><a href="{{ route('equipe') }}">{{ __('Équipe') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="rs-footer-widget footer-1-col-3">
                                    <h5 class="rs-footer-widget-title">{{ __('Recherche & formation') }}</h5>
                                    <div class="rs-footer-widget-link has-theme-yellow">
                                        <ul>
                                            <li><a href="{{ route('navigation.axes-recherche') }}">{{ __('Axes de recherche') }}</a></li>
                                            <li><a href="{{ route('navigation.projets') }}">{{ __('Projets') }}</a></li>
                                            <li><a href="{{ route('navigation.formations') }}">{{ __('Formations') }}</a></li>
                                            <li><a href="{{ route('navigation.certificats') }}">{{ __('Certificats') }}</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="rs-footer-widget footer-1-col-4 creds-footer-newsletter">
                                    <h5 class="rs-footer-widget-title">{{ __('Newsletter du CREDS') }}</h5>
                                    <div class="rs-cta-input">
                                        <input id="email2" name="email" type="email" placeholder="{{ __('Votre adresse e-mail') }}">
                                        <button type="submit" class="rs-square-btn has-icon has-transparent is-white" aria-label="{{ __('S’abonner à la newsletter du CREDS') }}">
                                            <span class="icon-box">
                                 <svg class="icon-first" width="16" height="16" viewBox="0 0 16 16"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                       d="M12.0743 8.70831L0.916528 8.70831L0.916528 6.87526L12.0737 6.87461L7.15722 1.95816L8.45358 0.661793L15.5836 7.79179L8.45358 14.9218L7.15722 13.6254L12.0743 8.70831Z"
                                       fill="white"></path>
                                 </svg>

                                 <svg class="icon-second" width="16" height="16" viewBox="0 0 16 16"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                       d="M12.0743 8.70831L0.916528 8.70831L0.916528 6.87526L12.0737 6.87461L7.15722 1.95816L8.45358 0.661793L15.5836 7.79179L8.45358 14.9218L7.15722 13.6254L12.0743 8.70831Z"
                                       fill="white"></path>
                                 </svg>
                              </span>
                                        </button>
                                        <div class="rs-form-check">
                                            <input id="remeber" type="checkbox">
                                            <label for="remeber">{{ __('J’accepte la') }} <a href="{{ route('politique-confidentialite') }}" target="_blank">{{ __('politique de confidentialité') }}</a></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="rs-footer-copyright-area rs-copyright-one">
                            <div class="rs-footer-copyright-wrapper">
                                <div class="rs-footer-copyright-right">
                                    <div class="rs-footer-copyright-item">
                                        <div class="rs-footer-copyright has-theme-green-two">
                                            <p class="underline">© {{ now()->year }} {{ $entreprise?->sigle ?? 'CREDS' }}. {{ __('Tous droits réservés.') }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="rs-footer-copyright-left">
                                    <div class="rs-footer-copyright-item">
                                        <div class="rs-footer-copyright-link has-theme-green-two">
                                            <a href="{{ route('mentions-legales') }}">{{ __('Mentions légales') }}</a>
                                        </div>
                                    </div>
                                    <div class="rs-footer-copyright-item">
                                        <div class="rs-footer-copyright-link has-theme-green-two">
                                            <a href="{{ route('politique-confidentialite') }}">{{ __('Politique de confidentialité') }}</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <style>.creds-social-icons a i{font-size:18px;line-height:1;color:#fff}</style>
    </footer>