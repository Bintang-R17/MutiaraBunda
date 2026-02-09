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
        Schema::table('immunization_registrations', function (Blueprint $table) {
            // Drop foreign key and pasien_id column
            $table->dropForeign(['pasien_id']);
            $table->dropColumn('pasien_id');
            
            // Add baby_id column with foreign key
            $table->foreignId('baby_id')->after('id')->constrained('babies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('immunization_registrations', function (Blueprint $table) {
            // Drop baby_id
            $table->dropForeign(['baby_id']);
            $table->dropColumn('baby_id');
            
            // Restore pasien_id
            $table->foreignId('pasien_id')->after('id')->constrained('pasien')->onDelete('cascade');
        });
    }
};
