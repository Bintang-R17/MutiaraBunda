<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('obat_pemeriksaan', function (Blueprint $table) {

            // Hapus foreign key lama kalau ada
            $table->dropForeign(['id_pemeriksaan']);

            // Hapus kolom lama
            $table->dropColumn('id_pemeriksaan');

            // Tambah kolom baru
            $table->unsignedBigInteger('tambah_data_id')->after('id');

            // Tambah foreign key baru
            $table->foreign('tambah_data_id')
                  ->references('id')
                  ->on('tambah_data')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('obat_pemeriksaan', function (Blueprint $table) {

            $table->dropForeign(['tambah_data_id']);
            $table->dropColumn('tambah_data_id');

            $table->string('id_pemeriksaan', 20);
        });
    }
};
