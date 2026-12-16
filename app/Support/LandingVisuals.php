<?php

namespace App\Support;

/**
 * Memilih ikon (Healthicons) dan ilustrasi pengganti foto berdasarkan teks dari CMS,
 * supaya data baru dari admin tetap tampil dengan ikon yang sesuai.
 */
class LandingVisuals
{
    private const ICONS = [
        'usg|ultrason' => 'usg',
        'persalinan|bersalin|nifas|pemulihan' => 'bed',
        'imunisasi|vaksin' => 'vaccine',
        'keluarga berencana|\bkb\b|kontrasepsi' => 'kb',
        'kehamilan|hamil|kandungan' => 'pregnant',
        'anak|bayi|balita' => 'childcare',
        'laboratorium|\blab\b' => 'lab',
        'apotek|obat|vitamin' => 'meds',
        'spa|kolam' => 'swim',
        'yoga' => 'yoga',
        'tunggu' => 'people',
        'periksa|pemeriksaan|umum|konsultasi' => 'steth',
        'mushola|musala|musholla|masjid' => 'mosque',
        'parkir' => 'moto',
        'wi-?fi|internet|koneksi|kerja' => 'wifi',
    ];

    private const SCENES = [
        'yoga' => 'yoga',
        'usg|dokter' => 'usg',
        'tunggu' => 'wait',
        'kelas' => 'wait',
        'kids|balita|imunisasi|anak' => 'kid',
        'baby|bayi|kolam' => 'baby',
        'pijat|hamil|nifas|laktasi|ibu' => 'mom',
        'periksa|persalinan|bersalin' => 'exam',
    ];

    public static function icon(?string $text, string $fallback = 'steth'): string
    {
        return self::match(self::ICONS, $text) ?? $fallback;
    }

    public static function scene(?string $text, string $fallback = 'room'): string
    {
        return self::match(self::SCENES, $text) ?? $fallback;
    }

    private static function match(array $map, ?string $text): ?string
    {
        $text = mb_strtolower((string) $text);

        foreach ($map as $pattern => $key) {
            if (preg_match('/' . $pattern . '/u', $text)) {
                return $key;
            }
        }

        return null;
    }
}
