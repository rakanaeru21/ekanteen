<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Pesanan — E-Kanteen</title>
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

        /* ========== HEADER / NAVBAR ========== */
        .header {
            position: fixed;
            top: 0;
            left: 280px;
            right: 0;
            height: 70px;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            z-index: 998;
            border-bottom: 1px solid var(--gray-100);
        }
        .nav {
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
        }
        .page-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
        }
        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--orange), var(--orange-hover));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 0.85rem;
        }
        .user-meta {
            display: flex;
            flex-direction: column;
        }
        .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-800);
        }
        .user-role {
            font-size: 0.75rem;
            color: var(--gray-500);
        }
        .logout-btn {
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

        /* ========== SALDO BOX ========== */
        .saldo-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            background: linear-gradient(135deg, #ECFDF5, #D1FAE5);
            border-radius: 12px;
            border: 1px solid #A7F3D0;
        }
        .saldo-box i {
            font-size: 1.3rem;
            color: var(--green);
        }
        .saldo-box .saldo-label {
            font-size: 0.8rem;
            color: var(--gray-600);
        }
        .saldo-box .saldo-value {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--green);
        }

        /* ========== STATUS TABS ========== */
        .status-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .status-tab {
            padding: 8px 20px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-600);
            transition: all 0.2s;
            text-decoration: none;
        }
        .status-tab:hover {
            border-color: var(--orange);
            color: var(--orange);
        }
        .status-tab.active {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }
        .status-tab .tab-count {
            display: inline-block;
            margin-left: 6px;
            background: rgba(0,0,0,0.1);
            padding: 1px 7px;
            border-radius: 10px;
            font-size: 0.75rem;
        }
        .status-tab.active .tab-count {
            background: rgba(255,255,255,0.3);
        }

        /* ========== ORDER CARDS ========== */
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .order-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
            transition: all 0.2s;
        }
        .order-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
        }

        .order-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-100);
            flex-wrap: wrap;
            gap: 12px;
        }
        .order-info {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }
        .order-number {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--black);
        }
        .order-date {
            font-size: 0.85rem;
            color: var(--gray-500);
        }
        .order-date i {
            margin-right: 4px;
            color: var(--orange);
        }
        .order-status {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .status-paid {
            background: var(--blue-light);
            color: var(--blue);
        }
        .status-processing {
            background: var(--yellow-light);
            color: var(--yellow);
        }
        .status-completed {
            background: var(--green-light);
            color: var(--green);
        }
        .status-cancelled {
            background: var(--red-light);
            color: var(--red);
        }

        .order-body {
            padding: 20px 24px;
        }

        /* Order Items */
        .order-items {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }
        .order-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            background: var(--gray-50);
            border-radius: 8px;
            gap: 12px;
        }
        .item-left {
            display: flex;
            align-items: center;
            gap: 12px;
            flex: 1;
            min-width: 0;
        }
        .item-image {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            object-fit: cover;
            flex-shrink: 0;
            background: var(--gray-200);
        }
        .item-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: var(--orange-light);
            color: var(--orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .item-details {
            min-width: 0;
        }
        .item-name {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-800);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .item-meta {
            font-size: 0.8rem;
            color: var(--gray-500);
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .item-seller {
            color: var(--orange);
            font-weight: 500;
        }
        .item-price {
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--black);
            white-space: nowrap;
        }

        /* Order Footer */
        .order-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 1px solid var(--gray-100);
            flex-wrap: wrap;
            gap: 12px;
        }
        .order-total {
            font-family: 'Poppins', sans-serif;
        }
        .order-total-label {
            font-size: 0.8rem;
            color: var(--gray-500);
        }
        .order-total-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--orange);
        }
        .order-status-info {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .order-status-info.status-text-paid {
            color: var(--blue);
        }
        .order-status-info.status-text-processing {
            color: var(--yellow);
        }
        .order-status-info.status-text-completed {
            color: var(--green);
        }
        .order-status-info.status-text-cancelled {
            color: var(--red);
        }

        /* Notes */
        .order-notes {
            padding: 10px 14px;
            background: var(--yellow-light);
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 0.85rem;
            color: var(--gray-700);
        }
        .order-notes i {
            color: var(--yellow);
            margin-right: 6px;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 80px 24px;
            color: var(--gray-400);
        }
        .empty-state i {
            font-size: 3.5rem;
            margin-bottom: 16px;
            opacity: 0.4;
        }
        .empty-state h3 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 8px;
        }
        .empty-state p {
            font-size: 0.9rem;
            margin: 0 0 20px;
        }
        .empty-state .btn-order {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            background: var(--orange);
            color: var(--white);
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .empty-state .btn-order:hover {
            background: var(--orange-hover);
        }

        /* ========== PAGINATION ========== */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 32px;
        }
        .pagination-wrapper nav > div:first-child { display: none; }
        .pagination-wrapper nav > div:last-child span,
        .pagination-wrapper nav > div:last-child a {
            padding: 8px 14px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.85rem;
            color: var(--gray-600);
            margin: 0 2px;
            transition: all 0.2s;
        }
        .pagination-wrapper nav > div:last-child a:hover {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }
        .pagination-wrapper nav > div:last-child span[aria-current="page"] span {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }

        /* ========== ORDER DETAIL MODAL ========== */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 10000;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal {
            background: var(--white);
            border-radius: 16px;
            max-width: 500px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalSlideUp 0.3s ease-out;
        }
        @keyframes modalSlideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .modal-header h3 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: none;
            background: var(--gray-100);
            color: var(--gray-600);
            cursor: pointer;
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }
        .modal-close:hover {
            background: var(--gray-200);
        }
        .modal-body {
            padding: 20px 24px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 0.9rem;
        }
        .detail-row .label {
            color: var(--gray-500);
        }
        .detail-row .value {
            font-weight: 600;
            color: var(--black);
        }
        .detail-divider {
            height: 1px;
            background: var(--gray-100);
            margin: 12px 0;
        }
        .detail-items-title {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-700);
            margin-bottom: 10px;
        }
        .detail-item {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 0.85rem;
        }
        .detail-item .d-item-name {
            color: var(--gray-700);
        }
        .detail-item .d-item-price {
            font-weight: 600;
            color: var(--black);
        }
        .detail-total {
            display: flex;
            justify-content: space-between;
            padding: 12px 0 0;
            border-top: 1px solid var(--gray-200);
            margin-top: 8px;
        }
        .detail-total .label {
            font-weight: 600;
            color: var(--black);
        }
        .detail-total .value {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--orange);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 110px 16px 50px; }
            .header { left: 0; }
            .nav::before {
                content: '';
                width: 24px;
                height: 24px;
                background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23374151'%3e%3cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 6h16M4 12h16M4 18h16'%3e%3c/path%3e%3c/svg%3e");
                cursor: pointer;
                margin-right: 16px;
            }
            .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
        }
        @media (max-width: 768px) {
            .nav { padding: 0 16px; }
            .main-content { padding: 110px 16px 50px; }
            .order-header { flex-direction: column; align-items: flex-start; }
            .order-footer { flex-direction: column; align-items: flex-start; }
            .status-tabs { gap: 6px; }
            .status-tab { padding: 6px 14px; font-size: 0.8rem; }
            .user-meta { display: none; }
        }
    </style>
</head>
<body>
    <!-- ==================== SIDEBAR ==================== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('user.dashboard') }}" class="sidebar-logo">
                <span class="e-">e-</span><span class="kanteen">kanteen</span>
            </a>
        </div>

        <nav class="sidebar-menu">
            <div class="menu-section">
                <div class="menu-label">Menu Utama</div>
                <a href="{{ route('user.dashboard') }}" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('user.menu') }}" class="menu-item">
                    <i class="fas fa-utensils"></i>
                    <span>Menu Makanan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Pesanan</div>
                <a href="{{ route('user.cart') }}" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Keranjang</span>
                    <span class="menu-badge">{{ array_sum(session()->get('cart', [])) }}</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-clock"></i>
                    <span>Pesanan Aktif</span>
                </a>
                <a href="{{ route('user.orders') }}" class="menu-item active">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Pesanan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Akun</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>Saldo</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <div class="page-title">Riwayat Pesanan</div>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->kelas ?? 'Siswa' }}</div>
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
                <h1>Riwayat Pesanan</h1>
                <p class="page-subtitle">Lihat semua pesanan yang pernah Anda buat</p>
            </div>
            <div class="saldo-box">
                <i class="fas fa-wallet"></i>
                <div>
                    <div class="saldo-label">Saldo E-Wallet</div>
                    <div class="saldo-value">Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <!-- Status Tabs -->
        <div class="status-tabs">
            <a href="{{ route('user.orders') }}" class="status-tab {{ !request('status') ? 'active' : '' }}">
                Semua <span class="tab-count">{{ $orderCounts['all'] }}</span>
            </a>
            <a href="{{ route('user.orders', ['status' => 'paid']) }}" class="status-tab {{ request('status') == 'paid' ? 'active' : '' }}">
                Menunggu <span class="tab-count">{{ $orderCounts['paid'] }}</span>
            </a>
            <a href="{{ route('user.orders', ['status' => 'processing']) }}" class="status-tab {{ request('status') == 'processing' ? 'active' : '' }}">
                Diproses <span class="tab-count">{{ $orderCounts['processing'] }}</span>
            </a>
            <a href="{{ route('user.orders', ['status' => 'completed']) }}" class="status-tab {{ request('status') == 'completed' ? 'active' : '' }}">
                Selesai <span class="tab-count">{{ $orderCounts['completed'] }}</span>
            </a>
            <a href="{{ route('user.orders', ['status' => 'cancelled']) }}" class="status-tab {{ request('status') == 'cancelled' ? 'active' : '' }}">
                Dibatalkan <span class="tab-count">{{ $orderCounts['cancelled'] }}</span>
            </a>
        </div>

        <!-- Orders List -->
        @if($orders->count() > 0)
            <div class="orders-list">
                @foreach($orders as $order)
                    <div class="order-card" onclick="showDetail({{ $order->id }})" style="cursor: pointer;">
                        <div class="order-header">
                            <div class="order-info">
                                <span class="order-number">{{ $order->order_number }}</span>
                                <span class="order-date">
                                    <i class="fas fa-clock"></i>
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </span>
                                @if($order->pickup_time)
                                    <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;background:var(--orange-light);color:var(--orange);border-radius:20px;font-size:0.75rem;font-weight:600;margin-top:4px;">
                                        <i class="fas fa-clock"></i>
                                        {{ $order->pickup_time === 'istirahat_1' ? 'Istirahat 1 (09:30)' : 'Istirahat 2 (12:00)' }}
                                    </span>
                                @endif
                                @if($order->pickup_code && in_array($order->status, ['paid', 'processing']))
                                    <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;background:var(--blue-light);color:var(--blue);border-radius:20px;font-size:0.8rem;font-weight:700;margin-top:4px;letter-spacing:3px;font-family:monospace;">
                                        <i class="fas fa-key"></i>
                                        {{ $order->pickup_code }}
                                    </span>
                                @endif
                            </div>
                            <span class="order-status status-{{ $order->status }}">
                                @switch($order->status)
                                    @case('paid') Menunggu @break
                                    @case('processing') Diproses @break
                                    @case('completed') Selesai @break
                                    @case('cancelled') Dibatalkan @break
                                    @default {{ ucfirst($order->status) }}
                                @endswitch
                            </span>
                        </div>

                        <div class="order-body">
                            <!-- Order Items -->
                            <div class="order-items">
                                @foreach($order->items as $item)
                                    <div class="order-item">
                                        <div class="item-left">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product_name }}" class="item-image">
                                            @else
                                                <div class="item-icon">
                                                    <i class="fas fa-utensils"></i>
                                                </div>
                                            @endif
                                            <div class="item-details">
                                                <div class="item-name">{{ $item->product_name }}</div>
                                                <div class="item-meta">
                                                    <span>{{ $item->quantity }}x @ Rp {{ number_format($item->product_price, 0, ',', '.') }}</span>
                                                    @if($item->seller)
                                                        <span class="item-seller">{{ $item->seller->name }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->notes)
                                <div class="order-notes">
                                    <i class="fas fa-sticky-note"></i>
                                    <strong>Catatan:</strong> {{ $order->notes }}
                                </div>
                            @endif

                            <!-- Order Footer -->
                            <div class="order-footer">
                                <div class="order-total">
                                    <div class="order-total-label">Total Pembayaran</div>
                                    <div class="order-total-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                                </div>
                                <div class="order-status-info status-text-{{ $order->status }}">
                                    @switch($order->status)
                                        @case('paid')
                                            <i class="fas fa-hourglass-half"></i> Menunggu dikonfirmasi penjual
                                        @break
                                        @case('processing')
                                            <i class="fas fa-spinner fa-spin"></i> Sedang diproses penjual
                                        @break
                                        @case('completed')
                                            <i class="fas fa-check-circle"></i> Pesanan selesai
                                        @break
                                        @case('cancelled')
                                            <i class="fas fa-times-circle"></i> Pesanan dibatalkan
                                        @break
                                    @endswitch
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden data for modal -->
                    <script>
                        if (!window.orderData) window.orderData = {};
                        window.orderData[{{ $order->id }}] = {
                            order_number: "{{ $order->order_number }}",
                            date: "{{ $order->created_at->format('d M Y, H:i') }}",
                            status: "{{ $order->status }}",
                            status_label: "{{ $order->status === 'paid' ? 'Menunggu' : ($order->status === 'processing' ? 'Diproses' : ($order->status === 'completed' ? 'Selesai' : 'Dibatalkan')) }}",
                            payment_method: "{{ ucfirst($order->payment_method) }}",
                            pickup_time: "{{ $order->pickup_time === 'istirahat_1' ? 'Istirahat Pertama (09:30 - 10:00)' : ($order->pickup_time === 'istirahat_2' ? 'Istirahat Kedua (12:00 - 12:30)' : '-') }}",
                            pickup_code: "{{ $order->pickup_code ?? '-' }}",
                            notes: @json($order->notes ?? '-'),
                            total: "Rp {{ number_format($order->total_amount, 0, ',', '.') }}",
                            items: [
                                @foreach($order->items as $item)
                                {
                                    name: @json($item->product_name),
                                    qty: {{ $item->quantity }},
                                    price: "Rp {{ number_format($item->product_price, 0, ',', '.') }}",
                                    subtotal: "Rp {{ number_format($item->subtotal, 0, ',', '.') }}",
                                    seller: @json($item->seller ? $item->seller->name : 'Unknown')
                                },
                                @endforeach
                            ]
                        };
                    </script>
                @endforeach
            </div>

            @if($orders->hasPages())
                <div class="pagination-wrapper">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h3>Belum Ada Pesanan</h3>
                <p>Anda belum pernah melakukan pemesanan. Yuk, pesan makanan sekarang!</p>
                <a href="{{ route('user.menu') }}" class="btn-order">
                    <i class="fas fa-utensils"></i>
                    Pesan Sekarang
                </a>
            </div>
        @endif
    </main>

    <!-- ==================== DETAIL MODAL ==================== -->
    <div class="modal-overlay" id="detailModal" onclick="closeModal(event)">
        <div class="modal" onclick="event.stopPropagation()">
            <div class="modal-header">
                <h3>Detail Pesanan</h3>
                <button class="modal-close" onclick="document.getElementById('detailModal').classList.remove('active')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- Filled by JS -->
            </div>
        </div>
    </div>

    <script>
        // ==================== SIDEBAR ====================
        const sidebar = document.getElementById('sidebar');
        const nav = document.querySelector('.nav');

        document.addEventListener('DOMContentLoaded', function() {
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

        // ==================== DETAIL MODAL ====================
        function showDetail(orderId) {
            const data = window.orderData[orderId];
            if (!data) return;

            let itemsHTML = '';
            data.items.forEach(item => {
                itemsHTML += `
                    <div class="detail-item">
                        <div>
                            <div class="d-item-name">${item.name}</div>
                            <div style="font-size:0.75rem;color:var(--gray-400);">${item.qty}x ${item.price} — ${item.seller}</div>
                        </div>
                        <div class="d-item-price">${item.subtotal}</div>
                    </div>
                `;
            });

            const statusColors = {
                'paid': 'var(--blue)',
                'processing': 'var(--yellow)',
                'completed': 'var(--green)',
                'cancelled': 'var(--red)'
            };

            document.getElementById('modalBody').innerHTML = `
                <div class="detail-row">
                    <span class="label">No. Pesanan</span>
                    <span class="value">${data.order_number}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Tanggal</span>
                    <span class="value">${data.date}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Status</span>
                    <span class="value" style="color: ${statusColors[data.status] || 'inherit'}">${data.status_label}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Pembayaran</span>
                    <span class="value">${data.payment_method}</span>
                </div>
                <div class="detail-row">
                    <span class="label">Waktu Ambil</span>
                    <span class="value" style="color: var(--orange); font-weight: 600;">${data.pickup_time}</span>
                </div>
                ${data.pickup_code !== '-' && (data.status === 'paid' || data.status === 'processing') ? `
                <div style="background:var(--orange-light);border:2px dashed var(--orange);border-radius:10px;padding:14px;margin:12px 0;text-align:center;">
                    <div style="font-size:0.75rem;color:var(--gray-500);margin-bottom:2px;">Kode Pengambilan</div>
                    <div style="font-family:'Poppins',monospace;font-size:1.8rem;font-weight:800;color:var(--orange);letter-spacing:6px;">${data.pickup_code}</div>
                    <div style="font-size:0.75rem;color:var(--gray-500);margin-top:4px;"><i class='fas fa-info-circle'></i> Sebutkan kode ini ke penjual</div>
                </div>` : ''}
                ${data.notes !== '-' ? `
                <div class="detail-row">
                    <span class="label">Catatan</span>
                    <span class="value">${data.notes}</span>
                </div>` : ''}
                <div class="detail-divider"></div>
                <div class="detail-items-title">Item Pesanan</div>
                ${itemsHTML}
                <div class="detail-total">
                    <span class="label">Total Pembayaran</span>
                    <span class="value">${data.total}</span>
                </div>
            `;

            document.getElementById('detailModal').classList.add('active');
        }

        function closeModal(e) {
            if (e.target === document.getElementById('detailModal')) {
                document.getElementById('detailModal').classList.remove('active');
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.getElementById('detailModal').classList.remove('active');
            }
        });

        // ==================== HEADER SCROLL ====================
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
