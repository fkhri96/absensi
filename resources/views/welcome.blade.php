<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0b2545">
    <meta name="description" content="Absensi Kampus: sistem presensi digital berbasis QR Code untuk mahasiswa dan dosen, lengkap dengan sesi kelas, rekap otomatis, dan riwayat kehadiran.">
    <title>Sistem Absensi Kampus - Portal Akademik</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        // Tema dibagi dengan dashboard (kunci yang sama), diterapkan sebelum render agar tidak berkedip
        (function () {
            var t = 'light';
            try { t = localStorage.getItem('absensi_theme') || 'light'; } catch (e) {}
            document.documentElement.setAttribute('data-theme', t);
            document.documentElement.setAttribute('data-bs-theme', t);
        })();
    </script>

    <style>
        /* ================================================================
           TOKEN (nama sama dengan layout dashboard)
           Radius: wadah besar 24, kartu 16, kontrol 10, chip 8.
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
            --mint-text: #0b7a66;
            --bg: #f3f5fa;
            --surface: #ffffff;
            --surface-2: #f8f9fd;
            --text: #14213d;
            --muted: #586380;
            --line: #e0e5ef;
            --field-border: #7d8aa5;
            --focus: #2c4fd6;
            --on-navy: #b4c0d8;
            --danger-text: #b91c1c;
            --shadow-md: 0 12px 28px rgba(20, 33, 61, 0.14);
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
            --mint-text: #3fe0c1;
            --focus: #8fa8ff;
            --danger-text: #ff8a96;
            --shadow-md: 0 16px 36px rgba(0, 0, 0, 0.50);
        }

        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        main { flex: 1 0 auto; }
        main:focus { outline: none; }

        h1, h2, h3, h4, h5, h6, .display-font {
            font-family: 'Bricolage Grotesque', sans-serif;
            letter-spacing: -0.025em;
        }

        .min-w-0 { min-width: 0; }

        :focus-visible { outline: 3px solid var(--focus); outline-offset: 2px; }
        .hero :focus-visible, .flagship :focus-visible { outline-color: #fff; }

        /* Kursor: kontrol aktif terasa bisa diklik, yang nonaktif tidak */
        a[href], button:not(:disabled), summary, select, label[for],
        [role="button"], input[type="checkbox"], input[type="radio"] { cursor: pointer; }
        :disabled, [aria-disabled="true"] { cursor: not-allowed; }

        .skip-link {
            position: fixed; left: 12px; top: -64px; z-index: 2000;
            background: var(--text); color: var(--surface);
            padding: 10px 16px; border-radius: 8px; font-weight: 600; text-decoration: none;
        }
        .skip-link:focus { top: 12px; color: var(--surface); }

        /* Penyesuaian utilitas Bootstrap di mode gelap */
        [data-theme="dark"] .text-secondary,
        [data-theme="dark"] .text-muted { color: var(--muted) !important; }
        [data-theme="dark"] .dropdown-menu { background: var(--surface); border: 1px solid var(--line) !important; }
        [data-theme="dark"] .dropdown-item { color: var(--text); }
        [data-theme="dark"] .dropdown-item:hover { background: var(--surface-2); }
        [data-theme="dark"] .dropdown-divider { border-color: var(--line); }

        [data-theme="dark"] .swal2-popup {
            background-color: var(--surface) !important;
            color: var(--text) !important;
            border: 1px solid var(--line);
        }
        [data-theme="dark"] .swal2-title,
        [data-theme="dark"] .swal2-html-container { color: var(--text) !important; }

        /* ---------- Navbar (solid, tanpa blur) ---------- */
        .site-header { position: sticky; top: 0; z-index: 1030; }
        .navbar-custom {
            background: var(--surface);
            border-bottom: 1px solid var(--line);
            padding-top: calc(.5rem + env(safe-area-inset-top, 0px));
            padding-bottom: .5rem;
        }
        .navbar-brand { color: var(--text); }
        .navbar-brand:hover { color: var(--text); }

        .brand-logo {
            width: 40px; height: 40px; border-radius: 10px;
            background: var(--mint); color: #06302a; flex-shrink: 0;
        }
        .brand-text { font-size: 1.15rem; }

        .btn-login-nav {
            background: var(--primary);
            color: #fff;
            border: 1px solid var(--primary);
            border-radius: 10px;
            min-height: 44px;
            padding: 8px 16px;
            font-weight: 600;
            white-space: nowrap;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .btn-login-nav:hover, .btn-login-nav:focus, .btn-login-nav.show,
        .btn-login-nav:active { color: #fff; background: var(--primary-700); border-color: var(--primary-700); }

        .icon-btn {
            width: 44px; height: 44px; display: grid; place-items: center;
            border-radius: 10px; background: var(--surface); border: 1px solid var(--line);
            color: var(--text); transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }
        .icon-btn:hover { background: var(--blue-soft); border-color: var(--link); color: var(--link); }
        .icon-btn:active { background: var(--blue-soft); }

        .role-chip {
            display: inline-flex; align-items: center; gap: 8px; min-height: 44px;
            padding: 4px 12px 4px 4px; border-radius: 12px;
            background: var(--surface-2); border: 1px solid var(--line);
            color: var(--text); font-size: .85rem; text-decoration: none;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .role-chip:hover { background: var(--blue-soft); border-color: var(--link); color: var(--text); }
        .role-chip:active { background: var(--blue-soft); }
        .chip-avatar {
            width: 34px; height: 34px; border-radius: 50%; object-fit: cover; flex-shrink: 0;
            background: var(--primary); color: #fff; display: grid; place-items: center; font-weight: 700; font-size: .85rem;
        }

        /* Jam WIB */
        .clock-pill {
            display: inline-flex; align-items: center; gap: 10px;
            background: var(--surface-2); border: 1px solid var(--line); border-radius: 10px;
            padding: 6px 12px; white-space: nowrap;
        }
        .clock-date { color: var(--muted); font-size: .8rem; font-weight: 500; padding-right: 10px; border-right: 1px solid var(--line); }
        .clock-time { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 1rem; color: var(--text); font-variant-numeric: tabular-nums; }
        .clock-zone { font-size: .72rem; font-weight: 700; color: var(--link); background: var(--blue-soft); padding: 2px 7px; border-radius: 6px; }

        .mobile-clock {
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            margin: 0 auto 1rem; padding: .4rem .9rem; width: fit-content; max-width: 100%;
            background: var(--surface); border: 1px solid var(--line); border-radius: 10px;
            font-size: .8rem; color: var(--muted);
        }
        .mobile-clock strong { font-family: 'Bricolage Grotesque', sans-serif; color: var(--text); font-size: .92rem; font-variant-numeric: tabular-nums; }

        .login-menu { min-width: min(290px, 92vw); border: 1px solid var(--line); border-radius: 12px; box-shadow: var(--shadow-md); }
        .login-menu .dropdown-item { min-height: 48px; border-radius: 8px; }
        .login-menu .role-ico { color: var(--link); font-size: 1.25rem; }

        /* ---------- Hero ---------- */
        .hero {
            background: var(--navy);
            border-radius: 24px;
            color: #fff;
            position: relative;
            overflow: hidden;
            padding: clamp(1.5rem, 5vw, 3.5rem);
        }
        [data-theme="dark"] .hero { border: 1px solid var(--line); }

        .hero-qr {
            position: absolute; right: -40px; bottom: -40px;
            width: clamp(180px, 30vw, 340px); opacity: .10;
            pointer-events: none; z-index: 1;
        }
        .hero-content { position: relative; z-index: 2; }

        .hero-title {
            font-size: clamp(1.8rem, 1.1rem + 3.2vw, 3.1rem);
            line-height: 1.1; font-weight: 800; margin-bottom: 1rem;
            text-wrap: balance; color: #fff; max-width: 18em;
        }
        .hero-lead {
            font-size: clamp(.98rem, .9rem + .4vw, 1.12rem);
            line-height: 1.65; color: var(--on-navy);
            max-width: 36rem; margin-bottom: 1.75rem;
        }

        .btn-hero, .btn-hero-ghost {
            display: inline-flex; align-items: center; justify-content: center; gap: .6rem;
            min-height: 52px; padding: 12px 22px; border-radius: 12px;
            font-weight: 700; text-decoration: none; text-align: center;
            transition: background-color .15s ease, border-color .15s ease, color .15s ease;
        }
        .btn-hero { background: #fff; color: var(--navy); border: 1px solid #fff; }
        .btn-hero:hover { background: #e4eaf7; border-color: #e4eaf7; color: var(--navy); }
        .btn-hero:active { background: #cfd9ee; }
        .btn-hero-ghost { background: transparent; color: #fff; border: 1px solid #8d9cb5; }
        .btn-hero-ghost:hover { background: rgba(255, 255, 255, .12); border-color: #fff; color: #fff; }
        .btn-hero-ghost:active { background: rgba(255, 255, 255, .2); }

        .hero-link {
            display: inline-flex; align-items: center; min-height: 44px;
            color: #fff; font-weight: 600; text-decoration: underline; text-underline-offset: 4px;
        }
        .hero-link:hover { color: #fff; text-decoration-thickness: 2px; }

        /* Kartu sesi aktif (sudah login) */
        .session-card {
            background: var(--navy-2);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
            padding: clamp(1rem, 3vw, 1.5rem);
        }
        .session-card .name { color: #fff; }
        .session-card .sub { color: var(--on-navy); }
        .avatar-lg { width: 58px; height: 58px; flex-shrink: 0; }
        .status-dot { width: 9px; height: 9px; border-radius: 50%; background: #34d399; display: inline-block; flex-shrink: 0; }
        .btn-session {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            width: 100%; min-height: 48px; border-radius: 10px; font-weight: 600; text-decoration: none;
            color: #fff; border: 1px solid #8d9cb5; background: transparent;
            transition: background-color .15s ease, border-color .15s ease;
        }
        .btn-session:hover { background: rgba(255, 255, 255, .12); border-color: #fff; color: #fff; }
        .btn-session:active { background: rgba(255, 255, 255, .2); }

        /* ---------- Ilustrasi hero (tamu): alur scan QR, berjalan satu kali ---------- */
        .hero-visual { max-width: 330px; margin: 0 auto; }
        .scan-card {
            background: var(--navy-2);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 20px;
            padding: 1.1rem;
            color: #fff;
        }
        .scan-card-top { margin-bottom: .8rem; font-size: .85rem; font-weight: 600; color: #fff; }
        .qr-box { position: relative; background: #fff; border-radius: 12px; padding: 16px; overflow: hidden; }
        .qr-box svg { display: block; width: 100%; height: auto; }
        /* Garis pindai turun satu kali, lalu hasil muncul. Tanpa gerak jika pengguna menolak animasi. */
        .scan-line {
            position: absolute; inset: 0; transform: translateY(-100%);
            border-bottom: 3px solid var(--mint);
            animation: scanDown 1.7s ease-in-out .5s 1 forwards;
        }
        @keyframes scanDown { 0% { transform: translateY(-100%); opacity: 1; } 85% { opacity: 1; } 100% { transform: translateY(0); opacity: 0; } }

        .scan-result {
            display: flex; align-items: center; gap: .75rem; margin-top: .8rem;
            background: #fff; color: #0f172a; border-radius: 12px; padding: .7rem .85rem;
            opacity: 0; animation: resultIn .35s ease 2.1s 1 forwards;
        }
        @keyframes resultIn { from { opacity: 0; } to { opacity: 1; } }
        .scan-result strong { display: block; font-family: 'Bricolage Grotesque', sans-serif; font-size: .98rem; line-height: 1.2; }
        .scan-check {
            width: 34px; height: 34px; border-radius: 8px; display: grid; place-items: center; flex-shrink: 0;
            background: var(--mint); color: #06302a; font-size: 1.15rem;
        }
        .hero-visual figcaption { margin-top: .6rem; text-align: center; font-size: .78rem; color: var(--on-navy); }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .scan-line { display: none; }
            .scan-result { opacity: 1; animation: none; }
            *, *::before, *::after { transition: none !important; }
        }

        /* ---------- Ritme section: jarak berbeda sesuai hubungan antar konten ---------- */
        .sec-lead   { margin-top: clamp(2.25rem, 5vw, 3.5rem); }
        .sec-wide   { margin-top: clamp(3.5rem, 8vw, 6rem); }
        .sec-mid    { margin-top: clamp(2.75rem, 6vw, 4.5rem); }

        .sec-title { font-size: clamp(1.45rem, 1.1rem + 1.4vw, 2.1rem); font-weight: 800; line-height: 1.2; margin-bottom: .75rem; text-wrap: balance; }
        .sec-text { color: var(--muted); }

        /* ---------- Kartu & blok konten ---------- */
        .content-card {
            background: var(--surface); border: 1px solid var(--line); border-radius: 16px;
            padding: clamp(1.1rem, 3vw, 1.75rem);
        }

        .icon-box {
            width: 44px; height: 44px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; flex-shrink: 0;
            background: var(--blue-soft); color: var(--link);
        }

        /* Daftar ringkas (bagian Tentang): baris bergaris, bukan kartu */
        .spec { margin: 0; }
        .spec-row { display: grid; grid-template-columns: 7.5rem 1fr; gap: .25rem 1rem; padding: .95rem 0; border-top: 1px solid var(--line); }
        .spec-row:last-child { border-bottom: 1px solid var(--line); }
        .spec dt { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; display: flex; align-items: center; gap: .6rem; }
        .spec dd { margin: 0; color: var(--muted); }
        .finder {
            width: 14px; height: 14px; border: 2px solid var(--link); border-radius: 3px; position: relative; flex-shrink: 0;
        }
        .finder::after { content: ""; position: absolute; inset: 2px; background: var(--link); border-radius: 1px; }

        /* Fitur: satu panel unggulan, sisanya baris biasa */
        .flagship {
            background: var(--navy); color: #fff; border-radius: 16px;
            padding: clamp(1.25rem, 4vw, 2.25rem); position: relative; overflow: hidden;
        }
        [data-theme="dark"] .flagship { border: 1px solid var(--line); }
        .flagship .icon-box { background: rgba(255, 255, 255, .12); color: #fff; width: 52px; height: 52px; font-size: 1.4rem; }
        .flagship h3 { color: #fff; font-size: clamp(1.25rem, 1rem + 1vw, 1.65rem); font-weight: 800; margin: 1rem 0 .6rem; }
        .flagship p { color: var(--on-navy); max-width: 40rem; margin: 0; line-height: 1.65; }

        .feat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 320px), 1fr)); column-gap: 3rem; margin-top: 1.25rem; }
        .feat-row { display: flex; gap: 1rem; padding: 1.15rem 0; border-top: 1px solid var(--line); }
        .feat-row h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: .3rem; }
        .feat-row p { color: var(--muted); font-size: .93rem; line-height: 1.55; margin: 0; }

        /* Peran: dua kolom berbagi satu panel, dipisah garis */
        .roles { background: var(--surface); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        .role { padding: clamp(1.25rem, 3.5vw, 2rem); }
        .role + .role { border-top: 1px solid var(--line); }
        @media (min-width: 768px) {
            .roles { display: grid; grid-template-columns: 1fr 1fr; }
            .role + .role { border-top: 0; border-left: 1px solid var(--line); }
        }
        .role h3 { font-size: 1.25rem; font-weight: 800; margin: 0; }
        .check-list { list-style: none; margin: 1rem 0 0; padding: 0; display: flex; flex-direction: column; gap: .65rem; }
        .check-list li { position: relative; padding-left: 1.6rem; color: var(--muted); line-height: 1.5; }
        .check-list li::before {
            content: ""; position: absolute; left: 0; top: .42em; width: 11px; height: 11px;
            border: 2px solid var(--link); border-radius: 3px;
        }

        /* Alur: enam langkah sesuai proses nyata */
        .step { position: relative; padding-left: 3.4rem; padding-bottom: 1.5rem; }
        .step:last-child { padding-bottom: 0; }
        .step:not(:last-child)::before { content: ''; position: absolute; left: 16px; top: 38px; bottom: 6px; width: 2px; background: var(--line); }
        .step-num {
            position: absolute; left: 0; top: 0; width: 34px; height: 34px; border-radius: 8px;
            background: var(--primary); color: #fff; font-weight: 700; font-size: .92rem;
            display: flex; align-items: center; justify-content: center;
        }
        .step-title { font-weight: 700; }
        .step-text { color: var(--muted); font-size: .93rem; }

        /* Perbandingan */
        .compare-wrap { border: 1px solid var(--line); border-radius: 16px; overflow: hidden; background: var(--surface); }
        .compare-table { width: 100%; margin: 0; border-collapse: collapse; font-size: .94rem; }
        .compare-table th, .compare-table td { padding: .9rem 1.1rem; border-bottom: 1px solid var(--line); vertical-align: top; text-align: left; }
        .compare-table tr:last-child > * { border-bottom: 0; }
        .compare-table thead th { background: var(--surface-2); font-family: 'Bricolage Grotesque', sans-serif; font-size: .92rem; }
        .compare-table thead th.col-new { color: var(--link); }
        .compare-table tbody th { font-weight: 600; width: 24%; }
        .compare-table td { color: var(--muted); }
        .compare-table td.col-new { color: var(--text); background: var(--blue-soft); }
        .compare-table td i { margin-right: .4rem; }
        .compare-table td.col-old i { color: var(--danger-text); }
        .compare-table td.col-new i { color: var(--mint-text); }

        @media (max-width: 767.98px) {
            .compare-wrap { border: 0; border-radius: 0; overflow: visible; background: transparent; }
            .compare-table thead { display: none; }
            .compare-table, .compare-table tbody, .compare-table tr, .compare-table th, .compare-table td { display: block; width: 100%; }
            .compare-table tr { border: 1px solid var(--line); border-radius: 12px; overflow: hidden; margin-bottom: .75rem; background: var(--surface); }
            .compare-table tbody th { width: 100%; background: var(--surface-2); border-bottom: 1px solid var(--line); padding: .7rem 1rem; }
            .compare-table td { border-bottom: 0; padding: .65rem 1rem; }
            .compare-table td::before { content: attr(data-label); display: block; font-size: .78rem; font-weight: 700; color: var(--muted); margin-bottom: .2rem; }
            .compare-table td.col-new::before { color: var(--link); }
        }

        /* FAQ */
        .faq .accordion-item { background: var(--surface); border: 1px solid var(--line); border-radius: 12px !important; overflow: hidden; margin-bottom: .6rem; }
        .faq .accordion-button { background: var(--surface); color: var(--text); font-weight: 600; box-shadow: none; padding: 1rem 1.15rem; min-height: 56px; }
        .faq .accordion-button:not(.collapsed) { background: var(--blue-soft); color: var(--link); }
        .faq .accordion-button:focus-visible { outline: 3px solid var(--focus); outline-offset: -3px; }
        .faq .accordion-body { color: var(--muted); line-height: 1.65; padding: 1rem 1.15rem 1.2rem; }

        /* Lokasi kampus */
        .campus-map-card { background: var(--surface); border: 1px solid var(--line); border-radius: 16px; overflow: hidden; }
        .campus-map-head { padding: 1rem 1.25rem; display: flex; align-items: center; gap: .75rem; }
        .map-icon { width: 44px; height: 44px; flex-shrink: 0; display: grid; place-items: center; border-radius: 10px; background: var(--blue-soft); color: var(--link); font-size: 1.15rem; }
        .btn-map {
            display: inline-flex; align-items: center; gap: .4rem; min-height: 44px; padding: 8px 14px;
            border: 1px solid var(--link); border-radius: 10px; color: var(--link); font-weight: 600; text-decoration: none; white-space: nowrap;
            transition: background-color .15s ease;
        }
        .btn-map:hover { background: var(--blue-soft); color: var(--link); }
        .btn-map:active { background: var(--blue-soft); }
        .campus-map-frame { position: relative; width: 100%; height: 280px; border-top: 1px solid var(--line); }
        .campus-map-frame iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; }
        [data-theme="dark"] .campus-map-frame iframe { filter: invert(0.9) hue-rotate(180deg); }
        @media (min-width: 768px) { .campus-map-frame { height: 380px; } }

        /* Aksi kecil di kartu keamanan */
        .btn-card {
            display: inline-flex; align-items: center; justify-content: center; gap: .5rem;
            min-height: 48px; padding: 8px 16px; border-radius: 10px; font-weight: 600; text-decoration: none;
            background: var(--primary); color: #fff; border: 1px solid var(--primary);
            transition: background-color .15s ease;
        }
        .btn-card:hover { background: var(--primary-700); color: #fff; }
        .btn-card:active { background: var(--primary-700); }
        .btn-card.alt { background: transparent; color: var(--link); border-color: var(--link); }
        .btn-card.alt:hover { background: var(--blue-soft); color: var(--link); }

        footer {
            background: var(--surface); border-top: 1px solid var(--line); color: var(--muted);
            padding-bottom: calc(1.5rem + env(safe-area-inset-bottom, 0px));
        }
        /* Akses admin tersembunyi dipindah ke simbol hak cipta di footer */
        .stealth-link { color: inherit; text-decoration: none; display: inline-block; padding: .6rem .6rem; margin: -.6rem -.6rem; }
        .stealth-link:hover, .stealth-link:focus { color: inherit; text-decoration: none; }

        @media (max-width: 575.98px) {
            .container { padding-left: 1rem; padding-right: 1rem; }
            .hero { border-radius: 20px; padding: 1.4rem 1.15rem 1.6rem; }
            .btn-hero, .btn-hero-ghost { width: 100%; }
            .brand-text { font-size: 1.05rem; }
            .spec-row { grid-template-columns: 1fr; }
            .campus-map-head { flex-wrap: wrap; }
            footer { font-size: .8rem; }
        }
    </style>
</head>
<body>

@php
    $isLoggedIn  = auth()->check();
    $currentUser = auth()->user();
    $currentRole = strtolower($currentUser->role ?? '');

    $roleTitle = match($currentRole) {
        'admin'     => 'Administrator',
        'dosen'     => 'Dosen',
        'mahasiswa' => 'Mahasiswa',
        default     => ucfirst($currentRole ?: 'Pengguna'),
    };

    $dashboardUrl = match($currentRole) {
        'admin'     => route('admin.dashboard'),
        'dosen'     => route('dosen.dashboard'),
        'mahasiswa' => route('mahasiswa.dashboard'),
        default     => url('/'),
    };

    $userAvatar = null;
    if (!empty($currentUser?->foto)) {
        $rawPath = str_starts_with($currentUser->foto, 'uploads/')
            ? asset(ltrim($currentUser->foto, '/'))
            : asset('storage/' . ltrim($currentUser->foto, '/'));
        $userAvatar = $rawPath . '?v=' . optional($currentUser->updated_at)->timestamp;
    }
    $userInitial = $currentUser ? mb_strtoupper(mb_substr($currentUser->name ?? '', 0, 1)) : '';
    $profileUrl  = Route::has('profile.index') ? route('profile.index') : null;

    $adminLoginUrl = Route::has('admin.login') ? route('admin.login') : url('/admin/login');
    $nowWib = now('Asia/Jakarta');
@endphp

    <a class="skip-link" href="#main">Lewati ke konten utama</a>

    <!-- Navbar atas -->
    <header class="site-header">
        <nav class="navbar navbar-custom" aria-label="Navigasi utama">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center gap-2 fw-bold m-0 min-w-0" href="{{ route('home') }}">
                    <span class="brand-logo d-flex align-items-center justify-content-center" aria-hidden="true">
                        <i class="bi bi-qr-code-scan fs-5"></i>
                    </span>
                    <span class="display-font brand-text text-truncate">Absensi Kampus</span>
                </a>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <!-- Jam & tanggal WIB -->
                    <div class="clock-pill d-none d-sm-inline-flex" role="timer" aria-label="Waktu Indonesia Barat">
                        <span class="clock-date d-none d-xl-inline" id="wib-date">{{ $nowWib->translatedFormat('l, d F Y') }}</span>
                        <span class="clock-time" id="wib-time">{{ $nowWib->format('H:i:s') }}</span>
                        <span class="clock-zone">WIB</span>
                    </div>

                    <button type="button" id="btn-theme-toggle" class="icon-btn" onclick="toggleTheme()"
                            title="Ganti ke mode gelap" aria-label="Ganti ke mode gelap">
                        <i id="theme-icon" class="bi bi-moon-stars-fill" aria-hidden="true"></i>
                    </button>

                    @auth
                        <a href="{{ $profileUrl ?? $dashboardUrl }}" class="role-chip d-none d-lg-inline-flex"
                           title="Pengaturan profil {{ $currentUser->name }}">
                            @if($userAvatar)
                                <img src="{{ $userAvatar }}" alt="" class="chip-avatar" width="34" height="34">
                            @else
                                <span class="chip-avatar" aria-hidden="true">{{ $userInitial }}</span>
                            @endif
                            <span>Login: <strong>{{ $roleTitle }}</strong></span>
                        </a>

                        <a href="{{ $dashboardUrl }}" class="btn-login-nav d-inline-flex align-items-center gap-2 text-decoration-none">
                            <i class="bi bi-speedometer2" aria-hidden="true"></i>
                            <span class="d-none d-sm-inline">Dashboard {{ $roleTitle }}</span>
                            <span class="d-sm-none">Dashboard</span>
                        </a>
                    @else
                        <div class="dropdown">
                            <button class="btn-login-nav dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                <span class="d-none d-sm-inline">Masuk Portal</span>
                                <span class="d-sm-none">Masuk</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end login-menu p-2 mt-2">
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center gap-3" href="{{ route('mahasiswa.login') }}">
                                        <i class="bi bi-mortarboard-fill role-ico" aria-hidden="true"></i>
                                        <span>
                                            <span class="d-block fw-semibold">Login Mahasiswa</span>
                                            <small class="text-muted">Presensi &amp; riwayat kelas</small>
                                        </span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <a class="dropdown-item py-2 d-flex align-items-center gap-3" href="{{ route('dosen.login') }}">
                                        <i class="bi bi-person-workspace role-ico" aria-hidden="true"></i>
                                        <span>
                                            <span class="d-block fw-semibold">Login Dosen</span>
                                            <small class="text-muted">Kelola sesi &amp; rekap</small>
                                        </span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>
    </header>

    <main id="main" tabindex="-1">
    <div class="container py-3 py-md-4 py-lg-5">

        <!-- Jam WIB untuk HP -->
        <div class="mobile-clock d-sm-none" role="timer" aria-label="Waktu Indonesia Barat">
            <span id="wib-date-m">{{ $nowWib->translatedFormat('l, d F Y') }}</span>
            <strong id="wib-time-m">{{ $nowWib->format('H:i:s') }}</strong>
            <span class="clock-zone">WIB</span>
        </div>

        <!-- Hero -->
        <section class="hero" aria-labelledby="hero-title">
            <svg class="hero-qr" viewBox="0 0 120 120" aria-hidden="true" focusable="false">
                <g fill="none" stroke="#fff" stroke-width="6">
                    <rect x="3" y="3" width="36" height="36" rx="4"/>
                    <rect x="81" y="3" width="36" height="36" rx="4"/>
                    <rect x="3" y="81" width="36" height="36" rx="4"/>
                </g>
                <g fill="#fff">
                    <rect x="13" y="13" width="16" height="16" rx="2"/>
                    <rect x="91" y="13" width="16" height="16" rx="2"/>
                    <rect x="13" y="91" width="16" height="16" rx="2"/>
                    <rect x="52" y="6" width="10" height="10"/>
                    <rect x="52" y="24" width="10" height="10"/>
                    <rect x="6" y="52" width="10" height="10"/>
                    <rect x="24" y="52" width="10" height="10"/>
                    <rect x="52" y="52" width="10" height="10"/>
                    <rect x="70" y="52" width="10" height="10"/>
                    <rect x="88" y="52" width="10" height="10"/>
                    <rect x="52" y="70" width="10" height="10"/>
                    <rect x="52" y="88" width="10" height="10"/>
                    <rect x="70" y="88" width="10" height="10"/>
                    <rect x="88" y="70" width="10" height="10"/>
                    <rect x="106" y="88" width="10" height="10"/>
                    <rect x="88" y="106" width="10" height="10"/>
                </g>
            </svg>

            <div class="hero-content row align-items-center g-4 g-lg-5">
                <div class="col-lg-7">
                    <h1 id="hero-title" class="hero-title">Absensi kuliah lewat scan QR, rekap kehadiran tersusun sendiri</h1>
                    <p class="hero-lead">
                        Dosen membuka sesi kelas dan menampilkan QR Code, mahasiswa memindainya dari ponsel.
                        Kehadiran langsung tercatat dan masuk ke rekap tanpa input manual.
                    </p>

                    @auth
                        <div class="d-grid d-sm-flex flex-wrap align-items-center gap-3">
                            <a href="{{ $dashboardUrl }}" class="btn-hero">
                                <i class="bi bi-grid-1x2-fill" aria-hidden="true"></i>
                                <span>Masuk ke Dashboard {{ $roleTitle }}</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="d-grid form-logout">
                                @csrf
                                <button type="submit" class="btn-hero-ghost">
                                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i> Ganti Akun / Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="d-grid d-sm-flex flex-wrap align-items-center gap-3 mb-2">
                            <a href="{{ route('mahasiswa.login') }}" class="btn-hero">
                                <i class="bi bi-mortarboard-fill" aria-hidden="true"></i> Masuk sebagai Mahasiswa
                            </a>
                            <a href="{{ route('dosen.login') }}" class="btn-hero-ghost">
                                <i class="bi bi-person-workspace" aria-hidden="true"></i> Masuk sebagai Dosen
                            </a>
                        </div>
                        <a href="#cara-kerja" class="hero-link">Lihat cara kerjanya</a>
                    @endauth
                </div>

                <!-- Sisi kanan hero -->
                <div class="col-lg-5 @guest d-none d-lg-block @endguest">
                    @auth
                        <div class="session-card">
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom border-white border-opacity-25">
                                @if($userAvatar)
                                    <img src="{{ $userAvatar }}" alt="Foto {{ $currentUser->name }}"
                                         class="avatar-lg rounded-circle object-fit-cover border border-2 border-white" width="58" height="58">
                                @else
                                    <div class="avatar-lg rounded-circle bg-white fw-bold d-flex align-items-center justify-content-center fs-4" style="color: var(--navy);" aria-hidden="true">
                                        {{ $userInitial }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="sub small d-flex align-items-center gap-2 mb-1">
                                        <span class="status-dot" aria-hidden="true"></span> Sesi aktif ({{ $roleTitle }})
                                    </span>
                                    <h2 class="h5 fw-bold mb-0 text-truncate name">{{ $currentUser->name }}</h2>
                                    <small class="sub text-truncate d-block">{{ $currentUser->email }}</small>
                                </div>
                            </div>

                            <p class="sub small mb-3">
                                Anda sudah masuk ke sistem. Lanjutkan ke panel {{ $roleTitle }} atau ubah profil dan foto Anda.
                            </p>

                            @if($profileUrl)
                                <a href="{{ $profileUrl }}" class="btn-session">
                                    <i class="bi bi-person-circle" aria-hidden="true"></i> Pengaturan Profil &amp; Foto
                                </a>
                            @endif
                        </div>
                    @else
                        <figure class="hero-visual mb-0" aria-hidden="true">
                            <div class="scan-card">
                                <div class="scan-card-top">Sesi presensi dibuka</div>

                                <div class="qr-box">
                                    <svg viewBox="0 0 120 120" focusable="false">
                                        <g fill="none" stroke="#0b2545" stroke-width="6">
                                            <rect x="3" y="3" width="36" height="36" rx="4"/>
                                            <rect x="81" y="3" width="36" height="36" rx="4"/>
                                            <rect x="3" y="81" width="36" height="36" rx="4"/>
                                        </g>
                                        <g fill="#0b2545">
                                            <rect x="13" y="13" width="16" height="16" rx="2"/>
                                            <rect x="91" y="13" width="16" height="16" rx="2"/>
                                            <rect x="13" y="91" width="16" height="16" rx="2"/>
                                            <rect x="52" y="6" width="10" height="10"/>
                                            <rect x="52" y="24" width="10" height="10"/>
                                            <rect x="6" y="52" width="10" height="10"/>
                                            <rect x="24" y="52" width="10" height="10"/>
                                            <rect x="52" y="52" width="10" height="10"/>
                                            <rect x="70" y="52" width="10" height="10"/>
                                            <rect x="88" y="52" width="10" height="10"/>
                                            <rect x="52" y="70" width="10" height="10"/>
                                            <rect x="52" y="88" width="10" height="10"/>
                                            <rect x="70" y="88" width="10" height="10"/>
                                            <rect x="88" y="70" width="10" height="10"/>
                                            <rect x="106" y="88" width="10" height="10"/>
                                            <rect x="88" y="106" width="10" height="10"/>
                                        </g>
                                    </svg>
                                    <span class="scan-line"></span>
                                </div>

                                <div class="scan-result">
                                    <span class="scan-check"><i class="bi bi-check-lg"></i></span>
                                    <strong>Kehadiran tercatat</strong>
                                </div>
                            </div>
                            <figcaption>Ilustrasi alur presensi, bukan data sebenarnya</figcaption>
                        </figure>
                    @endauth
                </div>
            </div>
        </section>

        <!-- Tentang -->
        <section class="sec-lead" aria-labelledby="tentang-title">
            <div class="row g-4 g-lg-5 align-items-start">
                <div class="col-lg-7">
                    <h2 id="tentang-title" class="sec-title">Absensi kuliah tanpa kertas dan tanpa tanda tangan</h2>
                    <p class="sec-text mb-3">
                        Absensi Kampus adalah aplikasi web untuk mencatat kehadiran perkuliahan secara digital.
                        Dosen membuka sesi kelas dan menampilkan QR Code, lalu mahasiswa memindainya dari ponsel.
                        Data tersimpan otomatis dan langsung bisa direkap.
                    </p>
                    <p class="sec-text mb-0">
                        Dosen tidak perlu memanggil nama satu per satu, mahasiswa tidak perlu antre tanda tangan,
                        dan pihak kampus tidak perlu menyalin data dari lembar kertas ke spreadsheet.
                        Aplikasi berjalan di browser, jadi tidak ada yang perlu dipasang. Masuk dengan akun yang diberikan kampus,
                        dan fitur sesuai peran Anda langsung tersedia.
                    </p>
                </div>
                <div class="col-lg-5">
                    <dl class="spec">
                        <div class="spec-row"><dt><span class="finder" aria-hidden="true"></span>Presensi</dt><dd>Scan QR dari ponsel</dd></div>
                        <div class="spec-row"><dt><span class="finder" aria-hidden="true"></span>Sesi</dt><dd>Satu QR untuk satu sesi kelas</dd></div>
                        <div class="spec-row"><dt><span class="finder" aria-hidden="true"></span>Rekap</dt><dd>Tersusun tanpa input manual</dd></div>
                        <div class="spec-row"><dt><span class="finder" aria-hidden="true"></span>Perangkat</dt><dd>Ponsel maupun laptop</dd></div>
                    </dl>
                </div>
            </div>
        </section>

        <!-- Fitur -->
        <section id="fitur" class="sec-wide" aria-labelledby="fitur-title" style="scroll-margin-top: 90px;">
            <div class="mb-4" style="max-width: 40rem;">
                <h2 id="fitur-title" class="sec-title">Dari membuka kelas sampai laporan akhir semester</h2>
                <p class="sec-text mb-0">Semua langkah presensi ada dalam satu portal.</p>
            </div>

            <article class="flagship">
                <div class="icon-box" aria-hidden="true"><i class="bi bi-qr-code-scan"></i></div>
                <h3>Presensi scan QR dengan sesi terkontrol</h3>
                <p>
                    Dosen membuka dan menutup sesi perkuliahan. Selama sesi dibuka, mahasiswa memindai QR Code dari ponsel
                    dan kehadiran langsung tercatat. Setelah sesi ditutup, QR tidak lagi dipakai untuk presensi.
                </p>
            </article>

            <div class="feat-grid">
                <article class="feat-row">
                    <div class="icon-box" aria-hidden="true"><i class="bi bi-broadcast"></i></div>
                    <div><h3>Data real-time</h3><p>Kehadiran yang masuk langsung terlihat oleh dosen selama kelas berlangsung, tanpa muat ulang manual.</p></div>
                </article>
                <article class="feat-row">
                    <div class="icon-box" aria-hidden="true"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
                    <div><h3>Rekap otomatis</h3><p>Rekap kehadiran tersusun sendiri per pertemuan sampai laporan akhir semester.</p></div>
                </article>
                <article class="feat-row">
                    <div class="icon-box" aria-hidden="true"><i class="bi bi-clock-history"></i></div>
                    <div><h3>Riwayat dan persentase</h3><p>Mahasiswa melihat riwayat kehadiran per mata kuliah dan memantau persentase kehadirannya sendiri.</p></div>
                </article>
                <article class="feat-row">
                    <div class="icon-box" aria-hidden="true"><i class="bi bi-patch-check-fill"></i></div>
                    <div><h3>Validasi kehadiran</h3><p>Dosen memantau dan memvalidasi kehadiran mahasiswa pada setiap pertemuan.</p></div>
                </article>
                <article class="feat-row">
                    <div class="icon-box" aria-hidden="true"><i class="bi bi-person-lock"></i></div>
                    <div><h3>Akses sesuai peran</h3><p>Setiap pengguna punya panel sendiri dan hanya melihat data yang menjadi haknya.</p></div>
                </article>
                <article class="feat-row">
                    <div class="icon-box" aria-hidden="true"><i class="bi bi-phone-fill"></i></div>
                    <div><h3>Nyaman di semua perangkat</h3><p>Tampilan menyesuaikan ponsel dan laptop, tersedia mode terang atau gelap, dan jam mengikuti WIB.</p></div>
                </article>
            </div>
        </section>

        <!-- Peran -->
        <section id="peran" class="sec-mid" aria-labelledby="peran-title" style="scroll-margin-top: 90px;">
            <h2 id="peran-title" class="sec-title mb-4">Mahasiswa dan dosen punya panel sendiri</h2>
            <div class="roles">
                <article class="role">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box" aria-hidden="true"><i class="bi bi-mortarboard-fill"></i></div>
                        <h3>Mahasiswa</h3>
                    </div>
                    <ul class="check-list">
                        <li>Scan QR untuk presensi kelas langsung dari ponsel</li>
                        <li>Lihat riwayat kehadiran per mata kuliah</li>
                        <li>Pantau persentase kehadiran sendiri sepanjang semester</li>
                        <li>Pastikan setiap pertemuan sudah tercatat dengan benar</li>
                        <li>Atur profil dan foto</li>
                    </ul>
                </article>
                <article class="role">
                    <div class="d-flex align-items-center gap-3">
                        <div class="icon-box" aria-hidden="true"><i class="bi bi-person-workspace"></i></div>
                        <h3>Dosen</h3>
                    </div>
                    <ul class="check-list">
                        <li>Buka dan tutup sesi perkuliahan kapan saja</li>
                        <li>Tampilkan QR Code untuk kelas di layar</li>
                        <li>Pantau mahasiswa yang hadir secara real-time</li>
                        <li>Validasi kehadiran mahasiswa</li>
                        <li>Lihat rekap pertemuan tiap mata kuliah</li>
                        <li>Atur profil dan foto</li>
                    </ul>
                </article>
            </div>
        </section>

        <!-- Alur + keamanan -->
        <section id="cara-kerja" class="sec-wide" aria-labelledby="alur-title" style="scroll-margin-top: 90px;">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-7">
                    <h2 id="alur-title" class="sec-title mb-4">Cara kerjanya</h2>
                    <ol class="list-unstyled m-0">
                        <li class="step">
                            <span class="step-num" aria-hidden="true">1</span>
                            <div class="step-title">Akun disiapkan kampus</div>
                            <div class="step-text">Pihak kampus membuatkan akun Mahasiswa atau Dosen, sehingga tidak perlu mendaftar sendiri.</div>
                        </li>
                        <li class="step">
                            <span class="step-num" aria-hidden="true">2</span>
                            <div class="step-title">Masuk sesuai peran</div>
                            <div class="step-text">Login memakai akun Mahasiswa atau Dosen, lalu Anda langsung diarahkan ke dashboard masing-masing.</div>
                        </li>
                        <li class="step">
                            <span class="step-num" aria-hidden="true">3</span>
                            <div class="step-title">Dosen membuka sesi dan menampilkan QR</div>
                            <div class="step-text">Saat kelas dimulai, dosen membuka sesi dan QR Code muncul di layar.</div>
                        </li>
                        <li class="step">
                            <span class="step-num" aria-hidden="true">4</span>
                            <div class="step-title">Mahasiswa memindai QR</div>
                            <div class="step-text">Mahasiswa login, lalu memindai QR dari ponsel. Kehadiran langsung tercatat.</div>
                        </li>
                        <li class="step">
                            <span class="step-num" aria-hidden="true">5</span>
                            <div class="step-title">Dosen memantau dan menutup sesi</div>
                            <div class="step-text">Dosen melihat siapa saja yang sudah hadir, memvalidasi bila perlu, lalu menutup sesi di akhir kelas.</div>
                        </li>
                        <li class="step">
                            <span class="step-num" aria-hidden="true">6</span>
                            <div class="step-title">Rekap dan laporan otomatis</div>
                            <div class="step-text">Data kehadiran tersimpan otomatis untuk rekap harian sampai laporan akhir semester.</div>
                        </li>
                    </ol>
                </div>

                <div class="col-lg-5">
                    <div class="content-card h-100">
                        <h2 class="h5 fw-bold mb-3"><i class="bi bi-lock-fill me-2" style="color: var(--link);" aria-hidden="true"></i>Data terlindungi</h2>
                        <p class="sec-text">
                            Data kampus bersifat privat. Jadwal, daftar mahasiswa, dan rekap kehadiran hanya bisa dilihat
                            setelah login, dan hanya sesuai hak akses peran masing-masing.
                        </p>
                        <ul class="check-list mb-0">
                            <li>Akun dibuat dan dikelola oleh pihak kampus</li>
                            <li>Setiap peran hanya melihat datanya sendiri</li>
                            <li>Presensi hanya sah selama sesi kelas dibuka</li>
                        </ul>
                        @guest
                            <div class="d-grid d-sm-flex gap-2 mt-4">
                                <a href="{{ route('mahasiswa.login') }}" class="btn-card flex-fill">
                                    <i class="bi bi-mortarboard-fill" aria-hidden="true"></i> Login Mahasiswa
                                </a>
                                <a href="{{ route('dosen.login') }}" class="btn-card alt flex-fill">
                                    <i class="bi bi-person-workspace" aria-hidden="true"></i> Login Dosen
                                </a>
                            </div>
                        @endguest
                    </div>
                </div>
            </div>
        </section>

        <!-- Perbandingan -->
        <section id="perbandingan" class="sec-wide" aria-labelledby="banding-title" style="scroll-margin-top: 90px;">
            <div class="mb-4" style="max-width: 40rem;">
                <h2 id="banding-title" class="sec-title">Absensi manual vs Absensi Kampus</h2>
                <p class="sec-text mb-0">Perbedaan yang paling terasa dibanding mencatat kehadiran di kertas.</p>
            </div>
            <div class="compare-wrap">
                <table class="compare-table">
                    <caption class="visually-hidden">Perbandingan absensi manual dengan Absensi Kampus</caption>
                    <thead>
                        <tr><th scope="col">Aspek</th><th scope="col">Cara manual</th><th scope="col" class="col-new">Absensi Kampus</th></tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Mencatat kehadiran</th>
                            <td class="col-old" data-label="Cara manual"><i class="bi bi-x-circle-fill" aria-hidden="true"></i>Dipanggil satu per satu atau tanda tangan di kertas</td>
                            <td class="col-new" data-label="Absensi Kampus"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Scan QR dari ponsel</td>
                        </tr>
                        <tr>
                            <th scope="row">Waktu di dalam kelas</th>
                            <td class="col-old" data-label="Cara manual"><i class="bi bi-x-circle-fill" aria-hidden="true"></i>Menyita waktu perkuliahan</td>
                            <td class="col-new" data-label="Absensi Kampus"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Cukup memindai QR, tanpa antre tanda tangan</td>
                        </tr>
                        <tr>
                            <th scope="row">Rekap kehadiran</th>
                            <td class="col-old" data-label="Cara manual"><i class="bi bi-x-circle-fill" aria-hidden="true"></i>Disalin manual ke spreadsheet</td>
                            <td class="col-new" data-label="Absensi Kampus"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Tersusun otomatis</td>
                        </tr>
                        <tr>
                            <th scope="row">Pemantauan dosen</th>
                            <td class="col-old" data-label="Cara manual"><i class="bi bi-x-circle-fill" aria-hidden="true"></i>Baru diketahui setelah lembar absen direkap</td>
                            <td class="col-new" data-label="Absensi Kampus"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Real-time saat sesi berlangsung</td>
                        </tr>
                        <tr>
                            <th scope="row">Riwayat mahasiswa</th>
                            <td class="col-old" data-label="Cara manual"><i class="bi bi-x-circle-fill" aria-hidden="true"></i>Sulit dilacak dan tersebar di banyak lembar</td>
                            <td class="col-new" data-label="Absensi Kampus"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Tersedia per mata kuliah di akun masing-masing</td>
                        </tr>
                        <tr>
                            <th scope="row">Penyimpanan data</th>
                            <td class="col-old" data-label="Cara manual"><i class="bi bi-x-circle-fill" aria-hidden="true"></i>Lembaran kertas yang bisa hilang atau rusak</td>
                            <td class="col-new" data-label="Absensi Kampus"><i class="bi bi-check-circle-fill" aria-hidden="true"></i>Tersimpan digital dan terpusat</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="sec-mid" aria-labelledby="faq-title" style="scroll-margin-top: 90px;">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-4">
                    <h2 id="faq-title" class="sec-title">Pertanyaan yang sering diajukan</h2>
                    <p class="sec-text mb-0">Jawaban singkat seputar akun, presensi, dan keamanan data.</p>
                </div>
                <div class="col-lg-8">
                    <div class="accordion faq" id="faqList">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq0" aria-expanded="true" aria-controls="faq0">Apakah harus memasang aplikasi di ponsel?</button>
                            </h3>
                            <div id="faq0" class="accordion-collapse collapse show" data-bs-parent="#faqList">
                                <div class="accordion-body">Tidak. Absensi Kampus adalah aplikasi web, jadi cukup dibuka lewat browser di ponsel maupun laptop.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">Bagaimana cara mendapatkan akun?</button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqList">
                                <div class="accordion-body">Akun dibuat dan dikelola oleh pihak kampus. Gunakan akun Mahasiswa atau Dosen yang sudah diberikan, lalu masuk lewat tombol "Masuk Portal".</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">Bagaimana cara mahasiswa melakukan presensi?</button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqList">
                                <div class="accordion-body">Login sebagai mahasiswa, lalu pindai QR Code yang ditampilkan dosen di kelas. Begitu berhasil, kehadiran langsung tercatat.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">Kapan presensi dianggap sah?</button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqList">
                                <div class="accordion-body">Presensi hanya sah selama sesi kelas dibuka oleh dosen. Setelah sesi ditutup, QR tidak lagi dipakai untuk mencatat kehadiran.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">Apa yang bisa dilakukan dosen?</button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqList">
                                <div class="accordion-body">Dosen dapat membuka dan menutup sesi, menampilkan QR Code, memantau serta memvalidasi kehadiran mahasiswa, dan melihat rekap pertemuan tiap mata kuliah.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">Apakah data saya aman?</button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqList">
                                <div class="accordion-body">Jadwal, daftar mahasiswa, dan rekap kehadiran hanya bisa dilihat setelah login, dan hanya sesuai hak akses peran masing-masing.</div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">Saya lupa kata sandi atau akun bermasalah, harus bagaimana?</button>
                            </h3>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqList">
                                <div class="accordion-body">Hubungi pihak kampus (bagian akademik) yang mengelola akun Anda agar dapat dibantu.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @guest
        <!-- Lokasi kampus -->
        <section class="sec-mid" aria-labelledby="map-title">
            <div class="campus-map-card">
                <div class="campus-map-head">
                    <span class="map-icon" aria-hidden="true"><i class="bi bi-geo-alt-fill"></i></span>
                    <div class="min-w-0 me-auto">
                        <h2 id="map-title" class="h5 fw-bold mb-0">Lokasi Kampus</h2>
                        <p class="small sec-text mb-0">Universitas Boyolali (UBY)</p>
                    </div>
                    <a href="https://maps.app.goo.gl/yTRndwFAtVQmf8QP9" target="_blank" rel="noopener" class="btn-map">
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> <span>Buka di Maps<span class="visually-hidden"> (tab baru)</span></span>
                    </a>
                </div>
                <div class="campus-map-frame">
                    <iframe
                        src="https://www.google.com/maps?q=-7.5160446,110.5897566&amp;z=17&amp;output=embed"
                        title="Peta lokasi Universitas Boyolali (UBY)"
                        width="600" height="380"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </section>
        @endguest

    </div>
    </main>

    <!-- Footer -->
    <footer class="text-center small pt-4 mt-5">
        <div class="container">
            @guest
                <a href="{{ $adminLoginUrl }}" class="stealth-link" aria-label="Login admin">&copy;</a>
            @else
                &copy;
            @endguest
            {{ date('Y') }} Sistem Absensi Kampus. Seluruh hak cipta dilindungi.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        /* ---------- Tema (kunci sama dengan dashboard) ---------- */
        function updateThemeUI(theme) {
            var icon = document.getElementById('theme-icon');
            var btn  = document.getElementById('btn-theme-toggle');
            if (!icon || !btn) return;
            var label = theme === 'dark' ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
            icon.className = theme === 'dark' ? 'bi bi-sun-fill text-warning' : 'bi bi-moon-stars-fill';
            btn.title = label;
            btn.setAttribute('aria-label', label);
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

        /* ---------- Jam WIB ---------- */
        (function () {
            var TZ = 'Asia/Jakarta';
            var serverNow = {{ (int) round(microtime(true) * 1000) }};
            var offset = serverNow - Date.now();

            var timeEl = document.getElementById('wib-time');
            var dateEl = document.getElementById('wib-date');
            var timeElM = document.getElementById('wib-time-m');
            var dateElM = document.getElementById('wib-date-m');

            var timeFmt = new Intl.DateTimeFormat('en-GB', { timeZone: TZ, hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
            var dateFmt = new Intl.DateTimeFormat('id-ID', { timeZone: TZ, weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
            function tick() {
                var now = new Date(Date.now() + offset);
                if (timeEl) timeEl.textContent = timeFmt.format(now);
                if (dateEl) dateEl.textContent = dateFmt.format(now);
                if (timeElM) timeElM.textContent = timeFmt.format(now);
                if (dateElM) dateElM.textContent = dateFmt.format(now);
                setTimeout(tick, 1000 - (now.getTime() % 1000) + 5);
            }
            tick();
        })();

        /* ---------- SweetAlert2 Notifikasi & Konfirmasi Logout ---------- */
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

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: @json(session('error')),
                confirmButtonColor: '#2c4fd6',
                confirmButtonText: 'Tutup'
            });
        @endif

        document.addEventListener('submit', function (e) {
            if (e.target && e.target.classList.contains('form-logout')) {
                e.preventDefault();
                Swal.fire({
                    title: 'Keluar dari akun?',
                    text: 'Sesi Anda saat ini akan diakhiri.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#b91c1c',
                    cancelButtonColor: '#586380',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        e.target.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>