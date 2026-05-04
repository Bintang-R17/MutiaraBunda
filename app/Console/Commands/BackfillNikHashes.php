<?php

namespace App\Console\Commands;

use App\Models\Baby;
use App\Models\Pasien;
use Illuminate\Console\Command;

class BackfillNikHashes extends Command
{
    protected $signature = 'nik:backfill';

    protected $description = 'Backfill nik_hash and nik_last4 for existing pasien and babies records.';

    public function handle(): int
    {
        $this->info('Backfilling NIK hashes for pasien...');
        $this->backfillPasien();

        $this->info('Backfilling NIK hashes for babies...');
        $this->backfillBabies();

        $this->info('Done.');

        return self::SUCCESS;
    }

    private function backfillPasien(): void
    {
        Pasien::query()
            ->whereNotNull('nik')
            ->where(function ($query) {
                $query->whereNull('nik_hash')->orWhereNull('nik_last4');
            })
            ->chunkById(100, function ($rows) {
                foreach ($rows as $pasien) {
                    $raw = $pasien->getRawOriginal('nik');
                    if (!$raw) {
                        continue;
                    }

                    try {
                        $nik = decrypt($raw);
                    } catch (\Exception $e) {
                        continue;
                    }

                    $normalized = Pasien::normalizeNik($nik);
                    if ($normalized === '') {
                        continue;
                    }

                    $pasien->forceFill([
                        'nik_hash' => Pasien::makeNikHash($normalized),
                        'nik_last4' => strlen($normalized) >= 4 ? substr($normalized, -4) : null,
                    ])->saveQuietly();
                }
            });
    }

    private function backfillBabies(): void
    {
        Baby::query()
            ->whereNotNull('nik')
            ->where(function ($query) {
                $query->whereNull('nik_hash')->orWhereNull('nik_last4');
            })
            ->chunkById(100, function ($rows) {
                foreach ($rows as $baby) {
                    $raw = $baby->getRawOriginal('nik');
                    if (!$raw) {
                        continue;
                    }

                    try {
                        $nik = decrypt($raw);
                    } catch (\Exception $e) {
                        continue;
                    }

                    $normalized = Baby::normalizeNik($nik);
                    if ($normalized === '') {
                        continue;
                    }

                    $baby->forceFill([
                        'nik_hash' => Baby::makeNikHash($normalized),
                        'nik_last4' => strlen($normalized) >= 4 ? substr($normalized, -4) : null,
                    ])->saveQuietly();
                }
            });
    }
}
