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
        Schema::create('contact_sections', function (Blueprint $table) {
            $table->id();
            $table->string('title')->default('Hubungi Kami');
            $table->text('description')->nullable();
            $table->text('address');
            $table->string('phone');
            $table->string('phone_alt')->nullable();
            $table->string('email');
            $table->string('email_alt')->nullable();
            $table->string('whatsapp')->nullable();
            $table->text('operating_hours')->nullable();
            $table->json('social_media')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_sections');
    }
};
