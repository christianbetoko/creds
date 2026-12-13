<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Personnel scientifique du CREDS (document SGR du 10/08/2026).
 *
 * - role          : grade académique (Chef de Travaux, Assistant…)
 * - grade         : diplôme le plus élevé / statut doctoral
 * - qualification : synthèse complète de la qualification
 * - expertise     : domaines de recherche, séparés par des virgules
 *
 * Un chercheur déjà présent (même adresse de fiche) n'est jamais écrasé :
 * les modifications faites dans l'admin sont conservées.
 */
return new class extends Migration
{
    private const RESEARCHERS = [
        [
            'name' => 'BOWOSO ELENGA',
            'role' => 'Chef de Travaux', 'role_en' => 'Senior Lecturer (Chef de Travaux)',
            'grade' => 'DEA, doctorant en sociologie de l’environnement', 'grade_en' => 'DEA, PhD candidate in environmental sociology',
            'qualification' => 'Licence (Bac +5) en sociologie. DEA et doctorant en sociologie de l’environnement, de l’espace public et urbaine.',
            'qualification_en' => 'Licence (5-year degree) in sociology. DEA and PhD candidate in environmental, public-space and urban sociology.',
            'expertise' => 'Méthodologie de la recherche scientifique, ophtalmologie des sciences sociales, sociologie de l’environnement, sociologie de l’espace public',
            'expertise_en' => 'Scientific research methodology, ophthalmology of social sciences, environmental sociology, sociology of public space',
        ],
        [
            'name' => 'MUCHUKIWA OMARI',
            'role' => 'Chef de Travaux', 'role_en' => 'Senior Lecturer (Chef de Travaux)',
            'grade' => 'DEA, doctorant en biodiversité et forêts', 'grade_en' => 'DEA, PhD candidate in biodiversity and forests',
            'qualification' => 'Ingénieur agronome A0. DEA en biodiversité et forêts. Doctorant en biodiversité et forêts.',
            'qualification_en' => 'Agricultural engineer (A0). DEA in biodiversity and forests. PhD candidate in biodiversity and forests.',
            'expertise' => 'Gouvernance forestière, aménagement forestier, services écosystémiques',
            'expertise_en' => 'Forest governance, forest management, ecosystem services',
        ],
        [
            'name' => 'ABEDI OTSHINGA Joseph',
            'role' => 'Chef de Travaux', 'role_en' => 'Senior Lecturer (Chef de Travaux)',
            'grade' => 'DEA, doctorant en biodiversité et forêts', 'grade_en' => 'DEA, PhD candidate in biodiversity and forests',
            'qualification' => 'Ingénieur agronome A0. DEA en biodiversité et forêts. Doctorant en biodiversité et forêts.',
            'qualification_en' => 'Agricultural engineer (A0). DEA in biodiversity and forests. PhD candidate in biodiversity and forests.',
            'expertise' => 'Foresterie',
            'expertise_en' => 'Forestry',
        ],
        [
            'name' => 'MESONGOLO LIALIA Credo',
            'role' => 'Assistant', 'role_en' => 'Assistant Lecturer',
            'grade' => 'DEA, doctorant en traitement des eaux usées hospitalières', 'grade_en' => 'DEA, PhD candidate in hospital wastewater treatment',
            'qualification' => 'Licence (Bac +5) en environnement. DEA en environnement. Doctorant en traitement des eaux usées hospitalières.',
            'qualification_en' => 'Licence (5-year degree) in environmental science. DEA in environmental science. PhD candidate in hospital wastewater treatment.',
            'expertise' => 'Environnement, traitement des eaux usées hospitalières',
            'expertise_en' => 'Environment, hospital wastewater treatment',
        ],
        [
            'name' => 'KATUMBI KYASSA Benjamin',
            'role' => 'Assistant', 'role_en' => 'Assistant Lecturer',
            'grade' => 'DEA, doctorant en gestion des déchets solides', 'grade_en' => 'DEA, PhD candidate in solid waste management',
            'qualification' => 'Licence (Bac +5) en environnement. DEA en environnement. Doctorant en gestion des déchets solides.',
            'qualification_en' => 'Licence (5-year degree) in environmental science. DEA in environmental science. PhD candidate in solid waste management.',
            'expertise' => 'Environnement, gestion des déchets solides',
            'expertise_en' => 'Environment, solid waste management',
        ],
        [
            'name' => 'EJIBA NDJIBU Esther',
            'role' => 'Assistante de 1er mandat', 'role_en' => 'Assistant Lecturer (first term)',
            'grade' => 'Licence (Bac +5) en sociologie, DEA en cours', 'grade_en' => 'Licence in sociology, DEA in progress',
            'qualification' => 'Licence (Bac +5) en sociologie. DEA en cours sur la vulnérabilité et la survie des femmes déplacées à Kinshasa.',
            'qualification_en' => 'Licence (5-year degree) in sociology. DEA in progress on the vulnerability and survival of displaced women in Kinshasa.',
            'expertise' => 'Migration, protection sociale en RDC, genre et développement',
            'expertise_en' => 'Migration, social protection in the DRC, gender and development',
        ],
        [
            'name' => 'POLA PHAMBU Grâce',
            'role' => 'Assistante de 1er mandat', 'role_en' => 'Assistant Lecturer (first term)',
            'grade' => 'Licence (Bac +5) en sciences politiques et administratives, DEA en cours', 'grade_en' => 'Licence in political and administrative sciences, DEA in progress',
            'qualification' => 'Licence (Bac +5) en sciences politiques et administratives. DEA en cours.',
            'qualification_en' => 'Licence (5-year degree) in political and administrative sciences. DEA in progress.',
            'expertise' => 'Réinsertion sociale des enfants en situation difficile à Kinshasa, politiques publiques environnementales et sociales',
            'expertise_en' => 'Social reintegration of children in difficult circumstances in Kinshasa, environmental and social public policy',
        ],
        [
            'name' => 'BANZA WAKADILO Vital',
            'role' => 'Assistant de 1er mandat', 'role_en' => 'Assistant Lecturer (first term)',
            'grade' => 'Licence (Bac +5) en sciences politiques et administratives, DEA en cours', 'grade_en' => 'Licence in political and administrative sciences, DEA in progress',
            'qualification' => 'Licence (Bac +5) en sciences politiques et administratives. DEA en cours.',
            'qualification_en' => 'Licence (5-year degree) in political and administrative sciences. DEA in progress.',
            'expertise' => 'Gouvernance et mise en œuvre des politiques publiques environnementales et sociales en RDC, développement durable',
            'expertise_en' => 'Governance and implementation of environmental and social public policy in the DRC, sustainable development',
        ],
        [
            'name' => 'MULIMILWA KIKOLOKOLO Séraphin',
            'role' => 'Assistant de 1er mandat', 'role_en' => 'Assistant Lecturer (first term)',
            'grade' => 'Licence (Bac +5) en relations internationales, DEA en cours', 'grade_en' => 'Licence in international relations, DEA in progress',
            'qualification' => 'Licence (Bac +5) en relations internationales. DEA en cours.',
            'qualification_en' => 'Licence (5-year degree) in international relations. DEA in progress.',
            'expertise' => 'Diplomatie environnementale de la RDC, développement durable',
            'expertise_en' => 'Environmental diplomacy of the DRC, sustainable development',
        ],
        [
            'name' => 'MUDIMBIYI MUTOMBO Alexandre',
            'role' => 'Assistant de 1er mandat', 'role_en' => 'Assistant Lecturer (first term)',
            'grade' => 'Licence (Bac +5) en sociologie, DEA en cours', 'grade_en' => 'Licence in sociology, DEA in progress',
            'qualification' => 'Licence (Bac +5) en sociologie. DEA en cours sur le commerce transfrontalier et les conditions socio-économiques des femmes.',
            'qualification_en' => 'Licence (5-year degree) in sociology. DEA in progress on cross-border trade and the socio-economic conditions of women.',
            'expertise' => 'Secteur informel et développement',
            'expertise_en' => 'Informal sector and development',
        ],
        [
            // Grade académique non précisé dans le document SGR : à compléter dans l'admin.
            'name' => 'KETOKA OKANDA Trésor',
            'role' => null, 'role_en' => null,
            'grade' => 'DEA, doctorant en science politique et administrative', 'grade_en' => 'DEA, PhD candidate in political and administrative science',
            'qualification' => 'Licence (Bac +5) en sciences politiques et administratives. DEA en science politique et administrative. Doctorant en science politique et administrative.',
            'qualification_en' => 'Licence (5-year degree) in political and administrative sciences. DEA in political and administrative science. PhD candidate in political and administrative science.',
            'expertise' => 'Gouvernance locale, décentralisation',
            'expertise_en' => 'Local governance, decentralisation',
        ],
        [
            'name' => 'ILENDA NGYANGISA Tryphon',
            'role' => 'Assistant de 1er mandat', 'role_en' => 'Assistant Lecturer (first term)',
            'grade' => 'Licence (Bac +5) en sociologie, DEA en cours', 'grade_en' => 'Licence in sociology, DEA in progress',
            'qualification' => 'Licence (Bac +5) en sociologie. DEA en cours.',
            'qualification_en' => 'Licence (5-year degree) in sociology. DEA in progress.',
            'expertise' => 'Sociologie du travail (gestion des ressources humaines), sociologie du genre et de la famille, développement social',
            'expertise_en' => 'Sociology of work (human resource management), sociology of gender and family, social development',
        ],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('team_members')) {
            return;
        }

        // Certaines bases limitent ces colonnes à 120 caractères, alors que l'admin en autorise 255.
        Schema::table('team_members', function (Blueprint $table) {
            foreach (['role', 'role_en', 'grade', 'grade_en', 'expertise', 'expertise_en'] as $column) {
                if (Schema::hasColumn('team_members', $column)) {
                    $table->string($column, 255)->nullable()->change();
                }
            }
        });

        $now = now();

        foreach (self::RESEARCHERS as $i => $r) {
            $slug = Str::slug($r['name']);

            if (DB::table('team_members')->where('slug', $slug)->exists()) {
                continue;
            }

            DB::table('team_members')->insert($r + [
                'slug' => $slug,
                'group' => 'chercheur',
                'institution' => 'Université de Kinshasa',
                'sort_order' => 10 + $i,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        $slugs = array_map(fn ($r) => Str::slug($r['name']), self::RESEARCHERS);

        DB::table('team_members')->where('group', 'chercheur')->whereIn('slug', $slugs)->delete();
    }
};
