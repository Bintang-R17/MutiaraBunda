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
        Schema::table('tambah_data', function (Blueprint $table) {
            // Tambahkan kolom visit_id sebagai foreign key ke tabel visits
            // Nullable karena data lama mungkin belum punya visit
            $table->foreignId('visit_id')
                  ->nullable()
                  ->after('id')
                  ->constrained('visits')
                  ->onDelete('cascade');
            
            // Index untuk performa query
            $table->index('visit_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tambah_data', function (Blueprint $table) {
            $table->dropForeign(['visit_id']);
            $table->dropIndex(['visit_id']);
            $table->dropColumn('visit_id');
        });
    }
};
