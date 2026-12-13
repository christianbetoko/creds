<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Profils scientifiques individuels (cahier des charges, PAGE 12) et liens croisés
 * chercheurs ↔ programmes ↔ projets ↔ publications (PAGES 15, 16, 20 et 38).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_members', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->text('qualification')->nullable()->after('expertise');
        });

        // Slugs des fiches existantes.
        $used = [];
        foreach (DB::table('team_members')->orderBy('id')->get(['id', 'name']) as $member) {
            $base = Str::slug($member->name) ?: 'membre';
            $slug = $base;
            $i = 2;
            while (in_array($slug, $used, true)) {
                $slug = $base.'-'.$i++;
            }
            $used[] = $slug;
            DB::table('team_members')->where('id', $member->id)->update(['slug' => $slug]);
        }

        Schema::table('publications', function (Blueprint $table) {
            $table->foreignId('program_id')->nullable()->after('publication_type_id')->constrained()->nullOnDelete();
        });

        // Rattache les publications dont le champ texte « programme » correspond au titre d'un programme.
        foreach (DB::table('programs')->get(['id', 'title']) as $program) {
            DB::table('publications')->whereNull('program_id')->where('programme', $program->title)->update(['program_id' => $program->id]);
        }

        foreach (['program', 'project', 'publication'] as $related) {
            Schema::create($related.'_team_member', function (Blueprint $table) use ($related) {
                $table->foreignId($related.'_id')->constrained()->cascadeOnDelete();
                $table->foreignId('team_member_id')->constrained()->cascadeOnDelete();
                $table->primary([$related.'_id', 'team_member_id']);
            });
        }
    }

    public function down(): void
    {
        foreach (['program', 'project', 'publication'] as $related) {
            Schema::dropIfExists($related.'_team_member');
        }

        Schema::table('publications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('program_id');
        });

        Schema::table('team_members', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'qualification']);
        });
    }
};
