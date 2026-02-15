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
            
            // Landing Page Sections
            SiteSettingSeeder::class,
            HeroSectionSeeder::class,
            AboutSectionSeeder::class,
            ServiceSeeder::class,
            FacilitySeeder::class,
            ContactSectionSeeder::class,
            TestimonialSeeder::class,
        ]);
    }
}
