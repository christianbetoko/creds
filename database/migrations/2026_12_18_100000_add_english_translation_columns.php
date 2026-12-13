<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ajoute une colonne « {champ}_en » pour chaque champ déclaré dans config/translatable.php.
 * La liste est figée ici pour que la migration reste rejouable si la config évolue.
 */
return new class extends Migration
{
    private array $fields = [
        'articles' => ['title' => 'text', 'excerpt' => 'textarea', 'content' => 'rich'],
        'article_categories' => ['name' => 'text', 'description' => 'textarea'],
        'document_types' => ['name' => 'text'],
        'entreprises' => ['name' => 'text'],
        'entries' => ['title' => 'text', 'location' => 'text', 'beneficiaries' => 'text', 'person_role' => 'text', 'summary' => 'textarea', 'body' => 'textarea'],
        'entry_types' => ['name' => 'text'],
        'events' => ['title' => 'text', 'location' => 'text', 'summary' => 'textarea', 'description' => 'rich', 'program' => 'repeater'],
        'event_types' => ['name' => 'text', 'description' => 'textarea'],
        'faqs' => ['question' => 'text', 'answer' => 'textarea'],
        'faq_categories' => ['name' => 'text'],
        'gallery_albums' => ['title' => 'text', 'description' => 'textarea'],
        'media_items' => ['title' => 'text', 'summary' => 'textarea'],
        'media_types' => ['name' => 'text'],
        'opportunities' => ['title' => 'text', 'location' => 'text', 'summary' => 'textarea', 'description' => 'rich', 'eligibility' => 'textarea', 'how_to_apply' => 'textarea'],
        'opportunity_types' => ['name' => 'text'],
        'partners' => ['country' => 'text', 'description' => 'textarea'],
        'partner_categories' => ['name' => 'text', 'description' => 'textarea'],
        'partnership_types' => ['name' => 'text', 'description' => 'textarea'],
        'programs' => ['title' => 'text', 'summary' => 'textarea', 'problematic' => 'textarea', 'results' => 'textarea'],
        'projects' => ['title' => 'text', 'location' => 'text', 'funding' => 'text', 'summary' => 'textarea', 'context' => 'textarea', 'objectives' => 'textarea', 'methodology' => 'textarea', 'results' => 'textarea', 'impact' => 'textarea'],
        'publications' => ['title' => 'text', 'keywords' => 'text', 'abstract' => 'textarea'],
        'publication_types' => ['name' => 'text'],
        'resource_documents' => ['title' => 'text', 'description' => 'textarea'],
        'slides' => ['name' => 'text', 'description' => 'textarea'],
        'social_links' => ['label' => 'text'],
        'stats' => ['title' => 'text'],
        'team_groups' => ['name' => 'text', 'description' => 'textarea'],
        'team_members' => ['role' => 'text', 'grade' => 'text', 'expertise' => 'text', 'qualification' => 'textarea', 'bio' => 'textarea'],
        'trainings' => ['title' => 'text', 'duration' => 'text', 'fee' => 'text', 'location' => 'text', 'summary' => 'textarea', 'description' => 'textarea', 'objectives' => 'textarea', 'audience' => 'textarea', 'prerequisites' => 'textarea'],
        'training_types' => ['name' => 'text'],
    ];

    public function up(): void
    {
        foreach ($this->fields as $table => $fields) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            Schema::table($table, function (Blueprint $blueprint) use ($table, $fields) {
                foreach ($fields as $field => $type) {
                    $column = $field.'_en';

                    if (Schema::hasColumn($table, $column)) {
                        continue;
                    }

                    $definition = match ($type) {
                        'text' => $blueprint->string($column)->nullable(),
                        'repeater' => $blueprint->json($column)->nullable(),
                        'rich' => $blueprint->longText($column)->nullable(),
                        default => $blueprint->text($column)->nullable(),
                    };

                    if (Schema::hasColumn($table, $field)) {
                        $definition->after($field);
                    }
                }
            });
        }
    }

    public function down(): void
    {
        foreach ($this->fields as $table => $fields) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $columns = array_values(array_filter(
                array_map(fn ($field) => $field.'_en', array_keys($fields)),
                fn ($column) => Schema::hasColumn($table, $column),
            ));

            if ($columns) {
                Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn($columns));
            }
        }
    }
};
