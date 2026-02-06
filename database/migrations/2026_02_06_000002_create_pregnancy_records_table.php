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
        Schema::create('pregnancy_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')->constrained('visits')->onDelete('cascade');
            
            // Data kehamilan
            $table->integer('usia_kehamilan')->comment('dalam minggu');
            $table->string('tekanan_darah', 20); // contoh: "120/80"
            $table->decimal('berat_badan', 5, 2); // kg
            $table->decimal('tinggi_fundus', 5, 2)->nullable()->comment('cm');
            
            // Keluhan dan tindakan
            $table->text('keluhan_utama')->nullable();
            $table->text('tindakan_saran');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pregnancy_records');
    }
};
