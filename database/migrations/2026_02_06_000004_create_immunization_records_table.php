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
        Schema::create('immunization_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits')->onDelete('cascade');
            
            // Data imunisasi
            $table->string('jenis_imunisasi'); // BCG, Polio, DPT, Campak, dll
            $table->integer('dosis_ke'); // 1, 2, 3
            $table->string('lokasi_suntik', 50)->nullable(); // lengan kiri, paha kanan, dll
            $table->text('catatan_reaksi')->nullable();
            
            $table->timestamps();
            
            // Index untuk tracking imunisasi
            $table->index('jenis_imunisasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('immunization_records');
    }
};
