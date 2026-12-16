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
                'title' => 'Kami siap mendengar.',
                'description' => 'Ceritakan kebutuhan Anda. Tim kami akan membantu menjelaskan layanan, jadwal, dan langkah selanjutnya dengan bahasa yang mudah dipahami.',
                'address' => 'Jl. Melati No. 12, Kecamatan Sejahtera, Kota Contoh',
                'phone' => '(021) 000-0000',
                'phone_alt' => '(021) 111-1111',
                'email' => 'halo@bundasejahtera.example',
                'email_alt' => 'admin@bundasejahtera.example',
                'whatsapp' => 'https://wa.me/6281000000000',
                'operating_hours' => 'Senin - Minggu, 08.00 - 20.00',
                'social_media' => [
                    'facebook' => 'https://facebook.com/bundasejahtera.example',
                    'instagram' => 'https://instagram.com/bundasejahtera.example',
                    'youtube' => 'https://youtube.com/@bundasejahtera.example',
                ],
                'is_active' => true,
            ]
        );
    }
}
