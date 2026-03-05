<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name }} — E-Kanteen</title>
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

        /* ========== BREADCRUMBS ========== */
        .breadcrumbs {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: var(--gray-500);
        }
        .breadcrumb-link {
            color: var(--orange);
            transition: color 0.2s;
        }
        .breadcrumb-link:hover {
            color: var(--orange-hover);
        }
        .breadcrumb-separator {
            color: var(--gray-400);
        }

        /* ========== PRODUCT DETAIL ========== */
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .product-image-section {
            position: relative;
        }
        .product-main-image {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            background: var(--gray-100);
            border: 1px solid var(--gray-200);
        }
        .product-main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .product-main-image .placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-400);
        }
        .product-main-image .placeholder i {
            font-size: 4rem;
        }

        .product-info-section {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .product-header {
            border-bottom: 1px solid var(--gray-200);
            padding-bottom: 20px;
        }
        .category-badge {
            display: inline-block;
            background: var(--orange-light);
            color: var(--orange);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            text-transform: capitalize;
            margin-bottom: 12px;
        }
        .product-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 12px;
            line-height: 1.2;
        }
        .product-price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--orange);
            margin-bottom: 16px;
        }
        .seller-info {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-600);
            font-size: 0.95rem;
        }
        .seller-info i {
            color: var(--gray-400);
        }

        .product-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            background: var(--gray-50);
            border-radius: 8px;
        }
        .meta-icon {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
        }
        .meta-icon.stock { background: var(--green-light); color: var(--green); }
        .meta-icon.status { background: var(--blue-light); color: var(--blue); }
        .meta-content {
            flex: 1;
        }
        .meta-label {
            font-size: 0.8rem;
            color: var(--gray-500);
            margin-bottom: 2px;
        }
        .meta-value {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--black);
        }

        .product-description {
            padding: 20px 0;
            border-top: 1px solid var(--gray-200);
        }
        .description-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 12px;
        }
        .description-text {
            font-size: 0.95rem;
            color: var(--gray-600);
            line-height: 1.6;
        }

        .product-actions {
            display: flex;
            gap: 12px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-primary {
            background: var(--orange);
            color: var(--white);
            flex: 1;
        }
        .btn-primary:hover {
            background: var(--orange-hover);
        }
        .btn-secondary {
            background: var(--gray-100);
            color: var(--gray-700);
            border: 1px solid var(--gray-200);
        }
        .btn-secondary:hover {
            background: var(--gray-200);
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
            .product-detail {
                grid-template-columns: 1fr;
                gap: 24px;
            }
            .product-main-image {
                height: 300px;
            }
            .product-title {
                font-size: 1.6rem;
            }
            .product-price {
                font-size: 1.6rem;
            }
        }
        @media (max-width: 768px) {
            .nav {
                padding: 0 16px;
            }
            .main-content {
                padding: 110px 16px 50px;
            }
            .product-meta {
                grid-template-columns: 1fr;
            }
            .product-actions {
                flex-direction: column;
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
                    <span class="menu-badge">{{ array_sum(session()->get('cart', [])) }}</span>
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
            <div class="page-title">Detail Menu</div>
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
        <!-- Breadcrumbs -->
        <nav class="breadcrumbs">
            <a href="{{ route('user.dashboard') }}" class="breadcrumb-link">Dashboard</a>
            <span class="breadcrumb-separator">/</span>
            <a href="{{ route('user.menu') }}" class="breadcrumb-link">Menu Makanan</a>
            <span class="breadcrumb-separator">/</span>
            <span>{{ $product->name }}</span>
        </nav>

        <!-- Product Detail -->
        <div class="product-detail">
            <!-- Product Image -->
            <div class="product-image-section">
                <div class="product-main-image">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="placeholder">
                            <i class="fas fa-utensils"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div class="product-info-section">
                <div class="product-header">
                    <div class="category-badge">{{ ucwords(str_replace('-', ' ', $product->category)) }}</div>
                    <h1 class="product-title">{{ $product->name }}</h1>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="seller-info">
                        <i class="fas fa-store"></i>
                        <span>Dijual oleh <strong>{{ $product->user->name ?? 'Penjual' }}</strong></span>
                    </div>
                </div>

                <div class="product-meta">
                    <div class="meta-item">
                        <div class="meta-icon stock">
                            <i class="fas fa-box"></i>
                        </div>
                        <div class="meta-content">
                            <div class="meta-label">Stok Tersedia</div>
                            <div class="meta-value">{{ $product->stock }} Unit</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-icon status">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="meta-content">
                            <div class="meta-label">Status</div>
                            <div class="meta-value">{{ ucfirst($product->status) }}</div>
                        </div>
                    </div>
                </div>

                @if($product->description)
                    <div class="product-description">
                        <h3 class="description-title">Deskripsi Produk</h3>
                        <p class="description-text">{{ $product->description }}</p>
                    </div>
                @endif

                <div class="product-actions">
                    <button class="btn btn-primary" id="addToCartBtn">
                        <i class="fas fa-cart-plus"></i>
                        Tambah ke Keranjang
                    </button>
                    <a href="{{ route('user.menu') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke Menu
                    </a>
                </div>
            </div>
        </div>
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

            // Show notification function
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

            // Add to cart functionality
            const addToCartBtn = document.getElementById('addToCartBtn');
            addToCartBtn.addEventListener('click', async function() {
                const originalHTML = this.innerHTML;
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menambahkan...';

                try {
                    const response = await fetch('/user/cart/add/{{ $product->id }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ quantity: 1 })
                    });

                    const data = await response.json();

                    if (data.success) {
                        // Update cart badge if exists
                        const cartBadge = document.querySelector('.menu-badge');
                        if (cartBadge) {
                            cartBadge.textContent = data.cartCount;
                        }

                        showNotification(data.message, 'success');
                        this.disabled = false;
                        this.innerHTML = originalHTML;
                    } else {
                        showNotification(data.message, 'error');
                        this.disabled = false;
                        this.innerHTML = originalHTML;
                    }
                } catch (error) {
                    console.error('Error:', error);
                    showNotification('Terjadi kesalahan saat menambahkan ke keranjang', 'error');
                    this.disabled = false;
                    this.innerHTML = originalHTML;
                }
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
