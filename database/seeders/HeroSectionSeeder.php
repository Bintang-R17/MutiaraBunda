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
        HeroSection::create([
            'title' => 'Kesehatan Keluarga Anda',
            'highlighted_text' => 'Prioritas Kami',
            'description' => 'Klinik Mutiara Bunda memberikan pelayanan kesehatan terbaik dengan pendekatan holistik, didukung oleh tim medis profesional dan fasilitas modern untuk kenyamanan Anda.',
            'primary_button_text' => 'Layanan Kami',
            'primary_button_link' => '#layanan',
            'secondary_button_text' => 'Hubungi Sekarang',
            'secondary_button_link' => 'tel:+6285725594681',
            'badge_1_text' => 'Berpengalaman 10+ th',
            'badge_2_text' => 'Fasilitas Modern',
            'hero_image' => null,
            'clinic_experience' => '10+ tahun',
            'doctors_count' => 10,
            'is_active' => true,
        ]);
    }
}
