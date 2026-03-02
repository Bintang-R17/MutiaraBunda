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
        Schema::table('pasien', function (Blueprint $table) {
            $table->string('desa', 100)->nullable()->after('rw')->comment('Desa/Kelurahan');
            $table->string('kecamatan', 100)->nullable()->after('desa')->comment('Kecamatan');
            $table->string('kabupaten', 100)->nullable()->after('kecamatan')->comment('Kabupaten/Kota');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pasien', function (Blueprint $table) {
            $table->dropColumn(['desa', 'kecamatan', 'kabupaten']);
        });
    }
};
