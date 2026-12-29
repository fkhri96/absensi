<!DOCTYPE html>
<html lang="id" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#3E54A0">
    <title>@yield('title', 'Dashboard') | Absensi Kampus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.tokens')
    @include('partials.komponen')
    <script>
        // Ukuran navbar diterapkan sebelum render supaya halaman tidak bergeser. Layar tanggung mulai dari yang kecil.
        (function () {
            var ukuran = null;
            try { ukuran = localStorage.getItem('absensi_navbar'); } catch (e) {}
            document.documentElement.setAttribute('data-navbar', ukuran || (window.innerWidth < 1200 ? 'kecil' : 'besar'));
        })();
    </script>

    <style>
        /* ================================================================
           SIDEBAR DUA WARNA
           Tiap menu satu tautan yang melintasi rel ikon dan panel label,
           jadi ikon dan teks selalu sejajar saat daftar digulir.
           ================================================================ */
        body.no-scroll { overflow: hidden; }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            width: var(--sidebar-w);
            background: var(--brand-panel);
            border-radius: 0 var(--radius-shell) var(--radius-shell) 0;
            color: #fff;
        }
        .sidebar-rail {
            position: absolute;
            inset: 0 auto 0 0;
            width: var(--rail-w);
            background: var(--brand-rail);
            border-radius: 0 var(--radius-shell) var(--radius-shell) 0;
        }
        .sidebar :focus-visible { outline-color: #fff; outline-offset: -4px; }

        .sidebar-brand {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 11px;
            flex: none;
            height: 88px;
            margin-left: var(--rail-w);
            padding: 0 16px 0 24px;
            color: #fff;
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: -.01em;
            line-height: 1.2;
            text-decoration: none;
        }
        .sidebar-brand:hover { color: #fff; }
        .sidebar-brand svg { flex: none; }
        .sidebar-close { display: none; }

        /* Ruang 20px di atas dan bawah supaya lekukan menu aktif tidak terpotong */
        .sidebar-nav {
            position: relative;
            flex: 1;
            min-height: 0;
            margin: -20px -1px 0 0;   /* 1px melewati tepi agar menu aktif menyatu dengan kanvas */
            padding: 20px 0;
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: none;
        }
        .sidebar-nav::-webkit-scrollbar { display: none; }

        .sidebar-link {
            position: relative;
            display: grid;
            grid-template-columns: var(--rail-w) minmax(0, 1fr);
            align-items: center;
            height: 48px;
            color: #fff;
            font-size: .9rem;
            font-weight: 500;
            line-height: 1.3;
            text-decoration: none;
        }
        .sidebar-link:hover { color: #fff; }
        .sidebar-link-ico { display: grid; place-items: center; height: 48px; font-size: 20px; line-height: 1; opacity: .92; }
        .sidebar-link-label {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            height: 48px;
            margin-left: 10px;
            padding: 0 16px 0 20px;
            border-radius: var(--radius-pill) 0 0 var(--radius-pill);
            transition: background-color .15s ease;
        }
        .sidebar-link:hover .sidebar-link-label { background: rgba(255, 255, 255, .10); }
        .sidebar-count {
            min-width: 22px;
            padding: 2px 7px;
            border-radius: var(--radius-pill);
            background: #fff;
            color: var(--p-indigo-800);
            font-size: .74rem;
            font-weight: 700;
            line-height: 1.5;
            text-align: center;
            font-variant-numeric: tabular-nums;
        }

        .sidebar-link.is-active { z-index: 1; font-weight: 700; }
        .sidebar-link.is-active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 13px;
            width: 4px;
            height: 22px;
            border-radius: 0 4px 4px 0;
            background: #fff;
        }
        .sidebar-link.is-active .sidebar-link-ico { opacity: 1; }
        .sidebar-link.is-active .sidebar-link-label,
        .sidebar-link.is-active:hover .sidebar-link-label { background: var(--bg); color: var(--p-indigo-800); }
        [data-theme="dark"] .sidebar-link.is-active .sidebar-link-label { color: var(--text); }
        .sidebar-link.is-active .sidebar-count { background: var(--primary); color: #fff; }
        .sidebar-link.is-active .sidebar-link-label::before,
        .sidebar-link.is-active .sidebar-link-label::after {
            content: "";
            position: absolute;
            right: 0;
            width: 20px;
            height: 20px;
            pointer-events: none;
        }
        /* Lekukan 20px. Dibuat dari potongan lingkaran, box-shadow meninggalkan garis tipis saat halaman di-zoom */
        .sidebar-link.is-active .sidebar-link-label::before {
            top: -20px;
            background: radial-gradient(circle at 0 0, transparent 19.5px, var(--bg) 20px);
        }
        .sidebar-link.is-active .sidebar-link-label::after {
            bottom: -20px;
            background: radial-gradient(circle at 0 100%, transparent 19.5px, var(--bg) 20px);
        }

        .sidebar-foot { position: relative; flex: none; margin: 0; padding: 10px 14px 18px calc(var(--rail-w) + 10px); }
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            min-height: 48px;
            padding: 0 16px 0 20px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: #fff;
            font-family: inherit;
            font-size: .9rem;
            font-weight: 500;
            transition: background-color .15s ease;
        }
        .btn-logout:hover { background: rgba(255, 255, 255, .10); }
        .btn-logout .bi { font-size: 18px; line-height: 1; }

        /* Navbar kecil: panel label masuk ke balik rel, ikon dan lekukan menu aktif tetap terlihat */
        @media (min-width: 992px) {
            .sidebar, .content-wrap, .sidebar-brand { transition: width .18s ease, margin-left .18s ease, padding .18s ease; }
            .sidebar-link-label > .text-truncate, .sidebar-brand span, .btn-logout span { transition: opacity .12s ease; }

            [data-navbar="kecil"] { --sidebar-w: var(--rail-w); }
            [data-navbar="kecil"] .sidebar-brand { gap: 0; margin-left: 0; padding: 0 0 0 25px; }
            [data-navbar="kecil"] .sidebar-brand span,
            [data-navbar="kecil"] .btn-logout span { width: 0; opacity: 0; overflow: hidden; white-space: nowrap; }
            [data-navbar="kecil"] .sidebar-link-ico { position: relative; z-index: 1; }
            [data-navbar="kecil"] .sidebar-link-label { position: absolute; inset: 0 0 0 10px; margin: 0; padding: 0; }
            [data-navbar="kecil"] .sidebar-link-label > .text-truncate { opacity: 0; }
            [data-navbar="kecil"] .sidebar-link.is-active::before { display: none; }
            [data-navbar="kecil"] .sidebar-link.is-active .sidebar-link-ico { color: var(--p-indigo-800); }
            [data-theme="dark"][data-navbar="kecil"] .sidebar-link.is-active .sidebar-link-ico { color: var(--text); }
            [data-navbar="kecil"] .sidebar-count { position: absolute; top: 4px; right: 8px; z-index: 2; min-width: 18px; padding: 0 5px; font-size: .68rem; line-height: 18px; }
            [data-navbar="kecil"] .sidebar-foot { padding: 10px 12px 18px; }
            [data-navbar="kecil"] .btn-logout { justify-content: center; gap: 0; padding: 0; }
        }
        .tooltip { --bs-tooltip-bg: var(--text); --bs-tooltip-color: var(--surface); --bs-tooltip-opacity: 1; --bs-tooltip-padding-x: 12px; --bs-tooltip-padding-y: 7px; --bs-tooltip-border-radius: 8px; font-family: var(--font); font-size: .8rem; font-weight: 600; }

        .sidebar-backdrop { display: none; position: fixed; inset: 0; z-index: 1040; background: rgba(15, 19, 34, .55); }
        .sidebar-backdrop.show { display: block; }

        /* ================================================================
           BILAH ATAS
           ================================================================ */
        .content-wrap { min-height: 100vh; margin-left: var(--sidebar-w); }
        .topbar { padding: 0 32px; }
        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 64px;
            padding: 11px 0;
            border-bottom: 1px solid var(--line);
        }
        .topbar-kiri { display: flex; align-items: center; gap: 10px; flex: 1; min-width: 0; }
        .topbar-kanan { display: flex; align-items: center; gap: 8px; flex: none; }

        .topbar-search { position: relative; width: min(320px, 100%); min-width: 0; }
        .topbar-search input {
            width: 100%;
            height: 42px;
            padding: 0 42px 0 18px;
            border: 1px solid var(--card-border);
            border-radius: var(--radius-pill);
            background: var(--surface);
            color: var(--text);
            font-family: inherit;
            font-size: .88rem;
            text-overflow: ellipsis;
        }
        .topbar-search input::placeholder { color: var(--muted); opacity: 1; }
        .topbar-search input:focus { border-color: var(--focus); outline: 3px solid var(--focus); outline-offset: 0; }
        .topbar-search > .bi { position: absolute; right: 16px; top: 13px; font-size: 16px; line-height: 1; color: var(--text); pointer-events: none; }
        .search-hasil {
            position: absolute;
            top: calc(100% + 8px);
            left: 0;
            z-index: 1035;
            width: max(100%, 280px);
            max-width: calc(100vw - 32px);
            max-height: 60vh;
            overflow-y: auto;
            margin: 0;
            padding: 8px;
            border: 1px solid var(--line);
            border-radius: var(--radius-md);
            background: var(--surface);
            box-shadow: var(--shadow-pop);
            list-style: none;
        }
        .search-hasil[hidden] { display: none; }
        .search-hasil li {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 44px;
            padding: 8px 12px;
            border-radius: 10px;
            color: var(--text);
            font-size: .88rem;
            cursor: pointer;
            overflow-wrap: anywhere;
        }
        .search-hasil li .bi { color: var(--muted); }
        .search-hasil li[aria-selected="true"], .search-hasil li[role="option"]:hover { background: var(--hover-ink); }
        .search-hasil li.kosong { color: var(--muted); cursor: default; }

        .clock { padding-right: 6px; color: var(--muted); font-size: .82rem; font-weight: 500; white-space: nowrap; font-variant-numeric: tabular-nums; }
        .clock b { color: var(--text); font-weight: 600; }

        .user-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 44px;
            padding: 4px 10px 4px 4px;
            border: 0;
            border-radius: var(--radius-pill);
            background: transparent;
            color: var(--text);
            font-family: inherit;
            font-size: .88rem;
            font-weight: 500;
            transition: background-color .15s ease;
        }
        .user-trigger:hover, .user-trigger[aria-expanded="true"] { background: var(--hover-ink); }
        .user-trigger .bi { font-size: .75rem; }
        .user-trigger-nama { max-width: 170px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .menu-akun { padding: 8px 12px 10px; }
        .menu-akun strong { display: block; color: var(--text); font-size: .9rem; font-weight: 600; overflow-wrap: anywhere; }
        .menu-akun span { display: block; color: var(--muted); font-size: .8rem; overflow-wrap: anywhere; }

        /* ================================================================
           ISI HALAMAN
           ================================================================ */
        main.page { padding: 26px 32px 48px; }
        main.page:focus { outline: none; }
        .page-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 24px; margin-bottom: 22px; }
        .page-head h1 { margin: 0; font-size: 1.5rem; line-height: 1.25; letter-spacing: -.02em; }
        .page-head p { max-width: 68ch; margin: 4px 0 0; color: var(--text-secondary); font-size: .92rem; }
        .page-aksi { display: flex; flex-wrap: wrap; gap: 10px; }

        @media (max-width: 1199.98px) {
            .topbar, main.page { padding-left: 20px; padding-right: 20px; }
            .clock-date { display: none; }
        }

        @media (max-width: 991.98px) {
            .content-wrap { margin-left: 0; }
            .sidebar {
                width: min(var(--sidebar-w), 86vw);
                transform: translateX(-100%);
                visibility: hidden;
                transition: transform .15s ease, visibility 0s linear .15s;
            }
            .sidebar.open { transform: none; visibility: visible; transition: transform .15s ease, visibility 0s; }
            .sidebar-brand { padding-right: 60px; font-size: 1.15rem; }
            .sidebar-close {
                position: absolute;
                top: 22px;
                right: 10px;
                z-index: 2;
                display: grid;
                place-items: center;
                width: 44px;
                height: 44px;
                border: 0;
                border-radius: 50%;
                background: transparent;
                color: #fff;
                font-size: 1.1rem;
            }
            .sidebar-close:hover { background: rgba(255, 255, 255, .10); }
            .sidebar-link-label { margin-right: 12px; border-radius: var(--radius-pill); }
            .sidebar-link.is-active .sidebar-link-label::before,
            .sidebar-link.is-active .sidebar-link-label::after { display: none; }
            .topbar-search input { height: 44px; }
            .topbar-search > .bi { top: 14px; }
        }

        /* ---------- Navigasi bawah (ponsel dan tablet) ---------- */
        .nav-bawah { display: none; }
        @media (max-width: 991.98px) {
            :root { --nav-bawah: calc(68px + env(safe-area-inset-bottom, 0px)); }
            html { scroll-padding-bottom: calc(var(--nav-bawah) + 12px); }
            main.page { padding-bottom: calc(var(--nav-bawah) + 28px); }
            .nav-bawah { position: fixed; inset: auto 0 0; z-index: 1030; display: block; padding-bottom: env(safe-area-inset-bottom, 0px); border-top: 1px solid var(--line); border-radius: 22px 22px 0 0; background: var(--surface); }
            .nav-bawah-isi { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); max-width: 560px; height: 67px; margin: 0 auto; padding: 0 6px; }
            .nav-bawah-item { display: grid; align-content: center; justify-items: center; gap: 3px; min-width: 0; padding: 0; border: 0; border-radius: 14px; background: none; color: var(--muted); font-family: inherit; font-size: .72rem; font-weight: 600; line-height: 1.2; text-decoration: none; }
            .nav-bawah-ikon { position: relative; display: grid; place-items: center; width: 52px; height: 30px; border-radius: 999px; font-size: 21px; line-height: 1; transition: background-color .15s ease; }
            .nav-bawah-item:hover { color: var(--text); }
            .nav-bawah-item:active .nav-bawah-ikon { background: var(--hover-ink); }
            .nav-bawah-item.is-aktif { color: var(--link); }
            .nav-bawah-item.is-aktif:not(.is-qr) .nav-bawah-ikon { background: var(--surface-pill); color: var(--on-pill); }
            .nav-bawah-ikon b { position: absolute; top: -3px; right: 5px; min-width: 18px; padding: 0 5px; border-radius: 999px; background: var(--st-alpha); color: var(--surface); font-size: .68rem; font-weight: 700; line-height: 18px; text-align: center; font-variant-numeric: tabular-nums; }
            /* Oranye hanya untuk QR, sama dengan tombol scan di ponsel 3D */
            .nav-bawah-item.is-qr { color: var(--text); }
            .nav-bawah-item.is-qr .nav-bawah-ikon { width: 56px; height: 56px; margin-top: -30px; border: 4px solid var(--bg); box-sizing: content-box; background: #E4570F; color: #fff; font-size: 24px; }
            .nav-bawah-item.is-qr:hover .nav-bawah-ikon, .nav-bawah-item.is-qr:active .nav-bawah-ikon { background: #C74A0B; }
            /* Sembunyikan saat mengetik supaya tidak menutupi isian di atas papan tik */
            @supports selector(:has(a)) {
                body:has(:is(input:not([type="checkbox"], [type="radio"], [type="file"], [type="button"], [type="submit"]), textarea):focus) .nav-bawah { display: none; }
            }
        }

        @media (max-width: 767.98px) {
            .topbar, main.page { padding-left: 16px; padding-right: 16px; }
            main.page { padding-top: 18px; }
            .page-head { margin-bottom: 18px; }
            .page-head h1 { font-size: 1.35rem; }
            .topbar-inner { gap: 8px; }
            .topbar-kanan { gap: 2px; }
            .user-trigger { padding: 4px; }
        }

        @media print {
            .sidebar, .sidebar-backdrop, .topbar, .nav-bawah, .page-aksi, .toolbar, .skip-link, .no-print { display: none !important; }
            .content-wrap { margin: 0; }
            main.page { padding: 0; }
            body { background: #fff; }
        }
    </style>
    @stack('styles')
</head>

<body>
@php
    $roleKey   = trim(View::yieldContent('role')) ?: (auth()->user()->role ?? 'admin');
    $roleLabel = ['admin' => 'Administrator', 'dosen' => 'Dosen', 'mahasiswa' => 'Mahasiswa'][$roleKey] ?? 'Pengguna';
    $authUser  = auth()->user();
    $userName  = $authUser->name ?? $roleLabel;
    $notifUrl  = in_array($roleKey, ['dosen', 'mahasiswa'], true) ? route($roleKey . '.notifikasi.index') : null;

    // Pengajuan izin yang menunggu dosen ini, untuk lencana di sidebar dan navigasi bawah
    $idDosenIzin = $roleKey === 'dosen' ? \App\Models\Dosen::where('user_id', auth()->id())->value('id') : null;
    $jumlahIzin  = $idDosenIzin ? \App\Models\Perizinan::where('dosen_id', $idDosenIzin)->where('status', 'pending')->count() : 0;

    // Pencarian data yang memang didukung controller, selain pencarian menu
    $cariData = match ($roleKey) {
        'admin' => [
            ['label' => 'Cari mahasiswa', 'url' => route('admin.mahasiswa.index'), 'param' => 'search'],
            ['label' => 'Cari dosen', 'url' => route('admin.dosen.index'), 'param' => 'search'],
        ],
        'dosen' => [
            ['label' => 'Cari mata kuliah', 'url' => route('dosen.matakuliah.index'), 'param' => 'q'],
        ],
        default => [],
    };
@endphp

    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true" onclick="closeSidebar()"></div>

    <aside class="sidebar" id="sidebar" aria-label="Navigasi samping">
        <span class="sidebar-rail" aria-hidden="true"></span>

        <a class="sidebar-brand" href="{{ url('/') }}">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20v.01M20 20h.01M17 20v-1"/></svg>
            <span>Absensi</span>
        </a>
        <button type="button" class="sidebar-close" onclick="closeSidebar()" aria-label="Tutup menu">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>

        <nav class="sidebar-nav" id="sidebarNav" aria-label="Menu utama">
            @includeIf('partials.menu.' . $roleKey, ['jumlahIzin' => $jumlahIzin])
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="sidebar-foot form-logout">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </aside>

    <div class="content-wrap">
        <header class="topbar">
            <div class="topbar-inner">
                <div class="topbar-kiri">
                    <button class="icon-action d-none d-lg-inline-grid" id="btn-navbar" type="button"
                            title="Kecilkan navbar (Ctrl+B)" aria-label="Kecilkan navbar" aria-controls="sidebar" aria-expanded="true">
                        <i class="bi bi-layout-sidebar" aria-hidden="true"></i>
                    </button>

                    <div class="topbar-search" role="search" data-cari='@json($cariData)'>
                        <input type="text" id="cariMenu" role="combobox" autocomplete="off" spellcheck="false"
                               placeholder="{{ $roleKey === 'admin' ? 'Cari menu, mahasiswa, dosen' : 'Cari menu' }}"
                               aria-label="{{ $roleKey === 'admin' ? 'Cari menu, mahasiswa, atau dosen' : 'Cari menu' }}"
                               aria-autocomplete="list" aria-expanded="false" aria-controls="cariHasil">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <ul class="search-hasil" id="cariHasil" role="listbox" aria-label="Hasil pencarian" hidden></ul>
                    </div>
                </div>

                <div class="topbar-kanan">
                    <div class="clock d-none d-md-block" role="timer" aria-label="Waktu Indonesia Barat">
                        <span class="clock-date"><span id="wib-date">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>, </span>
                        <b id="wib-time">{{ now('Asia/Jakarta')->format('H:i:s') }}</b> WIB
                    </div>

                    <button type="button" class="icon-action d-none d-sm-inline-grid" data-theme-toggle onclick="toggleTheme()"
                            title="Ganti ke mode gelap" aria-label="Ganti ke mode gelap">
                        <i class="bi bi-moon" data-theme-icon aria-hidden="true"></i>
                    </button>

                    @if($notifUrl)
                        <a href="{{ $notifUrl }}" class="icon-action" title="Notifikasi" aria-label="Notifikasi"
                           @if(request()->routeIs($roleKey . '.notifikasi.*')) aria-current="page" @endif>
                            <i class="bi bi-bell" aria-hidden="true"></i>
                        </a>
                    @endif

                    <div class="dropdown">
                        <button class="user-trigger" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun {{ $userName }}">
                            @include('partials.avatar', ['user' => $authUser, 'ukuran' => 36])
                            <span class="user-trigger-nama d-none d-md-block">{{ $userName }}</span>
                            <i class="bi bi-chevron-down d-none d-md-block" aria-hidden="true"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-modern mt-2">
                            <li class="menu-akun">
                                <strong>{{ $userName }}</strong>
                                <span>{{ $roleLabel }}</span>
                                <span>{{ $authUser->email ?? '' }}</span>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a href="{{ route('profile.index') }}" class="dropdown-item">
                                    <i class="bi bi-person" aria-hidden="true"></i>
                                    <span>Profil dan kata sandi</span>
                                </a>
                            </li>
                            <li class="d-sm-none">
                                <button type="button" class="dropdown-item" data-theme-toggle onclick="toggleTheme()">
                                    <i class="bi bi-moon" data-theme-icon aria-hidden="true"></i>
                                    <span data-theme-label>Mode gelap</span>
                                </button>
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="form-logout">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>

        <main class="page" id="main-content" tabindex="-1">
            {{-- Dashboard memakai kartu sapaan sebagai judul, jadi bisa mematikan kepala halaman --}}
            @sectionMissing('tanpa_kepala')
                <div class="page-head">
                    <div>
                        <h1>@yield('page_title', 'Dashboard')</h1>
                        @hasSection('page_subtitle')
                            <p>@yield('page_subtitle')</p>
                        @endif
                    </div>
                    @hasSection('page_actions')
                        <div class="page-aksi">@yield('page_actions')</div>
                    @endif
                </div>
            @endif

            @include('partials.pesan')

            @yield('content')
        </main>
    </div>

    @include('partials.nav-bawah', ['peran' => $roleKey, 'jumlahIzin' => $jumlahIzin])

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
                trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
                trigger.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
                if (open) {
                    var first = sidebar.querySelector('.sidebar-link.is-active') || sidebar.querySelector('a[href]');
                    if (first) first.focus();
                } else if (returnFocus) {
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
            mobile.addEventListener('change', function () {
                if (!mobile.matches && isOpen()) setSidebar(false, false);
            });

            // Menu aktif harus terlihat walau daftarnya lebih panjang dari layar
            var nav = document.getElementById('sidebarNav');
            var aktif = nav.querySelector('.sidebar-link.is-active');
            if (aktif && aktif.offsetTop + aktif.offsetHeight + 20 > nav.clientHeight) {
                nav.scrollTop = aktif.offsetTop - nav.clientHeight / 2;
            }
        })();

        /* ---------- Navbar samping: kecil atau besar ---------- */
        (function () {
            var akar   = document.documentElement;
            var tombol = document.getElementById('btn-navbar');
            var layar  = window.matchMedia('(min-width: 992px)');
            var petunjuk = Array.prototype.map.call(document.querySelectorAll('.sidebar-link, .btn-logout'), function (el) {
                return new bootstrap.Tooltip(el, {
                    title: el.dataset.nama || 'Keluar',
                    placement: 'right',
                    container: 'body',
                    trigger: 'hover focus'
                });
            });

            function terapkan() {
                var kecil = akar.getAttribute('data-navbar') === 'kecil';
                var label = kecil ? 'Besarkan navbar' : 'Kecilkan navbar';
                tombol.setAttribute('aria-expanded', kecil ? 'false' : 'true');
                tombol.setAttribute('aria-label', label);
                tombol.title = label + ' (Ctrl+B)';
                // Nama menu hanya perlu muncul saat labelnya tersembunyi
                petunjuk.forEach(function (t) { if (kecil && layar.matches) { t.enable(); } else { t.hide(); t.disable(); } });
            }

            function ganti() {
                var baru = akar.getAttribute('data-navbar') === 'kecil' ? 'besar' : 'kecil';
                akar.setAttribute('data-navbar', baru);
                try { localStorage.setItem('absensi_navbar', baru); } catch (e) {}
                terapkan();
            }

            tombol.addEventListener('click', ganti);
            layar.addEventListener('change', terapkan);
            document.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && !e.shiftKey && !e.altKey && e.key.toLowerCase() === 'b' && layar.matches) {
                    e.preventDefault();
                    ganti();
                }
            });
            terapkan();
        })();

        /* ---------- Pencarian menu di bilah atas ---------- */
        (function () {
            var kotak = document.querySelector('.topbar-search');
            var input = document.getElementById('cariMenu');
            var hasil = document.getElementById('cariHasil');
            var data  = JSON.parse(kotak.dataset.cari || '[]');
            var pilih = -1;

            var menu = Array.prototype.map.call(document.querySelectorAll('.sidebar-link'), function (a) {
                return {
                    label: a.dataset.nama,
                    url: a.href,
                    ikon: a.querySelector('.sidebar-link-ico .bi').className
                };
            });

            function tutup() {
                hasil.hidden = true;
                pilih = -1;
                input.setAttribute('aria-expanded', 'false');
                input.removeAttribute('aria-activedescendant');
            }

            function tandai(i) {
                var opsi = hasil.querySelectorAll('[role="option"]');
                if (!opsi.length) return;
                pilih = (i + opsi.length) % opsi.length;
                opsi.forEach(function (li, n) { li.setAttribute('aria-selected', n === pilih ? 'true' : 'false'); });
                input.setAttribute('aria-activedescendant', opsi[pilih].id);
                opsi[pilih].scrollIntoView({ block: 'nearest' });
            }

            function tampil() {
                var q = input.value.trim();
                var kecil = q.toLowerCase();
                var cocok = menu.filter(function (m) { return m.label.toLowerCase().indexOf(kecil) !== -1; });
                if (q) {
                    data.forEach(function (d) {
                        cocok.push({
                            label: d.label + ' "' + q + '"',
                            url: d.url + '?' + d.param + '=' + encodeURIComponent(q),
                            ikon: 'bi bi-search'
                        });
                    });
                }

                hasil.textContent = '';
                cocok.forEach(function (m, n) {
                    var li = document.createElement('li');
                    li.id = 'cari-opsi-' + n;
                    li.setAttribute('role', 'option');
                    li.setAttribute('aria-selected', 'false');
                    li.dataset.url = m.url;
                    var i = document.createElement('i');
                    i.className = m.ikon;
                    i.setAttribute('aria-hidden', 'true');
                    var s = document.createElement('span');
                    s.textContent = m.label;
                    li.append(i, s);
                    hasil.append(li);
                });
                if (!cocok.length) {
                    var kosong = document.createElement('li');
                    kosong.className = 'kosong';
                    kosong.textContent = 'Tidak ada menu bernama "' + q + '".';
                    hasil.append(kosong);
                }

                hasil.hidden = false;
                input.setAttribute('aria-expanded', 'true');
                if (q && cocok.length) tandai(0);
                else { pilih = -1; input.removeAttribute('aria-activedescendant'); }
            }

            input.addEventListener('input', tampil);
            input.addEventListener('focus', tampil);
            input.addEventListener('blur', tutup);
            input.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                    e.preventDefault();
                    if (hasil.hidden) tampil();
                    tandai(pilih + (e.key === 'ArrowDown' ? 1 : (pilih < 0 ? 0 : -1)));
                } else if (e.key === 'Enter') {
                    var opsi = hasil.querySelectorAll('[role="option"]')[Math.max(pilih, 0)];
                    if (!hasil.hidden && opsi && (pilih >= 0 || input.value.trim())) {
                        e.preventDefault();
                        window.location.href = opsi.dataset.url;
                    }
                } else if (e.key === 'Escape') {
                    if (!hasil.hidden) { e.preventDefault(); tutup(); }
                }
            });
            // mousedown, bukan click: input keburu blur dan daftar tertutup lebih dulu
            hasil.addEventListener('mousedown', function (e) {
                e.preventDefault();
                var li = e.target.closest('[role="option"]');
                if (li && e.button === 0) window.location.href = li.dataset.url;
            });
        })();

        /* ---------- Tema terang / gelap ---------- */
        function updateThemeUI(theme) {
            var dark = theme === 'dark';
            var label = dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';

            document.querySelectorAll('[data-theme-icon]').forEach(function (i) {
                i.className = dark ? 'bi bi-sun' : 'bi bi-moon';
            });
            document.querySelectorAll('[data-theme-toggle].icon-action').forEach(function (b) {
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
        updateThemeUI(document.documentElement.getAttribute('data-theme') || 'light');

        /* ---------- Jam WIB (Asia/Jakarta) ---------- */
        (function () {
            const TZ = 'Asia/Jakarta';
            const serverNow = {{ (int) round(microtime(true) * 1000) }};
            const offset = serverNow - Date.now();

            const timeEl = document.getElementById('wib-time');
            const dateEl = document.getElementById('wib-date');

            const timeFmt = new Intl.DateTimeFormat('en-GB', {
                timeZone: TZ, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23'
            });
            const dateFmt = new Intl.DateTimeFormat('id-ID', {
                timeZone: TZ, weekday: 'long', day: '2-digit', month: 'long', year: 'numeric'
            });

            function tick() {
                const now = new Date(Date.now() + offset);
                timeEl.textContent = timeFmt.format(now);
                dateEl.textContent = dateFmt.format(now);
                setTimeout(tick, 1000 - (now.getTime() % 1000) + 5);
            }
            tick();
        })();

        /* ---------- Pemberitahuan dan konfirmasi ---------- */
        // Pesan gagal, peringatan, dan validasi tampil sebagai banner di partials/pesan
        @if(session('success'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json(session('success')),
                timer: 4000,
                showConfirmButton: false,
                showCloseButton: true
            });
        @endif

        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form) return;

            const keluar = form.classList.contains('form-logout');
            // Form delete: data-nama untuk judul, data-catatan untuk akibat hapus berantai
            const hapus  = form.classList.contains('form-hapus');
            if (!keluar && !hapus) return;

            e.preventDefault();
            Swal.fire({
                titleText: keluar ? 'Keluar dari akun?' : 'Hapus ' + (form.dataset.nama || 'data ini') + '?',
                text: keluar
                    ? 'Kamu perlu masuk lagi untuk membuka halaman ini.'
                    : ((form.dataset.catatan || '') + ' Tindakan ini tidak dapat dibatalkan.').trim(),
                icon: keluar ? 'question' : 'warning',
                showCancelButton: true,
                focusCancel: hapus,
                reverseButtons: true,
                confirmButtonColor: keluar ? '#3E54A0' : '#A31639',
                cancelButtonColor: '#5A6072',
                confirmButtonText: keluar ? 'Keluar' : 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
