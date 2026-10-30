<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pasien', function (Blueprint $table) {
            if (!Schema::hasColumn('pasien', 'nama_ibu')) {
                $table->string('nama_ibu', 100)->nullable()->after('nama_kk');
            }
            if (!Schema::hasColumn('pasien', 'nama_ayah')) {
                $table->string('nama_ayah', 100)->nullable()->after('nama_ibu');
            }
            if (!Schema::hasColumn('pasien', 'legacy_baby_id')) {
                $table->unsignedBigInteger('legacy_baby_id')->nullable()->unique()->after('id');
            }
        });

        Schema::table('visits', function (Blueprint $table) {
            if (!Schema::hasColumn('visits', 'legacy_registration_id')) {
                $table->unsignedBigInteger('legacy_registration_id')->nullable()->unique()->after('id');
            }
        });

        Schema::table('immunization_records', function (Blueprint $table) {
            if (!Schema::hasColumn('immunization_records', 'harga')) {
                $table->decimal('harga', 10, 2)->nullable()->after('catatan_reaksi');
            }
        });

        Schema::table('immunization_registrations', function (Blueprint $table) {
            if (!Schema::hasColumn('immunization_registrations', 'migrated_at')) {
                $table->timestamp('migrated_at')->nullable()->after('waktu_selesai');
            }
        });

        Schema::table('tambah_data', function (Blueprint $table) {
            if (!Schema::hasColumn('tambah_data', 'catatan_medis')) {
                $table->text('catatan_medis')->nullable()->after('tindakan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tambah_data', function (Blueprint $table) {
            if (Schema::hasColumn('tambah_data', 'catatan_medis')) {
                $table->dropColumn('catatan_medis');
            }
        });

        Schema::table('immunization_registrations', function (Blueprint $table) {
            if (Schema::hasColumn('immunization_registrations', 'migrated_at')) {
                $table->dropColumn('migrated_at');
            }
        });

        Schema::table('immunization_records', function (Blueprint $table) {
            if (Schema::hasColumn('immunization_records', 'harga')) {
                $table->dropColumn('harga');
            }
        });

        Schema::table('visits', function (Blueprint $table) {
            if (Schema::hasColumn('visits', 'legacy_registration_id')) {
                $table->dropUnique(['legacy_registration_id']);
                $table->dropColumn('legacy_registration_id');
            }
        });

        Schema::table('pasien', function (Blueprint $table) {
            if (Schema::hasColumn('pasien', 'legacy_baby_id')) {
                $table->dropUnique(['legacy_baby_id']);
                $table->dropColumn('legacy_baby_id');
            }
            if (Schema::hasColumn('pasien', 'nama_ayah')) {
                $table->dropColumn('nama_ayah');
            }
            if (Schema::hasColumn('pasien', 'nama_ibu')) {
                $table->dropColumn('nama_ibu');
            }
        });
    }
};
