<?php

namespace App\Services\Laporan;

use App\Models\Pemeriksaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdvancedReportService
{
    public function buildAdvancedView(Request $request): array
    {
        $query = $this->buildAdvancedQuery($request);

        $groupBy = $request->get('group_by', null);
        $statistics = $this->buildAdvancedStatistics($request, $groupBy);

        $totalRecords = (clone $query)->count();
        $totalPendapatan = (clone $query)->sum('total_harga');
        $rataRata = $totalRecords > 0 ? $totalPendapatan / $totalRecords : 0;

        $totalPatients = (clone $query)->distinct('id_pasien')->count('id_pasien');
        $totalVisits = (clone $query)->distinct('visit_id')->count('visit_id');
        $averagePerPatient = $totalPatients > 0 ? $totalPendapatan / $totalPatients : 0;

        $perPage = (int) $request->get('per_page', 10);
        $data = $query->paginate($perPage)->appends($request->all());

        $daftarPemeriksa = Pemeriksaan::select('nama_pemeriksa')
            ->distinct()
            ->whereNotNull('nama_pemeriksa')
            ->orderBy('nama_pemeriksa')
            ->pluck('nama_pemeriksa');

        $topPatients = Pemeriksaan::select(
                'id_pasien',
                DB::raw('SUM(total_harga) as total_spending'),
                DB::raw('COUNT(*) as visit_count')
            )
            ->with('pasien:id,nama')
            ->whereNotNull('id_pasien')
            ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                return $q->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
            })
            ->when($request->filled('tanggal_selesai'), function ($q) use ($request) {
                return $q->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
            })
            ->groupBy('id_pasien')
            ->orderBy('total_spending', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->pasien->nama ?? 'Unknown',
                    'spending' => (float) $item->total_spending,
                    'visits' => (int) $item->visit_count,
                ];
            });

        $sixMonthsAgo = Carbon::now()->subMonths(5)->startOfMonth();
        $monthlyRevenue = Pemeriksaan::select(
                DB::raw('DATE_FORMAT(tanggal_periksa, "%Y-%m") as month'),
                DB::raw('SUM(total_harga) as revenue'),
                DB::raw('COUNT(*) as transaction_count')
            )
            ->where('tanggal_periksa', '>=', $sixMonthsAgo)
            ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                return $q->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
            })
            ->when($request->filled('tanggal_selesai'), function ($q) use ($request) {
                return $q->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
            })
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => Carbon::parse($item->month . '-01')->translatedFormat('M Y'),
                    'revenue' => (float) $item->revenue,
                    'count' => (int) $item->transaction_count,
                ];
            });

        return compact(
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
            'daftarPemeriksa'
        );
    }

    public function buildAdvancedExport(Request $request): array
    {
        $data = $this->buildAdvancedQuery($request)->get();
        $filename = 'Laporan_Advanced_' . date('Y-m-d_His') . '.xls';

        return compact('data', 'filename');
    }

    public function buildComprehensiveView(Request $request): array
    {
        $perPage = (int) $request->get('per_page', 25);

        $data = $this->buildComprehensiveQuery($request)
            ->orderBy('id_pasien')
            ->orderBy('tanggal_periksa', 'asc')
            ->paginate($perPage)
            ->appends($request->all());

        return compact('data');
    }

    public function buildComprehensiveExport(Request $request): array
    {
        $rows = [];
        $no = 1;

        $data = $this->buildComprehensiveQuery($request)
            ->orderBy('id_pasien')
            ->orderBy('tanggal_periksa', 'asc')
            ->get();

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
            } elseif ($visit && $jenis === 'imunisasi') {
                $detailKhusus = $visit->immunizationRecords
                    ->map(fn ($record) => 'Vaksin: ' . ($record->jenis_imunisasi ?? '-') . ' (Ke-' . ($record->dosis_ke ?? '-') . ')')
                    ->implode('; ') ?: '-';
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

            $jk = strtoupper((string) ($item->pasien->jenis_kelamin ?? '-'));
            if ($jk === 'L') {
                $jk = 'Laki-laki';
            } elseif ($jk === 'P') {
                $jk = 'Perempuan';
            }

            $usia = '-';
            if (!empty($item->pasien?->tanggal_lahir)) {
                $usia = Carbon::parse($item->pasien->tanggal_lahir)->age . ' th';
            }

            $alamatParts = array_filter([
                $item->pasien->alamat ?? null,
                (!empty($item->pasien?->dukuh) ? 'Dukuh ' . $item->pasien->dukuh : null),
                (!empty($item->pasien?->rt) || !empty($item->pasien?->rw))
                    ? 'RT ' . ($item->pasien->rt ?? '-') . '/RW ' . ($item->pasien->rw ?? '-')
                    : null,
                $item->pasien->desa ?? null,
                $item->pasien->kecamatan ?? null,
                $item->pasien->kabupaten ?? null,
            ]);
            $alamatLengkap = !empty($alamatParts) ? implode(', ', $alamatParts) : '-';

            $rows[] = [
                'values' => [
                    $no++,
                    $item->pasien->nama ?? '-',
                    $item->pasien->nama_kk ?? '-',
                    (string) ($item->pasien->nik ?? '-'),
                    $item->pasien->tanggal_lahir ? Carbon::parse($item->pasien->tanggal_lahir)->format('d/m/Y') : '-',
                    (string) ($item->pasien->no_telp ?? '-'),
                    $jk . ' / ' . $usia,
                    $alamatLengkap,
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
                ],
                'nik' => (string) ($item->pasien->nik ?? '-'),
                'telp' => (string) ($item->pasien->no_telp ?? '-'),
            ];
        }

        $filename = 'Laporan_Pemeriksaan_' . date('Y-m-d_His') . '.xlsx';

        return compact('rows', 'filename');
    }

    private function buildAdvancedQuery(Request $request)
    {
        $query = Pemeriksaan::with(['visit.patient', 'pasien', 'obatPemeriksaan.obat']);

        $this->applyAdvancedFilters($query, $request);

        $sortBy = $request->get('sort_by', 'tanggal_periksa');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        return $query;
    }

    private function applyAdvancedFilters($query, Request $request): void
    {
        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
        }

        if ($request->filled('jenis_kunjungan')) {
            $query->whereHas('visit', function ($q) use ($request) {
                $q->where('jenis_kunjungan', $request->input('jenis_kunjungan'));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('harga_min')) {
            $query->where('total_harga', '>=', $request->input('harga_min'));
        }

        if ($request->filled('harga_max')) {
            $query->where('total_harga', '<=', $request->input('harga_max'));
        }

        if ($request->filled('pemeriksa')) {
            $query->where('nama_pemeriksa', 'LIKE', '%' . $request->input('pemeriksa') . '%');
        }

        if ($request->filled('diagnosa')) {
            $query->where('diagnosa', 'LIKE', '%' . $request->input('diagnosa') . '%');
        }

        if ($request->filled('nama_pasien')) {
            $query->whereHas('pasien', function ($q) use ($request) {
                $q->where('nama', 'LIKE', '%' . $request->input('nama_pasien') . '%');
            });
        }

        if ($request->filled('umur_min')) {
            $query->where('umur', '>=', $request->input('umur_min'));
        }

        if ($request->filled('umur_max')) {
            $query->where('umur', '<=', $request->input('umur_max'));
        }
    }

    private function buildAdvancedStatistics(Request $request, ?string $groupBy)
    {
        if ($groupBy === 'hari') {
            return Pemeriksaan::selectRaw('DATE(tanggal_periksa) as tanggal, COUNT(*) as jumlah, SUM(total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                    return $q->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
                })
                ->when($request->filled('tanggal_selesai'), function ($q) use ($request) {
                    return $q->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    return $q->where('status', $request->input('status'));
                })
                ->when($request->filled('jenis_kunjungan'), function ($q) use ($request) {
                    return $q->whereHas('visit', fn ($visitQ) => $visitQ->where('jenis_kunjungan', $request->input('jenis_kunjungan')));
                })
                ->groupBy('tanggal')
                ->orderBy('tanggal', 'asc')
                ->get();
        }

        if ($groupBy === 'minggu') {
            return Pemeriksaan::selectRaw('YEARWEEK(tanggal_periksa) as minggu, COUNT(*) as jumlah, SUM(total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                    return $q->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
                })
                ->when($request->filled('tanggal_selesai'), function ($q) use ($request) {
                    return $q->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    return $q->where('status', $request->input('status'));
                })
                ->when($request->filled('jenis_kunjungan'), function ($q) use ($request) {
                    return $q->whereHas('visit', fn ($visitQ) => $visitQ->where('jenis_kunjungan', $request->input('jenis_kunjungan')));
                })
                ->groupBy('minggu')
                ->orderBy('minggu', 'asc')
                ->get();
        }

        if ($groupBy === 'bulan') {
            return Pemeriksaan::selectRaw('DATE_FORMAT(tanggal_periksa, "%Y-%m") as bulan, COUNT(*) as jumlah, SUM(total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                    return $q->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
                })
                ->when($request->filled('tanggal_selesai'), function ($q) use ($request) {
                    return $q->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    return $q->where('status', $request->input('status'));
                })
                ->when($request->filled('jenis_kunjungan'), function ($q) use ($request) {
                    return $q->whereHas('visit', fn ($visitQ) => $visitQ->where('jenis_kunjungan', $request->input('jenis_kunjungan')));
                })
                ->groupBy('bulan')
                ->orderBy('bulan', 'asc')
                ->get();
        }

        if ($groupBy === 'jenis') {
            return DB::table('tambah_data')
                ->join('visits', 'tambah_data.visit_id', '=', 'visits.id')
                ->selectRaw('visits.jenis_kunjungan, COUNT(*) as jumlah, SUM(tambah_data.total_harga) as total')
                ->when($request->filled('tanggal_mulai'), function ($q) use ($request) {
                    return $q->where('tambah_data.tanggal_periksa', '>=', $request->input('tanggal_mulai'));
                })
                ->when($request->filled('tanggal_selesai'), function ($q) use ($request) {
                    return $q->where('tambah_data.tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
                })
                ->when($request->filled('status'), function ($q) use ($request) {
                    return $q->where('tambah_data.status', $request->input('status'));
                })
                ->when($request->filled('jenis_kunjungan'), function ($q) use ($request) {
                    return $q->where('visits.jenis_kunjungan', $request->input('jenis_kunjungan'));
                })
                ->groupBy('visits.jenis_kunjungan')
                ->get();
        }

        return collect([]);
    }

    private function buildComprehensiveQuery(Request $request)
    {
        $query = Pemeriksaan::with([
            'visit.patient',
            'pasien',
            'obatPemeriksaan.obat',
            'visit.pregnancyRecord',
            'visit.childRecord',
            'visit.immunizationRecords',
            'visit.kbRecord',
            'visit.generalRecord',
        ]);

        if ($request->filled('tanggal_mulai')) {
            $query->where('tanggal_periksa', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $query->where('tanggal_periksa', '<=', $request->input('tanggal_selesai') . ' 23:59:59');
        }

        if ($request->filled('jenis_kunjungan')) {
            $query->whereHas('visit', function ($q) use ($request) {
                $q->where('jenis_kunjungan', $request->input('jenis_kunjungan'));
            });
        }

        return $query;
    }
}
