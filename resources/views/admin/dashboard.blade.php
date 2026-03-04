<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin — E-Kanteen</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&family=poppins:400,500,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        /* ========== VARIABLES ========== */
        :root {
            --white: #FFFFFF;
            --black: #1A1A1A;
            --orange: #FF6B00;
            --orange-light: #FFF4EC;
            --orange-hover: #E55F00;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --gray-800: #1F2937;
            --gray-900: #111827;
            --blue: #3B82F6;
            --blue-light: #EFF6FF;
            --green: #10B981;
            --green-light: #ECFDF5;
            --red: #EF4444;
            --red-light: #FEF2F2;
            --purple: #8B5CF6;
            --purple-light: #F5F3FF;
        }

        /* ========== RESET ========== */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--black);
            background: var(--gray-50);
            min-height: 100vh;
            line-height: 1.6;
            overflow-x: hidden;
        }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }
        img { max-width: 100%; display: block; }

        /* ========== UTILITIES ========== */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes floatUp {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-8px); }
        }
        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        .anim-fade-up   { animation: fadeInUp 0.8s ease-out both; }
        .anim-slide-left { animation: slideInLeft 0.8s ease-out both; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.25s; }
        .delay-3 { animation-delay: 0.4s; }
        .delay-4 { animation-delay: 0.55s; }
        .delay-5 { animation-delay: 0.7s; }

        /* ========== HEADER / NAVBAR ========== */
        .header {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-100);
            animation: slideInFromTop 0.6s ease-out;
        }
        .nav {
            display: flex; align-items: center; justify-content: space-between;
            height: 72px;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .logo {
            font-family: 'Poppins', sans-serif;
            font-size: 1.6rem; font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logo .e- { color: var(--black); }
        .logo .kanteen { color: var(--orange); }
        .logo i { font-size: 1.75rem; color: var(--orange); }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--gray-600);
        }
        .user-avatar {
            width: 44px;
            height: 44px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 1.1rem;
        }
        .user-meta {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--black);
        }
        .user-role {
            font-size: 0.78rem;
            color: var(--gray-400);
            font-weight: 500;
        }
        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border: 1px solid var(--gray-300);
            border-radius: 50px;
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.25s;
            background: var(--white);
        }
        .logout-btn:hover {
            background: var(--gray-50);
            border-color: var(--gray-400);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 130px 24px 80px;
            min-height: 100vh;
        }

        /* ========== HERO SECTION ========== */
        .hero-section {
            background: var(--white);
            padding: 60px 0;
            border-radius: 0;
            margin-bottom: 60px;
            position: relative;
            overflow: hidden;
        }
        /* Subtle orange glow like landing page */
        .hero-section::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,107,0,0.08) 0%, transparent 70%);
            top: -100px;
            right: -150px;
            border-radius: 50%;
            pointer-events: none;
        }
        .hero-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 60px;
        }
        .hero-text {
            flex: 1;
            min-width: 0;
        }
        .hero-visual {
            flex: 0 0 120px;
            position: relative;
        }

        /* Badge like landing page */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            border: 1px solid var(--gray-200);
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-700);
            background: var(--white);
            margin-bottom: 28px;
        }
        .badge-dot {
            width: 8px;
            height: 8px;
            background: var(--orange);
            border-radius: 50%;
            display: inline-block;
        }

        .hero-title {
            font-family: 'Poppins', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.08;
            color: var(--black);
            margin-bottom: 24px;
        }
        .hero-title .highlight {
            color: var(--orange);
            position: relative;
            display: inline-block;
        }
        .hero-title .highlight::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 2px;
            width: 100%;
            height: 6px;
            background: var(--orange);
            border-radius: 3px;
            opacity: 0.3;
        }
        .hero-subtitle {
            font-size: 1.1rem;
            color: var(--gray-500);
            line-height: 1.75;
            max-width: 500px;
            margin-bottom: 32px;
        }
        .hero-decoration {
            text-align: center;
            font-size: 4rem;
            opacity: 0.3;
            animation: floatUp 3s ease-in-out infinite;
            color: var(--orange);
        }

        /* ========== STATS SECTION ========== */
        .section {
            padding: 100px 0;
            margin-bottom: 0;
        }
        .section:first-of-type {
            padding-top: 0;
        }
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--orange);
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2.6rem;
            font-weight: 800;
            color: var(--black);
            line-height: 1.15;
            margin-bottom: 16px;
        }
        .section-desc {
            font-size: 1.05rem;
            color: var(--gray-500);
            max-width: 550px;
            margin-bottom: 50px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
            margin-bottom: 0;
        }
        .stat-card {
            background: var(--white);
            border-radius: 20px;
            padding: 32px 28px;
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
            text-align: center;
        }
        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.08);
            border-color: var(--orange);
        }
        .stat-icon {
            width: 56px;
            height: 56px;
            background: var(--orange-light);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin: 0 auto 20px;
            color: var(--orange);
        }
        .stat-info h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
            color: var(--black);
        }
        .stat-info p {
            color: var(--gray-500);
            font-size: 0.92rem;
            line-height: 1.65;
        }

        /* ========== ACTION CARDS ========== */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 0;
        }
        .action-card {
            background: var(--white);
            border-radius: 20px;
            padding: 32px 28px;
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
            cursor: pointer;
        }
        .action-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.08);
            border-color: var(--orange);
        }
        .action-card-icon {
            width: 56px;
            height: 56px;
            background: var(--orange-light);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: var(--orange);
        }
        .action-card h3 {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 8px;
        }
        .action-card p {
            font-size: 0.92rem;
            color: var(--gray-500);
            line-height: 1.65;
        }

        /* ========== RECENT ACTIVITY ========== */
        .recent-activity {
            background: var(--white);
            padding: 32px;
            border-radius: 20px;
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
        }
        .recent-activity:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.06);
        }
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        .activity-item:last-child { border-bottom: none; }
        .activity-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: var(--white);
        }
        .activity-icon.new-user { background: var(--blue); }
        .activity-icon.new-order { background: var(--green); }
        .activity-icon.new-seller { background: var(--purple); }
        .activity-text {
            flex: 1;
            font-size: 14px;
        }
        .activity-time {
            font-size: 12px;
            color: var(--gray-400);
        }

        /* ========== SCROLL ANIMATIONS ========== */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.7s ease-out;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* ========== KEYFRAME ANIMATIONS ========== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-40px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes floatUp {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        .anim-fade-up {
            animation: fadeInUp 0.8s ease both;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        .hero-decoration {
            animation: floatUp 3s ease-in-out infinite;
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .hero-content {
                flex-direction: column;
                text-align: center;
                gap: 40px;
            }
            .hero-text { order: 1; }
            .hero-visual { order: 2; flex: none; }
            .hero-subtitle {
                margin-left: auto;
                margin-right: auto;
            }
        }
        @media (max-width: 768px) {
            .nav {
                padding: 0 16px;
            }
            .main-content {
                padding: 110px 16px 50px;
            }
            .hero-section {
                padding: 50px 0;
                margin-bottom: 50px;
            }
            .hero-title {
                font-size: 2.8rem;
            }
            .stats-grid,
            .action-grid {
                grid-template-columns: 1fr;
            }
            .section {
                padding: 50px 0;
            }
            .section-title {
                font-size: 2rem;
            }
            .user-meta {
                display: none;
            }
        }
        @media (max-width: 480px) {
            .main-content {
                padding: 110px 16px 50px;
            }
            .hero-title {
                font-size: 2.2rem;
            }
            .hero-section {
                padding: 40px 0;
            }
            .logout-btn .fas {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <a href="#" class="logo">
                {{-- <i class="fas fa-utensils"></i> --}}
                <span class="e-">e-</span><span class="kanteen">kanteen</span>
                <span style="color: var(--gray-400); font-weight: 500; margin-left: 8px;">admin</span>
            </a>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </nav>
    </header>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="main-content">
        <!-- Hero Section -->
        <section class="hero-section">
            <div class="hero-content">
                <!-- Left: Text -->
                <div class="hero-text">
                    <div class="badge anim-fade-up delay-1">
                        <span class="badge-dot"></span>
                        DASHBOARD ADMIN
                    </div>

                    <h1 class="hero-title anim-fade-up delay-2">
                        Selamat datang<br>
                        <span class="highlight">{{ Auth::user()->name }}!</span>
                    </h1>

                    <p class="hero-subtitle anim-fade-up delay-3">
                        Kelola sistem E-Kanteen dengan mudah dan efisien. Dashboard admin memberikan kontrol penuh atas platform.
                    </p>
                </div>

                <!-- Right: Icon -->
                <div class="hero-visual">
                    <div class="hero-decoration">
                        <i class="fas fa-crown"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="section" style="background: var(--gray-50);">
            <div style="text-align: center;">
                <div class="section-label reveal">
                    <i class="fas fa-chart-bar"></i>
                    STATISTIK PLATFORM
                </div>
                <h2 class="section-title reveal">Ringkasan Data Sistem</h2>
                <p class="section-desc reveal" style="margin-left: auto; margin-right: auto;">
                    Pantau kinerja platform dan aktivitas pengguna secara real-time.
                </p>
            </div>

            <div class="stats-grid">
                <div class="stat-card reveal">
                    <div class="stat-icon users">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>{{ \App\Models\User::where('role', 'user')->count() }}</h3>
                    <p>Total Pengguna</p>
                </div>
                <div class="stat-card reveal">
                    <div class="stat-icon sellers">
                        <i class="fas fa-store"></i>
                    </div>
                    <h3>{{ \App\Models\User::where('role', 'penjual')->count() }}</h3>
                    <p>Total Penjual</p>
                </div>
                <div class="stat-card reveal">
                    <div class="stat-icon orders">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>0</h3>
                    <p>Pesanan Hari Ini</p>
                </div>
                <div class="stat-card reveal">
                    <div class="stat-icon revenue">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Rp 0</h3>
                    <p>Pendapatan Hari Ini</p>
                </div>
            </div>
        </section>

        <!-- Action Section -->
        <section class="section">
            <div style="text-align: center;">
                <div class="section-label reveal">
                    <i class="fas fa-cogs"></i>
                    MENU ADMINISTRASI
                </div>
                <h2 class="section-title reveal">Kelola Sistem dengan Mudah</h2>
                <p class="section-desc reveal" style="margin-left: auto; margin-right: auto;">
                    Akses semua fitur administrasi untuk mengelola pengguna, penjual, dan pengaturan platform.
                </p>
            </div>

            <div class="action-grid">
                <div class="action-card reveal" onclick="location.href='#'">
                    <div class="action-card-icon manage-users">
                        <i class="fas fa-users-cog"></i>
                    </div>
                    <h3>Kelola Pengguna</h3>
                    <p>Lihat, edit, dan kelola semua pengguna yang terdaftar di sistem E-Kanteen. Atur hak akses dan monitor aktivitas.</p>
                </div>
                <div class="action-card reveal" onclick="location.href='#'">
                    <div class="action-card-icon manage-sellers">
                        <i class="fas fa-store-alt"></i>
                    </div>
                    <h3>Kelola Penjual</h3>
                    <p>Atur akun penjual, verifikasi dokumen, dan pantau aktivitas penjual di platform. Kelola produk dan laporan penjualan.</p>
                </div>
                <div class="action-card reveal" onclick="location.href='#'">
                    <div class="action-card-icon view-orders">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <h3>Lihat Pesanan</h3>
                    <p>Monitor semua transaksi dan pesanan yang terjadi di dalam sistem. Analisis data penjualan dan trend pembelian.</p>
                </div>
            </div>
        </section>

        <!-- Recent Activity -->
        <section class="section" style="background: var(--gray-50);">
            <div style="text-align: center;">
                <div class="section-label reveal">
                    <i class="fas fa-history"></i>
                    AKTIVITAS TERBARU
                </div>
                <h2 class="section-title reveal">Log Aktivitas Sistem</h2>
                <p class="section-desc reveal" style="margin-left: auto; margin-right: auto;">
                    Pantau aktivitas terbaru dari pengguna dan penjual yang mendaftar di platform.
                </p>
            </div>

            <div class="recent-activity reveal">
                @php
                    $recentUsers = \App\Models\User::latest()->take(6)->get();
                @endphp

                @forelse($recentUsers as $user)
                <div class="activity-item">
                    <div class="activity-icon {{ $user->role == 'user' ? 'new-user' : ($user->role == 'penjual' ? 'new-seller' : 'new-order') }}">
                        <i class="fas {{ $user->role == 'user' ? 'fa-user-plus' : ($user->role == 'penjual' ? 'fa-store' : 'fa-user-shield') }}"></i>
                    </div>
                    <div class="activity-text">
                        <strong>{{ $user->name }}</strong>
                        @if($user->role == 'user')
                            mendaftar sebagai pengguna baru
                        @elseif($user->role == 'penjual')
                            mendaftar sebagai penjual baru
                        @else
                            mendaftar sebagai admin baru
                        @endif
                        @if($user->role == 'user' && $user->kelas && $user->jurusan)
                            ({{ $user->kelas }} {{ $user->jurusan }})
                        @endif
                    </div>
                    <div class="activity-time">
                        {{ $user->created_at->diffForHumans() }}
                    </div>
                </div>
                @empty
                <div class="activity-item">
                    <div class="activity-icon new-user">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div class="activity-text">
                        <strong>Belum ada aktivitas terbaru</strong><br>
                        Aktivitas pengguna akan muncul di sini
                    </div>
                    <div class="activity-time">
                        -
                    </div>
                </div>
                @endforelse
            </div>
        </section>
    </main>

    <script>
        // ==================== REVEAL ANIMATION ====================
        function reveal() {
            const reveals = document.querySelectorAll('.reveal');
            reveals.forEach(element => {
                const windowHeight = window.innerHeight;
                const elementTop = element.getBoundingClientRect().top;
                const elementVisible = 150;

                if (elementTop < windowHeight - elementVisible) {
                    element.classList.add('active');
                }
            });
        }

        window.addEventListener('scroll', reveal);
        reveal(); // Initial check

        // ==================== SMOOTH SCROLLING ====================
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // ==================== FLOATING ANIMATION ====================
        function addFloatingAnimation() {
            const decorations = document.querySelectorAll('.hero-decoration');
            decorations.forEach(decoration => {
                decoration.style.animationDelay = Math.random() * 2 + 's';
            });
        }

        // ==================== INTERSECTION OBSERVER ====================
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, observerOptions);

        // ==================== INITIALIZATION ====================
        document.addEventListener('DOMContentLoaded', function() {
            // Observe all animatable elements
            const animatableElements = document.querySelectorAll('.stat-card, .action-card, .activity-item');
            animatableElements.forEach(el => observer.observe(el));

            addFloatingAnimation();

            // Add card hover effects
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                    const icon = this.querySelector('.stat-icon');
                    if (icon) icon.style.transform = 'scale(1.1) rotate(5deg)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    const icon = this.querySelector('.stat-icon');
                    if (icon) icon.style.transform = 'scale(1) rotate(0deg)';
                });
            });

            document.querySelectorAll('.action-card').forEach(card => {
                card.addEventListener('click', function() {
                    this.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        this.style.transform = '';
                    }, 150);
                });

                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // ==================== HEADER SCROLL EFFECT ====================
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) {
                header.style.background = 'rgba(255, 255, 255, 0.95)';
                header.style.backdropFilter = 'blur(20px)';
                header.style.boxShadow = '0 1px 3px rgba(0,0,0,0.1)';
            } else {
                header.style.background = 'var(--white)';
                header.style.backdropFilter = 'none';
                header.style.boxShadow = '0 1px 3px rgba(0,0,0,0.05)';
            }
        });
    </script>
</body>
</html>
