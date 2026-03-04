<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Kanteen — Kantin Digital #1 di Sekolah</title>

    @auth
        <script>
            // Redirect authenticated users to their dashboard
            @if(Auth::user()->role === 'admin')
                window.location.href = "{{ route('admin.dashboard') }}";
            @elseif(Auth::user()->role === 'penjual')
                window.location.href = "{{ route('penjual.dashboard') }}";
            @else
                window.location.href = "{{ route('user.dashboard') }}";
            @endif
        </script>
    @endauth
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
        }

        /* ========== RESET ========== */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--black);
            background: var(--white);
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
            from { opacity: 0; transform: translateY(40px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes floatUp {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }
        @keyframes slideInFromTop {
            from { opacity: 0; transform: translateY(-30px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .anim-fade-up   { animation: fadeInUp 0.8s ease-out both; }
        .anim-fade-right { animation: fadeInRight 0.8s ease-out both; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.25s; }
        .delay-3 { animation-delay: 0.4s; }
        .delay-4 { animation-delay: 0.55s; }
        .delay-5 { animation-delay: 0.7s; }

        /* ========== HEADER / NAVBAR ========== */
        .header {
            position: fixed; top: 0; left: 0; right: 0;
            z-index: 1000;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-100);
            animation: slideInFromTop 0.6s ease-out;
        }
        .nav {
            display: flex; align-items: center; justify-content: space-between;
            height: 72px;
        }
        .logo {
            font-family: 'Poppins', sans-serif;
            font-size: 1.6rem; font-weight: 700;
        }
        .logo .e- { color: var(--black); }
        .logo .kanteen { color: var(--orange); }

        .nav-center {
            display: flex; gap: 2.5rem;
        }
        .nav-center a {
            font-size: 0.95rem; font-weight: 500; color: var(--gray-600);
            transition: color 0.25s;
        }
        .nav-center a:hover { color: var(--orange); }

        .nav-right { display: flex; align-items: center; gap: 0.75rem; }

        .btn-outline {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.6rem 1.6rem;
            border: 1.5px solid var(--gray-200);
            border-radius: 50px;
            font-weight: 600; font-size: 0.9rem;
            color: var(--black);
            background: var(--white);
            cursor: pointer;
            transition: all 0.25s;
        }
        .btn-outline:hover {
            border-color: var(--black);
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .btn-orange {
            display: inline-flex; align-items: center; justify-content: center;
            padding: 0.6rem 1.6rem;
            border: none; border-radius: 50px;
            font-weight: 600; font-size: 0.9rem;
            color: var(--white);
            background: var(--orange);
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 4px 14px rgba(255,107,0,0.25);
        }
        .btn-orange:hover {
            background: var(--orange-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,107,0,0.35);
        }

        /* ========== HERO ========== */
        .hero {
            padding: 130px 0 80px;
            background: var(--white);
            position: relative;
            overflow: hidden;
        }
        /* subtle orange glow */
        .hero::after {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(255,107,0,0.08) 0%, transparent 70%);
            top: -100px; right: -150px;
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-inner {
            display: flex; align-items: center; gap: 60px;
            position: relative; z-index: 1;
        }
        .hero-text { flex: 1; min-width: 0; }
        .hero-visual { flex: 0 0 380px; position: relative; }

        /* Badge */
        .badge {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 8px 18px;
            border: 1px solid var(--gray-200);
            border-radius: 50px;
            font-size: 0.78rem; font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--gray-700);
            background: var(--white);
            margin-bottom: 28px;
        }
        .badge-dot {
            width: 8px; height: 8px;
            background: var(--orange);
            border-radius: 50%;
            display: inline-block;
        }

        /* Heading */
        .hero-heading {
            font-family: 'Poppins', sans-serif;
            font-size: 4rem;
            font-weight: 800;
            line-height: 1.08;
            color: var(--black);
            margin-bottom: 24px;
        }
        .hero-heading .highlight {
            color: var(--orange);
            position: relative;
            display: inline-block;
        }
        .hero-heading .highlight::after {
            content: '';
            position: absolute;
            left: 0; bottom: 2px;
            width: 100%; height: 6px;
            background: var(--orange);
            border-radius: 3px;
            opacity: 0.3;
        }

        .hero-desc {
            font-size: 1.1rem;
            color: var(--gray-500);
            line-height: 1.75;
            max-width: 500px;
            margin-bottom: 32px;
        }

        /* CTA row */
        .cta-row {
            display: flex; align-items: center; gap: 16px;
            margin-bottom: 48px;
            flex-wrap: wrap;
        }
        .btn-cta-primary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 16px 32px;
            border: none; border-radius: 50px;
            font-weight: 700; font-size: 1rem;
            color: var(--white);
            background: var(--orange);
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(255,107,0,0.3);
        }
        .btn-cta-primary:hover {
            background: var(--orange-hover);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255,107,0,0.4);
        }
        .btn-cta-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 16px 32px;
            border: 2px solid var(--gray-200);
            border-radius: 50px;
            font-weight: 700; font-size: 1rem;
            color: var(--black);
            background: var(--white);
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-cta-secondary:hover {
            border-color: var(--black);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.08);
        }

        /* Inline stats */
        .hero-stats {
            display: flex; gap: 40px;
        }
        .hero-stat strong {
            display: block;
            font-family: 'Poppins', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--black);
        }
        .hero-stat span {
            font-size: 0.85rem;
            color: var(--gray-400);
            font-weight: 500;
        }

        /* ========== PHONE MOCKUP ========== */
        .phone {
            width: 320px;
            background: var(--white);
            border-radius: 36px;
            border: 3px solid var(--black);
            padding: 16px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.12);
            position: relative;
            animation: fadeInRight 1s ease-out 0.3s both;
        }
        .phone-notch {
            width: 120px; height: 24px;
            background: var(--black);
            border-radius: 0 0 16px 16px;
            margin: -16px auto 12px;
        }
        .phone-inner { padding: 4px 4px 8px; }

        /* phone header */
        .ph-header { margin-bottom: 16px; display: flex; justify-content: space-between; align-items: flex-start; }
        .ph-greeting { font-size: 0.75rem; color: var(--gray-400); }
        .ph-name { font-size: 1rem; font-weight: 700; color: var(--black); }
        .ph-avatar {
            width: 36px; height: 36px;
            background: var(--orange);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
        }

        /* search */
        .ph-search {
            display: flex; align-items: center; gap: 8px;
            padding: 10px 14px;
            background: var(--gray-50);
            border-radius: 12px;
            margin-bottom: 14px;
        }
        .ph-search svg { color: var(--gray-400); flex-shrink: 0; }
        .ph-search span { font-size: 0.8rem; color: var(--gray-400); }

        /* tabs */
        .ph-tabs {
            display: flex; gap: 8px;
            margin-bottom: 14px;
        }
        .ph-tab {
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            background: var(--white);
        }
        .ph-tab.active {
            background: var(--orange);
            color: var(--white);
            border-color: var(--orange);
        }

        /* food items */
        .ph-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px;
            border: 1px solid var(--gray-100);
            border-radius: 14px;
            margin-bottom: 8px;
            transition: box-shadow 0.2s;
        }
        .ph-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.06); }
        .ph-item-icon {
            width: 40px; height: 40px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .ph-item-info { flex: 1; min-width: 0; }
        .ph-item-name {
            font-size: 0.82rem; font-weight: 600; color: var(--black);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .ph-item-price { font-size: 0.78rem; font-weight: 700; color: var(--orange); }
        .ph-badge-best {
            font-size: 0.65rem; font-weight: 700;
            background: var(--black); color: var(--white);
            padding: 3px 10px; border-radius: 50px;
            white-space: nowrap;
        }

        /* wallet popup */
        .ph-wallet {
            position: absolute;
            right: -30px; bottom: 140px;
            background: var(--white);
            border-radius: 16px;
            padding: 12px 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            text-align: center;
            animation: floatUp 3s ease-in-out infinite;
            border: 1px solid var(--gray-100);
            z-index: 2;
        }
        .ph-wallet-label { font-size: 0.7rem; color: var(--gray-400); font-weight: 500; }
        .ph-wallet-amount { font-size: 1.15rem; font-weight: 800; color: var(--black); }

        /* order button */
        .ph-order-btn {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            width: 100%;
            padding: 14px;
            background: var(--orange);
            color: var(--white);
            border: none; border-radius: 14px;
            font-weight: 700; font-size: 0.9rem;
            margin-top: 10px;
            cursor: pointer;
        }

        /* phone bottom bar */
        .ph-bottom-bar {
            width: 100px; height: 4px;
            background: var(--gray-800);
            border-radius: 4px;
            margin: 10px auto 0;
        }

        /* Notification popup */
        .notification-popup {
            position: absolute;
            top: 60px; left: -60px;
            background: var(--white);
            border-radius: 14px;
            padding: 14px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);
            display: flex; align-items: center; gap: 10px;
            animation: floatUp 3.5s ease-in-out infinite;
            animation-delay: 1s;
            border: 1px solid var(--gray-100);
            z-index: 3;
            white-space: nowrap;
        }
        .notification-popup .notif-icon {
            font-size: 1.2rem;
        }
        .notification-popup .notif-text strong {
            display: block;
            font-size: 0.82rem; font-weight: 700; color: var(--black);
        }
        .notification-popup .notif-text span {
            font-size: 0.72rem; color: var(--gray-400);
        }

        /* ========== FEATURES SECTION ========== */
        .features {
            padding: 100px 0;
            background: var(--gray-50);
        }
        .section-label {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 0.8rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 1px; color: var(--orange);
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2.6rem; font-weight: 800;
            color: var(--black); line-height: 1.15;
            margin-bottom: 16px;
        }
        .section-desc {
            font-size: 1.05rem; color: var(--gray-500);
            max-width: 550px; margin-bottom: 50px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .f-card {
            background: var(--white);
            border-radius: 20px;
            padding: 32px 28px;
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
        }
        .f-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(0,0,0,0.08);
            border-color: var(--orange);
        }
        .f-icon {
            width: 56px; height: 56px;
            background: var(--orange-light);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        .f-card h3 {
            font-size: 1.15rem; font-weight: 700;
            color: var(--black); margin-bottom: 8px;
        }
        .f-card p {
            font-size: 0.92rem; color: var(--gray-500); line-height: 1.65;
        }

        /* ========== HOW IT WORKS ========== */
        .how-it-works {
            padding: 100px 0;
            background: var(--white);
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
            margin-top: 50px;
        }
        .step {
            text-align: center;
            position: relative;
        }
        .step-number {
            width: 60px; height: 60px;
            background: var(--orange);
            color: var(--white);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Poppins', sans-serif;
            font-size: 1.4rem; font-weight: 800;
            margin: 0 auto 20px;
            box-shadow: 0 8px 24px rgba(255,107,0,0.25);
        }
        .step h3 {
            font-size: 1.15rem; font-weight: 700;
            color: var(--black); margin-bottom: 8px;
        }
        .step p {
            font-size: 0.92rem; color: var(--gray-500); line-height: 1.65;
            max-width: 280px; margin: 0 auto;
        }

        /* ========== TESTIMONIALS ========== */
        .testimonials {
            padding: 100px 0;
            background: var(--gray-50);
        }
        .test-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 50px;
        }
        .test-card {
            background: var(--white);
            border-radius: 20px;
            padding: 28px;
            border: 1px solid var(--gray-100);
            transition: all 0.3s;
        }
        .test-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.06);
        }
        .test-stars { color: var(--orange); font-size: 0.9rem; margin-bottom: 14px; letter-spacing: 2px; }
        .test-card p {
            font-size: 0.95rem; color: var(--gray-600); line-height: 1.7;
            margin-bottom: 20px; font-style: italic;
        }
        .test-author {
            display: flex; align-items: center; gap: 12px;
        }
        .test-avatar {
            width: 44px; height: 44px;
            border-radius: 50%;
            background: var(--orange-light);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .test-author-info strong {
            display: block; font-size: 0.9rem; color: var(--black);
        }
        .test-author-info span {
            font-size: 0.78rem; color: var(--gray-400);
        }

        /* ========== CTA SECTION ========== */
        .cta-section {
            padding: 80px 0;
            background: var(--gray-900);
            text-align: center;
            color: var(--white);
        }
        .cta-section h2 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.4rem; font-weight: 800;
            margin-bottom: 16px;
        }
        .cta-section p {
            font-size: 1.05rem; color: var(--gray-400);
            max-width: 500px; margin: 0 auto 32px;
        }
        .cta-section .btn-orange {
            padding: 16px 40px;
            font-size: 1rem;
        }

        /* ========== FOOTER ========== */
        .footer {
            background: var(--gray-900);
            border-top: 1px solid rgba(255,255,255,0.08);
            padding: 24px 0;
            text-align: center;
        }
        .footer p {
            font-size: 0.85rem;
            color: var(--gray-500);
        }

        /* ========== SCROLL ANIMATIONS ========== */
        .reveal {
            opacity: 0; transform: translateY(30px);
            transition: all 0.7s ease-out;
        }
        .reveal.visible {
            opacity: 1; transform: translateY(0);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .hero-inner { flex-direction: column; text-align: center; gap: 40px; }
            .hero-text { order: 1; }
            .hero-visual { order: 2; flex: none; }
            .hero-desc { margin-left: auto; margin-right: auto; }
            .cta-row { justify-content: center; }
            .hero-stats { justify-content: center; }
            .notification-popup { left: -20px; top: 30px; }
            .ph-wallet { right: -10px; }
        }
        @media (max-width: 768px) {
            .nav-center { display: none; }
            .hero-heading { font-size: 2.8rem; }
            .hero-visual { flex: none; }
            .phone { width: 280px; }
            .features-grid,
            .steps-grid,
            .test-grid { grid-template-columns: 1fr; }
            .hero-stats { flex-direction: column; gap: 16px; align-items: center; }
            .section-title { font-size: 2rem; }
        }
        @media (max-width: 480px) {
            .hero-heading { font-size: 2.2rem; }
            .hero { padding: 110px 0 50px; }
            .cta-row { flex-direction: column; align-items: center; }
            .nav-right .btn-outline { display: none; }
        }
    </style>
</head>
<body>

    <!-- ==================== HEADER ==================== -->
    <header class="header">
        <div class="container">
            <nav class="nav">
                <a href="#" class="logo"><span class="e-">e-</span><span class="kanteen">kanteen</span></a>

                <div class="nav-center">
                    <a href="#fitur">Fitur</a>
                    <a href="#menu">Menu</a>
                    <a href="#cara-kerja">Cara Kerja</a>
                    <a href="#testimoni">Testimoni</a>
                </div>

                <div class="nav-right">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn-orange">Dashboard</a>
                    @else
                        <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn-outline">Masuk</a>
                        <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-orange">Daftar Gratis</a>
                    @endauth
                </div>
            </nav>
        </div>
    </header>

    <!-- ==================== HERO ==================== -->
    <section class="hero">
        <div class="container">
            <div class="hero-inner">
                <!-- Left: Text -->
                <div class="hero-text">
                    <div class="badge anim-fade-up delay-1">
                        <span class="badge-dot"></span>
                        KANTIN DIGITAL #1 DI SEKOLAH
                    </div>

                    <h1 class="hero-heading anim-fade-up delay-2">
                        Makan Siang<br>Tanpa <span class="highlight">Ribet.</span>
                    </h1>

                    <p class="hero-desc anim-fade-up delay-3">
                        Pesan makanan dari kantin sekolahmu langsung dari HP — pilih menu, bayar digital, tinggal ambil. Tidak perlu antri, tidak perlu uang tunai.
                    </p>

                    <div class="cta-row anim-fade-up delay-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn-cta-primary">
                                Mulai Sekarang &rarr;
                            </a>
                        @else
                            <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-cta-primary">
                                Mulai Sekarang — Gratis &rarr;
                            </a>
                            <a href="{{ Route::has('login') ? route('login') : '#' }}" class="btn-cta-secondary">
                                Lihat Demo &#9654;
                            </a>
                        @endauth
                    </div>

                    <div class="hero-stats anim-fade-up delay-5">
                        <div class="hero-stat">
                            <strong>10.000+</strong>
                            <span>Pengguna Aktif</span>
                        </div>
                        <div class="hero-stat">
                            <strong>500+</strong>
                            <span>Sekolah</span>
                        </div>
                        <div class="hero-stat">
                            <strong>98%</strong>
                            <span>Kepuasan</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Phone Mockup -->
                <div class="hero-visual">
                    <!-- Notification popup -->
                    <div class="notification-popup">
                        <span class="notif-icon"><i class="fa-solid fa-circle-check" style="color:var(--orange)"></i></span>
                        <div class="notif-text">
                            <strong>Pesanan Dikonfirmasi</strong>
                            <span>Siap diambil pukul 12:15</span>
                        </div>
                    </div>

                    <!-- Wallet popup -->
                    <div class="ph-wallet">
                        <div class="ph-wallet-label">Saldo e-wallet</div>
                        <div class="ph-wallet-amount">Rp 85.000</div>
                    </div>

                    <div class="phone">
                        <div class="phone-notch"></div>
                        <div class="phone-inner">
                            <!-- Header -->
                            <div class="ph-header">
                                <div>
                                    <div class="ph-greeting">Selamat datang,</div>
                                    <div class="ph-name">Ahmad Fauzi <i class="fa-solid fa-hand"></i></div>
                                </div>
                                <div class="ph-avatar"><i class="fa-solid fa-burger"></i></div>
                            </div>

                            <!-- Search -->
                            <div class="ph-search">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                                <span>Cari makanan...</span>
                            </div>

                            <!-- Tabs -->
                            <div class="ph-tabs">
                                <span class="ph-tab active">Semua</span>
                                <span class="ph-tab">Nasi</span>
                                <span class="ph-tab">Mie</span>
                                <span class="ph-tab">Minuman</span>
                            </div>

                            <!-- Food Items -->
                            <div class="ph-item">
                                <div class="ph-item-icon" style="background:#FFF0E6;"><i class="fa-solid fa-bowl-rice" style="color:var(--orange)"></i></div>
                                <div class="ph-item-info">
                                    <div class="ph-item-name">Nasi Goreng Sp...</div>
                                    <div class="ph-item-price">Rp 12.000</div>
                                </div>
                                <span class="ph-badge-best">Terlaris</span>
                            </div>

                            <div class="ph-item">
                                <div class="ph-item-icon" style="background:#FDE8E8;"><i class="fa-solid fa-bowl-food" style="color:#E53E3E"></i></div>
                                <div class="ph-item-info">
                                    <div class="ph-item-name">Mie Ayam Bakso</div>
                                    <div class="ph-item-price">Rp 10.000</div>
                                </div>
                            </div>

                            <div class="ph-item">
                                <div class="ph-item-icon" style="background:#E8F5E8;"><i class="fa-solid fa-mug-hot" style="color:#38A169"></i></div>
                                <div class="ph-item-info">
                                    <div class="ph-item-name">Es Teh Manis</div>
                                    <div class="ph-item-price">Rp 4.000</div>
                                </div>
                            </div>

                            <!-- Order Button -->
                            <button class="ph-order-btn">Pesan Sekarang <i class="fa-solid fa-utensils"></i></button>
                        </div>
                        <div class="ph-bottom-bar"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FEATURES ==================== -->
    <section class="features" id="fitur">
        <div class="container">
            <div class="section-label reveal"><i class="fa-solid fa-rocket"></i> FITUR UNGGULAN</div>
            <h2 class="section-title reveal">Semua yang kamu butuhkan<br>dalam satu aplikasi.</h2>
            <p class="section-desc reveal">Fitur lengkap untuk siswa, pengelola kantin, dan orang tua.</p>

            <div class="features-grid">
                <div class="f-card reveal">
                    <div class="f-icon"><i class="fa-solid fa-mobile-screen-button" style="color:var(--orange)"></i></div>
                    <h3>Pesan dari HP</h3>
                    <p>Pilih menu favorit dan pesan langsung dari smartphone. Tidak perlu antri panjang di kantin.</p>
                </div>
                <div class="f-card reveal">
                    <div class="f-icon"><i class="fa-solid fa-credit-card" style="color:var(--orange)"></i></div>
                    <h3>Bayar Digital</h3>
                    <p>Sistem e-wallet internal yang aman. Top up mudah, transaksi cepat dan tercatat otomatis.</p>
                </div>
                <div class="f-card reveal">
                    <div class="f-icon"><i class="fa-solid fa-bell" style="color:var(--orange)"></i></div>
                    <h3>Notifikasi Real-time</h3>
                    <p>Dapat pemberitahuan saat pesanan siap diambil. Tidak perlu menunggu di depan kantin.</p>
                </div>
                <div class="f-card reveal">
                    <div class="f-icon"><i class="fa-solid fa-chart-column" style="color:var(--orange)"></i></div>
                    <h3>Dashboard Penjual</h3>
                    <p>Kelola menu, pantau pesanan, dan lihat laporan penjualan harian secara real-time.</p>
                </div>
                <div class="f-card reveal">
                    <div class="f-icon"><i class="fa-solid fa-people-roof" style="color:var(--orange)"></i></div>
                    <h3>Kontrol Orang Tua</h3>
                    <p>Orang tua bisa memantau pengeluaran dan mengatur limit saldo anak dengan mudah.</p>
                </div>
                <div class="f-card reveal">
                    <div class="f-icon"><i class="fa-solid fa-shield-halved" style="color:var(--orange)"></i></div>
                    <h3>Aman & Terpercaya</h3>
                    <p>Data terenkripsi dan transaksi tercatat. Transparansi penuh untuk semua pihak.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== HOW IT WORKS ==================== -->
    <section class="how-it-works" id="cara-kerja">
        <div class="container">
            <div style="text-align:center;">
                <div class="section-label reveal"><i class="fa-solid fa-clipboard-list"></i> CARA KERJA</div>
                <h2 class="section-title reveal">Tiga langkah mudah<br>untuk mulai.</h2>
                <p class="section-desc reveal" style="margin-left:auto;margin-right:auto;">Tidak perlu setup rumit. Daftar, isi saldo, dan mulai pesan makanan.</p>
            </div>

            <div class="steps-grid">
                <div class="step reveal">
                    <div class="step-number">1</div>
                    <h3>Daftar Akun</h3>
                    <p>Buat akun gratis dengan email sekolah atau nomor HP. Proses cepat kurang dari 1 menit.</p>
                </div>
                <div class="step reveal">
                    <div class="step-number">2</div>
                    <h3>Isi Saldo</h3>
                    <p>Top up saldo e-wallet melalui transfer bank, QRIS, atau minimarket terdekat.</p>
                </div>
                <div class="step reveal">
                    <div class="step-number">3</div>
                    <h3>Pesan & Ambil</h3>
                    <p>Pilih menu, bayar digital, dan ambil pesanan saat notifikasi sudah siap. Mudah!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TESTIMONIALS ==================== -->
    <section class="testimonials" id="testimoni">
        <div class="container">
            <div style="text-align:center;">
                <div class="section-label reveal"><i class="fa-solid fa-comments"></i> TESTIMONI</div>
                <h2 class="section-title reveal">Dipercaya ribuan pengguna<br>di seluruh Indonesia.</h2>
            </div>

            <div class="test-grid">
                <div class="test-card reveal">
                    <div class="test-stars">★★★★★</div>
                    <p>"E-Kanteen sangat membantu mengelola kantin sekolah kami. Sistem pembayaran mudah dan laporan sangat detail."</p>
                    <div class="test-author">
                        <div class="test-avatar"><i class="fa-solid fa-chalkboard-user" style="color:var(--orange)"></i></div>
                        <div class="test-author-info">
                            <strong>Ibu Sari</strong>
                            <span>Pengelola Kantin SMA Negeri 1</span>
                        </div>
                    </div>
                </div>
                <div class="test-card reveal">
                    <div class="test-stars">★★★★★</div>
                    <p>"Tidak perlu bawa uang cash lagi! Pembayaran cepat dan antrian jadi lebih pendek. Sangat praktis!"</p>
                    <div class="test-author">
                        <div class="test-avatar"><i class="fa-solid fa-user-graduate" style="color:var(--orange)"></i></div>
                        <div class="test-author-info">
                            <strong>Ahmad Rizki</strong>
                            <span>Siswa Kelas 11</span>
                        </div>
                    </div>
                </div>
                <div class="test-card reveal">
                    <div class="test-stars">★★★★★</div>
                    <p>"Sebagai orang tua, saya bisa pantau pengeluaran anak di kantin. Sangat transparan dan terpercaya."</p>
                    <div class="test-author">
                        <div class="test-avatar"><i class="fa-solid fa-user-tie" style="color:var(--orange)"></i></div>
                        <div class="test-author-info">
                            <strong>Bapak Joko</strong>
                            <span>Orang Tua Siswa</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CTA BOTTOM ==================== -->
    <section class="cta-section">
        <div class="container">
            <h2 class="reveal">Siap digitalkan kantin<br>sekolahmu?</h2>
            <p class="reveal">Bergabung dengan 500+ sekolah yang sudah menggunakan E-Kanteen. Gratis untuk memulai.</p>
            <a href="{{ Route::has('register') ? route('register') : '#' }}" class="btn-orange reveal">Daftar Gratis Sekarang &rarr;</a>
        </div>
    </section>

    <!-- ==================== FOOTER ==================== -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 E-Kanteen. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- ==================== SCRIPTS ==================== -->
    <script>
        // Scroll reveal
        const revealEls = document.querySelectorAll('.reveal');
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        revealEls.forEach(el => revealObserver.observe(el));

        // Header shadow on scroll
        window.addEventListener('scroll', () => {
            const h = document.querySelector('.header');
            h.style.boxShadow = window.scrollY > 10
                ? '0 4px 20px rgba(0,0,0,0.08)'
                : 'none';
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                e.preventDefault();
                const target = document.querySelector(a.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    </script>
</body>
</html>
