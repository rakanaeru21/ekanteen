<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Pengguna — E-Kanteen Admin</title>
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

        /* ========== HEADER ========== */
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
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }
        .btn-primary {
            background: var(--orange);
            color: var(--white);
        }
        .btn-primary:hover {
            background: var(--orange-hover);
        }

        /* ========== FILTERS ========== */
        .filters {
            background: var(--white);
            padding: 20px 24px;
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            margin-bottom: 24px;
            position: relative;
        }
        .filters::before {
            content: '';
            position: absolute;
            top: -2px;
            left: -2px;
            right: -2px;
            bottom: -2px;
            background: linear-gradient(45deg, var(--orange), var(--orange-hover));
            border-radius: 12px;
            opacity: {{ request()->hasAny(['search', 'kelas', 'jurusan', 'status']) ? '0.3' : '0' }};
            z-index: -1;
            transition: opacity 0.3s ease;
        }
        .filters-row {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .filter-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--gray-600);
        }
        .filter-input {
            padding: 8px 12px;
            border: 1px solid var(--gray-200);
            border-radius: 6px;
            font-size: 0.9rem;
            background: var(--white);
            transition: all 0.2s;
            position: relative;
        }
        .filter-input:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 2px rgba(255, 107, 0, 0.1);
        }
        .filter-input.loading {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%23FF6B00' d='M12,4a8,8,0,0,1,7.89,6.7A1.53,1.53,0,0,0,21.38,12h0a1.5,1.5,0,0,0,1.48-1.75,11,11,0,0,0-21.72,0A1.5,1.5,0,0,0,2.62,12h0a1.53,1.53,0,0,0,1.49-1.3A8,8,0,0,1,12,4Z'%3E%3CanimateTransform attributeName='transform' dur='0.75s' repeatCount='indefinite' type='rotate' values='0 12 12;360 12 12'/%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 8px center;
            background-size: 16px;
            padding-right: 32px;
        }

        /* ========== TABLE ========== */
        .table-container {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        .table th,
        .table td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid var(--gray-100);
            vertical-align: middle;
        }
        .table th {
            background: var(--gray-50);
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--gray-700);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table td {
            font-size: 0.9rem;
            color: var(--gray-700);
        }
        .table tr:hover {
            background: var(--gray-50);
        }

        /* ========== BADGES & STATUS ========== */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-active {
            background: var(--green-light);
            color: var(--green);
        }
        .status-inactive {
            background: var(--red-light);
            color: var(--red);
        }

        /* ========== ACTION BUTTONS ========== */
        .action-buttons-table {
            display: flex;
            gap: 8px;
        }
        .btn-sm {
            padding: 6px 8px;
            font-size: 0.8rem;
            border-radius: 6px;
            border: 1px solid;
            background: transparent;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-detail {
            color: var(--green);
            border-color: var(--green);
        }
        .btn-detail:hover {
            background: var(--green);
            color: var(--white);
        }
        .btn-edit {
            color: var(--blue);
            border-color: var(--blue);
        }
        .btn-edit:hover {
            background: var(--blue);
            color: var(--white);
        }
        .btn-delete {
            color: var(--red);
            border-color: var(--red);
        }
        .btn-delete:hover {
            background: var(--red);
            color: var(--white);
        }

        /* ========== PAGINATION ========== */
        .pagination-container {
            display: flex;
            justify-content: between;
            align-items: center;
            padding: 20px 24px;
            border-top: 1px solid var(--gray-100);
        }
        .pagination-info {
            color: var(--gray-500);
            font-size: 0.9rem;
        }
        .pagination {
            display: flex;
            gap: 8px;
            margin-left: auto;
        }
        .page-btn {
            padding: 8px 12px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-600);
            font-size: 0.85rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .page-btn:hover,
        .page-btn.active {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }

        /* ========== MODAL ========== */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            animation: fadeIn 0.3s ease;
        }
        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .modal-content {
            background: var(--white);
            border-radius: 16px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            animation: slideInUp 0.3s ease;
            box-shadow: 0 20px 60px rgba(0,0,0,0.2);
        }
        .modal-header {
            padding: 24px 32px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-header h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--black);
            margin: 0;
        }
        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--gray-400);
            cursor: pointer;
            padding: 4px;
            border-radius: 50%;
            transition: all 0.2s;
        }
        .modal-close:hover {
            background: var(--gray-100);
            color: var(--gray-600);
        }
        .modal-body {
            padding: 32px;
        }
        .user-detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 24px;
        }
        .detail-card {
            background: var(--gray-50);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid var(--gray-100);
        }
        .detail-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .detail-value {
            font-size: 1rem;
            font-weight: 500;
            color: var(--black);
            word-break: break-all;
        }
        .user-avatar-large {
            width: 80px;
            height: 80px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 2rem;
            margin: 0 auto 24px;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* ========== RESPONSIVE ========== */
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
        }
        @media (max-width: 768px) {
            .filters-row {
                flex-direction: column;
                align-items: stretch;
            }
            .table-container {
                overflow-x: auto;
            }
            .table th:first-child,
            .table td:first-child {
                display: none;
            }
            .table {
                min-width: 600px;
            }
            .user-meta {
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
                <i class="fas fa-utensils"></i>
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
                <a href="{{ route('admin.users') }}" class="menu-item active">
                    <i class="fas fa-users"></i>
                    <span>Kelola Pengguna</span>
                    <span class="menu-badge">{{ \App\Models\User::where('role', 'user')->count() }}</span>
                </a>
                <a href="{{ route('admin.sellers') }}" class="menu-item">
                    <i class="fas fa-store"></i>
                    <span>Kelola Penjual</span>
                    <span class="menu-badge">{{ \App\Models\User::where('role', 'penjual')->count() }}</span>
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
            <div class="page-title">Kelola Pengguna</div>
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
        @php
            // Get filter parameters
            $search = request('search');
            $kelas = request('kelas');
            $jurusan = request('jurusan');
            $status = request('status');

            // Get unique values for filter options first
            $availableKelas = \App\Models\User::where('role', 'user')
                ->whereNotNull('kelas')
                ->distinct()
                ->pluck('kelas')
                ->sort()
                ->values();

            $availableJurusan = \App\Models\User::where('role', 'user')
                ->whereNotNull('jurusan')
                ->distinct()
                ->pluck('jurusan')
                ->sort()
                ->values();

            // Build query with filters
            $query = \App\Models\User::where('role', 'user');

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'LIKE', '%' . $search . '%')
                      ->orWhere('email', 'LIKE', '%' . $search . '%')
                      ->orWhere('nomer_hp', 'LIKE', '%' . $search . '%');
                });
            }

            if ($kelas) {
                $query->where('kelas', $kelas);
            }

            if ($jurusan) {
                $query->where('jurusan', $jurusan);
            }

            // For now, we'll assume all users are active unless we have a status field
            // if ($status) {
            //     $query->where('status', $status);
            // }

            $users = $query->latest()->get();
        @endphp
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-content">
                <h1>Kelola Pengguna</h1>
                <p class="page-subtitle">Kelola semua pengguna yang terdaftar di sistem E-Kanteen</p>
            </div>
            <div class="action-buttons">
                <button class="btn btn-primary" onclick="exportUsers()">
                    <i class="fas fa-download"></i>
                    Export Data
                </button>
            </div>
        </div>

        <!-- Filters -->
        <form method="GET" action="{{ route('admin.users') }}" id="filterForm">
            <div class="filters">
                <div class="filters-row">
                    <div class="filter-group">
                        <label class="filter-label">Cari Pengguna</label>
                        <input type="text" name="search" class="filter-input" placeholder="Ketik nama, email, no HP..." value="{{ request('search') }}" style="width: 250px;">
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Kelas</label>
                        <select name="kelas" class="filter-input">
                            <option value="">Semua Kelas</option>
                            @foreach($availableKelas as $kelasOption)
                                <option value="{{ $kelasOption }}" {{ request('kelas') == $kelasOption ? 'selected' : '' }}>
                                    Kelas {{ $kelasOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Jurusan</label>
                        <select name="jurusan" class="filter-input">
                            <option value="">Semua Jurusan</option>
                            @foreach($availableJurusan as $jurusanOption)
                                <option value="{{ $jurusanOption }}" {{ request('jurusan') == $jurusanOption ? 'selected' : '' }}>
                                    {{ $jurusanOption }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-group">
                        <label class="filter-label">Status</label>
                        <select name="status" class="filter-input">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="filter-group" style="align-self: end;">
                        @if(request()->hasAny(['search', 'kelas', 'jurusan', 'status']))
                            <a href="{{ route('admin.users') }}" class="btn" style="background: var(--red); color: var(--white); border: none;">
                                <i class="fas fa-times"></i>
                                Reset Filter
                            </a>
                        @else
                            <div style="padding: 8px 16px; color: var(--gray-500); font-size: 0.85rem;">Filter otomatis</div>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        <!-- Users Table -->
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 250px;">Siswa</th>
                        <th style="width: 200px;">Kelas & Jurusan</th>
                        <th style="width: 100px;">Status</th>
                        <th style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    @forelse($users as $index => $user)
                    <tr data-user-id="{{ $user->id }}">
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <div class="user-avatar" style="width: 40px; height: 40px; font-size: 0.9rem; flex-shrink: 0;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div style="min-width: 0; flex: 1;">
                                    <div style="font-weight: 600; color: var(--black); font-size: 0.95rem; margin-bottom: 2px;">
                                        {{ $user->name }}
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--gray-500); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                        {{ $user->email }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 0.9rem; color: var(--gray-700);">
                                @if($user->kelas || $user->jurusan)
                                    <div style="font-weight: 500; margin-bottom: 2px;">
                                        {{ $user->kelas ? 'Kelas ' . $user->kelas : 'Kelas -' }}
                                    </div>
                                    <div style="font-size: 0.8rem; color: var(--gray-500);">
                                        {{ $user->jurusan ?? 'Jurusan belum diisi' }}
                                    </div>
                                @else
                                    <span style="color: var(--gray-400); font-style: italic;">Belum diisi</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-active">Aktif</span>
                        </td>
                        <td>
                            <div class="action-buttons-table">
                                <button class="btn-sm btn-detail" onclick="viewUserDetail({{ $user->id }})" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn-sm btn-edit" onclick="editUser({{ $user->id }})" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-sm btn-delete" onclick="deleteUser({{ $user->id }})" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 40px; color: var(--gray-400);">
                            <i class="fas fa-users" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.5;"></i>
                            <p>Belum ada pengguna yang terdaftar</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-container">
                <div class="pagination-info">
                    @php
                        $totalUsers = \App\Models\User::where('role', 'user')->count();
                    @endphp
                    Menampilkan {{ $users->count() }} dari {{ $totalUsers }} pengguna
                    @if(request()->hasAny(['search', 'kelas', 'jurusan', 'status']))
                        <span style="color: var(--orange); font-weight: 500;"> (difilter)</span>
                    @endif
                </div>
                <div class="pagination">
                    <!-- Pagination will be implemented later with Laravel paginate -->
                    <button class="page-btn active">1</button>
                </div>
            </div>
        </div>
    </main>

    <!-- ==================== MODAL DETAIL SISWA ==================== -->
    <div id="userDetailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Siswa</h2>
                <button class="modal-close" onclick="closeUserDetail()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-avatar-large" id="modalUserAvatar"></div>

                <div class="user-detail-grid">
                    <div class="detail-card">
                        <div class="detail-label">Nama Lengkap</div>
                        <div class="detail-value" id="modalUserName">-</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Email</div>
                        <div class="detail-value" id="modalUserEmail">-</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">No. HP / WhatsApp</div>
                        <div class="detail-value" id="modalUserPhone" style="display: flex; align-items: center; gap: 12px;">-</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Kelas</div>
                        <div class="detail-value" id="modalUserKelas">-</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Jurusan</div>
                        <div class="detail-value" id="modalUserJurusan">-</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Tanggal Daftar</div>
                        <div class="detail-value" id="modalUserCreated">-</div>
                    </div>
                    <div class="detail-card">
                        <div class="detail-label">Status Akun</div>
                        <div class="detail-value">Aktif</div>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="detail-card" style="margin-top: 16px;">
                    <div class="detail-label">ID Pengguna</div>
                    <div class="detail-value" id="modalUserId">-</div>
                </div>

                <!-- Action Buttons -->
                <div style="display: flex; gap: 12px; margin-top: 24px; justify-content: flex-end;">
                    <button class="btn" onclick="editUserFromModal()" style="background: var(--blue); color: var(--white); border: none;">
                        <i class="fas fa-edit"></i>
                        Edit Data
                    </button>
                    <button class="btn" onclick="closeUserDetail()" style="background: var(--gray-200); color: var(--gray-700); border: none;">
                        <i class="fas fa-times"></i>
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ==================== SIDEBAR FUNCTIONALITY ====================
        const sidebar = document.getElementById('sidebar');
        const nav = document.querySelector('.nav');

        // ==================== MAIN INITIALIZATION ====================
        document.addEventListener('DOMContentLoaded', function() {

            // Mobile sidebar toggle
            nav.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024 && (e.target === nav || e.target.matches('.nav::before'))) {
                    sidebar.classList.toggle('active');
                }
            });

            // ==================== AUTO-FILTER FUNCTIONALITY ====================
            const filterForm = document.getElementById('filterForm');
            let searchTimeout;

            // Function to show loading state
            function showLoading(element) {
                element.classList.add('loading');
            }

            // Function to hide loading state
            function hideLoading(element) {
                element.classList.remove('loading');
            }

            // Auto-submit when dropdown filters change
            const filterSelects = document.querySelectorAll('select[name="kelas"], select[name="jurusan"], select[name="status"]');

            filterSelects.forEach(select => {
                select.addEventListener('change', function() {
                    console.log('Dropdown changed:', this.name, this.value);
                    showLoading(this);
                    filterForm.submit();
                });
            });

            // Auto-submit for search input with debounce
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const input = this;
                    clearTimeout(searchTimeout);

                    console.log('Search input:', input.value);

                    if (input.value.length > 0) {
                        showLoading(input);
                    } else {
                        hideLoading(input);
                    }

                    searchTimeout = setTimeout(() => {
                        console.log('Submitting search form');
                        filterForm.submit();
                    }, 500); // Wait 500ms after user stops typing
                });

                // Immediate submit on Enter key
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        clearTimeout(searchTimeout);
                        console.log('Enter pressed - immediate submit');
                        showLoading(this);
                        filterForm.submit();
                    }
                });
            }
        });

        // ==================== RESPONSIVE SIDEBAR ====================
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
            }
        });

        // ==================== UTILITY FUNCTIONS ====================
        function clearFilters() {
            window.location.href = '{{ route("admin.users") }}';
        }

        // ==================== USER ACTIONS ====================
        let currentUserId = null;
        const allUsers = @json($users); // Pass users data to JavaScript

        function viewUserDetail(userId) {
            currentUserId = userId;
            const user = allUsers.find(u => u.id === userId);

            if (!user) {
                alert('Data pengguna tidak ditemukan');
                return;
            }

            // Populate modal with user data
            document.getElementById('modalUserAvatar').textContent = user.name.charAt(0).toUpperCase();
            document.getElementById('modalUserName').textContent = user.name || '-';
            document.getElementById('modalUserEmail').textContent = user.email || '-';

            // Handle phone number with action buttons
            const phoneContainer = document.getElementById('modalUserPhone');
            const phoneNumber = user.nomer_hp;

            if (phoneNumber) {
                const cleanPhone = phoneNumber.replace(/[^0-9]/g, '');
                const whatsappUrl = `https://wa.me/62${cleanPhone.startsWith('0') ? cleanPhone.substring(1) : cleanPhone}`;
                const telUrl = `tel:${phoneNumber}`;

                phoneContainer.innerHTML = `
                    <span>${phoneNumber}</span>
                    <div style="display: flex; gap: 8px;">
                        <button onclick="window.open('${whatsappUrl}', '_blank')"
                                class="btn-sm" style="background: #25D366; color: white; border: none; padding: 4px 8px; border-radius: 4px;"
                                title="Chat WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                        <button onclick="window.open('${telUrl}')"
                                class="btn-sm" style="background: var(--blue); color: white; border: none; padding: 4px 8px; border-radius: 4px;"
                                title="Telepon">
                            <i class="fas fa-phone"></i>
                        </button>
                    </div>
                `;
            } else {
                phoneContainer.innerHTML = '<span style="color: var(--gray-400);">Belum diisi</span>';
            }

            document.getElementById('modalUserKelas').textContent = user.kelas ? 'Kelas ' + user.kelas : 'Belum diisi';
            document.getElementById('modalUserJurusan').textContent = user.jurusan || 'Belum diisi';
            document.getElementById('modalUserId').textContent = user.id || '-';

            // Format created date
            if (user.created_at) {
                const date = new Date(user.created_at);
                const options = {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                };
                document.getElementById('modalUserCreated').textContent = date.toLocaleDateString('id-ID', options);
            } else {
                document.getElementById('modalUserCreated').textContent = '-';
            }

            // Show modal
            document.getElementById('userDetailModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeUserDetail() {
            document.getElementById('userDetailModal').classList.remove('active');
            document.body.style.overflow = 'auto';
            currentUserId = null;
        }

        function editUserFromModal() {
            if (currentUserId) {
                closeUserDetail();
                editUser(currentUserId);
            }
        }

        // Close modal when clicking outside
        document.addEventListener('click', function(e) {
            const modal = document.getElementById('userDetailModal');
            if (e.target === modal) {
                closeUserDetail();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeUserDetail();
            }
        });
        function editUser(userId) {
            alert('Edit user functionality will be implemented');
            // TODO: Implement edit user modal/page
        }

        function deleteUser(userId) {
            if (confirm('Apakah Anda yakin ingin menghapus pengguna ini?')) {
                alert('Delete user functionality will be implemented');
                // TODO: Implement delete user via AJAX
            }
        }

        function exportUsers() {
            // Get current filter parameters
            const params = new URLSearchParams(window.location.search);
            params.append('export', 'csv');

            // Create download link with current filters
            const exportUrl = '{{ route("admin.users") }}?' + params.toString();

            // For now, show alert. Later implement actual export
            alert('Export akan diimplementasikan dengan URL: ' + exportUrl);
            // window.location.href = exportUrl;
        }
    </script>
</body>
</html>
