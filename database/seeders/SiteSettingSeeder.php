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
                'site_name' => 'Klinik Bunda Sejahtera',
                'site_subtitle' => 'Kesehatan Ibu & Anak',
                'logo_path' => null, // Bisa diisi nanti: 'assets/images/logo.png'
                'favicon_path' => null,
                'phone' => '(021) 000-0000',
                'phone_alt' => '(021) 111-1111',
                'email' => 'halo@bundasejahtera.example',
                'email_alt' => 'admin@bundasejahtera.example',
                'whatsapp' => 'https://wa.me/6281000000000',
                'address' => 'Jl. Melati No. 12, Kecamatan Sejahtera, Kota Contoh',
                'google_maps_url' => 'https://maps.google.com/?q=Klinik+Bunda+Sejahtera',
                'google_maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.123456789!2d110.123456!3d-7.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwMDcnMjQuNCJTIDExMMKwMDcnMjQuNCJF!5e0!3m2!1sen!2sid!4v1234567890',
                'social_media' => [
                    'facebook' => 'https://facebook.com/bundasejahtera.example',
                    'instagram' => 'https://instagram.com/bundasejahtera.example',
                    'youtube' => 'https://youtube.com/@bundasejahtera.example',
                ],
                'footer_text' => 'Merawat ibu, menjaga masa depan keluarga. Setiap langkah kecil dalam kehamilan kami dampingi dengan tenang.',
                'meta_description' => 'Klinik Bunda Sejahtera melayani kesehatan ibu dan anak: pemeriksaan kehamilan, persalinan, imunisasi, dan konsultasi keluarga.',
                'meta_keywords' => 'klinik ibu anak, pemeriksaan kehamilan, persalinan, imunisasi, kesehatan keluarga',
                'is_active' => true,
            ]
        );
    }
}
