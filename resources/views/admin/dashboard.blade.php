<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin — E-Kanteen</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&family=poppins:400,500,600,700,800" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root {
            --white: #FFFFFF;
            --black: #1A1A1A;
            --red: #DC2626;
            --red-light: #FEF2F2;
            --red-hover: #B91C1C;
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
        .logo .kanteen { color: var(--red); }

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
            background: var(--red);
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
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 8px;
            background: var(--red);
            color: var(--white);
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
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
            background: var(--red-light);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }
        .stat-card .icon {
            font-size: 2rem;
            color: var(--red);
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
            border-color: var(--red);
            background: var(--red-light);
            transform: translateY(-2px);
        }
        .action-card .icon {
            font-size: 2.5rem;
            color: var(--red);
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

        /* Recent Activity */
        .recent-activity {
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
            .recent-activity {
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
                        <p><span class="role-badge"><i class="fa-solid fa-crown"></i> Admin</span></p>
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
            <h1 class="welcome-title">Selamat Datang Admin, {{ Auth::user()->name }}! 👑</h1>
            <p class="welcome-desc">Kelola penjualan kantin dengan mudah dan efisien melalui dashboard admin E-Kanteen.</p>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa-solid fa-shopping-cart"></i>
                    </div>
                    <div class="number">0</div>
                    <div class="label">Total Pesanan Hari Ini</div>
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
                        <i class="fa-solid fa-money-bill-wave"></i>
                    </div>
                    <div class="number">Rp 0</div>
                    <div class="label">Pendapatan Hari Ini</div>
                </div>
                <div class="stat-card">
                    <div class="icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <div class="number">0</div>
                    <div class="label">Total Menu</div>
                </div>
            </div>
        </section>

        <!-- Quick Actions -->
        <section class="quick-actions">
            <h2 class="section-title">Kelola Kantin</h2>
            <div class="actions-grid">
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <h3>Kelola Menu</h3>
                    <p>Tambah, edit, atau hapus menu makanan dan minuman</p>
                </div>
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-list-check"></i>
                    </div>
                    <h3>Pesanan Masuk</h3>
                    <p>Lihat dan kelola pesanan yang masuk dari pelanggan</p>
                </div>
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Laporan Penjualan</h3>
                    <p>Lihat statistik dan laporan penjualan harian/bulanan</p>
                </div>
                <div class="action-card">
                    <div class="icon">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <h3>Kelola Pengguna</h3>
                    <p>Lihat daftar pengguna dan kelola akun pelanggan</p>
                </div>
            </div>
        </section>

        <!-- Recent Activity -->
        <section class="recent-activity">
            <h2 class="section-title">Aktivitas Terbaru</h2>
            <div class="empty-state">
                <div class="icon">
                    <i class="fa-solid fa-chart-bar"></i>
                </div>
                <h3>Belum Ada Aktivitas</h3>
                <p>Aktivitas penjualan dan pesanan akan muncul di sini.</p>
            </div>
        </section>
    </main>

</body>
</html>
