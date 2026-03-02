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
        Schema::create('kb_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visit_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('metode_kb'); // suntik, iud, implan, pil
            $table->string('jenis_detail')->nullable(); // 1 bulan, andalan, dll

            $table->integer('jumlah_anak_laki')->default(0);
            $table->integer('jumlah_anak_perempuan')->default(0);

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kbrecords');
    }
};
