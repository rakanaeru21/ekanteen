<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Penarikan Saldo — E-Kanteen</title>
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

        /* ========== ANIMATIONS ========== */
        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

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
        .header-right { display: flex; align-items: center; gap: 16px; }
        .user-info { display: flex; align-items: center; gap: 12px; color: var(--gray-600); }
        .user-avatar {
            width: 44px; height: 44px;
            background: var(--orange); border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: var(--white); font-weight: 700; font-size: 1.1rem;
        }
        .user-meta { display: flex; flex-direction: column; }
        .user-name { font-weight: 600; font-size: 0.95rem; color: var(--black); }
        .user-role { font-size: 0.78rem; color: var(--gray-400); font-weight: 500; }
        .logout-btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 16px; border: 1px solid var(--gray-300);
            border-radius: 50px; color: var(--gray-600);
            font-size: 0.9rem; font-weight: 500; cursor: pointer;
            transition: all 0.25s; background: var(--white);
        }
        .logout-btn:hover { background: var(--gray-50); border-color: var(--gray-400); }

        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: 280px; height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--gray-100);
            z-index: 999; overflow-y: auto;
            scrollbar-width: none;
        }
        .sidebar::-webkit-scrollbar { display: none; }
        .sidebar-header { padding: 24px; border-bottom: 1px solid var(--gray-100); }
        .sidebar-logo {
            font-family: 'Poppins', sans-serif; font-size: 1.4rem; font-weight: 700;
            display: flex; align-items: center; gap: 8px;
        }
        .sidebar-logo .e- { color: var(--black); }
        .sidebar-logo .kanteen { color: var(--orange); }
        .sidebar-menu { padding: 16px 0; }
        .menu-section { margin-bottom: 32px; }
        .menu-label {
            padding: 0 24px 8px; font-size: 0.75rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px; color: var(--gray-400);
        }
        .menu-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 24px; color: var(--gray-600);
            font-size: 0.9rem; font-weight: 500;
            transition: all 0.2s; cursor: pointer; text-decoration: none;
        }
        .menu-item:hover { background: var(--orange-light); color: var(--orange); }
        .menu-item.active { background: var(--orange-light); color: var(--orange); border-right: 3px solid var(--orange); }
        .menu-item i { width: 20px; text-align: center; font-size: 1.1rem; }
        .menu-badge {
            margin-left: auto; background: var(--orange); color: var(--white);
            font-size: 0.7rem; padding: 2px 6px; border-radius: 10px; min-width: 18px; text-align: center;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 280px;
            padding: 100px 32px 80px;
            min-height: 100vh;
        }

        /* ========== PAGE HEADER ========== */
        .page-header {
            display: flex; align-items: center; justify-content: space-between;
            padding: 24px 0; border-bottom: 1px solid var(--gray-200); margin-bottom: 32px;
        }
        .page-header h1 {
            font-family: 'Poppins', sans-serif; font-size: 1.8rem; font-weight: 700;
            color: var(--black); margin: 0 0 4px 0;
        }
        .page-header p { color: var(--gray-500); font-size: 0.95rem; margin: 0; }

        /* ========== STATS ========== */
        .stats-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 32px;
        }
        .stat-card {
            background: var(--white); padding: 20px 24px; border-radius: 12px;
            border: 1px solid var(--gray-100); text-align: center;
        }
        .stat-card .stat-value { font-size: 1.8rem; font-weight: 700; color: var(--black); }
        .stat-card .stat-label { font-size: 0.85rem; color: var(--gray-500); margin-top: 4px; }

        /* ========== FILTER TABS ========== */
        .filter-tabs {
            display: flex; gap: 8px; margin-bottom: 24px; flex-wrap: wrap;
        }
        .filter-tab {
            padding: 8px 18px; border-radius: 20px; font-size: 0.85rem;
            font-weight: 500; border: 1px solid var(--gray-200);
            cursor: pointer; transition: all 0.2s; background: var(--white); color: var(--gray-600);
            text-decoration: none;
        }
        .filter-tab:hover { border-color: var(--orange); color: var(--orange); }
        .filter-tab.active { background: var(--orange); color: var(--white); border-color: var(--orange); }

        /* ========== TABLE ========== */
        .widget {
            background: var(--white); border-radius: 12px;
            border: 1px solid var(--gray-100); overflow: hidden;
        }
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        table th {
            text-align: left; padding: 14px 16px; font-size: 0.8rem;
            font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--gray-500); border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50); white-space: nowrap;
        }
        table td {
            padding: 14px 16px; font-size: 0.9rem; color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100); vertical-align: middle;
        }
        table tr:hover td { background: var(--gray-50); }

        .status-badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600;
        }
        .status-pending { background: var(--yellow-light); color: var(--yellow); }
        .status-approved { background: var(--green-light); color: var(--green); }
        .status-rejected { background: var(--red-light); color: var(--red); }

        .btn-action {
            padding: 6px 14px; border-radius: 6px; font-size: 0.8rem;
            font-weight: 600; cursor: pointer; border: none;
            transition: all 0.2s; font-family: inherit;
        }
        .btn-approve { background: var(--green); color: var(--white); }
        .btn-approve:hover { background: #059669; }
        .btn-reject { background: var(--red); color: var(--white); }
        .btn-reject:hover { background: #dc2626; }
        .btn-action:disabled { opacity: 0.5; cursor: not-allowed; }
        .action-btns { display: flex; gap: 6px; }

        .seller-info { display: flex; flex-direction: column; }
        .seller-name { font-weight: 600; color: var(--black); }
        .seller-email { font-size: 0.8rem; color: var(--gray-400); }

        .empty-state {
            text-align: center; padding: 48px 16px; color: var(--gray-400);
        }
        .empty-state i { font-size: 2.5rem; margin-bottom: 12px; opacity: 0.5; }
        .empty-state p { margin: 0; font-size: 0.9rem; }

        /* ========== ALERT ========== */
        .alert {
            padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;
            font-size: 0.9rem; display: none;
        }
        .alert.show { display: flex; align-items: center; gap: 10px; }
        .alert-success { background: var(--green-light); color: var(--green); border: 1px solid #a7f3d0; }
        .alert-error { background: var(--red-light); color: var(--red); border: 1px solid #fecaca; }

        /* ========== PAGINATION ========== */
        .pagination-wrapper {
            padding: 16px 24px; display: flex; justify-content: center;
        }

        /* ========== MODAL ========== */
        .modal-overlay {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5); z-index: 2000;
            display: none; align-items: center; justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: var(--white); border-radius: 12px;
            padding: 32px; width: 100%; max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        .modal h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 16px; color: var(--black); }
        .modal textarea {
            width: 100%; padding: 12px; border: 1px solid var(--gray-200);
            border-radius: 8px; font-family: inherit; font-size: 0.9rem;
            resize: vertical; min-height: 80px; margin-bottom: 16px;
        }
        .modal textarea:focus { outline: none; border-color: var(--orange); }
        .modal-btns { display: flex; gap: 10px; justify-content: flex-end; }
        .modal-btns button {
            padding: 10px 20px; border-radius: 8px; font-size: 0.9rem;
            font-weight: 600; cursor: pointer; border: none; font-family: inherit;
        }
        .btn-cancel { background: var(--gray-100); color: var(--gray-600); }
        .btn-cancel:hover { background: var(--gray-200); }
        .btn-confirm-reject { background: var(--red); color: var(--white); }
        .btn-confirm-reject:hover { background: #dc2626; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 100px 16px 50px; }
            .header { left: 0; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .nav { padding: 0 16px; }
            .stats-grid { grid-template-columns: 1fr; }
            .user-meta { display: none; }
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
            </div>

            <div class="menu-section">
                <div class="menu-label">Manajemen</div>
                <a href="{{ route('admin.users') }}" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Kelola Pengguna</span>
                </a>
                <a href="{{ route('admin.sellers') }}" class="menu-item">
                    <i class="fas fa-store"></i>
                    <span>Kelola Penjual</span>
                </a>
                <a href="{{ route('admin.categories') }}" class="menu-item">
                    <i class="fas fa-tags"></i>
                    <span>Kelola Kategori</span>
                </a>
                <a href="{{ route('admin.topup') }}" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>Top Up Saldo</span>
                </a>
                <a href="{{ route('admin.withdrawals') }}" class="menu-item active">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Penarikan Saldo</span>
                    @if($counts['pending'] > 0)
                        <span class="menu-badge">{{ $counts['pending'] }}</span>
                    @endif
                </a>
            </div>
        </nav>
    </aside>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <div class="page-title">Penarikan Saldo</div>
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
        <div class="page-header">
            <div>
                <h1>Penarikan Saldo</h1>
                <p>Kelola permintaan penarikan saldo dari penjual</p>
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

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value">{{ $counts['all'] }}</div>
                <div class="stat-label">Total Permintaan</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--yellow);">{{ $counts['pending'] }}</div>
                <div class="stat-label">Menunggu</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--green);">{{ $counts['approved'] }}</div>
                <div class="stat-label">Disetujui</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--red);">{{ $counts['rejected'] }}</div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="filter-tabs">
            <a href="{{ route('admin.withdrawals') }}" class="filter-tab {{ !request('status') ? 'active' : '' }}">
                Semua ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.withdrawals', ['status' => 'pending']) }}" class="filter-tab {{ request('status') === 'pending' ? 'active' : '' }}">
                Menunggu ({{ $counts['pending'] }})
            </a>
            <a href="{{ route('admin.withdrawals', ['status' => 'approved']) }}" class="filter-tab {{ request('status') === 'approved' ? 'active' : '' }}">
                Disetujui ({{ $counts['approved'] }})
            </a>
            <a href="{{ route('admin.withdrawals', ['status' => 'rejected']) }}" class="filter-tab {{ request('status') === 'rejected' ? 'active' : '' }}">
                Ditolak ({{ $counts['rejected'] }})
            </a>
        </div>

        <!-- Table -->
        <div class="widget">
            @if($withdrawals->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-receipt"></i>
                    <p>Belum ada permintaan penarikan</p>
                </div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Penjual</th>
                                <th>Jumlah</th>
                                <th>Pajak (3%)</th>
                                <th>Diterima</th>
                                <th></th>Saldo Penjual</th>
                                <th>Catatan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($withdrawals as $w)
                                <tr id="row-{{ $w->id }}">
                                    <td>
                                        <div class="seller-info">
                                            <span class="seller-name">{{ $w->user->name }}</span>
                                            <span class="seller-email">{{ $w->user->email }}</span>
                                        </div>
                                    </td>
                                    <td style="font-weight: 700;">Rp {{ number_format($w->amount, 0, ',', '.') }}</td>
                                    <td style="color: var(--red);">Rp {{ number_format($w->tax_amount, 0, ',', '.') }}</td>
                                    <td style="font-weight: 600; color: var(--green);">Rp {{ number_format($w->net_amount, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($w->user->saldo, 0, ',', '.') }}</td>
                                    <td>
                                        @if($w->notes)
                                            <small>{{ $w->notes }}</small>
                                        @else
                                            <small style="color: var(--gray-300);">-</small>
                                        @endif
                                    </td>
                                    <td style="white-space: nowrap;">{{ $w->created_at->format('d M Y, H:i') }}</td>
                                    <td id="status-{{ $w->id }}">
                                        @if($w->status === 'pending')
                                            <span class="status-badge status-pending"><i class="fas fa-clock"></i> Menunggu</span>
                                        @elseif($w->status === 'approved')
                                            <span class="status-badge status-approved"><i class="fas fa-check"></i> Disetujui</span>
                                        @else
                                            <span class="status-badge status-rejected"><i class="fas fa-times"></i> Ditolak</span>
                                        @endif
                                    </td>
                                    <td id="actions-{{ $w->id }}">
                                        @if($w->status === 'pending')
                                            <div class="action-btns">
                                                <button class="btn-action btn-approve" onclick="approveWithdrawal({{ $w->id }})">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                                <button class="btn-action btn-reject" onclick="openRejectModal({{ $w->id }})">
                                                    <i class="fas fa-times"></i> Tolak
                                                </button>
                                            </div>
                                        @else
                                            <small style="color: var(--gray-400);">
                                                @if($w->processed_at)
                                                    {{ $w->processed_at->format('d M Y') }}
                                                @endif
                                            </small>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($withdrawals->hasPages())
                    <div class="pagination-wrapper">
                        {{ $withdrawals->appends(request()->query())->links() }}
                    </div>
                @endif
            @endif
        </div>
    </main>

    <!-- Reject Modal -->
    <div class="modal-overlay" id="rejectModal">
        <div class="modal">
            <h3><i class="fas fa-times-circle" style="color: var(--red); margin-right: 8px;"></i>Tolak Penarikan</h3>
            <textarea id="rejectNotes" placeholder="Alasan penolakan (opsional)"></textarea>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeRejectModal()">Batal</button>
                <button class="btn-confirm-reject" id="btnConfirmReject">Tolak Penarikan</button>
            </div>
        </div>
    </div>

    <script>
        let rejectId = null;

        function approveWithdrawal(id) {
            if (!confirm('Yakin ingin menyetujui penarikan ini? Saldo penjual akan dikurangi.')) return;

            fetch(`/admin/withdrawals/${id}/approve`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showAlert('success', data.message);
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showAlert('error', data.message);
                }
            })
            .catch(() => showAlert('error', 'Terjadi kesalahan.'));
        }

        function openRejectModal(id) {
            rejectId = id;
            document.getElementById('rejectNotes').value = '';
            document.getElementById('rejectModal').classList.add('show');
        }

        function closeRejectModal() {
            rejectId = null;
            document.getElementById('rejectModal').classList.remove('show');
        }

        document.getElementById('btnConfirmReject').addEventListener('click', function() {
            if (!rejectId) return;
            const notes = document.getElementById('rejectNotes').value;

            fetch(`/admin/withdrawals/${rejectId}/reject`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ admin_notes: notes })
            })
            .then(res => res.json())
            .then(data => {
                closeRejectModal();
                if (data.success) {
                    showAlert('success', data.message);
                    setTimeout(() => location.reload(), 1200);
                } else {
                    showAlert('error', data.message);
                }
            })
            .catch(() => {
                closeRejectModal();
                showAlert('error', 'Terjadi kesalahan.');
            });
        });

        function showAlert(type, msg) {
            const s = document.getElementById('alertSuccess');
            const e = document.getElementById('alertError');
            s.classList.remove('show');
            e.classList.remove('show');
            if (type === 'success') {
                document.getElementById('alertSuccessMsg').textContent = msg;
                s.classList.add('show');
            } else {
                document.getElementById('alertErrorMsg').textContent = msg;
                e.classList.add('show');
            }
            setTimeout(() => { s.classList.remove('show'); e.classList.remove('show'); }, 5000);
        }

        // Close modal on overlay click
        document.getElementById('rejectModal').addEventListener('click', function(e) {
            if (e.target === this) closeRejectModal();
        });

        // Sidebar mobile toggle
        const sidebar = document.getElementById('sidebar');
        document.querySelector('.nav').addEventListener('click', function(e) {
            if (window.innerWidth <= 1024 && (e.target === this)) {
                sidebar.classList.toggle('active');
            }
        });
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) sidebar.classList.remove('active');
        });
    </script>
</body>
</html>
