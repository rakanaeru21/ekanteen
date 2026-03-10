<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Kategori — E-Kanteen</title>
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

        /* ========== BUTTON ========== */
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 10px 20px; background: var(--orange); color: var(--white);
            border: none; border-radius: 8px; font-size: 0.9rem;
            font-weight: 600; cursor: pointer; transition: all 0.2s;
            font-family: inherit;
        }
        .btn-primary:hover { background: var(--orange-hover); }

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

        .btn-action {
            padding: 6px 14px; border-radius: 6px; font-size: 0.8rem;
            font-weight: 600; cursor: pointer; border: none;
            transition: all 0.2s; font-family: inherit;
        }
        .btn-edit { background: var(--blue-light); color: var(--blue); }
        .btn-edit:hover { background: #DBEAFE; }
        .btn-delete { background: var(--red-light); color: var(--red); }
        .btn-delete:hover { background: #FEE2E2; }
        .action-btns { display: flex; gap: 6px; }

        .category-slug {
            font-size: 0.8rem; color: var(--gray-400); font-family: monospace;
        }
        .product-count {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600;
            background: var(--blue-light); color: var(--blue);
        }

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
        .modal h3 {
            font-size: 1.1rem; font-weight: 600; margin-bottom: 16px; color: var(--black);
        }
        .modal .form-group { margin-bottom: 16px; }
        .modal .form-label {
            display: block; font-size: 0.85rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: 6px;
        }
        .modal .form-input {
            width: 100%; padding: 10px 14px; border: 1px solid var(--gray-200);
            border-radius: 8px; font-family: inherit; font-size: 0.9rem;
            transition: border-color 0.2s;
        }
        .modal .form-input:focus { outline: none; border-color: var(--orange); }
        .modal .form-error {
            color: var(--red); font-size: 0.8rem; margin-top: 4px;
        }
        .modal-btns { display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px; }
        .modal-btns button {
            padding: 10px 20px; border-radius: 8px; font-size: 0.9rem;
            font-weight: 600; cursor: pointer; border: none; font-family: inherit;
        }
        .btn-cancel { background: var(--gray-100); color: var(--gray-600); }
        .btn-cancel:hover { background: var(--gray-200); }
        .btn-save { background: var(--orange); color: var(--white); }
        .btn-save:hover { background: var(--orange-hover); }
        .btn-confirm-delete { background: var(--red); color: var(--white); }
        .btn-confirm-delete:hover { background: #dc2626; }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.active { transform: translateX(0); }
            .main-content { margin-left: 0; padding: 100px 16px 50px; }
            .header { left: 0; }
        }
        @media (max-width: 768px) {
            .nav { padding: 0 16px; }
            .user-meta { display: none; }
            .page-header { flex-direction: column; align-items: flex-start; gap: 12px; }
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
                <a href="{{ route('admin.categories') }}" class="menu-item active">
                    <i class="fas fa-tags"></i>
                    <span>Kelola Kategori</span>
                </a>
                <a href="{{ route('admin.topup') }}" class="menu-item">
                    <i class="fas fa-wallet"></i>
                    <span>Top Up Saldo</span>
                </a>
                <a href="{{ route('admin.withdrawals') }}" class="menu-item">
                    <i class="fas fa-money-bill-wave"></i>
                    <span>Penarikan Saldo</span>
                </a>
            </div>
        </nav>
    </aside>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <nav class="nav">
            <div class="page-title">Kelola Kategori</div>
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
                <h1>Kelola Kategori</h1>
                <p>Tambah, edit, dan hapus kategori produk</p>
            </div>
            <button class="btn-primary" onclick="openAddModal()">
                <i class="fas fa-plus"></i>
                Tambah Kategori
            </button>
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

        <!-- Table -->
        <div class="widget">
            @if($categories->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-tags"></i>
                    <p>Belum ada kategori. Klik "Tambah Kategori" untuk menambahkan.</p>
                </div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Kategori</th>
                                <th>Slug</th>
                                <th>Jumlah Produk</th>
                                <th>Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTable">
                            @foreach($categories as $index => $category)
                                <tr id="row-{{ $category->id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td style="font-weight: 600;">{{ $category->name }}</td>
                                    <td><span class="category-slug">{{ $category->slug }}</span></td>
                                    <td>
                                        <span class="product-count">
                                            <i class="fas fa-box"></i>
                                            {{ $category->products_count }}
                                        </span>
                                    </td>
                                    <td style="white-space: nowrap;">{{ $category->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="action-btns">
                                            <button class="btn-action btn-edit" onclick="openEditModal({{ $category->id }}, '{{ addslashes($category->name) }}')">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn-action btn-delete" onclick="openDeleteModal({{ $category->id }}, '{{ addslashes($category->name) }}')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>

    <!-- ==================== ADD/EDIT MODAL ==================== -->
    <div class="modal-overlay" id="categoryModal">
        <div class="modal">
            <h3 id="modalTitle">Tambah Kategori</h3>
            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" class="form-input" id="categoryName" placeholder="Contoh: Makanan Berat" maxlength="100">
                <div class="form-error" id="nameError" style="display: none;"></div>
            </div>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeModal()">Batal</button>
                <button class="btn-save" id="btnSave" onclick="saveCategory()">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== DELETE MODAL ==================== -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <h3>Hapus Kategori</h3>
            <p style="color: var(--gray-600); margin-bottom: 16px;">
                Apakah Anda yakin ingin menghapus kategori <strong id="deleteCategoryName"></strong>?
                Kategori yang masih digunakan oleh produk tidak bisa dihapus.
            </p>
            <div class="modal-btns">
                <button class="btn-cancel" onclick="closeDeleteModal()">Batal</button>
                <button class="btn-confirm-delete" id="btnDelete" onclick="deleteCategory()">
                    <i class="fas fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let editId = null;
        let deleteId = null;

        // ========== ALERT ==========
        function showAlert(type, msg) {
            const el = type === 'success' ? document.getElementById('alertSuccess') : document.getElementById('alertError');
            const msgEl = type === 'success' ? document.getElementById('alertSuccessMsg') : document.getElementById('alertErrorMsg');

            // Hide both first
            document.getElementById('alertSuccess').classList.remove('show');
            document.getElementById('alertError').classList.remove('show');

            msgEl.textContent = msg;
            el.classList.add('show');

            setTimeout(() => el.classList.remove('show'), 4000);
        }

        // ========== ADD MODAL ==========
        function openAddModal() {
            editId = null;
            document.getElementById('modalTitle').textContent = 'Tambah Kategori';
            document.getElementById('categoryName').value = '';
            document.getElementById('nameError').style.display = 'none';
            document.getElementById('btnSave').innerHTML = '<i class="fas fa-save"></i> Simpan';
            document.getElementById('categoryModal').classList.add('show');
            setTimeout(() => document.getElementById('categoryName').focus(), 100);
        }

        // ========== EDIT MODAL ==========
        function openEditModal(id, name) {
            editId = id;
            document.getElementById('modalTitle').textContent = 'Edit Kategori';
            document.getElementById('categoryName').value = name;
            document.getElementById('nameError').style.display = 'none';
            document.getElementById('btnSave').innerHTML = '<i class="fas fa-save"></i> Update';
            document.getElementById('categoryModal').classList.add('show');
            setTimeout(() => document.getElementById('categoryName').focus(), 100);
        }

        function closeModal() {
            document.getElementById('categoryModal').classList.remove('show');
            editId = null;
        }

        // ========== SAVE (ADD/EDIT) ==========
        async function saveCategory() {
            const name = document.getElementById('categoryName').value.trim();
            const errorEl = document.getElementById('nameError');

            if (!name) {
                errorEl.textContent = 'Nama kategori wajib diisi.';
                errorEl.style.display = 'block';
                return;
            }

            errorEl.style.display = 'none';
            const btn = document.getElementById('btnSave');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

            try {
                const url = editId
                    ? `/admin/categories/${editId}`
                    : '/admin/categories';
                const method = editId ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ name }),
                });

                const data = await res.json();

                if (data.success) {
                    showAlert('success', data.message);
                    closeModal();
                    setTimeout(() => location.reload(), 800);
                } else {
                    if (data.errors && data.errors.name) {
                        errorEl.textContent = data.errors.name[0];
                        errorEl.style.display = 'block';
                    } else {
                        showAlert('error', data.message || 'Terjadi kesalahan.');
                    }
                }
            } catch (e) {
                showAlert('error', 'Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = editId
                    ? '<i class="fas fa-save"></i> Update'
                    : '<i class="fas fa-save"></i> Simpan';
            }
        }

        // ========== DELETE MODAL ==========
        function openDeleteModal(id, name) {
            deleteId = id;
            document.getElementById('deleteCategoryName').textContent = name;
            document.getElementById('deleteModal').classList.add('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            deleteId = null;
        }

        async function deleteCategory() {
            if (!deleteId) return;

            const btn = document.getElementById('btnDelete');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';

            try {
                const res = await fetch(`/admin/categories/${deleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                });

                const data = await res.json();

                if (data.success) {
                    showAlert('success', data.message);
                    closeDeleteModal();
                    const row = document.getElementById(`row-${deleteId}`);
                    if (row) row.remove();
                } else {
                    showAlert('error', data.message || 'Gagal menghapus kategori.');
                    closeDeleteModal();
                }
            } catch (e) {
                showAlert('error', 'Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-trash"></i> Hapus';
            }
        }

        // Close modals on outside click
        document.getElementById('categoryModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) closeDeleteModal();
        });

        // Enter key to save
        document.getElementById('categoryName').addEventListener('keydown', function(e) {
            if (e.key === 'Enter') saveCategory();
        });
    </script>
</body>
</html>
