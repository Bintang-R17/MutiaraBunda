<?php

namespace App\Services\Laporan;

use App\Models\ObatPemeriksaan;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OperationalReportService
{
    public function buildPemeriksaanView(Request $request): array
    {
        $bulan = $request->input('bulan') ?? Carbon::now()->format('m');
        $tahun = $request->input('tahun') ?? Carbon::now()->format('Y');

        $pemeriksaan = $this->basePemeriksaanQuery($tahun, $bulan)
            ->get()
            ->map(function ($item) {
                if ($item->visit && $item->visit->patient_id) {
                    $item->kunjungan_ke = Visit::where('patient_id', $item->visit->patient_id)
                        ->where('waktu_datang', '<=', $item->visit->waktu_datang)
                        ->count();
                } else {
                    $item->kunjungan_ke = 0;
                }

                return $item;
            });

        return compact('pemeriksaan', 'bulan', 'tahun');
    }

    public function buildPemeriksaanExport(Request $request): array
    {
        $payload = $this->buildPemeriksaanView($request);
        $namaBulan = Carbon::create()->month($payload['bulan'])->translatedFormat('F');
        $filename = 'Laporan_Pemeriksaan_' . $namaBulan . '_' . $payload['tahun'] . '.xls';

        return array_merge($payload, compact('namaBulan', 'filename'));
    }

    public function buildStatistikView(Request $request): array
    {
        $bulan = $request->input('bulan') ?? Carbon::now()->format('m');
        $tahun = $request->input('tahun') ?? Carbon::now()->format('Y');

        $statistikPasien = Visit::selectRaw('patient_id, MIN(waktu_datang) as first_visit')
            ->groupBy('patient_id')
            ->get();

        $pasienBaru = $statistikPasien->filter(function ($item) use ($bulan, $tahun) {
            return Carbon::parse($item->first_visit)->format('Y-m') == $tahun . '-' . $bulan;
        })->count();

        $totalKunjungan = Visit::whereYear('waktu_datang', $tahun)
            ->whereMonth('waktu_datang', $bulan)
            ->where('status', 'completed')
            ->count();

        $pasienLama = $totalKunjungan - $pasienBaru;

        $jenisKunjungan = Visit::selectRaw('jenis_kunjungan, COUNT(*) as jumlah')
            ->whereYear('waktu_datang', $tahun)
            ->whereMonth('waktu_datang', $bulan)
            ->groupBy('jenis_kunjungan')
            ->orderBy('jumlah', 'desc')
            ->get();

        $diagnosaTerbanyak = Pemeriksaan::selectRaw('diagnosa, COUNT(*) as jumlah')
            ->whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->whereNotNull('diagnosa')
            ->groupBy('diagnosa')
            ->orderBy('jumlah', 'desc')
            ->limit(10)
            ->get();

        return compact(
            'pasienBaru',
            'pasienLama',
            'totalKunjungan',
            'jenisKunjungan',
            'diagnosaTerbanyak',
            'bulan',
            'tahun'
        );
    }

    public function buildObatView(Request $request): array
    {
        $bulan = $request->input('bulan') ?? Carbon::now()->format('m');
        $tahun = $request->input('tahun') ?? Carbon::now()->format('Y');

        $penggunaanObat = ObatPemeriksaan::join('tambah_data', 'obat_pemeriksaan.tambah_data_id', '=', 'tambah_data.id_pemeriksaan')
            ->join('obat', 'obat_pemeriksaan.id_obat', '=', 'obat.id')
            ->selectRaw('obat.id, obat.nama as nama_obat, obat.jenis_obat, obat.harga, COUNT(*) as frekuensi_penggunaan, SUM(obat_pemeriksaan.jumlah) as total_jumlah, SUM(obat_pemeriksaan.subtotal) as total_pendapatan')
            ->whereYear('tambah_data.tanggal_periksa', $tahun)
            ->whereMonth('tambah_data.tanggal_periksa', $bulan)
            ->groupBy('obat.id', 'obat.nama', 'obat.jenis_obat', 'obat.harga')
            ->orderBy('frekuensi_penggunaan', 'desc')
            ->get();

        $totalPendapatanObat = $penggunaanObat->sum('total_pendapatan');

        return compact('penggunaanObat', 'totalPendapatanObat', 'bulan', 'tahun');
    }

    public function buildPasienAktifView(Request $request): array
    {
        $bulan = $request->input('bulan') ?? Carbon::now()->format('m');
        $tahun = $request->input('tahun') ?? Carbon::now()->format('Y');

        $pasienAktif = Pasien::select('pasien.id', 'pasien.nama', 'pasien.nama_kk', 'pasien.no_telp')
            ->whereHas('visits', function ($query) use ($tahun, $bulan) {
                $query->whereYear('waktu_datang', $tahun)
                    ->whereMonth('waktu_datang', $bulan);
            })
            ->withCount([
                'visits as jumlah_kunjungan' => function ($query) use ($tahun, $bulan) {
                    $query->whereYear('waktu_datang', $tahun)
                        ->whereMonth('waktu_datang', $bulan);
                }
            ])
            ->orderBy('jumlah_kunjungan', 'desc')
            ->limit(20)
            ->get();

        $pasienFollowUp = Pasien::whereHas('visits', function ($query) {
            $query->where('waktu_datang', '<', Carbon::now()->subMonths(3));
        })
            ->with(['visits' => function ($query) {
                $query->orderBy('waktu_datang', 'desc')->limit(1);
            }])
            ->limit(20)
            ->get();

        return compact('pasienAktif', 'pasienFollowUp', 'bulan', 'tahun');
    }

    private function basePemeriksaanQuery(string $tahun, string $bulan)
    {
        return Pemeriksaan::with([
            'visit.patient',
            'obatPemeriksaan.obat',
        ])
            ->whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->whereHas('visit')
            ->orderBy('tanggal_periksa', 'desc');
    }
}
