<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Penjual — E-Kanteen Admin</title>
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
            --yellow: #F59E0B;
            --yellow-light: #FEF3C7;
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
        .btn-success {
            background: var(--green);
            color: var(--white);
        }
        .btn-success:hover {
            background: #059669;
        }

        /* ========== FILTERS ========== */
        .filters {
            background: var(--white);
            padding: 20px 24px;
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            margin-bottom: 24px;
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
        }
        .filter-input:focus {
            outline: none;
            border-color: var(--orange);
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
        }
        .table th,
        .table td {
            padding: 12px 16px;
            text-align: left;
            border-bottom: 1px solid var(--gray-100);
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
        .status-pending {
            background: var(--yellow-light);
            color: var(--yellow);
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
        }
        .btn-edit {
            color: var(--blue);
            border-color: var(--blue);
        }
        .btn-edit:hover {
            background: var(--blue);
            color: var(--white);
        }
        .btn-approve {
            color: var(--green);
            border-color: var(--green);
        }
        .btn-approve:hover {
            background: var(--green);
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
                <a href="{{ route('admin.sellers') }}" class="menu-item active">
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
            <div class="page-title">Kelola Penjual</div>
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
                <h1>Kelola Penjual</h1>
                <p class="page-subtitle">Kelola semua penjual yang terdaftar di sistem E-Kanteen</p>
            </div>
            <div class="action-buttons">
                <button class="btn btn-success" onclick="addSeller()">
                    <i class="fas fa-plus"></i>
                    Tambah Penjual
                </button>
                <button class="btn btn-primary" onclick="exportSellers()">
                    <i class="fas fa-download"></i>
                    Export Data
                </button>
            </div>
        </div>

        <!-- Filters -->
        <div class="filters">
            <div class="filters-row">
                <div class="filter-group">
                    <label class="filter-label">Cari Penjual</label>
                    <input type="text" class="filter-input" placeholder="Nama, email, toko..." id="searchInput" style="width: 250px;">
                </div>
                <div class="filter-group">
                    <label class="filter-label">Status</label>
                    <select class="filter-input" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="active">Aktif</option>
                        <option value="pending">Menunggu Verifikasi</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Kategori</label>
                    <select class="filter-input" id="categoryFilter">
                        <option value="">Semua Kategori</option>
                        <option value="food">Makanan</option>
                        <option value="drink">Minuman</option>
                        <option value="snack">Cemilan</option>
                    </select>
                </div>
                <div class="filter-group" style="align-self: end;">
                    <button class="btn btn-primary" onclick="clearFilters()">
                        <i class="fas fa-refresh"></i>
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Sellers Table -->
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Penjual</th>
                        <th>Email</th>
                        <th>Nama Toko</th>
                        <th>Kategori</th>
                        <th>Terdaftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="sellersTableBody">
                    @php
                        $sellers = \App\Models\User::where('role', 'penjual')->latest()->get();
                    @endphp
                    @forelse($sellers as $index => $seller)
                    <tr data-seller-id="{{ $seller->id }}">
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <div class="user-avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                {{ strtoupper(substr($seller->name, 0, 1)) }}
                            </div>
                        </td>
                        <td>
                            <strong>{{ $seller->name }}</strong>
                        </td>
                        <td>{{ $seller->email }}</td>
                        <td>
                            <strong>Toko {{ $seller->name }}</strong>
                            <br><small style="color: var(--gray-400);">ID: #{{ str_pad($seller->id, 4, '0', STR_PAD_LEFT) }}</small>
                        </td>
                        <td>
                            <span style="padding: 2px 8px; background: var(--blue-light); color: var(--blue); border-radius: 12px; font-size: 0.75rem;">
                                Makanan
                            </span>
                        </td>
                        <td>{{ $seller->created_at->format('d M Y') }}</td>
                        <td>
                            @php
                                $status = $seller->status ?? 'pending';
                            @endphp
                            @if($status == 'pending')
                                <span class="status-badge status-pending">Pending</span>
                            @elseif($status == 'active')
                                <span class="status-badge status-active">Aktif</span>
                            @else
                                <span class="status-badge status-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons-table">
                                @if($status == 'pending')
                                    <button class="btn-sm btn-approve" onclick="approveSeller({{ $seller->id }})">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif
                                <button class="btn-sm btn-edit" onclick="editSeller({{ $seller->id }}, {{ json_encode($seller->name) }}, {{ json_encode($seller->email) }}, {{ json_encode($seller->nomer_hp ?? '') }}, {{ json_encode($status) }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-sm btn-delete" onclick="deleteSeller({{ $seller->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: var(--gray-400);">
                            <i class="fas fa-store" style="font-size: 2rem; margin-bottom: 8px; opacity: 0.5;"></i>
                            <p>Belum ada penjual yang terdaftar</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination-container">
                <div class="pagination-info">
                    Menampilkan {{ $sellers->count() }} dari {{ $sellers->count() }} penjual
                </div>
                <div class="pagination">
                    <button class="page-btn">&laquo;</button>
                    <button class="page-btn active">1</button>
                    <button class="page-btn">&raquo;</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Tambah Penjual -->
    <div id="addSellerModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 12px; padding: 32px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 24px;">
                <h3 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 1.3rem; font-weight: 600; color: var(--black);">Tambah Penjual Baru</h3>
                <button onclick="closeAddSellerModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--gray-400); cursor: pointer; margin-left: auto;">&times;</button>
            </div>
            <form id="addSellerForm">
                @csrf
                <div id="addModalAlert" style="display: none; padding: 12px; border-radius: 8px; margin-bottom: 16px;"></div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Nama Lengkap <span style="color: var(--red);">*</span></label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Email <span style="color: var(--red);">*</span></label>
                    <input type="email" name="email" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Nomor HP</label>
                    <input type="text" name="nomer_hp" style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Password <span style="color: var(--red);">*</span></label>
                    <input type="password" name="password" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Status <span style="color: var(--red);">*</span></label>
                    <select name="status" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                        <option value="pending">Pending (Menunggu Verifikasi)</option>
                        <option value="active">Aktif</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" onclick="closeAddSellerModal()" style="padding: 10px 20px; border: 1px solid var(--gray-300); background: white; color: var(--gray-600); border-radius: 8px; font-size: 0.9rem; cursor: pointer;">Batal</button>
                    <button type="submit" style="padding: 10px 20px; background: var(--orange); color: white; border: none; border-radius: 8px; font-size: 0.9rem; cursor: pointer;">Tambah Penjual</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Penjual -->
    <div id="editSellerModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 12px; padding: 32px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
            <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 24px;">
                <h3 style="margin: 0; font-family: 'Poppins', sans-serif; font-size: 1.3rem; font-weight: 600; color: var(--black);">Edit Penjual</h3>
                <button onclick="closeEditSellerModal()" style="background: none; border: none; font-size: 1.5rem; color: var(--gray-400); cursor: pointer; margin-left: auto;">&times;</button>
            </div>
            <form id="editSellerForm">
                @csrf
                @method('PUT')
                <input type="hidden" name="sellerId" id="editSellerId">
                <div id="editModalAlert" style="display: none; padding: 12px; border-radius: 8px; margin-bottom: 16px;"></div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Nama Lengkap <span style="color: var(--red);">*</span></label>
                    <input type="text" name="name" id="editSellerName" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Email <span style="color: var(--red);">*</span></label>
                    <input type="email" name="email" id="editSellerEmail" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Nomor HP</label>
                    <input type="text" name="nomer_hp" id="editSellerPhone" style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                </div>
                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 4px; font-size: 0.9rem; font-weight: 500; color: var(--gray-600);">Status <span style="color: var(--red);">*</span></label>
                    <select name="status" id="editSellerStatus" required style="width: 100%; padding: 10px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem;">
                        <option value="pending">Pending (Menunggu Verifikasi)</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif</option>
                    </select>
                </div>
                <div style="display: flex; gap: 12px; justify-content: flex-end;">
                    <button type="button" onclick="closeEditSellerModal()" style="padding: 10px 20px; border: 1px solid var(--gray-300); background: white; color: var(--gray-600); border-radius: 8px; font-size: 0.9rem; cursor: pointer;">Batal</button>
                    <button type="submit" style="padding: 10px 20px; background: var(--blue); color: white; border: none; border-radius: 8px; font-size: 0.9rem; cursor: pointer;">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // ==================== SIDEBAR FUNCTIONALITY ====================
        const sidebar = document.getElementById('sidebar');
        const nav = document.querySelector('.nav');

        document.addEventListener('DOMContentLoaded', function() {
            // Mobile sidebar toggle
            nav.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024 && (e.target === nav || e.target.matches('.nav::before'))) {
                    sidebar.classList.toggle('active');
                }
            });
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
            }
        });

        // ==================== SEARCH & FILTER FUNCTIONALITY ====================
        function filterSellers() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const categoryFilter = document.getElementById('categoryFilter').value;

            const rows = document.querySelectorAll('#sellersTableBody tr[data-seller-id]');

            rows.forEach(row => {
                const name = row.cells[2].textContent.toLowerCase();
                const email = row.cells[3].textContent.toLowerCase();
                const storeName = row.cells[4].textContent.toLowerCase();
                const status = row.cells[7].textContent.toLowerCase();

                let showRow = true;

                // Search filter
                if (searchTerm && !name.includes(searchTerm) && !email.includes(searchTerm) && !storeName.includes(searchTerm)) {
                    showRow = false;
                }

                // Status filter
                if (statusFilter) {
                    const rowStatus = status.includes('pending') ? 'pending' : (status.includes('aktif') ? 'active' : 'inactive');
                    if (statusFilter !== rowStatus) {
                        showRow = false;
                    }
                }

                row.style.display = showRow ? '' : 'none';
            });
        }

        // Add event listeners for real-time filtering
        document.getElementById('searchInput').addEventListener('input', filterSellers);
        document.getElementById('statusFilter').addEventListener('change', filterSellers);
        document.getElementById('categoryFilter').addEventListener('change', filterSellers);

        function clearFilters() {
            document.getElementById('searchInput').value = '';
            document.getElementById('statusFilter').value = '';
            document.getElementById('categoryFilter').value = '';
            filterSellers();
        }

        // ==================== SELLER ACTIONS ====================
        function addSeller() {
            document.getElementById('addSellerModal').style.display = 'flex';
        }

        function closeAddSellerModal() {
            document.getElementById('addSellerModal').style.display = 'none';
            document.getElementById('addSellerForm').reset();
            hideAlert('addModalAlert');
        }

        function editSeller(sellerId, name, email, phone, status) {
            document.getElementById('editSellerId').value = sellerId;
            document.getElementById('editSellerName').value = name;
            document.getElementById('editSellerEmail').value = email;
            document.getElementById('editSellerPhone').value = phone || '';
            document.getElementById('editSellerStatus').value = status;
            document.getElementById('editSellerModal').style.display = 'flex';
        }

        function closeEditSellerModal() {
            document.getElementById('editSellerModal').style.display = 'none';
            document.getElementById('editSellerForm').reset();
            hideAlert('editModalAlert');
        }

        function showAlert(elementId, message, type = 'error') {
            const alertEl = document.getElementById(elementId);
            // Handle multiline messages
            if (message.includes('\n')) {
                alertEl.innerHTML = message.replace(/\n/g, '<br>');
            } else {
                alertEl.textContent = message;
            }
            alertEl.style.display = 'block';
            alertEl.style.background = type === 'success' ? 'var(--green-light)' : 'var(--red-light)';
            alertEl.style.color = type === 'success' ? 'var(--green)' : 'var(--red)';
            alertEl.style.border = `1px solid ${type === 'success' ? 'var(--green)' : 'var(--red)'}`;
        }

        function hideAlert(elementId) {
            document.getElementById(elementId).style.display = 'none';
        }

        // Handle Add Seller Form
        document.getElementById('addSellerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Menambahkan...';

            try {
                const response = await fetch('{{ route("admin.sellers.store") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const result = await response.json();

                if (result.success) {
                    showAlert('addModalAlert', result.message, 'success');
                    setTimeout(() => {
                        closeAddSellerModal();
                        location.reload(); // Reload untuk update table
                    }, 1500);
                } else {
                    showAlert('addModalAlert', result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('addModalAlert', 'Terjadi kesalahan sistem');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });

        // Handle Edit Seller Form
        document.getElementById('editSellerForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const sellerId = formData.get('sellerId');
            const submitBtn = e.target.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;

            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengupdate...';
            hideAlert('editModalAlert');

            // Add _method untuk Laravel PUT simulation
            formData.append('_method', 'PUT');

            try {
                const response = await fetch(`{{ route("admin.sellers.update", ['id' => '__ID__']) }}`.replace('__ID__', sellerId), {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    showAlert('editModalAlert', result.message, 'success');
                    setTimeout(() => {
                        closeEditSellerModal();
                        location.reload(); // Reload untuk update table
                    }, 1500);
                } else {
                    // Handle validation errors
                    if (result.errors) {
                        let errorMessage = 'Validation errors:\n';
                        Object.values(result.errors).forEach(errors => {
                            errors.forEach(error => {
                                errorMessage += '• ' + error + '\n';
                            });
                        });
                        showAlert('editModalAlert', errorMessage);
                    } else {
                        showAlert('editModalAlert', result.message || 'Terjadi kesalahan saat mengupdate data');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                showAlert('editModalAlert', 'Terjadi kesalahan sistem. Silakan coba lagi.');
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });

        async function approveSeller(sellerId) {
            if (confirm('Apakah Anda yakin ingin menyetujui penjual ini?')) {
                try {
                    const response = await fetch(`{{ route("admin.sellers.approve", ['id' => '__ID__']) }}`.replace('__ID__', sellerId), {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Update status badge in table
                        const row = document.querySelector(`tr[data-seller-id="${sellerId}"]`);
                        const statusCell = row.cells[7];
                        statusCell.innerHTML = '<span class="status-badge status-active">Aktif</span>';

                        // Remove approve button
                        const actionCell = row.cells[8];
                        const approveBtn = actionCell.querySelector('.btn-approve');
                        if (approveBtn) approveBtn.remove();

                        alert(result.message);
                    } else {
                        alert(result.message || 'Terjadi kesalahan');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan sistem');
                }
            }
        }

        async function deleteSeller(sellerId) {
            if (confirm('Apakah Anda yakin ingin menghapus penjual ini? Data yang dihapus tidak dapat dikembalikan.')) {
                try {
                    const response = await fetch(`{{ route("admin.sellers.delete", ['id' => '__ID__']) }}`.replace('__ID__', sellerId), {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    });

                    const result = await response.json();

                    if (result.success) {
                        // Remove row from table
                        const row = document.querySelector(`tr[data-seller-id="${sellerId}"]`);
                        if (row) row.remove();

                        alert(result.message);
                    } else {
                        alert(result.message || 'Terjadi kesalahan');
                    }
                } catch (error) {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan sistem');
                }
            }
        }

        function exportSellers() {
            alert('Export functionality will be implemented');
            // TODO: Implement export to CSV/Excel
        }
    </script>
</body>
</html>
