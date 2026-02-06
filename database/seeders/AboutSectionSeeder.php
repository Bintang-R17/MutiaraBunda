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
        AboutSection::create([
            'title' => 'Tentang Klinik Mutiara Bunda',
            'lead_text' => 'Didirikan pada tahun 2010, Klinik Mutiara Bunda berkomitmen untuk memberikan layanan kesehatan terbaik bagi masyarakat.',
            'description' => 'Dengan tim dokter dan tenaga medis yang berpengalaman, kami menyediakan layanan kesehatan yang komprehensif dalam lingkungan yang nyaman dan modern. Kami terus mengembangkan fasilitas dan layanan untuk memenuhi kebutuhan kesehatan pasien kami.',
            'image_path' => null,
            'patients_count' => 1000,
            'doctors_count' => 10,
            'experience_years' => 15,
            'service_24h' => true,
            'professional_team' => true,
            'modern_equipment' => true,
            'clean_environment' => true,
            'is_active' => true,
        ]);
    }
}
