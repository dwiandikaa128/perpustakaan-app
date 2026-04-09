@extends('layouts.app')
@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang di perpustakaan digital')

@section('content')
{{-- Hero Section --}}
@php
    $hour = (int) now()->timezone('Asia/Makassar')->format('H');
    if ($hour >= 5 && $hour < 11) { $greeting = 'Selamat Pagi'; $emoji = '🌅'; }
    elseif ($hour >= 11 && $hour < 15) { $greeting = 'Selamat Siang'; $emoji = '☀️'; }
    elseif ($hour >= 15 && $hour < 18) { $greeting = 'Selamat Sore'; $emoji = '🌤️'; }
    else { $greeting = 'Selamat Malam'; $emoji = '🌙'; }
    $namaDepan = explode(' ', $siswa->nama)[0];
@endphp
<div class="hero-section">
    <div class="hero-deco hero-deco-1"></div>
    <div class="hero-deco hero-deco-2"></div>
    <div class="hero-content">
        <p class="hero-greeting">{{ $greeting }} {{ $emoji }}</p>
        <h1 class="hero-title">Hai, {{ $namaDepan }}! Selamat Datang di Perpustakaan Digital</h1>
        <p class="hero-subtitle">Jelajahi koleksi buku, pinjam yang kamu butuhkan, dan kelola riwayat peminjaman dengan mudah.</p>
        <div class="hero-buttons">
            <a href="{{ route('siswa.buku.index') }}" class="btn btn-primary"><i class="fas fa-book-open"></i> Jelajahi Buku</a>
            <a href="{{ route('siswa.peminjaman.index') }}" class="btn btn-outline-white"><i class="fas fa-history"></i> Riwayat</a>
        </div>
    </div>
    <div class="hero-stats">
        <div class="hero-stat-item">
            <h4>{{ $totalPeminjaman }}</h4>
            <p>Buku Dibaca</p>
        </div>
        <div class="hero-stat-item">
            <h4>{{ $menungguPersetujuan }}</h4>
            <p>Menunggu Persetujuan</p>
        </div>
        <div class="hero-stat-item">
            <h4>{{ $sedangDipinjam }}</h4>
            <p>Sedang Dipinjam</p>
        </div>
        <div class="hero-stat-item">
            <h4>{{ $dikembalikan }}</h4>
            <p>Dikembalikan</p>
        </div>
    </div>
</div>

{{-- Alert Banners --}}
@if($dueToday->count() > 0)
<div class="alert-banner warning">
    <i class="fas fa-bell"></i>
    <span>Kamu punya {{ $dueToday->count() }} buku yang harus dikembalikan hari ini!</span>
</div>
@endif
@if($overdue->count() > 0)
<div class="alert-banner danger">
    <i class="fas fa-exclamation-triangle"></i>
    <span>Ada {{ $overdue->count() }} buku terlambat! Estimasi total denda: Rp {{ number_format($overdue->sum(fn($p) => intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) * ($dendaPerHari ?? 0)), 0, ',', '.') }}</span>
</div>
@endif

{{-- Stats Cards --}}
<div class="stats-grid mt-3">
    <div class="stat-card-gradient blue-gradient stagger-1" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Buku Dibaca</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalPeminjaman }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-book-reader"></i></div>
    </div>

    <div class="stat-card-gradient yellow-gradient stagger-2" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Menunggu</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $menungguPersetujuan }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-hourglass-half"></i></div>
    </div>

    <div class="stat-card-gradient purple-gradient stagger-3" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Dipinjam</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $sedangDipinjam }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-clock"></i></div>
    </div>

    <div class="stat-card-gradient green-gradient stagger-4" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Dikembalikan</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $dikembalikan }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-check-circle"></i></div>
    </div>

    <div class="stat-card-gradient blue-gradient stagger-5" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white; background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Buku Populer</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $bukuPopuler->count() }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-fire"></i></div>
    </div>

    <div class="stat-card-gradient red-gradient stagger-5" style="border-radius: 16px; padding: 24px; position: relative; overflow: hidden; color: white;">
        <div style="position: relative; z-index: 2;">
            <p style="margin: 0; font-size: 14px; font-weight: 500; opacity: 0.9; text-transform: uppercase; letter-spacing: 0.5px;">Kasus Denda</p>
            <h3 style="margin: 5px 0 0; font-size: 36px; font-weight: 800; line-height: 1;">{{ $totalDenda }}</h3>
        </div>
        <div class="stat-icon-float"><i class="fas fa-exclamation-circle"></i></div>
    </div>
</div>

<div class="two-col-grid">
    {{-- Profile Card --}}
    <div class="profile-card">
        <div class="profile-card-top" style="display: flex; flex-direction: column; align-items: center;">
            @if($siswa->photo)
                <div class="profile-big-avatar" style="background: none; padding: 0; border: 4px solid rgba(255,255,255,0.8); overflow: hidden; width: 120px; height: 120px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                    <img src="{{ asset('uploads/' . $siswa->photo) }}" alt="Profile Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                </div>
            @else
                <div class="profile-big-avatar" style="width: 120px; height: 120px; font-size: 3.5rem;">{{ strtoupper(substr($siswa->nama, 0, 1)) }}</div>
            @endif
            <h3 style="margin-top: 10px; text-align: center;">{{ $siswa->nama }}</h3>
            <a href="{{ route('siswa.profile.index') }}" class="btn btn-sm btn-outline-white mt-2" style="border-radius: 20px; font-size: 0.85rem;"><i class="fas fa-user-edit"></i> Edit Profil</a>
        </div>
        <div class="profile-card-body">
            <div class="profile-details">
                <div class="profile-detail-item">
                    <i class="fas fa-id-card"></i>
                    <div>
                        <span class="detail-label">NIS</span>
                        <span class="detail-value">{{ $siswa->nis }}</span>
                    </div>
                </div>
                <div class="profile-detail-item">
                    <i class="fas fa-fingerprint"></i>
                    <div>
                        <span class="detail-label">NISN</span>
                        <span class="detail-value">{{ $siswa->nisn }}</span>
                    </div>
                </div>
                <div class="profile-detail-item">
                    <i class="fas fa-graduation-cap"></i>
                    <div>
                        <span class="detail-label">Kelas</span>
                        <span class="detail-value">{{ $siswa->kelas }}</span>
                    </div>
                </div>
                <div class="profile-detail-item">
                    <i class="fas fa-laptop-code"></i>
                    <div>
                        <span class="detail-label">Jurusan</span>
                        <span class="detail-value">{{ $siswa->jurusan }}</span>
                    </div>
                </div>
                @if($siswa->alamat)
                <div class="profile-detail-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <span class="detail-label">Alamat</span>
                        <span class="detail-value">{{ $siswa->alamat }}</span>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Buku Terpopuler --}}
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-fire"></i> Buku Terpopuler</h3></div>
        @forelse($bukuPopuler as $idx => $bp)
        <a href="{{ route('siswa.buku.index', ['search' => $bp->judul, 'detail' => $bp->id]) }}" class="popular-book-card mb-1" style="text-decoration: none; color: inherit; cursor: pointer;">
            <span class="ranking-badge">
                @if($idx === 0) 🏆
                @elseif($idx === 1) 🥈
                @else 🥉
                @endif
            </span>
            <div class="popular-book-info">
                <h4>#{{ $idx + 1 }} {{ $bp->judul }}</h4>
                <p>{{ $bp->penulis }} &middot; Dipinjam {{ $bp->peminjaman_count }} kali</p>
            </div>
        </a>
        @empty
        <p class="text-muted">Belum ada data.</p>
        @endforelse
    </div>
</div>

{{-- Panduan & Denda --}}
<div class="two-col-grid mt-2">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-clipboard-list"></i> Panduan Peminjaman</h3></div>
        @php $panduanList = $panduan ? json_decode($panduan->content, true) : []; @endphp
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
        <div class="card-header"><h3><i class="fas fa-money-bill-wave"></i> Informasi Denda</h3></div>
        @php $dendaInfo = $denda ? json_decode($denda->content, true) : []; @endphp
        <div class="info-box pink">
            <h4><i class="fas fa-clock"></i> Keterlambatan</h4>
            <p>{{ $dendaInfo['keterlambatan'] ?? 'Rp 20.000 per hari keterlambatan' }}</p>
        </div>
        <div class="info-box orange">
            <h4><i class="fas fa-exclamation-triangle"></i> Hilang / Rusak</h4>
            <p>{{ $dendaInfo['hilang'] ?? 'Ganti sesuai harga buku' }}</p>
        </div>
    </div>
</div>

{{-- Panduan Notifikasi Telegram --}}
<div class="card mt-2" id="telegram-guide">
    <div class="card-header" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;">
        <h3><i class="fab fa-telegram" style="color: #0088cc;"></i> Panduan Notifikasi Telegram</h3>
        @if($siswa->telegram_id)
            <span class="badge" style="background: #10b981; color: white; font-size: 0.80rem; padding: 6px 14px; border-radius: 20px;"><i class="fas fa-check-circle"></i> Notifikasi Aktif</span>
        @else
            <span class="badge" style="background: #f59e0b; color: white; font-size: 0.80rem; padding: 6px 14px; border-radius: 20px;"><i class="fas fa-exclamation-circle"></i> Belum Aktif</span>
        @endif
    </div>
    <div style="padding: 1.5rem;">
        <div style="background: linear-gradient(135deg, #e0f2fe, #f0f9ff); border-radius: 12px; padding: 1.25rem; margin-bottom: 1.25rem; border: 1px solid #bae6fd;">
            <p style="margin: 0; color: #0369a1; font-size: 0.92rem; line-height: 1.7;">
                <i class="fas fa-bell" style="color: #0088cc; margin-right: 5px;"></i>
                Aktifkan notifikasi Telegram untuk mendapatkan <strong>pemberitahuan otomatis</strong> saat meminjam buku, pengingat batas pengembalian, dan konfirmasi pengembalian langsung ke akun Telegram kamu!
            </p>
        </div>

        <h4 style="font-weight: 700; color: #1f2937; margin-bottom: 1rem; font-size: 1rem;">
            <i class="fas fa-list-ol" style="color: #3b82f6;"></i> Langkah-langkah Mengaktifkan:
        </h4>

        <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 1.5rem;">
            {{-- Step 1 --}}
            <div style="display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                <div style="min-width: 36px; height: 36px; background: linear-gradient(135deg, #0088cc, #00a8e8); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.95rem; box-shadow: 0 2px 8px rgba(0,136,204,0.3);">1</div>
                <div>
                    <strong style="color: #1e293b; font-size: 0.93rem;">Buka Bot Telegram Perpustakaan</strong>
                    <p style="margin: 4px 0 8px; color: #64748b; font-size: 0.85rem; line-height: 1.5;">Klik tombol di bawah untuk membuka bot perpustakaan di Telegram:</p>
                    <a href="https://t.me/Perpustakaan_stikmas_bot" target="_blank" rel="noopener noreferrer" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #0088cc, #00a8e8); color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; box-shadow: 0 2px 8px rgba(0,136,204,0.3); transition: all 0.2s;">
                        <i class="fab fa-telegram" style="font-size: 1.1rem;"></i> Buka @Perpustakaan_stikmas_bot
                    </a>
                </div>
            </div>

            {{-- Step 2 --}}
            <div style="display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                <div style="min-width: 36px; height: 36px; background: linear-gradient(135deg, #0088cc, #00a8e8); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.95rem; box-shadow: 0 2px 8px rgba(0,136,204,0.3);">2</div>
                <div>
                    <strong style="color: #1e293b; font-size: 0.93rem;">Klik Tombol "Start" / "Mulai"</strong>
                    <p style="margin: 4px 0 0; color: #64748b; font-size: 0.85rem; line-height: 1.5;">Setelah membuka bot di Telegram, klik tombol <strong style="color: #0088cc;">Start</strong> atau <strong style="color: #0088cc;">Mulai</strong> di bagian bawah chat untuk mengaktifkan bot.</p>
                </div>
            </div>

            {{-- Step 3 --}}
            <div style="display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                <div style="min-width: 36px; height: 36px; background: linear-gradient(135deg, #0088cc, #00a8e8); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.95rem; box-shadow: 0 2px 8px rgba(0,136,204,0.3);">3</div>
                <div>
                    <strong style="color: #1e293b; font-size: 0.93rem;">Dapatkan Chat ID Kamu</strong>
                    <p style="margin: 4px 0 0; color: #64748b; font-size: 0.85rem; line-height: 1.5;">Buka bot <strong style="color: #0088cc;">@userinfobot</strong> di Telegram, klik <strong>Start</strong>, lalu salin angka <strong>Chat ID</strong> yang diberikan oleh bot.</p>
                </div>
            </div>

            {{-- Step 4 --}}
            <div style="display: flex; align-items: flex-start; gap: 14px; padding: 14px 16px; background: #f8fafc; border-radius: 10px; border: 1px solid #e2e8f0;">
                <div style="min-width: 36px; height: 36px; background: linear-gradient(135deg, #0088cc, #00a8e8); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.95rem; box-shadow: 0 2px 8px rgba(0,136,204,0.3);">4</div>
                <div>
                    <strong style="color: #1e293b; font-size: 0.93rem;">Simpan Chat ID di Profil</strong>
                    <p style="margin: 4px 0 8px; color: #64748b; font-size: 0.85rem; line-height: 1.5;">Buka halaman <strong>Edit Profil</strong>, masukkan Chat ID di kolom Telegram, lalu klik <strong>Simpan</strong>.</p>
                    <a href="{{ route('siswa.profile.index') }}" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #3b82f6, #6366f1); color: white; padding: 8px 18px; border-radius: 8px; text-decoration: none; font-size: 0.88rem; font-weight: 600; box-shadow: 0 2px 8px rgba(99,102,241,0.3); transition: all 0.2s;">
                        <i class="fas fa-user-edit"></i> Buka Edit Profil
                    </a>
                </div>
            </div>
        </div>

        {{-- Info jenis notifikasi --}}
        <div style="background: linear-gradient(135deg, #f0fdf4, #ecfdf5); border-radius: 12px; padding: 1rem 1.25rem; border: 1px solid #bbf7d0;">
            <h5 style="font-weight: 700; color: #166534; margin: 0 0 8px; font-size: 0.9rem;"><i class="fas fa-paper-plane" style="margin-right: 5px;"></i> Notifikasi yang Akan Kamu Terima:</h5>
            <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                <span style="display: inline-flex; align-items: center; gap: 5px; background: white; padding: 6px 12px; border-radius: 8px; font-size: 0.82rem; color: #15803d; border: 1px solid #bbf7d0;">
                    <i class="fas fa-book"></i> Konfirmasi Peminjaman
                </span>
                <span style="display: inline-flex; align-items: center; gap: 5px; background: white; padding: 6px 12px; border-radius: 8px; font-size: 0.82rem; color: #15803d; border: 1px solid #bbf7d0;">
                    <i class="fas fa-bell"></i> Pengingat Batas Kembali
                </span>
                <span style="display: inline-flex; align-items: center; gap: 5px; background: white; padding: 6px 12px; border-radius: 8px; font-size: 0.82rem; color: #15803d; border: 1px solid #bbf7d0;">
                    <i class="fas fa-check-double"></i> Konfirmasi Pengembalian
                </span>
            </div>
        </div>
    </div>
</div>

{{-- Sedang Dipinjam & Aktivitas --}}
<div class="two-col-grid mt-2">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-book-open"></i> Sedang Dipinjam</h3></div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Buku</th><th>Tenggat</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($peminjamanAktif as $pa)
                    <tr>
                        <td>{{ $pa->buku->judul ?? '-' }}</td>
                        <td>{{ $pa->tanggal_batas_kembali->format('d M Y') }}</td>
                        <td>
                            @if($pa->tanggal_batas_kembali->lt(today()))
                                <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Terlambat</span>
                            @elseif($pa->tanggal_batas_kembali->isToday())
                                <span class="badge badge-gradient-orange"><i class="fas fa-bell"></i> Hari Ini</span>
                            @else
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> Dipinjam</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="text-center text-muted">Tidak ada buku yang sedang dipinjam.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-history"></i> Aktivitas Terakhir</h3></div>
        <div class="table-responsive">
            <table class="data-table">
                <thead><tr><th>Buku</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($aktivitasTerakhir as $at)
                    <tr>
                        <td>{{ $at->buku->judul ?? '-' }}</td>
                        <td>
                            @if($at->status === 'pending')
                                <span class="badge" style="background: linear-gradient(135deg, #f59e0b, #f97316); color: white;"><i class="fas fa-hourglass-half"></i> Menunggu Persetujuan</span>
                            @elseif($at->status === 'ditolak')
                                <span class="badge badge-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
                            @elseif($at->status === 'dipinjam')
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> Dipinjam</span>
                            @else
                                <span class="badge badge-success"><i class="fas fa-check"></i> Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="2" class="text-center text-muted">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Why Choose Us --}}
<div class="card mt-3">
    <div class="card-header"><h3><i class="fas fa-star"></i> Kenapa Memilih Perpustakaan Digital Kami?</h3></div>
    <div class="three-col-grid">
        <div class="feature-card">
            <div class="feature-icon" style="background:#dbeafe;color:#3b82f6"><i class="fas fa-clock"></i></div>
            <h4>Akses 24/7</h4>
            <p>Akses perpustakaan kapan saja dan di mana saja tanpa batasan waktu.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#d1fae5;color:#10b981"><i class="fas fa-book"></i></div>
            <h4>Koleksi Lengkap</h4>
            <p>Ribuan judul buku dari berbagai kategori tersedia untuk dipinjam.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon" style="background:#dbeafe;color:#1e40af"><i class="fas fa-bolt"></i></div>
            <h4>Mudah & Cepat</h4>
            <p>Proses peminjaman yang cepat dan mudah hanya dengan beberapa klik.</p>
        </div>
    </div>
</div>

{{-- Footer --}}
<div class="page-footer mt-3">
    <div class="footer-grid">
        <div class="footer-col">
            <div class="footer-brand">📚 Perpus Digital</div>
            <p>Sistem perpustakaan digital modern untuk SMK Negeri 1 Mas Ubud. Memudahkan akses dan pengelolaan koleksi buku sekolah.</p>
        </div>
        <div class="footer-col">
            <h4>Navigasi</h4>
            <a href="{{ route('siswa.dashboard') }}">Dashboard</a>
            <a href="{{ route('siswa.buku.index') }}">Daftar Buku</a>
            <a href="{{ route('siswa.peminjaman.index') }}">Riwayat Peminjaman</a>
        </div>
        <div class="footer-col">
            <h4>Kategori Populer</h4>
            <p>Pemrograman</p>
            <p>Sains</p>
            <p>Matematika</p>
        </div>
        <div class="footer-col">
            <h4>Bantuan</h4>
            <p>Hubungi Pustakawan</p>
            <p>FAQ</p>
            <p>Panduan Penggunaan</p>
        </div>
    </div>
    <div class="footer-bottom">
        &copy; {{ date('Y') }} Perpustakaan Digital SMK Negeri 1 Mas Ubud. All rights reserved.
    </div>
</div>
@endsection

@push('scripts')
@if($overdue->count() > 0 || $dueToday->count() > 0)
<script>
document.addEventListener('DOMContentLoaded', function() {
    @if($overdue->count() > 0)
    Swal.fire({
        icon: 'warning',
        title: 'Buku Terlambat!',
        html: 'Kamu punya <strong>{{ $overdue->count() }}</strong> buku yang terlambat dikembalikan.<br>Estimasi denda: <strong class="text-danger">Rp {{ number_format($overdue->sum(fn($p) => intval(abs(now()->diffInDays($p->tanggal_batas_kembali))) * ($dendaPerHari ?? 0)), 0, ",", ".") }}</strong>',
        confirmButtonColor: '#3b82f6'
    });
    @elseif($dueToday->count() > 0)
    Swal.fire({
        icon: 'info',
        title: 'Batas Pengembalian Hari Ini',
        html: 'Kamu punya <strong>{{ $dueToday->count() }}</strong> buku yang harus dikembalikan hari ini.',
        confirmButtonColor: '#3b82f6'
    });
    @endif
});
</script>
@endif
@endpush
