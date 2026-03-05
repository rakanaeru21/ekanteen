<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Top Up Saldo — E-Kanteen Admin</title>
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

        /* ========== ANIMATIONS ========== */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.02); } }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
        @keyframes checkmark { 0% { transform: scale(0); } 50% { transform: scale(1.2); } 100% { transform: scale(1); } }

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
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .sidebar::-webkit-scrollbar { display: none; }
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
        .sidebar-menu { padding: 16px 0; }
        .menu-section { margin-bottom: 32px; }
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
        .page-header-content h1 {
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

        /* ========== TOP UP FORM ========== */
        .topup-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .topup-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
            animation: fadeInUp 0.6s ease both;
        }

        .topup-card-header {
            padding: 24px 32px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .topup-card-header .icon-circle {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--green-light);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        .topup-card-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin: 0 0 2px 0;
        }
        .topup-card-header p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin: 0;
        }

        .topup-card-body {
            padding: 32px;
        }

        /* ========== FORM STYLES ========== */
        .form-group {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        .form-label .required {
            color: var(--red);
        }
        .input-group {
            display: flex;
            gap: 12px;
        }
        .form-input {
            flex: 1;
            padding: 12px 16px;
            border: 2px solid var(--gray-200);
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.25s;
            outline: none;
            background: var(--white);
        }
        .form-input:focus {
            border-color: var(--orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.1);
        }
        .form-input.error {
            border-color: var(--red);
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
        }
        .form-input.success {
            border-color: var(--green);
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        }
        .form-hint {
            font-size: 0.8rem;
            color: var(--gray-400);
            margin-top: 6px;
        }
        .form-error {
            font-size: 0.8rem;
            color: var(--red);
            margin-top: 6px;
            display: none;
        }
        .form-error.show {
            display: block;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s;
            border: none;
            font-family: inherit;
        }
        .btn-search {
            background: var(--blue);
            color: var(--white);
            min-width: 130px;
        }
        .btn-search:hover {
            background: #2563EB;
            transform: translateY(-1px);
        }
        .btn-search:disabled {
            background: var(--gray-400);
            cursor: not-allowed;
            transform: none;
        }
        .btn-topup {
            background: var(--green);
            color: var(--white);
            width: 100%;
            padding: 14px 20px;
            font-size: 1.05rem;
        }
        .btn-topup:hover {
            background: #059669;
            transform: translateY(-1px);
        }
        .btn-topup:disabled {
            background: var(--gray-400);
            cursor: not-allowed;
            transform: none;
        }
        .btn-reset {
            background: var(--gray-100);
            color: var(--gray-600);
            width: 100%;
            padding: 12px 20px;
            margin-top: 12px;
        }
        .btn-reset:hover {
            background: var(--gray-200);
        }

        /* ========== USER INFO CARD ========== */
        .user-card {
            display: none;
            background: var(--gray-50);
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            animation: slideInUp 0.4s ease both;
        }
        .user-card.show {
            display: block;
        }
        .user-card-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }
        .user-card-avatar {
            width: 56px;
            height: 56px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 1.3rem;
        }
        .user-card-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--black);
        }
        .user-card-email {
            font-size: 0.85rem;
            color: var(--gray-500);
        }
        .user-card-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .detail-label {
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-400);
        }
        .detail-value {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--gray-700);
        }
        .saldo-current {
            background: var(--green-light);
            padding: 16px 20px;
            border-radius: 10px;
            margin-top: 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .saldo-label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gray-600);
        }
        .saldo-amount {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--green);
        }

        /* ========== AMOUNT PRESETS ========== */
        .amount-presets {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 16px;
        }
        .preset-btn {
            padding: 10px;
            border: 2px solid var(--gray-200);
            border-radius: 8px;
            background: var(--white);
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-700);
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            text-align: center;
        }
        .preset-btn:hover {
            border-color: var(--orange);
            color: var(--orange);
            background: var(--orange-light);
        }
        .preset-btn.active {
            border-color: var(--orange);
            color: var(--orange);
            background: var(--orange-light);
        }

        /* ========== LOADING ========== */
        .spinner {
            display: inline-block;
            width: 18px;
            height: 18px;
            border: 2px solid rgba(255,255,255,0.3);
            border-top-color: var(--white);
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* ========== TOAST ========== */
        .toast-container {
            position: fixed;
            top: 90px;
            right: 32px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .toast {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 8px 24px rgba(0,0,0,0.12);
            animation: slideInUp 0.4s ease both;
            min-width: 320px;
        }
        .toast-success {
            background: var(--green);
            color: var(--white);
        }
        .toast-error {
            background: var(--red);
            color: var(--white);
        }
        .toast i {
            font-size: 1.2rem;
        }
        .toast-close {
            margin-left: auto;
            background: none;
            border: none;
            color: var(--white);
            cursor: pointer;
            font-size: 1rem;
            opacity: 0.8;
        }
        .toast-close:hover { opacity: 1; }

        /* ========== SUCCESS RESULT ========== */
        .success-result {
            display: none;
            text-align: center;
            padding: 32px 24px;
            animation: fadeInUp 0.5s ease both;
        }
        .success-result.show {
            display: block;
        }
        .success-icon {
            width: 72px;
            height: 72px;
            background: var(--green-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            color: var(--green);
            animation: checkmark 0.5s ease both 0.2s;
        }
        .success-result h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 8px;
        }
        .success-result p {
            color: var(--gray-500);
            font-size: 0.95rem;
            margin-bottom: 24px;
        }
        .success-summary {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            text-align: left;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        .summary-row:last-child {
            border-bottom: none;
            padding-top: 12px;
            font-weight: 700;
            font-size: 1.05rem;
        }
        .summary-label {
            color: var(--gray-500);
            font-size: 0.9rem;
        }
        .summary-value {
            color: var(--gray-800);
            font-size: 0.9rem;
            font-weight: 600;
        }
        .summary-row:last-child .summary-value {
            color: var(--green);
        }

        /* ========== DIVIDER ========== */
        .divider {
            display: flex;
            align-items: center;
            gap: 16px;
            margin: 24px 0;
            color: var(--gray-400);
            font-size: 0.8rem;
            font-weight: 500;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--gray-200);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 110px 16px 50px; }
            .header { left: 0; }
        }
        @media (max-width: 768px) {
            .nav { padding: 0 16px; }
            .main-content { padding: 110px 16px 50px; }
            .topup-card-body { padding: 24px 20px; }
            .user-card-details { grid-template-columns: 1fr; }
            .amount-presets { grid-template-columns: repeat(2, 1fr); }
            .user-meta { display: none; }
            .input-group { flex-direction: column; }
            .btn-search { width: 100%; }
        }
    </style>
</head>
<body>
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
                <span class="e-">e-</span><span class="kanteen">kanteen</span>
            </a>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-label">Menu Utama</div>
                <a href="{{ route('admin.dashboard') }}" class="menu-item">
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
                <a href="{{ route('admin.topup') }}" class="menu-item active">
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
            <div class="page-title">Top Up Saldo</div>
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

    <!-- ==================== TOAST CONTAINER ==================== -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-content">
                <h1>Top Up Saldo</h1>
                <p class="page-subtitle">Tambahkan saldo pengguna dengan memasukkan nomor HP</p>
            </div>
        </div>

        <div class="topup-container">
            <!-- Top Up Card -->
            <div class="topup-card">
                <div class="topup-card-header">
                    <div class="icon-circle">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div>
                        <h2>Top Up Saldo Pengguna</h2>
                        <p>Cari pengguna dengan nomor HP lalu masukkan jumlah top up</p>
                    </div>
                </div>

                <div class="topup-card-body">
                    <!-- Step 1: Search by phone -->
                    <div id="searchSection">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-phone" style="color: var(--orange); margin-right: 6px;"></i>
                                Nomor HP Pengguna <span class="required">*</span>
                            </label>
                            <div class="input-group">
                                <input type="text" id="phoneInput" class="form-input" placeholder="Contoh: 08123456789" maxlength="15" inputmode="tel">
                                <button type="button" id="searchBtn" class="btn btn-search" onclick="searchUser()">
                                    <i class="fas fa-search"></i>
                                    Cari
                                </button>
                            </div>
                            <p class="form-hint">Masukkan nomor HP pengguna yang terdaftar</p>
                            <p class="form-error" id="searchError"></p>
                        </div>
                    </div>

                    <!-- User Info Card (hidden by default) -->
                    <div class="user-card" id="userCard">
                        <div class="user-card-header">
                            <div class="user-card-avatar" id="userAvatar">A</div>
                            <div>
                                <div class="user-card-name" id="userName">-</div>
                                <div class="user-card-email" id="userEmail">-</div>
                            </div>
                        </div>
                        <div class="user-card-details">
                            <div class="detail-item">
                                <span class="detail-label">Nomor HP</span>
                                <span class="detail-value" id="userPhone">-</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Kelas</span>
                                <span class="detail-value" id="userKelas">-</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Jurusan</span>
                                <span class="detail-value" id="userJurusan">-</span>
                            </div>
                        </div>
                        <div class="saldo-current">
                            <span class="saldo-label">Saldo Saat Ini</span>
                            <span class="saldo-amount" id="userSaldo">Rp 0</span>
                        </div>
                    </div>

                    <!-- Step 2: Amount input (hidden by default) -->
                    <div id="amountSection" style="display: none;">
                        <div class="divider">Pilih Nominal Top Up</div>

                        <div class="amount-presets">
                            <button class="preset-btn" onclick="setAmount(5000)">Rp 5.000</button>
                            <button class="preset-btn" onclick="setAmount(10000)">Rp 10.000</button>
                            <button class="preset-btn" onclick="setAmount(20000)">Rp 20.000</button>
                            <button class="preset-btn" onclick="setAmount(50000)">Rp 50.000</button>
                            <button class="preset-btn" onclick="setAmount(100000)">Rp 100.000</button>
                            <button class="preset-btn" onclick="setAmount(200000)">Rp 200.000</button>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-money-bill-wave" style="color: var(--green); margin-right: 6px;"></i>
                                Jumlah Top Up <span class="required">*</span>
                            </label>
                            <input type="text" id="amountInput" class="form-input" placeholder="Masukkan jumlah (min. Rp 1.000)" inputmode="numeric">
                            <p class="form-hint">Minimal top up Rp 1.000</p>
                            <p class="form-error" id="amountError"></p>
                        </div>

                        <button type="button" id="topupBtn" class="btn btn-topup" onclick="processTopUp()">
                            <i class="fas fa-check-circle"></i>
                            Proses Top Up
                        </button>

                        <button type="button" class="btn btn-reset" onclick="resetForm()">
                            <i class="fas fa-redo"></i>
                            Reset
                        </button>
                    </div>

                    <!-- Success Result (hidden by default) -->
                    <div class="success-result" id="successResult">
                        <div class="success-icon">
                            <i class="fas fa-check"></i>
                        </div>
                        <h3>Top Up Berhasil!</h3>
                        <p>Saldo pengguna telah berhasil ditambahkan</p>
                        <div class="success-summary">
                            <div class="summary-row">
                                <span class="summary-label">Nama</span>
                                <span class="summary-value" id="resultName">-</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Nomor HP</span>
                                <span class="summary-value" id="resultPhone">-</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Saldo Sebelumnya</span>
                                <span class="summary-value" id="resultPrevSaldo">-</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Jumlah Top Up</span>
                                <span class="summary-value" id="resultAmount">-</span>
                            </div>
                            <div class="summary-row">
                                <span class="summary-label">Saldo Sekarang</span>
                                <span class="summary-value" id="resultNewSaldo">-</span>
                            </div>
                        </div>
                        <button type="button" class="btn btn-topup" onclick="resetForm()">
                            <i class="fas fa-plus-circle"></i>
                            Top Up Lagi
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // ==================== VARIABLES ====================
        let currentUser = null;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // ==================== FORMAT CURRENCY ====================
        function formatRupiah(amount) {
            return 'Rp ' + Number(amount).toLocaleString('id-ID');
        }

        // ==================== PARSE AMOUNT FROM FORMATTED INPUT ====================
        function parseAmount(str) {
            return Number(str.replace(/[^0-9]/g, ''));
        }

        // ==================== TOAST NOTIFICATION ====================
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            toast.innerHTML = `
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
                <span>${message}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(toast);

            // Auto remove after 4 seconds
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.style.opacity = '0';
                    toast.style.transform = 'translateX(100px)';
                    toast.style.transition = 'all 0.3s ease';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 4000);
        }

        // ==================== FORMAT AMOUNT INPUT ====================
        document.getElementById('amountInput').addEventListener('input', function(e) {
            let val = this.value.replace(/[^0-9]/g, '');
            if (val) {
                this.value = Number(val).toLocaleString('id-ID');
            }

            // Remove active class from presets
            document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));

            // Check if matches a preset
            const numVal = Number(val);
            document.querySelectorAll('.preset-btn').forEach(btn => {
                const presetVal = parseAmount(btn.textContent);
                if (presetVal === numVal) {
                    btn.classList.add('active');
                }
            });
        });

        // ==================== PHONE INPUT - ONLY NUMBERS ====================
        document.getElementById('phoneInput').addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });

        // ==================== ENTER KEY HANDLERS ====================
        document.getElementById('phoneInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchUser();
        });
        document.getElementById('amountInput').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') processTopUp();
        });

        // ==================== SET AMOUNT FROM PRESET ====================
        function setAmount(amount) {
            document.getElementById('amountInput').value = Number(amount).toLocaleString('id-ID');

            // Highlight active preset
            document.querySelectorAll('.preset-btn').forEach(btn => {
                const presetVal = parseAmount(btn.textContent);
                btn.classList.toggle('active', presetVal === amount);
            });
        }

        // ==================== SEARCH USER BY PHONE ====================
        async function searchUser() {
            const phone = document.getElementById('phoneInput').value.trim();
            const searchBtn = document.getElementById('searchBtn');
            const searchError = document.getElementById('searchError');
            const phoneInput = document.getElementById('phoneInput');

            // Reset states
            searchError.classList.remove('show');
            phoneInput.classList.remove('error', 'success');

            if (!phone) {
                searchError.textContent = 'Nomor HP wajib diisi.';
                searchError.classList.add('show');
                phoneInput.classList.add('error');
                phoneInput.focus();
                return;
            }

            // Show loading
            searchBtn.disabled = true;
            searchBtn.innerHTML = '<span class="spinner"></span> Mencari...';

            try {
                const response = await fetch('{{ route("admin.topup.search") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ nomer_hp: phone })
                });

                const data = await response.json();

                if (data.success) {
                    currentUser = data.data;
                    displayUserInfo(data.data);
                    phoneInput.classList.add('success');
                    showToast('Pengguna ditemukan!');
                } else {
                    searchError.textContent = data.message || 'User tidak ditemukan.';
                    searchError.classList.add('show');
                    phoneInput.classList.add('error');
                    hideUserCard();
                }
            } catch (error) {
                searchError.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                searchError.classList.add('show');
                phoneInput.classList.add('error');
                hideUserCard();
            } finally {
                searchBtn.disabled = false;
                searchBtn.innerHTML = '<i class="fas fa-search"></i> Cari';
            }
        }

        // ==================== DISPLAY USER INFO ====================
        function displayUserInfo(user) {
            document.getElementById('userAvatar').textContent = user.name.charAt(0).toUpperCase();
            document.getElementById('userName').textContent = user.name;
            document.getElementById('userEmail').textContent = user.email;
            document.getElementById('userPhone').textContent = user.nomer_hp || '-';
            document.getElementById('userKelas').textContent = user.kelas ? 'Kelas ' + user.kelas : '-';
            document.getElementById('userJurusan').textContent = user.jurusan || '-';
            document.getElementById('userSaldo').textContent = formatRupiah(user.saldo);

            document.getElementById('userCard').classList.add('show');
            document.getElementById('amountSection').style.display = 'block';
            document.getElementById('successResult').classList.remove('show');

            // Focus amount input
            setTimeout(() => document.getElementById('amountInput').focus(), 400);
        }

        // ==================== HIDE USER CARD ====================
        function hideUserCard() {
            document.getElementById('userCard').classList.remove('show');
            document.getElementById('amountSection').style.display = 'none';
            currentUser = null;
        }

        // ==================== PROCESS TOP UP ====================
        async function processTopUp() {
            if (!currentUser) return;

            const amountInput = document.getElementById('amountInput');
            const amountError = document.getElementById('amountError');
            const topupBtn = document.getElementById('topupBtn');
            const amount = parseAmount(amountInput.value);

            // Reset states
            amountError.classList.remove('show');
            amountInput.classList.remove('error');

            if (!amount || amount < 1000) {
                amountError.textContent = 'Jumlah top up minimal Rp 1.000.';
                amountError.classList.add('show');
                amountInput.classList.add('error');
                amountInput.focus();
                return;
            }

            // Confirm
            if (!confirm(`Anda yakin ingin top up ${formatRupiah(amount)} untuk ${currentUser.name}?`)) {
                return;
            }

            // Show loading
            topupBtn.disabled = true;
            topupBtn.innerHTML = '<span class="spinner"></span> Memproses...';

            try {
                const response = await fetch('{{ route("admin.topup.process") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        nomer_hp: currentUser.nomer_hp,
                        amount: amount
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showSuccessResult(data.data);
                    showToast(data.message);
                } else {
                    amountError.textContent = data.message || 'Gagal melakukan top up.';
                    amountError.classList.add('show');
                    showToast(data.message || 'Gagal melakukan top up.', 'error');
                }
            } catch (error) {
                amountError.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                amountError.classList.add('show');
                showToast('Terjadi kesalahan jaringan.', 'error');
            } finally {
                topupBtn.disabled = false;
                topupBtn.innerHTML = '<i class="fas fa-check-circle"></i> Proses Top Up';
            }
        }

        // ==================== SHOW SUCCESS RESULT ====================
        function showSuccessResult(data) {
            document.getElementById('resultName').textContent = data.name;
            document.getElementById('resultPhone').textContent = data.nomer_hp;
            document.getElementById('resultPrevSaldo').textContent = formatRupiah(data.previous_saldo);
            document.getElementById('resultAmount').textContent = '+ ' + formatRupiah(data.top_up_amount);
            document.getElementById('resultNewSaldo').textContent = formatRupiah(data.current_saldo);

            // Hide form sections, show result
            document.getElementById('searchSection').style.display = 'none';
            document.getElementById('userCard').classList.remove('show');
            document.getElementById('amountSection').style.display = 'none';
            document.getElementById('successResult').classList.add('show');
        }

        // ==================== RESET FORM ====================
        function resetForm() {
            currentUser = null;

            // Reset inputs
            document.getElementById('phoneInput').value = '';
            document.getElementById('amountInput').value = '';
            document.getElementById('phoneInput').classList.remove('error', 'success');

            // Reset errors
            document.querySelectorAll('.form-error').forEach(el => el.classList.remove('show'));

            // Reset presets
            document.querySelectorAll('.preset-btn').forEach(btn => btn.classList.remove('active'));

            // Show/hide sections
            document.getElementById('searchSection').style.display = 'block';
            document.getElementById('userCard').classList.remove('show');
            document.getElementById('amountSection').style.display = 'none';
            document.getElementById('successResult').classList.remove('show');

            // Focus phone input
            setTimeout(() => document.getElementById('phoneInput').focus(), 200);
        }

        // ==================== SIDEBAR MOBILE TOGGLE ====================
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const nav = document.querySelector('.nav');

            nav.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024 && (e.target === nav || e.target.matches('.nav::before'))) {
                    sidebar.classList.toggle('active');
                }
            });

            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) sidebar.classList.remove('active');
            });
        });
    </script>
</body>
</html>
