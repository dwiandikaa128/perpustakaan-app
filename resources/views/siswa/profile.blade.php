@extends('layouts.app')
@section('title', 'Profil Saya')
@section('page-title', 'Pengaturan Profil')
@section('page-subtitle', 'Perbarui foto, nama, dan kredensial akses kamu')

@section('content')
<div class="card" style="border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 16px; overflow: hidden; max-width: 800px; margin: 0 auto;">
    
    <!-- Bagian Header & Foto Profil -->
    <div style="background: var(--gradient-primary); padding: 3rem 2rem 5rem; text-align: center; position: relative;">
        <!-- Container Foto Profil dipindah ke tengah menimpa batas -->
    </div>
    
    <div class="card-body" style="padding: 0 2rem 2rem; position: relative;">
        
        <!-- Foto Profil Overlay -->
        <div style="display: flex; flex-direction: column; align-items: center; margin-top: -80px; margin-bottom: 2rem;">
            <div class="profile-preview-container" style="position: relative; width: 160px; height: 160px;">
                <label for="photoInput" style="cursor: pointer; display: block; width: 100%; height: 100%;">
                    @if($siswa->photo)
                        <img src="{{ asset('uploads/' . $siswa->photo) }}" alt="Profile Photo" id="photoPreviewDisplay" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%; box-shadow: 0 8px 20px rgba(0,0,0,0.15); border: 4px solid white; background: white;">
                        <img src="" alt="Profile Photo" id="photoPreviewDisplay2" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 50%; box-shadow: 0 8px 20px rgba(0,0,0,0.15); border: 4px solid white; background: white;">
                    @else
                        <div id="placeholderPreviewDisplay" style="width: 100%; height: 100%; border-radius: 50%; background: #fff; color: var(--primary-color, #4e73df); display: flex; align-items: center; justify-content: center; font-size: 4rem; font-weight: bold; box-shadow: 0 8px 20px rgba(0,0,0,0.15); border: 4px solid white; background: white; cursor: pointer;">
                            {{ strtoupper(substr($siswa->nama, 0, 1)) }}
                        </div>
                        <img src="" alt="Profile Photo" id="photoPreviewDisplay2" style="display: none; width: 100%; height: 100%; object-fit: cover; border-radius: 50%; box-shadow: 0 8px 20px rgba(0,0,0,0.15); border: 4px solid white; background: white;">
                    @endif
                    <div class="btn btn-primary" style="position: absolute; bottom: 0; right: 0; border-radius: 50%; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; cursor: pointer; border: 3px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: transform 0.2s; background-color: #3b82f6 !important; color: white !important;">
                        <i class="fas fa-camera"></i>
                    </div>
                </label>
            </div>
            <p class="text-muted mt-2 mb-0" style="font-size: 0.8rem; opacity: 0.8;">Format: JPG/PNG, Maks. 4MB</p>
        </div>

        <form action="{{ route('siswa.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
            @csrf
            @method('PUT')
            
            <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/jpg" style="display: none;" onchange="previewImage(this)">

            <h4 style="margin-bottom: 1.5rem; color: #1f2937; font-weight: 700; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px;">
                <i class="fas fa-user-edit text-primary me-2"></i> Informasi Personal
            </h4>

            <!-- Baris 1: Nama Lengkap & NIS -->
            <div style="display: flex; gap: 20px; margin-bottom: 1.5rem;">
                <div style="flex: 1;">
                    <label for="nama" style="font-weight: 600; color: #374151; font-size: 0.95rem; display: block; margin-bottom: 8px;">Nama Lengkap</label>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fas fa-user" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #6b7280; font-size: 1.1rem;"></i>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $siswa->nama) }}" required maxlength="50" placeholder="Masukkan Nama Lengkap" style="padding-left: 48px; border-radius: 10px; height: 50px; border: 1px solid #d1d5db; background: #f9fafb; transition: all 0.3s;" onfocus="this.style.background='#fff'; this.style.borderColor='var(--primary-color)';" onblur="this.style.background='#f9fafb'; this.style.borderColor='#d1d5db';">
                    </div>
                    @error('nama')
                        <span class="text-danger mt-1 d-block" style="font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
                
                <div style="flex: 1;">
                    <label for="nis" style="font-weight: 600; color: #374151; font-size: 0.95rem; display: block; margin-bottom: 8px;">Nomor Induk Siswa (NIS)</label>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fas fa-id-card" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #6b7280; font-size: 1.1rem;"></i>
                        <input type="text" name="nis" id="nis" class="form-control" value="{{ old('nis', $siswa->nis) }}" required maxlength="4" minlength="4" pattern="[0-9]{4}" inputmode="numeric" oninput="this.value=this.value.replace(/[^0-9]/g,'')" title="NIS harus 4 digit angka" placeholder="4 digit angka" style="padding-left: 48px; border-radius: 10px; height: 50px; border: 1px solid #d1d5db; background: #f9fafb; transition: all 0.3s;" onfocus="this.style.background='#fff'; this.style.borderColor='var(--primary-color)';" onblur="this.style.background='#f9fafb'; this.style.borderColor='#d1d5db';">
                    </div>
                    @error('nis')
                        <span class="text-danger mt-1 d-block" style="font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Baris 2: NISN, Kelas, Jurusan -->
            <div style="display: flex; gap: 20px; margin-bottom: 1.5rem;">
                <div style="flex: 2;">
                    <label for="nisn" style="font-weight: 600; color: #374151; font-size: 0.95rem; display: flex; align-items: center; justify-content: flex-start; gap: 10px; margin-bottom: 8px;">
                        <span>NISN</span> <span class="badge badge-danger" style="font-weight: normal; font-size: 0.70rem; padding: 4px 8px; border-radius: 12px;"><i class="fas fa-lock text-white"></i> Otomatis ubah Password</span>
                    </label>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fas fa-fingerprint" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #6b7280; font-size: 1.1rem;"></i>
                        <input type="text" name="nisn" id="nisn" class="form-control" value="{{ old('nisn', $siswa->nisn) }}" required placeholder="NIS Nasional (NISN)" style="padding-left: 48px; border-radius: 10px; height: 50px; border: 1px solid #d1d5db; background: #f9fafb; transition: all 0.3s;" onfocus="this.style.background='#fff'; this.style.borderColor='var(--primary-color)';" onblur="this.style.background='#f9fafb'; this.style.borderColor='#d1d5db';">
                    </div>
                    @error('nisn')
                        <span class="text-danger mt-1 d-block" style="font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div style="flex: 1;">
                    <label style="font-weight: 600; color: #374151; font-size: 0.95rem; display: block; margin-bottom: 8px;">Kelas <span class="text-muted font-weight-normal" style="font-size: 0.8rem;">(Terkunci)</span></label>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fas fa-graduation-cap" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1.1rem;"></i>
                        <input type="text" class="form-control" value="{{ $siswa->kelas }}" disabled style="padding-left: 48px; border-radius: 10px; height: 50px; background-color: #f3f4f6; color: #6b7280; cursor: not-allowed; border: 1px solid #e5e7eb; width: 100%; box-sizing: border-box;">
                    </div>
                </div>

                <div style="flex: 1;">
                    <label style="font-weight: 600; color: #374151; font-size: 0.95rem; display: block; margin-bottom: 8px;">Jurusan <span class="text-muted font-weight-normal" style="font-size: 0.8rem;">(Terkunci)</span></label>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fas fa-laptop-code" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 1.1rem;"></i>
                        <input type="text" class="form-control" value="{{ $siswa->jurusan }}" disabled style="padding-left: 48px; border-radius: 10px; height: 50px; background-color: #f3f4f6; color: #6b7280; cursor: not-allowed; border: 1px solid #e5e7eb; width: 100%; box-sizing: border-box;">
                    </div>
                </div>
            </div>

            <!-- Baris 3: Telegram Chat ID -->
            <h4 style="margin-bottom: 1.5rem; color: #1f2937; font-weight: 700; font-size: 1.1rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 10px;">
                <i class="fab fa-telegram text-primary me-2" style="color: #0088cc !important;"></i> Notifikasi Telegram
            </h4>
            <div style="display: flex; gap: 20px; margin-bottom: 2rem;">
                <div style="flex: 1;">
                    <label for="telegram_id" style="font-weight: 600; color: #374151; font-size: 0.95rem; display: flex; align-items: center; gap: 10px; margin-bottom: 8px;">
                        <span>Telegram Chat ID</span>
                        @if($siswa->telegram_id)
                            <span class="badge" style="background: #10b981; color: white; font-weight: normal; font-size: 0.70rem; padding: 4px 8px; border-radius: 12px;"><i class="fas fa-check-circle"></i> Terhubung</span>
                        @else
                            <span class="badge" style="background: #f59e0b; color: white; font-weight: normal; font-size: 0.70rem; padding: 4px 8px; border-radius: 12px;"><i class="fas fa-info-circle"></i> Belum diisi</span>
                        @endif
                    </label>
                    <div class="input-with-icon" style="position: relative;">
                        <i class="fab fa-telegram" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #0088cc; font-size: 1.2rem;"></i>
                        <input type="text" name="telegram_id" id="telegram_id" class="form-control" value="{{ old('telegram_id', $siswa->telegram_id) }}" placeholder="Masukkan Chat ID Telegram kamu" style="padding-left: 48px; border-radius: 10px; height: 50px; border: 1px solid #d1d5db; background: #f9fafb; transition: all 0.3s;" onfocus="this.style.background='#fff'; this.style.borderColor='#0088cc';" onblur="this.style.background='#f9fafb'; this.style.borderColor='#d1d5db';">
                    </div>
                    @error('telegram_id')
                        <span class="text-danger mt-1 d-block" style="font-size: 0.85rem;"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                    @enderror
                    <div style="margin-top: 10px; padding: 12px 16px; background: linear-gradient(135deg, #eff6ff, #f0f9ff); border-radius: 10px; border: 1px solid #bfdbfe;">
                        <p style="font-size: 0.82rem; color: #1e40af; margin: 0; line-height: 1.6;">
                            <i class="fas fa-lightbulb" style="color: #f59e0b;"></i> <strong>Cara mengaktifkan notifikasi:</strong><br>
                            1. Buka bot <a href="https://t.me/Perpustakaan_stikmas_bot" target="_blank" rel="noopener noreferrer" style="color: #0088cc; font-weight: 600; text-decoration: none;">@Perpustakaan_stikmas_bot</a> di Telegram<br>
                            2. Klik <strong>Start</strong> / <strong>Mulai</strong> untuk mengaktifkan bot<br>
                            3. Buka bot <strong>@userinfobot</strong>, klik <strong>Start</strong>, salin <strong>Chat ID</strong> kamu<br>
                            4. Tempel Chat ID di kolom di atas, lalu klik <strong>Simpan</strong>
                        </p>
                    </div>
                </div>
            </div>

            <div class="form-footer" style="display: flex; justify-content: flex-end; align-items: center; gap: 15px; border-top: 1px dashed #e5e7eb; padding-top: 1.5rem; margin-top: 1rem;">
                <a href="{{ route('siswa.dashboard') }}" class="btn btn-outline-secondary" style="border-radius: 10px; padding: 0.6rem 1.5rem; font-weight: 600; border: 1px solid #d1d5db; color: #4b5563;"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                <button type="submit" class="btn btn-primary" style="border-radius: 10px; padding: 0.6rem 1.75rem; font-weight: 600; background-color: #3b82f6 !important; color: white !important; border: none; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function(e) {
                var photoPreview1 = document.getElementById('photoPreviewDisplay');
                var photoPreview2 = document.getElementById('photoPreviewDisplay2');
                var placeholderPreview = document.getElementById('placeholderPreviewDisplay');

                if (placeholderPreview) {
                    placeholderPreview.style.display = 'none';
                }
                
                if (photoPreview1) {
                    photoPreview1.style.display = 'none'; // hide the original if updating
                }

                if (photoPreview2) {
                    photoPreview2.style.display = 'block';
                    photoPreview2.src = e.target.result;
                }
                
                // Animasi kecil saat di update
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Foto siap disimpan. Jangan lupa tekan "Simpan".',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                });
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '<span style="color: #10b981; font-weight: bold;">Profil Diperbarui!</span>',
                html: '<span style="color: #4b5563;">Data profil dan kredensial kamu telah berhasil disimpan ke sistem.</span>',
                showConfirmButton: true,
                confirmButtonText: '<i class="fas fa-check"></i> Mengerti, Lanjutkan',
                confirmButtonColor: '#3b82f6',
                background: '#ffffff',
                backdrop: `rgba(15, 23, 42, 0.6)`,
                customClass: {
                    popup: 'swal-premium',
                    confirmButton: 'btn btn-primary px-4 py-2'
                },
                showClass: {
                    popup: 'animate__animated animate__fadeInDown animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__zoomOut animate__faster'
                }
            });
        });
    @endif
</script>
@endpush
