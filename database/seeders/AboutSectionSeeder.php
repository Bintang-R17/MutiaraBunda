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
                'title' => 'Tentang Klinik Mutiara Bunda',
                'lead_text' => 'Klinik Mutiara Bunda adalah klinik kesehatan terpercaya yang telah melayani masyarakat Boyolali dan sekitarnya sejak tahun 2010.',
                'description' => 'Dengan tim dokter dan tenaga medis profesional yang berpengalaman, kami menyediakan layanan kesehatan komprehensif mulai dari pemeriksaan umum, kesehatan ibu dan anak, hingga layanan gawat darurat 24 jam. Fasilitas modern dan lingkungan yang bersih serta nyaman menjadi prioritas kami untuk memberikan pelayanan kesehatan terbaik bagi Anda dan keluarga.',
                'image_path' => 'assets/images/about/klinik-depan.jpg',
                'patients_count' => 5000,
                'doctors_count' => 12,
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
