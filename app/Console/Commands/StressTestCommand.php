<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;

class StressTestCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stress:test 
                            {action=run : Action to perform (run|clean|status)}
                            {--records=25000 : Number of patient records to generate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Stress test utility untuk testing performa dengan data besar';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'run':
                $this->runStressTest();
                break;
            case 'clean':
                $this->cleanStressTest();
                break;
            case 'status':
                $this->showStatus();
                break;
            default:
                $this->error("Action tidak valid: {$action}");
                $this->info("Gunakan: run, clean, atau status");
        }

        return 0;
    }

    /**
     * Run stress test seeder
     */
    private function runStressTest()
    {
        $this->info('🚀 Memulai Stress Test...');
        $this->newLine();

        if (!$this->confirm('Ini akan menambahkan 105,000+ records ke database. Lanjutkan?', true)) {
            $this->warn('Stress test dibatalkan.');
            return;
        }

        $startTime = microtime(true);
        $startMemory = memory_get_usage(true);

        try {
            // Run seeder
            Artisan::call('db:seed', [
                '--class' => 'StressTestSeeder'
            ]);

            $endTime = microtime(true);
            $endMemory = memory_get_usage(true);

            $duration = round($endTime - $startTime, 2);
            $memoryUsed = round(($endMemory - $startMemory) / 1024 / 1024, 2);

            $this->newLine();
            $this->info("✅ Stress test selesai!");
            $this->info("⏱️  Waktu: {$duration} detik");
            $this->info("💾 Memory: {$memoryUsed} MB");

            $this->newLine();
            $this->showStatus();

        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            $this->error("Stack trace: " . $e->getTraceAsString());
        }
    }

    /**
     * Clean stress test data
     */
    private function cleanStressTest()
    {
        $this->warn('🗑️  Membersihkan data stress test...');
        $this->newLine();

        if (!$this->confirm('Ini akan menghapus semua data test. Yakin?', false)) {
            $this->info('Pembersihan dibatalkan.');
            return;
        }

        $startTime = microtime(true);

        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            // Count before delete
            $visitsCount = DB::table('visits')->count();
            $pemeriksaanCount = DB::table('tambah_data')->count();
            $pasienCount = DB::table('pasien')->count();

            // Delete data
            $this->info('Menghapus visits...');
            DB::table('visits')->truncate();

            $this->info('Menghapus pemeriksaan...');
            DB::table('tambah_data')->truncate();

            $this->info('Menghapus pasien...');
            DB::table('pasien')->truncate();

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $duration = round(microtime(true) - $startTime, 2);

            $this->newLine();
            $this->info("✅ Data berhasil dihapus!");
            $this->info("📊 Dihapus:");
            $this->line("   - Pasien: {$pasienCount}");
            $this->line("   - Pemeriksaan: {$pemeriksaanCount}");
            $this->line("   - Visits: {$visitsCount}");
            $this->info("⏱️  Waktu: {$duration} detik");

        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }
    }

    /**
     * Show current database status
     */
    private function showStatus()
    {
        $this->info('📊 Status Database:');
        $this->newLine();

        try {
            $pasienCount = DB::table('pasien')->count();
            $pemeriksaanCount = DB::table('tambah_data')->count();
            $visitsCount = DB::table('visits')->count();
            $usersCount = DB::table('users')->count();

            // Get database size
            $dbName = DB::connection()->getDatabaseName();
            $dbSize = DB::select("
                SELECT 
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM information_schema.TABLES
                WHERE table_schema = ?
            ", [$dbName]);

            $sizeInMB = $dbSize[0]->size_mb ?? 0;

            // Display in table format
            $this->table(
                ['Tabel', 'Jumlah Records'],
                [
                    ['Pasien', number_format($pasienCount)],
                    ['Pemeriksaan', number_format($pemeriksaanCount)],
                    ['Visits', number_format($visitsCount)],
                    ['Users', number_format($usersCount)],
                    ['---', '---'],
                    ['Total Records', number_format($pasienCount + $pemeriksaanCount + $visitsCount + $usersCount)],
                    ['Database Size', $sizeInMB . ' MB'],
                ]
            );

            // Performance recommendations
            $this->newLine();
            if ($pasienCount > 10000) {
                $this->warn('⚠️  Rekomendasi: Gunakan pagination dan indexing untuk performa optimal');
                
                // Check if indexes exist
                $this->info('💡 Tips Optimasi:');
                $this->line('   1. Tambahkan index: php artisan stress:optimize');
                $this->line('   2. Gunakan eager loading untuk relations');
                $this->line('   3. Cache hasil query yang sering diakses');
                $this->line('   4. Gunakan chunk() untuk data besar');
            }

        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }
}
