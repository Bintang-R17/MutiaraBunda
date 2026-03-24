<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillPregnancyHphtCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'data:backfill-hpht
                            {--days=320 : Maximum gap in days to consider same pregnancy}
                            {--strategy=previous : Source strategy (previous|nearest)}
                            {--dry-run : Show affected records without updating data}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Backfill HPHT kosong dari riwayat kunjungan hamil sebelumnya pada pasien yang sama';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $daysWindow = (int) $this->option('days');
        $strategy = (string) $this->option('strategy');
        $dryRun = (bool) $this->option('dry-run');

        if ($daysWindow < 1) {
            $this->error('Nilai --days minimal 1.');
            return self::FAILURE;
        }

        if (!in_array($strategy, ['previous', 'nearest'], true)) {
            $this->error('Nilai --strategy harus "previous" atau "nearest".');
            return self::FAILURE;
        }

        $this->info('Memulai backfill HPHT kosong...');
        $this->line('Mode: ' . ($dryRun ? 'DRY RUN (tanpa update)' : 'UPDATE DATA'));
        $this->line('Strategi: ' . $strategy);
        $this->line('Window kehamilan aktif: ' . $daysWindow . ' hari');
        $this->newLine();

        $patientIds = DB::table('pregnancy_records as pr')
            ->join('visits as v', 'v.id', '=', 'pr.visit_id')
            ->where('v.jenis_kunjungan', 'hamil')
            ->whereNull('pr.hpht')
            ->distinct()
            ->pluck('v.patient_id');

        if ($patientIds->isEmpty()) {
            $this->info('Tidak ada record HPHT kosong yang perlu dibackfill.');
            return self::SUCCESS;
        }

        $patientsScanned = 0;
        $missingRecords = 0;
        $eligibleUpdates = 0;
        $fromPrevious = 0;
        $fromNext = 0;
        $skippedNoSource = 0;
        $skippedOutOfWindow = 0;

        $updates = [];

        foreach ($patientIds as $patientId) {
            $patientsScanned++;

            $rows = DB::table('pregnancy_records as pr')
                ->join('visits as v', 'v.id', '=', 'pr.visit_id')
                ->where('v.patient_id', $patientId)
                ->where('v.jenis_kunjungan', 'hamil')
                ->orderBy('v.waktu_datang', 'asc')
                ->select('pr.id', 'pr.hpht', 'v.waktu_datang')
                ->get();

            $nextKnownHpht = [];
            $nextKnownVisitDate = [];
            $futureHpht = null;
            $futureVisitDate = null;

            for ($idx = $rows->count() - 1; $idx >= 0; $idx--) {
                $nextKnownHpht[$idx] = $futureHpht;
                $nextKnownVisitDate[$idx] = $futureVisitDate;

                if (!empty($rows[$idx]->hpht)) {
                    $futureHpht = $rows[$idx]->hpht;
                    $futureVisitDate = Carbon::parse($rows[$idx]->waktu_datang);
                }
            }

            $lastKnownHpht = null;
            $lastKnownVisitDate = null;

            foreach ($rows as $idx => $row) {
                $visitDate = Carbon::parse($row->waktu_datang);

                if (!empty($row->hpht)) {
                    $lastKnownHpht = $row->hpht;
                    $lastKnownVisitDate = $visitDate;
                    continue;
                }

                $missingRecords++;

                $selectedHpht = null;
                $source = null;

                if (!empty($lastKnownHpht) && $lastKnownVisitDate) {
                    $gapPrev = $lastKnownVisitDate->diffInDays($visitDate);
                    if ($gapPrev <= $daysWindow) {
                        $selectedHpht = $lastKnownHpht;
                        $source = 'previous';
                    }
                }

                if ($strategy === 'nearest' && empty($selectedHpht)) {
                    $nextHpht = $nextKnownHpht[$idx] ?? null;
                    $nextVisitDate = $nextKnownVisitDate[$idx] ?? null;

                    if (!empty($nextHpht) && $nextVisitDate instanceof Carbon) {
                        $gapNext = $visitDate->diffInDays($nextVisitDate);
                        if ($gapNext <= $daysWindow) {
                            $selectedHpht = $nextHpht;
                            $source = 'next';
                        }
                    }
                }

                if (empty($selectedHpht)) {
                    $hasAnySource = (!empty($lastKnownHpht) && $lastKnownVisitDate)
                        || (!empty($nextKnownHpht[$idx] ?? null) && (($nextKnownVisitDate[$idx] ?? null) instanceof Carbon));

                    if ($hasAnySource) {
                        $skippedOutOfWindow++;
                    } else {
                        $skippedNoSource++;
                    }
                    continue;
                }

                $eligibleUpdates++;
                if ($source === 'previous') {
                    $fromPrevious++;
                }
                if ($source === 'next') {
                    $fromNext++;
                }

                $updates[] = [
                    'id' => $row->id,
                    'hpht' => $selectedHpht,
                ];
            }
        }

        if (!$dryRun && !empty($updates)) {
            DB::transaction(function () use ($updates) {
                foreach ($updates as $update) {
                    DB::table('pregnancy_records')
                        ->where('id', $update['id'])
                        ->update([
                            'hpht' => $update['hpht'],
                            'updated_at' => now(),
                        ]);
                }
            });
        }

        $this->table(
            ['Metrik', 'Jumlah'],
            [
                ['Pasien diproses', $patientsScanned],
                ['Record HPHT kosong', $missingRecords],
                ['Layak backfill', $eligibleUpdates],
                ['Sumber: visit sebelumnya', $fromPrevious],
                ['Sumber: visit sesudahnya (nearest)', $fromNext],
                ['Skip: tidak ada sumber HPHT sebelumnya', $skippedNoSource],
                ['Skip: lewat window hari', $skippedOutOfWindow],
                ['Record diupdate', $dryRun ? 0 : $eligibleUpdates],
            ]
        );

        if ($dryRun) {
            $this->newLine();
            $this->info('Dry run selesai. Jalankan tanpa --dry-run untuk menerapkan perubahan.');
        } else {
            $this->newLine();
            $this->info('Backfill selesai.');
        }

        return self::SUCCESS;
    }
}
