<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Denda</title>
    <style>
        @page { margin: 20mm 15mm 20mm 15mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; background: #fff; }

        /* ===== HEADER ===== */
        .header-wrapper {
            border-bottom: 3px solid #dc2626;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }
        .header-table { width: 100%; }
        .header-table td { vertical-align: middle; }
        .header-left { width: 70px; text-align: center; }
        .header-logo {
            width: 55px; height: 55px;
            background: linear-gradient(135deg, #991b1b, #dc2626);
            border-radius: 12px;
            color: white;
            text-align: center;
            line-height: 55px;
            font-size: 24px;
            font-weight: bold;
        }
        .header-center { text-align: center; }
        .header-center h1 { font-size: 20px; color: #0f172a; letter-spacing: 1px; margin-bottom: 2px; }
        .header-center .school { font-size: 12px; color: #64748b; margin-bottom: 2px; }
        .header-center .address { font-size: 9px; color: #94a3b8; }
        .report-badge {
            display: inline-block;
            background: linear-gradient(135deg, #991b1b, #dc2626);
            color: white;
            padding: 6px 24px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 12px;
        }

        /* ===== INFO CARDS ===== */
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 18px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .info-card {
            display: table-cell;
            width: 33.33%;
            padding: 14px 12px;
            text-align: center;
            vertical-align: middle;
            border-right: 1px solid #e2e8f0;
        }
        .info-card:last-child { border-right: none; }
        .info-card:first-child { background: #f0f9ff; }
        .info-card:nth-child(2) { background: #fef2f2; }
        .info-card:last-child { background: #faf5ff; }
        .info-icon { font-size: 16px; margin-bottom: 4px; }
        .info-label { font-size: 8px; text-transform: uppercase; letter-spacing: 1.2px; color: #64748b; font-weight: 600; margin-bottom: 4px; }
        .info-value { font-size: 15px; font-weight: 800; }
        .info-card:first-child .info-value { color: #1e40af; font-size: 11px; }
        .info-card:nth-child(2) .info-value { color: #dc2626; }
        .info-card:last-child .info-value { color: #7c3aed; }

        /* ===== TABLE ===== */
        table.data-table { width: 100%; border-collapse: separate; border-spacing: 0; border-radius: 10px; overflow: hidden; border: 1px solid #e2e8f0; }
        table.data-table thead th {
            background: #0f172a;
            color: #f8fafc;
            padding: 11px 8px;
            text-align: left;
            font-size: 8.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 2px solid #dc2626;
        }
        table.data-table thead th:first-child { padding-left: 14px; }
        table.data-table thead th:last-child { padding-right: 14px; }
        table.data-table tbody td {
            padding: 9px 8px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 9.5px;
            vertical-align: middle;
        }
        table.data-table tbody td:first-child { padding-left: 14px; }
        table.data-table tbody td:last-child { padding-right: 14px; }
        table.data-table tbody tr:nth-child(even) { background: #f8fafc; }
        table.data-table tbody tr:last-child td { border-bottom: none; }

        /* Row Number */
        .row-num {
            display: inline-block;
            background: #e2e8f0;
            color: #475569;
            width: 22px; height: 22px;
            line-height: 22px;
            text-align: center;
            border-radius: 6px;
            font-weight: 700;
            font-size: 8px;
        }

        /* Student Info */
        .student-name { font-weight: 700; color: #0f172a; font-size: 10px; }
        .student-class { font-size: 8px; color: #94a3b8; margin-top: 1px; }

        /* Denda */
        .denda-tag {
            display: inline-block;
            background: linear-gradient(135deg, #fef2f2, #fee2e2);
            color: #dc2626;
            padding: 3px 10px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 9px;
            border: 1px solid #fca5a5;
        }
        .late-days {
            font-size: 8px;
            color: #ef4444;
            margin-top: 2px;
        }

        /* ===== TOTAL ROW ===== */
        .total-row {
            background: #0f172a !important;
        }
        .total-row td {
            color: white !important;
            border-bottom: none !important;
            padding: 14px 8px !important;
            font-size: 11px !important;
            font-weight: 700;
        }
        .total-amount {
            display: inline-block;
            background: #dc2626;
            color: white;
            padding: 4px 14px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 12px;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 2px solid #e2e8f0;
            text-align: center;
        }
        .footer p { font-size: 8px; color: #94a3b8; line-height: 1.8; }
        .footer .gen { font-weight: 600; color: #64748b; font-size: 8.5px; }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header-wrapper">
        <table class="header-table">
            <tr>
                <td class="header-left">
                    <div class="header-logo">💰</div>
                </td>
                <td class="header-center">
                    <h1>Perpustakaan Digital</h1>
                    <p class="school">SMK Negeri 1 Mas Ubud</p>
                    <p class="address">Jl. Raya Mas, Ubud, Gianyar, Bali</p>
                    <div class="report-badge">Laporan Riwayat Denda</div>
                </td>
                <td class="header-left"></td>
            </tr>
        </table>
    </div>

    <!-- INFO CARDS -->
    <div class="info-row">
        <div class="info-card">
            <div class="info-icon">📅</div>
            <div class="info-label">Tanggal Cetak</div>
            <div class="info-value">{{ now()->format('d M Y, H:i') }} WITA</div>
        </div>
        <div class="info-card">
            <div class="info-icon">📊</div>
            <div class="info-label">Total Data Denda</div>
            <div class="info-value">{{ $dendas->count() }}</div>
        </div>
        <div class="info-card">
            <div class="info-icon">💸</div>
            <div class="info-label">Total Uang Denda</div>
            <div class="info-value">Rp {{ number_format($dendas->sum('denda'), 0, ',', '.') }}</div>
        </div>
    </div>

    <!-- DATA TABLE -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width:28px">No</th>
                <th>Nama Siswa</th>
                <th>NIS</th>
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tenggat</th>
                <th>Tgl Kembali</th>
                <th style="text-align:right">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dendas as $idx => $d)
            @php
                $hariTerlambat = $d->tanggal_kembali && $d->tanggal_batas_kembali
                    ? intval(abs(\Carbon\Carbon::parse($d->tanggal_kembali)->diffInDays(\Carbon\Carbon::parse($d->tanggal_batas_kembali))))
                    : 0;
            @endphp
            <tr>
                <td><span class="row-num">{{ $idx + 1 }}</span></td>
                <td>
                    <div class="student-name">{{ $d->siswa->nama ?? '-' }}</div>
                    <div class="student-class">{{ $d->siswa->kelas ?? '' }} - {{ $d->siswa->jurusan ?? '' }}</div>
                </td>
                <td>{{ $d->siswa->nis ?? '-' }}</td>
                <td><strong>{{ $d->buku->judul ?? '-' }}</strong></td>
                <td>{{ $d->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $d->tanggal_batas_kembali->format('d/m/Y') }}</td>
                <td>{{ $d->tanggal_kembali ? $d->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                <td style="text-align:right">
                    <span class="denda-tag">Rp {{ number_format($d->denda, 0, ',', '.') }}</span>
                    @if($hariTerlambat > 0)
                        <div class="late-days">{{ $hariTerlambat }} hari</div>
                    @endif
                </td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="7" style="text-align:right; letter-spacing:1.5px; text-transform:uppercase;">Total Denda Keseluruhan</td>
                <td style="text-align:right"><span class="total-amount">Rp {{ number_format($dendas->sum('denda'), 0, ',', '.') }}</span></td>
            </tr>
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <p class="gen">Dokumen ini dicetak secara otomatis oleh Sistem Perpustakaan Digital</p>
        <p>&copy; {{ date('Y') }} SMK Negeri 1 Mas Ubud &mdash; Semua hak dilindungi</p>
    </div>
</body>
</html>
