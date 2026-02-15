<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'site_name' => 'Klinik Mutiara Bunda',
                'site_subtitle' => 'Praktek Mandiri Bidan',
                'logo_path' => null, // Bisa diisi nanti: 'assets/images/logo.png'
                'favicon_path' => null,
                'phone' => '+6285725594681',
                'phone_alt' => '(0276) 123456',
                'email' => 'info@klinik-mutiarabunda.com',
                'email_alt' => 'admin@klinik-mutiarabunda.com',
                'whatsapp' => '+6285725594681',
                'address' => 'Jl. Raya Kopen, Kopen, Teras, Boyolali, Jawa Tengah 57372',
                'google_maps_url' => 'https://maps.google.com/?q=Klinik+Mutiara+Bunda+Boyolali',
                'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.123456789!2d110.123456!3d-7.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMDcnMjQuNCJTIDExMMKwMDcnMjQuNCJF!5e0!3m2!1sen!2sid!4v1234567890',
                'social_media' => [
                    'facebook' => 'https://facebook.com/klinikmutiarabunda',
                    'instagram' => 'https://instagram.com/klinik.mutiarabunda',
                    'twitter' => 'https://twitter.com/mutiarabunda',
                    'youtube' => 'https://youtube.com/@klinikmutiarabunda',
                ],
                'footer_text' => 'Melayani dengan hati untuk kesehatan yang lebih baik bagi masyarakat Indonesia.',
                'meta_description' => 'Klinik Mutiara Bunda - Praktek Mandiri Bidan di Boyolali. Layanan kesehatan ibu dan anak, pemeriksaan kehamilan, persalinan, KB, imunisasi, dan konsultasi kesehatan 24 jam.',
                'meta_keywords' => 'klinik boyolali, bidan boyolali, klinik mutiara bunda, pemeriksaan kehamilan, persalinan, kb, imunisasi, kesehatan ibu anak',
                'is_active' => true,
            ]
        );
    }
}
