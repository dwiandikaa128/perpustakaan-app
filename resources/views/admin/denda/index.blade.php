@extends('layouts.app')
@section('title', 'Riwayat Denda')
@section('page-title', 'Riwayat Denda')
@section('page-subtitle', 'Daftar peminjaman dengan denda keterlambatan')

@section('content')
{{-- Summary Cards --}}
<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr);">
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Total Denda</p>
            <h3>{{ $totalDenda }}</h3>
        </div>
        <div class="stat-icon-elegant danger"><i class="fas fa-file-invoice"></i></div>
    </div>
    <div class="stat-card stat-card-elegant">
        <div class="stat-info">
            <p>Jumlah Uang Denda</p>
            <h3>Rp {{ number_format($totalUangDenda, 0, ',', '.') }}</h3>
        </div>
        <div class="stat-icon-elegant purple"><i class="fas fa-wallet"></i></div>
    </div>
</div>

<div class="card">
    <div style="padding: 20px 20px 0;">
        <form action="{{ route('admin.denda.index') }}" method="GET" id="filterForm">
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 10px; margin-bottom: 12px;">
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
                    <i class="fas fa-list-ol" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 14px; pointer-events: none; z-index: 1;"></i>
                    <select name="per_page" onchange="document.getElementById('filterForm').submit()" style="width: 100%; padding: 12px 14px 12px 34px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; color: #374151; background: white; appearance: auto; cursor: pointer; outline: none; transition: border-color 0.2s;" onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='#e5e7eb'">
                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Baris</option>
                        <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 Baris</option>
                        <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 Baris</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
                    </select>
                </div>
            </div>

            <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center; padding-bottom: 16px; border-bottom: 1px solid #f3f4f6;">
                <div style="flex: 1; min-width: 220px; position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 16px;"></i>
                    <input type="text" name="search" placeholder="Cari siswa atau buku..." value="{{ $search }}" 
                           style="width: 100%; padding: 12px 16px 12px 42px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 15px; outline: none; transition: border-color 0.2s; background: #f9fafb;"
                           onfocus="this.style.borderColor='#3b82f6'; this.style.background='white'" 
                           onblur="this.style.borderColor='#e5e7eb'; this.style.background='#f9fafb'">
                </div>

                <div style="display: flex; gap: 8px; align-items: center; flex-shrink: 0;">
                    @if($search || $kelas || $jurusan)
                        <a href="{{ route('admin.denda.index') }}" style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 500; color: #6b7280; background: #f3f4f6; text-decoration: none; transition: all 0.2s; border: 1px solid #e5e7eb;" 
                           onmouseover="this.style.background='#e5e7eb'" onmouseout="this.style.background='#f3f4f6'">
                            <i class="fas fa-times" style="font-size: 11px;"></i> Reset
                        </a>
                    @endif

                    <a href="{{ route('admin.denda.exportPdf', ['kelas' => $kelas, 'jurusan' => $jurusan, 'search' => $search]) }}" 
                       onclick="showExportLoading('Export PDF')"
                       style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; color: white; background: linear-gradient(135deg, #ef4444, #dc2626); text-decoration: none; transition: all 0.2s; border: none; box-shadow: 0 2px 4px rgba(239,68,68,0.2);"
                       onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 8px rgba(239,68,68,0.3)'" 
                       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(239,68,68,0.2)'">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>

                    <a href="{{ route('admin.denda.exportExcel', ['kelas' => $kelas, 'jurusan' => $jurusan, 'search' => $search]) }}" 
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
                    <th>Nama Siswa</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Kembali</th>
                    <th>Denda</th>
                    <th>Status Denda</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dendas as $idx => $d)
                <tr>
                    <td><span class="row-num">{{ $idx + 1 + ($dendas->currentPage() - 1) * $dendas->perPage() }}</span></td>
                    <td>
                        <div class="cell-user">
                            <div class="cell-avatar-sm">{{ strtoupper(substr($d->siswa->nama ?? 'X', 0, 1)) }}</div>
                            <span class="fw-600">{{ $d->siswa->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td><span class="text-secondary">{{ $d->siswa->nis ?? '-' }}</span></td>
                    <td><span class="badge badge-primary">{{ $d->siswa->kelas ?? '-' }} {{ $d->siswa->jurusan ?? '-' }}</span></td>
                    <td>
                        {{ $d->buku->judul ?? '-' }}<br>
                        <small class="text-danger">
                            @if($d->status === 'hilang')
                                Buku Hilang
                            @elseif($d->denda_kerusakan > 0 && $d->denda > 0)
                                Terlambat & Kerusakan
                            @elseif($d->denda_kerusakan > 0)
                                Kerusakan Buku
                            @else
                                Terlambat
                            @endif
                        </small>
                        @if($d->kerusakan_jenis && $d->kerusakan_jenis !== 'Tidak Ada Kerusakan')
                            <br><small style="color: #b45309;"><i class="fas fa-exclamation-triangle"></i> {{ $d->kerusakan_jenis }}</small>
                        @endif
                    </td>
                    <td><span class="text-secondary">{{ $d->tanggal_kembali ? $d->tanggal_kembali->format('d M Y') : '-' }}</span></td>
                    <td>
                        @php $totalDendaItem = (float)$d->denda + (float)$d->denda_kerusakan; @endphp
                        <span class="denda-chip" style="font-weight:bold; color:#dc2626;">Rp {{ number_format($totalDendaItem, 0, ',', '.') }}</span>
                        @if($d->denda > 0 && $d->denda_kerusakan > 0)
                            <div style="font-size:10px; color:#6b7280; margin-top:2px;">
                                Telat: Rp {{ number_format($d->denda, 0, ',', '.') }}<br>
                                Rusak: Rp {{ number_format($d->denda_kerusakan, 0, ',', '.') }}
                            </div>
                        @endif
                    </td>
                    <td>
                        @if($d->status_denda === 'lunas')
                            <span class="badge badge-success"><i class="fas fa-check-circle"></i> Lunas</span><br>
                            <small class="text-muted">{{ $d->tanggal_bayar_denda ? \Carbon\Carbon::parse($d->tanggal_bayar_denda)->format('d/m/Y') : '' }}</small>
                        @else
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Belum Dibayar</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($d->status_denda !== 'lunas')
                        <form action="{{ route('admin.denda.confirmPayment', $d->id) }}" method="POST" class="d-inline-block form-konfirmasi-bayar">
                            @csrf
                            @method('PUT')
                            <button type="button" class="btn btn-sm btn-success btn-bayar" title="Konfirmasi Pembayaran Lunas" data-id="{{ $d->id }}" data-nama="{{ $d->siswa->nama }}">
                                <i class="fas fa-check"></i> Konfirmasi Bayar
                            </button>
                        </form>
                        @else
                        <div style="display: flex; gap: 4px; justify-content: center; align-items: center;">
                            <button type="button" class="btn btn-sm btn-secondary" disabled title="Sudah Lunas">
                                <i class="fas fa-check-double"></i> Selesai
                            </button>
                            @if($d->bukti_pembayaran)
                            <a href="{{ asset('uploads/' . $d->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info" style="background-color: #0ea5e9; color: white;" title="Lihat Bukti Pembayaran">
                                <i class="fas fa-image"></i> Bukti
                            </a>
                            @endif
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="9">
                    <div class="empty-state">
                        <i class="fas fa-money-bill-wave"></i>
                        <h4>Belum Ada Denda</h4>
                        <p>Tidak ada data denda keterlambatan/hilang.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($dendas->hasPages())
    <div class="pagination-wrapper mt-3">
        {{ $dendas->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnBayars = document.querySelectorAll('.btn-bayar');
        btnBayars.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const nama = this.getAttribute('data-nama');
                
                Swal.fire({
                    title: 'Konfirmasi Pembayaran',
                    html: `
                        <div style="margin-bottom: 12px;">Apakah Anda yakin siswa <strong>${nama}</strong> telah membayar lunas dendanya?</div>
                        <div style="text-align: left; background: #f8fafc; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
                            <label style="display: block; font-size: 0.85em; font-weight: 600; color: #475569; margin-bottom: 6px;">
                                <i class="fas fa-upload" style="color: #3b82f6;"></i> Upload Bukti Pembayaran <span style="color: #ef4444;">*</span>
                            </label>
                            <input type="file" id="buktiInput" accept="image/*,.pdf" style="width: 100%; font-size: 0.85em; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background: white;">
                            <div style="font-size: 0.75em; color: #64748b; margin-top: 4px;">Format: JPG, PNG, PDF (Maks 2MB)</div>
                        </div>
                        <small style="display: block; margin-top: 12px;">Struk E-Receipt PDF akan langsung dikirimkan lewat Telegram siswa bersangkutan.</small>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: '<i class="fas fa-check"></i> Ya, Bayar Lunas',
                    cancelButtonText: 'Batal',
                    preConfirm: () => {
                        const file = document.getElementById('buktiInput').files[0];
                        if (!file) {
                            Swal.showValidationMessage('Bukti pembayaran wajib dilampirkan!');
                            return false;
                        }
                        if (file.size > 2 * 1024 * 1024) {
                            Swal.showValidationMessage('Ukuran file maksimal 2MB!');
                            return false;
                        }
                        return file;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        const file = result.value;
                        form.setAttribute('enctype', 'multipart/form-data');
                        
                        // Buat input file yang disembunyikan untuk dikirim bersama form
                        const fileInput = document.createElement('input');
                        fileInput.type = 'file';
                        fileInput.name = 'bukti_pembayaran';
                        fileInput.style.display = 'none';
                        
                        // Manipulasi DataTransfer untuk memasukkan file yang dipilih dari SweetAlert ke input form
                        const dataTransfer = new DataTransfer();
                        dataTransfer.items.add(file);
                        fileInput.files = dataTransfer.files;
                        
                        form.appendChild(fileInput);
                        form.submit();
                    }
                });
            });
        });
    });
    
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

        setTimeout(() => {
            window.addEventListener('focus', function handler() {
                Swal.close();
                window.removeEventListener('focus', handler);
            }, { once: true });
            
            setTimeout(() => { Swal.close(); }, 10000); 
        }, 500);
    }
</script>
@endpush
