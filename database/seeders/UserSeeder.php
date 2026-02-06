<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'id' => 1,
                'username' => 'admin',
                'password' => 'admin123',
            ],
            [
                'id' => 2,
                'username' => 'receptionist',
                'password' => 'recep123',
            ],
            [
                'id' => 3,
                'username' => 'doctor',
                'password' => 'doctor123',
            ],
            [
                'id' => 4,
                'username' => 'staff',
                'password' => 'staff123',
            ],
            [
                'id' => 5,
                'username' => 'manager',
                'password' => 'manager123',
            ],
        ]);
    }
}
