@extends('layouts.app')
@section('title', 'Riwayat Peminjaman')
@section('page-title', 'Riwayat Peminjaman')
@section('page-subtitle', 'Daftar buku yang pernah dan sedang kamu pinjam')

@section('content')
{{-- Alert Banners --}}
@php
    $bukuHilang = $peminjamans->where('status', 'hilang')->where('status_denda', '!=', 'lunas');
    $bukuRusak = $peminjamans->where('status', 'dikembalikan')->where('denda_kerusakan', '>', 0)->where('status_denda', '!=', 'lunas');
@endphp
@if($bukuHilang->count() > 0)
<div class="alert-banner" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #f87171; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <i class="fas fa-exclamation-circle" style="font-size: 1.5rem; margin-top: 2px;"></i>
    <div>
        <strong style="font-size: 1.1em;">Pemberitahuan Buku Hilang!</strong>
        <p style="margin: 4px 0 0 0;">Kamu memiliki {{ $bukuHilang->count() }} buku yang dinyatakan hilang dan dikenakan denda penggantian:</p>
        <ul style="margin: 8px 0 0 0; padding-left: 20px;">
            @foreach($bukuHilang as $ph)
                <li><strong>{{ $ph->buku->judul ?? 'Buku' }}</strong> (Denda: Rp {{ number_format($ph->denda, 0, ',', '.') }})</li>
            @endforeach
        </ul>
        <p style="margin: 8px 0 0 0; font-size: 0.9em; font-weight: bold; padding: 6px 10px; background: #fee2e2; border-radius: 4px; display: inline-block;">Segera hubungi admin untuk penyelesaian denda.</p>
    </div>
</div>
@endif
@if($bukuRusak->count() > 0)
<div class="alert-banner" style="background-color: #fffbeb; color: #92400e; border: 1px solid #fbbf24; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: flex-start; gap: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
    <i class="fas fa-tools" style="font-size: 1.5rem; margin-top: 2px;"></i>
    <div>
        <strong style="font-size: 1.1em;">⚠️ Pemberitahuan Kerusakan Buku!</strong>
        <p style="margin: 4px 0 0 0;">Buku yang kamu kembalikan ditemukan mengalami kerusakan dan dikenakan denda:</p>
        <ul style="margin: 8px 0 0 0; padding-left: 20px;">
            @foreach($bukuRusak as $pr)
                <li>
                    <strong>{{ $pr->buku->judul ?? 'Buku' }}</strong>
                    — Kerusakan: <em>{{ $pr->kerusakan_jenis }}</em>
                    (Denda: Rp {{ number_format($pr->denda_kerusakan, 0, ',', '.') }})
                </li>
            @endforeach
        </ul>
        <p style="margin: 8px 0 0 0; font-size: 0.9em; font-weight: bold; padding: 6px 10px; background: #fef3c7; border-radius: 4px; display: inline-block;">Segera hubungi admin untuk pelunasan denda kerusakan.</p>
    </div>
</div>
@endif

@if($dueToday->count() > 0)
<div class="alert-banner warning">
    <i class="fas fa-bell"></i>
    <span>{{ $dueToday->count() }} buku harus dikembalikan hari ini:
        @foreach($dueToday as $dt)
            <strong>{{ $dt->buku->judul ?? '' }}</strong>{{ !$loop->last ? ', ' : '' }}
        @endforeach
    </span>
</div>
@endif
@if($overdue->count() > 0)
@php
    $totalEstimasiDenda = 0;
    foreach($overdue as $p) {
        $totalEstimasiDenda += intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) * $dendaPerHari;
    }
@endphp
<div class="alert-banner danger">
    <i class="fas fa-exclamation-triangle"></i>
    <span>{{ $overdue->count() }} buku terlambat!
        Estimasi total denda: <strong>Rp {{ number_format($totalEstimasiDenda, 0, ',', '.') }}</strong>
    </span>
</div>
@endif

{{-- Summary --}}
<div class="summary-grid" style="grid-template-columns: repeat(5, 1fr);">
    <div class="summary-card blue">
        <h3>{{ $totalPeminjaman }}</h3>
        <p>Total Peminjaman</p>
    </div>
    <div class="summary-card" style="background: linear-gradient(135deg, #fef3c7, #fde68a); color: #92400e;">
        <h3>{{ $menungguPersetujuan }}</h3>
        <p>Menunggu Persetujuan</p>
    </div>
    <div class="summary-card yellow">
        <h3>{{ $sedangDipinjam }}</h3>
        <p>Sedang Dipinjam</p>
    </div>
    <div class="summary-card green">
        <h3>{{ $sudahDikembalikan }}</h3>
        <p>Sudah Dikembalikan</p>
    </div>
    <div class="summary-card red">
        <h3>{{ $terlambat }}</h3>
        <p>Terlambat</p>
    </div>
</div>

<div class="card">
<div style="padding: 15px 20px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <form method="GET" action="{{ url()->current() }}" style="margin: 0; display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
            <div class="search-box" style="margin: 0;">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari judul buku atau ISBN..." value="{{ $search ?? '' }}" style="min-width: 220px;">
            </div>
            @if($search)
                <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-sm" style="background: #ef4444; color: white; border-radius: 6px; padding: 8px 14px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
            <label style="font-size: 0.9em; color: #4b5563; font-weight: 500; margin-left: auto;">Tampilkan
                <select name="per_page" onchange="this.form.submit()" style="padding: 6px 12px; border-radius: 6px; border: 1px solid #d1d5db; margin: 0 8px; outline: none; cursor: pointer; min-width: 70px;">
                    <option value="10" {{ request('per_page') == 10 || !request('per_page') ? 'selected' : '' }}>10</option>
                    <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20</option>
                    <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                </select> entri
            </label>
        </form>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th><th>ISBN</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Tenggat Waktu</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $idx => $p)
                @php
                    $isOverdue = $p->status === 'dipinjam' && $p->tanggal_batas_kembali && $p->tanggal_batas_kembali->lt(today());
                    $isDueToday = $p->status === 'dipinjam' && $p->tanggal_batas_kembali && $p->tanggal_batas_kembali->isToday();
                    $wasLate = $p->status === 'dikembalikan' && $p->denda > 0;
                    $isPending = $p->status === 'pending';
                    $isDitolak = $p->status === 'ditolak';
                @endphp
                <tr class="{{ $isOverdue || $wasLate ? 'row-danger' : ($isDueToday ? 'row-warning' : '') }}">
                    <td>{{ $idx + 1 + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}</td>
                    <td>{{ $p->buku->kode_buku ?? '-' }}</td>
                    <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                    <td>{{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d M Y') : '-' }}</td>
                    <td>{{ $p->tanggal_batas_kembali ? $p->tanggal_batas_kembali->format('d M Y') : '-' }}</td>
                    <td>{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '-' }}</td>
                    <td>
                        @if($isPending)
                            <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white;"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                        @elseif($isDitolak)
                            <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                        @elseif($p->status === 'hilang_pending')
                            <span class="badge badge-warning"><i class="fas fa-exclamation-circle"></i> Tunggu Verifikasi Hilang</span>
                        @elseif($p->status === 'hilang')
                            <span class="badge badge-danger"><i class="fas fa-times"></i> Hilang</span>
                        @elseif($p->status === 'dipinjam')
                            @if($isOverdue)
                                <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Terlambat {{ intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) }} hari</span>
                            @elseif($isDueToday)
                                <span class="badge badge-gradient-orange"><i class="fas fa-bell"></i> Tenggat Hari Ini</span>
                            @else
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> Dipinjam</span>
                            @endif
                        @else
                            <span class="badge badge-success"><i class="fas fa-check"></i> Dikembalikan</span>
                            @if($wasLate)
                                <span class="badge badge-danger" style="margin-left:4px"><i class="fas fa-exclamation-circle"></i> Terlambat</span>
                            @endif
                            @if($p->kerusakan_jenis && $p->kerusakan_jenis !== 'Tidak Ada Kerusakan')
                                <div style="margin-top:4px">
                                    <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Rusak: {{ $p->kerusakan_jenis }}</span>
                                </div>
                                @if($p->kerusakan_deskripsi)
                                    <div style="margin-top:2px; font-size:11px; color:#6b7280;">{{ $p->kerusakan_deskripsi }}</div>
                                @endif
                            @endif
                        @endif
                    </td>
                    <td>
                        @php $totalDendaSiswa = (float)$p->denda + (float)$p->denda_kerusakan; @endphp
                        @if($totalDendaSiswa > 0)
                            <span class="text-danger fw-600">Rp {{ number_format($totalDendaSiswa, 0, ',', '.') }}</span>
                            @if($p->denda > 0 && $p->denda_kerusakan > 0)
                                <div style="font-size:10px; color:#6b7280; margin-top:2px;">
                                    Telat: Rp {{ number_format($p->denda, 0, ',', '.') }}<br>
                                    Rusak: Rp {{ number_format($p->denda_kerusakan, 0, ',', '.') }}
                                </div>
                            @endif
                        @elseif($isOverdue)
                            <span class="text-danger fw-600">~Rp {{ number_format(intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) * $dendaPerHari, 0, ',', '.') }}</span>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @if($p->status === 'dipinjam')
                            <div class="action-buttons" style="display: flex; gap: 8px; align-items: center;">
                                <form id="formLost{{ $p->id }}" action="{{ route('siswa.peminjaman.report-lost', $p->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    <button type="button" class="btn" style="background-color: #ef4444; color: white; padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Lapor Hilang" onclick="confirmReportLost('formLost{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}')"><i class="fas fa-exclamation-circle"></i></button>
                                </form>
                                @if(!$isOverdue && (empty($p->status_perpanjangan) || $p->status_perpanjangan === 'none' || $p->status_perpanjangan === 'rejected'))
                                    <button type="button" class="btn" style="background-color: #0ea5e9; color: white; padding: 8px 12px; border: none; border-radius: 6px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="Perpanjang Waktu" onclick="openExtendModal('{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}')"><i class="fas fa-calendar-plus"></i></button>
                                @elseif($p->status_perpanjangan === 'pending')
                                    <span class="badge badge-warning" title="Menunggu Persetujuan Perpanjangan"><i class="fas fa-hourglass-half"></i></span>
                                @elseif($p->status_perpanjangan === 'approved')
                                    <span class="badge badge-success" title="Perpanjangan Disetujui"><i class="fas fa-check"></i></span>
                                @endif
                            </div>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9">
                    <div class="empty-state">
                        <i class="fas fa-history"></i>
                        <h4>Belum Ada Peminjaman</h4>
                        <p>Kamu belum pernah meminjam buku. Mulai jelajahi koleksi buku!</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($peminjamans->hasPages())
    <div class="pagination-wrapper" style="margin-top: 20px;">
        {{ $peminjamans->links() }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
@if($overdue->count() > 0 || $dueToday->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($overdue->count() > 0)
    Swal.fire({
        icon: 'warning',
        title: 'Buku Terlambat!',
        html: 'Kamu punya <strong>{{ $overdue->count() }}</strong> buku yang terlambat.<br>Segera kembalikan ke perpustakaan!<br>Estimasi denda: <strong>Rp {{ number_format($totalEstimasiDenda ?? 0, 0, ",", ".") }}</strong>',
        confirmButtonColor: '#3b82f6'
    });
    @elseif($dueToday->count() > 0)
    Swal.fire({
        icon: 'info',
        title: 'Pengingat Pengembalian',
        text: 'Kamu punya {{ $dueToday->count() }} buku yang harus dikembalikan hari ini.',
        confirmButtonColor: '#3b82f6'
    });
    @endif

    @if($bukuHilang->count() > 0)
    Swal.fire({
        icon: 'error',
        title: 'Buku Hilang!',
        text: 'Kamu memiliki buku yang hilang dan harus membayar denda penggantian!',
        confirmButtonColor: '#ef4444'
    });
    @endif

    @if($bukuRusak->count() > 0)
    setTimeout(function() {
        Swal.fire({
            icon: 'warning',
            title: '⚠️ Buku Rusak!',
            html: 'Buku yang kamu kembalikan ditemukan mengalami <strong>kerusakan</strong>.<br><br>' +
                @foreach($bukuRusak as $pr)
                '📖 <strong>{{ addslashes($pr->buku->judul ?? "") }}</strong><br>' +
                '🔍 Kerusakan: <em>{{ addslashes($pr->kerusakan_jenis) }}</em><br>' +
                '💰 Denda: <strong>Rp {{ number_format($pr->denda_kerusakan, 0, ",", ".") }}</strong><br><br>' +
                @endforeach
                '<strong style="color: #dc2626;">Segera lakukan pelunasan denda ke perpustakaan.</strong>',
            confirmButtonColor: '#f59e0b',
            confirmButtonText: 'Saya Mengerti'
        });
    }, 500);
    @endif
});
</script>
@endif

<script>
function confirmReportLost(formId, judul) {
    Swal.fire({
        title: 'Lapor Buku Hilang?',
        html: `Apakah kamu yakin ingin melaporkan buku <strong>${judul}</strong> hilang?<br><br>Laporan akan diteruskan ke admin untuk segera ditindaklanjuti.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-exclamation-circle"></i> Ya, Lapor Hilang',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function openExtendModal(id, judul) {
    Swal.fire({
        title: 'Perpanjang Waktu',
        html: `
            <div style="text-align: left; margin-top: 10px;">
                <p style="margin-bottom: 15px; font-size: 0.95em; color: #4b5563;">Mengajukan perpanjangan waktu untuk buku: <br><strong>${judul}</strong></p>
                <label style="display:block; margin-bottom:8px; font-weight:bold; font-size: 0.9em;">Pilih Waktu Perpanjangan</label>
                <select id="extendDays" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1em; box-sizing: border-box;">
                    <option value="1">1 Hari</option>
                    <option value="3">3 Hari</option>
                    <option value="7">7 Hari (1 Minggu)</option>
                    <option value="14">14 Hari (2 Minggu)</option>
                </select>
            </div>
        `,
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-paper-plane"></i> Kirim Permintaan',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            return document.getElementById('extendDays').value;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/siswa/peminjaman/' + id + '/extend';
            form.style.display = 'none';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const daysInput = document.createElement('input');
            daysInput.type = 'hidden';
            daysInput.name = 'days';
            daysInput.value = result.value;
            
            form.appendChild(csrfToken);
            form.appendChild(daysInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>

@endpush
