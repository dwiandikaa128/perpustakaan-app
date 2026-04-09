@extends('layouts.app')
@section('title', 'Data Terhapus')
@section('page-title', 'Data Terhapus')
@section('page-subtitle', 'Kelola data yang telah dihapus (Soft Delete)')

@section('content')
<div class="card">
    <div class="tabs mb-4">
        <a href="{{ route('admin.trash.index', ['tab' => 'buku']) }}" class="tab-item {{ $tab == 'buku' ? 'active' : '' }}">Buku</a>
        <a href="{{ route('admin.trash.index', ['tab' => 'siswa']) }}" class="tab-item {{ $tab == 'siswa' ? 'active' : '' }}">Siswa</a>
        <a href="{{ route('admin.trash.index', ['tab' => 'kategori']) }}" class="tab-item {{ $tab == 'kategori' ? 'active' : '' }}">Kategori</a>
        <a href="{{ route('admin.trash.index', ['tab' => 'kelas']) }}" class="tab-item {{ $tab == 'kelas' ? 'active' : '' }}">Kelas</a>
        <a href="{{ route('admin.trash.index', ['tab' => 'jurusan']) }}" class="tab-item {{ $tab == 'jurusan' ? 'active' : '' }}">Jurusan</a>
    </div>

    @if($tab == 'buku')
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ISBN</th>
                        <th>Judul</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bukus as $b)
                    <tr>
                        <td>{{ $loop->iteration + ($bukus->currentPage() - 1) * $bukus->perPage() }}</td>
                        <td><strong>{{ $b->kode_buku }}</strong></td>
                        <td>{{ $b->judul }}</td>
                        <td>{{ $b->deleted_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.buku.restore', $b->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Restore Data">
                                        <i class="fas fa-trash-restore"></i> Restore
                                    </button>
                                </form>
                                <form id="forceDeleteBuku{{ $b->id }}" action="{{ route('admin.buku.forceDelete', $b->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                </form>
                                <button class="btn btn-sm btn-danger" onclick="confirmForceDelete('forceDeleteBuku{{ $b->id }}', 'Buku: {{ addslashes($b->judul) }}')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Permanen
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-4">Belum ada data buku yang terhapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($bukus->hasPages())
        <div class="pagination-wrapper mt-3">
            {{ $bukus->links('pagination::bootstrap-5') }}
        </div>
        @endif

    @elseif($tab == 'siswa')
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS/NISN</th>
                        <th>Nama Siswa</th>
                        <th>Kelas / Jurusan</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $s)
                    <tr>
                        <td>{{ $loop->iteration + ($siswas->currentPage() - 1) * $siswas->perPage() }}</td>
                        <td>
                            <div style="line-height: 1.2">
                                <strong>{{ $s->nis }}</strong><br>
                                <small class="text-muted">{{ $s->nisn }}</small>
                            </div>
                        </td>
                        <td>{{ $s->nama }}</td>
                        <td>{{ $s->kelas }} - {{ $s->jurusan }}</td>
                        <td>{{ $s->deleted_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.siswa.restore', $s->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Restore Data">
                                        <i class="fas fa-trash-restore"></i> Restore
                                    </button>
                                </form>
                                <form id="forceDeleteSiswa{{ $s->id }}" action="{{ route('admin.siswa.forceDelete', $s->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                </form>
                                <button class="btn btn-sm btn-danger" onclick="confirmForceDelete('forceDeleteSiswa{{ $s->id }}', 'Siswa: {{ addslashes($s->nama) }}')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Permanen
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center py-4">Belum ada data siswa yang terhapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($siswas->hasPages())
        <div class="pagination-wrapper mt-3">
            {{ $siswas->links('pagination::bootstrap-5') }}
        </div>
        @endif

    @elseif($tab == 'kategori')
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $k)
                    <tr>
                        <td>{{ $loop->iteration + ($kategoris->currentPage() - 1) * $kategoris->perPage() }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->deleted_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.kategori.restore', $k->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Restore Data">
                                        <i class="fas fa-trash-restore"></i> Restore
                                    </button>
                                </form>
                                <form id="forceDeleteKategori{{ $k->id }}" action="{{ route('admin.kategori.forceDelete', $k->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                </form>
                                <button class="btn btn-sm btn-danger" onclick="confirmForceDelete('forceDeleteKategori{{ $k->id }}', 'Kategori: {{ addslashes($k->nama_kategori) }}')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Permanen
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4">Belum ada data kategori yang terhapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kategoris->hasPages())
        <div class="pagination-wrapper mt-3">
            {{ $kategoris->links('pagination::bootstrap-5') }}
        </div>
        @endif

    @elseif($tab == 'kelas')
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kelasList as $kel)
                    <tr>
                        <td>{{ $loop->iteration + ($kelasList->currentPage() - 1) * $kelasList->perPage() }}</td>
                        <td>{{ $kel->nama_kelas }}</td>
                        <td>{{ $kel->deleted_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.kelas.restore', $kel->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Restore Data">
                                        <i class="fas fa-trash-restore"></i> Restore
                                    </button>
                                </form>
                                <form id="forceDeleteKelas{{ $kel->id }}" action="{{ route('admin.kelas.forceDelete', $kel->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                </form>
                                <button class="btn btn-sm btn-danger" onclick="confirmForceDelete('forceDeleteKelas{{ $kel->id }}', 'Kelas: {{ addslashes($kel->nama_kelas) }}')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Permanen
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4">Belum ada data kelas yang terhapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kelasList->hasPages())
        <div class="pagination-wrapper mt-3">
            {{ $kelasList->links('pagination::bootstrap-5') }}
        </div>
        @endif

    @elseif($tab == 'jurusan')
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jurusan</th>
                        <th>Dihapus Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusanList as $jur)
                    <tr>
                        <td>{{ $loop->iteration + ($jurusanList->currentPage() - 1) * $jurusanList->perPage() }}</td>
                        <td>{{ $jur->nama_jurusan }}</td>
                        <td>{{ $jur->deleted_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <form action="{{ route('admin.jurusan.restore', $jur->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Restore Data">
                                        <i class="fas fa-trash-restore"></i> Restore
                                    </button>
                                </form>
                                <form id="forceDeleteJurusan{{ $jur->id }}" action="{{ route('admin.jurusan.forceDelete', $jur->id) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                </form>
                                <button class="btn btn-sm btn-danger" onclick="confirmForceDelete('forceDeleteJurusan{{ $jur->id }}', 'Jurusan: {{ addslashes($jur->nama_jurusan) }}')" title="Hapus Permanen">
                                    <i class="fas fa-times"></i> Permanen
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4">Belum ada data jurusan yang terhapus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($jurusanList->hasPages())
        <div class="pagination-wrapper mt-3">
            {{ $jurusanList->links('pagination::bootstrap-5') }}
        </div>
        @endif
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmForceDelete(formId, itemName) {
    Swal.fire({
        title: 'Hapus Permanen?',
        html: `Anda yakin ingin menghapus permanen <b>${itemName}</b>?<br>Tindakan ini tidak dapat dibatalkan!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus Permanen!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
</script>
<style>
.tabs {
    display: flex;
    border-bottom: 2px solid #e2e8f0;
    margin-bottom: 20px;
}
.tab-item {
    padding: 10px 20px;
    text-decoration: none;
    color: #64748b;
    font-weight: 500;
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    transition: all 0.3s ease;
}
.tab-item:hover {
    color: #3b82f6;
}
.tab-item.active {
    color: #3b82f6;
    border-bottom-color: #3b82f6;
}
</style>
@endpush
