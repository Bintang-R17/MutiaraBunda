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
        Schema::create('tambah_data', function (Blueprint $table) {
            $table->id();
            $table->string('id_pemeriksaan', 20);
            $table->unsignedBigInteger('id_pasien');
            $table->dateTime('tanggal_periksa');
            $table->string('tensi', 20);
            $table->decimal('suhu', 4, 1);
            $table->integer('umur');
            $table->float('tinggi_badan');
            $table->float('berat_badan');
            $table->string('nama_pemeriksa', 100);
            $table->text('diagnosa');
            $table->text('tindakan');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['pending', 'completed']);

            // Index untuk foreign key dari obat_pemeriksaan
            $table->unique('id_pemeriksaan');

            $table->foreign('id_pasien')->references('id')->on('pasien')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tambah_data');
    }
};
