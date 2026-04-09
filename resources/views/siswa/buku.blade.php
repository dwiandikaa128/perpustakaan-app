@extends('layouts.app')
@section('title', 'Daftar Buku')
@section('page-title', 'Daftar Buku')
@section('page-subtitle', 'Jelajahi dan pinjam buku yang tersedia')

@section('content')
<div class="page-header">
    <form action="{{ route('siswa.buku.index') }}" method="GET" class="page-actions" style="width:100%">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Cari judul, penulis, atau ISBN..." value="{{ $search }}">
        </div>
        <select name="kategori_id" class="filter-select" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat->id }}" {{ $kategoriId == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
            @endforeach
        </select>
        <select name="per_page" class="filter-select" onchange="this.form.submit()">
            <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>Tampilkan 10 Buku</option>
            <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>Tampilkan 20 Buku</option>
            <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>Tampilkan 30 Buku</option>
            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>Tampilkan 50 Buku</option>
        </select>
    </form>
</div>

@if($bukus->count() > 0)
<div class="book-grid">
    @foreach($bukus as $idx => $buku)
    <div class="book-card stagger-{{ ($idx % 5) + 1 }}">
        {{-- Stock overlay --}}
        @if($buku->stok <= 0)
        <div class="stock-overlay"><span>HABIS</span></div>
        @endif

        {{-- Image --}}
        <div class="book-card-image">
            @if($buku->image)
                <img src="{{ asset('uploads/' . $buku->image) }}" alt="{{ $buku->judul }}">
            @else
                <i class="fas fa-book"></i>
            @endif
        </div>

        {{-- Badges --}}
        <div class="book-card-badges">
            @if($buku->kategori)
                <span class="badge badge-primary">{{ $buku->kategori->nama_kategori }}</span>
            @else
                <span></span>
            @endif
            <span class="badge {{ $buku->stok <= 0 ? 'badge-danger' : ($buku->stok <= 3 ? 'badge-warning' : 'badge-success') }}">
                Stok: {{ $buku->stok }}
            </span>
        </div>

        {{-- Body --}}
        <div class="book-card-body">
            <p class="book-card-code"><i class="fas fa-barcode"></i> {{ $buku->kode_buku }}</p>
            <h4 class="book-card-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h4>
            <p class="book-card-author"><i class="fas fa-user"></i> {{ $buku->penulis }}</p>
            <p class="book-card-publisher"><i class="fas fa-building"></i> {{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</p>

            <button class="btn btn-outline book-card-action" onclick="openBookDetail('bookDetailModal{{ $buku->id }}')">
                <i class="fas fa-eye"></i> View Detail
            </button>
        </div>
    </div>

    {{-- Book Detail Modal --}}
    <div class="modal-overlay" id="bookDetailModal{{ $buku->id }}">
        <div class="modal-content modal-lg">
            <div class="modal-header">
                <h3><i class="fas fa-book-open" style="margin-right:8px; color:var(--primary)"></i> Detail Buku</h3>
                <button class="modal-close" onclick="closeModal('bookDetailModal{{ $buku->id }}')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <div class="book-detail-layout">
                    {{-- Cover --}}
                    <div class="book-detail-cover">
                        @if($buku->image)
                            <img src="{{ asset('uploads/' . $buku->image) }}" alt="{{ $buku->judul }}">
                        @else
                            <div class="book-detail-cover-placeholder">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                        {{-- Badges --}}
                        <div class="book-detail-badges">
                            @if($buku->kategori)
                                <span class="badge badge-primary">{{ $buku->kategori->nama_kategori }}</span>
                            @endif
                            <span class="badge {{ $buku->stok <= 0 ? 'badge-danger' : ($buku->stok <= 3 ? 'badge-warning' : 'badge-success') }}">
                                Stok: {{ $buku->stok }}
                            </span>
                        </div>
                    </div>

                    {{-- Info --}}
                    <div class="book-detail-info">
                        <h2 class="book-detail-title">{{ $buku->judul }}</h2>

                        <div class="book-detail-meta">
                            <div class="book-detail-meta-item">
                                <i class="fas fa-barcode"></i>
                                <div>
                                    <span class="meta-label">ISBN</span>
                                    <span class="meta-value">{{ $buku->kode_buku }}</span>
                                </div>
                            </div>
                            <div class="book-detail-meta-item">
                                <i class="fas fa-user"></i>
                                <div>
                                    <span class="meta-label">Penulis</span>
                                    <span class="meta-value">{{ $buku->penulis }}</span>
                                </div>
                            </div>
                            <div class="book-detail-meta-item">
                                <i class="fas fa-building"></i>
                                <div>
                                    <span class="meta-label">Penerbit</span>
                                    <span class="meta-value">{{ $buku->penerbit }}</span>
                                </div>
                            </div>
                            <div class="book-detail-meta-item">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <span class="meta-label">Tahun Terbit</span>
                                    <span class="meta-value">{{ $buku->tahun_terbit }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="book-detail-description">
                            <h4><i class="fas fa-align-left"></i> Deskripsi</h4>
                            <p>{{ $buku->deskripsi ?? 'Belum ada deskripsi untuk buku ini.' }}</p>
                        </div>

                        {{-- Action --}}
                        <div class="book-detail-action">
                            @if($buku->stok <= 0)
                                <button class="btn btn-secondary book-card-action" disabled>
                                    <i class="fas fa-times-circle"></i> Stok Habis
                                </button>
                            @elseif(in_array($buku->id, $peminjamanPending))
                                <button class="btn book-card-action" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white; cursor: not-allowed; opacity: 0.9;" disabled>
                                    <i class="fas fa-hourglass-half"></i> Menunggu Persetujuan
                                </button>
                            @elseif(in_array($buku->id, $peminjamanAktif))
                                <button class="btn btn-warning book-card-action" disabled>
                                    <i class="fas fa-clock"></i> Sudah Dipinjam
                                </button>
                            @else
                                <form id="borrowForm{{ $buku->id }}" action="{{ route('siswa.buku.pinjam') }}" method="POST" style="display:inline;width:100%">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                                </form>
                                <button class="btn btn-primary book-card-action"
                                    onclick="confirmBorrow('borrowForm{{ $buku->id }}', '{{ addslashes($buku->judul) }}', '{{ now()->format('d M Y') }}', '{{ now()->addDays(7)->format('d M Y') }}', {{ $dendaPerHari }})">
                                    <i class="fas fa-book-open"></i> Pinjam Buku
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Pagination -->
@if($bukus->hasPages())
<div class="pagination-wrapper mt-3">
    {{ $bukus->links('pagination::bootstrap-5') }}
</div>
@endif
@else
<div class="card">
    <div class="empty-state">
        <i class="fas fa-book"></i>
        <h4>Tidak Ada Buku</h4>
        <p>Belum ada buku yang tersedia atau sesuai dengan pencarian.</p>
    </div>
</div>
@endif
@endsection

@push('scripts')
@if(request('detail'))
<script>
document.addEventListener('DOMContentLoaded', function() {
    var modalId = 'bookDetailModal{{ request('detail') }}';
    var modal = document.getElementById(modalId);
    if (modal) {
        openBookDetail(modalId);
    }
});
</script>
@endif
@endpush
