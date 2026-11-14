<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('immunization_records', 'harga')) {
            Schema::table('immunization_records', function (Blueprint $table) {
                $table->dropColumn('harga');
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('immunization_records', 'harga')) {
            Schema::table('immunization_records', function (Blueprint $table) {
                $table->decimal('harga', 10, 2)->nullable()->after('catatan_reaksi');
            });
        }
    }
};
