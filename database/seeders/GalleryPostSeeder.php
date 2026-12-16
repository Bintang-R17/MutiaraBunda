<?php

namespace Database\Seeders;

use App\Models\GalleryPost;
use Illuminate\Database\Seeder;

class GalleryPostSeeder extends Seeder
{
    /**
     * Contoh postingan tanpa foto; landing page menampilkan ilustrasi pengganti
     * sampai foto asli diunggah dari admin.
     */
    public function run(): void
    {
        $posts = [
            ['title' => 'Kelas yoga hamil pagi', 'category' => 'Yoga', 'days_ago' => 9],
            ['title' => 'Baby spa di kolam hangat', 'category' => 'Spa', 'days_ago' => 11],
            ['title' => 'Hari imunisasi anak', 'category' => 'Kegiatan', 'days_ago' => 14],
            ['title' => 'Kelas ibu hamil: persiapan menyusui', 'category' => 'Kegiatan', 'days_ago' => 17],
            ['title' => 'Pijat ibu hamil trimester tiga', 'category' => 'Spa', 'days_ago' => 19],
            ['title' => 'Kunjungan dokter kandungan', 'category' => 'Kegiatan', 'days_ago' => 24],
            ['title' => 'Ruang tunggu yang baru ditata', 'category' => 'Fasilitas', 'days_ago' => 28],
            ['title' => 'Kids spa akhir pekan', 'category' => 'Spa', 'days_ago' => 31],
            ['title' => 'Ruang periksa privat', 'category' => 'Fasilitas', 'days_ago' => 36],
        ];

        foreach ($posts as $post) {
            GalleryPost::updateOrCreate(
                ['title' => $post['title']],
                [
                    'category' => $post['category'],
                    'taken_on' => now()->subDays($post['days_ago'])->toDateString(),
                    'is_active' => true,
                ]
            );
        }
    }
}
