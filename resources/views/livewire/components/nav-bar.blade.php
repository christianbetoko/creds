<style>
    .creds-mega-menu .rs-menu-item > .title {
        text-transform: uppercase !important;
        font-weight: 700 !important;
    }
</style>

<ul class="multipage-menu creds-navbar">
<li @if(request()->routeIs('home')) class="active" @endif>
    <a href="{{ route('home') }}">{{ __('Accueil') }}</a>
</li>
<!-- 1. LE CREDS -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">{{ __('Le CREDS') }}</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Identité') }}</a>
            <ul>
                <li><a href="{{ route('presentation') }}">{{ __('Présentation') }}</a></li>
                <li><a href="{{ route('vision') }}">{{ __('Vision') }}</a></li>
                <li><a href="{{ route('mission') }}">{{ __('Mission') }}</a></li>
                <li><a href="{{ route('historique') }}">{{ __('Historique') }}</a></li>
                <li><a href="{{ route('pertinence-rdc') }}">{{ __('Pertinence pour la RDC') }}</a></li>
                <li><a href="{{ route('programme-action') }}">{{ __('Programme d’action 2026–2030') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Institution') }}</a>
            <ul>
                <li><a href="{{ route('ancrage-unikin') }}">{{ __('Ancrage UNIKIN') }}</a></li>
                <li><a href="{{ route('gouvernance') }}">{{ __('Gouvernance') }}</a></li>
                <li><a href="{{ route('conseil-scientifique') }}">{{ __('Conseil scientifique') }}</a></li>
                <li><a href="{{ route('equipe') }}">{{ __('Équipe') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Partenariats') }}</a>
            <ul>
                <li><a href="{{ route('universites') }}">{{ __('Universités') }}</a></li>
                <li><a href="{{ route('centres') }}">{{ __('Centres') }}</a></li>
                <li><a href="{{ route('institutions') }}">{{ __('Institutions') }}</a></li>
                <li><a href="{{ route('ong') }}">{{ __('ONG') }}</a></li>
                <li><a href="{{ route('bailleurs') }}">{{ __('Bailleurs') }}</a></li>
                <li><a href="{{ route('secteur-prive') }}">{{ __('Secteur privé') }}</a></li>
                <li><a href="{{ route('reseaux') }}">{{ __('Réseaux') }}</a></li>
                <li><a href="{{ route('mobilisation-ressources') }}">{{ __('Mobilisation des ressources') }}</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- 2. RECHERCHE & FORMATION -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">{{ __('Recherche & Formation') }}</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Programmes de recherche') }}</a>
            <ul>
                <li><a href="{{ route('navigation.axes-recherche') }}">{{ __('Axes') }}</a></li>
                <li><a href="{{ route('navigation.programmes') }}">{{ __('8 programmes') }}</a></li>
                <li><a href="{{ route('navigation.projets') }}">{{ __('Projets') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Acteurs & Infrastructures') }}</a>
            <ul>
                <li><a href="{{ route('navigation.equipes-recherche') }}">{{ __('Équipes') }}</a></li>
                <li><a href="{{ route('navigation.chercheurs') }}">{{ __('Chercheurs') }}</a></li>
                <li><a href="{{ route('navigation.observatoires') }}">{{ __('Observatoires') }}</a></li>
                <li><a href="{{ route('navigation.donnees') }}">{{ __('Données') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Formation & Parcours') }}</a>
            <ul>
                <li><a href="{{ route('navigation.formations') }}">{{ __('Formations') }}</a></li>
                <li><a href="{{ route('navigation.certificats') }}">{{ __('Certificats') }}</a></li>
                <li><a href="{{ route('navigation.mentorat') }}">{{ __('Mentorat') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Activités pédagogiques') }}</a>
            <ul>
                <li><a href="{{ route('navigation.ateliers') }}">{{ __('Ateliers') }}</a></li>
                <li><a href="{{ route('navigation.seminaires') }}">{{ __('Séminaires') }}</a></li>
                <li><a href="{{ route('navigation.ecoles-terrain') }}">{{ __('Écoles de terrain') }}</a></li>
                <li><a href="{{ route('navigation.webinaires') }}">{{ __('Webinaires') }}</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- 3. EXPERTISE & IMPACT -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">{{ __('Expertise & Impact') }}</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Expertise & Services') }}</a>
            <ul>
                <li><a href="{{ route('navigation.etudes') }}">{{ __('Études') }}</a></li>
                <li><a href="{{ route('navigation.audits') }}">{{ __('Audits') }}</a></li>
                <li><a href="{{ route('navigation.evaluation') }}">{{ __('Évaluation') }}</a></li>
                <li><a href="{{ route('navigation.appui-technique') }}">{{ __('Appui technique') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Thématiques d\'intervention') }}</a>
            <ul>
                <li><a href="{{ route('navigation.sauvegardes') }}">{{ __('Sauvegardes') }}</a></li>
                <li><a href="{{ route('navigation.dechets') }}">{{ __('Déchets') }}</a></li>
                <li><a href="{{ route('navigation.climat') }}">{{ __('Climat') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Impact & Communautés') }}</a>
            <ul>
                <li><a href="{{ route('impact') }}">{{ __('Impact & indicateurs') }}</a></li>
                <li><a href="{{ route('navigation.recherche-action') }}">{{ __('Recherche-action') }}</a></li>
                <li><a href="{{ route('navigation.savoirs-endogenes') }}">{{ __('Savoirs endogènes') }}</a></li>
                <li><a href="{{ route('navigation.sensibilisation') }}">{{ __('Sensibilisation') }}</a></li>
                <li><a href="{{ route('navigation.politiques-publiques') }}">{{ __('Politiques publiques') }}</a></li>
                <li><a href="{{ route('navigation.histoires-impact') }}">{{ __('Histoires d’impact') }}</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- 4. PUBLICATIONS, RESSOURCES & ACTUALITÉS -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">{{ __('Publications & Actualités') }}</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Publications scientifiques') }}</a>
            <ul>
                <li><a href="{{ route('navigation.articles') }}">{{ __('Articles') }}</a></li>
                <li><a href="{{ route('navigation.ouvrages') }}">{{ __('Ouvrages') }}</a></li>
                <li><a href="{{ route('navigation.revue') }}">{{ __('Revue') }}</a></li>
                <li><a href="{{ route('navigation.actes') }}">{{ __('Actes') }}</a></li>
                <li><a href="{{ route('navigation.rapports') }}">{{ __('Rapports') }}</a></li>
                <li><a href="{{ route('navigation.working-papers') }}">{{ __('Working Papers') }}</a></li>
                <li><a href="{{ route('navigation.policy-briefs') }}">{{ __('Policy Briefs') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Ressources & Outils') }}</a>
            <ul>
                <li><a href="{{ route('navigation.bibliotheque') }}">{{ __('Bibliothèque') }}</a></li>
                <li><a href="{{ route('navigation.documents') }}">{{ __('Documents') }}</a></li>
                <li><a href="{{ route('rapport-annuel') }}">{{ __('Rapport annuel & transparence') }}</a></li>
                <li><a href="{{ route('navigation.donnees') }}">{{ __('Données') }}</a></li>
                <li><a href="{{ route('navigation.newsletter') }}">{{ __('Newsletter') }}</a></li>
                <li><a href="{{ route('navigation.faq') }}">{{ __('FAQ') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Actualités & Événements') }}</a>
            <ul>
                <li><a href="{{ route('navigation.actualites') }}">{{ __('Actualités') }}</a></li>
                <li><a href="{{ route('navigation.agenda') }}">{{ __('Agenda') }}</a></li>
                <li><a href="{{ route('navigation.conferences') }}">{{ __('Conférences') }}</a></li>
                <li><a href="{{ route('navigation.congres') }}">{{ __('Congrès') }}</a></li>
                <li><a href="{{ route('navigation.medias') }}">{{ __('Médias') }}</a></li>
                <li><a href="{{ route('navigation.galerie') }}">{{ __('Galerie') }}</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">{{ __('Opportunités & Carrières') }}</a>
            <ul>
                <li><a href="{{ route('navigation.bourses') }}">{{ __('Bourses') }}</a></li>
                <li><a href="{{ route('navigation.stages') }}">{{ __('Stages') }}</a></li>
                <li><a href="{{ route('navigation.fellowships') }}">{{ __('Fellowships') }}</a></li>
                <li><a href="{{ route('navigation.appels-projets') }}">{{ __('Appels à projets') }}</a></li>
                <li><a href="{{ route('navigation.appels-communications') }}">{{ __('Appels à communications') }}</a></li>
                <li><a href="{{ route('navigation.carrieres') }}">{{ __('Carrières') }}</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- CONTACT -->
<li @if(request()->routeIs('contact')) class="active" @endif>
    <a href="{{ route('contact') }}">{{ __('Contact') }}</a>
</li>
                   
                               
                            </ul>