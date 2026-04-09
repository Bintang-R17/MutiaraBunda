<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Laporan\KeuanganReportService;
use App\Services\Laporan\AdvancedReportService;
use App\Services\Laporan\OperationalReportService;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class LaporanController extends Controller
{
    public function __construct(
        private readonly KeuanganReportService $keuanganReportService,
        private readonly AdvancedReportService $advancedReportService,
        private readonly OperationalReportService $operationalReportService
    ) {
    }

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
        return view('Laporan.pemeriksaan', $this->operationalReportService->buildPemeriksaanView($request));
    }
    
    /**
     * Export Laporan Pemeriksaan ke Excel
     */
    public function exportPemeriksaan(Request $request)
    {
        $payload = $this->operationalReportService->buildPemeriksaanExport($request);

        return response()->view('Laporan.export-pemeriksaan', $payload)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $payload['filename'] . '"');
    }
    
    /**
     * Laporan Keuangan/Cashflow Bulanan
     */
    public function keuangan(Request $request)
    {
        return view('Laporan.keuangan', $this->keuanganReportService->buildForView($request));
    }

    /**
     * Export Laporan Keuangan ke Excel
     */
    public function exportKeuangan(Request $request)
    {
        $data = $this->keuanganReportService->buildForExport($request);

        return response()->view('Laporan.export-keuangan', $data)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $data['filename'] . '"');
    }
    
    /**
     * Laporan Statistik Kunjungan
     */
    public function statistik(Request $request)
    {
        return view('Laporan.statistik', $this->operationalReportService->buildStatistikView($request));
    }
    
    /**
     * Laporan Penggunaan Obat
     */
    public function obat(Request $request)
    {
        return view('Laporan.obat', $this->operationalReportService->buildObatView($request));
    }
    
    /**
     * Laporan Pasien Aktif
     */
    public function pasienAktif(Request $request)
    {
        return view('Laporan.pasien-aktif', $this->operationalReportService->buildPasienAktifView($request));
    }
    
    /**
     * Laporan Advanced dengan Query Builder UI
     * Filter lengkap seperti SQL versi UI
     */
    public function advanced(Request $request)
    {
        return view('Laporan.advanced', array_merge(
            $this->advancedReportService->buildAdvancedView($request),
            ['request' => $request]
        ));
    }
    
    /**
     * Export Laporan Advanced ke Excel
     */
    public function exportAdvanced(Request $request)
    {
        $payload = $this->advancedReportService->buildAdvancedExport($request);
        $data = $payload['data'];

        return response()->view('Laporan.export-advanced', compact('data', 'request'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $payload['filename'] . '"');
    }
    /**
     * Laporan Terintegrasi (Comprehensive Report)
     * Menggabungkan data pasien, kunjungan, pemeriksaan, dan obat
     */
    public function comprehensive(Request $request)
    {
        return view('Laporan.comprehensive', array_merge(
            $this->advancedReportService->buildComprehensiveView($request),
            ['request' => $request]
        ));
    }

    /**
     * Export Laporan Terintegrasi ke Excel
     */
    public function exportComprehensive(Request $request)
    {
        $payload = $this->advancedReportService->buildComprehensiveExport($request);
        $rows = $payload['rows'];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Pemeriksaan');

        $sheet->setCellValue('A1', 'LAPORAN PEMERIKSAAN MUTIARA BUNDA');
        $sheet->setCellValue('A2', 'Periode: ' . ($request->input('tanggal_mulai') ?: 'Semua') . ' s/d ' . ($request->input('tanggal_selesai') ?: 'Semua') . ' | Jenis: ' . ($request->input('jenis_kunjungan') ?: 'Semua'));
        $sheet->setCellValue('A3', 'Tanggal Export: ' . now()->format('d/m/Y H:i'));

        $headerRow = 5;
        $sheet->fromArray([
            'No',
            'Nama Pasien',
            'Kepala Keluarga',
            'NIK',
            'Tgl Lahir',
            'No. Telp',
            'JK / Usia',
            'Alamat Lengkap',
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

        $sheet->getStyle('A' . $headerRow . ':U' . $headerRow)->getFont()->setBold(true);

        $row = $headerRow + 1;
        foreach ($rows as $itemRow) {
            $sheet->fromArray($itemRow['values'], null, 'A' . $row);
            $sheet->setCellValueExplicit('D' . $row, $itemRow['nik'], DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F' . $row, $itemRow['telp'], DataType::TYPE_STRING);

            $row++;
        }

        $lastRow = max($row - 1, $headerRow);
        $sheet->getStyle('A' . $headerRow . ':U' . $lastRow)->getAlignment()->setVertical(Alignment::VERTICAL_TOP);
        $sheet->getStyle('A' . $headerRow . ':U' . $lastRow)->getAlignment()->setWrapText(true);

        foreach (range('A', 'U') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $sheet->freezePane('A6');

        $filename = $payload['filename'];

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

