<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use Illuminate\Database\Seeder;

class AboutSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        AboutSection::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Kesehatan dimulai dari rumah.',
                'lead_text' => 'Kami percaya perawatan yang baik dimulai dari kepercayaan yang dibangun perlahan, satu kunjungan dalam satu waktu.',
                'description' => 'Klinik Bunda Sejahtera hadir sebagai ruang aman bagi ibu, bayi, dan keluarga. Kami menggabungkan layanan kebidanan yang profesional dengan sikap ramah, agar setiap pertanyaan kecil mendapat jawaban yang jelas.',
                'vision' => 'Menjadi klinik ibu dan anak yang dipercaya keluarga, dengan layanan aman, nyaman, dan berpusat pada kesehatan jangka panjang.',
                'mission' => 'Mendampingi setiap fase kehamilan dan tumbuh kembang anak melalui pemeriksaan rutin, edukasi, dan fasilitas yang bersih serta modern.',
                'image_path' => null, // Upload via Admin Panel: Marketing > About Section
                'patients_count' => 5000,
                'doctors_count' => 8,
                'experience_years' => 14,
                'service_24h' => true,
                'professional_team' => true,
                'modern_equipment' => true,
                'clean_environment' => true,
                'is_active' => true,
            ]
        );
    }
}
