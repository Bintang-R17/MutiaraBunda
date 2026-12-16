<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $testimonials = [
            [
                'name' => 'Ibu Alya',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Pertama kali ke sini saya agak gugup, tetapi bidannya menjelaskan setiap langkah dengan sabar. Pulang dari pemeriksaan saya merasa jauh lebih tenang.',
                'service' => 'Pemeriksaan kehamilan',
                'is_active' => true,
            ],
            [
                'name' => 'Ibu Dinda',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Seluruh proses persalinan terasa sudah tertata. Saya merasa didampingi, bukan dijadikan pasien yang hanya menerima instruksi.',
                'service' => 'Persalinan',
                'is_active' => true,
            ],
            [
                'name' => 'Bapak Farhan',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Anak saya biasanya takut ke tempat baru, tapi di sini ruangannya hangat dan petugasnya ramah. Jadwal imunisasinya juga selalu diingatkan.',
                'service' => 'Imunisasi anak',
                'is_active' => true,
            ],
            [
                'name' => 'Ibu Nabila',
                'photo' => null,
                'rating' => 4.5,
                'message' => 'Banyak pertanyaan kecil yang tidak saya berani tanya di tempat lain. Di sini semua dijawab dengan jelas tanpa merasa terburu-buru.',
                'service' => 'Konsultasi bayi',
                'is_active' => true,
            ],
            [
                'name' => 'Ibu Rania',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Ruang tunggunya nyaman dan proses pendaftarannya singkat. Saya dapat mengajak anak saya tanpa merasa ribet.',
                'service' => 'Kesehatan umum',
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['name' => $testimonial['name']],
                $testimonial
            );
        }
    }
}
