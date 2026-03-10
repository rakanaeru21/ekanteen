<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pesanan Masuk — E-Kanteen</title>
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
            background: rgba(255,255,255,0.3);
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

        /* Buyer Info */
        .buyer-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--gray-100);
        }
        .buyer-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--blue), #2563EB);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 700;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .buyer-details {
            flex: 1;
        }
        .buyer-name {
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--black);
        }
        .buyer-meta {
            font-size: 0.8rem;
            color: var(--gray-500);
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .buyer-meta span i {
            margin-right: 4px;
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
            padding: 10px 14px;
            background: var(--gray-50);
            border-radius: 8px;
        }
        .item-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .item-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--orange-light);
            color: var(--orange);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
        }
        .item-name {
            font-weight: 500;
            font-size: 0.9rem;
            color: var(--gray-800);
        }
        .item-qty {
            font-size: 0.8rem;
            color: var(--gray-500);
        }
        .item-price {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--black);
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
        .order-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn {
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-process {
            background: var(--yellow);
            color: var(--white);
        }
        .btn-process:hover {
            background: #D97706;
        }
        .btn-complete {
            background: var(--green);
            color: var(--white);
        }
        .btn-complete:hover {
            background: #059669;
        }
        .btn-cancel {
            background: var(--white);
            color: var(--red);
            border: 1px solid var(--red);
        }
        .btn-cancel:hover {
            background: var(--red-light);
        }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
            margin: 0;
        }

        /* ========== PAGINATION ========== */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 32px;
        }
        .pagination-wrapper nav > div:first-child {
            display: none;
        }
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

        /* ========== NOTIFICATION TOAST ========== */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 14px 24px;
            border-radius: 10px;
            color: var(--white);
            font-weight: 500;
            font-size: 0.9rem;
            z-index: 10000;
            display: none;
            animation: slideInToast 0.4s ease-out both;
            box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        }
        .toast.success { background: var(--green); }
        .toast.error { background: var(--red); }
        @keyframes slideInToast {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutToast {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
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
                <a href="{{ route('penjual.orders') }}" class="menu-item active">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pesanan Masuk</span>
                    @if($orderCounts['paid'] > 0)
                        <span class="menu-badge">{{ $orderCounts['paid'] }}</span>
                    @endif
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Keuangan</div>
                <a href="{{ route('penjual.keuangan') }}" class="menu-item">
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
            <div class="page-title">Pesanan Masuk</div>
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

    <!-- ==================== TOAST NOTIFICATION ==================== -->
    <div class="toast" id="toast"></div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <main class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <div class="page-header-content">
                <h1>Pesanan Masuk</h1>
                <p class="page-subtitle">Kelola pesanan dari pembeli yang memesan produk Anda</p>
            </div>
        </div>

        <!-- Status Tabs -->
        <div class="status-tabs">
            <a href="{{ route('penjual.orders', array_filter(['pickup_time' => request('pickup_time')])) }}" class="status-tab {{ !request('status') ? 'active' : '' }}">
                Semua <span class="tab-count">{{ $orderCounts['all'] }}</span>
            </a>
            <a href="{{ route('penjual.orders', array_filter(['status' => 'paid', 'pickup_time' => request('pickup_time')])) }}" class="status-tab {{ request('status') == 'paid' ? 'active' : '' }}">
                Baru <span class="tab-count">{{ $orderCounts['paid'] }}</span>
            </a>
            <a href="{{ route('penjual.orders', array_filter(['status' => 'processing', 'pickup_time' => request('pickup_time')])) }}" class="status-tab {{ request('status') == 'processing' ? 'active' : '' }}">
                Diproses <span class="tab-count">{{ $orderCounts['processing'] }}</span>
            </a>
            <a href="{{ route('penjual.orders', array_filter(['status' => 'completed', 'pickup_time' => request('pickup_time')])) }}" class="status-tab {{ request('status') == 'completed' ? 'active' : '' }}">
                Selesai <span class="tab-count">{{ $orderCounts['completed'] }}</span>
            </a>
            <a href="{{ route('penjual.orders', array_filter(['status' => 'cancelled', 'pickup_time' => request('pickup_time')])) }}" class="status-tab {{ request('status') == 'cancelled' ? 'active' : '' }}">
                Dibatalkan <span class="tab-count">{{ $orderCounts['cancelled'] }}</span>
            </a>
        </div>

        <!-- Pickup Time Filter -->
        <div class="status-tabs" style="margin-bottom: 24px;">
            <span style="font-size: 0.85rem; font-weight: 600; color: var(--gray-500); display: flex; align-items: center; gap: 6px; margin-right: 4px;">
                <i class="fas fa-clock"></i> Waktu Ambil:
            </span>
            <a href="{{ route('penjual.orders', array_filter(['status' => request('status')])) }}" class="status-tab {{ !request('pickup_time') ? 'active' : '' }}">
                Semua
            </a>
            <a href="{{ route('penjual.orders', array_filter(['status' => request('status'), 'pickup_time' => 'istirahat_1'])) }}" class="status-tab {{ request('pickup_time') == 'istirahat_1' ? 'active' : '' }}">
                Istirahat 1 (09:30) <span class="tab-count">{{ $pickupCounts['istirahat_1'] }}</span>
            </a>
            <a href="{{ route('penjual.orders', array_filter(['status' => request('status'), 'pickup_time' => 'istirahat_2'])) }}" class="status-tab {{ request('pickup_time') == 'istirahat_2' ? 'active' : '' }}">
                Istirahat 2 (12:00) <span class="tab-count">{{ $pickupCounts['istirahat_2'] }}</span>
            </a>
        </div>

        <!-- Orders List -->
        @if($orders->count() > 0)
            <div class="orders-list">
                @foreach($orders as $order)
                    <div class="order-card" id="order-{{ $order->id }}">
                        <div class="order-header">
                            <div class="order-info">
                                <span class="order-number">{{ $order->order_number }}</span>
                                <span class="order-date">
                                    <i class="fas fa-clock"></i>
                                    {{ $order->created_at->format('d M Y, H:i') }}
                                </span>
                            </div>
                            <span class="order-status status-{{ $order->status }}" id="status-badge-{{ $order->id }}">
                                @switch($order->status)
                                    @case('paid') Baru @break
                                    @case('processing') Diproses @break
                                    @case('completed') Selesai @break
                                    @case('cancelled') Dibatalkan @break
                                    @default {{ ucfirst($order->status) }}
                                @endswitch
                            </span>
                        </div>

                        <div class="order-body">
                            <!-- Buyer Info -->
                            <div class="buyer-info">
                                <div class="buyer-avatar">
                                    {{ strtoupper(substr($order->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div class="buyer-details">
                                    <div class="buyer-name">{{ $order->user->name ?? 'Unknown' }}</div>
                                    <div class="buyer-meta">
                                        @if($order->user->kelas)
                                            <span><i class="fas fa-graduation-cap"></i> {{ $order->user->kelas }}</span>
                                        @endif
                                        @if($order->user->jurusan)
                                            <span><i class="fas fa-building"></i> {{ $order->user->jurusan }}</span>
                                        @endif
                                        @if($order->user->nomer_hp)
                                            <span><i class="fas fa-phone"></i> {{ $order->user->nomer_hp }}</span>
                                        @endif
                                    </div>
                                    @if($order->pickup_time)
                                        <div style="margin-top:6px; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                                            <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;background:var(--orange-light);color:var(--orange);border-radius:20px;font-size:0.8rem;font-weight:600;">
                                                <i class="fas fa-clock"></i>
                                                {{ $order->pickup_time === 'istirahat_1' ? 'Ambil: Istirahat 1 (09:30)' : 'Ambil: Istirahat 2 (12:00)' }}
                                            </span>
                                            @if($order->pickup_code)
                                                <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 12px;background:var(--blue-light);color:var(--blue);border-radius:20px;font-size:0.9rem;font-weight:700;letter-spacing:3px;font-family:monospace;">
                                                    <i class="fas fa-key"></i>
                                                    {{ $order->pickup_code }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="order-items">
                                @foreach($order->items as $item)
                                    <div class="order-item">
                                        <div class="item-info">
                                            <div class="item-icon">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                            <div>
                                                <div class="item-name">{{ $item->product_name }}</div>
                                                <div class="item-qty">{{ $item->quantity }}x @ Rp {{ number_format($item->product_price, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                        <div class="item-price">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</div>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->notes)
                                <div style="padding: 10px 14px; background: var(--yellow-light); border-radius: 8px; margin-bottom: 16px; font-size: 0.85rem; color: var(--gray-700);">
                                    <i class="fas fa-sticky-note" style="color: var(--yellow); margin-right: 6px;"></i>
                                    <strong>Catatan:</strong> {{ $order->notes }}
                                </div>
                            @endif

                            <!-- Order Footer -->
                            <div class="order-footer">
                                <div class="order-total">
                                    <div class="order-total-label">Total Pesanan</div>
                                    <div class="order-total-value">
                                        Rp {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="order-actions" id="actions-{{ $order->id }}">
                                    @if($order->status === 'paid')
                                        <button class="btn btn-process" onclick="updateStatus({{ $order->id }}, 'processing')">
                                            <i class="fas fa-spinner"></i> Proses Pesanan
                                        </button>
                                        <button class="btn btn-cancel" onclick="updateStatus({{ $order->id }}, 'cancelled')">
                                            <i class="fas fa-times"></i> Tolak
                                        </button>
                                    @elseif($order->status === 'processing')
                                        <button class="btn btn-complete" onclick="updateStatus({{ $order->id }}, 'completed')">
                                            <i class="fas fa-check"></i> Selesaikan
                                        </button>
                                        <button class="btn btn-cancel" onclick="updateStatus({{ $order->id }}, 'cancelled')">
                                            <i class="fas fa-times"></i> Batalkan
                                        </button>
                                    @elseif($order->status === 'completed')
                                        <span style="color: var(--green); font-weight: 600; font-size: 0.85rem;">
                                            <i class="fas fa-check-circle"></i> Pesanan Selesai
                                        </span>
                                    @elseif($order->status === 'cancelled')
                                        <span style="color: var(--red); font-weight: 600; font-size: 0.85rem;">
                                            <i class="fas fa-times-circle"></i> Pesanan Dibatalkan
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="pagination-wrapper">
                    {{ $orders->appends(request()->query())->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <h3>Belum Ada Pesanan</h3>
                <p>Pesanan dari pembeli akan muncul di sini saat ada yang memesan produk Anda.</p>
            </div>
        @endif
    </main>

    <script>
        // ==================== SIDEBAR FUNCTIONALITY ====================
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

        // ==================== TOAST ====================
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast ' + type;
            toast.style.display = 'block';
            toast.style.animation = 'slideInToast 0.4s ease-out both';

            setTimeout(() => {
                toast.style.animation = 'slideOutToast 0.4s ease-in both';
                setTimeout(() => {
                    toast.style.display = 'none';
                }, 400);
            }, 3000);
        }

        // ==================== UPDATE ORDER STATUS ====================
        function updateStatus(orderId, newStatus) {
            const statusLabels = {
                'processing': 'Proses',
                'completed': 'Selesaikan',
                'cancelled': 'Batalkan'
            };

            const confirmMessages = {
                'processing': 'Apakah Anda yakin ingin memproses pesanan ini?',
                'completed': 'Apakah Anda yakin pesanan ini sudah selesai?',
                'cancelled': 'Apakah Anda yakin ingin membatalkan pesanan ini?'
            };

            if (!confirm(confirmMessages[newStatus])) return;

            // Disable buttons
            const actionsEl = document.getElementById('actions-' + orderId);
            const buttons = actionsEl.querySelectorAll('.btn');
            buttons.forEach(btn => btn.disabled = true);

            fetch(`/penjual/orders/${orderId}/status`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({ status: newStatus })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message, 'success');

                    // Update status badge
                    const badge = document.getElementById('status-badge-' + orderId);
                    badge.className = 'order-status status-' + data.new_status;
                    badge.textContent = data.new_status_label;

                    // Update action buttons
                    if (data.new_status === 'processing') {
                        actionsEl.innerHTML = `
                            <button class="btn btn-complete" onclick="updateStatus(${orderId}, 'completed')">
                                <i class="fas fa-check"></i> Selesaikan
                            </button>
                            <button class="btn btn-cancel" onclick="updateStatus(${orderId}, 'cancelled')">
                                <i class="fas fa-times"></i> Batalkan
                            </button>
                        `;
                    } else if (data.new_status === 'completed') {
                        actionsEl.innerHTML = `
                            <span style="color: var(--green); font-weight: 600; font-size: 0.85rem;">
                                <i class="fas fa-check-circle"></i> Pesanan Selesai
                            </span>
                        `;
                    } else if (data.new_status === 'cancelled') {
                        actionsEl.innerHTML = `
                            <span style="color: var(--red); font-weight: 600; font-size: 0.85rem;">
                                <i class="fas fa-times-circle"></i> Pesanan Dibatalkan
                            </span>
                        `;
                    }
                } else {
                    showToast(data.message || 'Terjadi kesalahan.', 'error');
                    buttons.forEach(btn => btn.disabled = false);
                }
            })
            .catch(error => {
                showToast('Terjadi kesalahan jaringan.', 'error');
                buttons.forEach(btn => btn.disabled = false);
            });
        }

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
