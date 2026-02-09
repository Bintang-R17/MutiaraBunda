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
        Schema::create('immunization_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->onDelete('cascade');
            $table->date('tanggal_registrasi');
            $table->string('nomor_antrian')->unique();
            $table->enum('status', ['pending', 'completed'])->default('pending');
            $table->foreignId('petugas_registrasi')->constrained('users')->onDelete('cascade');
            $table->foreignId('petugas_vaksinasi')->nullable()->constrained('users')->onDelete('set null');
            $table->datetime('waktu_selesai')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('immunization_registrations');
    }
};
