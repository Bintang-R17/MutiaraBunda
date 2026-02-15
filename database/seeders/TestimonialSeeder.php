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
                'name' => 'Siti Nurhaliza',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Pelayanan di Klinik Mutiara Bunda sangat baik. Dokter dan stafnya ramah serta profesional. Fasilitas juga lengkap dan bersih.',
                'service' => 'Pemeriksaan Umum',
                'is_active' => true,
            ],
            [
                'name' => 'Ahmad Rizki',
                'photo' => null,
                'rating' => 4.5,
                'message' => 'Saya sangat puas dengan penanganan kesehatan anak saya. Dokter spesialis anaknya sangat sabar dan telaten dalam menjelaskan kondisi kesehatan.',
                'service' => 'Spesialis Anak',
                'is_active' => true,
            ],
            [
                'name' => 'Maya Indah',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Proses pemeriksaan cepat dan ruang tunggu nyaman. Harga yang ditawarkan juga terjangkau dengan kualitas pelayanan yang baik.',
                'service' => 'Kebidanan',
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'photo' => null,
                'rating' => 4.5,
                'message' => 'Klinik yang nyaman dengan pelayanan yang memuaskan. Tim medisnya sangat profesional dan menjelaskan dengan detail tentang kondisi kesehatan saya.',
                'service' => 'Pemeriksaan Umum',
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Lestari',
                'photo' => null,
                'rating' => 5.0,
                'message' => 'Sangat puas dengan pelayanan imunisasi anak di sini. Perawatnya ramah dan anak saya tidak takut. Harga juga sangat terjangkau.',
                'service' => 'Imunisasi Anak',
                'is_active' => true,
            ],
            [
                'name' => 'Rudi Hartono',
                'photo' => null,
                'rating' => 4.0,
                'message' => 'Lokasi strategis dan mudah dijangkau. Ruang tunggu nyaman dengan AC. Proses administrasi juga cepat dan tidak berbelit-belit.',
                'service' => 'Pemeriksaan Umum',
                'is_active' => true,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }
    }
}
