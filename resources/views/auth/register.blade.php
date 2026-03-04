<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — E-Kanteen</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.6;
        }
        a { text-decoration: none; color: inherit; }

        /* ========== ANIMATIONS ========== */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* ========== LAYOUT ========== */
        .auth-wrapper {
            display: flex;
            width: 100%;
            max-width: 1000px;
            min-height: 660px;
            background: var(--white);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.08), 0 4px 20px rgba(0,0,0,0.04);
            margin: 24px;
            animation: fadeInUp 0.7s ease-out;
        }

        /* Left Panel — Branding */
        .auth-brand {
            flex: 0 0 420px;
            background: linear-gradient(145deg, var(--orange) 0%, #FF8C3A 50%, #FF6B00 100%);
            color: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 48px;
            position: relative;
            overflow: hidden;
        }
        .auth-brand::before {
            content: '';
            position: absolute;
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            top: -150px; right: -150px;
            border-radius: 50%;
        }
        .auth-brand::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            bottom: -100px; left: -80px;
            border-radius: 50%;
        }
        .brand-content {
            position: relative;
            z-index: 1;
            animation: slideInLeft 0.8s ease-out 0.2s both;
        }
        .brand-logo {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 16px;
        }
        .brand-logo .e- { color: var(--white); }
        .brand-logo .kanteen { color: rgba(255,255,255,0.85); }
        .brand-tagline {
            font-family: 'Poppins', sans-serif;
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 16px;
        }
        .brand-desc {
            font-size: 0.95rem;
            line-height: 1.7;
            opacity: 0.85;
            max-width: 320px;
        }
        .brand-features {
            margin-top: 36px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .brand-feature {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.88rem;
            font-weight: 500;
        }
        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        /* Right Panel — Form */
        .auth-form-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 48px 48px;
        }
        .form-header {
            margin-bottom: 32px;
        }
        .form-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 8px;
        }
        .form-header p {
            font-size: 0.95rem;
            color: var(--gray-500);
        }

        /* Alert */
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 0.88rem;
            font-weight: 500;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-error {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }
        .input-wrapper {
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1.1rem;
            pointer-events: none;
        }
        .form-input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            background: var(--gray-50);
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-size: 0.95rem;
            font-family: inherit;
            color: var(--gray-900);
            transition: all 0.25s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--orange);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(255,107,0,0.1);
        }
        .form-input::placeholder {
            color: var(--gray-400);
        }
        .form-input.is-invalid {
            border-color: #DC2626;
        }
        select.form-input {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%239CA3AF' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 16px center;
            background-repeat: no-repeat;
            background-size: 16px;
        }
        .input-error {
            font-size: 0.8rem;
            color: #DC2626;
            margin-top: 6px;
        }

        .form-row {
            display: flex;
            gap: 16px;
        }
        .form-row .form-group {
            flex: 1;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 12px;
            background: var(--orange);
            color: var(--white);
            font-size: 1rem;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(255,107,0,0.25);
            margin-top: 6px;
        }
        .btn-submit:hover {
            background: var(--orange-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,107,0,0.35);
        }
        .btn-submit:active {
            transform: translateY(0);
        }

        .form-footer {
            text-align: center;
            margin-top: 28px;
            font-size: 0.9rem;
            color: var(--gray-500);
        }
        .form-footer a {
            color: var(--orange);
            font-weight: 600;
            transition: color 0.25s;
        }
        .form-footer a:hover {
            color: var(--orange-hover);
        }

        .back-home {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            position: absolute;
            top: 28px;
            left: 28px;
            font-size: 0.88rem;
            font-weight: 500;
            color: var(--gray-500);
            transition: color 0.25s;
            z-index: 10;
        }
        .back-home:hover { color: var(--orange); }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 860px) {
            .auth-brand { display: none; }
            .auth-wrapper {
                max-width: 480px;
                border-radius: 20px;
            }
            .auth-form-panel { padding: 48px 32px; }
        }
        @media (max-width: 500px) {
            body { align-items: flex-start; }
            .auth-wrapper {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
                box-shadow: none;
            }
            .auth-form-panel { padding: 40px 24px; }
            .form-row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body>

    <a href="{{ url('/') }}" class="back-home">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali
    </a>

    <div class="auth-wrapper">
        {{-- Left Branding --}}
        <div class="auth-brand">
            <div class="brand-content">
                <div class="brand-logo">
                    <span class="e-">E-</span><span class="kanteen">Kanteen</span>
                </div>
                <h2 class="brand-tagline">Daftar Sebagai<br>Pembeli! <i class="fa-solid fa-shopping-cart"></i></h2>
                <p class="brand-desc">
                    Daftar sebagai pembeli dan mulai pesan makanan favoritmu di kantin sekolah dengan mudah dan cepat.
                </p>
                <div class="brand-features">
                    <div class="brand-feature">
                        <div class="feature-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                        <span>Pesan dari mana saja</span>
                    </div>
                    <div class="brand-feature">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <span>Akun aman & terverifikasi</span>
                    </div>
                    <div class="brand-feature">
                        <div class="feature-icon"><i class="fa-solid fa-gift"></i></div>
                        <span>Gratis tanpa biaya tambahan</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Form --}}
        <div class="auth-form-panel">
            <div class="form-header">
                <h1>Daftar Pembeli</h1>
                <p>Buat akun pembeli E-Kanteen</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-xmark"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama Lengkap</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input id="name" name="name" type="text" class="form-input @error('name') is-invalid @enderror" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autofocus>
                    </div>
                    @error('name')
                        <p class="input-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input id="email" name="email" type="email" class="form-input @error('email') is-invalid @enderror" placeholder="nama@email.com" value="{{ old('email') }}" required>
                    </div>
                    @error('email')
                        <p class="input-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="kelas">Kelas</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </span>
                            <select id="kelas" name="kelas" class="form-input @error('kelas') is-invalid @enderror" required>
                                <option value="">Pilih Kelas</option>
                                <option value="10" {{ old('kelas') == '10' ? 'selected' : '' }}>10</option>
                                <option value="11" {{ old('kelas') == '11' ? 'selected' : '' }}>11</option>
                                <option value="12" {{ old('kelas') == '12' ? 'selected' : '' }}>12</option>
                            </select>
                        </div>
                        @error('kelas')
                            <p class="input-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nomer_hp">Nomor HP</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input id="nomer_hp" name="nomer_hp" type="tel" class="form-input @error('nomer_hp') is-invalid @enderror" placeholder="08xxxxxxxxxx" value="{{ old('nomer_hp') }}">
                        </div>
                        @error('nomer_hp')
                            <p class="input-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="jurusan">Jurusan</label>
                    <div class="input-wrapper">
                        <span class="input-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </span>
                        <select id="jurusan" name="jurusan" class="form-input @error('jurusan') is-invalid @enderror" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="Rekayasa Perangkat Lunak" {{ old('jurusan') == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                            <option value="Manjemen Perkantoran" {{ old('jurusan') == 'Manjemen Perkantoran' ? 'selected' : '' }}>Manjemen Perkantoran</option>
                            <option value="Desain Komunikasi Visual 1" {{ old('jurusan') == 'Desain Komunikasi Visual 1' ? 'selected' : '' }}>Desain Komunikasi Visual 1</option>
                            <option value="Desain Komunikasi Visual 2" {{ old('jurusan') == 'Desain Komunikasi Visual 2' ? 'selected' : '' }}>Desain Komunikasi Visual 2</option>
                            <option value="Bisnis Retail" {{ old('jurusan') == 'Bisnis Retail' ? 'selected' : '' }}>Bisnis Retail</option>
                            <option value="Akutansi" {{ old('jurusan') == 'Akutansi' ? 'selected' : '' }}>Akutansi</option>
                        </select>
                    </div>
                    @error('jurusan')
                        <p class="input-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input id="password" name="password" type="password" class="form-input @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required>
                        </div>
                        @error('password')
                            <p class="input-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <span class="input-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </span>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-input" placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit">Daftar Sekarang</button>
            </form>

            <div class="form-footer">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a><br>
                <a href="{{ route('register.admin') }}">Daftar sebagai Penjual/Admin</a>
            </div>
        </div>
    </div>

</body>
</html>
