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
                'title' => 'Tentang BPM Mutiara Bunda',
                'lead_text' => 'BPM Mutiara Bunda adalah praktik mandiri bidan terpercaya yang telah melayani masyarakat Boyolali dan sekitarnya sejak tahun 2010.',
                'description' => 'Dengan tim bidan dan tenaga medis profesional yang berpengalaman, kami menyediakan layanan kesehatan komprehensif mulai dari pemeriksaan ibu dan anak, pemeriksaan kehamilan, persalinan, KB, imunisasi, hingga layanan konsultasi kesehatan. Fasilitas modern dan lingkungan yang bersih serta nyaman menjadi prioritas kami untuk memberikan pelayanan kesehatan terbaik bagi Anda dan keluarga.',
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
