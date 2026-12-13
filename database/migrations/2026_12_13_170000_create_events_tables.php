<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('icon')->default('ri-calendar-event-line');
            $table->boolean('in_conferences')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('event_type');
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->string('location')->nullable();
            $table->boolean('is_online')->default(false);
            $table->string('online_url')->nullable();
            $table->json('speakers')->nullable();
            $table->json('program')->nullable();
            $table->boolean('registration_enabled')->default(true);
            $table->dateTime('registration_deadline')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('registration_url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->index(['is_published', 'starts_at']);
            $table->index('event_type');
        });

        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('organisation')->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();

            $table->unique(['event_id', 'email']);
        });

        $now = now();
        $types = [
            ['congres', 'Congrès scientifique annuel', 'ri-trophy-line', false],
            ['journee_scientifique', 'Journée scientifique interne', 'ri-microscope-line', false],
            ['seminaire', 'Séminaire interdisciplinaire', 'ri-presentation-line', false],
            ['panel', 'Panel d’experts', 'ri-group-line', true],
            ['table_ronde', 'Table ronde', 'ri-discuss-line', true],
            ['webinaire', 'Webinaire', 'ri-live-line', false],
            ['conference_publique', 'Conférence publique', 'ri-mic-line', true],
        ];
        foreach ($types as $i => [$slug, $name, $icon, $conf]) {
            DB::table('event_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon, 'in_conferences' => $conf,
                'sort_order' => $i + 1, 'is_active' => true, 'created_at' => $now, 'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
        Schema::dropIfExists('events');
        Schema::dropIfExists('event_types');
    }
};
