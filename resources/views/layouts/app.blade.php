<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0b2545">

    <title>@yield('title', 'Absensi Kampus')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <script>
        // Terapkan tema tersimpan sebelum render untuk mencegah kedipan warna putih
        (function () {
            var savedTheme = 'light';
            try { savedTheme = localStorage.getItem('absensi_theme') || 'light'; } catch (e) {}
            document.documentElement.setAttribute('data-theme', savedTheme);
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <style>
        /* ================================================================
           TOKEN
           Nama variabel lama dipertahankan agar view anak tetap jalan.
           Variabel baru: --primary (isi tombol), --link (teks biru),
           --focus, --field-border, dan --st-* (status absensi).
           ================================================================ */
        :root {
            color-scheme: light;
            --navy: #0b2545;
            --navy-2: #13315c;
            --blue: #2c4fd6;
            --blue-600: #2342b8;
            --blue-soft: rgba(44, 79, 214, 0.10);
            --primary: #2c4fd6;
            --primary-700: #2342b8;
            --link: #2c4fd6;
            --mint: #14c9a7;
            --bg: #f3f5fa;
            --surface: #ffffff;
            --surface-2: #f8f9fd;
            --text: #14213d;
            --muted: #586380;
            --line: #e0e5ef;
            --field-border: #7d8aa5;
            --focus: #2c4fd6;
            --topbar-bg: #ffffff;
            --sidebar-w: 264px;
            --radius-lg: 16px;
            --radius-md: 12px;
            --radius-sm: 8px;
            --shadow-sm: 0 1px 2px rgba(20, 33, 61, 0.05);
            --shadow-md: 0 12px 28px rgba(20, 33, 61, 0.14);

            --st-hadir: #047857;
            --st-izin: #1d4ed8;
            --st-sakit: #fbbf24;
            --st-sakit-fg: #1c1400;
            --st-alpha: #be123c;
            --st-kosong-bg: #eef1f6;
            --st-kosong-fg: #475569;
            --st-kosong-ring: #64748b;
        }

        [data-theme="dark"] {
            color-scheme: dark;
            --bg: #0a0f1d;
            --surface: #121a2e;
            --surface-2: #17213a;
            --text: #eef2f9;
            --muted: #9aa8c2;
            --line: #223050;
            --field-border: #667799;
            --blue: #5b82ff;
            --blue-600: #4a70f0;
            --blue-soft: rgba(91, 130, 255, 0.18);
            --primary: #3b63f0;
            --primary-700: #2c4fd6;
            --link: #8fa8ff;
            --focus: #8fa8ff;
            --topbar-bg: #121a2e;
            --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.30);
            --shadow-md: 0 16px 36px rgba(0, 0, 0, 0.50);
            --st-kosong-bg: #1e293b;
            --st-kosong-fg: #cbd5e1;
        }

        * { -webkit-tap-highlight-color: transparent; }

        body {
            font-family: 'Figtree', sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        body.no-scroll { overflow: hidden; }

        h1, h2, h3, h4, h5, h6, .display-font {
            font-family: 'Bricolage Grotesque', sans-serif;
            letter-spacing: -0.02em;
        }

        ::selection { background: var(--blue-soft); }

        /* Fokus terlihat di kedua tema (rasio 3:1 atau lebih terhadap latar) */
        :focus-visible { outline: 3px solid var(--focus); outline-offset: 2px; }
        .sidebar :focus-visible { outline-color: #fff; }

        /* Kursor: semua kontrol aktif terasa bisa diklik, yang nonaktif tidak */
        a[href], button:not(:disabled), summary, select, label[for],
        [role="button"], [role="tab"], input[type="checkbox"], input[type="radio"],
        input[type="submit"], input[type="button"] { cursor: pointer; }
        :disabled, [aria-disabled="true"] { cursor: not-allowed; }

        .skip-link {
            position: fixed;
            left: 12px;
            top: -64px;
            z-index: 2000;
            background: var(--text);
            color: var(--surface);
            padding: 10px 16px;
            border-radius: var(--radius-sm);
            font-weight: 600;
            text-decoration: none;
        }
        .skip-link:focus { top: 12px; color: var(--surface); }

        /* Batas kolom form harus terlihat jelas (kontras 3:1) */
        .form-control, .form-select, .form-check-input:not(:checked) { border-color: var(--field-border); }

        /* ================================================================
           PENYESUAIAN MODE GELAP (untuk view anak yang memakai warna Bootstrap / inline)
           ================================================================ */
        [data-theme="dark"] .text-dark,
        [data-theme="dark"] .text-body { color: var(--text) !important; }

        [data-theme="dark"] .text-muted,
        [data-theme="dark"] .text-secondary { color: var(--muted) !important; }

        [data-theme="dark"] .bg-light,
        [data-theme="dark"] .bg-white {
            background-color: var(--surface-2) !important;
            color: var(--text) !important;
        }

        [data-theme="dark"] main.page :is(h1, h2, h3, h4, h5, h6, .display-font, .fw-bold, .fw-semibold, strong):not([class*="text-"]),
        [data-theme="dark"] main.page :is(.stat-value, .stat-number, .stat-num, .stat-count, .stat-card .value, .stat-card .number, .kpi, .kpi-value, .metric, .metric-value, .count, .counter, .angka):not([class*="text-"]) {
            color: var(--text);
        }

        [data-theme="dark"] main.page [style*="color: var(--navy"],
        [data-theme="dark"] main.page [style*="color:var(--navy"],
        [data-theme="dark"] main.page [style*="color: #0b2545"],
        [data-theme="dark"] main.page [style*="color:#0b2545"],
        [data-theme="dark"] main.page [style*="color: #13315c"],
        [data-theme="dark"] main.page [style*="color:#13315c"],
        [data-theme="dark"] main.page [style*="color: #14213d"],
        [data-theme="dark"] main.page [style*="color:#14213d"],
        [data-theme="dark"] main.page [style*="color: #000"],
        [data-theme="dark"] main.page [style*="color:#000"] { color: var(--text) !important; }

        [data-theme="dark"] .table {
            color: var(--text);
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(255, 255, 255, 0.04);
            --bs-table-color: var(--text);
            border-color: var(--line);
        }

        [data-theme="dark"] .table-light,
        [data-theme="dark"] .table thead th {
            background-color: #0e1528 !important;
            color: #cbd5e1 !important;
            border-color: var(--line) !important;
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #0e1528;
            color: var(--text);
        }

        [data-theme="dark"] .form-control::placeholder { color: #8493b3; }

        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            background-color: #0e1528;
            color: var(--text);
            border-color: var(--blue);
            box-shadow: 0 0 0 .2rem var(--blue-soft);
        }

        [data-theme="dark"] .dropdown-menu-modern {
            background-color: var(--surface);
            border-color: var(--line);
        }
        [data-theme="dark"] .dropdown-menu-modern .dropdown-item { color: var(--text); }
        [data-theme="dark"] .dropdown-menu-modern .dropdown-item.text-danger { color: #ff8a96 !important; }
        [data-theme="dark"] .dropdown-menu-modern .dropdown-item:hover { background: var(--surface-2); }
        [data-theme="dark"] .avatar-img { border-color: var(--surface); }

        /* SweetAlert2 mode gelap */
        [data-theme="dark"] .swal2-popup {
            background-color: var(--surface) !important;
            color: var(--text) !important;
            border: 1px solid var(--line);
        }
        [data-theme="dark"] .swal2-title,
        [data-theme="dark"] .swal2-html-container { color: var(--text) !important; }

        /* ================================================================
           SIDEBAR
           Datar (tanpa gradien/blur): penanda menu aktif memakai bentuk
           (bilah mint) dan bobot huruf, bukan hanya warna.
           ================================================================ */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar-w);
            background: var(--navy);
            color: #c3cfe6;
            padding: 20px 12px 12px;
            display: flex;
            flex-direction: column;
            z-index: 1045;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 700;
            font-size: 1.2rem;
            padding: 4px 10px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            margin-bottom: 10px;
        }
        .sidebar .brand:hover { color: #fff; }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: var(--mint);
            display: grid;
            place-items: center;
            color: #06302a;
            flex-shrink: 0;
        }

        .sidebar-nav-scroll { flex: 1; overflow-y: auto; padding-right: 2px; }
        .sidebar-nav-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-nav-scroll::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.18); border-radius: 99px; }

        .sidebar .nav-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            color: #c3cfe6;
            padding: 10px 12px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.93rem;
            margin-bottom: 2px;
            transition: background-color .15s ease, color .15s ease;
        }
        .sidebar .nav-link:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .sidebar .nav-link:active { background: rgba(255, 255, 255, 0.14); }

        .sidebar .nav-link.active,
        .sidebar .nav-link[aria-current="page"] {
            background: var(--primary);
            color: #fff;
            font-weight: 700;
        }
        .sidebar .nav-link.active::before,
        .sidebar .nav-link[aria-current="page"]::before {
            content: "";
            position: absolute;
            left: 0;
            top: 10px;
            bottom: 10px;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background: var(--mint);
        }

        .sidebar .nav-label {
            font-size: .78rem;
            font-weight: 600;
            letter-spacing: .01em;
            color: #a0b1d3;
            padding: 16px 12px 6px;
        }

        .ico {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .sidebar-footer {
            margin-top: 12px;
            padding: 10px;
            border-radius: var(--radius-md);
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-profile-link {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 48px;
            text-decoration: none;
            color: #fff;
            padding: 6px;
            border-radius: 10px;
            transition: background-color .15s ease;
        }
        .sidebar-profile-link:hover { background: rgba(255, 255, 255, 0.08); color: #fff; }
        .sidebar-profile-link:active { background: rgba(255, 255, 255, 0.14); }

        .sidebar-role { font-size: .75rem; color: #a0b1d3; }
        .sidebar-role u { color: #fff; }

        .btn-logout {
            width: 100%;
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: transparent;
            color: #ff9aa5;
            border: 1px solid rgba(255, 154, 165, 0.45);
            border-radius: 10px;
            font-weight: 600;
            font-size: .9rem;
            transition: background-color .15s ease, color .15s ease;
        }
        .btn-logout:hover { background: rgba(255, 154, 165, 0.14); color: #ffc2c9; }
        .btn-logout:active { background: rgba(255, 154, 165, 0.24); }

        /* ================================================================
           KONTEN & TOPBAR (solid, tanpa blur)
           ================================================================ */
        .content-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 32px;
            min-height: 64px;
            background: var(--topbar-bg);
            position: sticky;
            top: 0;
            z-index: 1020;
            border-bottom: 1px solid var(--line);
        }

        .topbar-title {
            font-size: 1.15rem;
            font-weight: 700;
            margin: 0;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .clock-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--surface-2);
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 6px 12px;
            white-space: nowrap;
        }
        .clock-date {
            color: var(--muted);
            font-size: .8rem;
            font-weight: 500;
            padding-right: 10px;
            border-right: 1px solid var(--line);
        }
        .clock-time {
            font-family: 'Bricolage Grotesque', sans-serif;
            font-weight: 700;
            font-size: 1.02rem;
            color: var(--text);
            font-variant-numeric: tabular-nums;
        }
        .clock-zone {
            font-size: .72rem;
            font-weight: 700;
            color: var(--link);
            background: var(--blue-soft);
            padding: 2px 7px;
            border-radius: 6px;
        }

        .icon-btn, .notif-bell-btn {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--text);
            text-decoration: none;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }
        .icon-btn:hover, .notif-bell-btn:hover,
        .notif-bell-btn.active {
            background: var(--blue-soft);
            border-color: var(--link);
            color: var(--link);
        }
        .icon-btn:active, .notif-bell-btn:active { background: var(--blue-soft); }

        .user-trigger {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            background: var(--surface);
            border: 1px solid var(--line);
            color: var(--text);
            border-radius: 12px;
            padding: 3px 10px 3px 3px;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .user-trigger:hover,
        .user-trigger[aria-expanded="true"] { background: var(--surface-2); border-color: var(--field-border); }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
            display: grid;
            place-items: center;
            font-weight: 700;
            font-size: 0.95rem;
            flex-shrink: 0;
        }
        .avatar-sm { width: 36px; height: 36px; font-size: .85rem; }

        .avatar-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #fff;
            flex-shrink: 0;
        }
        .avatar-img.avatar-sm { width: 36px; height: 36px; }

        .dropdown-menu-modern {
            min-width: 250px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            padding: 8px;
            box-shadow: var(--shadow-md);
        }
        .dropdown-menu-modern .dropdown-item {
            display: flex;
            align-items: center;
            gap: 8px;
            min-height: 44px;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .dropdown-menu-modern .dropdown-item:hover { background: var(--bg); }
        .dropdown-menu-modern .dropdown-item:focus-visible { outline-offset: -2px; }

        main.page {
            padding: 28px 32px 56px;
            flex: 1;
            width: 100%;
            min-width: 0;
            max-width: 1560px;
        }
        main.page:focus { outline: none; }

        /* ================================================================
           KOMPONEN UMUM
           ================================================================ */
        .panel {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: var(--radius-lg);
        }

        .btn-brand {
            background: var(--primary);
            color: #fff;
            border: 1px solid var(--primary);
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .btn-brand:hover { background: var(--primary-700); border-color: var(--primary-700); color: #fff; }
        .btn-brand:active { background: var(--primary-700); }
        .btn-brand:disabled { opacity: .55; }

        .btn-ghost {
            background: var(--surface);
            color: var(--text);
            border: 1px solid var(--field-border);
            border-radius: 10px;
            padding: 10px 18px;
            font-weight: 600;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .btn-ghost:hover { background: var(--surface-2); border-color: var(--text); color: var(--text); }
        .btn-ghost:active { background: var(--blue-soft); }

        /* ================================================================
           DROPDOWN STATUS ABSENSI
           Pengisi tombol memakai warna yang lolos kontras 4,5:1 dengan
           teks putih; label tetap tertulis sehingga status tidak hanya
           dibedakan oleh warna.
           ================================================================ */
        .sx { position: relative; display: inline-block; min-width: 150px; }

        .sx-btn {
            width: 100%;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 0 12px 0 14px;
            border: 0;
            border-radius: 8px;
            font-size: .85rem;
            font-weight: 700;
            background: var(--st-kosong-bg);
            color: var(--st-kosong-fg);
            box-shadow: inset 0 0 0 1.5px var(--st-kosong-ring);
            transition: background-color .15s ease, box-shadow .15s ease;
        }
        .sx-btn:hover { box-shadow: inset 0 0 0 2px var(--text); }
        .sx-btn:active { filter: brightness(.92); }

        .sx-chev { width: 12px; height: 12px; flex: none; transition: transform .2s ease; }
        .sx.open .sx-chev { transform: rotate(180deg); }

        .sx-btn[data-s="hadir"] { background: var(--st-hadir); color: #fff; box-shadow: none; }
        .sx-btn[data-s="izin"]  { background: var(--st-izin);  color: #fff; box-shadow: none; }
        .sx-btn[data-s="sakit"] { background: var(--st-sakit); color: var(--st-sakit-fg); box-shadow: none; }
        .sx-btn[data-s="alpha"] { background: var(--st-alpha); color: #fff; box-shadow: none; }
        .sx-btn[data-s]:hover { box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .55); }
        .sx-btn[data-s="sakit"]:hover { box-shadow: inset 0 0 0 2px rgba(0, 0, 0, .45); }

        .sx-menu {
            position: fixed;
            z-index: 1055;
            display: none;
            flex-direction: column;
            gap: 2px;
            padding: 6px;
            border-radius: 12px;
            background: #0f172a;
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: var(--shadow-md);
        }
        .sx-menu.show { display: flex; }

        .sx-opt {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            min-height: 38px;
            padding: 8px 12px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #e2e8f0;
            font-size: .85rem;
            font-weight: 600;
            text-align: left;
            transition: background-color .15s ease;
        }
        .sx-opt:hover  { background: rgba(255, 255, 255, .10); }
        .sx-opt:active { background: rgba(255, 255, 255, .18); }
        .sx-opt.active { background: rgba(255, 255, 255, .16); }
        .sx-opt:focus-visible, .sx-btn:focus-visible { outline: 3px solid #fff; outline-offset: -3px; }
        .sx-btn:focus-visible { outline-color: var(--focus); outline-offset: 2px; }

        .sx-opt .dot { width: 9px; height: 9px; border-radius: 50%; flex: none; }
        .sx-opt[data-s="kosong"] .dot { background: #94a3b8; }
        .sx-opt[data-s="hadir"]  .dot { background: #34d399; }
        .sx-opt[data-s="izin"]   .dot { background: #60a5fa; }
        .sx-opt[data-s="sakit"]  .dot { background: #fbbf24; }
        .sx-opt[data-s="alpha"]  .dot { background: #fb7185; }

        .table .form-control-sm { border-radius: 8px; padding-left: 12px; }

        /* ================================================================
           MOBILE
           ================================================================ */
        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(8, 20, 40, 0.6);
            z-index: 1040;
        }
        .sidebar-backdrop.show { display: block; }

        @media (pointer: coarse) {
            .btn-brand, .btn-ghost { min-height: 44px; }
            .sx-btn { height: 44px; }
            .sx-opt { min-height: 44px; }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
                visibility: hidden;
                transition: transform .22s ease, visibility 0s linear .22s;
            }
            .sidebar.open {
                transform: none;
                visibility: visible;
                transition: transform .22s ease, visibility 0s;
                box-shadow: 12px 0 32px rgba(0, 0, 0, 0.35);
            }
            .content-wrap { margin-left: 0; }
            .topbar, main.page { padding-left: 16px; padding-right: 16px; }
            main.page { padding-top: 20px; padding-bottom: 40px; }
        }

        @media (max-width: 575.98px) {
            .topbar { padding-left: 12px; padding-right: 12px; gap: 8px; }
            .topbar-title { font-size: 1.02rem; }
            .clock-pill { padding: 5px 10px; gap: 8px; }
            .clock-time { font-size: .92rem; }
            .clock-zone { display: none; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
    @stack('styles')
</head>

<body>
@php
    $roleKey        = trim(View::yieldContent('role')) ?: (auth()->user()->role ?? 'admin');
    $roleLabel      = ['admin' => 'Administrator', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'][$roleKey] ?? 'Pengguna';
    $authUser       = auth()->user();
    $userName       = $authUser->name ?? $roleLabel;
    $userInitial    = mb_strtoupper(mb_substr($userName, 0, 1));
    $userFoto       = null;
    if (!empty($authUser?->foto)) {
        // Sama dengan halaman beranda: dukung path "uploads/..." dan "storage/...", plus cache-busting
        $fotoUrl  = str_starts_with($authUser->foto, 'uploads/')
            ? asset(ltrim($authUser->foto, '/'))
            : asset('storage/' . ltrim($authUser->foto, '/'));
        $userFoto = $fotoUrl . '?v=' . optional($authUser->updated_at)->timestamp;
    }
    $canEditProfile = true;
    $profilUrl      = Route::has('profile.index') ? route('profile.index') : url('/profil');
    $hasNotifDosen  = $roleKey === 'dosen' && Route::has('dosen.notifikasi.index');
@endphp

    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <!-- Latar gelap saat menu seluler terbuka -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true" onclick="closeSidebar()"></div>

    <aside class="sidebar" id="sidebar" aria-label="Navigasi samping">
        <a class="brand" href="{{ url('/') }}">
            <span class="brand-mark" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20v.01M20 20h.01M17 20v-1"/></svg>
            </span>
            <span>Absensi Kampus</span>
        </a>

        <div class="sidebar-nav-scroll">
            <nav class="nav flex-column" aria-label="Menu utama">
                @includeIf('partials.menu.' . $roleKey)
            </nav>
        </div>

        <div class="sidebar-footer">
            @if($canEditProfile)
                <a href="{{ $profilUrl }}" class="sidebar-profile-link mb-2" title="Buka dan edit profil">
                    @if($userFoto)
                        <img src="{{ $userFoto }}" alt="Foto {{ $userName }}" class="avatar-img avatar-sm" width="36" height="36">
                    @else
                        <div class="avatar avatar-sm" aria-hidden="true">{{ $userInitial }}</div>
                    @endif
                    <div class="overflow-hidden flex-grow-1">
                        <div class="fw-semibold text-white text-truncate small lh-sm">{{ $userName }}</div>
                        <div class="sidebar-role text-truncate">{{ $roleLabel }} &bull; <u>Edit Profil</u></div>
                    </div>
                    <i class="bi bi-chevron-right text-white small" aria-hidden="true"></i>
                </a>
            @else
                <div class="d-flex align-items-center gap-2 p-1 mb-2">
                    <div class="avatar avatar-sm" aria-hidden="true">{{ $userInitial }}</div>
                    <div class="overflow-hidden">
                        <div class="fw-semibold text-white text-truncate small lh-sm">{{ $userName }}</div>
                        <div class="sidebar-role">{{ $roleLabel }}</div>
                    </div>
                </div>
            @endif

            <form action="{{ route('logout') }}" method="POST" class="form-logout">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="content-wrap">
        <header class="topbar">
            <div class="d-flex align-items-center gap-2 gap-md-3" style="min-width:0;">
                <button class="btn-ghost d-lg-none d-inline-flex align-items-center gap-2 px-3" id="btn-menu" type="button"
                        aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" style="min-height:44px;"
                        onclick="toggleSidebar()">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <span class="d-none d-sm-inline">Menu</span>
                </button>
                <h1 class="topbar-title display-font">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
                <!-- Jam & tanggal WIB -->
                <div class="clock-pill" role="timer" aria-label="Waktu Indonesia Barat">
                    <span class="clock-date d-none d-md-inline" id="wib-date">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                    <span class="clock-time" id="wib-time">{{ now('Asia/Jakarta')->format('H:i:s') }}</span>
                    <span class="clock-zone">WIB</span>
                </div>

                <!-- Tema (di HP dipindah ke menu akun supaya bilah atas tidak sesak) -->
                <button type="button" class="icon-btn d-none d-sm-grid" data-theme-toggle onclick="toggleTheme()"
                        title="Ganti ke mode gelap" aria-label="Ganti ke mode gelap">
                    <i class="bi bi-moon-stars-fill" data-theme-icon aria-hidden="true"></i>
                </button>

                @if($hasNotifDosen)
                    <a href="{{ route('dosen.notifikasi.index') }}"
                       class="notif-bell-btn d-none d-sm-grid {{ request()->routeIs('dosen.notifikasi.*') ? 'active' : '' }}"
                       title="Notifikasi perkuliahan" aria-label="Notifikasi perkuliahan"
                       @if(request()->routeIs('dosen.notifikasi.*')) aria-current="page" @endif>
                        <i class="bi bi-bell" aria-hidden="true"></i>
                    </a>
                @endif

                <!-- Menu akun -->
                <div class="dropdown">
                    <button class="user-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $userName }}">
                        @if($userFoto && $canEditProfile)
                            <img src="{{ $userFoto }}" alt="" class="avatar-img" width="38" height="38">
                        @else
                            <div class="avatar" aria-hidden="true">{{ $userInitial }}</div>
                        @endif
                        <div class="d-none d-sm-block text-start lh-sm">
                            <div class="fw-semibold small text-truncate" style="max-width: 140px;">{{ $userName }}</div>
                            <span class="text-muted" style="font-size: 0.75rem;">{{ $roleLabel }}</span>
                        </div>
                        <i class="bi bi-chevron-down text-muted small" aria-hidden="true"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-modern mt-2">
                        <li class="px-3 py-2 bg-light rounded-3 mb-1">
                            <div class="fw-bold small text-truncate">{{ $userName }}</div>
                            <div class="text-muted text-truncate" style="font-size: 0.78rem;">{{ $authUser->email ?? $roleLabel }}</div>
                        </li>
                        @if($canEditProfile)
                            <li>
                                <a href="{{ $profilUrl }}" class="dropdown-item {{ request()->routeIs('profile.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('profile.*')) aria-current="page" @endif>
                                    <i class="bi bi-person-circle" aria-hidden="true"></i>
                                    <span>Profil &amp; Foto Saya</span>
                                </a>
                            </li>
                        @endif
                        @if($hasNotifDosen)
                            <li class="d-sm-none">
                                <a href="{{ route('dosen.notifikasi.index') }}" class="dropdown-item">
                                    <i class="bi bi-bell" aria-hidden="true"></i>
                                    <span>Notifikasi perkuliahan</span>
                                </a>
                            </li>
                        @endif
                        <li class="d-sm-none">
                            <button type="button" class="dropdown-item" data-theme-toggle onclick="toggleTheme()">
                                <i class="bi bi-moon-stars-fill" data-theme-icon aria-hidden="true"></i>
                                <span data-theme-label>Mode gelap</span>
                            </button>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST" class="form-logout">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger fw-semibold">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="page" id="main-content" tabindex="-1">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /* ---------- Sidebar seluler: tombol, Escape, jebakan fokus ---------- */
        (function () {
            var sidebar  = document.getElementById('sidebar');
            var backdrop = document.getElementById('sidebarBackdrop');
            var trigger  = document.getElementById('btn-menu');
            var mobile   = window.matchMedia('(max-width: 991.98px)');

            function isOpen() { return sidebar.classList.contains('open'); }

            function setSidebar(open, returnFocus) {
                sidebar.classList.toggle('open', open);
                backdrop.classList.toggle('show', open);
                document.body.classList.toggle('no-scroll', open);
                if (trigger) {
                    trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                    trigger.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
                }
                if (open) {
                    var first = sidebar.querySelector('a[href], button:not([disabled])');
                    if (first) first.focus();
                } else if (returnFocus && trigger) {
                    trigger.focus();
                }
            }

            window.toggleSidebar = function () { setSidebar(!isOpen(), true); };
            window.closeSidebar  = function () { setSidebar(false, true); };

            document.addEventListener('keydown', function (e) {
                if (!isOpen() || !mobile.matches) return;

                if (e.key === 'Escape') {
                    e.preventDefault();
                    setSidebar(false, true);
                    return;
                }

                if (e.key === 'Tab') {
                    var items = Array.prototype.slice.call(
                        sidebar.querySelectorAll('a[href], button:not([disabled])')
                    ).filter(function (el) { return el.offsetParent !== null; });
                    if (!items.length) return;
                    var firstEl = items[0], lastEl = items[items.length - 1];
                    if (e.shiftKey && document.activeElement === firstEl) { e.preventDefault(); lastEl.focus(); }
                    else if (!e.shiftKey && document.activeElement === lastEl) { e.preventDefault(); firstEl.focus(); }
                }
            });

            // Layar dilebarkan ke desktop saat menu terbuka: tutup tanpa merebut fokus
            var onChange = function () { if (!mobile.matches && isOpen()) setSidebar(false, false); };
            if (mobile.addEventListener) mobile.addEventListener('change', onChange);
            else if (mobile.addListener) mobile.addListener(onChange);

            // Tandai halaman aktif untuk pembaca layar
            document.querySelectorAll('.sidebar .nav-link.active').forEach(function (a) {
                a.setAttribute('aria-current', 'page');
            });
        })();

        /* ---------- Tema terang / gelap ---------- */
        function updateThemeUI(theme) {
            var dark = theme === 'dark';
            var label = dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';

            document.querySelectorAll('[data-theme-icon]').forEach(function (i) {
                i.className = dark ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
            });
            document.querySelectorAll('[data-theme-toggle].icon-btn').forEach(function (b) {
                b.title = label;
                b.setAttribute('aria-label', label);
            });
            document.querySelectorAll('[data-theme-label]').forEach(function (s) {
                s.textContent = dark ? 'Mode terang' : 'Mode gelap';
            });
        }

        function toggleTheme() {
            var current = document.documentElement.getAttribute('data-theme') || 'light';
            var next = current === 'dark' ? 'light' : 'dark';

            document.documentElement.setAttribute('data-theme', next);
            document.documentElement.setAttribute('data-bs-theme', next);
            try { localStorage.setItem('absensi_theme', next); } catch (e) {}
            updateThemeUI(next);
        }

        document.addEventListener('DOMContentLoaded', function () {
            updateThemeUI(document.documentElement.getAttribute('data-theme') || 'light');
        });

        /* ---------- Jam WIB (Asia/Jakarta) ---------- */
        (function () {
            const TZ = 'Asia/Jakarta';
            const serverNow = {{ (int) round(microtime(true) * 1000) }};
            const offset = serverNow - Date.now();

            const timeEl = document.getElementById('wib-time');
            const dateEl = document.getElementById('wib-date');
            if (!timeEl) return;

            const timeFmt = new Intl.DateTimeFormat('en-GB', {
                timeZone: TZ, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
            });
            const dateFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: TZ, weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'
            });

            function tick() {
                const now = new Date(Date.now() + offset);
                timeEl.textContent = timeFmt.format(now);
                if (dateEl) dateEl.textContent = dateFmt.format(now);
                setTimeout(tick, 1000 - (now.getTime() % 1000) + 5);
            }
            tick();
        })();

        /* ---------- Notifikasi SweetAlert2 ---------- */
        // 1. Sukses dari controller
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: @json(session('success')),
                timer: 3000,
                timerProgressBar: true,
                showConfirmButton: false
            });
        @endif

        // 2. Error dari controller
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                confirmButtonColor: '#2c4fd6',
                confirmButtonText: 'Tutup'
            });
        @endif

        // 3. Validasi form. Pesan di-escape dulu agar input pengguna tidak menjadi HTML.
        @if($errors->any())
            Swal.fire({
                icon: 'warning',
                title: 'Periksa inputan',
                html: @json(implode('<br>', array_map('e', $errors->all()))),
                confirmButtonColor: '#2c4fd6',
                confirmButtonText: 'Mengerti'
            });
        @endif

        // 4. Konfirmasi global untuk logout & hapus data (.form-hapus)
        document.addEventListener('submit', function (e) {
            const form = e.target;

            if (form && form.classList.contains('form-logout')) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin keluar?',
                    text: 'Sesi Anda akan diakhiri dari sistem.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#b91c1c',
                    cancelButtonColor: '#586380',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            }

            // Tambahkan class="form-hapus" pada form delete
            if (form && form.classList.contains('form-hapus')) {
                e.preventDefault();
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data yang sudah dihapus tidak dapat dikembalikan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#b91c1c',
                    cancelButtonColor: '#586380',
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) form.submit();
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>