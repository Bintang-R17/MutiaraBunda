<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use Illuminate\Database\Seeder;

class HeroSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HeroSection::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Menemani Bunda dari kehamilan',
                'highlighted_text' => 'hingga si kecil tumbuh.',
                'description' => 'Praktik mandiri bidan untuk pemeriksaan kehamilan, persalinan, imunisasi, dan kesehatan keluarga. Dilengkapi USG bersama dokter kandungan, Spa Baby & Mom, serta kelas yoga ibu hamil.',
                'primary_button_text' => 'Tanya via WhatsApp',
                'primary_button_link' => 'https://wa.me/6281000000000',
                'secondary_button_text' => 'Lihat layanan',
                'secondary_button_link' => '#kehamilan',
                'badge_1_text' => 'Klinik ibu & anak',
                'badge_2_text' => 'Dampingi setiap langkah',
                'hero_image' => null, // Upload via Admin Panel: Marketing > Hero Section
                'clinic_experience' => '14',
                'doctors_count' => 8,
                'is_active' => true,
            ]
        );
    }
}
