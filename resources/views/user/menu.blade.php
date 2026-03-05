<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Menu Makanan — E-Kanteen</title>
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
        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-fade-up   { animation: fadeInUp 0.8s ease-out both; }
        .anim-slide-left { animation: slideInLeft 0.8s ease-out both; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.25s; }
        .delay-3 { animation-delay: 0.4s; }
        .delay-4 { animation-delay: 0.55s; }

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

        /* ========== FILTER SECTION ========== */
        .filter-section {
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
        }
        .filter-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .search-box {
            position: relative;
        }
        .search-box input {
            width: 300px;
            padding: 12px 16px 12px 44px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            background: var(--white);
            transition: all 0.2s;
        }
        .search-box input:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        .search-box i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
        }
        .category-filter select {
            padding: 12px 16px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            background: var(--white);
            color: var(--gray-700);
            cursor: pointer;
            min-width: 150px;
        }
        .clear-filters-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 12px 16px;
            background: var(--red-light);
            color: var(--red);
            border: 1px solid var(--red);
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .clear-filters-btn:hover {
            background: var(--red);
            color: var(--white);
        }

        /* ========== FILTER INFO ========== */
        .filter-info {
            margin-bottom: 16px;
            padding: 12px 16px;
            background: var(--blue-light);
            border: 1px solid var(--blue);
            border-radius: 8px;
        }
        .filter-active {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--blue);
        }
        .filter-active i {
            font-size: 0.8rem;
        }
        .filter-tag {
            background: var(--blue);
            color: var(--white);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* ========== PRODUCTS GRID ========== */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .product-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
            border-color: var(--orange);
        }

        .product-image {
            position: relative;
            width: 100%;
            height: 200px;
            overflow: hidden;
            background: var(--gray-100);
        }
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        .product-image .category-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: var(--orange);
            color: var(--white);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: capitalize;
        }
        .product-image .price-tag {
            position: absolute;
            bottom: 12px;
            right: 12px;
            background: rgba(0,0,0,0.8);
            color: var(--white);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .product-info {
            padding: 20px;
        }
        .product-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
        }
        .seller-info {
            font-size: 0.8rem;
            color: var(--gray-500);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .seller-info i {
            font-size: 0.75rem;
            color: var(--gray-400);
        }
        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 8px;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .product-description {
            font-size: 0.85rem;
            color: var(--gray-600);
            line-height: 1.4;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .product-footer {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .product-footer-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stock-info {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.8rem;
            color: var(--green);
        }
        .stock-info i {
            font-size: 0.75rem;
        }
        .product-actions {
            display: flex;
            gap: 8px;
            width: 100%;
        }
        .view-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--white);
            color: var(--orange);
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            border: 1px solid var(--orange);
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }
        .view-btn:hover {
            background: var(--orange-light);
        }
        .add-to-cart-btn {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: var(--orange);
            color: var(--white);
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .add-to-cart-btn:hover {
            background: var(--orange-hover);
            transform: translateY(-1px);
        }
        .add-to-cart-btn i {
            font-size: 0.9rem;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 80px 20px;
            color: var(--gray-400);
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        .empty-state h3 {
            font-size: 1.2rem;
            margin-bottom: 8px;
            color: var(--gray-600);
        }
        .empty-state p {
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        /* ========== PAGINATION ========== */
        .pagination-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 0;
            margin-top: 32px;
            border-top: 1px solid var(--gray-200);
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
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .page-btn:hover:not(.disabled),
        .page-btn.active {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }
        .page-btn:hover:not(.disabled) {
            transform: translateY(-1px);
        }
        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* ========== NOTIFICATION ========== */
        .notification {
            position: fixed;
            top: 100px;
            right: 32px;
            background: var(--white);
            border-radius: 8px;
            padding: 16px 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            display: none;
            align-items: center;
            gap: 12px;
            z-index: 1001;
            min-width: 300px;
        }
        .notification.show {
            display: flex;
            animation: slideInRight 0.3s ease;
        }
        .notification.success {
            border-left: 4px solid var(--green);
        }
        .notification.error {
            border-left: 4px solid var(--red);
        }
        .notification i {
            font-size: 1.2rem;
        }
        .notification.success i {
            color: var(--green);
        }
        .notification.error i {
            color: var(--red);
        }
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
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
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
            .filter-section {
                flex-direction: column;
                align-items: stretch;
            }
            .filter-left {
                flex-direction: column;
                align-items: stretch;
                gap: 12px;
            }
            .search-box input {
                width: 100%;
            }
            .category-filter select {
                min-width: auto;
                width: 100%;
            }
            .clear-filters-btn {
                align-self: flex-start;
            }
            .filter-active {
                flex-wrap: wrap;
                gap: 6px;
            }
            .filter-tag {
                font-size: 0.75rem;
            }
            .pagination-container {
                flex-direction: column;
                gap: 16px;
                align-items: stretch;
            }
            .pagination {
                margin-left: 0;
                justify-content: center;
            }
        }
        @media (max-width: 768px) {
            .nav {
                padding: 0 16px;
            }
            .main-content {
                padding: 110px 16px 50px;
            }
            .products-grid {
                grid-template-columns: 1fr;
                gap: 16px;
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
                <a href="{{ route('user.menu') }}" class="menu-item active">
                    <i class="fas fa-utensils"></i>
                    <span>Menu Makanan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Pesanan</div>
                <a href="{{ route('user.cart') }}" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Keranjang</span>
                    <span class="menu-badge" id="cartBadge">{{ array_sum(session()->get('cart', [])) }}</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-clock"></i>
                    <span>Pesanan Aktif</span>
                    <span class="menu-badge">0</span>
                </a>
                <a href="{{ route('user.orders') }}" class="menu-item">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Pesanan</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-star"></i>
                    <span>Ulasan Saya</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Akun</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-user-edit"></i>
                    <span>Edit Profil</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>E-Wallet</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                    <span class="menu-badge">0</span>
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
            <div class="page-title">Menu Makanan</div>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="user-meta">
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ Auth::user()->kelas ? 'Kelas ' . Auth::user()->kelas : 'Siswa' }} • {{ Auth::user()->jurusan }}</div>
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
                <h1 class="page-title-main">Menu Makanan</h1>
                <p class="page-subtitle">Temukan makanan favorit Anda dari berbagai penjual di kantin.</p>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="{{ route('user.menu') }}" class="filter-left" id="filterForm">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama makanan atau penjual...">
                </div>
                <div class="category-filter">
                    <select id="categoryFilter" name="category" onchange="document.getElementById('filterForm').submit();">
                        <option value="">Semua Kategori</option>
                        <option value="makanan-ringan" {{ request('category') == 'makanan-ringan' ? 'selected' : '' }}>Makanan Ringan</option>
                        <option value="makanan-berat" {{ request('category') == 'makanan-berat' ? 'selected' : '' }}>Makanan Berat</option>
                        <option value="minuman" {{ request('category') == 'minuman' ? 'selected' : '' }}>Minuman</option>
                        <option value="dessert" {{ request('category') == 'dessert' ? 'selected' : '' }}>Dessert</option>
                    </select>
                </div>
                @if(request('search') || request('category'))
                    <a href="{{ route('user.menu') }}" class="clear-filters-btn">
                        <i class="fas fa-times"></i>
                        Hapus Filter
                    </a>
                @endif
            </form>
        </div>

        @if(request('search') || request('category'))
            <div class="filter-info">
                <div class="filter-active">
                    <i class="fas fa-filter"></i>
                    <span>Filter aktif:</span>
                    @if(request('search'))
                        <span class="filter-tag">Pencarian: "{{ request('search') }}"</span>
                    @endif
                    @if(request('category'))
                        <span class="filter-tag">Kategori: {{ ucwords(str_replace('-', ' ', request('category'))) }}</span>
                    @endif
                </div>
            </div>
        @endif

        <!-- Products Grid -->
        @if($products->count() > 0)
            <div class="products-grid" id="productsGrid">
                @foreach($products as $product)
                    <div class="product-card" data-category="{{ $product->category }}" data-name="{{ strtolower($product->name) }}" data-seller="{{ strtolower($product->user->name ?? '') }}">
                        <div class="product-image">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                            @else
                                <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--gray-100); color: var(--gray-400);">
                                    <i class="fas fa-utensils" style="font-size: 2rem;"></i>
                                </div>
                            @endif
                            <div class="category-badge">{{ ucwords(str_replace('-', ' ', $product->category)) }}</div>
                            <div class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="product-info">
                            <div class="product-meta">
                                <div class="seller-info">
                                    <i class="fas fa-store"></i>
                                    <span>{{ $product->user->name ?? 'Penjual' }}</span>
                                </div>
                            </div>
                            <h3 class="product-title">{{ $product->name }}</h3>
                            <p class="product-description">{{ $product->description }}</p>
                            <div class="product-footer">
                                <div class="product-footer-top">
                                    <div class="stock-info">
                                        <i class="fas fa-box"></i>
                                        <span>{{ $product->stock }} tersisa</span>
                                    </div>
                                </div>
                                <div class="product-actions">
                                    <a href="{{ route('user.product.detail', $product->id) }}" class="view-btn">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>
                                    <button class="add-to-cart-btn" onclick="addToCart({{ $product->id }})">
                                        <i class="fas fa-shopping-cart"></i>
                                        Keranjang
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination Controls -->
            @if($products->hasPages())
                <div class="pagination-container">
                    <div class="pagination-info">
                        Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} dari {{ $products->total() }} produk
                    </div>
                    <div class="pagination">
                        @if ($products->onFirstPage())
                            <span class="page-btn disabled">
                                <i class="fas fa-chevron-left"></i>
                                Sebelumnya
                            </span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="page-btn">
                                <i class="fas fa-chevron-left"></i>
                                Sebelumnya
                            </a>
                        @endif

                        @php
                            $currentPage = $products->currentPage();
                            $lastPage = $products->lastPage();
                            $start = max(1, $currentPage - 2);
                            $end = min($lastPage, $currentPage + 2);
                        @endphp

                        @if($start > 1)
                            <a href="{{ $products->url(1) }}" class="page-btn">1</a>
                            @if($start > 2)
                                <span class="page-btn disabled">...</span>
                            @endif
                        @endif

                        @for ($i = $start; $i <= $end; $i++)
                            @if ($i == $currentPage)
                                <span class="page-btn active">{{ $i }}</span>
                            @else
                                <a href="{{ $products->url($i) }}" class="page-btn">{{ $i }}</a>
                            @endif
                        @endfor

                        @if($end < $lastPage)
                            @if($end < $lastPage - 1)
                                <span class="page-btn disabled">...</span>
                            @endif
                            <a href="{{ $products->url($lastPage) }}" class="page-btn">{{ $lastPage }}</a>
                        @endif

                        @if ($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="page-btn">
                                Selanjutnya
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        @else
                            <span class="page-btn disabled">
                                Selanjutnya
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="empty-state">
                @if(request('search') || request('category'))
                    <i class="fas fa-search"></i>
                    <h3>Tidak Ada Hasil Ditemukan</h3>
                    <p>Maaf, tidak ada produk yang sesuai dengan kriteria pencarian Anda.</p>
                    <a href="{{ route('user.menu') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: var(--orange); color: var(--white); border-radius: 8px; text-decoration: none; margin-top: 16px;">
                        <i class="fas fa-arrow-left"></i>
                        Lihat Semua Menu
                    </a>
                @else
                    <i class="fas fa-utensils"></i>
                    <h3>Belum Ada Menu Tersedia</h3>
                    <p>Saat ini belum ada menu makanan yang tersedia. Silakan cek kembali nanti.</p>
                @endif
            </div>
        @endif
    </main>

    <!-- Notification -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notificationMessage"></span>
    </div>

    <script>
        // CSRF Token setup
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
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

            // Search functionality with debounce
            const searchInput = document.getElementById('searchInput');
            const filterForm = document.getElementById('filterForm');
            let searchTimeout;

            function debounceSearch() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filterForm.submit();
                }, 500); // Wait 500ms after user stops typing
            }

            // Event listeners for search with debounce
            searchInput.addEventListener('input', debounceSearch);

            // Product card hover effects
            document.querySelectorAll('.product-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-4px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Pagination loading state
            const paginationLinks = document.querySelectorAll('.pagination .page-btn[href]');
            paginationLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Add loading state to clicked pagination link
                    this.style.opacity = '0.6';
                    this.style.pointerEvents = 'none';

                    const originalText = this.innerHTML;
                    const isNext = this.innerHTML.includes('Selanjutnya');
                    const isPrev = this.innerHTML.includes('Sebelumnya');

                    if (isNext || isPrev) {
                        const icon = this.querySelector('i');
                        if (icon) {
                            icon.className = 'fas fa-spinner fa-spin';
                        }
                    } else {
                        this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                    }
                });
            });
        });

        // ==================== NOTIFICATION ====================
        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const notificationMessage = document.getElementById('notificationMessage');
            const icon = notification.querySelector('i');

            notificationMessage.textContent = message;
            notification.className = 'notification ' + type;

            if (type === 'success') {
                icon.className = 'fas fa-check-circle';
            } else {
                icon.className = 'fas fa-exclamation-circle';
            }

            notification.classList.add('show');

            setTimeout(() => {
                notification.classList.remove('show');
            }, 3000);
        }

        // ==================== ADD TO CART FUNCTIONALITY ====================
        async function addToCart(productId) {
            // Add loading state to button
            const btn = event.target.closest('.add-to-cart-btn');
            const originalHTML = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';

            try {
                const response = await fetch(`/user/cart/add/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ quantity: 1 })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart badge
                    document.getElementById('cartBadge').textContent = data.cartCount;

                    // Show success notification
                    showNotification(data.message, 'success');

                    // Reset button
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                } else {
                    showNotification(data.message, 'error');
                    btn.disabled = false;
                    btn.innerHTML = originalHTML;
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat menambahkan ke keranjang', 'error');
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            }
        }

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
