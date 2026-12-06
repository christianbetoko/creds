<footer class="rs-footer-area rs-footer-one has-theme-green">
        <div class="rs-footer-shape">
            <img src="assets/images/shape/arrow-shape.webp" alt="image">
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
                                        <span>CREDS</span>
                                    @endif
                                </a>
                                </div>
                                <p class="creds-footer-description">Le CREDS conduit des activités de recherche, de formation et d’expertise en environnement et développement social.</p>
                                <div class="rs-footer-widget-content">
                                    <div class="rs-footer-widget-contact-info w-100 flex-wrap creds-footer-contact">
                                    @if (filled($entreprise?->phone))
                                        <div class="rs-footer-content-item">
                                        <span>Téléphone :</span>
                                        <a href="tel:{{ $entreprise->phone }}">{{ $entreprise->phone }}</a>
                                        </div>
                                    @endif
                                    @if (filled($entreprise?->email))
                                        <div class="rs-footer-content-item">
                                        <span>Courriel :</span>
                                        <a href="mailto:{{ $entreprise->email }}">{{ $entreprise->email }}</a>
                                        </div>
                                    @endif
                                    @if (filled($entreprise?->address))
                                        <div class="rs-footer-content-item w-100">
                                            <span>Adresse :</span>
                                            <span>{{ $entreprise->address }}</span>
                                        </div>
                                    @endif
                                    </div>
                                    <div class="rs-footer-widget-social creds-footer-social">
                                    <span class="rs-footer-social-title">Retrouvez le CREDS en ligne :</span>
                                        <div class="rs-footer-social theme-social has-radius-none has-medium has-theme-green-two">
                                            <a href="#"><svg width="14" height="22" viewBox="0 0 14 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M11.624 11.9541L12.193 8.54137L8.63572 8.54137V6.32676C8.63572 5.39311 9.13264 4.48303 10.7258 4.48303H12.343V1.57748C12.343 1.57748 10.8755 1.34692 9.47233 1.34692C6.54282 1.34692 4.62796 2.98146 4.62796 5.94041L4.62796 8.54137H1.37158L1.37158 11.9541H4.62796L4.62796 20.2041H8.63572L8.63572 11.9541H11.624Z" fill="white"></path>
                                                </svg></a>
                                            <a href="#"><svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M17.6045 5.45036C17.5641 4.53485 17.4161 3.9055 17.204 3.3601C16.9852 2.78121 16.6486 2.26294 16.2077 1.83208C15.7768 1.39452 15.2551 1.0545 14.6829 0.839154C14.1344 0.627106 13.5083 0.479009 12.5928 0.438686C11.6705 0.394863 11.3777 0.384766 9.03843 0.384766C6.69917 0.384766 6.40637 0.394863 5.48747 0.435253C4.57199 0.475643 3.94261 0.623808 3.39738 0.835721C2.81832 1.0545 2.30005 1.39108 1.86919 1.83208C1.43163 2.26291 1.09178 2.78461 0.876264 3.3568C0.664216 3.9055 0.516152 4.53148 0.475796 5.44692C0.432006 6.36927 0.421875 6.66206 0.421875 9.00132C0.421875 11.3406 0.432006 11.6334 0.472363 12.5523C0.512753 13.4678 0.660917 14.0971 0.872999 14.6425C1.09178 15.2214 1.43163 15.7397 1.86919 16.1706C2.30005 16.6081 2.82175 16.9481 3.39395 17.1635C3.94258 17.3755 4.56856 17.5236 5.4842 17.564C6.40294 17.6045 6.6959 17.6144 9.03516 17.6144C11.3744 17.6144 11.6672 17.6045 12.5861 17.564C13.5016 17.5236 14.131 17.3756 14.6762 17.1635C15.2489 16.9421 15.7689 16.6035 16.2031 16.1693C16.6372 15.7352 16.9759 15.2152 17.1973 14.6425C17.4092 14.0939 17.5574 13.4678 17.5978 12.5523C17.6382 11.6334 17.6483 11.3406 17.6483 9.00132C17.6483 6.66206 17.6449 6.36923 17.6045 5.45036ZM16.0529 12.485C16.0159 13.3264 15.8745 13.7808 15.7567 14.0837C15.4672 14.8343 14.8715 15.4301 14.1208 15.7196C13.8179 15.8374 13.3603 15.9787 12.5221 16.0157C11.6133 16.0562 11.3408 16.0662 9.04186 16.0662C6.74296 16.0662 6.46699 16.0562 5.56148 16.0157C4.72002 15.9787 4.26563 15.8374 3.96271 15.7196C3.5892 15.5815 3.24922 15.3628 2.97322 15.0767C2.68712 14.7973 2.46834 14.4607 2.33027 14.0872C2.21247 13.7842 2.07114 13.3264 2.03421 12.4884C1.99369 11.5796 1.98373 11.3069 1.98373 9.00802C1.98373 6.70911 1.99369 6.43315 2.03421 5.5278C2.07114 4.68634 2.21247 4.23196 2.33027 3.92903C2.46834 3.55535 2.68712 3.21544 2.97665 2.93937C3.25588 2.65328 3.59246 2.4345 3.96614 2.2966C4.26907 2.17879 4.72689 2.03743 5.56491 2.00037C6.47369 1.95998 6.74639 1.94988 9.04513 1.94988C11.3475 1.94988 11.62 1.95998 12.5255 2.00037C13.367 2.03746 13.8214 2.17876 14.1243 2.29656C14.4978 2.4345 14.8378 2.65328 15.1138 2.93937C15.3999 3.21877 15.6186 3.55535 15.7567 3.92903C15.8745 4.23196 16.0159 4.68961 16.0529 5.5278C16.0933 6.43658 16.1034 6.70911 16.1034 9.00802C16.1034 11.3069 16.0933 11.5762 16.0529 12.485Z" fill="white"></path>
                                                    <path d="M9.0335 4.57741C6.58997 4.57741 4.60742 6.55982 4.60742 9.00349C4.60742 11.4472 6.58997 13.4296 9.0335 13.4296C11.4771 13.4296 13.4596 11.4472 13.4596 9.00349C13.4596 6.55982 11.4771 4.57741 9.0335 4.57741ZM9.0335 11.8746C7.44826 11.8746 6.16237 10.5889 6.16237 9.00349C6.16237 7.41811 7.44826 6.13243 9.03347 6.13243C10.6188 6.13243 11.9046 7.41811 11.9046 9.00349C11.9046 10.5889 10.6188 11.8746 9.0335 11.8746ZM14.668 4.40239C14.668 4.97303 14.2053 5.4357 13.6345 5.4357C13.0639 5.4357 12.6013 4.97303 12.6013 4.40239C12.6013 3.83167 13.0639 3.36914 13.6346 3.36914C14.2053 3.36914 14.668 3.83164 14.668 4.40239Z" fill="white"></path>
                                                </svg></a>
                                            <a href="#"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M9.35332 6.88729L14.6472 0.733521H13.3928L8.79603 6.07675L5.12465 0.733521H0.890137L6.44199 8.81343L0.890137 15.2666H2.1447L6.99896 9.62397L10.8762 15.2666H15.1107L9.35332 6.88729ZM7.63502 8.88462L7.0725 8.08004L2.59674 1.67793H4.52367L8.13567 6.84464L8.69818 7.64922L13.3933 14.3651H11.4664L7.63502 8.88462Z" fill="white"></path>
                                                </svg></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="rs-footer-right">
                            <div class="rs-footer-widget-wrapper creds-footer-widget-wrapper">
                                <div class="rs-footer-widget footer-1-col-2">
                                    <h5 class="rs-footer-widget-title">Le CREDS</h5>
                                    <div class="rs-footer-widget-link has-theme-yellow">
                                        <ul>
                                            <li><a href="{{ route('presentation') }}">Présentation</a></li>
                                            <li><a href="{{ route('vision') }}">Vision</a></li>
                                            <li><a href="{{ route('mission') }}">Mission</a></li>
                                            <li><a href="{{ route('equipe') }}">Équipe</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="rs-footer-widget footer-1-col-3">
                                    <h5 class="rs-footer-widget-title">Recherche &amp; formation</h5>
                                    <div class="rs-footer-widget-link has-theme-yellow">
                                        <ul>
                                            <li><a href="{{ route('navigation.axes-recherche') }}">Axes de recherche</a></li>
                                            <li><a href="{{ route('navigation.projets') }}">Projets</a></li>
                                            <li><a href="{{ route('navigation.formations') }}">Formations</a></li>
                                            <li><a href="{{ route('navigation.certificats') }}">Certificats</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="rs-footer-widget footer-1-col-4 creds-footer-newsletter">
                                    <h5 class="rs-footer-widget-title">Newsletter du CREDS</h5>
                                    <div class="rs-cta-input">
                                        <input id="email2" name="email" type="email" placeholder="Votre adresse e-mail">
                                        <button type="submit" class="rs-square-btn has-icon has-transparent is-white" aria-label="S’abonner à la newsletter du CREDS">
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
                                            <label for="remeber">J’accepte la politique de confidentialité</label>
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
                                            <p class="underline">© {{ now()->year }} {{ $entreprise?->sigle ?? 'CREDS' }}. Tous droits réservés.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="rs-footer-copyright-left">
                                    <div class="rs-footer-copyright-item">
                                        <div class="rs-footer-copyright-link has-theme-green-two">
                                            <a href="mentions-legales.html">Mentions légales</a>
                                        </div>
                                    </div>
                                    <div class="rs-footer-copyright-item">
                                        <div class="rs-footer-copyright-link has-theme-green-two">
                                            <a href="politique-confidentialite.html">Politique de confidentialité</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>