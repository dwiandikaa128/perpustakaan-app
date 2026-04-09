@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data perpustakaan')

@section('content')
{{-- Stats Cards --}}
<div class="stats-grid mt-3">
    <div class="stat-card-gradient blue-gradient stagger-1" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Total Buku</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalBuku }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-book"></i></div>
    </div>

    <div class="stat-card-gradient green-gradient stagger-2" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Total Siswa</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalSiswa }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-users"></i></div>
    </div>

    <div class="stat-card-gradient yellow-gradient stagger-3" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Menunggu Persetujuan</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalPending }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-hourglass-half"></i></div>
    </div>

    <div class="stat-card-gradient purple-gradient stagger-4" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Peminjaman Aktif</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $peminjamanAktif }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-clock"></i></div>
    </div>

    <div class="stat-card-gradient red-gradient stagger-5" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Total Kembali</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalKembali }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-chart-line"></i></div>
    </div>

    <div class="stat-card-gradient stagger-6" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white; background: linear-gradient(135deg, #10b981 0%, #047857 100%);">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Total Denda</p>
            <h3 style="margin: 5px 0 0; font-size: 32px; font-weight: 800; line-height: 1;">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-money-bill-wave"></i></div>
    </div>
</div>

{{-- Chart.js Analitik --}}
<div class="two-col-grid mt-3">
    <div class="card" style="padding: 16px;">
        <div class="card-header" style="margin-bottom: 10px;">
            <h3 style="font-size: 16px;"><i class="fas fa-chart-line"></i> Tren Peminjaman (6 Bulan)</h3>
        </div>
        <div style="position: relative; height: 320px; width: 100%;">
            <canvas id="chartPeminjaman"></canvas>
        </div>
    </div>
    <div class="card" style="padding: 16px;">
        <div class="card-header" style="margin-bottom: 10px;">
            <h3 style="font-size: 16px;"><i class="fas fa-chart-pie"></i> Distribusi Buku per Kategori</h3>
        </div>
        <div style="position: relative; height: 320px; width: 100%; display: flex; justify-content: center;">
            <canvas id="chartKategori" style="max-width: 280px;"></canvas>
        </div>
    </div>
</div>

<div class="card mt-2" style="padding: 16px;">
    <div class="card-header" style="margin-bottom: 10px;">
        <h3 style="font-size: 16px;"><i class="fas fa-chart-bar"></i> Pemasukan Denda per Bulan</h3>
    </div>
    <div style="position: relative; height: 250px; width: 100%;">
        <canvas id="chartDenda"></canvas>
    </div>
</div>

<div class="two-col-grid">

    {{-- Informasi & Aturan --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-info-circle"></i> Panduan Peminjaman</h3>
            <button class="btn btn-sm btn-primary" onclick="openModal('editPanduanModal')"><i class="fas fa-edit"></i> Edit</button>
        </div>
        @php
            $panduanList = $panduan ? json_decode($panduan->content, true) : [];
        @endphp
        @if(!empty($panduanList))
            <ul class="panduan-list">
                @foreach($panduanList as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">Belum ada panduan.</p>
        @endif
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-money-bill-wave"></i> Informasi Denda</h3>
            <button class="btn btn-sm btn-primary" onclick="openModal('editDendaModal')"><i class="fas fa-edit"></i> Edit</button>
        </div>
        @php
            $dendaInfo = $denda ? json_decode($denda->content, true) : [];
            $dendaPerHari = (float) ($dendaInfo['denda_per_hari'] ?? 0);
        @endphp
        <div class="info-box pink">
            <h4><i class="fas fa-clock"></i> Keterlambatan</h4>
            <p>{{ $dendaInfo['keterlambatan'] ?? 'Rp 20.000 per hari' }}</p>
        </div>
        <div class="info-box orange">
            <h4><i class="fas fa-exclamation-triangle"></i> Hilang / Rusak</h4>
            <p>{{ $dendaInfo['hilang'] ?? 'Sesuai harga buku' }}</p>
        </div>
    </div>
</div>

{{-- Aktivitas Terakhir --}}
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-history"></i> Aktivitas Terakhir</h3>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Buku</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aktivitasTerakhir as $a)
                <tr>
                    <td>{{ $a->siswa->nama ?? '-' }}</td>
                    <td>{{ $a->buku->judul ?? '-' }}</td>
                    <td>
                        @if($a->status === 'pending')
                            <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white;"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                        @elseif($a->status === 'ditolak')
                            <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                        @elseif($a->status === 'dipinjam')
                            <span class="badge badge-warning"><i class="fas fa-clock"></i> Dipinjam</span>
                        @else
                            <span class="badge badge-success"><i class="fas fa-check"></i> Dikembalikan</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center text-muted">Belum ada aktivitas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="two-col-grid">
    {{-- Buku per Kategori --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-layer-group"></i> Total Buku per Kategori</h3>
        </div>
        <div class="kategori-grid">
            @forelse($bukuPerKategori as $kat)
            <div class="kategori-card">
                <span>{{ $kat->nama_kategori }}</span>
                <span class="badge badge-purple">{{ $kat->buku_count }}</span>
            </div>
            @empty
            <p class="text-muted">Belum ada kategori.</p>
            @endforelse
        </div>
    </div>

    {{-- Buku Terpopuler --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-fire"></i> Buku Terpopuler</h3>
        </div>
        @forelse($bukuPopuler as $idx => $bp)
        <div class="popular-book-card mb-1">
            <div class="popular-book-icon">
                <i class="fas fa-book"></i>
            </div>
            <div class="popular-book-info">
                <h4>{{ $bp->judul }}
                    @if($idx === 0)
                        <span class="laris-badge">🏆 #1 Paling Laris</span>
                    @endif
                </h4>
                <p>{{ $bp->penulis }} &middot; Dipinjam {{ $bp->peminjaman_count }} kali</p>
            </div>
        </div>
        @empty
        <p class="text-muted">Belum ada data peminjaman.</p>
        @endforelse
    </div>
</div>

{{-- Stok Rendah --}}
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Stok Buku Rendah</h3>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead><tr><th>Judul Buku</th><th>Stok</th></tr></thead>
            <tbody>
                @forelse($stokRendah as $sr)
                <tr>
                    <td>{{ $sr->judul }}</td>
                    <td>
                        @if($sr->stok <= 1)
                            <span class="badge badge-danger">{{ $sr->stok }}</span>
                        @else
                            <span class="badge badge-warning">{{ $sr->stok }}</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="2" class="text-center text-muted">Semua stok buku aman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Edit Panduan Modal --}}
<div class="modal-overlay" id="editPanduanModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Panduan Peminjaman</h3>
            <button class="modal-close" onclick="closeModal('editPanduanModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.information.update') }}" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="key" value="panduan">
            <div class="modal-body">
                <div id="panduanContainer">
                    @if(!empty($panduanList))
                        @foreach($panduanList as $idx => $item)
                        <div class="form-group d-flex align-center gap-1">
                            <input type="text" class="panduan-input" value="{{ $item }}" style="flex:1">
                            <button type="button" class="btn btn-sm btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>
                        </div>
                        @endforeach
                    @endif
                </div>
                <button type="button" class="btn btn-sm btn-secondary mt-1" onclick="addPanduanRow()"><i class="fas fa-plus"></i> Tambah Aturan</button>
                <input type="hidden" name="content" id="panduanContent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editPanduanModal')">Batal</button>
                <button type="submit" class="btn btn-primary" onclick="collectPanduan()">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Denda Modal --}}
<div class="modal-overlay" id="editDendaModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Informasi Denda</h3>
            <button class="modal-close" onclick="closeModal('editDendaModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.information.update') }}" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="key" value="denda">
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Denda Per Hari (Rp)</label>
                    <input type="number" id="dendaPerHariInput" value="{{ $dendaPerHari }}" min="0" step="500" placeholder="Contoh: 5000">
                    <small style="color:#888">Nilai numerik yang digunakan untuk perhitungan denda otomatis</small>
                </div>
                <div class="form-group">
                    <label>Deskripsi Keterlambatan</label>
                    <input type="text" id="dendaKeterlambatan" value="{{ $dendaInfo['keterlambatan'] ?? '' }}" placeholder="Contoh: Rp 5.000 per hari keterlambatan">
                </div>
                <div class="form-group">
                    <label>Deskripsi Hilang/Rusak</label>
                    <input type="text" id="dendaHilang" value="{{ $dendaInfo['hilang'] ?? '' }}">
                </div>
                <input type="hidden" name="content" id="dendaContent">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editDendaModal')">Batal</button>
                <button type="submit" class="btn btn-primary" onclick="collectDenda()">Simpan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function addPanduanRow() {
    const container = document.getElementById('panduanContainer');
    const div = document.createElement('div');
    div.className = 'form-group d-flex align-center gap-1';
    div.innerHTML = '<input type="text" class="panduan-input" placeholder="Aturan baru..." style="flex:1"><button type="button" class="btn btn-sm btn-danger" onclick="this.parentElement.remove()"><i class="fas fa-trash"></i></button>';
    container.appendChild(div);
}

function collectPanduan() {
    const inputs = document.querySelectorAll('.panduan-input');
    const values = [];
    inputs.forEach(i => { if (i.value.trim()) values.push(i.value.trim()); });
    document.getElementById('panduanContent').value = JSON.stringify(values);
}

function collectDenda() {
    const data = {
        denda_per_hari: parseFloat(document.getElementById('dendaPerHariInput').value) || 0,
        keterlambatan: document.getElementById('dendaKeterlambatan').value,
        hilang: document.getElementById('dendaHilang').value
    };
    document.getElementById('dendaContent').value = JSON.stringify(data);
}

// ===== Chart.js =====
const peminjamanData = @json($peminjamanPerBulan);
const kategoriData = @json($kategoriChartData);
const dendaData = @json($dendaPerBulan);

// Line Chart - Tren Peminjaman
new Chart(document.getElementById('chartPeminjaman'), {
    type: 'line',
    data: {
        labels: peminjamanData.map(d => d.bulan),
        datasets: [{
            label: 'Jumlah Peminjaman',
            data: peminjamanData.map(d => d.total),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            fill: true,
            tension: 0.4,
            pointBackgroundColor: '#6366f1',
            pointBorderWidth: 2,
            pointRadius: 5,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } } }, x: { ticks: { font: { size: 10 } } } }
    }
});

// Doughnut Chart - Kategori
const kategoriColors = ['#6366f1', '#ec4899', '#f59e0b', '#10b981', '#3b82f6', '#8b5cf6', '#ef4444', '#06b6d4', '#f97316', '#84cc16'];
new Chart(document.getElementById('chartKategori'), {
    type: 'doughnut',
    data: {
        labels: kategoriData.map(d => d.label),
        datasets: [{
            data: kategoriData.map(d => d.count),
            backgroundColor: kategoriColors.slice(0, kategoriData.length),
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { padding: 10, font: { size: 10 } } } }
    }
});

// Bar Chart - Pemasukan Denda
new Chart(document.getElementById('chartDenda'), {
    type: 'bar',
    data: {
        labels: dendaData.map(d => d.bulan),
        datasets: [{
            label: 'Pemasukan Denda (Rp)',
            data: dendaData.map(d => d.total),
            backgroundColor: 'rgba(16, 185, 129, 0.7)',
            borderColor: '#10b981',
            borderWidth: 1,
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: v => 'Rp ' + v.toLocaleString('id-ID'), font: { size: 10 } }
            },
            x: { ticks: { font: { size: 10 } } }
        }
    }
});
</script>
@endpush
