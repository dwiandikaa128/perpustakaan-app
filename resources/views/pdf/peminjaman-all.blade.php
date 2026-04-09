<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        @page { margin: 20mm 15mm 20mm 15mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #1e293b; background: #fff; }

        /* ===== HEADER ===== */
        .header-wrapper {
            border-bottom: 3px solid #1e40af;
            padding-bottom: 18px;
            margin-bottom: 20px;
        }
        .header-table { width: 100%; }
        .header-table td { vertical-align: middle; }
        .header-left { width: 70px; text-align: center; }
        .header-logo {
            width: 55px; height: 55px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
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
            background: linear-gradient(135deg, #1e40af, #3b82f6);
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
            width: 25%;
            padding: 14px 12px;
            text-align: center;
            vertical-align: middle;
            border-right: 1px solid #e2e8f0;
        }
        .info-card:last-child { border-right: none; }
        .info-card:first-child { background: #f0f9ff; }
        .info-card:nth-child(2) { background: #fefce8; }
        .info-card:nth-child(3) { background: #f0fdf4; }
        .info-card:last-child { background: #fef2f2; }
        .info-icon { font-size: 16px; margin-bottom: 4px; }
        .info-label { font-size: 8px; text-transform: uppercase; letter-spacing: 1.2px; color: #64748b; font-weight: 600; margin-bottom: 4px; }
        .info-value { font-size: 15px; font-weight: 800; }
        .info-card:first-child .info-value { color: #1e40af; font-size: 11px; }
        .info-card:nth-child(2) .info-value { color: #b45309; }
        .info-card:nth-child(3) .info-value { color: #15803d; }
        .info-card:last-child .info-value { color: #dc2626; }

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
            border-bottom: 2px solid #1e40af;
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

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 7.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-dipinjam { background: #fef3c7; color: #92400e; border: 1px solid #fbbf24; }
        .badge-kembali { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .badge-terlambat { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }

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
        .text-muted { color: #cbd5e1; }

        /* ===== SUMMARY ===== */
        .summary-box {
            margin-top: 16px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
        }
        .summary-title {
            background: #0f172a;
            color: white;
            padding: 8px 16px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .summary-body {
            display: table;
            width: 100%;
        }
        .summary-item {
            display: table-cell;
            padding: 10px 16px;
            text-align: center;
            border-right: 1px solid #e2e8f0;
        }
        .summary-item:last-child { border-right: none; }
        .summary-item .s-label { font-size: 8px; color: #64748b; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 2px; }
        .summary-item .s-value { font-size: 13px; font-weight: 800; color: #0f172a; }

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
                    <div class="header-logo">📚</div>
                </td>
                <td class="header-center">
                    <h1>Perpustakaan Digital</h1>
                    <p class="school">SMK Negeri 1 Mas Ubud</p>
                    <p class="address">Jl. Raya Mas, Ubud, Gianyar, Bali</p>
                    <div class="report-badge">Laporan Peminjaman Buku</div>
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
            <div class="info-icon">📋</div>
            <div class="info-label">Filter Status</div>
            <div class="info-value">{{ ucfirst($status ?? 'Semua') }}</div>
        </div>
        <div class="info-card">
            <div class="info-icon">📊</div>
            <div class="info-label">Total Data</div>
            <div class="info-value">{{ $peminjamans->count() }}</div>
        </div>
        <div class="info-card">
            <div class="info-icon">💰</div>
            <div class="info-label">Total Denda</div>
            <div class="info-value">Rp {{ number_format($peminjamans->sum('denda'), 0, ',', '.') }}</div>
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
                <th>Status</th>
                <th style="text-align:right">Denda</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $idx => $p)
            <tr>
                <td><span class="row-num">{{ $idx + 1 }}</span></td>
                <td>
                    <div class="student-name">{{ $p->siswa->nama ?? '-' }}</div>
                    <div class="student-class">{{ $p->siswa->kelas ?? '' }} - {{ $p->siswa->jurusan ?? '' }}</div>
                </td>
                <td>{{ $p->siswa->nis ?? '-' }}</td>
                <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                <td>{{ $p->tanggal_pinjam->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_batas_kembali->format('d/m/Y') }}</td>
                <td>{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d/m/Y') : '-' }}</td>
                <td>
                    @if($p->status === 'dipinjam')
                        @if($p->tanggal_batas_kembali->lt(now()))
                            <span class="badge badge-terlambat">TERLAMBAT</span>
                        @else
                            <span class="badge badge-dipinjam">DIPINJAM</span>
                        @endif
                    @else
                        <span class="badge badge-kembali">KEMBALI</span>
                    @endif
                </td>
                <td style="text-align:right">
                    @if($p->denda > 0)
                        <span class="denda-tag">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- SUMMARY -->
    <div class="summary-box">
        <div class="summary-title">Ringkasan Laporan</div>
        <div class="summary-body">
            <div class="summary-item">
                <div class="s-label">Total Peminjaman</div>
                <div class="s-value">{{ $peminjamans->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="s-label">Masih Dipinjam</div>
                <div class="s-value" style="color:#b45309">{{ $peminjamans->where('status', 'dipinjam')->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="s-label">Sudah Kembali</div>
                <div class="s-value" style="color:#15803d">{{ $peminjamans->where('status', 'dikembalikan')->count() }}</div>
            </div>
            <div class="summary-item">
                <div class="s-label">Total Denda</div>
                <div class="s-value" style="color:#dc2626">Rp {{ number_format($peminjamans->sum('denda'), 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p class="gen">Dokumen ini dicetak secara otomatis oleh Sistem Perpustakaan Digital</p>
        <p>&copy; {{ date('Y') }} SMK Negeri 1 Mas Ubud &mdash; Semua hak dilindungi</p>
    </div>
</body>
</html>
