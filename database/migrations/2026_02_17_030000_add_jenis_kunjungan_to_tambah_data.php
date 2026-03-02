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
        Schema::table('tambah_data', function (Blueprint $table) {
            $table->string('jenis_kunjungan', 50)->default('Konsultasi Umum')->after('id_pasien');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tambah_data', function (Blueprint $table) {
            $table->dropColumn('jenis_kunjungan');
        });
    }
};
