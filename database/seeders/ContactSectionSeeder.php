<?php

namespace Database\Seeders;

use App\Models\ContactSection;
use Illuminate\Database\Seeder;

class ContactSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactSection::updateOrCreate(
            ['id' => 1],
            [
                'title' => 'Hubungi Kami',
                'description' => 'Kami siap melayani Anda 24 jam setiap hari. Jangan ragu untuk menghubungi kami jika Anda memiliki pertanyaan atau membutuhkan bantuan medis.',
                'address' => 'Jl. Raya Kopen, Kopen, Teras, Boyolali, Jawa Tengah 57372',
                'phone' => '+6285725594681',
                'phone_alt' => '(0276) 123456',
                'email' => 'info@klinik-mutiarabunda.com',
                'email_alt' => 'admin@klinik-mutiarabunda.com',
                'whatsapp' => '+6285725594681',
                'operating_hours' => 'Senin - Minggu: 24 Jam (Buka Setiap Hari)',
                'social_media' => [
                    'facebook' => 'https://facebook.com/klinikmutiarabunda',
                    'instagram' => 'https://instagram.com/klinik.mutiarabunda',
                    'twitter' => 'https://twitter.com/mutiarabunda',
                    'youtube' => 'https://youtube.com/@klinikmutiarabunda',
                ],
                'is_active' => true,
            ]
        );
    }
}
