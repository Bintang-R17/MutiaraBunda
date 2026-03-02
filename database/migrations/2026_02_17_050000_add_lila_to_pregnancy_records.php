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
        Schema::table('pregnancy_records', function (Blueprint $table) {
            // Tambah LILA (Lingkar Lengan Atas) untuk screening gizi ibu hamil
            $table->decimal('lila', 4, 1)
                  ->nullable()
                  ->after('berat_badan')
                  ->comment('Lingkar Lengan Atas dalam cm');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pregnancy_records', function (Blueprint $table) {
            $table->dropColumn('lila');
        });
    }
};
