<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keuangan — E-Kanteen</title>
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
            --gray-300: #D1D5DB;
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
            --yellow-light: #FFFBEB;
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
        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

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
        .menu-item i { width: 20px; text-align: center; font-size: 1.1rem; }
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
        .page-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--black);
            margin: 0 0 4px 0;
        }
        .page-header p {
            color: var(--gray-500);
            font-size: 0.95rem;
            margin: 0;
        }

        /* ========== STATS GRID ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 32px;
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
            align-items: center;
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
        .stat-icon.saldo { background: var(--green-light); color: var(--green); }
        .stat-icon.withdrawn { background: var(--blue-light); color: var(--blue); }
        .stat-icon.pending { background: var(--yellow-light); color: var(--yellow); }
        .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 4px;
        }
        .stat-label {
            color: var(--gray-500);
            font-size: 0.9rem;
        }

        /* ========== WITHDRAW SECTION ========== */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 24px;
        }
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
            padding: 24px;
        }

        /* ========== FORM ========== */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--black);
            transition: border-color 0.2s;
            background: var(--white);
        }
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        .form-hint {
            font-size: 0.8rem;
            color: var(--gray-400);
            margin-top: 6px;
        }
        .available-balance {
            background: var(--green-light);
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .available-balance i {
            color: var(--green);
            font-size: 1.1rem;
        }
        .available-balance .label {
            font-size: 0.85rem;
            color: var(--gray-600);
        }
        .available-balance .value {
            font-weight: 700;
            color: var(--green);
            font-size: 1rem;
            margin-left: auto;
        }

        .btn-withdraw {
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
        }
        .btn-withdraw:hover {
            background: var(--orange-hover);
        }
        .btn-withdraw:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* ========== TABLE ========== */
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-500);
            border-bottom: 1px solid var(--gray-200);
            white-space: nowrap;
        }
        table td {
            padding: 14px 16px;
            font-size: 0.9rem;
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100);
        }
        table tr:hover td {
            background: var(--gray-50);
        }
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .status-pending { background: var(--yellow-light); color: var(--yellow); }
        .status-approved { background: var(--green-light); color: var(--green); }
        .status-rejected { background: var(--red-light); color: var(--red); }

        .empty-state {
            text-align: center;
            padding: 48px 16px;
            color: var(--gray-400);
        }
        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 12px;
            opacity: 0.5;
        }
        .empty-state p {
            margin: 0;
            font-size: 0.9rem;
        }

        /* ========== PAGINATION ========== */
        .pagination-wrapper {
            padding: 16px 24px;
            display: flex;
            justify-content: center;
        }
        .pagination-wrapper nav p { font-size: 0.85rem; color: var(--gray-500); }
        .pagination-wrapper nav span, .pagination-wrapper nav a {
            padding: 6px 12px;
            margin: 0 2px;
            border-radius: 6px;
            font-size: 0.85rem;
        }
        .pagination-wrapper nav span.bg-blue-50 {
            background: var(--orange) !important;
            color: var(--white) !important;
        }

        /* ========== ALERT ========== */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: none;
        }
        .alert.show { display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--green-light); color: var(--green); border: 1px solid #a7f3d0; }
        .alert-error { background: var(--red-light); color: var(--red); border: 1px solid #fecaca; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 100px 16px 50px; }
            .header { left: 0; }
            .nav::before {
                content: '';
                width: 24px;
                height: 24px;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23374151'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 6h16M4 12h16M4 18h16'%3e%3c/path%3e%3c/svg%3e");
                cursor: pointer;
                margin-right: 16px;
            }
            .stats-grid { grid-template-columns: 1fr; }
            .content-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 768px) {
            .nav { padding: 0 16px; }
            .user-meta { display: none; }
        }
    </style>
</head>
<body>
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('penjual.dashboard') }}" class="sidebar-logo">
                <span class="e-">e-</span><span class="kanteen">kanteen</span>
            </a>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-label">Menu Utama</div>
                <a href="{{ route('penjual.dashboard') }}" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Manajemen Toko</div>
                <a href="{{ route('penjual.products') }}" class="menu-item">
                    <i class="fas fa-box"></i>
                    <span>Produk Saya</span>
                </a>
                <a href="{{ route('penjual.products.create') }}" class="menu-item">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="{{ route('penjual.orders') }}" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pesanan Masuk</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Keuangan</div>
                <a href="{{ route('penjual.keuangan') }}" class="menu-item active">
                    <i class="fas fa-wallet"></i>
                    <span>Keuangan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Pengaturan</div>
                <a href="{{ route('penjual.profil-toko') }}" class="menu-item">
                    <i class="fas fa-store"></i>
                    <span>Profil Toko</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <div class="page-title">Keuangan</div>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">Penjual</div>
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
            <div>
                <h1>Keuangan</h1>
                <p>Kelola saldo dan tarik uang Anda</p>
            </div>
        </div>

        <!-- Alert -->
        <div class="alert alert-success" id="alertSuccess">
            <i class="fas fa-check-circle"></i>
            <span id="alertSuccessMsg"></span>
        </div>
        <div class="alert alert-error" id="alertError">
            <i class="fas fa-exclamation-circle"></i>
            <span id="alertErrorMsg"></span>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon saldo">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="stat-value">Rp {{ number_format($user->saldo, 0, ',', '.') }}</div>
                <div class="stat-label">Saldo Saat Ini</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon withdrawn">
                        <i class="fas fa-arrow-circle-down"></i>
                    </div>
                </div>
                <div class="stat-value">Rp {{ number_format($totalWithdrawn, 0, ',', '.') }}</div>
                <div class="stat-label">Total Sudah Ditarik</div>
            </div>

            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon pending">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
                <div class="stat-value">Rp {{ number_format($pendingWithdrawals, 0, ',', '.') }}</div>
                <div class="stat-label">Menunggu Diproses</div>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="content-grid">
            <!-- Withdrawal Form -->
            <div class="widget">
                <div class="widget-header">
                    <h3><i class="fas fa-money-bill-wave" style="color: var(--orange); margin-right: 8px;"></i>Tarik Saldo</h3>
                    <p>Tukarkan saldo menjadi uang tunai melalui admin</p>
                </div>
                <div class="widget-content">
                    <div class="available-balance">
                        <i class="fas fa-info-circle"></i>
                        <span class="label">Saldo tersedia</span>
                        <span class="value" id="availableBalance">Rp {{ number_format($user->saldo - $pendingWithdrawals, 0, ',', '.') }}</span>
                    </div>

                    <form id="withdrawForm">
                        <div class="form-group">
                            <label for="amount">Jumlah Penarikan</label>
                            <input type="number" id="amount" name="amount" min="10000" step="1000" placeholder="Masukkan jumlah (min. Rp 10.000)">
                            <p class="form-hint">Minimal penarikan Rp 10.000. Pajak 3% akan dikenakan pada setiap penarikan.</p>
                        </div>

                        <div class="form-group">
                            <label for="notes">Catatan (opsional)</label>
                            <textarea id="notes" name="notes" placeholder="Contoh: Mohon diproses hari ini"></textarea>
                        </div>

                        <button type="submit" class="btn-withdraw" id="btnWithdraw">
                            <i class="fas fa-paper-plane"></i> Ajukan Penarikan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Withdrawal History -->
            <div class="widget">
                <div class="widget-header">
                    <h3><i class="fas fa-history" style="color: var(--blue); margin-right: 8px;"></i>Riwayat Penarikan</h3>
                    <p>Daftar semua permintaan penarikan Anda</p>
                </div>
                @if($withdrawals->isEmpty())
                    <div class="empty-state">
                        <i class="fas fa-receipt"></i>
                        <p>Belum ada riwayat penarikan</p>
                    </div>
                @else
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Pajak (3%)</th>
                                    <th>Diterima</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($withdrawals as $w)
                                    <tr>
                                        <td>{{ $w->created_at->format('d M Y, H:i') }}</td>
                                        <td style="font-weight: 600;">Rp {{ number_format($w->amount, 0, ',', '.') }}</td>
                                        <td style="color: var(--red); font-size: 0.85rem;">- Rp {{ number_format($w->tax_amount, 0, ',', '.') }}</td>
                                        <td style="font-weight: 600; color: var(--green);">Rp {{ number_format($w->net_amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($w->status === 'pending')
                                                <span class="status-badge status-pending"><i class="fas fa-clock"></i> Menunggu</span>
                                            @elseif($w->status === 'approved')
                                                <span class="status-badge status-approved"><i class="fas fa-check"></i> Disetujui</span>
                                            @else
                                                <span class="status-badge status-rejected"><i class="fas fa-times"></i> Ditolak</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($w->admin_notes)
                                                <small style="color: var(--gray-500);">{{ $w->admin_notes }}</small>
                                            @elseif($w->notes)
                                                <small style="color: var(--gray-400);">{{ $w->notes }}</small>
                                            @else
                                                <small style="color: var(--gray-300);">-</small>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($withdrawals->hasPages())
                        <div class="pagination-wrapper">
                            {{ $withdrawals->links() }}
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const nav = document.querySelector('.nav');

        document.addEventListener('DOMContentLoaded', function() {
            nav.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024 && (e.target === nav || e.target.matches('.nav::before'))) {
                    sidebar.classList.toggle('active');
                }
            });

            // Withdraw form submission
            const form = document.getElementById('withdrawForm');
            const btn = document.getElementById('btnWithdraw');

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const amount = document.getElementById('amount').value;
                const notes = document.getElementById('notes').value;

                if (!amount || amount < 10000) {
                    showAlert('error', 'Jumlah penarikan minimal Rp 10.000.');
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

                fetch('{{ route("penjual.keuangan.withdraw") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ amount: parseFloat(amount), notes: notes })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showAlert('success', data.message);
                        form.reset();
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        showAlert('error', data.message);
                    }
                })
                .catch(err => {
                    showAlert('error', 'Terjadi kesalahan. Silakan coba lagi.');
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="fas fa-paper-plane"></i> Ajukan Penarikan';
                });
            });
        });

        function showAlert(type, msg) {
            const successEl = document.getElementById('alertSuccess');
            const errorEl = document.getElementById('alertError');
            successEl.classList.remove('show');
            errorEl.classList.remove('show');

            if (type === 'success') {
                document.getElementById('alertSuccessMsg').textContent = msg;
                successEl.classList.add('show');
            } else {
                document.getElementById('alertErrorMsg').textContent = msg;
                errorEl.classList.add('show');
            }

            setTimeout(() => {
                successEl.classList.remove('show');
                errorEl.classList.remove('show');
            }, 5000);
        }

        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) sidebar.classList.remove('active');
        });

        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 20) {
                header.style.boxShadow = '0 2px 8px rgba(0,0,0,0.08)';
            } else {
                header.style.boxShadow = 'none';
            }
        });
    </script>
</body>
</html>
