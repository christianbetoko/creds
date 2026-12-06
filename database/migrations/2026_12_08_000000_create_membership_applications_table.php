<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('membership_applications', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_type');
            $table->string('full_name');
            $table->string('post_name')->nullable();
            $table->string('first_name');
            $table->string('sex');
            $table->date('birth_date');
            $table->string('nationality');
            $table->string('profession');
            $table->string('institution')->nullable();
            $table->string('function')->nullable();
            $table->string('organization_name')->nullable();
            $table->string('acronym')->nullable();
            $table->string('legal_status')->nullable();
            $table->string('registration_number')->nullable();
            $table->string('address');
            $table->string('city');
            $table->string('province');
            $table->string('country');
            $table->string('phone', 50);
            $table->string('email');
            $table->string('website')->nullable();
            $table->string('membership_category');
            $table->json('expertise_areas');
            $table->string('other_expertise')->nullable();
            $table->json('membership_conditions');
            $table->json('financial_commitments');
            $table->json('participation')->nullable();
            $table->json('documents')->nullable();
            $table->boolean('declaration_accepted')->default(false);
            $table->string('declarant_name');
            $table->date('declared_at');
            $table->enum('status', ['new', 'reviewing', 'approved', 'rejected'])->default('new');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_applications');
    }
};
