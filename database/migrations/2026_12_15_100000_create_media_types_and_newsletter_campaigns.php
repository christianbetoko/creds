<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_types', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('icon')->default('ri-file-line');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $types = [
            ['communique', 'Communiqués', 'ri-megaphone-line'],
            ['interview', 'Interviews', 'ri-mic-line'],
            ['video', 'Vidéos', 'ri-movie-line'],
            ['podcast', 'Podcasts', 'ri-headphone-line'],
            ['presse', 'Revue de presse', 'ri-newspaper-line'],
        ];

        foreach ($types as $i => [$slug, $name, $icon]) {
            DB::table('media_types')->insert([
                'slug' => $slug, 'name' => $name, 'icon' => $icon,
                'sort_order' => $i, 'is_active' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
        }

        Schema::create('newsletter_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->longText('body');
            $table->string('status')->default('draft');
            $table->unsignedInteger('recipients_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->timestamp('unsubscribed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('newsletter_subscribers', function (Blueprint $table) {
            $table->dropColumn('unsubscribed_at');
        });
        Schema::dropIfExists('newsletter_campaigns');
        Schema::dropIfExists('media_types');
    }
};
