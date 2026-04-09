@extends('layouts.app')
@section('title', 'Data Siswa')
@section('page-title', 'Data Siswa')
@section('page-subtitle', 'Kelola data siswa perpustakaan')

@section('content')
<div class="card">
    <div class="page-header">
        <form action="{{ route('admin.siswa.index') }}" method="GET" class="page-actions" id="filterForm">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Cari siswa..." value="{{ $search }}">
            </div>
            <select name="kelas" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                <option value="">Semua Kelas</option>
                @foreach($kelasList as $k)
                    <option value="{{ $k }}" {{ $kelas == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
            <select name="jurusan" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                <option value="">Semua Jurusan</option>
                @foreach($jurusanList as $j)
                    <option value="{{ $j }}" {{ $jurusan == $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
            <select name="per_page" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Baris</option>
                <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 Baris</option>
                <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 Baris</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Baris</option>
            </select>
            @if($search || $kelas || $jurusan)
                <a href="{{ route('admin.siswa.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times"></i> Reset
                </a>
            @endif
        </form>
        <button class="btn btn-primary" onclick="openModal('addSiswaModal')">
            <i class="fas fa-plus"></i> Tambah Siswa
        </button>
    </div>

    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr><th>No</th><th>Foto</th><th>Nama</th><th>NIS</th><th>NISN</th><th>Kelas</th><th>Jurusan</th><th>Telegram</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($siswas as $idx => $s)
                <tr>
                    <td>{{ $idx + 1 + ($siswas->currentPage() - 1) * $siswas->perPage() }}</td>
                    <td>
                        @if($s->photo)
                            <img src="{{ asset('uploads/' . $s->photo) }}" alt="Foto Siswa" style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary-color);">
                        @else
                            <div style="width: 40px; height: 40px; border-radius: 50%; background: var(--gradient-primary); color: white; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid var(--primary-color);">
                                {{ strtoupper(substr($s->nama, 0, 1)) }}
                            </div>
                        @endif
                    </td>
                    <td><strong>{{ $s->nama }}</strong></td>
                    <td>{{ $s->nis }}</td>
                    <td>{{ $s->nisn }}</td>
                    <td><span class="badge badge-primary">{{ $s->kelas }}</span></td>
                    <td><span class="badge badge-secondary">{{ $s->jurusan }}</span></td>
                    <td>
                        @if($s->telegram_id)
                            <span class="badge" style="background: #10b981; color: white; font-size: 0.75rem;"><i class="fab fa-telegram"></i> {{ $s->telegram_id }}</span>
                        @else
                            <span class="badge" style="background: #9ca3af; color: white; font-size: 0.75rem;"><i class="fas fa-times-circle"></i> Belum</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <button class="btn btn-sm btn-warning" onclick='editSiswa(@json($s))'>
                                <i class="fas fa-edit"></i>
                            </button>
                            <form id="resetPw{{ $s->id }}" action="{{ route('admin.siswa.resetPassword', $s) }}" method="POST" style="display:inline">@csrf</form>
                            <button class="btn btn-sm btn-info" style="background: #0ea5e9; color: white; border: none;" onclick="confirmResetPw('resetPw{{ $s->id }}', '{{ addslashes($s->nama) }}')" title="Reset Password ke NISN">
                                <i class="fas fa-key"></i>
                            </button>
                            <form id="deleteSiswa{{ $s->id }}" action="{{ route('admin.siswa.destroy', $s) }}" method="POST" style="display:inline">@csrf @method('DELETE')</form>
                            <button class="btn btn-sm btn-danger" onclick="confirmDelete('deleteSiswa{{ $s->id }}', '{{ addslashes($s->nama) }}')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9">
                    <div class="empty-state">
                        <i class="fas fa-users"></i>
                        <h4>Belum Ada Siswa</h4>
                        <p>Tambahkan data siswa pertama.</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($siswas->hasPages())
    <div class="pagination-wrapper mt-3">
        {{ $siswas->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Add Modal --}}
<div class="modal-overlay" id="addSiswaModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Siswa</h3>
            <button class="modal-close" onclick="closeModal('addSiswaModal')"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('admin.siswa.store') }}" method="POST">
            @csrf
            <div class="modal-body modal-form">
                <div class="form-group"><label>Nama Lengkap <small style="color:#6b7280">(maks. 50 karakter)</small></label><input type="text" name="nama" required maxlength="50"></div>
                <div class="form-row">
                    <div class="form-group"><label>NIS <small style="color:#6b7280">(4 digit angka)</small></label><input type="text" name="nis" required maxlength="4" minlength="4" pattern="[0-9]{4}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')" title="NIS harus 4 digit angka"></div>
                    <div class="form-group"><label>NISN</label><input type="text" name="nisn" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusanList as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('addSiswaModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Edit Modal --}}
<div class="modal-overlay" id="editSiswaModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Siswa</h3>
            <button class="modal-close" onclick="closeModal('editSiswaModal')"><i class="fas fa-times"></i></button>
        </div>
        <form id="editSiswaForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-body modal-form">
                <div class="form-group"><label>Nama Lengkap <small style="color:#6b7280">(maks. 50 karakter)</small></label><input type="text" name="nama" id="edit_nama" required maxlength="50"></div>
                <div class="form-row">
                    <div class="form-group"><label>NIS <small style="color:#6b7280">(4 digit angka)</small></label><input type="text" name="nis" id="edit_nis" required maxlength="4" minlength="4" pattern="[0-9]{4}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')" title="NIS harus 4 digit angka"></div>
                    <div class="form-group"><label>NISN</label><input type="text" name="nisn" id="edit_nisn" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="kelas" id="edit_kelas" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k }}">{{ $k }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jurusan</label>
                        <select name="jurusan" id="edit_jurusan" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusanList as $j)
                                <option value="{{ $j }}">{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label><i class="fab fa-telegram" style="color: #0088cc;"></i> Telegram Chat ID</label>
                    <input type="text" name="telegram_id" id="edit_telegram_id" placeholder="Chat ID Telegram (opsional)">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal('editSiswaModal')">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function editSiswa(s) {
    document.getElementById('editSiswaForm').action = '/admin/siswa/' + s.id;
    document.getElementById('edit_nama').value = s.nama;
    document.getElementById('edit_nis').value = s.nis;
    document.getElementById('edit_nisn').value = s.nisn;
    document.getElementById('edit_kelas').value = s.kelas;
    document.getElementById('edit_jurusan').value = s.jurusan;
    document.getElementById('edit_telegram_id').value = s.telegram_id || '';
    openModal('editSiswaModal');
}

function confirmResetPw(formId, nama) {
    Swal.fire({
        title: 'Reset Password?',
        html: `Password siswa <strong>${nama}</strong> akan direset ke <strong>NISN default</strong>.<br><br>Siswa bisa login lagi menggunakan NISN sebagai password.`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0ea5e9',
        cancelButtonColor: '#6b7280',
        confirmButtonText: '<i class="fas fa-key"></i> Ya, Reset',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
</script>
@endpush
