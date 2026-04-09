@extends('layouts.app')
@section('title', 'Peminjaman')
@section('page-title', 'Peminjaman')
@section('page-subtitle', 'Kelola peminjaman dan pengembalian buku')

@section('content')
{{-- Summary Cards --}}
<div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Total Peminjaman</p>
            <h3>{{ $totalPeminjaman }}</h3>
        </div>
        <div class="stat-icon-elegant blue"><i class="fas fa-book-reader"></i></div>
    </div>
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Menunggu Persetujuan</p>
            <h3>{{ $totalPending }}</h3>
        </div>
        <div class="stat-icon-elegant" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white;"><i class="fas fa-hourglass-half"></i></div>
    </div>
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Sedang Dipinjam</p>
            <h3>{{ $totalDipinjam }}</h3>
        </div>
        <div class="stat-icon-elegant warning"><i class="fas fa-clock"></i></div>
    </div>
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Dikembalikan</p>
            <h3>{{ $totalDikembalikan }}</h3>
        </div>
        <div class="stat-icon-elegant success"><i class="fas fa-check-circle"></i></div>
    </div>
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Total Denda</p>
            <h3>Rp {{ number_format($totalDenda, 0, ',', '.') }}</h3>
        </div>
        <div class="stat-icon-elegant danger"><i class="fas fa-coins"></i></div>
    </div>
</div>

<div class="card">
    {{-- Filter Bar --}}
    <div style="padding: 20px 20px 0;">
        <form action="{{ route('admin.peminjaman.index') }}" method="GET" id="filterForm">
            {{-- Row 1: Filters --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 10px; margin-bottom: 12px;">
                <div style="position: relative;">
                    <i class="fas fa-filter" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; z-index: 1;"></i>
                    <select name="status" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 12px 14px 12px 34px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; color: #374151; background: white; appearance: auto; cursor: pointer; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="semua" {{ $status == 'semua' || !$status ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="dipinjam" {{ $status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ $status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        <option value="ditolak" {{ $status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="hilang_pending" {{ $status == 'hilang_pending' ? 'selected' : '' }}>Verifikasi Hilang</option>
                        <option value="hilang" {{ $status == 'hilang' ? 'selected' : '' }}>Buku Hilang</option>
                    </select>
                </div>
                <div style="position: relative;">
                    <i class="fas fa-chalkboard" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; z-index: 1;"></i>
                    <select name="kelas" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 12px 14px 12px 34px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; color: #374151; background: white; appearance: auto; cursor: pointer; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="position: relative;">
                    <i class="fas fa-graduation-cap" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; z-index: 1;"></i>
                    <select name="jurusan" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 12px 14px 12px 34px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; color: #374151; background: white; appearance: auto; cursor: pointer; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusanList as $j)
                            <option value="{{ $j }}" {{ $jurusan == $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="position: relative;">
                    <i class="fas fa-calendar-check" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; z-index: 1;"></i>
                    <select name="tenggat" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 12px 14px 12px 34px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; color: #374151; background: white; appearance: auto; cursor: pointer; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="" {{ !$tenggat ? 'selected' : '' }}>Semua Tenggat</option>
                        <option value="hari_ini" {{ $tenggat == 'hari_ini' ? 'selected' : '' }}>Tenggat Hari Ini</option>
                        <option value="minggu_ini" {{ $tenggat == 'minggu_ini' ? 'selected' : '' }}>Tenggat Minggu Ini</option>
                        <option value="terlambat" {{ $tenggat == 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    </select>
                </div>
                <div style="position: relative;">
                    <i class="fas fa-list-ol" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; z-index: 1;"></i>
                    <select name="per_page" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 12px 14px 12px 34px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; color: #374151; background: white; appearance: auto; cursor: pointer; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="10" {{ request('per_page') == 10 || !request('per_page') ? 'selected' : '' }}>10 Baris</option>
                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 Baris</option>
                        <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 Baris</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
                    </select>
                </div>
            </div>

            {{-- Row 2: Search + Actions --}}
            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding-bottom: 16px; border-bottom: 1px solid #f3f4f6;">
                <div style="flex: 1; min-width: 220px; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 16px;"></i>
                    <input type="text" name="search" placeholder="Cari siswa, buku, atau tanggal..." value="{{ $search }}" 
                           style="width: 100%; padding: 12px 16px 12px 42px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; outline: none; transition: border-color 0.2s; background: #f9fafb;"
                           onfocus="this.style.borderColor='#3b82f6'; this.style.background='white'" 
                           onblur="this.style.borderColor='#e5e7eb'; this.style.background='#f9fafb'">
                </div>

                <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                    @if($search || $kelas || $jurusan || $tenggat || ($status && $status !== 'semua'))
                        <a href="{{ route('admin.peminjaman.index') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; color: #6b7280; background: #f3f4f6; text-decoration: none; transition: all 0.2s; border: 1px solid #e5e7eb;" 
                           onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                            <i class="fas fa-times" style="font-size: 11px;"></i> Reset
                        </a>
                    @endif

                    <a href="{{ route('admin.peminjaman.exportPdf', ['status' => $status, 'kelas' => $kelas, 'jurusan' => $jurusan, 'tenggat' => $tenggat]) }}" 
                       onclick="showExportLoading('Export PDF')"
                       style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; color: white; background: linear-gradient(135deg, #ef4444, #dc2626); text-decoration: none; transition: all 0.2s; border: none; box-shadow: 0 2px 4px rgba(239,68,68,0.2);"
                       onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 8px rgba(239,68,68,0.3)'" 
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(239,68,68,0.2)'">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>

                    <a href="{{ route('admin.peminjaman.exportExcel', ['status' => $status, 'kelas' => $kelas, 'jurusan' => $jurusan]) }}" 
                       onclick="showExportLoading('Export Excel')"
                       style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; color: white; background: linear-gradient(135deg, #10b981, #059669); text-decoration: none; transition: all 0.2s; border: none; box-shadow: 0 2px 4px rgba(16,185,129,0.2);"
                       onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 8px rgba(16,185,129,0.3)'" 
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(16,185,129,0.2)'">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="data-table data-table-elegant">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tenggat</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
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
                <tr class="{{ $isOverdue ? 'row-danger' : ($isDueToday ? 'row-warning' : ($isPending ? 'row-pending' : '')) }}">
                    <td><span class="row-num">{{ $idx + 1 + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}</span></td>
                    <td>
                        <div class="cell-user">
                            <div class="cell-avatar-sm">{{ strtoupper(substr($p->siswa->nama ?? 'X', 0, 1)) }}</div>
                            <span class="fw-600">{{ $p->siswa->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td>{{ $p->buku->judul ?? '-' }}</td>
                    <td><span class="text-secondary">{{ $p->tanggal_pinjam ? $p->tanggal_pinjam->format('d M Y') : '-' }}</span></td>
                    <td><span class="text-secondary">{{ $p->tanggal_batas_kembali ? $p->tanggal_batas_kembali->format('d M Y') : '-' }}</span></td>
                    <td><span class="text-secondary">{{ $p->tanggal_kembali ? $p->tanggal_kembali->format('d M Y') : '-' }}</span></td>
                    <td>
                        @if($isPending)
                            <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white;"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                        @elseif($isDitolak)
                            <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                        @elseif($p->status === 'dipinjam')
                            @if($isOverdue)
                                <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Terlambat {{ intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) }} hari</span>
                            @elseif($isDueToday)
                                <span class="badge badge-warning"><i class="fas fa-bell"></i> Tenggat Hari Ini</span>
                            @else
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> Dipinjam</span>
                            @endif
                            @if($p->status_perpanjangan === 'pending')
                                <div style="margin-top:4px"><span class="badge badge-info"><i class="fas fa-calendar-plus"></i> Minta Perpanjang {{ $p->req_perpanjangan_hari }} Hari</span></div>
                            @endif
                        @elseif($p->status === 'hilang_pending')
                            <span class="badge" style="background:#f59e0b; color:white;"><i class="fas fa-question-circle"></i> Verifikasi Hilang</span>
                        @elseif($p->status === 'hilang')
                            <span class="badge badge-danger"><i class="fas fa-times"></i> Hilang (Denda)</span>
                        @else
                            <span class="badge badge-success"><i class="fas fa-check"></i> Dikembalikan</span>
                            @if($wasLate)
                                <span class="badge badge-danger" style="margin-left:4px; font-size:12px"><i class="fas fa-exclamation-circle"></i></span>
                            @endif
                            @if($p->kerusakan_jenis && $p->kerusakan_jenis !== 'Tidak Ada Kerusakan')
                                <div style="margin-top:4px"><span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Rusak: {{ $p->kerusakan_jenis }}</span></div>
                                @if($p->kerusakan_foto)
                                    <div style="margin-top:4px">
                                        <a href="{{ asset('uploads/' . $p->kerusakan_foto) }}" target="_blank" style="display:inline-block; border-radius:4px; overflow:hidden; border:1px solid #e5e7eb;">
                                            <img src="{{ asset('uploads/' . $p->kerusakan_foto) }}" alt="Foto Kerusakan" style="width: 40px; height: 40px; object-fit: cover; display: block;">
                                        </a>
                                    </div>
                                @endif
                            @endif
                        @endif
                    </td>
                    <td>
                        @php $totalDendaRow = (float)$p->denda + (float)$p->denda_kerusakan; @endphp
                        @if($totalDendaRow > 0)
                            <span class="denda-chip">Rp {{ number_format($totalDendaRow, 0, ',', '.') }}</span>
                            @if($p->denda > 0 && $p->denda_kerusakan > 0)
                                <div style="font-size:11px; color:#6b7280; margin-top:2px">
                                    Telat: Rp {{ number_format($p->denda, 0, ',', '.') }}<br>
                                    Rusak: Rp {{ number_format($p->denda_kerusakan, 0, ',', '.') }}
                                </div>
                            @endif
                        @elseif($isOverdue)
                            <span class="denda-chip denda-chip-estimate">~Rp {{ number_format(intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) * $dendaPerHari, 0, ',', '.') }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($isPending)
                            <div style="display: flex; gap: 6px;">
                                <form id="approveForm{{ $p->id }}" action="{{ route('admin.peminjaman.approve', $p) }}" method="POST" style="display:inline">@csrf</form>
                                <button class="btn btn-sm btn-success" onclick="confirmApprove('approveForm{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                                <form id="rejectForm{{ $p->id }}" action="{{ route('admin.peminjaman.reject', $p) }}" method="POST" style="display:inline">@csrf</form>
                                <button class="btn btn-sm btn-danger" onclick="confirmReject('rejectForm{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </div>
                            </div>
                        @elseif($p->status === 'dipinjam')
                            @if($p->status_perpanjangan === 'pending')
                                <div style="display: flex; gap: 6px; margin-bottom: 6px;">
                                    <form id="approveExtForm{{ $p->id }}" action="{{ route('admin.peminjaman.approveExtension', $p) }}" method="POST" style="display:inline">@csrf</form>
                                    <button class="btn btn-sm btn-info" style="background-color: #0ea5e9; color: white;" title="Setujui Perpanjangan" onclick="confirmApproveExtension('approveExtForm{{ $p->id }}', '{{ $p->req_perpanjangan_hari }}', '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')"><i class="fas fa-check"></i></button>
                                    
                                    <form id="rejectExtForm{{ $p->id }}" action="{{ route('admin.peminjaman.rejectExtension', $p) }}" method="POST" style="display:inline">@csrf</form>
                                    <button class="btn btn-sm btn-danger" style="background-color: #ef4444; color: white;" title="Tolak Perpanjangan" onclick="confirmRejectExtension('rejectExtForm{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')"><i class="fas fa-times"></i></button>
                                </div>
                            @endif
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                                <form id="returnForm{{ $p->id }}" action="{{ route('admin.peminjaman.return', $p) }}" method="POST" style="display:inline">@csrf</form>
                                <button class="btn btn-sm btn-success" onclick="confirmReturn('returnForm{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}')">
                                    <i class="fas fa-undo"></i> Kembalikan
                                </button>
                                @if($isOverdue || $isDueToday)
                                    <form id="overdueNotifForm{{ $p->id }}" action="{{ route('admin.peminjaman.sendOverdueNotification', $p) }}" method="POST" style="display:inline">@csrf</form>
                                    <button class="btn btn-sm" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border: none; margin-left: 0;" title="Kirim Notifikasi Keterlambatan" onclick="confirmOverdueNotif('overdueNotifForm{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}', {{ intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) }}, {{ intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) * $dendaPerHari }})">
                                        <i class="fas fa-bell"></i> Ingatkan
                                    </button>
                                @endif
                            </div>
                        @elseif($p->status === 'hilang_pending')
                            <div style="display: flex; gap: 6px;">
                                <form id="foundForm{{ $p->id }}" action="{{ route('admin.peminjaman.resolveLostVerify', $p) }}" method="POST" style="display:inline">@csrf</form>
                                <button type="button" class="btn btn-sm btn-success" title="Ditemukan" onclick="confirmFound('foundForm{{ $p->id }}', '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')"><i class="fas fa-check"></i></button>
                                <button type="button" class="btn btn-sm btn-danger" title="Denda Hilang" onclick="openLostFineModal({{ $p->id }}, '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')"><i class="fas fa-gavel"></i> Denda</button>
                            </div>
                        @elseif($p->status === 'dikembalikan')
                            @if(!$p->kerusakan_jenis)
                                <form id="noDamageForm{{ $p->id }}" action="{{ route('admin.peminjaman.markNoDamage', $p) }}" method="POST" style="display:inline">@csrf</form>
                                <button type="button" class="btn btn-sm btn-warning" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white; border: none;" onclick="openDamageInspectionModal({{ $p->id }}, '{{ addslashes($p->buku->judul ?? '') }}', '{{ addslashes($p->siswa->nama ?? '') }}')">
                                    <i class="fas fa-search"></i> Cek Kerusakan
                                </button>
                            @elseif($p->kerusakan_jenis === 'Tidak Ada Kerusakan')
                                <span class="badge badge-success" style="font-size: 11px;"><i class="fas fa-check-circle"></i> Tidak Ada Kerusakan</span>
                            @else
                                <span class="badge badge-success" style="font-size: 11px;"><i class="fas fa-check-circle"></i> Sudah Dicek</span>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9">
                    <div class="empty-state">
                        <i class="fas fa-exchange-alt"></i>
                        <h4>Belum Ada Peminjaman</h4>
                        <p>Data peminjaman akan muncul di sini.</p>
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
<script>
function confirmApprove(formId, judul, nama) {
    Swal.fire({
        title: 'Setujui Peminjaman?',
        html: 'Setujui peminjaman buku <strong>' + judul + '</strong> oleh <strong>' + nama + '</strong>?<br><br>Stok buku akan dikurangi dan notifikasi akan dikirim ke siswa.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function confirmReject(formId, judul, nama) {
    Swal.fire({
        title: 'Tolak Peminjaman?',
        html: 'Tolak peminjaman buku <strong>' + judul + '</strong> oleh <strong>' + nama + '</strong>?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-times"></i> Ya, Tolak',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function confirmApproveExtension(formId, days, judul, nama) {
    Swal.fire({
        title: 'Setujui Perpanjangan?',
        html: `Setujui perpanjangan waktu <strong>${days} Hari</strong> untuk buku <strong>${judul}</strong> yang dipinjam oleh <strong>${nama}</strong>?`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-check"></i> Ya, Setujui',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function confirmRejectExtension(formId, judul, nama) {
    Swal.fire({
        title: 'Tolak Perpanjangan?',
        html: `Tolak permintaan perpanjangan buku <strong>${judul}</strong> oleh <strong>${nama}</strong>?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-times"></i> Ya, Tolak',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function confirmFound(formId, judul, nama) {
    Swal.fire({
        title: 'Buku Ditemukan?',
        html: `Konfirmasi bahwa buku <strong>${judul}</strong> yang dipinjam oleh <strong>${nama}</strong> telah ditemukan dan tidak jadi hilang?`,
        icon: 'success',
        showCancelButton: true,
        confirmButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-check"></i> Ya, Ditemukan',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function openLostFineModal(id, judul, nama) {
    Swal.fire({
        title: 'Tetapkan Denda Hilang',
        html: `
            <div style="text-align: left; margin-top: 10px;">
                <p style="margin-bottom: 5px; font-size: 0.95em;">Buku: <strong>${judul}</strong></p>
                <p style="margin-bottom: 15px; font-size: 0.95em;">Siswa: <strong>${nama}</strong></p>
                <label style="display:block; margin-bottom:8px; font-weight:bold; font-size:0.9em;">Nominal Denda Penggantian (Rp)</label>
                <input type="number" id="dendaHilang" class="swal2-input" min="0" placeholder="Contoh: 50000" style="width: 100%; box-sizing: border-box; max-width: 100%; margin: 0;">
            </div>
        `,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Tetapkan Denda',
        cancelButtonText: 'Batal',
        preConfirm: () => {
            const denda = document.getElementById('dendaHilang').value;
            if (!denda || denda < 0) {
                Swal.showValidationMessage('Harap masukkan nominal denda yang valid');
            }
            return denda;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/peminjaman/' + id + '/resolve-lost-fine';
            form.style.display = 'none';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const dendaInput = document.createElement('input');
            dendaInput.type = 'hidden';
            dendaInput.name = 'denda_hilang';
            dendaInput.value = result.value;
            
            form.appendChild(csrfToken);
            form.appendChild(dendaInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function openDamageInspectionModal(id, judul, nama) {
    // Step 1: Ask if there's damage or not
    Swal.fire({
        title: '',
        html: `
            <div style="text-align: center; margin-bottom: 18px;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, #f59e0b, #f97316); margin-bottom: 10px;">
                    <i class="fas fa-search" style="font-size: 22px; color: white;"></i>
                </div>
                <h3 style="margin: 0; font-size: 1.2em; font-weight: 700; color: #1f2937;">Inspeksi Kerusakan Buku</h3>
                <p style="margin: 4px 0 0; font-size: 0.85em; color: #6b7280;">Periksa kondisi buku yang dikembalikan</p>
            </div>

            <div style="background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border: 1px solid #bae6fd; border-radius: 10px; padding: 14px 16px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                    <i class="fas fa-book" style="color: #0284c7; font-size: 13px; width: 16px; text-align: center;"></i>
                    <span style="font-size: 0.85em; color: #64748b;">Buku</span>
                </div>
                <p style="margin: 0 0 8px 24px; font-weight: 600; color: #0c4a6e; font-size: 0.95em;">${judul}</p>
                <div style="display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-user-graduate" style="color: #0284c7; font-size: 13px; width: 16px; text-align: center;"></i>
                    <span style="font-size: 0.85em; color: #64748b;">Siswa</span>
                </div>
                <p style="margin: 0 0 0 24px; font-weight: 600; color: #0c4a6e; font-size: 0.95em;">${nama}</p>
            </div>

            <p style="font-size: 0.95em; color: #374151; font-weight: 600; margin-bottom: 14px;">Apakah ditemukan kerusakan pada buku?</p>
        `,
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonColor: '#ef4444',
        denyButtonColor: '#10b981',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-exclamation-triangle"></i> Ya, Ada Kerusakan',
        denyButtonText: '<i class="fas fa-check-circle"></i> Tidak Ada Kerusakan',
        cancelButtonText: 'Batal',
        width: '480px',
    }).then((result) => {
        if (result.isConfirmed) {
            // Step 2: Show damage form
            openDamageFormModal(id, judul, nama);
        } else if (result.isDenied) {
            // Confirm no damage
            Swal.fire({
                title: 'Konfirmasi',
                html: `Anda yakin buku <strong>${judul}</strong> tidak ada kerusakan?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: '<i class="fas fa-check"></i> Ya, Tidak Ada Kerusakan',
                cancelButtonText: 'Batal'
            }).then((confirmResult) => {
                if (confirmResult.isConfirmed) {
                    document.getElementById('noDamageForm' + id).submit();
                }
            });
        }
    });
}

function openDamageFormModal(id, judul, nama) {
    Swal.fire({
        title: '',
        html: `
            <div style="text-align: left;">
                <div style="text-align: center; margin-bottom: 18px;">
                    <div style="display: inline-flex; align-items: center; justify-content: center; width: 56px; height: 56px; border-radius: 50%; background: linear-gradient(135deg, #ef4444, #dc2626); margin-bottom: 10px;">
                        <i class="fas fa-exclamation-triangle" style="font-size: 22px; color: white;"></i>
                    </div>
                    <h3 style="margin: 0; font-size: 1.2em; font-weight: 700; color: #1f2937;">Catat Kerusakan Buku</h3>
                    <p style="margin: 4px 0 0; font-size: 0.85em; color: #6b7280;">Isi detail kerusakan dan tetapkan denda</p>
                </div>

                <div style="background: linear-gradient(135deg, #f0f9ff, #e0f2fe); border: 1px solid #bae6fd; border-radius: 10px; padding: 14px 16px; margin-bottom: 20px;">
                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 6px;">
                        <i class="fas fa-book" style="color: #0284c7; font-size: 13px; width: 16px; text-align: center;"></i>
                        <span style="font-size: 0.85em; color: #64748b;">Buku</span>
                    </div>
                    <p style="margin: 0 0 8px 24px; font-weight: 600; color: #0c4a6e; font-size: 0.95em;">${judul}</p>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-user-graduate" style="color: #0284c7; font-size: 13px; width: 16px; text-align: center;"></i>
                        <span style="font-size: 0.85em; color: #64748b;">Siswa</span>
                    </div>
                    <p style="margin: 0 0 0 24px; font-weight: 600; color: #0c4a6e; font-size: 0.95em;">${nama}</p>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px; font-weight: 600; font-size: 0.88em; color: #374151;">
                        <i class="fas fa-list-ul" style="color: #f59e0b; font-size: 12px;"></i>
                        Jenis Kerusakan <span style="color: #ef4444; font-size: 11px;">*</span>
                    </label>
                    <select id="kerusakanJenis" style="width: 100%; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.9em; color: #374151; background: white; transition: border-color 0.2s; outline: none; cursor: pointer; appearance: auto;" onfocus="this.style.borderColor='#f59e0b'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="">-- Pilih Jenis Kerusakan --</option>
                        <option value="Halaman Sobek">📄 Halaman Sobek</option>
                        <option value="Sampul Rusak">📕 Sampul Rusak</option>
                        <option value="Coretan/Tulisan">✏️ Coretan/Tulisan</option>
                        <option value="Basah/Kotor">💧 Basah/Kotor</option>
                        <option value="Halaman Hilang">📃 Halaman Hilang</option>
                        <option value="Punggung Buku Lepas">📖 Punggung Buku Lepas</option>
                        <option value="Lainnya">🔧 Lainnya</option>
                    </select>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px; font-weight: 600; font-size: 0.88em; color: #374151;">
                        <i class="fas fa-align-left" style="color: #6366f1; font-size: 12px;"></i>
                        Deskripsi Kerusakan <span style="color: #9ca3af; font-size: 11px; font-weight: 400;">(opsional)</span>
                    </label>
                    <textarea id="kerusakanDeskripsi" placeholder="Jelaskan detail kerusakan buku..." style="width: 100%; min-height: 80px; padding: 10px 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.9em; color: #374151; resize: vertical; outline: none; transition: border-color 0.2s; font-family: inherit; box-sizing: border-box;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e5e7eb'"></textarea>
                </div>

                <div style="margin-bottom: 6px;">
                    <label style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px; font-weight: 600; font-size: 0.88em; color: #374151;">
                        <i class="fas fa-coins" style="color: #ef4444; font-size: 12px;"></i>
                        Nominal Denda Kerusakan <span style="color: #ef4444; font-size: 11px;">*</span>
                    </label>
                    <div style="position: relative;">
                        <span style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); font-size: 0.88em; font-weight: 600; color: #6b7280;">Rp</span>
                        <input type="number" id="dendaKerusakan" min="0" placeholder="25000" style="width: 100%; padding: 10px 12px 10px 36px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 0.9em; color: #374151; outline: none; transition: border-color 0.2s; box-sizing: border-box;" onfocus="this.style.borderColor='#ef4444'" onblur="this.style.borderColor='#e5e7eb'">
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <label style="display: flex; align-items: center; gap: 6px; margin-bottom: 8px; font-weight: 600; font-size: 0.88em; color: #374151;">
                        <i class="fas fa-camera" style="color: #10b981; font-size: 12px;"></i>
                        Foto Bukti Kerusakan <span style="color: #9ca3af; font-size: 11px; font-weight: 400;">(opsional)</span>
                    </label>
                    <input type="file" id="kerusakanFoto" accept="image/*" style="width: 100%; padding: 8px; border: 2px dashed #e5e7eb; border-radius: 8px; font-size: 0.85em; color: #6b7280; background: #f9fafb; cursor: pointer;">
                    <p style="margin: 4px 0 0; font-size: 10px; color: #9ca3af;">Maksimal 2MB (JPG, PNG). Foto akan dikirim ke siswa.</p>
                </div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-paper-plane"></i> Simpan & Kirim Denda',
        cancelButtonText: 'Batal',
        width: '480px',
        customClass: {
            popup: 'swal2-popup-custom',
            confirmButton: 'swal2-confirm-custom',
        },
        showClass: { popup: 'swal2-show' },
        hideClass: { popup: 'swal2-hide' },
        preConfirm: () => {
            const jenis = document.getElementById('kerusakanJenis').value;
            const deskripsi = document.getElementById('kerusakanDeskripsi').value;
            const denda = document.getElementById('dendaKerusakan').value;
            const fotoInput = document.getElementById('kerusakanFoto');
            const foto = fotoInput.files.length > 0 ? fotoInput.files[0] : null;
            
            if (!jenis) {
                Swal.showValidationMessage('<i class="fas fa-info-circle"></i> Harap pilih jenis kerusakan');
                return false;
            }
            if (!denda || denda < 0) {
                Swal.showValidationMessage('<i class="fas fa-info-circle"></i> Harap masukkan nominal denda yang valid');
                return false;
            }
            if (foto && foto.size > 2 * 1024 * 1024) {
                Swal.showValidationMessage('<i class="fas fa-info-circle"></i> Ukuran foto tidak boleh lebih dari 2MB');
                return false;
            }
            return { jenis, deskripsi, denda, foto };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/admin/peminjaman/' + id + '/inspect-damage';
            form.enctype = 'multipart/form-data'; // Set enctype for file upload
            form.style.display = 'none';
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const jenisInput = document.createElement('input');
            jenisInput.type = 'hidden';
            jenisInput.name = 'kerusakan_jenis';
            jenisInput.value = result.value.jenis;
            
            const deskripsiInput = document.createElement('input');
            deskripsiInput.type = 'hidden';
            deskripsiInput.name = 'kerusakan_deskripsi';
            deskripsiInput.value = result.value.deskripsi;
            
            const dendaInput = document.createElement('input');
            dendaInput.type = 'hidden';
            dendaInput.name = 'denda_kerusakan';
            dendaInput.value = result.value.denda;
            
            form.appendChild(csrfToken);
            form.appendChild(jenisInput);
            form.appendChild(deskripsiInput);
            form.appendChild(dendaInput);
            
            // Append file input if exists
            if (result.value.foto) {
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(result.value.foto);
                
                const fotoInputNode = document.createElement('input');
                fotoInputNode.type = 'file';
                fotoInputNode.name = 'kerusakan_foto';
                fotoInputNode.files = dataTransfer.files;
                form.appendChild(fotoInputNode);
            }
            
            document.body.appendChild(form);
            form.submit();
        }
    });
}

function confirmOverdueNotif(formId, judul, nama, hariTerlambat, estimasiDenda) {
    const dendaFormatted = 'Rp ' + estimasiDenda.toLocaleString('id-ID');
    Swal.fire({
        title: 'Kirim Notifikasi Keterlambatan?',
        html: `Kirim pengingat via Telegram ke <strong>${nama}</strong> untuk buku <strong>${judul}</strong>?<br><br>` +
              `<div style="text-align:left; background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:12px; font-size:0.9em;">` +
              `<div style="margin-bottom:4px;">⏰ Terlambat: <strong>${hariTerlambat} hari</strong></div>` +
              `<div>💰 Estimasi Denda: <strong style="color:#dc2626;">${dendaFormatted}</strong></div></div>`,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#8b5cf6',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-bell"></i> Ya, Kirim Notifikasi',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function showExportLoading(type) {
    let title = type === 'Export PDF' ? 'Mengekspor PDF...' : 'Mengekspor Excel...';
    let text = 'Mohon tunggu sebentar, dokumen sedang disiapkan.';
    
    Swal.fire({
        title: title,
        text: text,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Close the loading alert after a short delay or when the window regains focus (file downloaded)
    setTimeout(() => {
        window.addEventListener('focus', function handler() {
            Swal.close();
            window.removeEventListener('focus', handler);
        }, { once: true });
        
        // Fallback timeout in case focus event doesn't trigger
        setTimeout(() => { Swal.close(); }, 10000); 
    }, 500);
}
</script>
@endpush
