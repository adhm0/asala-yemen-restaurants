<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('hero_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->default('home')->unique();
            $table->json('badge_text')->nullable();
            $table->json('headline_line_one');
            $table->json('headline_line_two')->nullable();
            $table->json('headline_line_three')->nullable();
            $table->json('description')->nullable();
            $table->json('primary_cta_text')->nullable();
            $table->string('primary_cta_url')->nullable();
            $table->json('secondary_cta_text')->nullable();
            $table->string('secondary_cta_url')->nullable();
            $table->boolean('search_enabled')->default(true);
            $table->json('search_placeholder')->nullable();
            $table->json('search_button_text')->nullable();
            $table->json('popular_label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_settings');
    }
};
