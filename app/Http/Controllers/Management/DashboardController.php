<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;

use Carbon\Carbon;
use App\Models\Pasien;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // INFO BOX
        $pemeriksaanHariIni = DB::table('tambah_data')->whereDate('tanggal_periksa', $today)->count();
        $pasienHariIni = DB::table('tambah_data')->whereDate('tanggal_periksa', $today)->distinct('id_pasien')->count();
        $pendapatanHariIni = DB::table('tambah_data')->whereDate('tanggal_periksa', $today)->sum('total_harga');
        $pemeriksaanPending = DB::table('tambah_data')->whereDate('tanggal_periksa', $today)->where('status', 'pending')->count();
        $totalPemeriksaanPending = DB::table('tambah_data')->where('status', 'pending')->count();

        // CHART 7 HARI
        $chartPemeriksaanRaw = DB::table('tambah_data')
            ->selectRaw('DATE(tanggal_periksa) as label, COUNT(*) as value')
            ->where('tanggal_periksa', '>=', now()->subDays(6))
            ->groupBy('label')
            ->orderBy('label')
            ->pluck('value', 'label');

        $chartPendapatanRaw = DB::table('tambah_data')
            ->selectRaw('DATE(tanggal_periksa) as label, SUM(total_harga) as value')
            ->where('tanggal_periksa', '>=', now()->subDays(6))
            ->groupBy('label')
            ->orderBy('label')
            ->pluck('value', 'label');

        // Pastikan grafik selalu berisi 7 hari penuh meski ada hari tanpa transaksi.
        $chartPemeriksaan = collect();
        $chartPendapatan = collect();

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $key = $date->toDateString();

            $chartPemeriksaan->push([
                'label' => $date->format('d M'),
                'value' => (int) ($chartPemeriksaanRaw[$key] ?? 0),
            ]);

            $chartPendapatan->push([
                'label' => $date->format('d M'),
                'value' => (float) ($chartPendapatanRaw[$key] ?? 0),
            ]);
        }

        // INSIGHT
        $diagnosaTerbanyak = DB::table('tambah_data')
            ->select('diagnosa', DB::raw('COUNT(*) as total'))
            ->whereNotNull('diagnosa')
            ->groupBy('diagnosa')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $obatTerbanyak = DB::table('obat_pemeriksaan')
            ->join('obat', 'obat_pemeriksaan.id_obat', '=', 'obat.id')
            ->select('obat.nama as obat_id', DB::raw('SUM(obat_pemeriksaan.jumlah) as total'))
            ->groupBy('obat.nama')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $pemeriksaAktif = DB::table('tambah_data')
            ->select('nama_pemeriksa', DB::raw('COUNT(*) as total'))
            ->whereNotNull('nama_pemeriksa')
            ->groupBy('nama_pemeriksa')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // ===== BUSINESS ANALYTICS =====
        
        // Peak Hours Analysis (30 hari terakhir) - Heatmap data
        $heatmapHours = [];
        for ($h = 0; $h < 24; $h++) {
            $count = DB::table('tambah_data')
                ->whereRaw('HOUR(tanggal_periksa) = ?', [$h])
                ->where('tanggal_periksa', '>=', now()->subDays(30))
                ->count();
            $heatmapHours[] = ['hour' => $h, 'count' => $count];
        }
        
        $maxHourData = collect($heatmapHours)->sortByDesc('count')->first();
        $jamTersibukInfo = $maxHourData['count'] > 0 
            ? sprintf("%02d:00-%02d:00 (%d kunjungan)", $maxHourData['hour'], $maxHourData['hour']+1, $maxHourData['count'])
            : 'Belum ada data';

        // Peak Days Analysis (30 hari terakhir)
        $peakDays = DB::table('tambah_data')
            ->selectRaw('DAYOFWEEK(tanggal_periksa) as day_number, COUNT(*) as value')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->groupBy('day_number')
            ->orderBy('day_number')
            ->get();

        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $chartPeakDays = $peakDays->map(function($item) use ($dayNames) {
            return [
                'label' => $dayNames[$item->day_number - 1] ?? 'Unknown',
                'value' => $item->value
            ];
        })->toArray();

        $maxDayData = $peakDays->sortByDesc('value')->first();
        $hariTersibukInfo = $maxDayData 
            ? $dayNames[$maxDayData->day_number - 1] . ' (' . $maxDayData->value . ' kunjungan)'
            : 'Belum ada data';

        // Peak Weeks Analysis (bulan ini)
        $startOfMonth = now()->startOfMonth();
        $weeksData = DB::table('tambah_data')
            ->selectRaw('WEEK(tanggal_periksa, 1) as week_number, COUNT(*) as value')
            ->whereMonth('tanggal_periksa', now()->month)
            ->whereYear('tanggal_periksa', now()->year)
            ->groupBy('week_number')
            ->orderBy('week_number')
            ->get();

        $chartPeakWeeks = $weeksData->map(function($item, $index) {
            return [
                'label' => 'Minggu ' . ($index + 1),
                'value' => $item->value
            ];
        })->toArray();

        $maxWeekData = $weeksData->sortByDesc('value')->first();
        $mingguTersibukInfo = $maxWeekData 
            ? 'Minggu ke-' . $weeksData->search($maxWeekData) + 1 . ' (' . $maxWeekData->value . ' kunjungan)'
            : 'Belum ada data';

        // Monthly Trend - 6 bulan terakhir
        $chartMonthlyVisits = [];
        $chartMonthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $visits = DB::table('tambah_data')
                ->whereMonth('tanggal_periksa', $month->month)
                ->whereYear('tanggal_periksa', $month->year)
                ->count();
            $revenue = DB::table('tambah_data')
                ->whereMonth('tanggal_periksa', $month->month)
                ->whereYear('tanggal_periksa', $month->year)
                ->sum('total_harga');
            
            $chartMonthlyVisits[] = [
                'label' => $month->format('M Y'),
                'value' => $visits
            ];
            $chartMonthlyRevenue[] = [
                'label' => $month->format('M Y'),
                'value' => $revenue
            ];
        }

        // Business Metrics
        $totalPatients = DB::table('tambah_data')->distinct('id_pasien')->count();
        $totalRevenue = DB::table('tambah_data')->sum('total_harga');
        $avgRevenuePerPatient = $totalPatients > 0 ? $totalRevenue / $totalPatients : 0;

        // Growth Rate (30 hari vs 30 hari sebelumnya)
        $currentPeriod = DB::table('tambah_data')->where('tanggal_periksa', '>=', now()->subDays(30))->count();
        $previousPeriod = DB::table('tambah_data')
            ->whereBetween('tanggal_periksa', [now()->subDays(60), now()->subDays(30)])
            ->count();
        $growthRate = $previousPeriod > 0 ? (($currentPeriod - $previousPeriod) / $previousPeriod) * 100 : 0;

        // Retention Rate (pasien repeat visit dalam 60 hari)
        $repeatPatients = DB::table('tambah_data')
            ->select('id_pasien')
            ->where('tanggal_periksa', '>=', now()->subDays(60))
            ->groupBy('id_pasien')
            ->havingRaw('COUNT(*) > 1')
            ->count();
        $totalPatientsLast60Days = DB::table('tambah_data')
            ->where('tanggal_periksa', '>=', now()->subDays(60))
            ->distinct('id_pasien')
            ->count();
        $retentionRate = $totalPatientsLast60Days > 0 ? ($repeatPatients / $totalPatientsLast60Days) * 100 : 0;

        // Top Patients by Revenue
        $topPatients = DB::table('tambah_data')
            ->select('id_pasien', DB::raw('COUNT(*) as total_visits'), DB::raw('SUM(total_harga) as total_spent'))
            ->groupBy('id_pasien')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get()
            ->map(function($item) {
                $item->pasien = Pasien::find($item->id_pasien);
                return $item;
            });

        // ===== CHURN RISK ANALYSIS (from Analytics) =====
        // Patients tidak kunjung >60 hari dengan lifetime value tinggi
        $churnRiskPatients = DB::table('tambah_data as td')
            ->join('pasien as p', 'td.id_pasien', '=', 'p.id')
            ->select('p.id', 'p.nama', 'p.no_telp')
            ->selectRaw('MAX(td.tanggal_periksa) as last_visit')
            ->selectRaw('SUM(td.total_harga) as lifetime_value')
            ->selectRaw('COUNT(*) as total_visits')
            ->selectRaw('DATEDIFF(NOW(), MAX(td.tanggal_periksa)) as days_ago')
            ->groupBy('p.id', 'p.nama', 'p.no_telp')
            ->havingRaw('DATEDIFF(NOW(), MAX(td.tanggal_periksa)) > 60')
            ->havingRaw('SUM(td.total_harga) > 500000')
            ->orderBy('lifetime_value', 'desc')
            ->limit(10)
            ->get();

        $churnRiskCount = DB::table('tambah_data')
            ->select('id_pasien')
            ->selectRaw('MAX(tanggal_periksa) as last_visit')
            ->selectRaw('SUM(total_harga) as lifetime_value')
            ->groupBy('id_pasien')
            ->havingRaw('DATEDIFF(NOW(), MAX(tanggal_periksa)) > 60')
            ->havingRaw('SUM(total_harga) > 500000')
            ->count();

        // ===== STAFF PRODUCTIVITY WITH REVENUE (from Analytics) =====
        $staffProductivity = DB::table('tambah_data')
            ->select('nama_pemeriksa')
            ->selectRaw('COUNT(*) as total_visits')
            ->selectRaw('SUM(total_harga) as total_revenue')
            ->selectRaw('AVG(total_harga) as avg_revenue')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->whereNotNull('nama_pemeriksa')
            ->groupBy('nama_pemeriksa')
            ->orderBy('total_revenue', 'desc')
            ->get();

        return view('dashboard.index', compact(
            'pemeriksaanHariIni',
            'pasienHariIni',
            'pendapatanHariIni',
            'pemeriksaanPending',
            'totalPemeriksaanPending',
            'chartPemeriksaan',
            'chartPendapatan',
            'diagnosaTerbanyak',
            'obatTerbanyak',
            'pemeriksaAktif',
            'heatmapHours',
            'jamTersibukInfo',
            'chartPeakDays',
            'hariTersibukInfo',
            'chartPeakWeeks',
            'mingguTersibukInfo',
            'chartMonthlyVisits',
            'chartMonthlyRevenue',
            'avgRevenuePerPatient',
            'growthRate',
            'retentionRate',
            'topPatients',
            'churnRiskPatients',
            'churnRiskCount',
            'staffProductivity'
        ));
    }
}
