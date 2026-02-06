<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // User Management (harus pertama)
            UserSeeder::class,
            
            // Master Data
            PasienSeeder::class,
            ObatSeeder::class,
            
            // Transaksi (harus setelah master data)
            PemeriksaanSeeder::class,
            ObatPemeriksaanSeeder::class,
            
            // Marketing seeders tidak dipanggil disini
            // (AboutSectionSeeder, FacilitySeeder, ContactSectionSeeder, 
            // HeroSectionSeeder, ServiceSeeder) - run manually jika diperlukan
        ]);
    }
}
