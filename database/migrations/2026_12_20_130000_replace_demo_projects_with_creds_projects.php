<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Projets en cours du CREDS (document SGR du 10/08/2026).
 *
 * - Supprime les projets de démonstration (adresse commençant par « demo- ») ;
 * - ajoute les projets réels s'ils n'existent pas encore.
 *
 * Les dates ne sont pas renseignées : le document ne les précise pas.
 * À compléter dans l'admin (Recherche > Projets).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('projects')) {
            return;
        }

        DB::table('projects')->where('slug', 'like', 'demo-%')->delete();

        $programId = fn (int $number) => DB::table('programs')->where('number', $number)->value('id');
        $now = now();

        $projects = [
            [
                'slug' => 'habiter-kinshasa-autrement',
                'program_id' => $programId(1),
                'title' => 'Habiter Kinshasa autrement : enjeux du morcellement foncier et de l’environnement urbain',
                'title_en' => 'Living differently in Kinshasa: land subdivision and the urban environment',
                'status' => 'ongoing',
                'summary' => 'Recherche en cours sur le morcellement des parcelles à Kinshasa et ses effets sur l’environnement urbain, les conditions de vie et la gouvernance foncière.',
                'summary_en' => 'Ongoing research on the subdivision of plots in Kinshasa and its effects on the urban environment, living conditions and land governance.',
                'context' => 'Le morcellement foncier transforme profondément le tissu urbain de Kinshasa : densification, constructions anarchiques, pression sur les espaces verts, l’assainissement et les infrastructures. Cette recherche, rattachée au programme « Gouvernance environnementale et développement territorial », analyse ces dynamiques et leurs enjeux environnementaux et sociaux.',
                'context_en' => 'Land subdivision is profoundly reshaping Kinshasa’s urban fabric: densification, unplanned construction and pressure on green spaces, sanitation and infrastructure. This research, part of the “Environmental governance and territorial development” programme, analyses these dynamics and their environmental and social stakes.',
                'location' => 'Kinshasa',
                'location_en' => 'Kinshasa',
                'is_featured' => true,
            ],
            [
                'slug' => 'ouvrage-environnement-developpement-social-kinshasa',
                'program_id' => null,
                'title' => 'Ouvrage collectif : Environnement et développement social à Kinshasa',
                'title_en' => 'Edited volume: Environment and social development in Kinshasa',
                'status' => 'ongoing',
                'summary' => 'Projet de publication d’un ouvrage collectif réunissant les travaux des chercheurs du CREDS sur les enjeux environnementaux et sociaux de Kinshasa.',
                'summary_en' => 'A planned edited volume bringing together CREDS researchers’ work on the environmental and social challenges of Kinshasa.',
                'context' => 'L’ouvrage collectif est l’un des résultats attendus du programme d’action 2026–2030 : il rassemble les contributions issues des huit programmes scientifiques et des travaux de terrain menés à Kinshasa.',
                'context_en' => 'The edited volume is one of the expected results of the 2026–2030 action programme: it brings together contributions from the eight scientific programmes and from fieldwork carried out in Kinshasa.',
                'location' => 'Kinshasa',
                'location_en' => 'Kinshasa',
                'is_featured' => true,
            ],
            [
                'slug' => 'manifestations-scientifiques-creds',
                'program_id' => null,
                'title' => 'Manifestations scientifiques du CREDS',
                'title_en' => 'CREDS scientific events',
                'status' => 'ongoing',
                'summary' => 'Programme de manifestations scientifiques : congrès annuel, colloques, ateliers, séminaires, conférences publiques, écoles de terrain et cafés méthodologiques.',
                'summary_en' => 'A programme of scientific events: annual congress, symposia, workshops, seminars, public lectures, field schools and methodology cafés.',
                'context' => 'Le CREDS prévoit un ensemble de manifestations scientifiques : congrès scientifique annuel, colloque thématique, atelier scientifique, séminaire interdisciplinaire, conférence publique, panel d’experts, école de terrain, webinaire international, forum scientifique, table ronde, symposium, journées scientifiques, journées méthodologiques et café méthodologique.',
                'context_en' => 'CREDS plans a range of scientific events: annual scientific congress, thematic symposium, scientific workshop, interdisciplinary seminar, public lecture, expert panel, field school, international webinar, scientific forum, round table, symposium, scientific days, methodology days and methodology café.',
                'location' => 'Université de Kinshasa',
                'location_en' => 'University of Kinshasa',
                'is_featured' => false,
            ],
        ];

        foreach ($projects as $project) {
            if (DB::table('projects')->where('slug', $project['slug'])->exists()) {
                continue;
            }

            DB::table('projects')->insert($project + [
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('projects')->whereIn('slug', [
            'habiter-kinshasa-autrement',
            'ouvrage-environnement-developpement-social-kinshasa',
            'manifestations-scientifiques-creds',
        ])->delete();
    }
};
