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
                'title' => 'Kesehatan Keluarga Anda',
                'highlighted_text' => 'Prioritas Kami',
                'description' => 'Klinik Mutiara Bunda memberikan pelayanan kesehatan terbaik dengan pendekatan holistik, didukung oleh tim medis profesional dan fasilitas modern untuk kenyamanan Anda dan keluarga.',
                'primary_button_text' => 'Lihat Layanan',
                'primary_button_link' => '#layanan',
                'secondary_button_text' => 'Hubungi Kami',
                'secondary_button_link' => '#kontak',
                'badge_1_text' => 'Berpengalaman 14+ Tahun',
                'badge_2_text' => 'Fasilitas Modern & Lengkap',
                'hero_image' => 'assets/images/hero/hero-doctor.jpg',
                'clinic_experience' => '14+ tahun',
                'doctors_count' => 12,
                'is_active' => true,
            ]
        );
    }
}
