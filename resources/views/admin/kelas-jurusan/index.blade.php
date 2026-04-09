@extends('layouts.app')
@section('title', 'Kelas & Jurusan')
@section('page-title', 'Kelas & Jurusan')
@section('page-subtitle', 'Kelola data kelas dan jurusan')

@section('content')
<div class="two-col-grid">
    {{-- Kelas --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-school"></i> Daftar Kelas</h3>
            <button class="btn btn-sm btn-primary" onclick="openModal('addKelasModal')">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>No</th><th>Nama Kelas</th><th>Jumlah Siswa</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($kelasList as $idx => $k)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $k->nama_kelas }}</strong></td>
                        <td><span class="badge badge-primary">{{ $k->siswa_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-warning" onclick='editKelas(@json($k))'><i class="fas fa-edit"></i></button>
                                <form id="deleteKelas{{ $k->id }}" action="{{ route('admin.kelas.destroy', $k) }}" method="POST" style="display:inline">@csrf @method('DELETE')</form>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete('deleteKelas{{ $k->id }}', '{{ addslashes($k->nama_kelas) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-school"></i>
                            <h4>Belum Ada Kelas</h4>
                            <p>Tambahkan kelas pertama.</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Jurusan --}}
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-graduation-cap"></i> Daftar Jurusan</h3>
            <button class="btn btn-sm btn-primary" onclick="openModal('addJurusanModal')">
                <i class="fas fa-plus"></i> Tambah
            </button>
        </div>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr><th>No</th><th>Nama Jurusan</th><th>Jumlah Siswa</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($jurusanList as $idx => $j)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td><strong>{{ $j->nama_jurusan }}</strong></td>
                        <td><span class="badge badge-secondary">{{ $j->siswa_count }}</span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-warning" onclick='editJurusan(@json($j))'><i class="fas fa-edit"></i></button>
                                <form id="deleteJurusan{{ $j->id }}" action="{{ route('admin.jurusan.destroy', $j) }}" method="POST" style="display:inline">@csrf @method('DELETE')</form>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete('deleteJurusan{{ $j->id }}', '{{ addslashes($j->nama_jurusan) }}')"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4">
                        <div class="empty-state">
                            <i class="fas fa-graduation-cap"></i>
                            <h4>Belum Ada Jurusan</h4>
                            <p>Tambahkan jurusan pertama.</p>
                        </div>
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Add Kelas Modal --}}
<div class="modal-overlay" id="addKelasModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Kelas</h3>
            <button class="modal-close" onclick="closeModal('addKelasModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.kelas.store') }}" method="POST">
            @csrf
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" placeholder="Contoh: XII" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addKelasModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Kelas Modal --}}
<div class="modal-overlay" id="editKelasModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Kelas</h3>
            <button class="modal-close" onclick="closeModal('editKelasModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editKelasForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Nama Kelas</label>
                    <input type="text" name="nama_kelas" id="edit_nama_kelas" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editKelasModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
            </div>
        </form>
    </div>
</div>

{{-- Add Jurusan Modal --}}
<div class="modal-overlay" id="addJurusanModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Jurusan</h3>
            <button class="modal-close" onclick="closeModal('addJurusanModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.jurusan.store') }}" method="POST">
            @csrf
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" placeholder="Contoh: RPL" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addJurusanModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Jurusan Modal --}}
<div class="modal-overlay" id="editJurusanModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Jurusan</h3>
            <button class="modal-close" onclick="closeModal('editJurusanModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editJurusanForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body modal-form">
                <div class="form-group">
                    <label>Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" id="edit_nama_jurusan" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editJurusanModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editKelas(k) {
    document.getElementById('editKelasForm').action = '/admin/kelas/' + k.id;
    document.getElementById('edit_nama_kelas').value = k.nama_kelas;
    openModal('editKelasModal');
}

function editJurusan(j) {
    document.getElementById('editJurusanForm').action = '/admin/jurusan/' + j.id;
    document.getElementById('edit_nama_jurusan').value = j.nama_jurusan;
    openModal('editJurusanModal');
}
</script>
@endpush
