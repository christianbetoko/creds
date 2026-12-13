<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Textes complets du document SGR (objectifs du centre, pertinence pour la RDC).
 *
 * Les nouveaux textes sont les valeurs par défaut de config/static_pages.php
 * et config/institutional_pages.php. Si une page avait été enregistrée dans l'admin
 * avec les ANCIENS textes par défaut, ces valeurs figées masqueraient les nouveaux :
 * on les retire pour laisser s'afficher les textes complets.
 * Un texte modifié par l'équipe dans l'admin est conservé.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('static_pages')) {
            return;
        }

        foreach ($this->oldDefaults() as $slug => $fields) {
            $page = DB::table('static_pages')->where('slug', $slug)->first();

            if (! $page) {
                continue;
            }

            $content = json_decode((string) $page->content, true) ?: [];
            $changed = false;

            foreach ($fields as $key => $old) {
                if (array_key_exists($key, $content) && $this->same($content[$key], $old)) {
                    unset($content[$key]);
                    $changed = true;
                }
            }

            if ($changed) {
                DB::table('static_pages')->where('id', $page->id)->update([
                    'content' => json_encode($content, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Rien à restaurer : les anciens textes restent disponibles dans l'historique Git.
    }

    /** Compare deux valeurs de répéteur sans tenir compte des fins de ligne ni des espaces. */
    private function same(mixed $a, mixed $b): bool
    {
        $normalize = fn ($v) => is_array($v)
            ? array_map(fn ($item) => is_array($item) ? array_map(fn ($x) => is_string($x) ? trim(str_replace("\r\n", "\n", $x)) : $x, $item) : $item, array_values($v))
            : $v;

        return $normalize($a) == $normalize($b);
    }

    private function oldDefaults(): array
    {
        return
        array (
          'mission' => 
          array (
            'objectives' => 
            array (
              0 => 
              array (
                'name' => 'Objectifs de recherche',
                'items' => 'Environnement
        Justice sociale
        Biodiversité
        Climat
        Énergie propre
        Ressources naturelles
        Déchets
        Savoirs endogènes',
              ),
              1 => 
              array (
                'name' => 'Objectifs de formation',
                'items' => 'Programmes interdisciplinaires
        Ateliers
        Séminaires
        Conférences',
              ),
              2 => 
              array (
                'name' => 'Objectifs de service à la communauté',
                'items' => 'Recherche-action participative
        Expertise
        Sensibilisation
        Politiques publiques',
              ),
            ),
          ),
          'pertinence-rdc' => 
          array (
            'points' => 
            array (
              0 => 
              array (
                'icon' => 'ri-earth-line',
                'name' => 'Réponse aux défis nationaux',
                'text' => 'Une recherche orientée vers les défis environnementaux et sociaux de la RDC.',
              ),
              1 => 
              array (
                'icon' => 'ri-links-line',
                'name' => 'Approche interdisciplinaire',
                'text' => 'Environnement, social, économie, culture et communautés étudiés ensemble.',
              ),
              2 => 
              array (
                'icon' => 'ri-plant-line',
                'name' => 'Patrimoine écologique et données',
                'text' => 'Valorisation du patrimoine écologique et production de données scientifiques.',
              ),
              3 => 
              array (
                'icon' => 'ri-community-line',
                'name' => 'Savoirs locaux et communautés',
                'text' => 'Prise en compte des savoirs endogènes et participation des communautés.',
              ),
              4 => 
              array (
                'icon' => 'ri-graduation-cap-line',
                'name' => 'Renforcement des capacités',
                'text' => 'Formation des étudiants, professionnels, décideurs et jeunes chercheurs.',
              ),
              5 => 
              array (
                'icon' => 'ri-hand-heart-line',
                'name' => 'Service à la communauté',
                'text' => 'Recherche-action, expertise et sensibilisation au service des populations.',
              ),
              6 => 
              array (
                'icon' => 'ri-global-line',
                'name' => 'Rayonnement scientifique',
                'text' => 'Une visibilité nationale et internationale de la recherche congolaise.',
              ),
            ),
          ),
        );
    }
};
