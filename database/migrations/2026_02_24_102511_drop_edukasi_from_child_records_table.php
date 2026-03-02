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
        Schema::table('child_records', function (Blueprint $table) {
            $table->dropColumn('tindakan_edukasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('child_records', function (Blueprint $table) {
            $table->string('tindakan_edukasi', 500)->nullable();
        });
    }
};
