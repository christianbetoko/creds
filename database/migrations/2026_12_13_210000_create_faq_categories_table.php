<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faq_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->foreignId('faq_category_id')->nullable()->after('id')
                ->constrained('faq_categories')->nullOnDelete();
        });

        $names = DB::table('faqs')->whereNotNull('category')->where('category', '!=', '')->distinct()->pluck('category');

        foreach ($names as $i => $name) {
            $id = DB::table('faq_categories')->insertGetId([
                'name' => $name, 'sort_order' => $i, 'is_active' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('faqs')->where('category', $name)->update(['faq_category_id' => $id]);
        }

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    public function down(): void
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->string('category')->nullable();
        });

        DB::table('faqs')->orderBy('id')->each(function ($faq) {
            $name = DB::table('faq_categories')->where('id', $faq->faq_category_id)->value('name');
            DB::table('faqs')->where('id', $faq->id)->update(['category' => $name]);
        });

        Schema::table('faqs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('faq_category_id');
        });

        Schema::dropIfExists('faq_categories');
    }
};
