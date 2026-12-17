<div>
    @if($entreprise && $entreprise->is_maintenance)
   <div class="alert alert-danger alert-dismissible fade show rounded-0 border-0 m-0 py-2 text-white bg-danger" role="alert" style="z-index: 1060; relative: position;">
    <div class="container d-flex align-items-center justify-content-center text-center font-weight-bold">
        <svg class="bi flex-shrink-0 me-2" width="18" height="18" fill="currentColor" viewBox="0 0 16 16" role="img" aria-label="{{ __('Danger:') }}">
            <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
        </svg>
        <div class="small sm:text-base fw-semibold">
            <strong>{{ __('Maintenance en cours :') }}</strong> {{ __('Ce site est actuellement en cours de développement. Certains liens et fonctionnalités peuvent ne pas fonctionner pour le moment.') }}
        </div>
        <button type="button" class="btn-close btn-close-white p-2.5" data-bs-dismiss="alert" aria-label="{{ __('Close') }}"></button>
    </div>
</div>
@endif
  <!-- Header area start -->
    <header>
        <div class="rs-header-area rs-header-three has-theme-green-two">
            <div class="container-fluid g-0">
                <!-- top start -->
                <div class="rs-header-top rs-header-top-one has-theme-green-two">
                    <div class="header-top-left">
                        <div class="header-top-menu-wrapper gap-3">
                            <livewire:language-switcher/>
                          {{--   <div class="d-flex align-items-center flex-nowrap gap-3">
                                <a class="d-flex align-items-center gap-1" href="tel:{{ $entreprise->phone }}" style="color: var(--rs-white)">
                                    <i class="ri-phone-line" aria-hidden="true"></i>{{ $entreprise->phone }}
                                </a>
                                <a class="d-flex align-items-center gap-1" href="mailto:{{ $entreprise->email }}" style="color: var(--rs-white)">
                                    <i class="ri-mail-line" aria-hidden="true"></i>{{ $entreprise->email }}
                                </a>
                            </div> --}}
                        </div>
                    </div>
                    <div class="header-top-right ms-auto">
                        <div class="header-top-menu-wrapper gap-3">
                            
                            <div class="d-flex align-items-center flex-nowrap gap-3">
                                <a class="d-flex align-items-center gap-1" href="{{ route('universites') }}#formulaire" style="color: var(--rs-white)">
                                    <i class="ri-shake-hands-line" aria-hidden="true"></i>{{ __('Devenir partenaire') }}
                                </a>
                                <a class="d-flex align-items-center gap-1" href="{{ route('contact') }}" style="color: var(--rs-white)">
                                    <i class="ri-mail-line" aria-hidden="true"></i>{{ __('Contact') }}
                                </a>    
                                <a class="d-flex align-items-center gap-1" href="{{ route('adhesion') }}" style="color: var(--rs-white)">
                                    <i class="ri-user-add-line" aria-hidden="true"></i>{{ __('Adhérer') }}
                                </a>
                               
                            </div>
                        </div>
                    </div>
                </div>
                <!-- top end -->
                <div id="rs-sticky-header" class="header-wrapper rs-sticky-header">
                    <div class="header-left">
                        <div class="header-logo">
                            <a href="{{ route('home') }}">
                                @if (filled($entreprise?->logo))
                                    <img height="80" src="{{ asset('storage/'.$entreprise->logo) }}" alt="{{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}">
                                @else
                                    <span>{{ $entreprise?->sigle ?? 'CREDS' }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                    <div class="header-menu">
                        <nav id="mobile-menu" class="main-menu">
                            <livewire:components.nav-bar/>
                        </nav>
                    </div>
                    <div class="header-right">
                        <div class="header-icon-wrapper">
                            <!-- search area start -->
                            <div class="header-search-wrapper">
                                <div class="header-search-icon has-theme-green-two">
                                    <i class="ri-close-fill has-close"></i>
                                    <i class="ri-search-line has-search"></i>
                                </div>
                                <form class="header-search-inner rs-stickys-form" action="{{ route('search') }}" method="GET" role="search">
                                    <div class="header-search">
                                        <input type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="{{ __('Rechercher sur le site…') }}" aria-label="{{ __('Rechercher sur le site') }}" minlength="2" maxlength="100" required>
                                        <button type="submit" aria-label="{{ __('Lancer la recherche') }}"><i class="ri-search-line" aria-hidden="true"></i></button>
                                    </div>
                                </form>
                            </div>
                            <!-- search area end -->
                            <!-- hamburger start -->
                            <div class="header-hamburger">
                                <div class="sidebar-toggle">
                                    <button class="header-bar-icon creds-menu-toggle" type="button" aria-label="{{ __('Ouvrir le menu') }}">
                                        <span aria-hidden="true"></span>
                                        <span aria-hidden="true"></span>
                                        <span aria-hidden="true"></span>
                                    </button>
                                </div>
                            </div>
                            <!-- hamburger end -->
                        </div>
                        <!-- button start -->
                        <div class="header-btn">
                            <a class="rs-btn has-icon" href="{{ route('adhesion') }}">
                                <span class="btn-text-wrap">
                                <span class="text-default">{{ __('Adhérer') }}</span>
                                <span class="text-hover">{{ __('Adhérer') }}</span>
                                </span>
                                <span class="icon-box">
                                <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 17 17">
                                    <path
                                        d="M10.2705 0C9.24524 0 8.41799 -1.11759e-08 7.76774 0.08775C7.09274 0.17775 6.52424 0.37275 6.07274 0.8235C5.67974 1.21725 5.48024 1.701 5.37599 2.2695C5.27474 2.82225 5.25524 3.498 5.25074 4.3095C5.24994 4.45868 5.30845 4.60207 5.41337 4.70813C5.5183 4.81418 5.66106 4.8742 5.81024 4.875C5.95942 4.8758 6.10282 4.8173 6.20887 4.71237C6.31492 4.60744 6.37494 4.46468 6.37574 4.3155C6.38024 3.49575 6.40124 2.9145 6.48224 2.47275C6.56099 2.04825 6.68624 1.8015 6.86849 1.61925C7.07624 1.4115 7.36799 1.2765 7.91849 1.20225C8.48474 1.1265 9.23549 1.125 10.3117 1.125H11.0617C12.1387 1.125 12.8895 1.1265 13.4557 1.20225C14.0062 1.2765 14.2972 1.41225 14.5057 1.61925C14.7142 1.82625 14.8477 2.118 14.922 2.66925C14.9985 3.23475 14.9992 3.98625 14.9992 5.0625V11.0625C14.9992 12.1388 14.9985 12.8902 14.922 13.4565C14.8477 14.007 14.7127 14.298 14.505 14.5057C14.2972 14.7135 14.0062 14.8485 13.4557 14.9227C12.8895 14.9985 12.1387 15 11.0617 15H10.3117C9.23549 15 8.48474 14.9985 7.91774 14.9227C7.36799 14.8485 7.07624 14.7127 6.86849 14.5057C6.68624 14.3235 6.56099 14.0767 6.48224 13.6522C6.40124 13.2105 6.38024 12.6293 6.37574 11.8095C6.37535 11.7356 6.36041 11.6626 6.33177 11.5945C6.30314 11.5264 6.26138 11.4646 6.20887 11.4126C6.15636 11.3607 6.09413 11.3196 6.02573 11.2917C5.95733 11.2638 5.88411 11.2496 5.81024 11.25C5.73637 11.2504 5.6633 11.2653 5.59521 11.294C5.52711 11.3226 5.46533 11.3644 5.41337 11.4169C5.36142 11.4694 5.32031 11.5316 5.29241 11.6C5.26451 11.6684 5.25035 11.7416 5.25074 11.8155C5.25524 12.627 5.27474 13.3028 5.37599 13.8555C5.48099 14.424 5.67974 14.9078 6.07349 15.3015C6.52424 15.753 7.09349 15.9465 7.76849 16.038C8.41799 16.125 9.24524 16.125 10.2705 16.125H11.103C12.129 16.125 12.9555 16.125 13.6057 16.0373C14.2807 15.9472 14.8492 15.7523 15.3007 15.3015C15.7522 14.85 15.9457 14.2815 16.0372 13.6065C16.1242 12.9563 16.1242 12.129 16.1242 11.1038V5.02125C16.1242 3.996 16.1242 3.16875 16.0372 2.5185C15.9465 1.8435 15.7522 1.275 15.3007 0.8235C14.8492 0.372 14.2807 0.1785 13.6057 0.08775C12.9555 -1.11759e-08 12.1282 0 11.103 0H10.2705Z">
                                    </path>
                                    <path
                                        d="M0.5625 7.4993C0.413316 7.4993 0.270242 7.55856 0.164752 7.66405C0.0592632 7.76954 0 7.91261 0 8.0618C0 8.21098 0.0592632 8.35406 0.164752 8.45954C0.270242 8.56503 0.413316 8.6243 0.5625 8.6243H9.54225L8.0715 9.8843C8.01536 9.93236 7.96924 9.99101 7.93576 10.0569C7.90229 10.1228 7.88212 10.1946 7.87641 10.2683C7.86488 10.4171 7.91293 10.5644 8.01 10.6778C8.10707 10.7912 8.2452 10.8614 8.39401 10.8729C8.54282 10.8844 8.69012 10.8364 8.8035 10.7393L11.4285 8.4893C11.4903 8.43649 11.5398 8.37093 11.5738 8.29713C11.6078 8.22334 11.6254 8.14305 11.6254 8.0618C11.6254 7.98055 11.6078 7.90026 11.5738 7.82646C11.5398 7.75266 11.4903 7.6871 11.4285 7.6343L8.8035 5.3843C8.69012 5.28723 8.54282 5.23917 8.39401 5.25071C8.2452 5.26224 8.10707 5.33242 8.01 5.4458C7.91293 5.55918 7.86488 5.70647 7.87641 5.85528C7.88794 6.00409 7.95812 6.14223 8.0715 6.2393L9.5415 7.4993H0.5625Z">
                                    </path>
                                </svg>

                                <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 17 17">
                                    <path
                                        d="M10.2705 0C9.24524 0 8.41799 -1.11759e-08 7.76774 0.08775C7.09274 0.17775 6.52424 0.37275 6.07274 0.8235C5.67974 1.21725 5.48024 1.701 5.37599 2.2695C5.27474 2.82225 5.25524 3.498 5.25074 4.3095C5.24994 4.45868 5.30845 4.60207 5.41337 4.70813C5.5183 4.81418 5.66106 4.8742 5.81024 4.875C5.95942 4.8758 6.10282 4.8173 6.20887 4.71237C6.31492 4.60744 6.37494 4.46468 6.37574 4.3155C6.38024 3.49575 6.40124 2.9145 6.48224 2.47275C6.56099 2.04825 6.68624 1.8015 6.86849 1.61925C7.07624 1.4115 7.36799 1.2765 7.91849 1.20225C8.48474 1.1265 9.23549 1.125 10.3117 1.125H11.0617C12.1387 1.125 12.8895 1.1265 13.4557 1.20225C14.0062 1.2765 14.2972 1.41225 14.5057 1.61925C14.7142 1.82625 14.8477 2.118 14.922 2.66925C14.9985 3.23475 14.9992 3.98625 14.9992 5.0625V11.0625C14.9992 12.1388 14.9985 12.8902 14.922 13.4565C14.8477 14.007 14.7127 14.298 14.505 14.5057C14.2972 14.7135 14.0062 14.8485 13.4557 14.9227C12.8895 14.9985 12.1387 15 11.0617 15H10.3117C9.23549 15 8.48474 14.9985 7.91774 14.9227C7.36799 14.8485 7.07624 14.7127 6.86849 14.5057C6.68624 14.3235 6.56099 14.0767 6.48224 13.6522C6.40124 13.2105 6.38024 12.6293 6.37574 11.8095C6.37535 11.7356 6.36041 11.6626 6.33177 11.5945C6.30314 11.5264 6.26138 11.4646 6.20887 11.4126C6.15636 11.3607 6.09413 11.3196 6.02573 11.2917C5.95733 11.2638 5.88411 11.2496 5.81024 11.25C5.73637 11.2504 5.6633 11.2653 5.59521 11.294C5.52711 11.3226 5.46533 11.3644 5.41337 11.4169C5.36142 11.4694 5.32031 11.5316 5.29241 11.6C5.26451 11.6684 5.25035 11.7416 5.25074 11.8155C5.25524 12.627 5.27474 13.3028 5.37599 13.8555C5.48099 14.424 5.67974 14.9078 6.07349 15.3015C6.52424 15.753 7.09349 15.9465 7.76849 16.038C8.41799 16.125 9.24524 16.125 10.2705 16.125H11.103C12.129 16.125 12.9555 16.125 13.6057 16.0373C14.2807 15.9472 14.8492 15.7523 15.3007 15.3015C15.7522 14.85 15.9457 14.2815 16.0372 13.6065C16.1242 12.9563 16.1242 12.129 16.1242 11.1038V5.02125C16.1242 3.996 16.1242 3.16875 16.0372 2.5185C15.9465 1.8435 15.7522 1.275 15.3007 0.8235C14.8492 0.372 14.2807 0.1785 13.6057 0.08775C12.9555 -1.11759e-08 12.1282 0 11.103 0H10.2705Z">
                                    </path>
                                    <path
                                        d="M0.5625 7.4993C0.413316 7.4993 0.270242 7.55856 0.164752 7.66405C0.0592632 7.76954 0 7.91261 0 8.0618C0 8.21098 0.0592632 8.35406 0.164752 8.45954C0.270242 8.56503 0.413316 8.6243 0.5625 8.6243H9.54225L8.0715 9.8843C8.01536 9.93236 7.96924 9.99101 7.93576 10.0569C7.90229 10.1228 7.88212 10.1946 7.87641 10.2683C7.86488 10.4171 7.91293 10.5644 8.01 10.6778C8.10707 10.7912 8.2452 10.8614 8.39401 10.8729C8.54282 10.8844 8.69012 10.8364 8.8035 10.7393L11.4285 8.4893C11.4903 8.43649 11.5398 8.37093 11.5738 8.29713C11.6078 8.22334 11.6254 8.14305 11.6254 8.0618C11.6254 7.98055 11.6078 7.90026 11.5738 7.82646C11.5398 7.75266 11.4903 7.6871 11.4285 7.6343L8.8035 5.3843C8.69012 5.28723 8.54282 5.23917 8.39401 5.25071C8.2452 5.26224 8.10707 5.33242 8.01 5.4458C7.91293 5.55918 7.86488 5.70647 7.87641 5.85528C7.88794 6.00409 7.95812 6.14223 8.0715 6.2393L9.5415 7.4993H0.5625Z">
                                    </path>
                                </svg>
                            </span>
                            </a>
                        </div>
                        <!-- button end -->
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- header area two start-->
    <header>
        <div class="rs-header-area rs-header-three has-theme-green-two">
            <div class="container-fluid g-0">
                <div class="header-wrapper">
                    <div class="header-left">
                        <div class="header-logo">
                            <a href="{{ route('home') }}">
                                @if (filled($entreprise?->logo))
                                    <img height="80" src="{{ asset('storage/'.$entreprise->logo) }}" alt="{{ $entreprise->name ?? $entreprise->sigle ?? 'CREDS' }}">
                                @else
                                    <span>{{ $entreprise?->sigle ?? 'CREDS' }}</span>
                                @endif
                            </a>
                        </div>
                    </div>
                    <div class="header-menu">
                        <nav id="mobile-menu-two" class="main-menu">
                            <livewire:components.nav-bar/>
                        </nav>
                    </div>
                    <div class="header-right">
                        <div class="header-icon-wrapper">
                            <!-- search area start -->
                            <div class="header-search-wrapper">
                                <div class="header-search-icon has-theme-green-two">
                                    <i class="ri-close-fill has-close"></i>
                                    <i class="ri-search-line has-search"></i>
                                </div>
                                <form class="header-search-inner rs-stickys-form" action="{{ route('search') }}" method="GET" role="search">
                                    <div class="header-search">
                                        <input type="search" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="{{ __('Rechercher sur le site…') }}" aria-label="{{ __('Rechercher sur le site') }}" minlength="2" maxlength="100" required>
                                        <button type="submit" aria-label="{{ __('Lancer la recherche') }}"><i class="ri-search-line" aria-hidden="true"></i></button>
                                    </div>
                                </form>
                            </div>
                            <!-- search area end -->
                            <!-- hamburger start -->
                            <div class="header-hamburger">
                                <div class="sidebar-toggle">
                                    <button class="header-bar-icon creds-menu-toggle" type="button" aria-label="{{ __('Ouvrir le menu') }}">
                                        <span aria-hidden="true"></span>
                                        <span aria-hidden="true"></span>
                                        <span aria-hidden="true"></span>
                                    </button>
                                </div>
                            </div>
                            <!-- hamburger end -->
                        </div>
                        <!-- button start -->
                    <div class="header-btn">
                            <a class="rs-btn has-icon" href="{{ route('adhesion') }}">
                                <span class="btn-text-wrap">
                                <span class="text-default">{{ __('Adhérer') }}</span>
                                <span class="text-hover">{{ __('Adhérer') }}</span>
                                </span>
                                <span class="icon-box">
                                <svg class="icon-first" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 17 17">
                                    <path
                                        d="M10.2705 0C9.24524 0 8.41799 -1.11759e-08 7.76774 0.08775C7.09274 0.17775 6.52424 0.37275 6.07274 0.8235C5.67974 1.21725 5.48024 1.701 5.37599 2.2695C5.27474 2.82225 5.25524 3.498 5.25074 4.3095C5.24994 4.45868 5.30845 4.60207 5.41337 4.70813C5.5183 4.81418 5.66106 4.8742 5.81024 4.875C5.95942 4.8758 6.10282 4.8173 6.20887 4.71237C6.31492 4.60744 6.37494 4.46468 6.37574 4.3155C6.38024 3.49575 6.40124 2.9145 6.48224 2.47275C6.56099 2.04825 6.68624 1.8015 6.86849 1.61925C7.07624 1.4115 7.36799 1.2765 7.91849 1.20225C8.48474 1.1265 9.23549 1.125 10.3117 1.125H11.0617C12.1387 1.125 12.8895 1.1265 13.4557 1.20225C14.0062 1.2765 14.2972 1.41225 14.5057 1.61925C14.7142 1.82625 14.8477 2.118 14.922 2.66925C14.9985 3.23475 14.9992 3.98625 14.9992 5.0625V11.0625C14.9992 12.1388 14.9985 12.8902 14.922 13.4565C14.8477 14.007 14.7127 14.298 14.505 14.5057C14.2972 14.7135 14.0062 14.8485 13.4557 14.9227C12.8895 14.9985 12.1387 15 11.0617 15H10.3117C9.23549 15 8.48474 14.9985 7.91774 14.9227C7.36799 14.8485 7.07624 14.7127 6.86849 14.5057C6.68624 14.3235 6.56099 14.0767 6.48224 13.6522C6.40124 13.2105 6.38024 12.6293 6.37574 11.8095C6.37535 11.7356 6.36041 11.6626 6.33177 11.5945C6.30314 11.5264 6.26138 11.4646 6.20887 11.4126C6.15636 11.3607 6.09413 11.3196 6.02573 11.2917C5.95733 11.2638 5.88411 11.2496 5.81024 11.25C5.73637 11.2504 5.6633 11.2653 5.59521 11.294C5.52711 11.3226 5.46533 11.3644 5.41337 11.4169C5.36142 11.4694 5.32031 11.5316 5.29241 11.6C5.26451 11.6684 5.25035 11.7416 5.25074 11.8155C5.25524 12.627 5.27474 13.3028 5.37599 13.8555C5.48099 14.424 5.67974 14.9078 6.07349 15.3015C6.52424 15.753 7.09349 15.9465 7.76849 16.038C8.41799 16.125 9.24524 16.125 10.2705 16.125H11.103C12.129 16.125 12.9555 16.125 13.6057 16.0373C14.2807 15.9472 14.8492 15.7523 15.3007 15.3015C15.7522 14.85 15.9457 14.2815 16.0372 13.6065C16.1242 12.9563 16.1242 12.129 16.1242 11.1038V5.02125C16.1242 3.996 16.1242 3.16875 16.0372 2.5185C15.9465 1.8435 15.7522 1.275 15.3007 0.8235C14.8492 0.372 14.2807 0.1785 13.6057 0.08775C12.9555 -1.11759e-08 12.1282 0 11.103 0H10.2705Z">
                                    </path>
                                    <path
                                        d="M0.5625 7.4993C0.413316 7.4993 0.270242 7.55856 0.164752 7.66405C0.0592632 7.76954 0 7.91261 0 8.0618C0 8.21098 0.0592632 8.35406 0.164752 8.45954C0.270242 8.56503 0.413316 8.6243 0.5625 8.6243H9.54225L8.0715 9.8843C8.01536 9.93236 7.96924 9.99101 7.93576 10.0569C7.90229 10.1228 7.88212 10.1946 7.87641 10.2683C7.86488 10.4171 7.91293 10.5644 8.01 10.6778C8.10707 10.7912 8.2452 10.8614 8.39401 10.8729C8.54282 10.8844 8.69012 10.8364 8.8035 10.7393L11.4285 8.4893C11.4903 8.43649 11.5398 8.37093 11.5738 8.29713C11.6078 8.22334 11.6254 8.14305 11.6254 8.0618C11.6254 7.98055 11.6078 7.90026 11.5738 7.82646C11.5398 7.75266 11.4903 7.6871 11.4285 7.6343L8.8035 5.3843C8.69012 5.28723 8.54282 5.23917 8.39401 5.25071C8.2452 5.26224 8.10707 5.33242 8.01 5.4458C7.91293 5.55918 7.86488 5.70647 7.87641 5.85528C7.88794 6.00409 7.95812 6.14223 8.0715 6.2393L9.5415 7.4993H0.5625Z">
                                    </path>
                                </svg>

                                <svg class="icon-second" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 17 17">
                                    <path
                                        d="M10.2705 0C9.24524 0 8.41799 -1.11759e-08 7.76774 0.08775C7.09274 0.17775 6.52424 0.37275 6.07274 0.8235C5.67974 1.21725 5.48024 1.701 5.37599 2.2695C5.27474 2.82225 5.25524 3.498 5.25074 4.3095C5.24994 4.45868 5.30845 4.60207 5.41337 4.70813C5.5183 4.81418 5.66106 4.8742 5.81024 4.875C5.95942 4.8758 6.10282 4.8173 6.20887 4.71237C6.31492 4.60744 6.37494 4.46468 6.37574 4.3155C6.38024 3.49575 6.40124 2.9145 6.48224 2.47275C6.56099 2.04825 6.68624 1.8015 6.86849 1.61925C7.07624 1.4115 7.36799 1.2765 7.91849 1.20225C8.48474 1.1265 9.23549 1.125 10.3117 1.125H11.0617C12.1387 1.125 12.8895 1.1265 13.4557 1.20225C14.0062 1.2765 14.2972 1.41225 14.5057 1.61925C14.7142 1.82625 14.8477 2.118 14.922 2.66925C14.9985 3.23475 14.9992 3.98625 14.9992 5.0625V11.0625C14.9992 12.1388 14.9985 12.8902 14.922 13.4565C14.8477 14.007 14.7127 14.298 14.505 14.5057C14.2972 14.7135 14.0062 14.8485 13.4557 14.9227C12.8895 14.9985 12.1387 15 11.0617 15H10.3117C9.23549 15 8.48474 14.9985 7.91774 14.9227C7.36799 14.8485 7.07624 14.7127 6.86849 14.5057C6.68624 14.3235 6.56099 14.0767 6.48224 13.6522C6.40124 13.2105 6.38024 12.6293 6.37574 11.8095C6.37535 11.7356 6.36041 11.6626 6.33177 11.5945C6.30314 11.5264 6.26138 11.4646 6.20887 11.4126C6.15636 11.3607 6.09413 11.3196 6.02573 11.2917C5.95733 11.2638 5.88411 11.2496 5.81024 11.25C5.73637 11.2504 5.6633 11.2653 5.59521 11.294C5.52711 11.3226 5.46533 11.3644 5.41337 11.4169C5.36142 11.4694 5.32031 11.5316 5.29241 11.6C5.26451 11.6684 5.25035 11.7416 5.25074 11.8155C5.25524 12.627 5.27474 13.3028 5.37599 13.8555C5.48099 14.424 5.67974 14.9078 6.07349 15.3015C6.52424 15.753 7.09349 15.9465 7.76849 16.038C8.41799 16.125 9.24524 16.125 10.2705 16.125H11.103C12.129 16.125 12.9555 16.125 13.6057 16.0373C14.2807 15.9472 14.8492 15.7523 15.3007 15.3015C15.7522 14.85 15.9457 14.2815 16.0372 13.6065C16.1242 12.9563 16.1242 12.129 16.1242 11.1038V5.02125C16.1242 3.996 16.1242 3.16875 16.0372 2.5185C15.9465 1.8435 15.7522 1.275 15.3007 0.8235C14.8492 0.372 14.2807 0.1785 13.6057 0.08775C12.9555 -1.11759e-08 12.1282 0 11.103 0H10.2705Z">
                                    </path>
                                    <path
                                        d="M0.5625 7.4993C0.413316 7.4993 0.270242 7.55856 0.164752 7.66405C0.0592632 7.76954 0 7.91261 0 8.0618C0 8.21098 0.0592632 8.35406 0.164752 8.45954C0.270242 8.56503 0.413316 8.6243 0.5625 8.6243H9.54225L8.0715 9.8843C8.01536 9.93236 7.96924 9.99101 7.93576 10.0569C7.90229 10.1228 7.88212 10.1946 7.87641 10.2683C7.86488 10.4171 7.91293 10.5644 8.01 10.6778C8.10707 10.7912 8.2452 10.8614 8.39401 10.8729C8.54282 10.8844 8.69012 10.8364 8.8035 10.7393L11.4285 8.4893C11.4903 8.43649 11.5398 8.37093 11.5738 8.29713C11.6078 8.22334 11.6254 8.14305 11.6254 8.0618C11.6254 7.98055 11.6078 7.90026 11.5738 7.82646C11.5398 7.75266 11.4903 7.6871 11.4285 7.6343L8.8035 5.3843C8.69012 5.28723 8.54282 5.23917 8.39401 5.25071C8.2452 5.26224 8.10707 5.33242 8.01 5.4458C7.91293 5.55918 7.86488 5.70647 7.87641 5.85528C7.88794 6.00409 7.95812 6.14223 8.0715 6.2393L9.5415 7.4993H0.5625Z">
                                    </path>
                                </svg>
                            </span>
                            </a>
                        </div> 
                        <!-- button end -->
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- header area two end-->
    <!-- Header area end -->

    <!-- Offcanvas area start -->
    @php
        $ocName = $entreprise?->sigle ?: ($entreprise?->name ?? 'CREDS');
        $ocLogo = collect([$entreprise?->logo_white])->first(fn ($f) => filled($f) && \Illuminate\Support\Facades\Storage::disk('public')->exists($f));
        $ocQuick = [
            ['bi-search', __('Recherche'), __('Axes & programmes'), route('navigation.axes-recherche')],
            ['bi-journal-richtext', __('Publications'), __('Articles & rapports'), route('navigation.articles')],
            ['bi-mortarboard', __('Formations'), __('Certificats & ateliers'), route('navigation.formations')],
            ['bi-briefcase', __('Expertise'), __('Études & audits'), route('navigation.etudes')],
            ['bi-newspaper', __('Actualités'), __('La vie du centre'), route('navigation.actualites')],
            ['bi-calendar-event', __('Agenda'), __('Événements à venir'), route('navigation.agenda')],
        ];
    @endphp
    <div class="fix">
        <div class="offcanvas-area cx-oc has-theme-green-two" data-lenis-prevent role="dialog" aria-modal="true" aria-label="{{ __('Menu du site') }}">
            <div class="cx-oc-bg" aria-hidden="true">
                <span class="cx-oc-orb cx-oc-orb--1"></span>
                <span class="cx-oc-orb cx-oc-orb--2"></span>
                <img class="cx-oc-mark" src="{{ asset('creds.png') }}" alt="">
            </div>

            <div class="cx-oc-inner">
                {{-- En-tête : logo + fermeture --}}
                <div class="cx-oc-top cx-oc-step" style="--i:0">
                    <a class="cx-oc-logo" href="{{ route('home') }}">
                        @if ($ocLogo)
                            <img src="{{ asset('storage/' . $ocLogo) }}" alt="{{ $ocName }}">
                        @else
                            <span class="cx-oc-logo-badge"><img src="{{ asset('creds.png') }}" alt=""></span>
                            <span class="cx-oc-logo-text">{{ $ocName }}<small>{{ __('Université de Kinshasa') }}</small></span>
                        @endif
                    </a>
                    <button class="offcanvas-close cx-oc-close" type="button" aria-label="{{ __('Fermer le menu') }}">
                        <span aria-hidden="true"></span><span aria-hidden="true"></span>
                    </button>
                </div>

                {{-- Accroche --}}
                <div class="cx-oc-hero cx-oc-step" style="--i:1">
                    <span class="cx-oc-eyebrow"><span class="cx-oc-dot"></span>{{ __('Centre de recherche — UNIKIN') }}</span>
                    <p class="cx-oc-title">{!! __('La science au service <em>des communautés</em>') !!}</p>
                    <p class="cx-oc-lead">{{ __(':name mène des activités de recherche, de formation et d’expertise pour contribuer au développement social et environnemental.', ['name' => $entreprise?->name ?? 'CREDS']) }}</p>
                </div>

                {{-- Menu (mobile, rempli par meanmenu) --}}
                <div class="mobile-menu cx-oc-step" style="--i:2">
                    <div class="rs-offcanvas-menu">
                        <nav></nav>
                    </div>
                </div>

                {{-- Accès rapides (grand écran) --}}
                <nav class="cx-oc-quick cx-oc-step" style="--i:2" aria-label="{{ __('Accès rapides') }}">
                    <p class="cx-oc-label">{{ __('Accès rapides') }}</p>
                    <ul>
                        @foreach ($ocQuick as $n => [$icon, $label, $hint, $url])
                            <li style="--j:{{ $n }}">
                                <a href="{{ $url }}">
                                    <span class="cx-oc-qi" aria-hidden="true"><i class="bi {{ $icon }}"></i></span>
                                    <span class="cx-oc-qt">{{ $label }}<small>{{ $hint }}</small></span>
                                    <i class="bi bi-arrow-up-right cx-oc-qa" aria-hidden="true"></i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>

                {{-- Carte d'engagement --}}
                <div class="cx-oc-cta cx-oc-step" style="--i:3">
                    <div>
                        <p class="cx-oc-cta-title">{{ __('Rejoignez le réseau du CREDS') }}</p>
                        <p class="cx-oc-cta-text">{{ __('Chercheurs, étudiants, institutions : contribuons ensemble à la recherche utile.') }}</p>
                    </div>
                    <div class="cx-oc-cta-actions">
                        <a class="cx-oc-btn cx-oc-btn--solid" href="{{ route('adhesion') }}"><i class="bi bi-person-plus" aria-hidden="true"></i>{{ __('Adhérer') }}</a>
                        <a class="cx-oc-btn" href="{{ route('contact') }}"><i class="bi bi-chat-dots" aria-hidden="true"></i>{{ __('Nous écrire') }}</a>
                    </div>
                </div>

                {{-- Coordonnées --}}
                @if (filled($entreprise?->address) || filled($entreprise?->phone) || filled($entreprise?->email))
                    <div class="cx-oc-contact cx-oc-step" style="--i:4">
                        <p class="cx-oc-label">{{ __('Coordonnées du CREDS') }}</p>
                        <ul>
                            @if (filled($entreprise?->address))
                                <li><span class="cx-oc-ci" aria-hidden="true"><i class="bi bi-geo-alt"></i></span><span>{{ $entreprise->address }}</span></li>
                            @endif
                            @if (filled($entreprise?->phone))
                                <li><span class="cx-oc-ci" aria-hidden="true"><i class="bi bi-telephone"></i></span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $entreprise->phone) }}">{{ $entreprise->phone }}</a></li>
                            @endif
                            @if (filled($entreprise?->email))
                                <li><span class="cx-oc-ci" aria-hidden="true"><i class="bi bi-envelope"></i></span><a href="mailto:{{ $entreprise->email }}">{{ $entreprise->email }}</a></li>
                            @endif
                        </ul>
                    </div>
                @endif

                <div class="cx-oc-foot cx-oc-step" style="--i:5">
                    @include('partials.social-links', ['class' => 'cx-oc-social', 'linkClass' => ''])
                    <span class="cx-oc-copy">© {{ date('Y') }} {{ $ocName }}</span>
                </div>
            </div>
        </div>
    </div>
    <style>
        /* ---------- Offcanvas CREDS ---------- */
        .offcanvas-area.cx-oc{width:min(520px,100%);inset-inline-end:-110%;background:var(--cx-green-deep);color:#e6efe9;box-shadow:-30px 0 80px -20px rgba(0,0,0,.55);transition:inset-inline-end .6s cubic-bezier(.77,0,.18,1);overflow-x:hidden}
        .offcanvas-area.cx-oc.info-open{inset-inline-end:0}
        .cx-oc-bg{position:absolute;inset:0;overflow:hidden;pointer-events:none;background:radial-gradient(120% 80% at 100% 0%,#1d6b4c 0%,rgba(29,107,76,0) 55%),linear-gradient(160deg,#0f3a2d 0%,#0a2219 100%)}
        .cx-oc-orb{position:absolute;border-radius:50%;filter:blur(60px);opacity:.55;animation:cxFloat 14s ease-in-out infinite}
        .cx-oc-orb--1{width:260px;height:260px;background:#22a160;top:-80px;right:-60px}
        .cx-oc-orb--2{width:220px;height:220px;background:var(--cx-yellow);bottom:10%;left:-120px;opacity:.18;animation-delay:-6s}
        .cx-oc-mark{position:absolute;right:-90px;bottom:-60px;width:380px;filter:brightness(0) invert(1);opacity:.05;transform:rotate(-12deg)}
        @keyframes cxFloat{0%,100%{transform:translate(0,0)}50%{transform:translate(-30px,40px)}}
        .cx-oc-inner{position:relative;z-index:1;min-height:100%;display:flex;flex-direction:column;gap:30px;padding:30px 36px 28px}

        /* cascade d'entrée */
        .cx-oc-step{opacity:0;transform:translateX(40px);transition:opacity .5s ease,transform .6s cubic-bezier(.2,.8,.2,1)}
        .cx-oc.info-open .cx-oc-step{opacity:1;transform:none;transition-delay:calc(.25s + var(--i) * .08s)}

        .cx-oc-top{display:flex;align-items:center;justify-content:space-between;gap:16px}
        .cx-oc-logo{display:flex;align-items:center;gap:12px;color:#fff}
        .cx-oc-logo img{max-height:52px;width:auto}
        .cx-oc-logo-badge{width:52px;height:52px;border-radius:var(--cx-r-md);background:#fff;display:grid;place-items:center;box-shadow:0 8px 24px -8px rgba(0,0,0,.5)}
        .cx-oc-logo-badge img{width:36px;height:auto}
        .cx-oc-logo-text{font-family:var(--rs-ff-title,inherit);font-size:22px;font-weight:700;line-height:1.1;color:#fff;display:flex;flex-direction:column}
        .cx-oc-logo-text small{font-family:var(--rs-ff-body,inherit);font-size:12px;font-weight:500;letter-spacing:.04em;color:rgba(230,239,233,.6);margin-top:3px}
        .cx-oc-close{position:relative;width:48px;height:48px;border-radius:50%;border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.06);backdrop-filter:blur(6px);cursor:pointer;transition:transform .4s ease,background .25s,border-color .25s;flex:0 0 auto}
        .cx-oc-close span{position:absolute;left:50%;top:50%;width:18px;height:2px;border-radius:2px;background:#fff;transform:translate(-50%,-50%) rotate(45deg)}
        .cx-oc-close span+span{transform:translate(-50%,-50%) rotate(-45deg)}
        .cx-oc-close:hover,.cx-oc-close:focus-visible{transform:rotate(90deg);background:var(--cx-yellow);border-color:var(--cx-yellow)}
        .cx-oc-close:hover span,.cx-oc-close:focus-visible span{background:var(--cx-green-deep)}

        .cx-oc-eyebrow{display:inline-flex;align-items:center;gap:8px;padding:6px 12px;border-radius:var(--cx-r-pill);background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);font-size:12px;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:#bfe6cf}
        .cx-oc-dot{width:7px;height:7px;border-radius:50%;background:var(--cx-green-light);box-shadow:0 0 0 0 rgba(61,220,132,.7);animation:cxPulse 2s infinite}
        @keyframes cxPulse{70%{box-shadow:0 0 0 8px rgba(61,220,132,0)}100%{box-shadow:0 0 0 0 rgba(61,220,132,0)}}
        .cx-oc-title{font-family:var(--rs-ff-title,inherit);font-size:34px;line-height:1.15;font-weight:700;color:#fff;margin:16px 0 12px}
        .cx-oc-title em{font-style:normal;background:linear-gradient(90deg,var(--cx-green-light),var(--cx-yellow));-webkit-background-clip:text;background-clip:text;color:transparent}
        .cx-oc-lead{margin:0;font-size:15px;line-height:1.7;color:rgba(230,239,233,.72)}
        .cx-oc-label{margin:0 0 14px;font-size:12px;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:rgba(230,239,233,.5);display:flex;align-items:center;gap:10px}
        .cx-oc-label::after{content:"";flex:1;height:1px;background:linear-gradient(90deg,rgba(255,255,255,.15),transparent)}

        .cx-oc-quick ul{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:10px}
        .cx-oc-quick a{position:relative;display:flex;align-items:center;gap:12px;padding:14px;border-radius:var(--cx-r-md);background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);color:#fff;overflow:hidden;transition:background .3s,border-color .3s,transform .3s}
        .cx-oc-quick a::before{content:"";position:absolute;inset:0;background:linear-gradient(135deg,rgba(61,220,132,.22),rgba(244,180,0,.12));opacity:0;transition:opacity .3s}
        .cx-oc-quick a:hover{border-color:rgba(61,220,132,.45);transform:translateY(-3px)}
        .cx-oc-quick a:hover::before{opacity:1}
        .cx-oc-qi{position:relative;flex:0 0 40px;height:40px;border-radius:var(--cx-r-sm);display:grid;place-items:center;background:rgba(61,220,132,.14);color:var(--cx-green-light);font-size:18px;transition:background .3s,color .3s}
        .cx-oc-quick a:hover .cx-oc-qi{background:var(--cx-green-light);color:var(--cx-green-deep)}
        .cx-oc-qt{position:relative;display:flex;flex-direction:column;font-size:15px;font-weight:600;line-height:1.2;min-width:0}
        .cx-oc-qt small{font-size:12px;font-weight:400;color:rgba(230,239,233,.55);margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .cx-oc-qa{position:absolute;top:10px;right:10px;font-size:12px;opacity:0;transform:translate(-4px,4px);transition:.3s}
        .cx-oc-quick a:hover .cx-oc-qa{opacity:.8;transform:none}

        .cx-oc-cta{position:relative;padding:22px;border-radius:var(--cx-r-md);background:linear-gradient(135deg,var(--cx-yellow) 0%,#f7c948 100%);color:var(--cx-ink);display:flex;flex-direction:column;gap:16px;overflow:hidden;box-shadow:0 20px 40px -18px rgba(244,180,0,.6)}
        .cx-oc-cta::after{content:"";position:absolute;width:160px;height:160px;border-radius:50%;border:28px solid rgba(255,255,255,.18);right:-60px;top:-60px}
        .cx-oc-cta-title{position:relative;margin:0 0 4px;font-family:var(--rs-ff-title,inherit);font-size:20px;font-weight:700;color:var(--cx-ink)}
        .cx-oc-cta-text{position:relative;margin:0;font-size:14px;line-height:1.55;color:rgba(20,35,28,.78)}
        .cx-oc-cta-actions{position:relative;display:flex;flex-wrap:wrap;gap:10px}
        .cx-oc-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:var(--cx-r-pill);font-size:14px;font-weight:600;color:var(--cx-ink);border:1.5px solid rgba(20,35,28,.35);transition:.25s}
        .cx-oc-btn:hover{background:var(--cx-ink);color:#fff;border-color:var(--cx-ink)}
        .cx-oc-btn--solid{background:var(--cx-green-deep);color:#fff;border-color:var(--cx-green-deep)}
        .cx-oc-btn--solid:hover{background:#fff;color:var(--cx-green-deep);border-color:#fff}

        .cx-oc-contact ul{list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:12px}
        .cx-oc-contact li{display:flex;align-items:center;gap:12px;font-size:14px;color:rgba(230,239,233,.82);word-break:break-word}
        .cx-oc-contact a{color:inherit;transition:color .2s}
        .cx-oc-contact a:hover{color:var(--cx-green-light)}
        .cx-oc-ci{flex:0 0 36px;height:36px;border-radius:50%;display:grid;place-items:center;border:1px solid rgba(255,255,255,.14);color:var(--cx-green-light);font-size:15px}

        .cx-oc-foot{margin-top:auto;padding-top:20px;border-top:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
        .cx-oc-social{display:flex;flex-wrap:wrap;gap:8px}
        .cx-oc-social a{width:38px;height:38px;border-radius:50%;display:grid;place-items:center;background:rgba(255,255,255,.07);color:#fff;font-size:16px;transition:.25s}
        .cx-oc-social a:hover{background:var(--cx-green-light);color:var(--cx-green-deep);transform:translateY(-3px)}
        .cx-oc-copy{font-size:12px;color:rgba(230,239,233,.45)}

        /* Menu mobile (meanmenu) sur fond sombre */
        .cx-oc .mobile-menu:empty,.cx-oc .mobile-menu .mean-container:empty{display:none}
        .cx-oc .mean-container .mean-bar{background:transparent;padding:0;min-height:0}
        .cx-oc .mean-container .mean-nav{background:transparent;margin-top:0}
        .cx-oc .mean-container .mean-nav ul li{border:0}
        .cx-oc .mean-container .mean-nav > ul > li{border-bottom:1px solid rgba(255,255,255,.08)}
        .cx-oc .mean-container .mean-nav ul li a,.cx-oc .mean-container .mean-nav ul li span{color:#fff;font-size:18px;font-weight:600;padding:15px 0;border-top:0;background:transparent}
        .cx-oc .mean-container .mean-nav ul li ul li a{font-size:15px;font-weight:500;color:rgba(230,239,233,.75);padding:10px 0 10px 16px;border-left:2px solid rgba(61,220,132,.25)}
        .cx-oc .mean-container .mean-nav ul li a:hover,.cx-oc .mean-container .mean-nav ul li.dropdown-opened > a{color:var(--cx-green-light)}
        .cx-oc.offcanvas-area .mean-container .mean-nav ul li.active > a,.cx-oc.offcanvas-area .mean-container .mean-nav ul li a.active{color:var(--cx-yellow)}
        .cx-oc .mean-container .mean-nav ul li a.mean-expand,.cx-oc .mean-container .mean-nav ul li span.mean-expand{width:34px;height:34px;top:11px!important;right:0;margin:0!important;line-height:1;padding:0!important;border-radius:50%;border:1px solid rgba(255,255,255,.18)!important;background:transparent!important;color:#fff;display:grid;place-items:center}
        .cx-oc .mean-container .mean-nav ul li.dropdown-opened > a.mean-expand.mean-clicked,.cx-oc .mean-container .mean-nav ul li a.mean-expand:hover{background:var(--cx-green-light)!important;border-color:var(--cx-green-light)!important;color:var(--cx-green-deep)}

        /* Le menu mobile remplace les accès rapides sous 1200 px */
        @media (max-width:1199px){.cx-oc-quick{display:none}}
        @media (min-width:1200px){.cx-oc .mobile-menu{display:none}}
        @media (max-width:575px){.cx-oc-inner{padding:22px 20px 24px;gap:24px}.cx-oc-title{font-size:27px}.cx-oc-mark{width:280px}}
        @media (prefers-reduced-motion:reduce){.cx-oc-step,.offcanvas-area.cx-oc{transition:none}.cx-oc-orb,.cx-oc-dot{animation:none}}

        /* Fond flouté derrière le panneau */
        .offcanvas-overlay.overlay-open{background:rgba(6,24,18,.55);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px)}
    </style>
    <div class="offcanvas-overlay"></div>
    <div class="offcanvas-overlay-white"></div>
    <!-- Offcanvas area end -->
</div>
