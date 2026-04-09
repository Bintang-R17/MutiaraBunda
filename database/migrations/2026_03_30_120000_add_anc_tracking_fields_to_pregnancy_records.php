<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pregnancy_records', function (Blueprint $table) {
            $table->date('hpl')->nullable()->after('hpht')->comment('Hari Perkiraan Lahir');
            $table->integer('kunjungan_ke')->nullable()->after('visit_id')->comment('Urutan kunjungan ANC pada episode berjalan');
            $table->string('djj', 30)->nullable()->after('tinggi_fundus')->comment('Denyut Jantung Janin');
        });
    }

    public function down(): void
    {
        Schema::table('pregnancy_records', function (Blueprint $table) {
            $table->dropColumn(['hpl', 'kunjungan_ke', 'djj']);
        });
    }
};
