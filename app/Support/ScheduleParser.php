<?php

namespace App\Support;

/**
 * Membaca teks jadwal bebas dari CMS, misalnya "Senin - Jumat, 08.00 - 16.00",
 * "Setiap hari" atau "Sabtu", menjadi hari (0 = Senin ... 6 = Minggu) dan jam.
 */
class ScheduleParser
{
    public const DAYS = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    private const ALIASES = [
        'senin' => 0, 'selasa' => 1, 'rabu' => 2, 'kamis' => 3,
        'jumat' => 4, "jum'at" => 4, 'sabtu' => 5, 'minggu' => 6, 'ahad' => 6,
    ];

    /**
     * @param  array<int, array{day?: ?string, start?: ?string, end?: ?string}>|string|null  $schedule
     * @return array{days: int[], hours: array<int, ?string>, label: string}
     */
    public static function parse(array|string|null $schedule): array
    {
        $entries = is_array($schedule) ? $schedule : [['day' => (string) $schedule]];
        $hours = [];
        $labels = [];

        foreach ($entries as $entry) {
            $text = trim((string) ($entry['day'] ?? ''));
            $start = self::time($entry['start'] ?? null);
            $end = self::time($entry['end'] ?? null);

            // Jam yang ditulis menyatu dengan hari: "Senin - Jumat, 08.00 - 16.00"
            if (! $start && preg_match('/(\d{1,2}[.:]\d{2})\s*(?:-|–|s\/d|sampai)\s*(\d{1,2}[.:]\d{2})/u', $text, $m)) {
                $start = self::time($m[1]);
                $end = self::time($m[2]);
                $text = trim(str_replace($m[0], '', $text), " ,\t");
            }

            $range = $start ? ($end ? "{$start} – {$end}" : $start) : null;

            foreach (self::days($text) as $day) {
                $hours[$day] = $range;
            }

            if ($text !== '' || $range) {
                $labels[] = trim(self::dashes($text) . ($range ? ', ' . $range : ''), ', ');
            }
        }

        ksort($hours);

        return [
            'days' => array_keys($hours),
            'hours' => $hours,
            'label' => implode('; ', array_filter($labels)),
        ];
    }

    /**
     * @return int[]
     */
    public static function days(string $text): array
    {
        $text = mb_strtolower(trim($text));

        if ($text === '') {
            return [];
        }

        if (preg_match('/(setiap|tiap)\s+hari|everyday|setiap\s+saat/u', $text)) {
            return range(0, 6);
        }

        $days = [];

        // Rentang: "senin - jumat", "senin s/d jumat", "senin sampai jumat"
        $pattern = '/(' . self::namePattern() . ')\s*(?:-|–|s\/d|sampai|hingga)\s*(' . self::namePattern() . ')/u';
        $text = preg_replace_callback($pattern, function ($m) use (&$days) {
            $from = self::ALIASES[$m[1]];
            $to = self::ALIASES[$m[2]];

            for ($i = $from; ; $i = ($i + 1) % 7) {
                $days[] = $i;
                if ($i === $to) {
                    break;
                }
            }

            return ' ';
        }, $text);

        // Hari tunggal: "senin, rabu & jumat"
        preg_match_all('/' . self::namePattern() . '/u', $text, $matches);
        foreach ($matches[0] as $name) {
            $days[] = self::ALIASES[$name];
        }

        $days = array_values(array_unique($days));
        sort($days);

        return $days;
    }

    private static function namePattern(): string
    {
        return implode('|', array_map(fn ($name) => preg_quote($name, '/'), array_keys(self::ALIASES)));
    }

    private static function time(?string $value): ?string
    {
        $value = trim((string) $value);

        if (! preg_match('/^(\d{1,2})[.:](\d{2})/', $value, $m)) {
            return null;
        }

        return str_pad($m[1], 2, '0', STR_PAD_LEFT) . '.' . $m[2];
    }

    private static function dashes(string $text): string
    {
        return preg_replace('/\s*-\s*/', ' – ', $text);
    }
}
