@extends('layouts.app')
@section('title', 'Data Buku')
@section('page-title', 'Data Buku')
@section('page-subtitle', 'Kelola koleksi buku perpustakaan')

@section('content')
<div class="card">
    <div class="page-header">
        <form action="{{ route('admin.buku.index') }}" method="GET" class="page-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari buku..." value="{{ $search }}">
            </div>
            <select name="per_page" class="filter-select" onchange="this.form.submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Baris</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 Baris</option>
                <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 Baris</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
            </select>
        </form>
        <button class="btn btn-primary" onclick="openModal('addBukuModal')">
            <i class="fas fa-plus"></i> Tambah Buku
        </button>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Sampul</th>
                    <th>ISBN</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bukus as $b)
                <tr>
                    <td>{{ $loop->iteration + ($bukus->currentPage() - 1) * $bukus->perPage() }}</td>
                    <td>
                        @if($b->image)
                            <img src="{{ asset('uploads/' . $b->image) }}" class="book-thumb" alt="{{ $b->judul }}">
                        @else
                            <div class="book-thumb-placeholder"><i class="fas fa-book"></i></div>
                        @endif
                    </td>
                    <td><strong>{{ $b->kode_buku }}</strong></td>
                    <td>{{ $b->judul }}</td>
                    <td>
                        @if($b->kategori)
                            <span class="badge badge-purple">{{ $b->kategori->nama_kategori }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>{{ $b->penulis }}</td>
                    <td>{{ $b->penerbit }}</td>
                    <td>{{ $b->tahun_terbit }}</td>
                    <td>
                        @if($b->stok <= 1)
                            <span class="badge badge-danger">{{ $b->stok }}</span>
                        @elseif($b->stok <= 3)
                            <span class="badge badge-warning">{{ $b->stok }}</span>
                        @else
                            <span class="badge badge-success">{{ $b->stok }}</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-warning" onclick='editBuku(@json($b))'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form id="deleteBuku{{ $b->id }}" action="{{ route('admin.buku.destroy', $b) }}" method="POST" style="display:inline">@csrf @method('DELETE')</form>
                            <button class="btn btn-sm btn-danger" onclick="confirmDelete('deleteBuku{{ $b->id }}', '{{ addslashes($b->judul) }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="10">
                    <div class="empty-state">
                        <i class="fas fa-book"></i>
                        <h4>Belum Ada Buku</h4>
                        <p>Tambahkan buku pertama ke perpustakaan.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($bukus->hasPages())
    <div class="pagination-wrapper mt-3">
        {{ $bukus->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Add Buku Modal --}}
<div class="modal-overlay" id="addBukuModal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h3>Tambah Buku</h3>
            <button class="modal-close" onclick="closeModal('addBukuModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-body modal-form">
                <div class="form-row">
                    <div>
                        <label>Sampul Buku</label>
                        <div class="image-upload-area" id="addImageArea" onclick="document.getElementById('addImageInput').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Klik untuk upload</p>
                        </div>
                        <input type="file" name="image" id="addImageInput" style="display:none" accept="image/*" onchange="previewImage(this, 'addImageArea')">
                    </div>
                    <div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori_id">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group"><label>ISBN</label><input type="text" name="kode_buku" required></div>
                        <div class="form-group">
                            <label>Judul</label>
                            <input type="text" name="judul" id="add_judul" required>
                            <div id="add_judul_warning" style="display: none; color: #ef4444; font-size: 0.85em; margin-top: 4px; display: flex; align-items: center; gap: 4px; display: none;">
                                <i class="fas fa-exclamation-triangle"></i> Buku dengan judul ini sudah ada di database.
                            </div>
                        </div>
                        <div class="form-group"><label>Penulis</label><input type="text" name="penulis" required></div>
                        <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" required></div>
                        <div class="form-row">
                            <div class="form-group"><label>Tahun Terbit</label><input type="number" name="tahun_terbit" min="1900" max="{{ date('Y') }}" required></div>
                            <div class="form-group"><label>Stok</label><input type="number" name="stok" min="0" required></div>
                        </div>
                        <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat tentang buku..."></textarea></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addBukuModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Buku Modal --}}
<div class="modal-overlay" id="editBukuModal">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h3>Edit Buku</h3>
            <button class="modal-close" onclick="closeModal('editBukuModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editBukuForm" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="modal-body modal-form">
                <div class="form-row">
                    <div>
                        <label>Sampul Buku</label>
                        <div class="image-upload-area" id="editImageArea" onclick="document.getElementById('editImageInput').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Klik untuk upload</p>
                        </div>
                        <input type="file" name="image" id="editImageInput" style="display:none" accept="image/*" onchange="previewImage(this, 'editImageArea')">
                    </div>
                    <div>
                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="kategori_id" id="edit_kategori_id">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kat)
                                    <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group"><label>ISBN</label><input type="text" name="kode_buku" id="edit_kode_buku" required></div>
                        <div class="form-group">
                            <label>Judul</label>
                            <input type="text" name="judul" id="edit_judul" required>
                            <div id="edit_judul_warning" style="display: none; color: #ef4444; font-size: 0.85em; margin-top: 4px; display: flex; align-items: center; gap: 4px; display: none;">
                                <i class="fas fa-exclamation-triangle"></i> Buku dengan judul ini sudah ada di database.
                            </div>
                        </div>
                        <div class="form-group"><label>Penulis</label><input type="text" name="penulis" id="edit_penulis" required></div>
                        <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit" id="edit_penerbit" required></div>
                        <div class="form-row">
                            <div class="form-group"><label>Tahun Terbit</label><input type="number" name="tahun_terbit" id="edit_tahun_terbit" required></div>
                            <div class="form-group"><label>Stok</label><input type="number" name="stok" id="edit_stok" required></div>
                        </div>
                        <div class="form-group"><label>Deskripsi</label><textarea name="deskripsi" id="edit_deskripsi" rows="3" placeholder="Deskripsi singkat tentang buku..."></textarea></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editBukuModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editBuku(buku) {
    document.getElementById('editBukuForm').action = '/admin/buku/' + buku.id;
    document.getElementById('edit_kode_buku').value = buku.kode_buku;
    document.getElementById('edit_judul').value = buku.judul;
    document.getElementById('edit_penulis').value = buku.penulis;
    document.getElementById('edit_penerbit').value = buku.penerbit;
    document.getElementById('edit_tahun_terbit').value = buku.tahun_terbit;
    document.getElementById('edit_stok').value = buku.stok;
    document.getElementById('edit_deskripsi').value = buku.deskripsi || '';
    document.getElementById('edit_kategori_id').value = buku.kategori_id || '';

    const imageArea = document.getElementById('editImageArea');
    if (buku.image) {
        imageArea.innerHTML = '<img src="/uploads/' + buku.image + '" alt="Cover">';
    } else {
        imageArea.innerHTML = '<i class="fas fa-cloud-upload-alt"></i><p>Klik untuk upload</p>';
    }

    openModal('editBukuModal');
}

// Duplicate Title Validation
let debounceTimer;
const checkDuplicate = (judul, excludeId = null, warningElementId) => {
    clearTimeout(debounceTimer);
    const warningElement = document.getElementById(warningElementId);
    
    if (!judul || judul.trim() === '') {
        warningElement.style.display = 'none';
        return;
    }

    debounceTimer = setTimeout(() => {
        let url = `{{ route('admin.buku.checkDuplicate') }}?judul=${encodeURIComponent(judul)}`;
        if (excludeId) {
            url += `&exclude_id=${excludeId}`;
        }

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data.exists) {
                    warningElement.style.display = 'flex';
                } else {
                    warningElement.style.display = 'none';
                }
            })
            .catch(error => console.error('Error checking duplicate title:', error));
    }, 500); // 500ms debounce
};

// Listeners for Add Form
const addJudulInput = document.getElementById('add_judul');
if (addJudulInput) {
    addJudulInput.addEventListener('input', function(e) {
        checkDuplicate(e.target.value, null, 'add_judul_warning');
    });
}

// Listeners for Edit Form
let currentEditBukuId = null;
const editJudulInput = document.getElementById('edit_judul');

// Update currentEditBukuId when opening edit modal
const originalEditBuku = editBuku;
editBuku = function(buku) {
    currentEditBukuId = buku.id;
    originalEditBuku(buku);
    document.getElementById('edit_judul_warning').style.display = 'none';
};

if (editJudulInput) {
    editJudulInput.addEventListener('input', function(e) {
        checkDuplicate(e.target.value, currentEditBukuId, 'edit_judul_warning');
    });
}
</script>
@endpush
