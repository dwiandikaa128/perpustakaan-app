<?php

namespace App\Exports;

use App\Models\Peminjaman;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PeminjamanExport
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function download(string $filename): StreamedResponse
    {
        $peminjamans = Peminjaman::with(['siswa', 'buku'])
            ->when($this->filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($this->filters['kelas'] ?? null, fn($q, $k) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas', $k)))
            ->when($this->filters['jurusan'] ?? null, fn($q, $j) => $q->whereHas('siswa', fn($sq) => $sq->where('jurusan', $j)))
            ->orderByDesc('created_at')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Peminjaman');

        // Header columns
        $headers = ['No', 'Nama Siswa', 'Kelas', 'Jurusan', 'Judul Buku', 'Tgl Pinjam', 'Batas Kembali', 'Tgl Kembali', 'Status', 'Denda (Rp)'];
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '1', $header);
            $col++;
        }

        // Style header
        $headerRange = 'A1:J1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2563EB']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D1D5DB']]],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Data rows
        $row = 2;
        $no = 1;
        foreach ($peminjamans as $p) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $p->siswa->nama ?? '-');
            $sheet->setCellValue('C' . $row, $p->siswa->kelas ?? '-');
            $sheet->setCellValue('D' . $row, $p->siswa->jurusan ?? '-');
            $sheet->setCellValue('E' . $row, $p->buku->judul ?? '-');
            $sheet->setCellValue('F' . $row, $p->tanggal_pinjam?->format('d/m/Y') ?? '-');
            $sheet->setCellValue('G' . $row, $p->tanggal_batas_kembali?->format('d/m/Y') ?? '-');
            $sheet->setCellValue('H' . $row, $p->tanggal_kembali?->format('d/m/Y') ?? '-');
            $sheet->setCellValue('I' . $row, ucfirst($p->status));
            $sheet->setCellValue('J' . $row, $p->denda + $p->denda_kerusakan);

            // Alternate row color
            if ($row % 2 === 0) {
                $sheet->getStyle("A{$row}:J{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F3F4F6']],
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
            $sheet->getStyle("J2:J{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');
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
