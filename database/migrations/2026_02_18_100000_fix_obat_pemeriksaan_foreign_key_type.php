<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up()
    {
        // Cek dan drop foreign key jika ada
        $foreignKeys = DB::select("
            SELECT CONSTRAINT_NAME 
            FROM information_schema.KEY_COLUMN_USAGE 
            WHERE TABLE_SCHEMA = DATABASE() 
            AND TABLE_NAME = 'obat_pemeriksaan' 
            AND COLUMN_NAME = 'tambah_data_id'
            AND REFERENCED_TABLE_NAME IS NOT NULL
        ");
        
        foreach ($foreignKeys as $key) {
            DB::statement("ALTER TABLE obat_pemeriksaan DROP FOREIGN KEY {$key->CONSTRAINT_NAME}");
        }
        
        // Drop kolom tambah_data_id yang salah tipe
        if (Schema::hasColumn('obat_pemeriksaan', 'tambah_data_id')) {
            DB::statement('ALTER TABLE obat_pemeriksaan DROP COLUMN tambah_data_id');
        }
        
        // Tambah kolom baru dengan tipe STRING yang benar
        Schema::table('obat_pemeriksaan', function (Blueprint $table) {
            $table->string('tambah_data_id', 20)->after('id');
            
            $table->foreign('tambah_data_id')
                  ->references('id_pemeriksaan')
                  ->on('tambah_data')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('obat_pemeriksaan', function (Blueprint $table) {
            $table->dropForeign(['tambah_data_id']);
            $table->dropColumn('tambah_data_id');
            
            $table->unsignedBigInteger('tambah_data_id')->after('id');
            
            $table->foreign('tambah_data_id')
                  ->references('id')
                  ->on('tambah_data')
                  ->onDelete('cascade');
        });
    }
};
