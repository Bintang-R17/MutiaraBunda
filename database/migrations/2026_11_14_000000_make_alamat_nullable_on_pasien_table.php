<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE pasien MODIFY alamat VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::table('pasien')->whereNull('alamat')->update(['alamat' => '']);
        DB::statement('ALTER TABLE pasien MODIFY alamat VARCHAR(255) NOT NULL');
    }
};
