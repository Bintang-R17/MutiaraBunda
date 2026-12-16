<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Contoh isi; jawaban final sebaiknya ditulis bidan dari admin.
     */
    public function run(): void
    {
        $faqs = [
            ['question' => 'Apakah perlu membuat janji dulu?', 'answer' => 'Tidak perlu. Datang langsung pada jam praktik dan Bunda akan dilayani sesuai urutan kedatangan. WhatsApp bisa dipakai untuk bertanya lebih dulu.'],
            ['question' => 'Kapan dokter kandungan datang untuk USG?', 'answer' => 'Dokter kandungan mitra datang pada tanggal tertentu setiap bulan. Tanggal dan jamnya bisa dilihat di kalender jadwal dokter.'],
            ['question' => 'Spa bisa untuk usia berapa?', 'answer' => 'Spa Mom untuk ibu hamil, ibu setelah melahirkan, dan ibu menyusui. Spa Baby untuk bayi dan anak hingga usia 5 tahun.'],
            ['question' => 'Apakah ibu hamil aman ikut pijat dan yoga?', 'answer' => 'Sebelum mulai, bidan akan menanyakan usia kehamilan dan kondisi Bunda. Gerakan disesuaikan, dan bila ada kondisi tertentu bidan akan menyarankan untuk menunda.'],
            ['question' => 'Selain kehamilan, keluhan apa saja yang bisa diperiksa?', 'answer' => 'Keluhan umum keluarga seperti pusing, masuk angin, atau demam, serta imunisasi dan pemantauan tumbuh kembang anak. Bila perlu, bidan akan merujuk ke fasilitas yang sesuai.'],
        ];

        foreach ($faqs as $order => $faq) {
            Faq::updateOrCreate(
                ['question' => $faq['question']],
                $faq + ['display_order' => $order + 1, 'is_active' => true]
            );
        }
    }
}
