<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        // ===== REVENUE ANALYSIS =====
        // Revenue Trend (30 hari)
        $revenueTrend = DB::table('tambah_data')
            ->selectRaw('DATE(tanggal_periksa) as date, SUM(total_harga) as revenue')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Revenue by Hour (untuk optimal pricing strategy)
        $revenueByHour = DB::table('tambah_data')
            ->selectRaw('HOUR(tanggal_periksa) as hour, SUM(total_harga) as revenue, COUNT(*) as visits')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        // Revenue by Day of Week
        $revenueByDay = DB::table('tambah_data')
            ->selectRaw('DAYOFWEEK(tanggal_periksa) as day_number, SUM(total_harga) as revenue, COUNT(*) as visits')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->groupBy('day_number')
            ->orderBy('day_number')
            ->get();

        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $chartRevenueByDay = $revenueByDay->map(function($item) use ($dayNames) {
            return [
                'label' => $dayNames[$item->day_number - 1] ?? 'Unknown',
                'revenue' => $item->revenue,
                'visits' => $item->visits,
                'avg' => $item->visits > 0 ? $item->revenue / $item->visits : 0
            ];
        });

        // ===== PATIENT BEHAVIOR ANALYSIS =====
        // New vs Returning Patients (30 hari)
        $newPatients = DB::table('tambah_data as td')
            ->join(DB::raw('(SELECT id_pasien, MIN(tanggal_periksa) as first_visit FROM tambah_data GROUP BY id_pasien) as fv'), 
                'td.id_pasien', '=', 'fv.id_pasien')
            ->whereRaw('DATE(td.tanggal_periksa) = DATE(fv.first_visit)')
            ->where('td.tanggal_periksa', '>=', now()->subDays(30))
            ->count();

        $totalVisitsLast30Days = DB::table('tambah_data')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->count();

        $returningPatients = $totalVisitsLast30Days - $newPatients;

        // Visit Frequency Distribution
        $visitFrequency = DB::table('tambah_data')
            ->select('id_pasien')
            ->where('tanggal_periksa', '>=', now()->subDays(90))
            ->groupBy('id_pasien')
            ->selectRaw('COUNT(*) as visit_count')
            ->get()
            ->groupBy(function($item) {
                if ($item->visit_count == 1) return '1x';
                if ($item->visit_count <= 3) return '2-3x';
                if ($item->visit_count <= 5) return '4-5x';
                return '6+x';
            })
            ->map(function($group) {
                return $group->count();
            });

        // ===== CHURN RISK ANALYSIS =====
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

        // ===== TOP DIAGNOSES BY REVENUE =====
        $topDiagnoses = DB::table('tambah_data')
            ->select('diagnosa')
            ->selectRaw('COUNT(*) as total_cases')
            ->selectRaw('SUM(total_harga) as total_revenue')
            ->selectRaw('AVG(total_harga) as avg_revenue')
            ->where('tanggal_periksa', '>=', now()->subDays(90))
            ->whereNotNull('diagnosa')
            ->where('diagnosa', '!=', '')
            ->groupBy('diagnosa')
            ->orderBy('total_revenue', 'desc')
            ->limit(10)
            ->get();

        // ===== STAFF PRODUCTIVITY =====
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

        // ===== PEAK ANALYSIS =====
        $peakHours = DB::table('tambah_data')
            ->selectRaw('HOUR(tanggal_periksa) as label, COUNT(*) as value')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->groupBy('label')
            ->orderBy('label')
            ->get();

        $peakDays = DB::table('tambah_data')
            ->selectRaw('DAYOFWEEK(tanggal_periksa) as day_number, COUNT(*) as value')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->groupBy('day_number')
            ->orderBy('day_number')
            ->get();

        $chartPeakDays = $peakDays->map(function($item) use ($dayNames) {
            return [
                'label' => $dayNames[$item->day_number - 1] ?? 'Unknown',
                'value' => $item->value
            ];
        });

        // ===== BUSINESS METRICS =====
        $totalPatients = DB::table('tambah_data')->distinct('id_pasien')->count();
        $totalRevenue = DB::table('tambah_data')->sum('total_harga');
        $avgRevenue = $totalPatients > 0 ? $totalRevenue / $totalPatients : 0;

        // Growth Rate
        $currentPeriod = DB::table('tambah_data')
            ->where('tanggal_periksa', '>=', now()->subDays(30))
            ->count();
        $previousPeriod = DB::table('tambah_data')
            ->whereBetween('tanggal_periksa', [now()->subDays(60), now()->subDays(30)])
            ->count();
        $growthRate = $previousPeriod > 0 ? (($currentPeriod - $previousPeriod) / $previousPeriod) * 100 : 0;

        // Retention Rate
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

        // Revenue Forecast (simple moving average)
        $avgDailyRevenue = $revenueTrend->avg('revenue');
        $forecastRevenue7Days = $avgDailyRevenue * 7;
        
        // Find best revenue day
        $bestRevenueDay = $chartRevenueByDay->sortByDesc('revenue')->first();
        $worstRevenueDay = $chartRevenueByDay->sortBy('revenue')->first();

        // Peak Hour Insight
        $peakHourData = $peakHours->sortByDesc('value')->first();
        $peakHourInsight = $peakHourData ? $peakHourData->label . ':00 - ' . ($peakHourData->label + 1) . ':00 (' . $peakHourData->value . ' kunjungan)' : 'N/A';

        // Peak Day Insight
        $peakDayData = collect($chartPeakDays)->sortByDesc('value')->first();
        $peakDayInsight = $peakDayData ? $peakDayData['label'] . ' (' . $peakDayData['value'] . ' kunjungan)' : 'N/A';

        return view('Admin.analytics.index', [
            // KPIs
            'growthRate' => round($growthRate, 1),
            'retentionRate' => round($retentionRate, 1),
            'avgRevenue' => round($avgRevenue, 0),
            'churnRiskCount' => $churnRiskCount,
            
            // Revenue Analysis
            'revenueTrend' => $revenueTrend,
            'revenueByHour' => $revenueByHour,
            'chartRevenueByDay' => $chartRevenueByDay,
            'forecastRevenue7Days' => round($forecastRevenue7Days, 0),
            'avgDailyRevenue' => round($avgDailyRevenue, 0),
            'bestRevenueDay' => $bestRevenueDay,
            'worstRevenueDay' => $worstRevenueDay,
            
            // Patient Behavior
            'newPatients' => $newPatients,
            'returningPatients' => $returningPatients,
            'visitFrequency' => $visitFrequency,
            'churnRiskPatients' => $churnRiskPatients,
            
            // Diagnoses & Staff
            'topDiagnoses' => $topDiagnoses,
            'staffProductivity' => $staffProductivity,
            
            // Peak Analysis
            'peakHours' => $peakHours,
            'chartPeakDays' => $chartPeakDays,
            'peakHourInsight' => $peakHourInsight,
            'peakDayInsight' => $peakDayInsight,
        ]);
    }
}
