<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('number')->nullable();
            $table->string('slug')->unique();
            $table->string('title');
            $table->text('summary')->nullable();
            $table->text('problematic')->nullable();
            $table->string('leader')->nullable();
            $table->text('team')->nullable();
            $table->text('results')->nullable();
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('status')->default('ongoing');
            $table->text('summary')->nullable();
            $table->text('context')->nullable();
            $table->text('objectives')->nullable();
            $table->text('methodology')->nullable();
            $table->string('location')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->text('team')->nullable();
            $table->text('partners')->nullable();
            $table->string('funding')->nullable();
            $table->text('results')->nullable();
            $table->text('impact')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('training_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('ri-graduation-cap-line');
            $table->string('page')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('trainings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->text('description')->nullable();
            $table->text('objectives')->nullable();
            $table->text('audience')->nullable();
            $table->text('prerequisites')->nullable();
            $table->string('format')->nullable();
            $table->string('duration')->nullable();
            $table->string('location')->nullable();
            $table->string('trainer')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('registration_deadline')->nullable();
            $table->string('fee')->nullable();
            $table->unsignedInteger('seats')->nullable();
            $table->string('registration_url')->nullable();
            $table->boolean('accepts_registrations')->default(true);
            $table->string('file')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('training_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('organisation')->nullable();
            $table->string('profession')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();

            $table->unique(['training_id', 'email']);
        });

        Schema::create('entry_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('ri-lightbulb-line');
            $table->string('page')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entry_type_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->string('location')->nullable();
            $table->string('beneficiaries')->nullable();
            $table->date('happened_at')->nullable();
            $table->string('person')->nullable();
            $table->string('person_role')->nullable();
            $table->string('image')->nullable();
            $table->string('file')->nullable();
            $table->string('url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('collaboration_requests', function (Blueprint $table) {
            $table->id();
            $table->string('kind');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('organisation')->nullable();
            $table->string('subject')->nullable();
            $table->text('message');
            $table->string('page')->nullable();
            $table->string('status')->default('pending');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        $now = now();

        $programs = [
            'Gouvernance environnementale et développement territorial',
            'Environnement urbain et gestion durable des déchets',
            'Pollution, santé environnementale et qualité de vie',
            'Participation citoyenne et cohésion sociale',
            'Gestion sociale des projets et sauvegardes environnementales',
            'Changements climatiques et résilience urbaine',
            'Savoirs endogènes et innovation sociale',
            'Éducation environnementale et changement comportemental',
        ];

        foreach ($programs as $i => $title) {
            DB::table('programs')->insert([
                'number' => $i + 1,
                'slug' => 'programme-'.($i + 1),
                'title' => $title,
                'sort_order' => $i,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $trainings = [
            ['formations', 'Formation', 'ri-graduation-cap-line'],
            ['certificats', 'Formation certifiante', 'ri-medal-2-line'],
            ['mentorat', 'Mentorat', 'ri-user-heart-line'],
            ['ateliers', 'Atelier', 'ri-tools-line'],
            ['seminaires', 'Séminaire', 'ri-presentation-line'],
            ['ecoles-terrain', 'École de terrain', 'ri-map-pin-user-line'],
            ['webinaires', 'Webinaire', 'ri-live-line'],
        ];

        foreach ($trainings as $i => [$slug, $name, $icon]) {
            DB::table('training_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'page' => $slug,
                'sort_order' => $i, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $entries = [
            ['etudes', 'Étude', 'ri-file-search-line'],
            ['audits', 'Audit', 'ri-shield-check-line'],
            ['evaluation', 'Évaluation', 'ri-bar-chart-box-line'],
            ['appui-technique', 'Appui technique', 'ri-customer-service-2-line'],
            ['sauvegardes', 'Sauvegardes', 'ri-shield-star-line'],
            ['dechets', 'Déchets', 'ri-recycle-line'],
            ['climat', 'Climat', 'ri-sun-cloudy-line'],
            ['recherche-action', 'Recherche-action', 'ri-flask-line'],
            ['savoirs-endogenes', 'Savoir endogène', 'ri-seedling-line'],
            ['sensibilisation', 'Action de sensibilisation', 'ri-megaphone-line'],
            ['politiques-publiques', 'Contribution aux politiques publiques', 'ri-government-line'],
            ['histoires-impact', 'Histoire d’impact', 'ri-chat-quote-line'],
        ];

        foreach ($entries as $i => [$slug, $name, $icon]) {
            DB::table('entry_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'page' => $slug,
                'sort_order' => $i, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('collaboration_requests');
        Schema::dropIfExists('entries');
        Schema::dropIfExists('entry_types');
        Schema::dropIfExists('training_registrations');
        Schema::dropIfExists('trainings');
        Schema::dropIfExists('training_types');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('programs');
    }
};
