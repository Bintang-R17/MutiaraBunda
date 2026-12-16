<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->string('image')->nullable()->after('description');
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('building_photo')->nullable()->after('favicon_path');
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->dropColumn('image');
        });

        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn('building_photo');
        });
    }
};
