<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipApplication extends Model
{
    public const CANDIDATE_TYPES = [
        'individual' => 'Personne physique',
        'organization' => 'Personne morale',
    ];

    public const MEMBERSHIP_CATEGORIES = [
        'effective' => 'Membre effectif',
        'student_researcher' => 'Étudiant chercheur',
        'honorary' => 'Membre d’honneur',
        'supporting' => 'Membre sympathisant',
    ];

    public const ORGANIZATION_MEMBERSHIP_CATEGORIES = [
        'supporting',
    ];

    public const EXPERTISE_AREAS = [
        'scientific_research' => 'Recherche scientifique',
        'training' => 'Formation et renforcement des capacités',
        'sustainable_development' => 'Développement durable',
        'community_development' => 'Développement communautaire',
        'climate_change' => 'Changement climatique',
        'biodiversity' => 'Biodiversité et conservation',
        'environmental_justice' => 'Justice sociale et environnementale',
        'natural_resources' => 'Gestion des ressources naturelles',
        'clean_energy' => 'Énergie propre et innovation',
        'waste_management' => 'Gestion des déchets',
        'carbon_certification' => 'Certification carbone',
        'indigenous_knowledge' => 'Savoirs endogènes et peuples autochtones',
        'environmental_policy' => 'Politiques publiques environnementales',
        'participatory_research' => 'Recherche-action participative',
        'environmental_anthropology' => 'Anthropologie de l’environnement',
        'environmental_diplomacy' => 'Diplomatie environnementale',
        'environmental_law' => 'Droit de l’environnement',
        'environmental_economics' => 'Économie de l’environnement',
        'environmental_education' => 'Éducation environnementale',
        'environmental_history' => 'Histoire environnementale',
        'other' => 'Autre',
    ];

    public const MEMBERSHIP_CONDITIONS = [
        'adult' => 'Être majeur(e) d’âge',
        'good_moral_character' => 'Jouir d’une bonne moralité dans ma vie professionnelle et sociale',
        'accept_statutes' => 'Avoir lu et accepté les Statuts et le Règlement intérieur du CREDS/ASBL',
        'respect_statutes' => 'M’engager à respecter les Statuts, le Règlement intérieur et les décisions des organes du CREDS/ASBL',
        'no_conflict' => 'Ne pas exercer d’activités susceptibles de porter atteinte aux intérêts, à la mission ou aux objectifs du CREDS/ASBL',
    ];

    public const FINANCIAL_COMMITMENTS = [
        'affiliation_fee' => 'Payer les frais d’affiliation fixés par le Conseil d’Administration',
        'annual_contribution' => 'Payer la contribution annuelle fixée par circulaire',
        'administrative_obligations' => 'Respecter les obligations administratives liées à mon affiliation',
    ];

    public const PARTICIPATION_ORGANS = [
        'scientific_editorial' => 'Comité Scientifique et de Rédaction',
        'researchers' => 'Comité des Chercheurs',
        'training' => 'Comité de Formation',
    ];

    public const DOCUMENT_LABELS = [
        'identity' => 'Photocopie de la pièce d’identité',
        'cv' => 'Curriculum Vitae actualisé',
        'photos' => 'Photo(s) passeport',
        'motivation' => 'Lettre de motivation',
        'payment_proof' => 'Preuve de paiement des frais d’affiliation',
    ];

    protected $fillable = [
        'candidate_type',
        'full_name',
        'post_name',
        'first_name',
        'sex',
        'birth_date',
        'nationality',
        'profession',
        'institution',
        'function',
        'organization_name',
        'acronym',
        'legal_status',
        'registration_number',
        'address',
        'city',
        'province',
        'country',
        'phone',
        'email',
        'website',
        'membership_category',
        'expertise_areas',
        'other_expertise',
        'membership_conditions',
        'financial_commitments',
        'participation',
        'documents',
        'declaration_accepted',
        'declarant_name',
        'declared_at',
        'status',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'expertise_areas' => 'array',
            'membership_conditions' => 'array',
            'financial_commitments' => 'array',
            'participation' => 'array',
            'documents' => 'array',
            'declaration_accepted' => 'boolean',
            'declared_at' => 'date',
        ];
    }
}
