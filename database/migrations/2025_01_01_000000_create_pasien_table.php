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
        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('nama_kk', 100)->nullable()->comment('Nama Kepala Keluarga');
            $table->text('nik')->nullable()->comment('Nomor Induk Kependudukan (Encrypted)');
            $table->string('alamat', 255);
            $table->string('dukuh', 100)->nullable()->comment('Nama Dukuh/Dusun');
            $table->string('rt', 3)->nullable()->comment('RT');
            $table->string('rw', 3)->nullable()->comment('RW');
            $table->string('no_telp', 20);
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
