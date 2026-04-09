<?php

namespace App\Exports;

use App\Models\Peminjaman;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DendaExport
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function download(string $filename): StreamedResponse
    {
        $dendas = Peminjaman::with(['siswa', 'buku'])
            ->whereIn('status', ['dikembalikan', 'hilang'])
            ->where(function ($q) {
                $q->where('denda', '>', 0)->orWhere('denda_kerusakan', '>', 0);
            })
            ->when($this->filters['kelas'] ?? null, fn($q, $k) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas', $k)))
            ->when($this->filters['jurusan'] ?? null, fn($q, $j) => $q->whereHas('siswa', fn($sq) => $sq->where('jurusan', $j)))
            ->orderByDesc('tanggal_kembali')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Denda');

        // Header columns
        $headers = ['No', 'Nama Siswa', 'Kelas', 'Jurusan', 'Judul Buku', 'Hari Terlambat', 'Denda Keterlambatan (Rp)', 'Denda Kerusakan (Rp)', 'Total Denda (Rp)', 'Status Bayar'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Style header
        $headerRange = 'A1:J1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'DC2626']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Data rows
        $row = 2;
        $no = 1;
        foreach ($dendas as $d) {
            $hariTerlambat = 0;
            if ($d->tanggal_kembali && $d->tanggal_batas_kembali && $d->tanggal_kembali->gt($d->tanggal_batas_kembali)) {
                $hariTerlambat = $d->tanggal_kembali->diffInDays($d->tanggal_batas_kembali);
            }

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $d->siswa->nama ?? '-');
            $sheet->setCellValue('C' . $row, $d->siswa->kelas ?? '-');
            $sheet->setCellValue('D' . $row, $d->siswa->jurusan ?? '-');
            $sheet->setCellValue('E' . $row, $d->buku->judul ?? '-');
            $sheet->setCellValue('F' . $row, $hariTerlambat);
            $sheet->setCellValue('G' . $row, $d->denda);
            $sheet->setCellValue('H' . $row, $d->denda_kerusakan);
            $sheet->setCellValue('I' . $row, $d->denda + $d->denda_kerusakan);
            $sheet->setCellValue('J' . $row, $d->status_denda === 'lunas' ? 'Lunas' : 'Belum Bayar');

            // Alternate row color
            if ($row % 2 === 0) {
                $sheet->getStyle("A{$row}:J{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FEF2F2']],
                ]);
            }

            $row++;
        }

        // Style data area
        $lastRow = $row - 1;
        if ($lastRow >= 2) {
            $sheet->getStyle("A2:J{$lastRow}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E5E7EB']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("F2:F{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("G2:I{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');
        }

        // Auto-size columns
        foreach (range('A', 'J') as $c) {
            $sheet->getColumnDimension($c)->setAutoSize(true);
        }

        // Stream as response
        $headers = [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0',
        ];

        $callback = function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        };

        return response()->stream($callback, 200, $headers);
    }
}
