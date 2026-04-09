<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Perpustakaan Digital') - SMK Negeri 1 Mas Ubud</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-container">
        {{-- Sidebar --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo">
                    <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </div>
                <div class="sidebar-brand">
                    <h2>Perpustakaan</h2>
                    <p>SMK Negeri 1 Mas Ubud</p>
                </div>
                <button class="sidebar-close" id="sidebarClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <nav class="sidebar-nav">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-th-large"></i><span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i><span>Kategori</span>
                    </a>
                    <a href="{{ route('admin.buku.index') }}" class="nav-link {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                        <i class="fas fa-book"></i><span>Data Buku</span>
                    </a>
                    <a href="{{ route('admin.siswa.index') }}" class="nav-link {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i><span>Data Siswa</span>
                    </a>
                    <a href="{{ route('admin.kelas-jurusan.index') }}" class="nav-link {{ request()->routeIs('admin.kelas-jurusan.*') ? 'active' : '' }}">
                        <i class="fas fa-school"></i><span>Kelas & Jurusan</span>
                    </a>
                    <a href="{{ route('admin.peminjaman.index') }}" class="nav-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                        <i class="fas fa-exchange-alt"></i><span>Peminjaman</span>
                    </a>
                    <a href="{{ route('admin.denda.index') }}" class="nav-link {{ request()->routeIs('admin.denda.*') ? 'active' : '' }}">
                        <i class="fas fa-money-bill-wave"></i><span>Riwayat Denda</span>
                    </a>
                    <a href="{{ route('admin.trash.index') }}" class="nav-link {{ request()->routeIs('admin.trash.*') ? 'active' : '' }}">
                        <i class="fas fa-trash-alt"></i><span>Data Terhapus</span>
                    </a>
                    <a href="{{ route('admin.kunjungan.index') }}" class="nav-link {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-user"></i><span>Buku Tamu</span>
                    </a>
                    <a href="{{ route('admin.activity-log.index') }}" class="nav-link {{ request()->routeIs('admin.activity-log.*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list"></i><span>Log Aktivitas</span>
                    </a>
                @else
                    <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-th-large"></i><span>Dashboard</span>
                    </a>
                    <a href="{{ route('siswa.profile.index') }}" class="nav-link {{ request()->routeIs('siswa.profile.*') ? 'active' : '' }}">
                        <i class="fas fa-user"></i><span>Profil Saya</span>
                    </a>
                    <a href="{{ route('siswa.buku.index') }}" class="nav-link {{ request()->routeIs('siswa.buku.*') ? 'active' : '' }}">
                        <i class="fas fa-book"></i><span>Daftar Buku</span>
                    </a>
                    <a href="{{ route('siswa.peminjaman.index') }}" class="nav-link {{ request()->routeIs('siswa.peminjaman.*') ? 'active' : '' }}">
                        <i class="fas fa-history"></i><span>Riwayat Peminjaman</span>
                    </a>
                @endif
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    @if(!auth()->user()->isAdmin() && auth()->user()->siswa && auth()->user()->siswa->photo)
                        <div class="user-avatar" style="background: none; padding: 0;">
                            <img src="{{ asset('uploads/' . auth()->user()->siswa->photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                        </div>
                    @else
                        <div class="user-avatar">
                            {{ strtoupper(substr(auth()->user()->isAdmin() ? 'Admin' : auth()->user()->siswa->nama ?? 'U', 0, 1)) }}
                        </div>
                    @endif
                    <div class="user-details">
                        <span class="user-name">{{ auth()->user()->isAdmin() ? 'Administrator' : (auth()->user()->siswa->nama ?? 'User') }}</span>
                        <span class="user-role">{{ auth()->user()->isAdmin() ? auth()->user()->email : (auth()->user()->siswa->kelas ?? '') . ' - ' . (auth()->user()->siswa->jurusan ?? '') }}</span>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Overlay --}}
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        {{-- Main Content --}}
        <div class="main-content">
            <header class="main-header">
                <div class="header-left">
                    <button class="hamburger" id="hamburgerBtn">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="header-title">
                        <h1>@yield('page-title', 'Dashboard')</h1>
                        <p>@yield('page-subtitle', '')</p>
                    </div>
                </div>
                <div class="header-right">
                    <div class="header-profile" id="profileBtn">
                        @if(!auth()->user()->isAdmin() && auth()->user()->siswa && auth()->user()->siswa->photo)
                            <div class="profile-avatar" style="background: none; padding: 0;">
                                <img src="{{ asset('uploads/' . auth()->user()->siswa->photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                            </div>
                        @else
                            <div class="profile-avatar">
                                {{ strtoupper(substr(auth()->user()->isAdmin() ? 'A' : (auth()->user()->siswa->nama ?? 'U'), 0, 1)) }}
                            </div>
                        @endif
                        <span class="profile-name">{{ auth()->user()->isAdmin() ? 'Admin' : (auth()->user()->siswa->nama ?? 'User') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="profile-dropdown" id="profileDropdown">
                        <div class="dropdown-header">
                            @if(!auth()->user()->isAdmin() && auth()->user()->siswa && auth()->user()->siswa->photo)
                                <div class="dropdown-avatar" style="background: none; padding: 0;">
                                    <img src="{{ asset('uploads/' . auth()->user()->siswa->photo) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                </div>
                            @else
                                <div class="dropdown-avatar">
                                    {{ strtoupper(substr(auth()->user()->isAdmin() ? 'A' : (auth()->user()->siswa->nama ?? 'U'), 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <strong>{{ auth()->user()->isAdmin() ? 'Administrator' : (auth()->user()->siswa->nama ?? 'User') }}</strong>
                                <p>{{ auth()->user()->isAdmin() ? auth()->user()->email : 'Siswa' }}</p>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="content-area">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @if(session('success'))
    <script>
        Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session("success") }}',timer:2500,showConfirmButton:false});
    </script>
    @endif
    @if(session('error'))
    <script>
        Swal.fire({icon:'error',title:'Gagal!',text:'{{ session("error") }}'});
    </script>
    @endif
    @if($errors->any())
    <script>
        Swal.fire({icon:'error',title:'Validasi Gagal!',html:'{!! implode("<br>", $errors->all()) !!}'});
    </script>
    @endif
    @stack('scripts')
</body>
</html>
