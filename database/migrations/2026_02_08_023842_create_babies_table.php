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
        Schema::create('babies', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bayi');
            $table->date('tanggal_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nama_ibu');
            $table->string('nama_ayah')->nullable();
            $table->text('alamat');
            $table->string('no_telp', 20);
            $table->decimal('berat_lahir', 5, 2)->nullable()->comment('dalam kg');
            $table->decimal('tinggi_lahir', 5, 2)->nullable()->comment('dalam cm');
            $table->string('golongan_darah', 5)->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('babies');
    }
};
