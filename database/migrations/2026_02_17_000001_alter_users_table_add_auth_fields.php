<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Alter table users - tambah kolom baru tanpa hapus data
        DB::statement('ALTER TABLE users MODIFY password VARCHAR(255)');
        
        // Tambah kolom role jika belum ada
        if (!Schema::hasColumn('users', 'role')) {
            DB::statement('ALTER TABLE users ADD COLUMN role VARCHAR(255) DEFAULT "staff" AFTER password');
        }
        
        // Tambah kolom remember_token jika belum ada
        if (!Schema::hasColumn('users', 'remember_token')) {
            DB::statement('ALTER TABLE users ADD COLUMN remember_token VARCHAR(100) NULL AFTER role');
        }
        
        // Tambah kolom timestamps jika belum ada
        if (!Schema::hasColumn('users', 'created_at')) {
            DB::statement('ALTER TABLE users ADD COLUMN created_at TIMESTAMP NULL');
            DB::statement('ALTER TABLE users ADD COLUMN updated_at TIMESTAMP NULL');
        }
        
        // Add unique constraint to username if not exists
        $indexes = DB::select('SHOW INDEX FROM users WHERE Key_name = "users_username_unique"');
        if (empty($indexes)) {
            DB::statement('ALTER TABLE users ADD UNIQUE KEY users_username_unique (username)');
        }

        // Update existing users - hash password yang masih plain text
        $users = DB::table('users')->get();
        foreach ($users as $user) {
            // Cek apakah password sudah di-hash (dimulai dengan $2y$)
            if (!str_starts_with($user->password, '$2y$')) {
                DB::table('users')
                    ->where('id', $user->id)
                    ->update([
                        'password' => bcrypt($user->password),
                        'role' => 'staff',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
            }
        }

        // Set role admin untuk user pertama
        DB::table('users')
            ->where('username', 'admin')
            ->orWhere('id', 1)
            ->update(['role' => 'admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'remember_token', 'created_at', 'updated_at']);
        });
    }
};
