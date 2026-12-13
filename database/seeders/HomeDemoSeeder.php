<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Project;
use App\Models\Publication;
use App\Models\PublicationType;
use App\Models\Stat;
use Illuminate\Database\Seeder;

/**
 * Données pour prévisualiser la page d'accueil.
 *
 *  - Les 8 programmes scientifiques sont ceux du cahier des charges (PAGE 15) : à garder.
 *  - Tout le reste (chiffres, projets, publications, événements, actualités, partenaires)
 *    est fictif. Ces fiches ont un slug qui commence par « demo- » et se suppriment avec :
 *        php artisan db:seed --class=HomeDemoCleanupSeeder
 *
 * Relançable sans créer de doublons :  php artisan db:seed --class=HomeDemoSeeder
 */
class HomeDemoSeeder extends Seeder
{
    public const STAT_TITLES = [
        'Projets de recherche',
        'Publications',
        'Chercheurs',
        'Personnes formées',
        'Partenaires',
    ];

    public function run(): void
    {
        $programs = $this->programs();
        $this->stats();
        $this->projects($programs);
        $this->publications();
        $this->events();
        $this->articles();
        $this->partners();
    }

    /** Les 8 programmes du cahier des charges. */
    private function programs(): array
    {
        $items = [
            1 => ['Gouvernance environnementale et développement territorial', 'Analyser les politiques, institutions et pratiques de gestion de l’environnement et leurs effets sur le développement des territoires.'],
            2 => ['Environnement urbain et gestion durable des déchets', 'Comprendre les filières de déchets à Kinshasa et proposer des modèles de gestion durables, inclusifs et adaptés au contexte urbain.'],
            3 => ['Pollution, santé environnementale et qualité de vie', 'Mesurer les pollutions et leurs effets sanitaires, et construire des indicateurs de santé environnementale.'],
            4 => ['Participation citoyenne et cohésion sociale', 'Étudier les dynamiques communautaires et la participation des citoyens aux décisions environnementales.'],
            5 => ['Gestion sociale des projets et sauvegardes environnementales', 'Accompagner les projets dans l’application des normes de sauvegarde environnementale et sociale.'],
            6 => ['Changements climatiques et résilience urbaine', 'Évaluer la vulnérabilité des villes aux risques climatiques et renforcer leur capacité d’adaptation.'],
            7 => ['Savoirs endogènes et innovation sociale', 'Documenter et valoriser les savoirs locaux comme leviers d’innovation et de durabilité.'],
            8 => ['Éducation environnementale et changement comportemental', 'Concevoir et évaluer des dispositifs d’éducation favorisant des comportements respectueux de l’environnement.'],
        ];

        $programs = [];
        foreach ($items as $number => [$title, $summary]) {
            $program = Program::firstOrNew(['number' => $number]);
            $program->fill([
                'title' => $program->title ?: $title,
                'summary' => $program->summary ?: $summary,
                'sort_order' => $number,
                'is_published' => true,
            ])->save();
            $programs[$number] = $program;
        }

        return $programs;
    }

    private function stats(): void
    {
        // On ne touche pas aux chiffres déjà saisis dans l'admin.
        if (Stat::where('link', 'not like', '%#demo')->orWhereNull('link')->exists()) {
            return;
        }

        $values = [
            ['ri-flask-line', 12, 'navigation.projets'],
            ['ri-book-open-line', 35, 'navigation.articles'],
            ['ri-user-star-line', 14, 'navigation.chercheurs'],
            ['ri-graduation-cap-line', 420, 'navigation.formations'],
            ['ri-shake-hands-line', 9, 'navigation.universites'],
        ];

        foreach (self::STAT_TITLES as $i => $title) {
            [$icon, $number, $route] = $values[$i];
            Stat::updateOrCreate(['title' => $title], [
                'icon' => $icon,
                'number' => $number,
                'link' => route($route, absolute: false).'#demo',
                'status' => true,
            ]);
        }
    }

    private function projects(array $programs): void
    {
        $items = [
            ['demo-cartographie-depots-sauvages-kinshasa', 2, 'Cartographie des dépôts sauvages de déchets à Kinshasa', 'ongoing', 'Kinshasa — Lemba, Limete, Ngaba', 'Recensement géolocalisé des dépôts sauvages et analyse des pratiques des ménages pour orienter les politiques municipales d’assainissement.', '-8 months', '+10 months', true],
            ['demo-qualite-air-sante-respiratoire', 3, 'Qualité de l’air et santé respiratoire en milieu urbain', 'ongoing', 'Kinshasa', 'Mesure des particules fines dans plusieurs communes et mise en relation avec les données de consultation des centres de santé.', '-4 months', '+14 months', true],
            ['demo-resilience-quartiers-inondations', 6, 'Résilience des quartiers face aux inondations', 'upcoming', 'Kinshasa — bassin de la N’djili', 'Diagnostic participatif de la vulnérabilité aux inondations et co-construction de plans d’adaptation avec les comités de quartier.', '+2 months', '+20 months', true],
            ['demo-savoirs-locaux-gestion-forets', 7, 'Savoirs locaux et gestion communautaire des forêts', 'completed', 'Province du Kwilu', 'Documentation des pratiques traditionnelles de gestion forestière et de leur articulation avec les règles formelles.', '-30 months', '-6 months', false],
        ];

        foreach ($items as [$slug, $prog, $title, $status, $location, $summary, $start, $end, $featured]) {
            Project::updateOrCreate(['slug' => $slug], [
                'program_id' => $programs[$prog]->id,
                'title' => $title,
                'status' => $status,
                'location' => $location,
                'summary' => $summary,
                'context' => $summary,
                'start_date' => now()->modify($start)->startOfMonth(),
                'end_date' => now()->modify($end)->startOfMonth(),
                'is_featured' => $featured,
                'is_published' => true,
            ]);
        }
    }

    private function publications(): void
    {
        $types = PublicationType::pluck('id', 'slug');

        $items = [
            ['demo-gestion-dechets-menagers-kinshasa', 'articles', 'Gestion des déchets ménagers à Kinshasa : pratiques, acteurs et perspectives', 'Équipe CREDS', 2026, 'Analyse des pratiques de collecte et d’élimination des déchets ménagers et des rôles des acteurs publics, privés et communautaires.', 'déchets, Kinshasa, assainissement'],
            ['demo-policy-brief-sauvegardes', 'policy-briefs', 'Renforcer les sauvegardes environnementales et sociales des projets urbains', 'Équipe CREDS', 2026, 'Recommandations aux décideurs pour une meilleure prise en compte des impacts sociaux dans les projets d’infrastructures.', 'sauvegardes, politiques publiques'],
            ['demo-working-paper-savoirs-endogenes', 'working-papers', 'Savoirs endogènes et adaptation au changement climatique en RDC', 'Équipe CREDS', 2025, 'Document de travail sur la contribution des savoirs locaux aux stratégies d’adaptation des communautés rurales et périurbaines.', 'savoirs endogènes, climat'],
        ];

        foreach ($items as $i => [$slug, $type, $title, $authors, $year, $abstract, $keywords]) {
            Publication::updateOrCreate(['slug' => $slug], [
                'publication_type_id' => $types[$type] ?? null,
                'title' => $title,
                'authors' => $authors,
                'year' => $year,
                'published_at' => now()->subWeeks($i * 3 + 1),
                'abstract' => $abstract,
                'keywords' => $keywords,
                'is_published' => true,
            ]);
        }
    }

    private function events(): void
    {
        $items = [
            ['demo-seminaire-methodologie-enquetes', 'seminaire', 'Séminaire : méthodologie des enquêtes de terrain', '+12 days 09:00', '+12 days 13:00', 'Université de Kinshasa — Home 8', false],
            ['demo-webinaire-climat-villes', 'webinaire', 'Webinaire : villes africaines face au changement climatique', '+26 days 15:00', '+26 days 17:00', null, true],
            ['demo-congres-scientifique-annuel', 'congres', 'Congrès scientifique annuel du CREDS', '+2 months 08:30', '+2 months +2 days 17:00', 'Université de Kinshasa', false],
        ];

        foreach ($items as [$slug, $type, $title, $start, $end, $location, $online]) {
            Event::updateOrCreate(['slug' => $slug], [
                'event_type' => $type,
                'title' => $title,
                'summary' => 'Événement de démonstration pour prévisualiser l’agenda du CREDS.',
                'starts_at' => now()->modify($start),
                'ends_at' => now()->modify($end),
                'location' => $location,
                'is_online' => $online,
                'registration_enabled' => true,
                'is_published' => true,
            ]);
        }
    }

    private function articles(): void
    {
        $categories = ArticleCategory::pluck('id', 'slug');

        $items = [
            ['demo-lancement-programme-action-2026-2030', 'recherche', 'Le CREDS lance son programme d’action 2026–2030', 'Cinq axes stratégiques et huit programmes scientifiques pour faire du CREDS un centre de référence en environnement et développement social.', 3],
            ['demo-cafe-methodologique-jeunes-chercheurs', 'formation', 'Retour sur le premier café méthodologique des jeunes chercheurs', 'Doctorants et jeunes chercheurs ont échangé sur la conception des protocoles d’enquête et l’éthique de la recherche de terrain.', 10],
            ['demo-nouvelle-collaboration-universitaire', 'partenariat', 'Vers de nouvelles collaborations universitaires', 'Le CREDS engage des discussions avec plusieurs institutions pour développer des projets de recherche conjoints.', 18],
        ];

        foreach ($items as [$slug, $cat, $title, $excerpt, $daysAgo]) {
            Article::updateOrCreate(['slug' => $slug], [
                'article_category_id' => $categories[$cat] ?? null,
                'title' => $title,
                'excerpt' => $excerpt,
                'content' => '<p>'.$excerpt.'</p><p>Article de démonstration.</p>',
                'author' => 'Unité de communication',
                'published_at' => now()->subDays($daysAgo),
                'is_published' => true,
            ]);
        }
    }

    private function partners(): void
    {
        // Noms volontairement fictifs : aucun logo réel n'est publié sans autorisation (PAGE 27).
        $items = [
            ['Université partenaire (démo)', 'UPD', 'universites', 'RDC'],
            ['Centre de recherche associé (démo)', 'CRA', 'centres', 'Belgique'],
            ['Ministère de l’Environnement (démo)', 'MED', 'institutions', 'RDC'],
            ['ONG environnementale (démo)', 'ONGE', 'ong', 'RDC'],
            ['Fondation pour la recherche (démo)', 'FPR', 'bailleurs', 'France'],
            ['Réseau africain de chercheurs (démo)', 'RAC', 'reseaux', 'Afrique'],
        ];

        foreach ($items as $i => [$name, $acronym, $category, $country]) {
            Partner::updateOrCreate(['name' => $name], [
                'acronym' => $acronym,
                'category' => $category,
                'country' => $country,
                'logo_authorized' => false,
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
