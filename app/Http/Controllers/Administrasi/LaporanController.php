<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use App\Models\Pemeriksaan;
use App\Models\Pasien;
use App\Models\Visit;
use App\Models\ObatPemeriksaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LaporanController extends Controller
{
    /**
     * Halaman Utama Laporan
     * Menampilkan report center dengan akses cepat ke berbagai jenis laporan
     */
    public function index()
    {
        // Simple index page - no stats needed (stats available in Management Dashboard)
        return view('Laporan.index');
    }

    /**
     * Laporan Pemeriksaan Bulanan
     */
    public function pemeriksaan(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');
        
        $pemeriksaan = Pemeriksaan::with([
            'visit.patient',
            'obatPemeriksaan.obat'
        ])
        ->whereYear('tanggal_periksa', $tahun)
        ->whereMonth('tanggal_periksa', $bulan)
        ->whereHas('visit') // Hanya ambil pemeriksaan yang punya visit
        ->orderBy('tanggal_periksa', 'desc')
        ->get()
        ->map(function($item) {
            // Hitung kunjungan ke berapa untuk pasien ini
            if ($item->visit && $item->visit->patient_id) {
                $kunjunganKe = Visit::where('patient_id', $item->visit->patient_id)
                    ->where('waktu_datang', '<=', $item->visit->waktu_datang)
                    ->count();
                
                $item->kunjungan_ke = $kunjunganKe;
            } else {
                $item->kunjungan_ke = 0;
            }
            
            return $item;
        });
        
        return view('Laporan.pemeriksaan', compact('pemeriksaan', 'bulan', 'tahun'));
    }
    
    /**
     * Export Laporan Pemeriksaan ke Excel
     */
    public function exportPemeriksaan(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');
        
        $pemeriksaan = Pemeriksaan::with([
            'visit.patient',
            'obatPemeriksaan.obat'
        ])
        ->whereYear('tanggal_periksa', $tahun)
        ->whereMonth('tanggal_periksa', $bulan)
        ->whereHas('visit')
        ->orderBy('tanggal_periksa', 'desc')
        ->get()
        ->map(function($item) {
            if ($item->visit && $item->visit->patient_id) {
                $kunjunganKe = Visit::where('patient_id', $item->visit->patient_id)
                    ->where('waktu_datang', '<=', $item->visit->waktu_datang)
                    ->count();
                $item->kunjungan_ke = $kunjunganKe;
            } else {
                $item->kunjungan_ke = 0;
            }
            return $item;
        });
        
        $namaBulan = Carbon::create()->month($bulan)->translatedFormat('F');
        $filename = "Laporan_Pemeriksaan_{$namaBulan}_{$tahun}.xls";
        
        return response()->view('Laporan.export-pemeriksaan', compact('pemeriksaan', 'bulan', 'tahun', 'namaBulan'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
    
    /**
     * Laporan Keuangan/Cashflow Bulanan
     */
    public function keuangan(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');
        
        // Total pendapatan per hari
        $pendapatanHarian = Pemeriksaan::selectRaw('DATE(tanggal_periksa) as tanggal, COUNT(*) as jumlah, SUM(total_harga) as total')
            ->whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->where('status', 'completed')
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();
        
        // Total pendapatan bulan ini
        $totalBulanan = Pemeriksaan::whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->where('status', 'completed')
            ->sum('total_harga');
        
        // Breakdown per jenis kunjungan
        $breakdownJenis = DB::table('tambah_data')
            ->join('visits', 'tambah_data.visit_id', '=', 'visits.id')
            ->selectRaw('visits.jenis_kunjungan, COUNT(*) as jumlah, SUM(tambah_data.total_harga) as total')
            ->whereYear('tambah_data.tanggal_periksa', $tahun)
            ->whereMonth('tambah_data.tanggal_periksa', $bulan)
            ->where('tambah_data.status', 'completed')
            ->groupBy('visits.jenis_kunjungan')
            ->get();
        
        // Total transaksi
        $totalTransaksi = $pendapatanHarian->sum('jumlah');
        
        // Rata-rata biaya per kunjungan
        $rataRata = $totalTransaksi > 0 ? $totalBulanan / $totalTransaksi : 0;
        
        return view('Laporan.keuangan', compact(
            'pendapatanHarian', 
            'totalBulanan',
            'totalTransaksi',
            'breakdownJenis',
            'rataRata',
            'bulan', 
            'tahun'
        ));
    }
    
    /**
     * Laporan Statistik Kunjungan
     */
    public function statistik(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');
        
        // Pasien baru vs lama (first visit vs return visit)
        $statistikPasien = Visit::selectRaw('patient_id, MIN(waktu_datang) as first_visit')
            ->groupBy('patient_id')
            ->get();
        
        $pasienBaru = $statistikPasien->filter(function($item) use ($bulan, $tahun) {
            return Carbon::parse($item->first_visit)->format('Y-m') == "$tahun-$bulan";
        })->count();
        
        $totalKunjungan = Visit::whereYear('waktu_datang', $tahun)
            ->whereMonth('waktu_datang', $bulan)
            ->where('status', 'completed')
            ->count();
        
        $pasienLama = $totalKunjungan - $pasienBaru;
        
        // Jenis kunjungan terbanyak
        $jenisKunjungan = Visit::selectRaw('jenis_kunjungan, COUNT(*) as jumlah')
            ->whereYear('waktu_datang', $tahun)
            ->whereMonth('waktu_datang', $bulan)
            ->groupBy('jenis_kunjungan')
            ->orderBy('jumlah', 'desc')
            ->get();
        
        // Diagnosa terbanyak
        $diagnosaTerbanyak = Pemeriksaan::selectRaw('diagnosa, COUNT(*) as jumlah')
            ->whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->whereNotNull('diagnosa')
            ->groupBy('diagnosa')
            ->orderBy('jumlah', 'desc')
            ->limit(10)
            ->get();
        
        return view('Laporan.statistik', compact(
            'pasienBaru',
            'pasienLama',
            'totalKunjungan',
            'jenisKunjungan',
            'diagnosaTerbanyak',
            'bulan',
            'tahun'
        ));
    }
    
    /**
     * Laporan Penggunaan Obat
     */
    public function obat(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');
        
        // Obat paling sering digunakan
        $penggunaanObat = ObatPemeriksaan::join('tambah_data', 'obat_pemeriksaan.tambah_data_id', '=', 'tambah_data.id_pemeriksaan')
            ->join('obat', 'obat_pemeriksaan.id_obat', '=', 'obat.id')
            ->selectRaw('
                obat.id,
                obat.nama_obat,
                obat.jenis_obat,
                obat.harga,
                COUNT(*) as frekuensi_penggunaan,
                SUM(obat_pemeriksaan.jumlah) as total_jumlah,
                SUM(obat_pemeriksaan.subtotal) as total_pendapatan
            ')
            ->whereYear('tambah_data.tanggal_periksa', $tahun)
            ->whereMonth('tambah_data.tanggal_periksa', $bulan)
            ->groupBy('obat.id', 'obat.nama_obat', 'obat.jenis_obat', 'obat.harga')
            ->orderBy('frekuensi_penggunaan', 'desc')
            ->get();
        
        // Total pendapatan dari obat
        $totalPendapatanObat = $penggunaanObat->sum('total_pendapatan');
        
        return view('Laporan.obat', compact(
            'penggunaanObat',
            'totalPendapatanObat',
            'bulan',
            'tahun'
        ));
    }
    
    /**
     * Laporan Pasien Aktif
     */
    public function pasienAktif(Request $request)
    {
        $bulan = $request->bulan ?? Carbon::now()->format('m');
        $tahun = $request->tahun ?? Carbon::now()->format('Y');
        
        // Top 20 pasien dengan kunjungan terbanyak bulan ini
        $pasienAktif = Visit::join('pasien', 'visits.patient_id', '=', 'pasien.id')
            ->selectRaw('
                pasien.id,
                pasien.nama,
                pasien.nama_kk,
                pasien.nik,
                pasien.no_telp,
                COUNT(visits.id) as jumlah_kunjungan
            ')
            ->whereYear('visits.waktu_datang', $tahun)
            ->whereMonth('visits.waktu_datang', $bulan)
            ->groupBy('pasien.id', 'pasien.nama', 'pasien.nama_kk', 'pasien.nik', 'pasien.no_telp')
            ->orderBy('jumlah_kunjungan', 'desc')
            ->limit(20)
            ->get();
        
        // Pasien yang perlu follow-up (kunjungan terakhir > 3 bulan lalu, punya penyakit kronis)
        $pasienFollowUp = Pasien::whereHas('visits', function($query) {
            $query->where('waktu_datang', '<', Carbon::now()->subMonths(3));
        })
        ->with(['visits' => function($query) {
            $query->orderBy('waktu_datang', 'desc')->limit(1);
        }])
        ->limit(20)
        ->get();
        
        return view('Laporan.pasien-aktif', compact(
            'pasienAktif',
            'pasienFollowUp',
            'bulan',
            'tahun'
        ));
    }
    
    /**
     * Laporan Advanced dengan Query Builder UI
     * Filter lengkap seperti SQL versi UI
     */
    public function advanced(Request $request)
    {
        // Initialize query builder
        $query = Pemeriksaan::with(['visit.patient', 'pasien', 'obatPemeriksaan.obat']);
        
        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_periksa', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
        }
        
        // Filter berdasarkan jenis kunjungan
        if ($request->filled('jenis_kunjungan')) {
            $query->whereHas('visit', function($q) use ($request) {
                $q->where('jenis_kunjungan', $request->jenis_kunjungan);
            });
        }
        
        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter berdasarkan range harga
        if ($request->filled('harga_min')) {
            $query->where('total_harga', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('total_harga', '<=', $request->harga_max);
        }
        
        // Filter berdasarkan pemeriksa
        if ($request->filled('pemeriksa')) {
            $query->where('nama_pemeriksa', 'LIKE', '%' . $request->pemeriksa . '%');
        }
        
        // Filter berdasarkan diagnosa
        if ($request->filled('diagnosa')) {
            $query->where('diagnosa', 'LIKE', '%' . $request->diagnosa . '%');
        }
        
        // Filter berdasarkan nama pasien
        if ($request->filled('nama_pasien')) {
            $query->whereHas('pasien', function($q) use ($request) {
                $q->where('nama', 'LIKE', '%' . $request->nama_pasien . '%');
            });
        }
        
        // Filter berdasarkan umur pasien
        if ($request->filled('umur_min')) {
            $query->where('umur', '>=', $request->umur_min);
        }
        if ($request->filled('umur_max')) {
            $query->where('umur', '<=', $request->umur_max);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'tanggal_periksa');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        // Group By option untuk statistik
        $groupBy = $request->get('group_by', null);
        $statistics = [];
        
        if ($groupBy == 'hari') {
            $statistics = Pemeriksaan::selectRaw('DATE(tanggal_periksa) as tanggal, COUNT(*) as jumlah, SUM(total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function($q) use ($request) {
                    return $q->where('tanggal_periksa', '>=', $request->tanggal_mulai);
                })
                ->when($request->filled('tanggal_selesai'), function($q) use ($request) {
                    return $q->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
                })
                ->when($request->filled('status'), function($q) use ($request) {
                    return $q->where('status', $request->status);
                })
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'asc')
                ->get();
        } elseif ($groupBy == 'minggu') {
            $statistics = Pemeriksaan::selectRaw('YEARWEEK(tanggal_periksa) as minggu, COUNT(*) as jumlah, SUM(total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function($q) use ($request) {
                    return $q->where('tanggal_periksa', '>=', $request->tanggal_mulai);
                })
                ->when($request->filled('tanggal_selesai'), function($q) use ($request) {
                    return $q->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
                })
                ->when($request->filled('status'), function($q) use ($request) {
                    return $q->where('status', $request->status);
                })
                ->groupBy('minggu')
                ->orderBy('minggu', 'asc')
                ->get();
        } elseif ($groupBy == 'bulan') {
            $statistics = Pemeriksaan::selectRaw('DATE_FORMAT(tanggal_periksa, "%Y-%m") as bulan, COUNT(*) as jumlah, SUM(total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function($q) use ($request) {
                    return $q->where('tanggal_periksa', '>=', $request->tanggal_mulai);
                })
                ->when($request->filled('tanggal_selesai'), function($q) use ($request) {
                    return $q->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
                })
                ->when($request->filled('status'), function($q) use ($request) {
                    return $q->where('status', $request->status);
                })
                ->groupBy('bulan')
                ->orderBy('bulan', 'asc')
                ->get();
        } elseif ($groupBy == 'jenis') {
            $statistics = DB::table('tambah_data')
                ->join('visits', 'tambah_data.visit_id', '=', 'visits.id')
                ->selectRaw('visits.jenis_kunjungan, COUNT(*) as jumlah, SUM(tambah_data.total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function($q) use ($request) {
                    return $q->where('tambah_data.tanggal_periksa', '>=', $request->tanggal_mulai);
                })
                ->when($request->filled('tanggal_selesai'), function($q) use ($request) {
                    return $q->where('tambah_data.tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
                })
                ->when($request->filled('status'), function($q) use ($request) {
                    return $q->where('tambah_data.status', $request->status);
                })
                ->groupBy('visits.jenis_kunjungan')
                ->get();
        }
        
        // Summary statistics (before pagination)
        $totalRecords = $query->count();
        $totalPendapatan = $query->sum('total_harga');
        $rataRata = $totalRecords > 0 ? $totalPendapatan / $totalRecords : 0;
        
        // Additional KPI calculations
        // Total unique patients from filtered results
        $totalPatients = $query->distinct('pasien_id')->count('pasien_id');
        
        // Total visits (unique visit_id from filtered pemeriksaan)
        $totalVisits = $query->distinct('visit_id')->count('visit_id');
        
        // Average spending per patient
        $averagePerPatient = $totalPatients > 0 ? $totalPendapatan / $totalPatients : 0;
        
        // Pagination
        $perPage = $request->get('per_page', 10);
        $data = $query->paginate($perPage)->appends($request->all());
        
        // Daftar pemeriksa untuk filter dropdown
        $daftarPemeriksa = Pemeriksaan::select('nama_pemeriksa')
            ->distinct()
            ->whereNotNull('nama_pemeriksa')
            ->orderBy('nama_pemeriksa')
            ->pluck('nama_pemeriksa');
        
        // Chart Data: Top 5 Patients by Total Spending
        $topPatients = Pemeriksaan::select(
                'pasien_id',
                DB::raw('SUM(total_harga) as total_spending'),
                DB::raw('COUNT(*) as visit_count')
            )
            ->with('pasien:id,nama')
            ->whereNotNull('pasien_id')
            ->when($request->filled('tanggal_mulai'), function($q) use ($request) {
                return $q->where('tanggal_periksa', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function($q) use ($request) {
                return $q->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
            })
            ->groupBy('pasien_id')
            ->orderBy('total_spending', 'desc')
            ->limit(5)
            ->get()
            ->map(function($item) {
                return [
                    'name' => $item->pasien->nama ?? 'Unknown',
                    'spending' => (float) $item->total_spending,
                    'visits' => (int) $item->visit_count
                ];
            });
        
        // Chart Data: Monthly Revenue Trend (Last 6 months)
        $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();
        $monthlyRevenue = Pemeriksaan::select(
                DB::raw('DATE_FORMAT(tanggal_periksa, "%Y-%m") as month'),
                DB::raw('SUM(total_harga) as revenue'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->where('tanggal_periksa', '>=', $sixMonthsAgo)
            ->when($request->filled('tanggal_mulai'), function($q) use ($request) {
                return $q->where('tanggal_periksa', '>=', $request->tanggal_mulai);
            })
            ->when($request->filled('tanggal_selesai'), function($q) use ($request) {
                return $q->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
            })
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function($item) {
                return [
                    'month' => Carbon::parse($item->month . '-01')->translatedFormat('M Y'),
                    'revenue' => (float) $item->revenue,
                    'count' => (int) $item->transaction_count
                ];
            });
        
        return view('Laporan.advanced', compact(
            'data',
            'statistics',
            'totalRecords',
            'totalPendapatan',
            'rataRata',
            'totalPatients',
            'totalVisits',
            'averagePerPatient',
            'topPatients',
            'monthlyRevenue',
            'daftarPemeriksa',
            'request'
        ));
    }
    
    /**
     * Export Laporan Advanced ke Excel
     */
    public function exportAdvanced(Request $request)
    {
        // Gunakan logic yang sama dengan method advanced
        $query = Pemeriksaan::with(['visit.patient', 'pasien', 'obatPemeriksaan.obat']);
        
        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_periksa', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
        }
        
        // Filter berdasarkan jenis kunjungan
        if ($request->filled('jenis_kunjungan')) {
            $query->whereHas('visit', function($q) use ($request) {
                $q->where('jenis_kunjungan', $request->jenis_kunjungan);
            });
        }
        
        // Filter lainnya (sama seperti method advanced)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('harga_min')) {
            $query->where('total_harga', '>=', $request->harga_min);
        }
        if ($request->filled('harga_max')) {
            $query->where('total_harga', '<=', $request->harga_max);
        }
        if ($request->filled('pemeriksa')) {
            $query->where('nama_pemeriksa', 'LIKE', '%' . $request->pemeriksa . '%');
        }
        if ($request->filled('diagnosa')) {
            $query->where('diagnosa', 'LIKE', '%' . $request->diagnosa . '%');
        }
        if ($request->filled('nama_pasien')) {
            $query->whereHas('pasien', function($q) use ($request) {
                $q->where('nama', 'LIKE', '%' . $request->nama_pasien . '%');
            });
        }
        if ($request->filled('umur_min')) {
            $query->where('umur', '>=', $request->umur_min);
        }
        if ($request->filled('umur_max')) {
            $query->where('umur', '<=', $request->umur_max);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'tanggal_periksa');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);
        
        $data = $query->get();
        
        $filename = "Laporan_Advanced_" . date('Y-m-d_His') . ".xls";
        
        return response()->view('Laporan.export-advanced', compact('data', 'request'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', "attachment; filename=\"{$filename}\"");
    }
    /**
     * Laporan Terintegrasi (Comprehensive Report)
     * Menggabungkan data pasien, kunjungan, pemeriksaan, dan obat
     */
    public function comprehensive(Request $request)
    {
        $query = Pemeriksaan::with([
            'visit.patient', 
            'pasien', 
            'obatPemeriksaan.obat',
            'visit.pregnancyRecord',
            'visit.childRecord',
            'visit.immunizationRecord',
            'visit.kbRecord',
            'visit.generalRecord'
        ]);
        
        // Filter Tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_periksa', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
        }

        // Filter Jenis Kunjungan
        if ($request->filled('jenis_kunjungan')) {
            $query->whereHas('visit', function($q) use ($request) {
                $q->where('jenis_kunjungan', $request->jenis_kunjungan);
            });
        }

        $perPage = $request->get('per_page', 25);
        $data = $query->orderBy('id_pasien')->orderBy('tanggal_periksa', 'asc')->paginate($perPage)->appends($request->all());
        
        return view('Laporan.comprehensive', compact('data', 'request'));
    }

    /**
     * Export Laporan Terintegrasi ke Excel
     */
    public function exportComprehensive(Request $request)
    {
        $query = Pemeriksaan::with([
            'visit.patient', 
            'pasien', 
            'obatPemeriksaan.obat',
            'visit.pregnancyRecord',
            'visit.childRecord',
            'visit.immunizationRecord',
            'visit.kbRecord',
            'visit.generalRecord'
        ]);
        
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_periksa', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_periksa', '<=', $request->tanggal_selesai . ' 23:59:59');
        }

        if ($request->filled('jenis_kunjungan')) {
            $query->whereHas('visit', function($q) use ($request) {
                $q->where('jenis_kunjungan', $request->jenis_kunjungan);
            });
        }

        $data = $query->orderBy('id_pasien')->orderBy('tanggal_periksa', 'asc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Terintegrasi');

        $sheet->setCellValue('A1', 'LAPORAN TERINTEGRASI MUTIARA BUNDA');
        $sheet->setCellValue('A2', 'Periode: ' . ($request->tanggal_mulai ?: 'Semua') . ' s/d ' . ($request->tanggal_selesai ?: 'Semua') . ' | Jenis: ' . ($request->jenis_kunjungan ?: 'Semua'));
        $sheet->setCellValue('A3', 'Tanggal Export: ' . now()->format('d/m/Y H:i'));
        $sheet->mergeCells('A1:S1');
        $sheet->mergeCells('A2:S2');
        $sheet->mergeCells('A3:S3');

        $headerRow = 5;
        $sheet->fromArray([
            'No',
            'Nama Pasien',
            'Kepala Keluarga',
            'NIK',
            'Tgl Lahir',
            'No. Telp',
            'TB (cm)',
            'BB (kg)',
            'Tensi (mmHg)',
            'Suhu (C)',
            'Waktu Periksa',
            'Jenis',
            'Diagnosa / Keluhan Utama',
            'Detail Khusus',
            'HPHT (Hamil)',
            'Usia Hamil (mg)',
            'Pemeriksa',
            'Obat & Alkes',
            'Total Harga',
        ], null, 'A' . $headerRow);

        $sheet->getStyle('A1:A3')->getFont()->setBold(true);
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getStyle('A' . $headerRow . ':S' . $headerRow)->getFont()->setBold(true);
        $sheet->getStyle('A' . $headerRow . ':S' . $headerRow)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFE2E8F0');

        $row = $headerRow + 1;
        $no = 1;
        foreach ($data as $item) {
            $visit = $item->visit;
            $jenis = $visit->jenis_kunjungan ?? 'N/A';

            $detailKhusus = '-';
            $hpht = '-';
            $usiaHamil = '-';

            if ($visit && $jenis === 'hamil' && $visit->pregnancyRecord) {
                $rec = $visit->pregnancyRecord;
                $detailKhusus = 'LILA: ' . ($rec->lila ?? '-') . 'cm; TFU: ' . ($rec->tinggi_fundus ?? '-') . 'cm';
                $hpht = $rec->hpht ? Carbon::parse($rec->hpht)->format('d/m/Y') : '-';
                $usiaHamil = $rec->usia_kehamilan ?? '-';
            } elseif ($visit && $jenis === 'imunisasi' && $visit->immunizationRecord) {
                $detailKhusus = 'Vaksin: ' . ($visit->immunizationRecord->jenis_imunisasi ?? '-')
                    . '; Dosis: ' . ($visit->immunizationRecord->dosis_ke ?? '-');
            } elseif ($visit && $jenis === 'kb' && $visit->kbRecord) {
                $detailKhusus = 'Metode: ' . ($visit->kbRecord->metode_kb ?? '-')
                    . '; Detail: ' . ($visit->kbRecord->jenis_detail ?? '-');
            }

            $diagnosa = $item->diagnosa;
            if ($visit && $jenis === 'umum' && $visit->generalRecord) {
                $diagnosa = '[Keluhan: ' . ($visit->generalRecord->keluhan ?? '-') . '] ' . $diagnosa;
            }

            $obatText = '-';
            if ($item->obatPemeriksaan->count() > 0) {
                $obatText = $item->obatPemeriksaan
                    ->map(function ($op) {
                        $nama = $op->obat->nama_obat ?? $op->obat->nama ?? 'N/A';
                        return $nama . ' (' . ($op->jumlah ?? 0) . ')';
                    })
                    ->implode('; ');
            }

            $sheet->fromArray([
                $no++,
                $item->pasien->nama ?? '-',
                $item->pasien->nama_kk ?? '-',
                (string) ($item->pasien->nik_secure ?? '-'),
                $item->pasien->tanggal_lahir ? Carbon::parse($item->pasien->tanggal_lahir)->format('d/m/Y') : '-',
                (string) ($item->pasien->no_telp ?? '-'),
                $item->tinggi_badan ?? '-',
                $item->berat_badan ?? '-',
                $item->tensi ?? '-',
                $item->suhu ?? '-',
                Carbon::parse($item->tanggal_periksa)->format('d/m/Y H:i'),
                ucfirst($jenis),
                $diagnosa,
                $detailKhusus,
                $hpht,
                $usiaHamil,
                $item->nama_pemeriksa ?? '-',
                $obatText,
                (float) ($item->total_harga ?? 0),
            ], null, 'A' . $row);

            // Jaga agar NIK dan No. Telp tidak berubah format (leading zero tetap aman)
            $sheet->setCellValueExplicit('D' . $row, (string) ($item->pasien->nik_secure ?? '-'), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F' . $row, (string) ($item->pasien->no_telp ?? '-'), DataType::TYPE_STRING);

            $row++;
        }

        $lastRow = max($row - 1, $headerRow);
        $sheet->getStyle('A' . $headerRow . ':S' . $lastRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('A' . $headerRow . ':S' . $lastRow)->getAlignment()->setWrapText(true);

        foreach (range('A', 'S') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A6');

        $filename = 'Laporan_Terintegrasi_' . date('Y-m-d_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
            $spreadsheet->disconnectWorksheets();
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
            'Pragma' => 'public',
        ]);
    }
}
