<?php

namespace Database\Seeders;

use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Visit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class StressTestSeeder extends Seeder
{
    /**
     * Run the database seeds untuk stress testing dengan 25,000 data
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $this->command->info('🚀 Memulai Stress Test Seeder - 25,000 data...');
        
        // Disable foreign key checks untuk speed
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // 1. SEED PASIEN - 25,000 records
        $this->command->info('📝 Membuat 25,000 data pasien...');
        $startTime = microtime(true);
        $this->seedPasien($faker, 25000);
        $duration = round(microtime(true) - $startTime, 2);
        $this->command->info("✅ Selesai membuat pasien dalam {$duration} detik");
        
        // 2. SEED PEMERIKSAAN - 50,000 records (rata-rata 2 pemeriksaan per pasien)
        $this->command->info('📝 Membuat 50,000 data pemeriksaan...');
        $startTime = microtime(true);
        $this->seedPemeriksaan($faker, 50000);
        $duration = round(microtime(true) - $startTime, 2);
        $this->command->info("✅ Selesai membuat pemeriksaan dalam {$duration} detik");
        
        // 3. SEED VISITS - 30,000 records
        $this->command->info('📝 Membuat 30,000 data kunjungan...');
        $startTime = microtime(true);
        $this->seedVisits($faker, 30000);
        $duration = round(microtime(true) - $startTime, 2);
        $this->command->info("✅ Selesai membuat kunjungan dalam {$duration} detik");
        
        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        
        $this->command->info('🎉 Stress Test Seeder selesai!');
        $this->command->info('📊 Total: 25,000 Pasien + 50,000 Pemeriksaan + 30,000 Visits');
    }
    
    /**
     * Seed data pasien menggunakan batch insert
     */
    private function seedPasien($faker, $total)
    {
        $batchSize = 1000;
        $batches = ceil($total / $batchSize);
        $bar = $this->command->getOutput()->createProgressBar($batches);
        
        for ($batch = 0; $batch < $batches; $batch++) {
            $data = [];
            $currentBatchSize = min($batchSize, $total - ($batch * $batchSize));
            
            for ($i = 0; $i < $currentBatchSize; $i++) {
                $data[] = [
                    'nama' => $faker->name(),
                    'alamat' => $faker->address(),
                    'no_telp' => $faker->phoneNumber(),
                    'tanggal_lahir' => $faker->dateTimeBetween('-70 years', '-1 year')->format('Y-m-d'),
                    'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                    'created_at' => now(),
                ];
            }
            
            DB::table('pasien')->insert($data);
            $bar->advance();
        }
        
        $bar->finish();
        $this->command->newLine();
    }
    
    /**
     * Seed data pemeriksaan menggunakan batch insert
     */
    private function seedPemeriksaan($faker, $total)
    {
        // Ambil ID pasien yang ada
        $pasienIds = DB::table('pasien')->pluck('id')->toArray();
        
        if (empty($pasienIds)) {
            $this->command->warn('⚠️  Tidak ada data pasien, skip pemeriksaan');
            return;
        }
        
        $batchSize = 1000;
        $batches = ceil($total / $batchSize);
        $bar = $this->command->getOutput()->createProgressBar($batches);
        
        $diagnosaList = [
            'Demam', 'Flu', 'Batuk', 'Hipertensi', 'Diabetes', 
            'Asma', 'Gastritis', 'Diare', 'Sakit Kepala', 'Alergi',
            'Infeksi Saluran Pernapasan Atas', 'Vertigo', 'Dispepsia'
        ];
        
        $tindakanList = [
            'Konsultasi', 'Pemeriksaan Fisik', 'Pemberian Obat',
            'Infus', 'Injeksi', 'Nebulizer', 'Rawat Luka',
            'Pemeriksaan Lab', 'Cek Tekanan Darah', 'Cek Gula Darah'
        ];
        
        for ($batch = 0; $batch < $batches; $batch++) {
            $data = [];
            $currentBatchSize = min($batchSize, $total - ($batch * $batchSize));
            
            for ($i = 0; $i < $currentBatchSize; $i++) {
                $tanggalPeriksa = $faker->dateTimeBetween('-2 years', 'now');
                $idPemeriksaan = 'PX-' . $tanggalPeriksa->format('Ymd') . '-' . str_pad(($batch * $batchSize + $i + 1), 6, '0', STR_PAD_LEFT);
                
                $data[] = [
                    'id_pemeriksaan' => $idPemeriksaan,
                    'id_pasien' => $faker->randomElement($pasienIds),
                    'tanggal_periksa' => $tanggalPeriksa->format('Y-m-d H:i:s'),
                    'tensi' => $faker->numberBetween(90, 180) . '/' . $faker->numberBetween(60, 120),
                    'suhu' => $faker->randomFloat(1, 36.0, 39.5),
                    'umur' => $faker->numberBetween(1, 80),
                    'tinggi_badan' => $faker->numberBetween(100, 190),
                    'berat_badan' => $faker->numberBetween(30, 120),
                    'nama_pemeriksa' => $faker->name(),
                    'diagnosa' => $faker->randomElement($diagnosaList),
                    'tindakan' => $faker->randomElement($tindakanList),
                    'total_harga' => $faker->numberBetween(50000, 500000),
                    'status' => $faker->randomElement(['pending', 'completed']),
                ];
            }
            
            DB::table('tambah_data')->insert($data);
            $bar->advance();
        }
        
        $bar->finish();
        $this->command->newLine();
    }
    
    /**
     * Seed data visits menggunakan batch insert
     */
    private function seedVisits($faker, $total)
    {
        // Ambil ID pasien dan user IDs
        $pasienIds = DB::table('pasien')->pluck('id')->toArray();
        $userIds = DB::table('users')->pluck('id')->toArray();
        
        if (empty($pasienIds)) {
            $this->command->warn('⚠️  Tidak ada data pasien, skip visits');
            return;
        }
        
        if (empty($userIds)) {
            $this->command->warn('⚠️  Tidak ada data users, menggunakan user ID 1');
            $userIds = [1];
        }
        
        $batchSize = 1000;
        $batches = ceil($total / $batchSize);
        $bar = $this->command->getOutput()->createProgressBar($batches);
        
        $jenisKunjungan = ['hamil', 'anak', 'imunisasi', 'umum'];
        $status = ['waiting', 'in_progress', 'completed'];
        
        for ($batch = 0; $batch < $batches; $batch++) {
            $data = [];
            $currentBatchSize = min($batchSize, $total - ($batch * $batchSize));
            
            for ($i = 0; $i < $currentBatchSize; $i++) {
                $waktuDatang = $faker->dateTimeBetween('-1 year', 'now');
                $waktuSelesai = (clone $waktuDatang)->modify('+' . $faker->numberBetween(15, 120) . ' minutes');
                
                $data[] = [
                    'patient_id' => $faker->randomElement($pasienIds),
                    'bidan_id' => $faker->randomElement($userIds),
                    'jenis_kunjungan' => $faker->randomElement($jenisKunjungan),
                    'waktu_datang' => $waktuDatang->format('Y-m-d H:i:s'),
                    'waktu_selesai' => $faker->boolean(70) ? $waktuSelesai->format('Y-m-d H:i:s') : null,
                    'catatan_singkat' => $faker->sentence(),
                    'status' => $faker->randomElement($status),
                    'created_at' => $waktuDatang->format('Y-m-d H:i:s'),
                    'updated_at' => $waktuDatang->format('Y-m-d H:i:s'),
                ];
            }
            
            DB::table('visits')->insert($data);
            $bar->advance();
        }
        
        $bar->finish();
        $this->command->newLine();
    }
}
