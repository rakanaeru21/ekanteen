<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Produk — E-Kanteen</title>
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
            /* Hide scrollbar for webkit browsers */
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
        .page-actions {
            display: flex;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }
        .btn-primary {
            background: var(--orange);
            color: var(--white);
        }
        .btn-primary:hover {
            background: var(--orange-hover);
            transform: translateY(-1px);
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

        /* ========== ALERT MESSAGES ========== */
        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .alert-error {
            background: var(--red-light);
            color: var(--red);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        /* ========== FORM STYLES ========== */
        .form-container {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            overflow: hidden;
        }
        .form-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-100);
            background: var(--gray-50);
        }
        .form-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--black);
            margin: 0 0 4px 0;
        }
        .form-header p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin: 0;
        }
        .form-content {
            padding: 24px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 6px;
        }
        .form-label.required::after {
            content: ' *';
            color: var(--red);
        }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.2s;
            background: var(--white);
        }
        .form-input:focus {
            outline: none;
            border-color: var(--orange);
            box-shadow: 0 0 0 3px rgba(255, 107, 0, 0.1);
        }
        .form-textarea {
            min-height: 100px;
            resize: vertical;
        }
        .form-select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--gray-300);
            border-radius: 8px;
            font-size: 0.9rem;
            background: var(--white);
            cursor: pointer;
        }

        .file-upload {
            border: 2px dashed var(--gray-300);
            border-radius: 8px;
            padding: 32px 16px;
            text-align: center;
            background: var(--gray-50);
            transition: all 0.2s;
            cursor: pointer;
        }
        .file-upload:hover {
            border-color: var(--orange);
            background: var(--orange-light);
        }
        .file-upload.dragover {
            border-color: var(--orange);
            background: var(--orange-light);
        }
        .file-upload-icon {
            font-size: 2rem;
            color: var(--gray-400);
            margin-bottom: 8px;
        }
        .file-upload-text {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }
        .file-upload-hint {
            color: var(--gray-400);
            font-size: 0.8rem;
        }
        .file-input {
            display: none;
        }

        .current-image {
            margin-bottom: 16px;
        }
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
        }
        .current-image-label {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin-bottom: 8px;
        }

        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            margin-top: 12px;
        }

        .form-error {
            color: var(--red);
            font-size: 0.8rem;
            margin-top: 4px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            padding-top: 20px;
            border-top: 1px solid var(--gray-100);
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
            .form-grid {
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
            .page-header {
                flex-direction: column;
                align-items: flex-start;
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
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Analitik</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Manajemen Toko</div>
                <a href="{{ route('penjual.products') }}" class="menu-item active">
                    <i class="fas fa-box"></i>
                    <span>Produk Saya</span>
                </a>
                <a href="{{ route('penjual.products.create') }}" class="menu-item">
                    <i class="fas fa-plus-circle"></i>
                    <span>Tambah Produk</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Pesanan Masuk</span>
                    <span class="menu-badge">0</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-star"></i>
                    <span>Ulasan Produk</span>
                    <span class="menu-badge">0</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Laporan & Keuangan</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan Penjualan</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>Keuangan</span>
                </a>
            </div>

            <div class="menu-section">
                <div class="menu-label">Pengaturan</div>
                <a href="#" class="menu-item">
                    <i class="fas fa-store"></i>
                    <span>Profil Toko</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                    <span class="menu-badge">0</span>
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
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
            <div class="page-title">Edit Produk</div>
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
                <h1 class="page-title-main">Edit Produk</h1>
                <p class="page-subtitle">Perbarui informasi produk "{{ $product->name }}"</p>
            </div>
            <div class="page-actions">
                <a href="{{ route('penjual.products') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Error Messages -->
        @if($errors->any())
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <strong>Terdapat kesalahan:</strong>
            <ul style="margin: 8px 0 0 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <h3>Informasi Produk</h3>
                <p>Perbarui informasi produk dengan lengkap dan akurat</p>
            </div>

            <form action="{{ route('penjual.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="form-content">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="form-grid">
                    <div class="form-group">
                        <label for="name" class="form-label required">Nama Produk</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            value="{{ old('name', $product->name) }}"
                            placeholder="Contoh: Nasi Gudeg Yogya"
                            required>
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="category" class="form-label required">Kategori</label>
                        <select id="category" name="category" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <option value="makanan" {{ old('category', $product->category) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="minuman" {{ old('category', $product->category) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                            <option value="snack" {{ old('category', $product->category) == 'snack' ? 'selected' : '' }}>Snack & Jajanan</option>
                            <option value="buah" {{ old('category', $product->category) == 'buah' ? 'selected' : '' }}>Buah-buahan</option>
                            <option value="dessert" {{ old('category', $product->category) == 'dessert' ? 'selected' : '' }}>Dessert</option>
                            <option value="lainnya" {{ old('category', $product->category) == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('category')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="price" class="form-label required">Harga (Rp)</label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            class="form-input"
                            value="{{ old('price', $product->price) }}"
                            placeholder="15000"
                            min="0"
                            step="500"
                            required>
                        @error('price')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="stock" class="form-label required">Stok</label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            class="form-input"
                            value="{{ old('stock', $product->stock) }}"
                            placeholder="50"
                            min="0"
                            required>
                        @error('stock')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label for="description" class="form-label required">Deskripsi Produk</label>
                        <textarea
                            id="description"
                            name="description"
                            class="form-input form-textarea"
                            placeholder="Deskripsikan produk Anda dengan detail. Jelaskan rasa, bahan, porsi, dan hal menarik lainnya yang membuat produk Anda istimewa."
                            required>{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label required">Status</label>
                        <select id="status" name="status" class="form-select" required>
                            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>
                        @error('status')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="form-group">
                    <label class="form-label">Foto Produk</label>

                    @if($product->image)
                    <div class="current-image">
                        <div class="current-image-label">Foto saat ini:</div>
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                    </div>
                    @endif

                    <div class="file-upload" onclick="document.getElementById('image').click()">
                        <div class="file-upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="file-upload-text">
                            <strong>{{ $product->image ? 'Ganti foto' : 'Upload foto' }}</strong> atau drag & drop
                        </div>
                        <div class="file-upload-hint">
                            JPG, PNG, maksimal 2MB
                        </div>
                        <input
                            type="file"
                            id="image"
                            name="image"
                            class="file-input"
                            accept="image/jpeg,image/png,image/jpg,image/gif"
                            onchange="previewImage(this)">
                    </div>
                    <div id="imagePreview"></div>
                    @error('image')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('penjual.products') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i>
                        Perbarui Produk
                    </button>
                </div>
            </form>
        </div>
    </main>

    <script>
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
        });

        // ==================== RESPONSIVE SIDEBAR ====================
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
            }
        });

        // ==================== IMAGE PREVIEW ====================
        function previewImage(input) {
            const previewDiv = document.getElementById('imagePreview');
            previewDiv.innerHTML = '';

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-image';
                    previewDiv.appendChild(img);
                }

                reader.readAsDataURL(input.files[0]);
            }
        }

        // ==================== DRAG & DROP FUNCTIONALITY ====================
        document.addEventListener('DOMContentLoaded', function() {
            const fileUpload = document.querySelector('.file-upload');
            const fileInput = document.getElementById('image');

            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                fileUpload.addEventListener(eventName, preventDefaults, false);
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            ['dragenter', 'dragover'].forEach(eventName => {
                fileUpload.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                fileUpload.addEventListener(eventName, unhighlight, false);
            });

            function highlight(e) {
                fileUpload.classList.add('dragover');
            }

            function unhighlight(e) {
                fileUpload.classList.remove('dragover');
            }

            fileUpload.addEventListener('drop', handleDrop, false);

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files.length > 0) {
                    fileInput.files = files;
                    previewImage(fileInput);
                }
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

        // ==================== FORM VALIDATION ====================
        document.querySelector('form').addEventListener('submit', function(e) {
            const price = document.getElementById('price').value;
            const stock = document.getElementById('stock').value;

            if (price < 0) {
                e.preventDefault();
                alert('Harga tidak boleh negatif');
                return;
            }

            if (stock < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif');
                return;
            }
        });
    </script>
</body>
</html>
