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
            $table->date('hpht')->nullable()->after('visit_id')->comment('Hari Pertama Haid Terakhir');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pregnancy_records', function (Blueprint $table) {
            $table->dropColumn('hpht');
        });
    }
};
