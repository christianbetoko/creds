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
                <li><a href="presentation.html">Présentation</a></li>
                <li><a href="vision.html">Vision</a></li>
                <li><a href="mission.html">Mission</a></li>
                <li><a href="historique.html">Historique</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Institution</a>
            <ul>
                <li><a href="ancrage-unikin.html">Ancrage UNIKIN</a></li>
                <li><a href="gouvernance.html">Gouvernance</a></li>
                <li><a href="equipe.html">Équipe</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Partenariats</a>
            <ul>
                <li><a href="universites.html">Universités</a></li>
                <li><a href="centres.html">Centres</a></li>
                <li><a href="institutions.html">Institutions</a></li>
                <li><a href="ong.html">ONG</a></li>
                <li><a href="bailleurs.html">Bailleurs</a></li>
                <li><a href="secteur-prive.html">Secteur privé</a></li>
                <li><a href="reseaux.html">Réseaux</a></li>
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
                <li><a href="axes-recherche.html">Axes</a></li>
                <li><a href="programmes.html">8 programmes</a></li>
                <li><a href="projets.html">Projets</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Acteurs &amp; Infrastructures</a>
            <ul>
                <li><a href="equipes-recherche.html">Équipes</a></li>
                <li><a href="chercheurs.html">Chercheurs</a></li>
                <li><a href="observatoires.html">Observatoires</a></li>
                <li><a href="donnees.html">Données</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Formation &amp; Parcours</a>
            <ul>
                <li><a href="formations.html">Formations</a></li>
                <li><a href="certificats.html">Certificats</a></li>
                <li><a href="mentorat.html">Mentorat</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Activités pédagogiques</a>
            <ul>
                <li><a href="ateliers.html">Ateliers</a></li>
                <li><a href="seminaires.html">Séminaires</a></li>
                <li><a href="ecoles-terrain.html">Écoles de terrain</a></li>
                <li><a href="webinaires.html">Webinaires</a></li>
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
                <li><a href="etudes.html">Études</a></li>
                <li><a href="audits.html">Audits</a></li>
                <li><a href="evaluation.html">Évaluation</a></li>
                <li><a href="appui-technique.html">Appui technique</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Thématiques d'intervention</a>
            <ul>
                <li><a href="sauvegardes.html">Sauvegardes</a></li>
                <li><a href="dechets.html">Déchets</a></li>
                <li><a href="climat.html">Climat</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Impact &amp; Communautés</a>
            <ul>
                <li><a href="recherche-action.html">Recherche-action</a></li>
                <li><a href="savoirs-endogenes.html">Savoirs endogènes</a></li>
                <li><a href="sensibilisation.html">Sensibilisation</a></li>
                <li><a href="politiques-publiques.html">Politiques publiques</a></li>
                <li><a href="histoires-impact.html">Histoires d’impact</a></li>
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
                <li><a href="articles.html">Articles</a></li>
                <li><a href="ouvrages.html">Ouvrages</a></li>
                <li><a href="revue.html">Revue</a></li>
                <li><a href="actes.html">Actes</a></li>
                <li><a href="rapports.html">Rapports</a></li>
                <li><a href="working-papers.html">Working Papers</a></li>
                <li><a href="policy-briefs.html">Policy Briefs</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Ressources &amp; Outils</a>
            <ul>
                <li><a href="bibliotheque.html">Bibliothèque</a></li>
                <li><a href="documents.html">Documents</a></li>
                <li><a href="rapports-annuels.html">Rapports annuels</a></li>
                <li><a href="donnees.html">Données</a></li>
                <li><a href="newsletter.html">Newsletter</a></li>
                <li><a href="faq.html">FAQ</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Actualités &amp; Événements</a>
            <ul>
                <li><a href="actualites.html">Actualités</a></li>
                <li><a href="agenda.html">Agenda</a></li>
                <li><a href="conferences.html">Conférences</a></li>
                <li><a href="congres.html">Congrès</a></li>
                <li><a href="medias.html">Médias</a></li>
                <li><a href="galerie.html">Galerie</a></li>
            </ul>
        </li>
        <li class="rs-menu-item">
            <a href="javascript:void(0)" class="title">Opportunités &amp; Carrières</a>
            <ul>
                <li><a href="bourses.html">Bourses</a></li>
                <li><a href="stages.html">Stages</a></li>
                <li><a href="fellowships.html">Fellowships</a></li>
                <li><a href="appels-projets.html">Appels à projets</a></li>
                <li><a href="appels-communications.html">Appels à communications</a></li>
                <li><a href="carrieres.html">Carrières</a></li>
            </ul>
        </li>
    </ul>
</li>

<!-- CONTACT -->
<li @if(request()->routeIs('contact')) class="active" @endif>
    <a href="{{ route('contact') }}">Contact</a>
</li>
                   
                               
                            </ul>