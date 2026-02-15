<?php

namespace App\Console\Commands;

use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Visit;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class StressBenchmarkCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stress:benchmark 
                            {test=all : Test to run (all|queries|pagination|search|relations)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Benchmark testing untuk mengukur performa queries';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $test = $this->argument('test');

        $this->info('🏃 Memulai Benchmark Testing...');
        $this->newLine();

        // Check if data exists
        $pasienCount = Pasien::count();
        if ($pasienCount === 0) {
            $this->error('❌ Tidak ada data! Jalankan: php artisan stress:test run');
            return 1;
        }

        $this->info("📊 Testing dengan {$pasienCount} pasien");
        $this->newLine();

        switch ($test) {
            case 'queries':
                $this->testQueries();
                break;
            case 'pagination':
                $this->testPagination();
                break;
            case 'search':
                $this->testSearch();
                break;
            case 'relations':
                $this->testRelations();
                break;
            case 'all':
                $this->testQueries();
                $this->testPagination();
                $this->testSearch();
                $this->testRelations();
                break;
            default:
                $this->error("Test tidak valid: {$test}");
        }

        return 0;
    }

    /**
     * Test basic queries
     */
    private function testQueries()
    {
        $this->info('🔍 Test 1: Basic Queries');
        $results = [];

        // Test 1: Count all
        $start = microtime(true);
        $count = Pasien::count();
        $results[] = ['Count All Pasien', $count, $this->formatTime(microtime(true) - $start)];

        // Test 2: Get first 100
        $start = microtime(true);
        $pasien = Pasien::limit(100)->get();
        $results[] = ['Get 100 Pasien', $pasien->count(), $this->formatTime(microtime(true) - $start)];

        // Test 3: Get with select
        $start = microtime(true);
        $pasien = Pasien::select('id', 'nama', 'alamat')->limit(100)->get();
        $results[] = ['Get 100 (Select Limited)', $pasien->count(), $this->formatTime(microtime(true) - $start)];

        // Test 4: Find by ID
        $start = microtime(true);
        $pasien = Pasien::find(1);
        $results[] = ['Find by ID', 1, $this->formatTime(microtime(true) - $start)];

        // Test 5: Where condition
        $start = microtime(true);
        $pasien = Pasien::where('jenis_kelamin', 'L')->limit(100)->get();
        $results[] = ['Where (Gender=L) 100', $pasien->count(), $this->formatTime(microtime(true) - $start)];

        $this->table(['Query', 'Records', 'Time'], $results);
        $this->newLine();
    }

    /**
     * Test pagination
     */
    private function testPagination()
    {
        $this->info('📄 Test 2: Pagination');
        $results = [];

        $pageSizes = [10, 50, 100, 500, 1000];

        foreach ($pageSizes as $size) {
            $start = microtime(true);
            $pasien = Pasien::paginate($size);
            $time = microtime(true) - $start;
            $results[] = ["{$size} per page", $pasien->total(), $this->formatTime($time)];
        }

        $this->table(['Page Size', 'Total', 'Time'], $results);
        $this->newLine();
    }

    /**
     * Test search operations
     */
    private function testSearch()
    {
        $this->info('🔎 Test 3: Search Operations');
        $results = [];

        // Get sample nama for testing
        $samplePasien = Pasien::first();
        if (!$samplePasien) {
            $this->warn('Skip: Tidak ada data');
            return;
        }

        $searchTerm = substr($samplePasien->nama, 0, 3); // First 3 chars

        // Test 1: LIKE search
        $start = microtime(true);
        $found = Pasien::where('nama', 'like', "%{$searchTerm}%")->limit(100)->get();
        $results[] = ['LIKE Search (nama)', $found->count(), $this->formatTime(microtime(true) - $start)];

        // Test 2: Multiple WHERE
        $start = microtime(true);
        $found = Pasien::where('jenis_kelamin', 'L')
                      ->where('nama', 'like', "%{$searchTerm}%")
                      ->limit(100)
                      ->get();
        $results[] = ['Multiple WHERE', $found->count(), $this->formatTime(microtime(true) - $start)];

        // Test 3: Date range
        $start = microtime(true);
        $found = Pasien::whereBetween('tanggal_lahir', ['1990-01-01', '2000-12-31'])
                      ->limit(100)
                      ->get();
        $results[] = ['Date Range', $found->count(), $this->formatTime(microtime(true) - $start)];

        $this->table(['Search Type', 'Found', 'Time'], $results);
        $this->newLine();
    }

    /**
     * Test relations and joins
     */
    private function testRelations()
    {
        $this->info('🔗 Test 4: Relations & Joins');
        $results = [];

        // Test 1: Without eager loading (N+1 problem)
        $start = microtime(true);
        $queryCount = 0;
        DB::listen(function($query) use (&$queryCount) {
            $queryCount++;
        });
        
        $pasien = Pasien::limit(10)->get();
        foreach ($pasien as $p) {
            $p->pemeriksaan; // This will cause N+1
        }
        
        $time1 = microtime(true) - $start;
        $results[] = ['Without Eager Loading (10)', $queryCount, $this->formatTime($time1)];

        // Test 2: With eager loading
        DB::flushQueryLog();
        $queryCount = 0;
        
        $start = microtime(true);
        $pasien = Pasien::with('pemeriksaan')->limit(10)->get();
        foreach ($pasien as $p) {
            $p->pemeriksaan;
        }
        $time2 = microtime(true) - $start;
        $results[] = ['With Eager Loading (10)', $queryCount, $this->formatTime($time2)];

        // Test 3: Join query
        $start = microtime(true);
        $result = DB::table('pasien')
                    ->join('tambah_data', 'pasien.id', '=', 'tambah_data.id_pasien')
                    ->select('pasien.*')
                    ->limit(100)
                    ->get();
        $results[] = ['Join Query (100)', $result->count(), $this->formatTime(microtime(true) - $start)];

        // Test 4: Count with relation
        $start = microtime(true);
        $count = Pasien::withCount('pemeriksaan')->limit(100)->get();
        $results[] = ['Count Relations (100)', $count->count(), $this->formatTime(microtime(true) - $start)];

        $this->table(['Relation Test', 'Queries/Records', 'Time'], $results);
        
        // Show performance improvement
        if ($time1 > 0 && $time2 > 0) {
            $improvement = round((($time1 - $time2) / $time1) * 100, 2);
            $this->info("💡 Eager loading {$improvement}% lebih cepat!");
        }
        
        $this->newLine();
    }

    /**
     * Format time in ms
     */
    private function formatTime($seconds)
    {
        $ms = round($seconds * 1000, 2);
        
        if ($ms < 100) {
            return "<info>{$ms}ms</info>";
        } elseif ($ms < 500) {
            return "<comment>{$ms}ms</comment>";
        } else {
            return "<error>{$ms}ms</error>";
        }
    }
}
