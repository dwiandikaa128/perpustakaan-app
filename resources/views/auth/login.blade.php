<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Judul Header pada tab perambah web page -->
    <title>Login - Perpustakaan Digital SMK Negeri 1 Mas Ubud</title>
    <!-- Menambahkan sumber import huruf font Poppins & Inter dari Google Server -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Link pendukung penggunaan simbol ikon visual -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Link eksternal pendukung Pop Up canggih -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Memanggil file css internal library yang berada pada public path nya -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<!-- Komponen Background CSS di selipkan pada inline Style body cover dan fixed background -->
<body class="login-body" style="background: url('{{ asset('images/login-bg.jpg') }}') center/cover no-repeat fixed; position: relative;">
    
    <!-- Menambahkan unsur gradasi transparan atau backdrop / overlay gelap pada container / wall loginnya -->
    <div style="position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:0;"></div>
    
    <!-- Bagian inti / box Putih Form Utama nya -->
    <div class="login-container" style="position:relative;z-index:1;">
        {{-- Left Panel: Berisikan hiasan tulisan pembuka, logo dan merk sekolah --}}
        <div class="login-left">
            <div class="login-left-content">
                <div class="login-logo">
                    <!-- Me render gambar logo png dengan custom width html -->
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo SMK Negeri 1 Mas Ubud" style="width: 160px; height: auto;">
                </div>
                <h1>Perpustakaan Digital</h1>
                <p class="login-subtitle">SMK Negeri 1 Mas Ubud</p>
                <p class="login-desc">Sistem manajemen perpustakaan modern untuk memudahkan akses dan pengelolaan koleksi buku sekolah.</p>
            </div>
        </div>

        {{-- Right Panel: Panel pengisian otentikasi User / Form Area Inputan --}}
        <div class="login-right">
            <div class="login-form-wrapper">
                <h2>Selamat Datang!</h2>
                <p class="login-form-subtitle">Silakan masuk untuk melanjutkan</p>

                <!-- Tabs: Opsi penyesuaian Role yang akan masuk ke perpus / Toggle Role -->
                <div class="login-tabs">
                    <!-- Jika mode Siswa (Default Aktif) akan diberi kelas 'active' -->
                    <button class="login-tab active" data-tab="siswa" id="tabSiswa">
                        <i class="fas fa-user-graduate"></i> Login Siswa
                    </button>
                    <!-- Mode login admin -->
                    <button class="login-tab" data-tab="admin" id="tabAdmin">
                        <i class="fas fa-user-shield"></i> Login Admin
                    </button>
                </div>

                {{-- FORM AUTH KHUSUS SISWA --}}
                {{-- Form akan melemparkan POST HTTP request ke rute laravel -> "route('login.siswa')" --}}
                <form class="login-form active" id="formSiswa" method="POST" action="{{ route('login.siswa') }}">
                    <!-- Blade direktif perlindungan keamanan CSRF lintas origin -->
                    @csrf
                    
                    <div class="form-group">
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <!-- Pengguna siswa disuruh memasukan masukan input nama lengkapnya -->
                            <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon">
                            <i class="fas fa-id-card"></i>
                            <!-- Input NIS dengan tipe Text -->
                            <input type="text" name="nis" placeholder="NIS (Nomor Induk Siswa)" value="{{ old('nis') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon">
                            <i class="fas fa-key"></i>
                            <!-- Input NISN dengan format yang tak terlihat pada layar (Bintang2/Password) krn berfungsi sbgg sandi -->
                            <input type="password" name="nisn" id="nisnInput" placeholder="Password" required>
                            
                            <!-- Aksi js memunculkan/menutup karakter sandi pass -->
                            <button type="button" class="password-toggle" onclick="togglePassword('nisnInput', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Checkbox Ingat Saya -->
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="rememberSiswa">
                            <span class="checkmark"></span>
                            Ingat Saya
                        </label>
                    </div>

                    <!-- Eksekusi penghentian pendaftaran -->
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Masuk sebagai Siswa
                    </button>
                </form>

                {{-- FORM AUTH KHUSUS ADMIN --}}
                {{-- Hanya nampak pada layar bila tabAdmin dipencet, lalu POST lemparan requestnya dipisah via "login.admin" --}}
                <form class="login-form" id="formAdmin" method="POST" action="{{ route('login.admin') }}">
                    <!-- CSRF pengaman input admin -->
                    @csrf
                    
                    <div class="form-group">
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <!-- Email masukan tipe HTML5 (Ada check simbol @ dll) -->
                            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" id="adminPasswordInput" placeholder="Password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('adminPasswordInput', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Checkbox Ingat Saya -->
                    <div class="form-group" style="margin-bottom: 8px;">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" id="rememberAdmin">
                            <span class="checkmark"></span>
                            Ingat Saya
                        </label>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Masuk sebagai Admin
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- SCRIPT IN-LINE (Logic interaksi form ui saja) -->
    <script>
        // Tab switching (Logic Pemilahan Menu Role antara Siswa vs Admin)
        document.querySelectorAll('.login-tab').forEach(tab => {
            // Ketika salah satu mode Tab disentuh / Klik:
            tab.addEventListener('click', function() {
                // Menghilangkan attribut aktif di seluruh komponen Menu dan Area Form nya / Reset Ke Awal Putih Polos
                document.querySelectorAll('.login-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.login-form').forEach(f => f.classList.remove('active'));
                
                // Menyalakan lampu status tab tombol ini 
                this.classList.add('active');
                
                // Me-Render / Memperlihatkan form container khusus untuk id sesuai tab referensi data-set
                document.getElementById('form' + this.dataset.tab.charAt(0).toUpperCase() + this.dataset.tab.slice(1)).classList.add('active');
            });
        });

        // Toggle untuk Icon Mata Mengintip Password Input Input Type
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            
            if (input.type === 'password') {
                // Berubah dari bintang-bintang menjadi tulisan teks polos (Plain) terbuka
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                // Berubah sebaliknya 
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>

    {{-- Notifikasi bila Login/Proses autentifikasi berhasil akan keluar pop sweet alert success --}}
    @if(session('success'))
    <script>Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session("success") }}',timer:2500,showConfirmButton:false});</script>
    @endif
    
    {{-- Notifikasi peringatan bila email/sandi error / salah format maka pop up kemerahan (Error Session) akan ditebar js swal nya --}}
    @if(session('error'))
    <script>Swal.fire({icon:'error',title:'Gagal!',text:'{{ session("error") }}'});</script>
    @endif
</body>
</html>
