<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('babies', 'nik')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE babies MODIFY nik TEXT NULL');
            } elseif ($driver === 'pgsql') {
                DB::statement('ALTER TABLE babies ALTER COLUMN nik TYPE TEXT');
            }
        }

        Schema::table('pasien', function (Blueprint $table) {
            if (!Schema::hasColumn('pasien', 'nik_hash')) {
                $table->string('nik_hash', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('pasien', 'nik_last4')) {
                $table->string('nik_last4', 4)->nullable()->index();
            }
        });

        Schema::table('babies', function (Blueprint $table) {
            if (!Schema::hasColumn('babies', 'nik_hash')) {
                $table->string('nik_hash', 64)->nullable()->index();
            }
            if (!Schema::hasColumn('babies', 'nik_last4')) {
                $table->string('nik_last4', 4)->nullable()->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pasien', function (Blueprint $table) {
            if (Schema::hasColumn('pasien', 'nik_hash')) {
                $table->dropIndex(['nik_hash']);
                $table->dropColumn('nik_hash');
            }
            if (Schema::hasColumn('pasien', 'nik_last4')) {
                $table->dropIndex(['nik_last4']);
                $table->dropColumn('nik_last4');
            }
        });

        Schema::table('babies', function (Blueprint $table) {
            if (Schema::hasColumn('babies', 'nik_hash')) {
                $table->dropIndex(['nik_hash']);
                $table->dropColumn('nik_hash');
            }
            if (Schema::hasColumn('babies', 'nik_last4')) {
                $table->dropIndex(['nik_last4']);
                $table->dropColumn('nik_last4');
            }
        });

        if (Schema::hasColumn('babies', 'nik')) {
            $driver = Schema::getConnection()->getDriverName();
            if ($driver === 'mysql') {
                DB::statement('ALTER TABLE babies MODIFY nik VARCHAR(16) NULL');
            } elseif ($driver === 'pgsql') {
                DB::statement('ALTER TABLE babies ALTER COLUMN nik TYPE VARCHAR(16)');
            }
        }
    }
};
