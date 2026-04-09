@extends('layouts.app')
@section('title', 'Buku Tamu')
@section('page-title', 'Buku Tamu')
@section('page-subtitle', 'Pencatatan kunjungan siswa ke perpustakaan')

@section('content')

{{-- Stats Cards --}}
<div class="stats-grid mt-3">
    <div class="stat-card-gradient blue-gradient stagger-1" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Hari Ini</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $hariIni }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-calendar-day"></i></div>
    </div>
    <div class="stat-card-gradient green-gradient stagger-2" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Minggu Ini</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $mingguIni }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-calendar-week"></i></div>
    </div>
    <div class="stat-card-gradient purple-gradient stagger-3" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Bulan Ini</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $bulanIni }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-calendar-alt"></i></div>
    </div>
    <div class="stat-card-gradient stagger-4" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white; background: linear-gradient(135deg, #10b981 0%, #047857 100%);">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Total Semua</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalSemua }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-users"></i></div>
    </div>
</div>

{{-- Form Input Kunjungan --}}
<div class="card mt-3">
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> Catat Kunjungan Baru</h3>
    </div>
    <div style="padding: 24px;">
        <form action="{{ route('admin.kunjungan.store') }}" method="POST">
            @csrf
            <div style="display: flex; gap: 16px; flex-wrap: wrap; align-items: flex-end;">
                <div class="form-group" style="flex: 1; min-width: 220px; margin-bottom: 0;">
                    <label style="font-weight: 500; font-size: 14px; margin-bottom: 8px; display: block; color: #4b5563;">
                        NIS Siswa <span style="color: #ef4444;">*</span>
                    </label>
                    <div style="position: relative;">
                        <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af;">
                            <i class="fas fa-id-badge"></i>
                        </div>
                        <input type="text" name="nis" placeholder="Ketik NIS siswa..." required value="{{ old('nis') }}" 
                               style="width: 100%; padding: 12px 15px 12px 40px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; outline: none; transition: all 0.2s;"
                               onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'"
                               onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none'">
                    </div>
                </div>
                
                <div class="form-group" style="flex: 2; min-width: 300px; margin-bottom: 0;">
                    <label style="font-weight: 500; font-size: 14px; margin-bottom: 8px; display: block; color: #4b5563;">
                        Tujuan Kunjungan
                    </label>
                    <div style="position: relative;">
                        <div style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #9ca3af;">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <input type="text" name="tujuan" placeholder="Contoh: Membaca buku, Belajar kelompok, Meminjam buku..." value="{{ old('tujuan') }}" 
                               style="width: 100%; padding: 12px 15px 12px 40px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; outline: none; transition: all 0.2s;"
                               onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59, 130, 246, 0.1)'"
                               onblur="this.style.borderColor='#d1d5db'; this.style.boxShadow='none'">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary" 
                        style="height: 48px; padding: 0 24px; border-radius: 8px; font-weight: 600; font-size: 15px; display: flex; align-items: center; gap: 8px; margin-bottom: 0; box-shadow: 0 2px 4px rgba(59, 130, 246, 0.2); transition: all 0.2s;"
                        onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 4px 6px rgba(59, 130, 246, 0.3)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 4px rgba(59, 130, 246, 0.2)'">
                    <i class="fas fa-paper-plane"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Filter & Tabel --}}
<div class="card mt-2">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> Daftar Kunjungan</h3>
    </div>
    <div style="padding: 15px; display: flex; gap: 12px; flex-wrap: wrap;">
        <form method="GET" style="display: flex; gap: 10px; flex-wrap: wrap; width: 100%;">
            <input type="date" name="tanggal" value="{{ $tanggal }}" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px;">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama/NIS..." style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 8px; flex: 1; min-width: 200px;">
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
            <a href="{{ route('admin.kunjungan.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-sync-alt"></i> Reset</a>
        </form>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Tujuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kunjungans as $idx => $k)
                <tr>
                    <td>{{ $kunjungans->firstItem() + $idx }}</td>
                    <td>{{ $k->created_at->setTimezone('Asia/Makassar')->format('H:i') }}</td>
                    <td>{{ $k->siswa->nis ?? '-' }}</td>
                    <td>{{ $k->siswa->nama ?? '-' }}</td>
                    <td>{{ $k->siswa->kelas ?? '-' }}</td>
                    <td>{{ $k->siswa->jurusan ?? '-' }}</td>
                    <td>{{ $k->tujuan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada kunjungan pada tanggal ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($kunjungans->hasPages())
    <div style="padding: 15px; display: flex; justify-content: center;">
        {{ $kunjungans->links() }}
    </div>
    @endif
</div>

@endsection
