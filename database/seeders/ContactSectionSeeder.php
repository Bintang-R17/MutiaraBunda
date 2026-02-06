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
        ContactSection::create([
            'title' => 'Hubungi Kami',
            'description' => 'Kami siap membantu menjawab pertanyaan Anda dan memberikan informasi yang dibutuhkan tentang layanan kesehatan kami.',
            'address' => 'Kopen, Teras, Boyolali, Jawa Tengah',
            'phone' => '+6285725594681',
            'phone_alt' => null,
            'email' => 'info@mutiarabunda.com',
            'email_alt' => null,
            'whatsapp' => '+6285725594681',
            'operating_hours' => 'Senin - Minggu: 24 Jam',
            'social_media' => [
                'facebook' => 'https://facebook.com/mutiarabunda',
                'instagram' => 'https://instagram.com/mutiarabunda',
                'twitter' => 'https://twitter.com/mutiarabunda',
            ],
            'is_active' => true,
        ]);
    }
}
