<style>
    .creds-mega-menu .rs-menu-item > .title {
        text-transform: uppercase !important;
        font-weight: 700 !important;
    }
</style>

<ul class="multipage-menu creds-navbar">
<li @if(request()->routeIs('home')) class="active" @endif>
    <a href="{{ route('home') }}">Accueil</a>
</li>
<!-- 1. LE CREDS -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">Le CREDS</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Identité</a>
            <ul>
                <li><a href="{{ route('presentation') }}">Présentation</a></li>
                <li><a href="{{ route('vision') }}">Vision</a></li>
                <li><a href="{{ route('mission') }}">Mission</a></li>
                <li><a href="{{ route('historique') }}">Historique</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Institution</a>
            <ul>
                <li><a href="{{ route('ancrage-unikin') }}">Ancrage UNIKIN</a></li>
                <li><a href="{{ route('gouvernance') }}">Gouvernance</a></li>
                <li><a href="{{ route('equipe') }}">Équipe</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Partenariats</a>
            <ul>
                <li><a href="{{ route('universites') }}">Universités</a></li>
                <li><a href="{{ route('centres') }}">Centres</a></li>
                <li><a href="{{ route('institutions') }}">Institutions</a></li>
                <li><a href="{{ route('ong') }}">ONG</a></li>
                <li><a href="{{ route('bailleurs') }}">Bailleurs</a></li>
                <li><a href="{{ route('secteur-prive') }}">Secteur privé</a></li>
                <li><a href="{{ route('reseaux') }}">Réseaux</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- 2. RECHERCHE & FORMATION -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">Recherche &amp; Formation</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Programmes de recherche</a>
            <ul>
                <li><a href="{{ route('navigation.axes-recherche') }}">Axes</a></li>
                <li><a href="{{ route('navigation.programmes') }}">8 programmes</a></li>
                <li><a href="{{ route('navigation.projets') }}">Projets</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Acteurs &amp; Infrastructures</a>
            <ul>
                <li><a href="{{ route('navigation.equipes-recherche') }}">Équipes</a></li>
                <li><a href="{{ route('navigation.chercheurs') }}">Chercheurs</a></li>
                <li><a href="{{ route('navigation.observatoires') }}">Observatoires</a></li>
                <li><a href="{{ route('navigation.donnees') }}">Données</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Formation &amp; Parcours</a>
            <ul>
                <li><a href="{{ route('navigation.formations') }}">Formations</a></li>
                <li><a href="{{ route('navigation.certificats') }}">Certificats</a></li>
                <li><a href="{{ route('navigation.mentorat') }}">Mentorat</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Activités pédagogiques</a>
            <ul>
                <li><a href="{{ route('navigation.ateliers') }}">Ateliers</a></li>
                <li><a href="{{ route('navigation.seminaires') }}">Séminaires</a></li>
                <li><a href="{{ route('navigation.ecoles-terrain') }}">Écoles de terrain</a></li>
                <li><a href="{{ route('navigation.webinaires') }}">Webinaires</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- 3. EXPERTISE & IMPACT -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">Expertise &amp; Impact</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Expertise &amp; Services</a>
            <ul>
                <li><a href="{{ route('navigation.etudes') }}">Études</a></li>
                <li><a href="{{ route('navigation.audits') }}">Audits</a></li>
                <li><a href="{{ route('navigation.evaluation') }}">Évaluation</a></li>
                <li><a href="{{ route('navigation.appui-technique') }}">Appui technique</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Thématiques d'intervention</a>
            <ul>
                <li><a href="{{ route('navigation.sauvegardes') }}">Sauvegardes</a></li>
                <li><a href="{{ route('navigation.dechets') }}">Déchets</a></li>
                <li><a href="{{ route('navigation.climat') }}">Climat</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Impact &amp; Communautés</a>
            <ul>
                <li><a href="{{ route('navigation.recherche-action') }}">Recherche-action</a></li>
                <li><a href="{{ route('navigation.savoirs-endogenes') }}">Savoirs endogènes</a></li>
                <li><a href="{{ route('navigation.sensibilisation') }}">Sensibilisation</a></li>
                <li><a href="{{ route('navigation.politiques-publiques') }}">Politiques publiques</a></li>
                <li><a href="{{ route('navigation.histoires-impact') }}">Histoires d’impact</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- 4. PUBLICATIONS, RESSOURCES & ACTUALITÉS -->
<li class="menu-item-has-children rs-mega-menu">
    <a href="javascript:void(0)">Publications &amp; Actualités</a>
    <ul class="mega-menu mega-grid creds-mega-menu">
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Publications scientifiques</a>
            <ul>
                <li><a href="{{ route('navigation.articles') }}">Articles</a></li>
                <li><a href="{{ route('navigation.ouvrages') }}">Ouvrages</a></li>
                <li><a href="{{ route('navigation.revue') }}">Revue</a></li>
                <li><a href="{{ route('navigation.actes') }}">Actes</a></li>
                <li><a href="{{ route('navigation.rapports') }}">Rapports</a></li>
                <li><a href="{{ route('navigation.working-papers') }}">Working Papers</a></li>
                <li><a href="{{ route('navigation.policy-briefs') }}">Policy Briefs</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Ressources &amp; Outils</a>
            <ul>
                <li><a href="{{ route('navigation.bibliotheque') }}">Bibliothèque</a></li>
                <li><a href="{{ route('navigation.documents') }}">Documents</a></li>
                <li><a href="{{ route('navigation.rapports-annuels') }}">Rapports annuels</a></li>
                <li><a href="{{ route('navigation.donnees') }}">Données</a></li>
                <li><a href="{{ route('navigation.newsletter') }}">Newsletter</a></li>
                <li><a href="{{ route('navigation.faq') }}">FAQ</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Actualités &amp; Événements</a>
            <ul>
                <li><a href="{{ route('navigation.actualites') }}">Actualités</a></li>
                <li><a href="{{ route('navigation.agenda') }}">Agenda</a></li>
                <li><a href="{{ route('navigation.conferences') }}">Conférences</a></li>
                <li><a href="{{ route('navigation.congres') }}">Congrès</a></li>
                <li><a href="{{ route('navigation.medias') }}">Médias</a></li>
                <li><a href="{{ route('navigation.galerie') }}">Galerie</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Opportunités &amp; Carrières</a>
            <ul>
                <li><a href="{{ route('navigation.bourses') }}">Bourses</a></li>
                <li><a href="{{ route('navigation.stages') }}">Stages</a></li>
                <li><a href="{{ route('navigation.fellowships') }}">Fellowships</a></li>
                <li><a href="{{ route('navigation.appels-projets') }}">Appels à projets</a></li>
                <li><a href="{{ route('navigation.appels-communications') }}">Appels à communications</a></li>
                <li><a href="{{ route('navigation.carrieres') }}">Carrières</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- CONTACT -->
<li @if(request()->routeIs('contact')) class="active" @endif>
    <a href="{{ route('contact') }}">Contact</a>
</li>
                   
                               
                            </ul>