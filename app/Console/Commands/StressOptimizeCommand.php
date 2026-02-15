<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StressOptimizeCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stress:optimize 
                            {action=add : Action (add|remove|check)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tambah/hapus database indexes untuk optimasi performa';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'add':
                $this->addIndexes();
                break;
            case 'remove':
                $this->removeIndexes();
                break;
            case 'check':
                $this->checkIndexes();
                break;
            default:
                $this->error("Action tidak valid: {$action}");
                $this->info("Gunakan: add, remove, atau check");
        }

        return 0;
    }

    /**
     * Add performance indexes
     */
    private function addIndexes()
    {
        $this->info('🔧 Menambahkan indexes untuk optimasi...');
        $this->newLine();

        $startTime = microtime(true);
        $addedIndexes = 0;

        try {
            // Indexes untuk tabel pasien
            if (!$this->indexExists('pasien', 'idx_nama')) {
                DB::statement('ALTER TABLE pasien ADD INDEX idx_nama (nama)');
                $this->line('✅ Added: pasien.idx_nama');
                $addedIndexes++;
            }

            if (!$this->indexExists('pasien', 'idx_tanggal_lahir')) {
                DB::statement('ALTER TABLE pasien ADD INDEX idx_tanggal_lahir (tanggal_lahir)');
                $this->line('✅ Added: pasien.idx_tanggal_lahir');
                $addedIndexes++;
            }

            if (!$this->indexExists('pasien', 'idx_jenis_kelamin')) {
                DB::statement('ALTER TABLE pasien ADD INDEX idx_jenis_kelamin (jenis_kelamin)');
                $this->line('✅ Added: pasien.idx_jenis_kelamin');
                $addedIndexes++;
            }

            if (!$this->indexExists('pasien', 'idx_created_at')) {
                DB::statement('ALTER TABLE pasien ADD INDEX idx_created_at (created_at)');
                $this->line('✅ Added: pasien.idx_created_at');
                $addedIndexes++;
            }

            // Indexes untuk tabel tambah_data (pemeriksaan)
            if (!$this->indexExists('tambah_data', 'idx_id_pasien')) {
                DB::statement('ALTER TABLE tambah_data ADD INDEX idx_id_pasien (id_pasien)');
                $this->line('✅ Added: tambah_data.idx_id_pasien');
                $addedIndexes++;
            }

            if (!$this->indexExists('tambah_data', 'idx_tanggal_periksa')) {
                DB::statement('ALTER TABLE tambah_data ADD INDEX idx_tanggal_periksa (tanggal_periksa)');
                $this->line('✅ Added: tambah_data.idx_tanggal_periksa');
                $addedIndexes++;
            }

            if (!$this->indexExists('tambah_data', 'idx_status')) {
                DB::statement('ALTER TABLE tambah_data ADD INDEX idx_status (status)');
                $this->line('✅ Added: tambah_data.idx_status');
                $addedIndexes++;
            }

            if (!$this->indexExists('tambah_data', 'idx_diagnosa')) {
                DB::statement('ALTER TABLE tambah_data ADD INDEX idx_diagnosa (diagnosa)');
                $this->line('✅ Added: tambah_data.idx_diagnosa');
                $addedIndexes++;
            }

            // Indexes untuk tabel visits
            if (Schema::hasTable('visits')) {
                if (!$this->indexExists('visits', 'idx_patient_id')) {
                    DB::statement('ALTER TABLE visits ADD INDEX idx_patient_id (patient_id)');
                    $this->line('✅ Added: visits.idx_patient_id');
                    $addedIndexes++;
                }

                if (!$this->indexExists('visits', 'idx_bidan_id')) {
                    DB::statement('ALTER TABLE visits ADD INDEX idx_bidan_id (bidan_id)');
                    $this->line('✅ Added: visits.idx_bidan_id');
                    $addedIndexes++;
                }

                if (!$this->indexExists('visits', 'idx_waktu_datang')) {
                    DB::statement('ALTER TABLE visits ADD INDEX idx_waktu_datang (waktu_datang)');
                    $this->line('✅ Added: visits.idx_waktu_datang');
                    $addedIndexes++;
                }

                if (!$this->indexExists('visits', 'idx_status')) {
                    DB::statement('ALTER TABLE visits ADD INDEX idx_status (status)');
                    $this->line('✅ Added: visits.idx_status');
                    $addedIndexes++;
                }

                if (!$this->indexExists('visits', 'idx_jenis_kunjungan')) {
                    DB::statement('ALTER TABLE visits ADD INDEX idx_jenis_kunjungan (jenis_kunjungan)');
                    $this->line('✅ Added: visits.idx_jenis_kunjungan');
                    $addedIndexes++;
                }
            }

            $duration = round(microtime(true) - $startTime, 2);

            $this->newLine();
            $this->info("✅ Selesai! {$addedIndexes} indexes ditambahkan");
            $this->info("⏱️  Waktu: {$duration} detik");

            if ($addedIndexes === 0) {
                $this->warn("ℹ️  Semua indexes sudah ada");
            }

        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }

    /**
     * Remove performance indexes
     */
    private function removeIndexes()
    {
        $this->warn('🗑️  Menghapus indexes...');
        $this->newLine();

        if (!$this->confirm('Yakin ingin menghapus semua indexes optimasi?', false)) {
            $this->info('Pembatalan dihapus.');
            return;
        }

        $removedIndexes = 0;

        try {
            // Remove indexes dari pasien
            $indexes = ['idx_nama', 'idx_tanggal_lahir', 'idx_jenis_kelamin', 'idx_created_at'];
            foreach ($indexes as $index) {
                if ($this->indexExists('pasien', $index)) {
                    DB::statement("ALTER TABLE pasien DROP INDEX {$index}");
                    $this->line("✅ Removed: pasien.{$index}");
                    $removedIndexes++;
                }
            }

            // Remove indexes dari tambah_data
            $indexes = ['idx_id_pasien', 'idx_tanggal_periksa', 'idx_status', 'idx_diagnosa'];
            foreach ($indexes as $index) {
                if ($this->indexExists('tambah_data', $index)) {
                    DB::statement("ALTER TABLE tambah_data DROP INDEX {$index}");
                    $this->line("✅ Removed: tambah_data.{$index}");
                    $removedIndexes++;
                }
            }

            // Remove indexes dari visits
            if (Schema::hasTable('visits')) {
                $indexes = ['idx_patient_id', 'idx_bidan_id', 'idx_waktu_datang', 'idx_status', 'idx_jenis_kunjungan'];
                foreach ($indexes as $index) {
                    if ($this->indexExists('visits', $index)) {
                        DB::statement("ALTER TABLE visits DROP INDEX {$index}");
                        $this->line("✅ Removed: visits.{$index}");
                        $removedIndexes++;
                    }
                }
            }

            $this->newLine();
            $this->info("✅ {$removedIndexes} indexes dihapus");

        } catch (\Exception $e) {
            $this->error("❌ Error: " . $e->getMessage());
        }
    }

    /**
     * Check existing indexes
     */
    private function checkIndexes()
    {
        $this->info('🔍 Memeriksa indexes...');
        $this->newLine();

        $tables = ['pasien', 'tambah_data', 'visits'];
        
        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) {
                $this->warn("⚠️  Table '{$table}' tidak ditemukan");
                continue;
            }

            $this->info("📋 Table: {$table}");
            
            $indexes = DB::select("SHOW INDEX FROM {$table}");
            
            if (empty($indexes)) {
                $this->line("   Tidak ada index");
            } else {
                $indexGroups = [];
                foreach ($indexes as $index) {
                    $indexGroups[$index->Key_name][] = $index->Column_name;
                }

                foreach ($indexGroups as $indexName => $columns) {
                    $columnList = implode(', ', $columns);
                    $this->line("   - {$indexName}: ({$columnList})");
                }
            }
            
            $this->newLine();
        }
    }

    /**
     * Check if index exists
     */
    private function indexExists($table, $indexName)
    {
        try {
            $indexes = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);
            return !empty($indexes);
        } catch (\Exception $e) {
            return false;
        }
    }
}
