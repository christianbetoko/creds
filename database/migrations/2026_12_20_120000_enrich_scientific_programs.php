<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Programmes scientifiques (document SGR du 10/08/2026) :
 * ajoute l'objectif général et les thématiques prioritaires,
 * puis complète contexte, objectif, thématiques et résultats attendus des 8 programmes.
 *
 * Un champ déjà rempli dans l'admin n'est jamais écrasé.
 * Thématiques et résultats : un élément par ligne.
 */
return new class extends Migration
{
    private const PROGRAMS = [
        1 => [
            'problematic' => "Ce programme répond notamment aux déplacements des populations lors des travaux d’infrastructures, aux projets immobiliers, aux aménagements urbains, aux projets miniers, énergétiques et industriels, ainsi qu’aux difficultés d’application des normes environnementales et sociales en RDC.",
            'problematic_en' => "This programme responds in particular to population displacement during infrastructure works, real-estate projects, urban development, mining, energy and industrial projects, and the difficulty of applying environmental and social standards in the DRC.",
            'objective' => "Analyser les mécanismes de gouvernance environnementale et sociale afin d’améliorer les politiques publiques et la gestion durable des territoires.",
            'objective_en' => "Analyse environmental and social governance mechanisms in order to improve public policy and the sustainable management of territories.",
            'themes' => "Expropriation pour cause d’utilité publique\nRéinstallation involontaire des populations\nCompensation et restauration des moyens de subsistance\nConflits fonciers et environnementaux\nGouvernance des infrastructures publiques\nÉtudes d’impact environnemental et social\nAudit environnemental et social\nCertification carbone\nGestion territoriale et urbanisme",
            'themes_en' => "Expropriation in the public interest\nInvoluntary resettlement of populations\nCompensation and livelihood restoration\nLand and environmental conflicts\nGovernance of public infrastructure\nEnvironmental and social impact assessments\nEnvironmental and social audits\nCarbon certification\nTerritorial management and urban planning",
            'results' => "Guides de réinstallation conformes aux standards internationaux\nDonnées pour les politiques urbaines\nRenforcement des mécanismes de gouvernance locale",
            'results_en' => "Resettlement guides aligned with international standards\nData for urban policy\nStronger local governance mechanisms",
        ],
        2 => [
            'problematic' => "Ce programme cible les marchés de Kinshasa, y compris les marchés pirates, les communes fortement touchées par l’insalubrité, les quartiers exposés aux inondations dues aux déchets et les systèmes informels de collecte. Il étudie la gestion des déchets organiques, les risques sanitaires liés à l’insalubrité, la gouvernance environnementale des marchés urbains et les comportements environnementaux des commerçants. Il analyse et promeut aussi les initiatives locales de gestion des déchets, l’entrepreneuriat vert et la participation des jeunes et des femmes aux actions communautaires d’assainissement.",
            'problematic_en' => "This programme targets Kinshasa’s markets, including informal markets, the municipalities most affected by poor sanitation, neighbourhoods exposed to waste-related flooding and informal waste collection systems. It studies organic waste management, health risks linked to poor sanitation, the environmental governance of urban markets and traders’ environmental behaviour. It also analyses and promotes local waste management initiatives, green entrepreneurship and the participation of young people and women in community sanitation.",
            'objective' => "Étudier les problèmes d’insalubrité urbaine et proposer des solutions durables de gestion environnementale adaptées aux villes congolaises.",
            'objective_en' => "Study urban sanitation problems and propose sustainable environmental management solutions suited to Congolese cities.",
            'themes' => "Gestion des déchets solides\nDécharges sauvages\nInsalubrité des marchés urbains\nGestion des eaux usées\nÉconomie circulaire\nRecyclage\nGouvernance des services d’assainissement\nPollution des rivières urbaines",
            'themes_en' => "Solid waste management\nIllegal dumpsites\nPoor sanitation in urban markets\nWastewater management\nCircular economy\nRecycling\nGovernance of sanitation services\nPollution of urban rivers",
            'results' => "Modèles locaux de gestion des déchets\nPlans d’assainissement communautaires\nRéduction des risques sanitaires",
            'results_en' => "Local waste management models\nCommunity sanitation plans\nReduced health risks",
        ],
        3 => [
            'problematic' => "Le programme étudie les nuisances sonores dans les marchés, les bars, les églises et les transports, les émissions liées aux embouteillages, la pollution des groupes électrogènes, les maladies associées à l’insalubrité et les impacts sanitaires dans les quartiers populaires de Kinshasa, ainsi que les comportements des chauffeurs, la mobilité urbaine et l’agressivité routière. Il étudie aussi la qualité de l’air, les maladies respiratoires et les effets de la pollution industrielle et domestique, afin de proposer des stratégies de prévention, d’atténuation et d’amélioration des conditions de vie urbaines.",
            'problematic_en' => "The programme studies noise in markets, bars, churches and transport, traffic-jam emissions, generator pollution, diseases linked to poor sanitation and health impacts in Kinshasa’s working-class neighbourhoods, as well as driver behaviour, urban mobility and road aggression. It also studies air quality, respiratory diseases and the effects of industrial and household pollution, in order to propose strategies for prevention, mitigation and better urban living conditions.",
            'objective' => "Analyser les différentes formes de pollution et leurs impacts sur la santé publique et le bien-être des populations.",
            'objective_en' => "Analyse the different forms of pollution and their impacts on public health and people’s well-being.",
            'themes' => "Pollution de l’air\nPollution sonore\nPollution des eaux\nPollution liée aux transports\nSanté environnementale\nExposition aux nuisances urbaines\nRisques industriels\nQualité de vie urbaine",
            'themes_en' => "Air pollution\nNoise pollution\nWater pollution\nTransport-related pollution\nEnvironmental health\nExposure to urban nuisances\nIndustrial risks\nUrban quality of life",
            'results' => "Cartographie des pollutions\nIndicateurs de santé environnementale\nRecommandations sanitaires",
            'results_en' => "Pollution mapping\nEnvironmental health indicators\nHealth recommendations",
        ],
        4 => [
            'problematic' => "Ce programme répond aux problèmes d’exclusion des communautés dans les projets publics, aux conflits entre les populations et les promoteurs, au manque de transparence des consultations publiques ainsi qu’aux tensions sociales liées aux opérations de déguerpissement et de réinstallation.",
            'problematic_en' => "This programme addresses the exclusion of communities from public projects, conflicts between residents and developers, the lack of transparency in public consultations and social tensions linked to evictions and resettlement.",
            'objective' => "Promouvoir la participation des populations dans la gestion des projets de développement et des questions environnementales.",
            'objective_en' => "Promote people’s participation in the management of development projects and environmental issues.",
            'themes' => "Mobilisation des parties prenantes\nConsultations publiques\nEngagement communautaire\nAcceptabilité sociale des projets\nParticipation citoyenne\nDialogue communautaire\nJustice environnementale\nGestion des conflits sociaux",
            'themes_en' => "Stakeholder engagement\nPublic consultations\nCommunity engagement\nSocial acceptability of projects\nCitizen participation\nCommunity dialogue\nEnvironmental justice\nSocial conflict management",
            'results' => "Méthodes participatives adaptées au contexte congolais\nGuides de consultation publique\nRenforcement du dialogue social",
            'results_en' => "Participatory methods suited to the Congolese context\nPublic consultation guides\nStronger social dialogue",
        ],
        5 => [
            'problematic' => "Ce programme est particulièrement pertinent pour les projets financés par la Banque mondiale et les autres bailleurs de fonds, les projets d’infrastructures, les projets miniers, les ONG internationales et les projets urbains réalisés à Kinshasa.",
            'problematic_en' => "This programme is particularly relevant to projects funded by the World Bank and other donors, infrastructure and mining projects, international NGOs and urban projects carried out in Kinshasa.",
            'objective' => "Étudier et améliorer les mécanismes de gestion sociale et environnementale dans les projets de développement.",
            'objective_en' => "Study and improve social and environmental management mechanisms in development projects.",
            'themes' => "Procédures de gestion de la main-d’œuvre\nConditions de travail\nSanté et sécurité au travail\nViolence basée sur le genre dans les projets\nSauvegardes environnementales et sociales\nMécanismes de gestion des plaintes\nInclusion sociale\nResponsabilité sociétale des entreprises",
            'themes_en' => "Labour management procedures\nWorking conditions\nOccupational health and safety\nGender-based violence in projects\nEnvironmental and social safeguards\nGrievance redress mechanisms\nSocial inclusion\nCorporate social responsibility",
            'results' => "Outils de conformité environnementale et sociale\nRéférentiels pour les projets de développement\nRenforcement des capacités institutionnelles",
            'results_en' => "Environmental and social compliance tools\nReference frameworks for development projects\nStronger institutional capacity",
        ],
        6 => [
            'problematic' => "Le programme cible les zones inondables de Kinshasa, les constructions anarchiques, les populations vulnérables ainsi que les effets des fortes pluies sur les infrastructures, l’environnement et les conditions de vie des communautés urbaines.",
            'problematic_en' => "The programme targets Kinshasa’s flood-prone areas, unplanned construction, vulnerable populations and the effects of heavy rainfall on infrastructure, the environment and the living conditions of urban communities.",
            'objective' => "Étudier les impacts climatiques sur les populations et développer des stratégies locales d’adaptation.",
            'objective_en' => "Study climate impacts on populations and develop local adaptation strategies.",
            'themes' => "Inondations urbaines\nÉrosion\nVulnérabilité des quartiers précaires\nRésilience communautaire\nAdaptation climatique\nSolutions fondées sur la nature",
            'themes_en' => "Urban flooding\nErosion\nVulnerability of informal settlements\nCommunity resilience\nClimate adaptation\nNature-based solutions",
            'results' => "Cartographie des risques\nStratégies d’adaptation urbaine\nSystèmes d’alerte communautaire",
            'results_en' => "Risk mapping\nUrban adaptation strategies\nCommunity early-warning systems",
        ],
        7 => [
            'problematic' => null,
            'problematic_en' => null,
            'objective' => "Valoriser les savoirs locaux dans la gestion durable de l’environnement et le développement social.",
            'objective_en' => "Promote local knowledge in sustainable environmental management and social development.",
            'themes' => "Savoirs environnementaux locaux\nGestion traditionnelle des ressources\nAgriculture urbaine\nMédecine traditionnelle\nInnovations communautaires",
            'themes_en' => "Local environmental knowledge\nTraditional resource management\nUrban agriculture\nTraditional medicine\nCommunity innovation",
            'results' => "Intégration des savoirs locaux dans les politiques publiques\nRenforcement des initiatives communautaires",
            'results_en' => "Local knowledge integrated into public policy\nStronger community initiatives",
        ],
        8 => [
            'problematic' => "Ce programme intervient dans les écoles, les universités, les marchés, les communes, les associations de jeunes ainsi que les médias locaux afin de renforcer la sensibilisation et l’éducation environnementale au sein de la société.",
            'problematic_en' => "This programme works in schools, universities, markets, municipalities, youth associations and local media to strengthen environmental awareness and education across society.",
            'objective' => "Développer une culture environnementale citoyenne à travers l’éducation, la sensibilisation et la communication scientifique.",
            'objective_en' => "Develop a civic environmental culture through education, awareness-raising and science communication.",
            'themes' => "Éducation environnementale\nSensibilisation communautaire\nCommunication des risques\nChangements comportementaux\nMédias et environnement\nCitoyenneté écologique",
            'themes_en' => "Environmental education\nCommunity awareness-raising\nRisk communication\nBehaviour change\nMedia and the environment\nEcological citizenship",
            'results' => "Programmes de sensibilisation\nSupports pédagogiques\nRenforcement de la conscience écologique",
            'results_en' => "Awareness-raising programmes\nTeaching materials\nGreater ecological awareness",
        ],
    ];

    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            foreach (['objective', 'objective_en', 'themes', 'themes_en'] as $column) {
                if (! Schema::hasColumn('programs', $column)) {
                    $table->text($column)->nullable();
                }
            }
        });

        foreach (self::PROGRAMS as $number => $data) {
            $program = DB::table('programs')->where('number', $number)->first();

            if (! $program) {
                continue;
            }

            // Ne remplit que les champs encore vides.
            $updates = array_filter(
                $data,
                fn ($value, $column) => filled($value) && blank($program->{$column} ?? null),
                ARRAY_FILTER_USE_BOTH
            );

            if ($updates) {
                DB::table('programs')->where('id', $program->id)->update($updates + ['updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            foreach (['objective', 'objective_en', 'themes', 'themes_en'] as $column) {
                if (Schema::hasColumn('programs', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
