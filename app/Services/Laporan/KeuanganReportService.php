<?php

namespace App\Services\Laporan;

use App\Models\Pemeriksaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class KeuanganReportService
{
    public function buildForView(Request $request): array
    {
        $bulan = $request->input('bulan') ?? Carbon::now()->format('m');
        $tahun = $request->input('tahun') ?? Carbon::now()->format('Y');
        $jenisPasien = $request->get('jenis_pasien');

        $baseDetailQuery = $this->baseDetailQuery($tahun, $bulan, $jenisPasien);

        $detailAnalytics = (clone $baseDetailQuery)->get();

        $perPage = (int) $request->get('per_page', 15);

        // Build unified detail paginator
        $detailTransaksi = $this->buildUnifiedDetailPaginator($tahun, $bulan, $jenisPasien, $perPage, $request);

        $pendapatanHarian = $this->pendapatanHarian($tahun, $bulan, $jenisPasien);
        $totalBulanan = $this->totalBulanan($tahun, $bulan, $jenisPasien);
        $breakdownJenis = $this->breakdownJenis($tahun, $bulan, $jenisPasien);

        $totalTransaksi = $pendapatanHarian->sum('jumlah');
        $rataRata = $totalTransaksi > 0 ? $totalBulanan / $totalTransaksi : 0;

        $topDiagnosa = $detailAnalytics
            ->filter(fn ($item) => !empty($item->diagnosa))
            ->groupBy(fn ($item) => trim((string) $item->diagnosa))
            ->map(fn ($items, $diagnosa) => [
                'label' => $diagnosa,
                'jumlah' => $items->count(),
            ])
            ->sortByDesc('jumlah')
            ->take(7)
            ->values();

        $topVaksin = $detailAnalytics
            ->flatMap(fn ($item) => $item->visit?->immunizationRecords ?? collect())
            ->groupBy('jenis_imunisasi')
            ->map(fn ($items, $nama) => ['label' => $nama, 'jumlah' => $items->count()])
            ->sortByDesc('jumlah')
            ->take(5)
            ->values();

        $topKeluhan = $detailAnalytics
            ->map(function ($item) {
                return $item->visit && $item->visit->generalRecord
                    ? trim((string) ($item->visit->generalRecord->keluhan ?? ''))
                    : null;
            })
            ->filter(fn ($keluhan) => !empty($keluhan))
            ->groupBy(fn ($keluhan) => $keluhan)
            ->map(fn ($items, $keluhan) => [
                'label' => $keluhan,
                'jumlah' => $items->count(),
            ])
            ->sortByDesc('jumlah')
            ->take(7)
            ->values();

        $pemeriksaPerformance = $detailAnalytics
            ->filter(fn ($item) => !empty($item->nama_pemeriksa))
            ->groupBy(fn ($item) => $item->nama_pemeriksa)
            ->map(fn ($items, $nama) => [
                'nama' => $nama,
                'jumlah' => $items->count(),
                'total' => $items->sum(fn ($i) => (float) ($i->total_harga ?? 0)),
            ])
            ->sortByDesc('total')
            ->take(10)
            ->values();

        $topObat = $detailAnalytics
            ->flatMap(function ($item) {
                return $item->obatPemeriksaan->map(function ($op) {
                    return [
                        'nama' => $op->obat->nama_obat ?? $op->obat->nama ?? 'N/A',
                        'jumlah' => (int) ($op->jumlah ?? 0),
                    ];
                });
            })
            ->groupBy('nama')
            ->map(fn ($items, $nama) => [
                'nama' => $nama,
                'jumlah' => $items->sum('jumlah'),
            ])
            ->sortByDesc('jumlah')
            ->take(10)
            ->values();

        $rentangUmur = [
            '0-5' => 0,
            '6-17' => 0,
            '18-35' => 0,
            '36-50' => 0,
            '51+' => 0,
        ];

        foreach ($detailAnalytics as $item) {
            if (empty($item->pasien?->tanggal_lahir)) {
                continue;
            }
            $umur = Carbon::parse($item->pasien->tanggal_lahir)->age;
            if ($umur <= 5) {
                $rentangUmur['0-5']++;
            } elseif ($umur <= 17) {
                $rentangUmur['6-17']++;
            } elseif ($umur <= 35) {
                $rentangUmur['18-35']++;
            } elseif ($umur <= 50) {
                $rentangUmur['36-50']++;
            } else {
                $rentangUmur['51+']++;
            }
        }
        $topPasien = $detailAnalytics
            ->filter(fn ($item) => !empty($item->pasien?->nama))
            ->groupBy(fn ($item) => $item->pasien->nama)
            ->map(fn ($items, $nama) => [
                'nama' => $nama,
                'jumlah' => $items->count(),
                'total' => $items->sum(fn ($i) => (float) ($i->total_harga ?? 0)),
            ])
            ->sortByDesc('total')
            ->take(10)
            ->values();

        return compact(
            'pendapatanHarian',
            'totalBulanan',
            'totalTransaksi',
            'breakdownJenis',
            'rataRata',
            'detailTransaksi',
            'topDiagnosa',
            'topVaksin',
            'topKeluhan',
            'pemeriksaPerformance',
            'topObat',
            'rentangUmur',
            'topPasien',
            'jenisPasien',
            'bulan',
            'tahun'
        );
    }

    public function buildForExport(Request $request): array
    {
        $bulan = $request->input('bulan') ?? Carbon::now()->format('m');
        $tahun = $request->input('tahun') ?? Carbon::now()->format('Y');
        $jenisPasien = $request->get('jenis_pasien');

        $detailTransaksi = $this->baseDetailQuery($tahun, $bulan, $jenisPasien)->get();
        $totalBulanan = $detailTransaksi->sum(fn ($i) => (float) ($i->total_harga ?? 0));
        $totalTransaksi = $detailTransaksi->count();

        $rataRata = $totalTransaksi > 0 ? $totalBulanan / $totalTransaksi : 0;
        $breakdownJenis = $this->breakdownJenis($tahun, $bulan, $jenisPasien);

        $namaBulan = Carbon::create()->month((int) $bulan)->translatedFormat('F');
        $suffixJenis = !empty($jenisPasien) ? '_' . strtoupper($jenisPasien) : '';
        $filename = "Laporan_Keuangan_{$namaBulan}_{$tahun}{$suffixJenis}.xls";

        return compact(
            'detailTransaksi',
            'breakdownJenis',
            'totalBulanan',
            'totalTransaksi',
            'rataRata',
            'bulan',
            'tahun',
            'namaBulan',
            'jenisPasien',
            'filename'
        );
    }

    private function baseDetailQuery(string $tahun, string $bulan, ?string $jenisPasien)
    {
        $query = Pemeriksaan::with([
            'pasien',
            'visit.generalRecord',
            'visit.immunizationRecords',
            'visit',
            'obatPemeriksaan.obat',
        ])
            ->whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->where('status', 'completed')
            ->orderBy('tanggal_periksa', 'desc');

        if (!empty($jenisPasien)) {
            $query->whereHas('visit', function ($q) use ($jenisPasien) {
                $q->where('jenis_kunjungan', $jenisPasien);
            });
        }

        return $query;
    }

    private function pendapatanHarian(string $tahun, string $bulan, ?string $jenisPasien): Collection
    {
        return Pemeriksaan::selectRaw('DATE(tanggal_periksa) as tanggal, COUNT(*) as jumlah, SUM(total_harga) as total')
            ->whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->where('status', 'completed')
            ->when(!empty($jenisPasien), function ($q) use ($jenisPasien) {
                $q->whereHas('visit', function ($visitQ) use ($jenisPasien) {
                    $visitQ->where('jenis_kunjungan', $jenisPasien);
                });
            })
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();
    }

    private function totalBulanan(string $tahun, string $bulan, ?string $jenisPasien)
    {
        return Pemeriksaan::whereYear('tanggal_periksa', $tahun)
            ->whereMonth('tanggal_periksa', $bulan)
            ->where('status', 'completed')
            ->when(!empty($jenisPasien), function ($q) use ($jenisPasien) {
                $q->whereHas('visit', function ($visitQ) use ($jenisPasien) {
                    $visitQ->where('jenis_kunjungan', $jenisPasien);
                });
            })
            ->sum('total_harga');
    }

    private function breakdownJenis(string $tahun, string $bulan, ?string $jenisPasien): Collection
    {
        return DB::table('tambah_data')
            ->join('visits', 'tambah_data.visit_id', '=', 'visits.id')
            ->selectRaw('visits.jenis_kunjungan, COUNT(*) as jumlah, SUM(tambah_data.total_harga) as total')
            ->whereYear('tambah_data.tanggal_periksa', $tahun)
            ->whereMonth('tambah_data.tanggal_periksa', $bulan)
            ->where('tambah_data.status', 'completed')
            ->when(!empty($jenisPasien), function ($q) use ($jenisPasien) {
                $q->where('visits.jenis_kunjungan', $jenisPasien);
            })
            ->groupBy('visits.jenis_kunjungan')
            ->get();
    }

    private function buildUnifiedDetailPaginator(string $tahun, string $bulan, ?string $jenisPasien, int $perPage, Request $request): LengthAwarePaginator
    {
        return $this->baseDetailQuery($tahun, $bulan, $jenisPasien)
            ->paginate($perPage)
            ->appends($request->all());
    }
}
