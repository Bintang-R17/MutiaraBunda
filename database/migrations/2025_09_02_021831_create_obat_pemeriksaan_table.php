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
        Schema::create('obat_pemeriksaan', function (Blueprint $table) {
            $table->id();
            $table->string('id_pemeriksaan', 20);
            $table->unsignedBigInteger('id_obat');
            $table->integer('jumlah');
            $table->decimal('subtotal', 10, 2);

            $table->foreign('id_pemeriksaan')->references('id_pemeriksaan')->on('tambah_data')->onDelete('cascade');
            $table->foreign('id_obat')->references('id')->on('obat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obat_pemeriksaan');
    }
};
