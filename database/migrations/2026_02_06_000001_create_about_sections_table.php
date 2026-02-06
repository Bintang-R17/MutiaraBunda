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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('lead_text');
            $table->text('description');
            $table->string('image_path')->nullable();
            $table->integer('patients_count')->default(1000);
            $table->integer('doctors_count')->default(10);
            $table->integer('experience_years')->default(15);
            $table->boolean('service_24h')->default(true);
            $table->boolean('professional_team')->default(true);
            $table->boolean('modern_equipment')->default(true);
            $table->boolean('clean_environment')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_sections');
    }
};
