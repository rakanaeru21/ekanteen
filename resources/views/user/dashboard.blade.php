<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Pembeli — E-Kanteen</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&family=poppins:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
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
        }

        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { height: 100%; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--black);
            background: var(--gray-50);
            min-height: 100vh;
            line-height: 1.6;
        }
        a { text-decoration: none; color: inherit; }

        /* Header */
        .header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 0 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .logo {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
        }
        .logo .e- { color: var(--black); }
        .logo .kanteen { color: var(--orange); }

        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--orange);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
        }
        .user-details h4 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--black);
        }
        .user-details p {
            font-size: 0.8rem;
            color: var(--gray-500);
        }
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.25s;
            background: var(--white);
        }
        .btn-logout:hover {
            background: var(--gray-50);
            border-color: var(--gray-400);
        }

        /* Main Content */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 32px 24px;
        }
        .welcome-section {
            background: var(--white);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 32px;
            border: 1px solid var(--gray-200);
        }
        .welcome-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 8px;
        }
        .welcome-desc {
            color: var(--gray-500);
            font-size: 1rem;
            margin-bottom: 24px;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        .stat-card {
            background: var(--orange-light);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }
        .stat-card .icon {
            font-size: 2rem;
            color: var(--orange);
            margin-bottom: 12px;
        }
        .stat-card .number {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 4px;
        }
        .stat-card .label {
            font-size: 0.9rem;
            color: var(--gray-600);
            font-weight: 500;
        }

        /* Quick Actions */
        .quick-actions {
            background: var(--white);
            border-radius: 16px;
            padding: 32px;
            margin-bottom: 32px;
            border: 1px solid var(--gray-200);
        }
        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 20px;
        }
        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .action-card {
            border: 2px solid var(--gray-200);
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .action-card:hover {
            border-color: var(--orange);
            background: var(--orange-light);
            transform: translateY(-2px);
        }
        .action-card .icon {
            font-size: 2.5rem;
            color: var(--orange);
            margin-bottom: 16px;
        }
        .action-card h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 8px;
        }
        .action-card p {
            font-size: 0.9rem;
            color: var(--gray-500);
            line-height: 1.5;
        }

        /* Recent Orders */
        .recent-orders {
            background: var(--white);
            border-radius: 16px;
            padding: 32px;
            border: 1px solid var(--gray-200);
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--gray-500);
        }
        .empty-state .icon {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }
        .empty-state h3 {
            font-size: 1.1rem;
            margin-bottom: 8px;
            color: var(--gray-600);
        }
        .empty-state p {
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header-inner {
                padding: 0 16px;
            }
            .main-content {
                padding: 20px 16px;
            }
            .welcome-section,
            .quick-actions,
            .recent-orders {
                padding: 24px 20px;
            }
            .stats-grid,
            .actions-grid {
                grid-template-columns: 1fr;
            }
            .user-details {
                display: none;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="header">
        <div class="header-inner">
            <div class="logo">
                <span class="e-">E-</span><span class="kanteen">Kanteen</span>
            </div>
            <div class="header-right">
                <div class="user-info">
                    <div class="user-avatar">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div class="user-details">
                        <h4>{{ Auth::user()->name }}</h4>
                        <p>{{ Auth::user()->kelas ? 'Kelas ' . Auth::user()->kelas : 'Pembeli' }} • {{ Auth::user()->jurusan }}</p>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="fa-solid fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Welcome Section -->
        <section class="welcome-section">
            <h1 class="welcome-title">Selamat Datang, {{ Auth::user()->name }}! 👋</h1>
            <p class="welcome-desc">Pesan makanan favorit kamu dengan mudah dan cepat di E-Kanteen.</p>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa-solid fa-shopping-cart"></i>
                    </div>
                    <div class="number">0</div>
                    <div class="label">Total Pesanan</div>
                </div>
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="number">0</div>
                    <div class="label">Pesanan Pending</div>
                </div>
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="number">Rp 0</div>
                    <div class="label">Total Belanja</div>
                </div>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="quick-actions">
            <h2 class="section-title">Aksi Cepat</h2>
            <div class="actions-grid">
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <h3>Pesan Makanan</h3>
                    <p>Lihat menu makanan dan minuman yang tersedia di kantin</p>
                </div>
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-history"></i>
                    </div>
                    <h3>Riwayat Pesanan</h3>
                    <p>Lihat semua pesanan yang pernah kamu buat sebelumnya</p>
                </div>
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-user-edit"></i>
                    </div>
                    <h3>Edit Profil</h3>
                    <p>Ubah informasi pribadi dan preferensi akun kamu</p>
                </div>
            </div>
        </section>

        <!-- Recent Orders -->
        <section class="recent-orders">
            <h2 class="section-title">Pesanan Terbaru</h2>
            <div class="empty-state">
                <div class="icon">
                    <i class="fa-solid fa-shopping-bag"></i>
                </div>
                <h3>Belum Ada Pesanan</h3>
                <p>Kamu belum melakukan pesanan apapun. Yuk mulai pesan makanan favorit!</p>
            </div>
        </section>
    </main>

</body>
</html>
