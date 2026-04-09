<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Perpustakaan | Struk Pembayaran</title>
    <style>
        @page { margin: 15px; }
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 11px; color: #333; line-height: 1.3; padding: 10px; margin: 0; }
        .wrapper { border: 2px dashed #ccc; padding: 14px; position: relative; }
        .header { text-align: center; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid #2563eb; }
        .header h1 { font-size: 16px; color: #1e3a5f; margin: 0 0 3px 0; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 0; color: #666; font-size: 10px; }
        .receipt-info { margin-bottom: 10px; display: table; width: 100%; font-size: 10px; }
        .receipt-info > div { display: table-cell; width: 50%; }
        .receipt-info .right { text-align: right; }
        .receipt-info span { font-weight: bold; color: #555; }
        .receipt-info p { margin: 2px 0; }
        
        .section-title { font-weight: bold; background: #f1f5f9; padding: 3px 8px; border-left: 3px solid #2563eb; margin-top: 10px; margin-bottom: 6px; font-size: 11px; text-transform: uppercase; }
        
        .table-data { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .table-data th { text-align: left; padding: 4px 8px; background: #e2e8f0; color: #333; font-size: 10px; border: 1px solid #cbd5e1; }
        .table-data td { padding: 4px 8px; border: 1px solid #cbd5e1; font-size: 10px; }
        
        .total-box { margin-top: 12px; border-top: 2px solid #333; padding-top: 8px; text-align: right; }
        .total-box .nominal { font-size: 18px; font-weight: bold; color: #1e3a5f; }
        .total-box .text { font-size: 12px; font-weight: bold; margin-right: 10px; }

        .stamp-lunas {
            position: absolute;
            top: 130px;
            right: 30px;
            color: #d11212;
            font-size: 32px;
            font-weight: bold;
            text-transform: uppercase;
            border: 3px solid #d11212;
            border-radius: 6px;
            padding: 3px 10px;
            transform: rotate(-15deg);
            opacity: 0.6;
            z-index: 10;
        }

        .footer { margin-top: 20px; text-align: center; color: #777; font-size: 9px; font-style: italic; border-top: 1px dashed #ccc; padding-top: 8px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="stamp-lunas">LUNAS</div>

        <div class="header">
            <h1>BUKTI PEMBAYARAN DENDA</h1>
            <p>Perpustakaan Digital SMK Negeri 1 Mas Ubud</p>
        </div>

        <div class="receipt-info">
            <div>
                <p><span>TANGGAL:</span> {{ \Carbon\Carbon::parse($peminjaman->tanggal_bayar_denda)->format('d F Y') }}</p>
                <p><span>PETUGAS:</span> Admin Perpustakaan</p>
            </div>
            <div class="right">
                <p><span>KODE REF:</span> #INV-{{ str_pad($peminjaman->id, 5, '0', STR_PAD_LEFT) }}-{{ date('y') }}</p>
                <p><span>STATUS:</span> <strong style="color: #10b981;">SETTLED / LUNAS</strong></p>
            </div>
        </div>

        <div class="section-title">Informasi Siswa</div>
        <table class="table-data">
            <tr>
                <th width="30%">Nama Lengkap</th>
                <td>{{ $peminjaman->siswa->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIS (Nomor Induk)</th>
                <td>{{ $peminjaman->siswa->nis ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kelas / Jurusan</th>
                <td>{{ $peminjaman->siswa->kelas ?? '-' }} - {{ $peminjaman->siswa->jurusan ?? '-' }}</td>
            </tr>
        </table>

        <div class="section-title">Rincian Kasus & Buku</div>
        <table class="table-data">
            <tr>
                <th width="30%">Kode Buku</th>
                <td>{{ $peminjaman->buku->kode_buku ?? '-' }}</td>
            </tr>
            <tr>
                <th>Judul Buku</th>
                <td>{{ $peminjaman->buku->judul ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jenis Pelanggaran</th>
                <td style="text-transform: uppercase; font-weight: bold; color: {{ $peminjaman->status === 'hilang' ? '#dc2626' : '#b45309' }};">
                    @if($peminjaman->status === 'hilang')
                        Buku Hilang / Penggantian
                    @elseif($peminjaman->denda_kerusakan > 0 && $peminjaman->denda > 0)
                        Keterlambatan & Kerusakan Buku
                    @elseif($peminjaman->denda_kerusakan > 0)
                        Kerusakan Buku
                    @else
                        Keterlambatan Pengembalian
                    @endif
                </td>
            </tr>
            @if($peminjaman->status !== 'hilang' && $peminjaman->denda > 0)
            <tr>
                <th>Durasi Terlambat</th>
                <td>
                    @php
                        $tenggat = \Carbon\Carbon::parse($peminjaman->tanggal_batas_kembali);
                        $kembali = \Carbon\Carbon::parse($peminjaman->tanggal_kembali);
                        $hari = intval(abs($kembali->diffInDays($tenggat)));
                    @endphp
                    {{ $hari }} Hari 
                    (Tenggat: {{ $tenggat->format('d/m/Y') }}, Kembali: {{ $kembali->format('d/m/Y') }})
                </td>
            </tr>
            @endif
            @if($peminjaman->kerusakan_jenis)
            <tr>
                <th>Kerusakan Buku</th>
                <td style="font-weight: bold; color: #dc2626;">{{ $peminjaman->kerusakan_jenis }}</td>
            </tr>
            @if($peminjaman->kerusakan_deskripsi)
            <tr>
                <th>Detail Kerusakan</th>
                <td>{{ $peminjaman->kerusakan_deskripsi }}</td>
            </tr>
            @endif
            @endif
        </table>

        @php $totalBayar = (float)$peminjaman->denda + (float)$peminjaman->denda_kerusakan; @endphp
        @if($peminjaman->denda > 0 && $peminjaman->denda_kerusakan > 0)
        <div class="section-title">Rincian Denda</div>
        <table class="table-data">
            <tr>
                <th width="50%">Denda Keterlambatan</th>
                <td style="text-align: right;">Rp {{ number_format($peminjaman->denda, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Denda Kerusakan ({{ $peminjaman->kerusakan_jenis }})</th>
                <td style="text-align: right;">Rp {{ number_format($peminjaman->denda_kerusakan, 0, ',', '.') }}</td>
            </tr>
        </table>
        @endif

        <div class="total-box">
            <span class="text">TOTAL DENDA DIBAYARKAN:</span>
            <span class="nominal">Rp {{ number_format($totalBayar, 0, ',', '.') }}</span>
        </div>

        <div class="footer">
            <p>Terima kasih telah menyelesaikan administrasi denda Anda.</p>
            <p>Dokumen ini diterbitkan oleh sistem secara otomatis dan sah sebagai bukti pembayaran elektronik.</p>
        </div>
    </div>
</body>
</html>
