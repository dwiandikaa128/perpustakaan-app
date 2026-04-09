<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - SMK Negeri 1 Mas Ubud</title>
    <meta name="description" content="Sistem perpustakaan digital modern SMK Negeri 1 Mas Ubud. Kelola peminjaman buku dengan mudah, cepat, dan efisien.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ===== Reset & Base ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            background: #030712;
            color: #f8fafc;
            line-height: 1.6;
            overflow-x: hidden;
        }
        a { text-decoration: none; color: inherit; }
        img { max-width: 100%; height: auto; }

        /* ===== Background Effects ===== */
        .bg-glow {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .bg-glow::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            top: -150px; left: -100px;
            background: radial-gradient(circle, rgba(59,130,246,0.08) 0%, transparent 70%);
            border-radius: 50%;
            animation: glowPulse 8s ease-in-out infinite;
        }
        .bg-glow::after {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            bottom: -100px; right: -100px;
            background: radial-gradient(circle, rgba(139,92,246,0.06) 0%, transparent 70%);
            border-radius: 50%;
            animation: glowPulse 10s ease-in-out infinite reverse;
        }

        /* ===== Navbar ===== */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
            padding: 20px 0;
            transition: all 0.4s ease;
        }
        .navbar.scrolled {
            background: rgba(3,7,18,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 14px 0;
        }
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .nav-brand img {
            width: 44px; height: 44px;
            filter: drop-shadow(0 2px 8px rgba(59,130,246,0.3));
        }
        .nav-brand-text h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.3px;
        }
        .nav-brand-text p {
            font-size: 11px;
            opacity: 0.5;
            font-weight: 400;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 36px;
        }
        .nav-links a {
            font-size: 14px;
            font-weight: 500;
            color: rgba(255,255,255,0.65);
            transition: color 0.3s;
            position: relative;
        }
        .nav-links a:hover { color: #fff; }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0;
            width: 0; height: 2px;
            background: #3b82f6;
            border-radius: 2px;
            transition: width 0.3s;
        }
        .nav-links a:hover::after { width: 100%; }
        .btn-nav-login {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: #3b82f6;
            color: #fff;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(59,130,246,0.3);
        }
        .btn-nav-login:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 6px 24px rgba(59,130,246,0.4);
        }

        /* Mobile menu */
        .nav-toggle { display: none; background: none; border: none; color: white; font-size: 22px; cursor: pointer; padding: 8px; }

        /* ===== Hero ===== */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 120px 32px 80px;
        }
        .hero-bg-image {
            position: fixed;
            inset: 0;
            background: url('{{ asset("images/login-bg.jpg") }}') center/cover no-repeat;
            opacity: 0.35;
            z-index: 0;
            pointer-events: none;
        }
        .hero-container {
            max-width: 1200px;
            width: 100%;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 60px;
            align-items: center;
            position: relative;
            z-index: 2;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px 6px 8px;
            background: rgba(59,130,246,0.1);
            border: 1px solid rgba(59,130,246,0.2);
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            color: #93c5fd;
            margin-bottom: 24px;
            animation: fadeInUp 0.6s ease 0.1s both;
        }
        .hero-badge .dot {
            width: 8px; height: 8px;
            background: #3b82f6;
            border-radius: 50%;
            animation: pulse 2s ease-in-out infinite;
        }
        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 56px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
            letter-spacing: -1.5px;
            animation: fadeInUp 0.6s ease 0.2s both;
        }
        .hero-title .gradient-text {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-desc {
            font-size: 17px;
            color: rgba(255,255,255,0.55);
            max-width: 520px;
            line-height: 1.8;
            margin-bottom: 36px;
            animation: fadeInUp 0.6s ease 0.3s both;
        }
        .hero-buttons {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            animation: fadeInUp 0.6s ease 0.4s both;
        }
        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            box-shadow: 0 8px 32px rgba(59,130,246,0.35);
        }
        .btn-hero-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 40px rgba(59,130,246,0.5);
        }
        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 16px 32px;
            background: rgba(255,255,255,0.06);
            color: white;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.12);
            cursor: pointer;
        }
        .btn-hero-secondary:hover {
            background: rgba(255,255,255,0.12);
            transform: translateY(-3px);
        }

        /* Hero Visual */
        .hero-visual {
            position: relative;
            animation: fadeInUp 0.8s ease 0.5s both;
            margin-top: 24px;
        }
        .hero-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 40px;
            padding-top: 44px;
            position: relative;
            overflow: visible;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }
        .hero-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #06b6d4);
        }
        .hero-card-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
        }
        .hero-card-logo {
            width: 52px; height: 52px;
            background: linear-gradient(135deg, #1e40af, #3b82f6);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: white;
        }
        .hero-card-header h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            color: #f1f5f9;
        }
        .hero-card-header p {
            font-size: 12px;
            color: rgba(255,255,255,0.5);
        }
        .hero-stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 24px;
        }
        .hero-stat-card {
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            padding: 18px;
            text-align: center;
            transition: all 0.3s;
        }
        .hero-stat-card:hover {
            background: #1e3a5f;
            border-color: rgba(59,130,246,0.3);
            transform: translateY(-2px);
        }

        .hero-stat-card .stat-icon {
            font-size: 24px;
            margin-bottom: 8px;
        }
        .hero-stat-card h5 {
            font-family: 'Poppins', sans-serif;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 2px;
            color: #f1f5f9;
        }
        .hero-stat-card span {
            font-size: 11px;
            color: rgba(255,255,255,0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .hero-card-bar {
            background: #1e293b;
            border-radius: 10px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: rgba(255,255,255,0.6);
        }
        .hero-card-bar i { color: #10b981; font-size: 16px; }
        .floating-badge {
            position: absolute;
            background: #064e3b;
            border: 1px solid #10b981;
            color: #34d399;
            padding: 8px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            animation: floating 4s ease-in-out infinite;
            z-index: 10;
        }
        .floating-badge.badge-1 { top: -18px; right: 30px; }
        .floating-badge.badge-2 {
            bottom: -18px; left: 30px;
            background: #3b1f7e;
            border-color: #8b5cf6;
            color: #a78bfa;
            animation-delay: 2s;
        }

        /* ===== Features ===== */
        .features {
            padding: 100px 32px;
            position: relative;
            z-index: 2;
        }
        .section-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #3b82f6;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 14px;
        }
        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 40px;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 16px;
        }
        .section-desc {
            font-size: 16px;
            color: rgba(255,255,255,0.45);
            max-width: 560px;
            margin: 0 auto;
            line-height: 1.7;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .feature-card {
            background: #0f172a;
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 36px 30px;
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.2);
        }
        .feature-card:hover {
            border-color: rgba(59,130,246,0.3);
            background: #131c31;
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }
        .feature-icon {
            width: 56px; height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .feature-card h4 {
            font-family: 'Poppins', sans-serif;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: #f1f5f9;
            position: relative;
            z-index: 1;
        }
        .feature-card p {
            font-size: 14px;
            color: rgba(255,255,255,0.5);
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        /* ===== CTA ===== */
        .cta {
            padding: 100px 32px;
            position: relative;
            z-index: 2;
        }
        .cta-box {
            max-width: 900px;
            margin: 0 auto;
            background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #3b82f6 100%);
            border-radius: 28px;
            padding: 70px 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(30,64,175,0.3);
        }
        .cta-box::before {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            top: -80px; right: -60px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
        }
        .cta-box::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            bottom: -60px; left: -40px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }
        .cta-box h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 36px;
            font-weight: 800;
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }
        .cta-box p {
            font-size: 17px;
            opacity: 0.8;
            margin-bottom: 36px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 1;
            line-height: 1.7;
        }
        .cta-box .btn-hero-primary {
            position: relative;
            z-index: 1;
            background: white;
            color: #1e40af;
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }
        .cta-box .btn-hero-primary:hover {
            box-shadow: 0 12px 36px rgba(0,0,0,0.3);
        }

        /* ===== Footer ===== */
        .footer {
            padding: 48px 32px 28px;
            background: #0c1e3f;
            border-top: 2px solid #1e40af;
            position: relative;
            z-index: 2;
        }
        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .footer-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .footer-left img { width: 32px; height: 32px; }
        .footer-left p { font-size: 13px; color: rgba(255,255,255,0.75); }
        .footer-right { font-size: 12px; color: rgba(255,255,255,0.6); }

        /* ===== Animations ===== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes glowPulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.15); opacity: 0.7; }
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(1.3); }
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        /* Scroll animate */
        .reveal {
            opacity: 0;
            transform: translateY(40px);
            transition: all 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* ===== Responsive ===== */
        @media (max-width: 968px) {
            .hero-container { grid-template-columns: 1fr; text-align: center; }
            .hero-title { font-size: 40px; }
            .hero-desc { margin-left: auto; margin-right: auto; }
            .hero-buttons { justify-content: center; }
            .hero-visual { max-width: 480px; margin: 0 auto; }
            .features-grid { grid-template-columns: 1fr 1fr; }
            .section-title { font-size: 32px; }
            .cta-box { padding: 50px 36px; }
            .cta-box h2 { font-size: 28px; }
        }
        @media (max-width: 640px) {
            .nav-links { display: none; }
            .nav-toggle { display: block; }
            .nav-links.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%; left: 0; right: 0;
                background: rgba(3,7,18,0.95);
                backdrop-filter: blur(20px);
                padding: 24px;
                gap: 20px;
                border-bottom: 1px solid rgba(255,255,255,0.06);
            }
            .hero { padding: 100px 20px 60px; }
            .hero-title { font-size: 32px; }
            .hero-desc { font-size: 15px; }
            .features-grid { grid-template-columns: 1fr; }
            .hero-stats-grid { grid-template-columns: 1fr 1fr; }
            .cta-box { padding: 40px 24px; }
        }
    </style>
</head>
<body>

<!-- Background Glow -->
<div class="bg-glow"></div>

<!-- Fixed Background Image -->
<div class="hero-bg-image"></div>

<!-- Navbar -->
<nav class="navbar" id="navbar">
    <div class="nav-container">
        <a href="/" class="nav-brand">
            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo">
            <div class="nav-brand-text">
                <h3>Perpustakaan Digital</h3>
                <p>SMK Negeri 1 Mas Ubud</p>
            </div>
        </a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle Navigation">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-links" id="navLinks">
            <a href="#beranda">Beranda</a>
            <a href="#fitur">Fitur</a>
            <a href="#mulai">Mulai</a>
            <a href="{{ route('login') }}" class="btn-nav-login">
                <i class="fas fa-sign-in-alt"></i> Masuk
            </a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero" id="beranda">
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">
                <span class="dot"></span>
                Sistem Perpustakaan Terbaru 2026
            </div>
            <h1 class="hero-title">
                Kelola Perpustakaan <br>
                <span class="gradient-text">Dengan Mudah</span>
            </h1>
            <p class="hero-desc">
                Platform perpustakaan digital modern untuk SMK Negeri 1 Mas Ubud. 
                Pinjam buku, lacak riwayat, dan kelola koleksi perpustakaan dalam satu sistem yang terintegrasi.
            </p>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-hero-primary">
                    <i class="fas fa-arrow-right"></i> Masuk Sekarang
                </a>
                <a href="#fitur" class="btn-hero-secondary">
                    <i class="fas fa-play-circle"></i> Pelajari Fitur
                </a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card">
                <div class="floating-badge badge-1">
                    <i class="fas fa-check-circle"></i> Sistem Terintegrasi
                </div>
                <div class="floating-badge badge-2">
                    <i class="fas fa-bolt"></i> Notifikasi Telegram
                </div>
                <div class="hero-card-header">
                    <div class="hero-card-logo">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <div>
                        <h4>Dashboard Perpustakaan</h4>
                        <p>Ringkasan data real-time</p>
                    </div>
                </div>
                <div class="hero-stats-grid">
                    <div class="hero-stat-card">
                        <div class="stat-icon">📚</div>
                        <h5>500+</h5>
                        <span>Koleksi Buku</span>
                    </div>
                    <div class="hero-stat-card">
                        <div class="stat-icon">👨‍🎓</div>
                        <h5>200+</h5>
                        <span>Siswa Aktif</span>
                    </div>
                    <div class="hero-stat-card">
                        <div class="stat-icon">📖</div>
                        <h5>1.2K</h5>
                        <span>Peminjaman</span>
                    </div>
                    <div class="hero-stat-card">
                        <div class="stat-icon">⭐</div>
                        <h5>50+</h5>
                        <span>Kategori</span>
                    </div>
                </div>
                <div class="hero-card-bar">
                    <i class="fas fa-shield-alt"></i>
                    Sistem aman dengan autentikasi multi-level
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features" id="fitur">
    <div class="section-container">
        <div class="section-header reveal">
            <div class="section-label">
                <i class="fas fa-sparkles"></i> FITUR UNGGULAN
            </div>
            <h2 class="section-title">Semua yang Kamu Butuhkan</h2>
            <p class="section-desc">Sistem perpustakaan digital lengkap dengan berbagai fitur modern untuk memudahkan proses peminjaman dan pengelolaan buku.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: rgba(59,130,246,0.12); color: #60a5fa;">
                    <i class="fas fa-book-reader"></i>
                </div>
                <h4>Peminjaman Online</h4>
                <p>Siswa dapat meminjam buku secara online dan mendapat persetujuan langsung dari pustakawan melalui sistem.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: rgba(139,92,246,0.12); color: #a78bfa;">
                    <i class="fab fa-telegram"></i>
                </div>
                <h4>Notifikasi Telegram</h4>
                <p>Dapatkan pemberitahuan otomatis terkait peminjaman, pengingat tenggat, dan konfirmasi pengembalian via Telegram.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: rgba(16,185,129,0.12); color: #34d399;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h4>Dashboard Analitik</h4>
                <p>Pantau statistik perpustakaan secara visual dengan grafik interaktif dan laporan komprehensif.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: rgba(245,158,11,0.12); color: #fbbf24;">
                    <i class="fas fa-file-pdf"></i>
                </div>
                <h4>Export Laporan</h4>
                <p>Cetak laporan peminjaman dan denda dalam format PDF atau Excel dengan sekali klik.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: rgba(239,68,68,0.12); color: #f87171;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h4>Multi-Role Akses</h4>
                <p>Sistem login terpisah untuk admin dan siswa dengan hak akses yang berbeda sesuai peran.</p>
            </div>
            <div class="feature-card reveal">
                <div class="feature-icon" style="background: rgba(6,182,212,0.12); color: #22d3ee;">
                    <i class="fas fa-search"></i>
                </div>
                <h4>Pencarian Cerdas</h4>
                <p>Temukan buku dengan cepat menggunakan filter kategori, judul, penulis, dan tahun terbit.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta" id="mulai">
    <div class="cta-box reveal">
        <h2>Siap Menggunakan Perpustakaan Digital?</h2>
        <p>Masuk sekarang dan mulai jelajahi ribuan koleksi buku yang tersedia di perpustakaan sekolah.</p>
        <a href="{{ route('login') }}" class="btn-hero-primary">
            <i class="fas fa-sign-in-alt"></i> Masuk ke Perpustakaan
        </a>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="footer-container">
        <div class="footer-left">
            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo">
            <p>&copy; {{ date('Y') }} Perpustakaan Digital — SMK Negeri 1 Mas Ubud</p>
        </div>
        <div class="footer-right">
            Dibuat dengan <i class="fas fa-heart" style="color: #ef4444; margin: 0 3px;"></i> untuk pendidikan
        </div>
    </div>
</footer>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 50);
    });

    // Mobile toggle
    document.getElementById('navToggle').addEventListener('click', () => {
        document.getElementById('navLinks').classList.toggle('active');
    });

    // Close mobile menu on link click
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            document.getElementById('navLinks').classList.remove('active');
        });
    });

    // Scroll reveal
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>

</body>
</html>
