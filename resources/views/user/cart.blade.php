<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja — E-Kanteen</title>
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
        .header-actions {
            display: flex;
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
            text-decoration: none;
        }
        .btn-secondary {
            background: var(--white);
            color: var(--gray-700);
            border: 1px solid var(--gray-300);
        }
        .btn-secondary:hover {
            background: var(--gray-50);
        }
        .btn-danger {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid var(--red);
        }
        .btn-danger:hover {
            background: var(--red);
            color: var(--white);
        }

        /* ========== CART LAYOUT ========== */
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 24px;
        }

        /* ========== CART ITEMS ========== */
        .cart-items-section {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .cart-item {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            padding: 20px;
            display: flex;
            gap: 20px;
            transition: all 0.2s;
        }
        .cart-item:hover {
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        .cart-item-image {
            width: 120px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            background: var(--gray-100);
            flex-shrink: 0;
        }
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .cart-item-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .cart-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .cart-item-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin: 0;
        }
        .cart-item-price {
            font-size: 1rem;
            font-weight: 600;
            color: var(--orange);
        }
        .cart-item-seller {
            font-size: 0.85rem;
            color: var(--gray-500);
            display: flex;
            align-items: center;
            gap: 4px;
        }
        .cart-item-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }
        .quantity-control {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .quantity-btn {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            border: 1px solid var(--gray-300);
            background: var(--white);
            color: var(--gray-700);
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        .quantity-btn:hover:not(:disabled) {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }
        .quantity-btn:disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }
        .quantity-value {
            font-weight: 600;
            color: var(--black);
            min-width: 30px;
            text-align: center;
        }
        .cart-item-subtotal {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--black);
        }
        .remove-btn {
            padding: 6px 12px;
            background: var(--red-light);
            color: var(--red);
            border: 1px solid var(--red);
            border-radius: 6px;
            font-size: 0.85rem;
            cursor: pointer;
            transition: all 0.2s;
        }
        .remove-btn:hover {
            background: var(--red);
            color: var(--white);
        }

        /* ========== CART SUMMARY ========== */
        .cart-summary {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            padding: 24px;
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        .summary-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
            margin: 0 0 20px 0;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-100);
        }
        .summary-row:last-of-type {
            border-bottom: none;
            padding-top: 16px;
            margin-top: 8px;
            border-top: 2px solid var(--gray-200);
        }
        .summary-label {
            font-size: 0.95rem;
            color: var(--gray-600);
        }
        .summary-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--black);
        }
        .summary-total {
            font-size: 1.3rem !important;
            font-weight: 700 !important;
            color: var(--orange) !important;
        }
        .checkout-btn {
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
            margin-top: 20px;
        }
        .checkout-btn:hover {
            background: var(--orange-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 107, 0, 0.3);
        }
        .checkout-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        /* ========== EMPTY STATE ========== */
        .empty-cart {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            padding: 80px 40px;
            text-align: center;
        }
        .empty-cart i {
            font-size: 4rem;
            color: var(--gray-300);
            margin-bottom: 20px;
        }
        .empty-cart h3 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        .empty-cart p {
            color: var(--gray-500);
            margin-bottom: 24px;
        }
        .empty-cart .btn {
            display: inline-flex;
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
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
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
            .cart-layout {
                grid-template-columns: 1fr;
            }
            .cart-summary {
                position: static;
            }
        }
        @media (max-width: 768px) {
            .nav {
                padding: 0 16px;
            }
            .main-content {
                padding: 110px 16px 50px;
            }
            .user-meta {
                display: none;
            }
            .cart-item {
                flex-direction: column;
            }
            .cart-item-image {
                width: 100%;
                height: 200px;
            }
            .header-actions {
                flex-direction: column;
                width: 100%;
            }
            .btn {
                width: 100%;
                justify-content: center;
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
                <a href="{{ route('user.menu') }}" class="menu-item">
                    <i class="fas fa-utensils"></i>
                    <span>Menu Makanan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Pesanan</div>
                <a href="{{ route('user.cart') }}" class="menu-item active">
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
            <div class="page-title">Keranjang Belanja</div>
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
                <h1>Keranjang Belanja</h1>
                <p class="page-subtitle">Kelola pesanan Anda sebelum checkout.</p>
            </div>
            <div class="header-actions">
                <a href="{{ route('user.menu') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Lanjut Belanja
                </a>
                @if(count($cartItems) > 0)
                    <button onclick="clearCart()" class="btn btn-danger">
                        <i class="fas fa-trash"></i>
                        Kosongkan Keranjang
                    </button>
                @endif
            </div>
        </div>

        @if(count($cartItems) > 0)
            <div class="cart-layout">
                <!-- Cart Items -->
                <div class="cart-items-section" id="cartItemsSection">
                    @foreach($cartItems as $item)
                        <div class="cart-item" data-product-id="{{ $item['product']->id }}">
                            <div class="cart-item-image">
                                @if($item['product']->image)
                                    <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}">
                                @else
                                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: var(--gray-100); color: var(--gray-400);">
                                        <i class="fas fa-utensils" style="font-size: 2rem;"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="cart-item-details">
                                <div class="cart-item-header">
                                    <div>
                                        <h3 class="cart-item-name">{{ $item['product']->name }}</h3>
                                        <div class="cart-item-seller">
                                            <i class="fas fa-store"></i>
                                            <span>{{ $item['product']->user->name ?? 'Penjual' }}</span>
                                        </div>
                                    </div>
                                    <div class="cart-item-price">
                                        Rp {{ number_format($item['product']->price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div class="cart-item-footer">
                                    <div class="quantity-control">
                                        <button class="quantity-btn" onclick="decrementQuantity({{ $item['product']->id }})" id="decrement-{{ $item['product']->id }}" {{ $item['quantity'] <= 1 ? 'disabled' : '' }}>
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <span class="quantity-value" id="quantity-{{ $item['product']->id }}" data-max-stock="{{ $item['product']->stock }}">{{ $item['quantity'] }}</span>
                                        <button class="quantity-btn" onclick="incrementQuantity({{ $item['product']->id }})" id="increment-{{ $item['product']->id }}" {{ $item['quantity'] >= $item['product']->stock ? 'disabled' : '' }}>
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    <div class="cart-item-subtotal" id="subtotal-{{ $item['product']->id }}">
                                        Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                    </div>
                                    <button class="remove-btn" onclick="removeFromCart({{ $item['product']->id }})">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h2 class="summary-title">Ringkasan Belanja</h2>

                    <!-- Saldo Info -->
                    <div style="background: var(--green-light); border: 1px solid var(--green); border-radius: 8px; padding: 14px 16px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between;">
                        <span style="font-size: 0.9rem; color: var(--gray-700); display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-wallet" style="color: var(--green);"></i> Saldo Anda
                        </span>
                        <span id="userSaldo" style="font-size: 1.1rem; font-weight: 700; color: var(--green);">Rp {{ number_format(Auth::user()->saldo, 0, ',', '.') }}</span>
                    </div>

                    <div class="summary-row">
                        <span class="summary-label">Total Item</span>
                        <span class="summary-value" id="totalItems">{{ count($cartItems) }} item</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Subtotal</span>
                        <span class="summary-value" id="subtotalValue">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Total Pembayaran</span>
                        <span class="summary-value summary-total" id="totalValue">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <!-- Pilih Waktu Pengambilan -->
                    <div style="margin-top: 20px; margin-bottom: 20px;">
                        <label style="display: block; font-size: 0.9rem; font-weight: 600; color: var(--gray-700); margin-bottom: 10px;">
                            <i class="fas fa-clock" style="color: var(--orange); margin-right: 4px;"></i> Waktu Pengambilan
                        </label>
                        <div style="display: flex; gap: 10px;">
                            <label class="pickup-option" id="pickupOption1" onclick="selectPickupTime('istirahat_1', this)" style="flex:1; cursor:pointer; border:2px solid var(--gray-200); border-radius:10px; padding:14px 12px; text-align:center; transition:all 0.2s; background:var(--white);">
                                <input type="radio" name="pickup_time" value="istirahat_1" style="display:none;">
                                <i class="fas fa-sun" style="font-size:1.3rem; color:var(--gray-400); display:block; margin-bottom:6px; transition:color 0.2s;"></i>
                                <span style="font-weight:600; font-size:0.85rem; color:var(--gray-600); display:block;">Istirahat 1</span>
                                <span style="font-size:0.75rem; color:var(--gray-400);">09:30 - 10:00</span>
                            </label>
                            <label class="pickup-option" id="pickupOption2" onclick="selectPickupTime('istirahat_2', this)" style="flex:1; cursor:pointer; border:2px solid var(--gray-200); border-radius:10px; padding:14px 12px; text-align:center; transition:all 0.2s; background:var(--white);">
                                <input type="radio" name="pickup_time" value="istirahat_2" style="display:none;">
                                <i class="fas fa-cloud-sun" style="font-size:1.3rem; color:var(--gray-400); display:block; margin-bottom:6px; transition:color 0.2s;"></i>
                                <span style="font-weight:600; font-size:0.85rem; color:var(--gray-600); display:block;">Istirahat 2</span>
                                <span style="font-size:0.75rem; color:var(--gray-400);">12:00 - 12:30</span>
                            </label>
                        </div>
                        <p id="pickupWarning" style="display:none; font-size:0.8rem; color:var(--red); margin-top:8px;">
                            <i class="fas fa-exclamation-circle"></i> Pilih waktu pengambilan terlebih dahulu
                        </p>
                    </div>

                    @if(Auth::user()->saldo < $total)
                        <div id="saldoWarning" style="background: var(--red-light); border: 1px solid var(--red); border-radius: 8px; padding: 12px 16px; margin-top: 16px; font-size: 0.85rem; color: var(--red); display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Saldo tidak mencukupi. Silakan top up terlebih dahulu.</span>
                        </div>
                    @endif

                    <button class="checkout-btn" id="checkoutBtn" onclick="checkout()" {{ Auth::user()->saldo < $total ? 'disabled' : '' }}>
                        <i class="fas fa-credit-card"></i>
                        Bayar dengan Saldo
                    </button>

                    <p style="text-align: center; font-size: 0.8rem; color: var(--gray-400); margin-top: 12px;">
                        <i class="fas fa-shield-alt"></i> Pembayaran aman menggunakan saldo E-Wallet
                    </p>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Keranjang Belanja Kosong</h3>
                <p>Anda belum menambahkan produk ke keranjang. Yuk, mulai belanja!</p>
                <a href="{{ route('user.menu') }}" class="btn" style="background: var(--orange); color: var(--white);">
                    <i class="fas fa-utensils"></i>
                    Lihat Menu Makanan
                </a>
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

        // Sidebar toggle for mobile
        const sidebar = document.getElementById('sidebar');
        const nav = document.querySelector('.nav');

        document.addEventListener('DOMContentLoaded', function() {
            nav.addEventListener('click', function(e) {
                if (window.innerWidth <= 1024 && (e.target === nav || e.target.matches('.nav::before'))) {
                    sidebar.classList.toggle('active');
                }
            });
        });

        // Show notification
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

        // Increment quantity (tambah 1)
        function incrementQuantity(productId) {
            const quantityElement = document.getElementById(`quantity-${productId}`);
            const currentQuantity = parseInt(quantityElement.textContent);
            const maxStock = parseInt(quantityElement.getAttribute('data-max-stock'));

            if (currentQuantity < maxStock) {
                updateQuantity(productId, currentQuantity + 1);
            }
        }

        // Decrement quantity (kurang 1)
        function decrementQuantity(productId) {
            const quantityElement = document.getElementById(`quantity-${productId}`);
            const currentQuantity = parseInt(quantityElement.textContent);

            if (currentQuantity > 1) {
                updateQuantity(productId, currentQuantity - 1);
            }
        }

        // Update quantity
        async function updateQuantity(productId, newQuantity) {
            if (newQuantity < 1) return;

            try {
                const response = await fetch(`/user/cart/update/${productId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ quantity: newQuantity })
                });

                const data = await response.json();

                if (data.success) {
                    // Update quantity display
                    document.getElementById(`quantity-${productId}`).textContent = newQuantity;

                    // Update subtotal
                    document.getElementById(`subtotal-${productId}`).textContent =
                        'Rp ' + data.subtotal.toLocaleString('id-ID');

                    // Update cart badge
                    document.getElementById('cartBadge').textContent = data.cartCount;

                    // Update button states
                    const maxStock = parseInt(document.getElementById(`quantity-${productId}`).getAttribute('data-max-stock'));
                    const decrementBtn = document.getElementById(`decrement-${productId}`);
                    const incrementBtn = document.getElementById(`increment-${productId}`);

                    // Disable/enable decrement button
                    if (newQuantity <= 1) {
                        decrementBtn.disabled = true;
                    } else {
                        decrementBtn.disabled = false;
                    }

                    // Disable/enable increment button
                    if (newQuantity >= maxStock) {
                        incrementBtn.disabled = true;
                    } else {
                        incrementBtn.disabled = false;
                    }

                    // Recalculate total
                    recalculateTotal();

                    showNotification('Jumlah berhasil diupdate', 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan', 'error');
            }
        }

        // Remove from cart
        async function removeFromCart(productId) {
            if (!confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')) {
                return;
            }

            try {
                const response = await fetch(`/user/cart/remove/${productId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // Remove cart item from DOM
                    const cartItem = document.querySelector(`[data-product-id="${productId}"]`);
                    cartItem.style.opacity = '0';
                    cartItem.style.transform = 'translateX(-20px)';

                    setTimeout(() => {
                        cartItem.remove();

                        // Update cart badge
                        document.getElementById('cartBadge').textContent = data.cartCount;

                        // Check if cart is empty
                        const cartItemsSection = document.getElementById('cartItemsSection');
                        if (cartItemsSection.children.length === 0) {
                            location.reload();
                        } else {
                            recalculateTotal();
                        }
                    }, 300);

                    showNotification('Produk berhasil dihapus', 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan', 'error');
            }
        }

        // Clear cart
        async function clearCart() {
            if (!confirm('Apakah Anda yakin ingin mengosongkan keranjang?')) {
                return;
            }

            try {
                const response = await fetch('/user/cart/clear', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });

                const data = await response.json();

                if (data.success) {
                    showNotification('Keranjang berhasil dikosongkan', 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showNotification(data.message, 'error');
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan', 'error');
            }
        }

        // Recalculate total
        function recalculateTotal() {
            let total = 0;
            let itemCount = 0;

            const cartItems = document.querySelectorAll('.cart-item');
            cartItems.forEach(item => {
                const subtotalText = item.querySelector('.cart-item-subtotal').textContent;
                const subtotal = parseInt(subtotalText.replace(/[^0-9]/g, ''));
                total += subtotal;
                itemCount++;
            });

            document.getElementById('totalItems').textContent = `${itemCount} item`;
            document.getElementById('subtotalValue').textContent = 'Rp ' + total.toLocaleString('id-ID');
            document.getElementById('totalValue').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Selected pickup time
        let selectedPickupTime = null;

        function selectPickupTime(value, element) {
            selectedPickupTime = value;
            // Reset all options
            document.querySelectorAll('.pickup-option').forEach(opt => {
                opt.style.borderColor = 'var(--gray-200)';
                opt.style.background = 'var(--white)';
                opt.querySelector('i').style.color = 'var(--gray-400)';
            });
            // Highlight selected
            element.style.borderColor = 'var(--orange)';
            element.style.background = 'var(--orange-light)';
            element.querySelector('i').style.color = 'var(--orange)';
            element.querySelector('input').checked = true;
            // Hide warning
            document.getElementById('pickupWarning').style.display = 'none';
        }

        // Checkout
        async function checkout() {
            const checkoutBtn = document.getElementById('checkoutBtn');

            // Validate pickup time selection
            if (!selectedPickupTime) {
                document.getElementById('pickupWarning').style.display = 'block';
                showNotification('Pilih waktu pengambilan terlebih dahulu', 'error');
                return;
            }

            if (!confirm('Anda yakin ingin melakukan pembayaran menggunakan saldo?')) {
                return;
            }

            // Disable button & show loading
            checkoutBtn.disabled = true;
            checkoutBtn.innerHTML = '<span style="display:inline-block;width:18px;height:18px;border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:spin 0.6s linear infinite;"></span> Memproses...';

            try {
                const response = await fetch('{{ route("user.checkout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        pickup_time: selectedPickupTime
                    })
                });

                const data = await response.json();

                if (data.success) {
                    showNotification(data.message, 'success');

                    // Show success overlay
                    showCheckoutSuccess(data.data);
                } else {
                    showNotification(data.message, 'error');
                    checkoutBtn.disabled = false;
                    checkoutBtn.innerHTML = '<i class="fas fa-credit-card"></i> Bayar dengan Saldo';
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan jaringan', 'error');
                checkoutBtn.disabled = false;
                checkoutBtn.innerHTML = '<i class="fas fa-credit-card"></i> Bayar dengan Saldo';
            }
        }

        // Show checkout success overlay
        function showCheckoutSuccess(data) {
            const overlay = document.createElement('div');
            overlay.style.cssText = 'position:fixed;inset:0;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);z-index:9999;display:flex;align-items:center;justify-content:center;animation:fadeIn 0.3s ease';
            overlay.innerHTML = `
                <div style="background:#fff;border-radius:20px;padding:40px 36px;max-width:460px;width:90%;text-align:center;animation:slideUp 0.4s ease;box-shadow:0 20px 60px rgba(0,0,0,0.2);">
                    <div style="width:72px;height:72px;background:var(--green-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:2rem;color:var(--green);">
                        <i class="fas fa-check"></i>
                    </div>
                    <h2 style="font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:700;color:var(--black);margin-bottom:8px;">Pembayaran Berhasil!</h2>
                    <p style="color:var(--gray-500);font-size:0.95rem;margin-bottom:16px;">Pesanan Anda sedang diproses</p>
                    <div style="background:var(--orange-light);border:2px dashed var(--orange);border-radius:12px;padding:16px;margin-bottom:20px;">
                        <div style="font-size:0.8rem;color:var(--gray-500);margin-bottom:4px;">Kode Pengambilan</div>
                        <div style="font-family:'Poppins',monospace;font-size:2.4rem;font-weight:800;color:var(--orange);letter-spacing:8px;">${data.pickup_code}</div>
                        <div style="font-size:0.8rem;color:var(--gray-500);margin-top:6px;"><i class='fas fa-info-circle'></i> Sebutkan kode ini ke penjual</div>
                    </div>
                    <div style="background:var(--gray-50);border-radius:12px;padding:20px;text-align:left;margin-bottom:24px;">
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--gray-100);">
                            <span style="color:var(--gray-500);font-size:0.9rem;">No. Pesanan</span>
                            <span style="font-weight:600;font-size:0.9rem;color:var(--black);">${data.order_number}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--gray-100);">
                            <span style="color:var(--gray-500);font-size:0.9rem;">Jumlah Item</span>
                            <span style="font-weight:600;font-size:0.9rem;color:var(--black);">${data.items_count} item</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--gray-100);">
                            <span style="color:var(--gray-500);font-size:0.9rem;">Waktu Ambil</span>
                            <span style="font-weight:600;font-size:0.9rem;color:var(--orange);">${data.pickup_time}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid var(--gray-100);">
                            <span style="color:var(--gray-500);font-size:0.9rem;">Total Bayar</span>
                            <span style="font-weight:700;font-size:1rem;color:var(--orange);">Rp ${Number(data.total_amount).toLocaleString('id-ID')}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:8px 0;">
                            <span style="color:var(--gray-500);font-size:0.9rem;">Sisa Saldo</span>
                            <span style="font-weight:700;font-size:1rem;color:var(--green);">Rp ${Number(data.saldo_remaining).toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                    <div style="display:flex;gap:12px;">
                        <a href="{{ route('user.menu') }}" style="flex:1;padding:12px;background:var(--gray-100);color:var(--gray-700);border-radius:8px;font-weight:600;font-size:0.9rem;text-align:center;text-decoration:none;transition:all 0.2s;">
                            <i class="fas fa-utensils"></i> Pesan Lagi
                        </a>
                        <a href="{{ route('user.dashboard') }}" style="flex:1;padding:12px;background:var(--orange);color:#fff;border-radius:8px;font-weight:600;font-size:0.9rem;text-align:center;text-decoration:none;transition:all 0.2s;">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </div>
                </div>
            `;
            document.body.appendChild(overlay);
        }

        // Responsive sidebar
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
            }
        });
    </script>
</body>
</html>
