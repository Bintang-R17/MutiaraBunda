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
            
            // Visits (harus sebelum Pemeriksaan untuk foreign key)
            VisitSeeder::class,
            
            // Transaksi (harus setelah master data dan visits)
            PemeriksaanSeeder::class,
            ObatPemeriksaanSeeder::class,
            
            // Landing Page Sections
            SiteSettingSeeder::class,
            HeroSectionSeeder::class,
            AboutSectionSeeder::class,
            ServiceSeeder::class,
            FacilitySeeder::class,
            TeamSeeder::class,
            ContactSectionSeeder::class,
            TestimonialSeeder::class,
            TreatmentSeeder::class,
            FaqSeeder::class,
            GalleryPostSeeder::class,
            DoctorVisitSeeder::class,
        ]);
    }
}
