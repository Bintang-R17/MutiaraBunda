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
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('pasien')->onDelete('cascade');
            $table->foreignId('bidan_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Jenis kunjungan: hamil, anak, umum, imunisasi
            $table->enum('jenis_kunjungan', ['hamil', 'anak', 'umum', 'imunisasi']);
            
            $table->dateTime('waktu_datang');
            $table->dateTime('waktu_selesai')->nullable();
            $table->text('catatan_singkat')->nullable();
            
            // Status untuk tracking
            $table->enum('status', ['waiting', 'in_progress', 'completed'])->default('waiting');
            
            $table->timestamps();
            
            // Index untuk performa
            $table->index(['patient_id', 'created_at']);
            $table->index('jenis_kunjungan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
