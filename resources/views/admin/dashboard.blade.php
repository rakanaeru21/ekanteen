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
            position: fixed;
            top: 0;
            left: 280px;
            right: 0;
            z-index: 1000;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-100);
            animation: slideInFromTop 0.6s ease-out;
        }
        .nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            height: 72px;
            padding: 0 32px;
        }
        .page-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--black);
            margin-right: auto;
        }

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

        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--gray-100);
            z-index: 999;
            transition: all 0.3s ease;
            overflow-y: auto;
            /* Hide scrollbar for webkit browsers */
            -webkit-scrollbar-width: none;
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar {
            display: none;
        }
        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid var(--gray-100);
        }
        .sidebar-logo {
            font-family: 'Poppins', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .sidebar-logo .e- { color: var(--black); }
        .sidebar-logo .kanteen { color: var(--orange); }
        .sidebar-logo i { font-size: 1.5rem; color: var(--orange); }

        .sidebar-menu {
            padding: 16px 0;
        }
        .menu-section {
            margin-bottom: 32px;
        }
        .menu-label {
            padding: 0 24px 8px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-400);
        }
        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 24px;
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            text-decoration: none;
        }
        .menu-item:hover {
            background: var(--orange-light);
            color: var(--orange);
        }
        .menu-item.active {
            background: var(--orange-light);
            color: var(--orange);
            border-right: 3px solid var(--orange);
        }
        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        .menu-badge {
            margin-left: auto;
            background: var(--orange);
            color: var(--white);
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 18px;
            text-align: center;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 280px;
            padding: 100px 32px 80px;
            min-height: 100vh;
            max-width: none;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px 0;
            border-bottom: 1px solid var(--gray-200);
            margin-bottom: 32px;
        }
        .page-header-content h1.page-title-main {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--black);
            margin: 0 0 4px 0;
        }
        .page-subtitle {
            color: var(--gray-500);
            font-size: 0.95rem;
            margin: 0;
        }
        .date-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-500);
            font-size: 0.9rem;
        }
        .date-info i {
            color: var(--orange);
        }

        /* ========== STATS SECTION ========== */
        .stats-section {
            margin-bottom: 32px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .stat-card {
            background: var(--white);
            padding: 24px;
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            transition: all 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .stat-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        .stat-icon.users { background: var(--blue-light); color: var(--blue); }
        .stat-icon.sellers { background: var(--purple-light); color: var(--purple); }
        .stat-icon.orders { background: var(--green-light); color: var(--green); }
        .stat-icon.revenue { background: var(--orange-light); color: var(--orange); }

        .stat-trend {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .stat-trend.positive { color: var(--green); }
        .stat-trend.negative { color: var(--red); }
        .stat-trend.neutral { color: var(--gray-400); }

        .stat-content h3 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 4px;
        }
        .stat-content p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }
        .stat-meta {
            color: var(--gray-400);
            font-size: 0.8rem;
        }

        /* ========== CONTENT GRID ========== */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        /* ========== WIDGET ========== */
        .widget {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
        }
        .widget-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-100);
        }
        .widget-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 4px;
        }
        .widget-header p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin: 0;
        }
        .widget-content {
            padding: 20px 24px;
        }

        /* ========== QUICK ACTIONS ========== */
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .action-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            color: var(--gray-700);
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
            text-decoration: none;
        }
        .action-item:hover {
            background: var(--gray-50);
            border-color: var(--orange);
            color: var(--orange);
        }
        .action-item i {
            width: 20px;
            text-align: center;
        }

        /* ========== ACTIVITY LIST ========== */
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .activity-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
        }
        .activity-avatar {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        .activity-details {
            flex: 1;
        }
        .activity-text {
            font-size: 0.9rem;
            color: var(--gray-700);
            line-height: 1.4;
        }
        .activity-time {
            font-size: 0.8rem;
            color: var(--gray-400);
            margin-top: 2px;
        }
        .activity-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-blue { background: var(--blue-light); color: var(--blue); }
        .badge-purple { background: var(--purple-light); color: var(--purple); }
        .badge-orange { background: var(--orange-light); color: var(--orange); }

        .empty-state {
            text-align: center;
            padding: 32px 16px;
            color: var(--gray-400);
        }
        .empty-state i {
            font-size: 2rem;
            margin-bottom: 8px;
            opacity: 0.5;
        }
        .empty-state p {
            margin: 0;
            font-size: 0.9rem;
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
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 110px 16px 50px;
            }
            .header {
                left: 0;
            }
            .nav::before {
                content: '';
                width: 24px;
                height: 24px;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23374151'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 6h16M4 12h16M4 18h16'%3e%3c/path%3e%3c/svg%3e");
                cursor: pointer;
                margin-right: 16px;
            }
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .content-grid {
                grid-template-columns: 1fr;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }
        @media (max-width: 768px) {
            .nav {
                padding: 0 16px;
            }
            .main-content {
                padding: 110px 16px 50px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
            .quick-actions {
                grid-template-columns: 1fr;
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
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">

                <span class="e-">e-</span><span class="kanteen">kanteen</span><span style="color: var(--gray-400); font-weight: 400; margin-left: 4px;"></span>
            </a>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Analitik</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Manajemen</div>
                <a href="{{ route('admin.users') }}" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Kelola Pengguna</span>
                    <span class="menu-badge">{{ \App\Models\User::where('role', 'user')->count() }}</span>
                </a>
                <a href="{{ route('admin.sellers') }}" class="menu-item">
                    <i class="fas fa-store"></i>
                    <span>Kelola Penjual</span>
                    <span class="menu-badge">{{ \App\Models\User::where('role', 'penjual')->count() }}</span>
                </a>
                <a href="{{ route('admin.topup') }}" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>Top Up Saldo</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Sistem</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-file-alt"></i>
                    <span>Laporan</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                    <span class="menu-badge">3</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-question-circle"></i>
                    <span>Bantuan</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <div class="page-title">Dashboard Admin</div>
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
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-content">
                <h1 class="page-title-main">Dashboard Admin</h1>
                <p class="page-subtitle">Selamat datang, {{ Auth::user()->name }}! Kelola sistem E-Kanteen dari dashboard ini.</p>
            </div>
            <div class="page-header-actions">
                <div class="date-info">
                    <i class="fas fa-calendar"></i>
                    <span>{{ now()->format('d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Statistics Overview -->
        <div class="stats-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon users">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>12%</span>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3>{{ \App\Models\User::where('role', 'user')->count() }}</h3>
                        <p>Total Pengguna</p>
                        <small class="stat-meta">Terdaftar bulan ini</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon sellers">
                            <i class="fas fa-store"></i>
                        </div>
                        <div class="stat-trend positive">
                            <i class="fas fa-arrow-up"></i>
                            <span>8%</span>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3>{{ \App\Models\User::where('role', 'penjual')->count() }}</h3>
                        <p>Total Penjual</p>
                        <small class="stat-meta">Aktif bulan ini</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon orders">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i>
                            <span>0%</span>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3>0</h3>
                        <p>Pesanan Hari Ini</p>
                        <small class="stat-meta">Belum ada pesanan</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon revenue">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-trend neutral">
                            <i class="fas fa-minus"></i>
                            <span>0%</span>
                        </div>
                    </div>
                    <div class="stat-content">
                        <h3>Rp 0</h3>
                        <p>Pendapatan Hari Ini</p>
                        <small class="stat-meta">Belum ada transaksi</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Quick Actions -->
            <div class="widget">
                <div class="widget-header">
                    <h3>Aksi Cepat</h3>
                    <p>Akses fitur utama dengan cepat</p>
                </div>
                <div class="widget-content">
                    <div class="quick-actions">
                        <a href="{{ route('admin.users') }}" class="action-item">
                            <i class="fas fa-users-cog"></i>
                            <span>Kelola Pengguna</span>
                        </a>
                        <a href="{{ route('admin.sellers') }}" class="action-item">
                            <i class="fas fa-store-alt"></i>
                            <span>Kelola Penjual</span>
                        </a>
                        <a href="{{ route('admin.topup') }}" class="action-item">
                            <i class="fas fa-wallet"></i>
                            <span>Top Up Saldo</span>
                        </a>
                        <a href="#" class="action-item">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Kelola Pesanan</span>
                        </a>
                        <a href="#" class="action-item">
                            <i class="fas fa-box"></i>
                            <span>Kelola Produk</span>
                        </a>
                        <a href="#" class="action-item">
                            <i class="fas fa-file-alt"></i>
                            <span>Laporan</span>
                        </a>
                        <a href="#" class="action-item">
                            <i class="fas fa-cog"></i>
                            <span>Pengaturan</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="widget">
                <div class="widget-header">
                    <h3>Aktivitas Terbaru</h3>
                    <p>Log aktivitas pengguna terbaru</p>
                </div>
                <div class="widget-content">
                    <div class="activity-list">
                        @php
                            $recentUsers = \App\Models\User::latest()->take(5)->get();
                        @endphp

                        @forelse($recentUsers as $user)
                        <div class="activity-item">
                            <div class="activity-avatar">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="activity-details">
                                <div class="activity-text">
                                    <strong>{{ $user->name }}</strong>
                                    @if($user->role == 'user')
                                        mendaftar sebagai pengguna
                                    @elseif($user->role == 'penjual')
                                        mendaftar sebagai penjual
                                    @else
                                        mendaftar sebagai admin
                                    @endif
                                </div>
                                <div class="activity-time">
                                    {{ $user->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <div class="activity-badge {{ $user->role == 'user' ? 'badge-blue' : ($user->role == 'penjual' ? 'badge-purple' : 'badge-orange') }}">
                                {{ ucfirst($user->role) }}
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="fas fa-info-circle"></i>
                            <p>Belum ada aktivitas terbaru</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ==================== SIDEBAR FUNCTIONALITY ====================
        const sidebar = document.getElementById('sidebar');
        const nav = document.querySelector('.nav');

        // Mobile sidebar toggle
        document.addEventListener('DOMContentLoaded', function() {
            // Hamburger menu click handler for mobile
            nav.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024 && (e.target === nav || e.target.matches('.nav::before'))) {
                    sidebar.classList.toggle('active');
                }
            });

            // Menu item click handlers
            document.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    // Only prevent default for menu items without proper routes (href="#" or no href)
                    const href = this.getAttribute('href');
                    if (!href || href === '#') {
                        e.preventDefault();

                        // Remove active class from all items
                        document.querySelectorAll('.menu-item').forEach(i => i.classList.remove('active'));
                        // Add active class to clicked item
                        this.classList.add('active');

                        // Update page title
                        const pageTitle = document.querySelector('.page-title');
                        const itemText = this.querySelector('span').textContent;
                        if (pageTitle) pageTitle.textContent = itemText;
                    }

                    // Close sidebar on mobile after selection
                    if (window.innerWidth <= 1024) {
                        sidebar.classList.remove('active');
                    }
                });
            });

            // Simple hover effects for stat cards
            document.querySelectorAll('.stat-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-2px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Simple hover effects for action items
            document.querySelectorAll('.action-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    // Only prevent default for action items without proper routes
                    const href = this.getAttribute('href');
                    if (!href || href === '#') {
                        e.preventDefault();
                    }

                    // Add simple click feedback
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 100);
                });
            });
        });

        // ==================== RESPONSIVE SIDEBAR ====================
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
            }
        });

        // ==================== HEADER SCROLL EFFECT ====================
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 20) {
                header.style.background = 'rgba(255, 255, 255, 0.98)';
                header.style.backdropFilter = 'blur(12px)';
                header.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
            } else {
                header.style.background = 'rgba(255,255,255,0.97)';
                header.style.backdropFilter = 'blur(12px)';
                header.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>
