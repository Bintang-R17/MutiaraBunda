<?php

namespace App\Support;

class WhatsApp
{
    /**
     * Ambil nomor WhatsApp dalam format internasional (62...) dari isian CMS
     * seperti "https://wa.me/6281...", "+62 812-..." atau "0812...".
     */
    public static function number(?string ...$candidates): ?string
    {
        foreach ($candidates as $value) {
            $digits = preg_replace('/\D+/', '', (string) $value);

            if ($digits === '' || strlen($digits) < 8) {
                continue;
            }

            if (str_starts_with($digits, '0')) {
                $digits = '62' . substr($digits, 1);
            }

            return $digits;
        }

        return null;
    }

    public static function link(?string $number, string $message = ''): ?string
    {
        if (! $number) {
            return null;
        }

        $url = 'https://wa.me/' . $number;

        return $message === '' ? $url : $url . '?text=' . rawurlencode($message);
    }
}
