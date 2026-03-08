<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Profil Toko — E-Kanteen</title>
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
        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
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

        /* ========== PROFILE SECTION ========== */
        .profile-grid {
            display: grid;
            grid-template-columns: 340px 1fr;
            gap: 24px;
        }

        /* Store Preview Card */
        .store-preview {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
        }
        .store-banner {
            height: 140px;
            background: linear-gradient(135deg, var(--orange), #FF9A44);
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .store-banner i {
            font-size: 3rem;
            color: rgba(255,255,255,0.3);
        }
        .store-image-wrapper {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid var(--white);
            background: var(--gray-100);
            margin: -50px auto 0;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .store-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .store-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--orange-light);
            color: var(--orange);
            font-size: 2.5rem;
        }
        .store-preview-body {
            padding: 16px 24px 24px;
            text-align: center;
        }
        .store-preview-name {
            font-family: 'Poppins', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 4px;
        }
        .store-preview-desc {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin-bottom: 16px;
            line-height: 1.5;
        }
        .store-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            padding-top: 16px;
            border-top: 1px solid var(--gray-100);
        }
        .store-stat {
            text-align: center;
        }
        .store-stat-value {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--black);
        }
        .store-stat-label {
            font-size: 0.78rem;
            color: var(--gray-400);
            margin-top: 2px;
        }

        .store-info-list {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--gray-100);
        }
        .store-info-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
            font-size: 0.85rem;
            color: var(--gray-600);
        }
        .store-info-item i {
            width: 16px;
            text-align: center;
            color: var(--gray-400);
            font-size: 0.85rem;
        }

        /* Form Section */
        .form-section {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
        }
        .form-section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-100);
        }
        .form-section-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin-bottom: 4px;
        }
        .form-section-header p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin: 0;
        }
        .form-section-body {
            padding: 24px;
        }

        .form-divider {
            border: none;
            border-top: 1px solid var(--gray-100);
            margin: 24px 0;
        }
        .form-divider-label {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .form-grid .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group {
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 6px;
        }
        .form-group label .required {
            color: var(--red);
        }
        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 0.9rem;
            font-family: inherit;
            color: var(--black);
            background: var(--white);
            transition: all 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        .form-control::placeholder {
            color: var(--gray-400);
        }
        textarea.form-control {
            resize: vertical;
            min-height: 80px;
        }
        .form-hint {
            font-size: 0.78rem;
            color: var(--gray-400);
            margin-top: 4px;
        }

        /* Image Upload */
        .image-upload-wrapper {
            position: relative;
        }
        .image-upload-area {
            border: 2px dashed var(--gray-300);
            border-radius: 8px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: var(--gray-50);
        }
        .image-upload-area:hover {
            border-color: var(--orange);
            background: var(--orange-light);
        }
        .image-upload-area i {
            font-size: 2rem;
            color: var(--gray-400);
            margin-bottom: 8px;
        }
        .image-upload-area p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin: 0;
        }
        .image-upload-area .upload-hint {
            font-size: 0.75rem;
            color: var(--gray-400);
            margin-top: 4px;
        }
        .image-upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }
        .image-preview {
            margin-top: 12px;
            display: none;
        }
        .image-preview img {
            max-height: 120px;
            border-radius: 8px;
            margin: 0 auto;
        }
        .image-preview.active {
            display: block;
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding-top: 24px;
            border-top: 1px solid var(--gray-100);
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            font-family: inherit;
        }
        .btn-primary {
            background: var(--orange);
            color: var(--white);
        }
        .btn-primary:hover {
            background: var(--orange-hover);
        }
        .btn-secondary {
            background: var(--white);
            color: var(--gray-600);
            border: 1px solid var(--gray-300);
        }
        .btn-secondary:hover {
            background: var(--gray-50);
            border-color: var(--gray-400);
        }

        /* Alert */
        .alert {
            padding: 14px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-success {
            background: var(--green-light);
            color: var(--green);
            border: 1px solid #A7F3D0;
        }
        .alert-error {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid #FECACA;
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
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 768px) {
            .nav {
                padding: 0 16px;
            }
            .main-content {
                padding: 110px 16px 50px;
            }
            .form-grid {
                grid-template-columns: 1fr;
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
                <a href="{{ route('penjual.keuangan') }}" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>Keuangan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Pengaturan</div>
                <a href="{{ route('penjual.profil-toko') }}" class="menu-item active">
                    <i class="fas fa-store"></i>
                    <span>Profil Toko</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <div class="page-title">Profil Toko</div>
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
            <div class="page-header-content">
                <h1>Profil Toko</h1>
                <p class="page-subtitle">Kelola informasi dan tampilan toko Anda</p>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Profile Grid -->
        <div class="profile-grid">
            <!-- Store Preview Card -->
            <div class="store-preview">
                <div class="store-banner">
                    <i class="fas fa-store"></i>
                </div>
                <div class="store-image-wrapper">
                    @if($user->store_image)
                        <img src="{{ asset('storage/' . $user->store_image) }}" alt="Store Image">
                    @else
                        <div class="store-image-placeholder">
                            <i class="fas fa-store"></i>
                        </div>
                    @endif
                </div>
                <div class="store-preview-body">
                    <div class="store-preview-name">{{ $user->store_name ?? $user->name }}</div>
                    <div class="store-preview-desc">{{ $user->store_description ?? 'Belum ada deskripsi toko' }}</div>

                    <div class="store-stats">
                        <div class="store-stat">
                            <div class="store-stat-value">{{ $totalProducts }}</div>
                            <div class="store-stat-label">Produk</div>
                        </div>
                        <div class="store-stat">
                            <div class="store-stat-value">{{ $totalOrders }}</div>
                            <div class="store-stat-label">Pesanan Selesai</div>
                        </div>
                    </div>

                    <div class="store-info-list">
                        @if($user->store_address)
                            <div class="store-info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $user->store_address }}</span>
                            </div>
                        @endif
                        @if($user->store_phone)
                            <div class="store-info-item">
                                <i class="fas fa-phone"></i>
                                <span>{{ $user->store_phone }}</span>
                            </div>
                        @endif
                        <div class="store-info-item">
                            <i class="fas fa-envelope"></i>
                            <span>{{ $user->email }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Section -->
            <div class="form-section">
                <div class="form-section-header">
                    <h3>Edit Profil Toko</h3>
                    <p>Perbarui informasi toko dan data pribadi Anda</p>
                </div>
                <div class="form-section-body">
                    <form method="POST" action="{{ route('penjual.profil-toko.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Store Info -->
                        <div class="form-divider-label">
                            <i class="fas fa-store"></i> Informasi Toko
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Toko <span class="required">*</span></label>
                                <input type="text" name="store_name" class="form-control"
                                       value="{{ old('store_name', $user->store_name) }}"
                                       placeholder="Masukkan nama toko Anda">
                            </div>
                            <div class="form-group">
                                <label>Telepon Toko</label>
                                <input type="text" name="store_phone" class="form-control"
                                       value="{{ old('store_phone', $user->store_phone) }}"
                                       placeholder="Contoh: 08123456789">
                            </div>
                            <div class="form-group full-width">
                                <label>Deskripsi Toko</label>
                                <textarea name="store_description" class="form-control" rows="3"
                                          placeholder="Ceritakan tentang toko Anda...">{{ old('store_description', $user->store_description) }}</textarea>
                                <div class="form-hint">Maksimal 1000 karakter</div>
                            </div>
                            <div class="form-group full-width">
                                <label>Alamat / Lokasi Toko</label>
                                <input type="text" name="store_address" class="form-control"
                                       value="{{ old('store_address', $user->store_address) }}"
                                       placeholder="Contoh: Kantin Lantai 1, Stand No. 3">
                            </div>
                            <div class="form-group full-width">
                                <label>Foto Toko</label>
                                <div class="image-upload-wrapper">
                                    <div class="image-upload-area" id="uploadArea">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p>Klik atau seret gambar ke sini</p>
                                        <p class="upload-hint">JPG, PNG, GIF — Maks 2MB</p>
                                        <input type="file" name="store_image" id="storeImage" accept="image/*">
                                    </div>
                                    <div class="image-preview" id="imagePreview">
                                        <img id="previewImg" src="" alt="Preview">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="form-divider">

                        <!-- Personal Info -->
                        <div class="form-divider-label">
                            <i class="fas fa-user"></i> Informasi Pribadi
                        </div>

                        <div class="form-grid">
                            <div class="form-group">
                                <label>Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="name" class="form-control"
                                       value="{{ old('name', $user->name) }}"
                                       placeholder="Nama lengkap Anda">
                            </div>
                            <div class="form-group">
                                <label>Email <span class="required">*</span></label>
                                <input type="email" name="email" class="form-control"
                                       value="{{ old('email', $user->email) }}"
                                       placeholder="email@contoh.com">
                            </div>
                            <div class="form-group">
                                <label>Nomor HP</label>
                                <input type="text" name="nomer_hp" class="form-control"
                                       value="{{ old('nomer_hp', $user->nomer_hp) }}"
                                       placeholder="Contoh: 08123456789">
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="form-actions">
                            <a href="{{ route('penjual.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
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

            document.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', function() {
                    if (window.innerWidth <= 1024) {
                        sidebar.classList.remove('active');
                    }
                });
            });
        });

        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
            }
        });

        // ==================== IMAGE PREVIEW ====================
        const storeImage = document.getElementById('storeImage');
        const imagePreview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');

        storeImage.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    previewImg.src = ev.target.result;
                    imagePreview.classList.add('active');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.remove('active');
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
