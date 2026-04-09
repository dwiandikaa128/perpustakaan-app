@extends('layouts.app')
@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')
@section('page-subtitle', 'Manajemen kategori buku perpustakaan')

@section('content')
<div class="card">
    <div class="page-header">
        <form action="{{ route('admin.kategori.index') }}" method="GET" class="page-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari kategori..." value="{{ $search }}">
            </div>
            <select name="per_page" class="filter-select" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Baris</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 Baris</option>
                <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 Baris</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
            </select>
        </form>
        <button class="btn btn-primary" onclick="openModal('addKategoriModal')">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Jumlah Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $idx => $k)
                <tr>
                    <td>{{ $idx + 1 + ($kategoris->currentPage() - 1) * $kategoris->perPage() }}</td>
                    <td><strong>{{ $k->nama_kategori }}</strong></td>
                    <td><span class="badge badge-purple">{{ $k->buku_count }}</span></td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-warning" onclick="editKategori({{ $k->id }}, '{{ addslashes($k->nama_kategori) }}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <form id="deleteKategori{{ $k->id }}" action="{{ route('admin.kategori.destroy', $k) }}" method="POST" style="display:inline">
                                @csrf @method('DELETE')
                            </form>
                            <button class="btn btn-sm btn-danger" onclick="confirmDelete('deleteKategori{{ $k->id }}', '{{ addslashes($k->nama_kategori) }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4">
                    <div class="empty-state">
                        <i class="fas fa-tags"></i>
                        <h4>Belum Ada Kategori</h4>
                        <p>Tambahkan kategori buku pertama.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($kategoris->hasPages())
    <div class="pagination-wrapper mt-3">
        {{ $kategoris->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Add Modal --}}
<div class="modal-overlay" id="addKategoriModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Kategori</h3>
            <button class="modal-close" onclick="closeModal('addKategoriModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" required placeholder="Masukkan nama kategori">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addKategoriModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal-overlay" id="editKategoriModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Kategori</h3>
            <button class="modal-close" onclick="closeModal('editKategoriModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editKategoriForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="editNamaKategori" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editKategoriModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editKategori(id, nama) {
    document.getElementById('editKategoriForm').action = '/admin/kategori/' + id;
    document.getElementById('editNamaKategori').value = nama;
    openModal('editKategoriModal');
}
</script>
@endpush
