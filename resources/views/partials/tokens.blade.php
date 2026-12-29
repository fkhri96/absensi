{{--
    Token desain dari design.md (bagian 3.2). Dipakai bersama oleh layouts/app,
    layouts/auth, dan welcome supaya warna cukup diubah di satu tempat.
--}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<script>
    // Terapkan tema tersimpan sebelum render agar halaman tidak berkedip
    (function () {
        var tema = 'light';
        try { tema = localStorage.getItem('absensi_theme') || 'light'; } catch (e) {}
        document.documentElement.setAttribute('data-theme', tema);
        document.documentElement.setAttribute('data-bs-theme', tema);
    })();
</script>

<style>
    :root {
        color-scheme: light;

        /* Lapis 1: primitif */
        --p-indigo-800: #283C79;
        --p-indigo-700: #3E54A0;
        --p-indigo-600: #4A65C9;
        --p-periwinkle-500: #5B74D8;
        --p-periwinkle-100: #DFE3EE;
        --p-periwinkle-50: #EEF1F8;
        --p-porcelain-100: #EDEEF2;
        --p-porcelain-200: #E2E5EE;
        --p-white: #FFFFFF;
        --p-ink-950: #0F1322;
        --p-ink-700: #3A3F52;
        --p-ink-500: #5A6072;

        /* Lapis 2: semantik */
        --bg: var(--p-porcelain-100);
        --surface: var(--p-white);
        --surface-2: var(--p-porcelain-100);
        --surface-pill: var(--p-periwinkle-100);
        --on-pill: var(--p-indigo-800);
        --card-border: transparent;
        --ring-track: var(--p-periwinkle-50);
        --chip-disc: #D8DDE8;
        --hover-ink: rgba(15, 19, 34, 0.06);
        --text: var(--p-ink-950);
        --text-secondary: var(--p-ink-700);
        --muted: var(--p-ink-500);
        --line: #DDE0EA;
        --field-border: #8C94AA;

        --brand-panel: var(--p-indigo-700);
        --brand-rail: var(--p-periwinkle-500);
        --brand-active-card: var(--p-indigo-600);
        --primary: var(--p-indigo-700);
        --primary-700: var(--p-indigo-800);
        --accent-chart: var(--p-periwinkle-500);
        --bar-fill: var(--p-indigo-700);
        --link: var(--p-indigo-800);
        --focus: var(--p-indigo-700);

        /* Nama lama, dipertahankan untuk view yang masih memakainya */
        --navy: var(--p-indigo-700);
        --navy-2: var(--p-indigo-800);
        --blue: var(--p-indigo-600);
        --blue-600: var(--p-indigo-700);
        --blue-soft: rgba(91, 116, 216, 0.14);
        --mint: var(--p-periwinkle-500);
        --topbar-bg: var(--p-porcelain-100);

        /* Lapis 3: ukuran, radius, elevasi */
        --sidebar-w: 288px;
        --rail-w: 72px;
        --radius-shell: 28px;
        --radius-xl: 22px;
        --radius-lg: 18px;
        --radius-md: 14px;
        --radius-control: 12px;
        --radius-sm: 8px;
        --radius-pill: 999px;
        --shadow-card: none;
        --shadow-pop: 0 12px 28px rgba(15, 19, 34, 0.10);

        /* Status absensi (lolos kontras AA) */
        --st-hadir-bg: #E6F5EE;
        --st-hadir: #0B6B45;
        --st-izin-bg: #E8EDFB;
        --st-izin: #283C79;
        --st-sakit-bg: #FEF3C7;
        --st-sakit: #854D0E;
        --st-alpha-bg: #FCE8EC;
        --st-alpha: #A31639;
        --st-kosong-bg: #E5E7F0;
        --st-kosong-fg: #4A5064;

        --font: 'Plus Jakarta Sans', 'Figtree', system-ui, -apple-system, sans-serif;
    }

    [data-theme="dark"] {
        color-scheme: dark;
        --bg: #111524;
        --surface: #1A2035;
        --surface-2: #222A44;
        --surface-pill: #252E4C;
        --on-pill: #D5DDFF;
        --card-border: #2B3554;
        --ring-track: #252E4C;
        --chip-disc: #303B60;
        --hover-ink: rgba(255, 255, 255, 0.08);
        --text: #F1F3FA;
        --text-secondary: #C7CEE0;
        --muted: #9BA5BF;
        --line: #2B3554;
        --field-border: #6E7B9E;

        --brand-panel: #1E2952;
        --brand-rail: #384D9E;
        --brand-active-card: #4A65C9;
        --primary: #4A65C9;
        --primary-700: #3E54A0;
        --accent-chart: #6E87EA;
        --bar-fill: #3E54A0;
        --link: #A7B8FF;
        --focus: #A7B8FF;

        --navy: #1E2952;
        --navy-2: #161E3D;
        --blue: #6E87EA;
        --blue-600: #5B74D8;
        --blue-soft: rgba(110, 135, 234, 0.18);
        --mint: #6E87EA;
        --topbar-bg: #111524;
        --shadow-pop: 0 12px 28px rgba(0, 0, 0, 0.40);

        --st-hadir-bg: rgba(16, 185, 129, 0.16);
        --st-hadir: #6EE7B7;
        --st-izin-bg: rgba(110, 135, 234, 0.20);
        --st-izin: #BAC8FF;
        --st-sakit-bg: rgba(245, 158, 11, 0.18);
        --st-sakit: #FCD34D;
        --st-alpha-bg: rgba(244, 63, 94, 0.18);
        --st-alpha: #FDA4AF;
        --st-kosong-bg: #252E4C;
        --st-kosong-fg: #CBD5E1;
    }

    /* ---------- Dasar yang sama di semua halaman ---------- */
    * { -webkit-tap-highlight-color: transparent; }

    body {
        --bs-body-font-family: var(--font);
        font-family: var(--font);
        background: var(--bg);
        color: var(--text);
        -webkit-font-smoothing: antialiased;
    }

    h1, h2, h3, h4, h5, h6 { color: var(--text); font-weight: 700; letter-spacing: -0.01em; }

    ::selection { background: var(--blue-soft); }
    :focus-visible { outline: 3px solid var(--focus); outline-offset: 2px; }

    a[href], button:not(:disabled), summary, select, label[for],
    [role="button"], [role="tab"], input[type="checkbox"], input[type="radio"],
    input[type="submit"], input[type="button"] { cursor: pointer; }
    :disabled, [aria-disabled="true"] { cursor: not-allowed; }

    .tnum { font-variant-numeric: tabular-nums; }

    .skip-link {
        position: fixed; left: 12px; top: -64px; z-index: 2000;
        background: var(--text); color: var(--surface);
        padding: 10px 16px; border-radius: var(--radius-sm);
        font-weight: 600; text-decoration: none;
    }
    .skip-link:focus { top: 12px; color: var(--surface); }

    /* SweetAlert2 mengikuti token */
    .swal2-popup {
        background: var(--surface) !important;
        color: var(--text-secondary) !important;
        border-radius: var(--radius-xl) !important;
        font-family: var(--font) !important;
    }
    .swal2-title { color: var(--text) !important; font-size: 1.3rem !important; }
    .swal2-toast .swal2-title { font-size: .92rem !important; font-weight: 600 !important; line-height: 1.45 !important; }
    .swal2-html-container { color: var(--text-secondary) !important; font-size: .95rem !important; }
    .swal2-styled { border-radius: var(--radius-control) !important; font-weight: 600 !important; min-height: 44px; }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
    }
</style>
