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
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('highlighted_text')->nullable();
            $table->text('description');
            $table->string('primary_button_text')->default('Layanan Kami');
            $table->string('primary_button_link')->default('#layanan');
            $table->string('secondary_button_text')->default('Hubungi Sekarang');
            $table->string('secondary_button_link')->nullable();
            $table->string('badge_1_text')->nullable();
            $table->string('badge_2_text')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('clinic_experience')->nullable();
            $table->integer('doctors_count')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_sections');
    }
};
