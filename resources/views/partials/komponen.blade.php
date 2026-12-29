{{--
    Komponen bersama untuk semua halaman setelah login (design.md bagian 5).
    Warna selalu diambil dari partials/tokens, jangan tulis hex baru di sini.
--}}
<style>
    /* ---------- Selaraskan variabel Bootstrap dengan token ---------- */
    :root, [data-theme="dark"] {
        --bs-body-bg: var(--bg);
        --bs-body-color: var(--text-secondary);
        --bs-border-color: var(--line);
        --bs-link-color: var(--link);
        --bs-link-hover-color: var(--link);
        --bs-heading-color: var(--text);
        --bs-secondary-color: var(--muted);
        --bs-tertiary-bg: var(--surface-2);
        --bs-secondary-bg: var(--surface-2);
    }

    /* ---------- Kartu dan judul bagian ---------- */
    .ui-card {
        background: var(--surface);
        border: 1px solid var(--card-border);
        border-radius: var(--radius-xl);
        padding: 24px;
        min-width: 0;
    }
    .ui-card + .ui-card, .stack > * + * { margin-top: 24px; }
    .card-title { font-size: 1.08rem; line-height: 1.3; margin: 0; }
    .card-sub { font-size: .86rem; color: var(--muted); margin: 4px 0 0; }

    .section-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 8px 16px;
        margin-bottom: 12px;
    }
    .section-bar h2 { font-size: 1.08rem; line-height: 1.3; margin: 0; }
    .section-bar p { font-size: .82rem; color: var(--muted); margin: 2px 0 0; }
    .ui-card > .section-bar { margin-bottom: 18px; }

    .pill-filter {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 32px;
        padding: 5px 14px;
        border: 0;
        border-radius: var(--radius-pill);
        background: var(--surface-pill);
        color: var(--on-pill);
        font-size: .8rem;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: background-color .15s ease, color .15s ease;
    }
    a.pill-filter:hover, button.pill-filter:hover { background: var(--chip-disc); color: var(--on-pill); }
    .pill-filter.active, .pill-filter[aria-current="true"], .pill-filter[aria-pressed="true"] {
        background: var(--primary);
        color: #fff;
    }
    .pill-group { display: flex; flex-wrap: wrap; gap: 8px; }

    .link-subtle {
        color: var(--muted);
        font-size: .82rem;
        font-weight: 500;
        text-decoration: underline;
        text-underline-offset: 4px;
    }
    .link-subtle:hover { color: var(--link); }
    .link-strong {
        color: var(--link);
        font-weight: 600;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    /* ---------- Tombol ---------- */
    .btn-brand, .btn-ghost, .btn-soft, .btn-danger-soft {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 44px;
        padding: 9px 20px;
        border: 1.25px solid transparent;
        border-radius: var(--radius-control);
        font-family: inherit;
        font-size: .9rem;
        font-weight: 600;
        line-height: 1.3;
        text-align: center;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease;
    }
    .btn-brand { background: var(--primary); color: #fff; }
    .btn-brand:hover, .btn-brand:active { background: var(--primary-700); color: #fff; }
    .btn-ghost { background: transparent; border-color: var(--field-border); color: var(--text); }
    .btn-ghost:hover, .btn-ghost:active { background: var(--hover-ink); border-color: var(--text); color: var(--text); }
    .btn-soft { background: var(--surface-pill); color: var(--on-pill); }
    .btn-soft:hover, .btn-soft:active { background: var(--chip-disc); color: var(--on-pill); }
    .btn-danger-soft { background: var(--st-alpha-bg); color: var(--st-alpha); }
    .btn-danger-soft:hover, .btn-danger-soft:active { border-color: var(--st-alpha); color: var(--st-alpha); }
    :is(.btn-brand, .btn-ghost, .btn-soft, .btn-danger-soft):is(:disabled, [aria-disabled="true"]) { opacity: .55; }
    .btn-kecil { min-height: 38px; padding: 6px 14px; font-size: .82rem; }

    .icon-action {
        display: inline-grid;
        place-items: center;
        flex: none;
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 50%;
        background: transparent;
        color: var(--text);
        font-size: 1.1rem;
        text-decoration: none;
        transition: background-color .15s ease, color .15s ease;
    }
    .icon-action:hover { background: var(--hover-ink); color: var(--text); }
    .icon-action.is-danger { color: var(--st-alpha); }
    .icon-action.is-danger:hover { background: var(--st-alpha-bg); color: var(--st-alpha); }
    .aksi { display: flex; align-items: center; justify-content: flex-end; gap: 4px; }
    .aksi form { margin: 0; }

    /* ---------- Avatar ---------- */
    .avatar {
        position: relative;
        display: inline-grid;
        place-items: center;
        flex: none;
        width: var(--av, 44px);
        height: var(--av, 44px);
        border-radius: 50%;
        overflow: hidden;
        background: var(--surface-pill);
        color: var(--on-pill);
        font-size: calc(var(--av, 44px) * .34);
        font-weight: 700;
        line-height: 1;
    }
    .avatar img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .avatar + .avatar-teks, .avatar-teks { min-width: 0; }
    .identitas { display: flex; align-items: center; gap: 12px; min-width: 0; }
    .identitas strong, .nama { display: block; color: var(--text); font-weight: 600; font-size: .92rem; line-height: 1.35; overflow-wrap: anywhere; }
    .identitas small, .subnama { display: block; color: var(--muted); font-size: .8rem; line-height: 1.4; }

    /* ---------- Status dan label ---------- */
    .status-pill, .tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 12px;
        border-radius: var(--radius-pill);
        font-size: .76rem;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
        background: var(--st-kosong-bg);
        color: var(--st-kosong-fg);
    }
    .s-hadir { background: var(--st-hadir-bg); color: var(--st-hadir); }
    .s-izin  { background: var(--st-izin-bg);  color: var(--st-izin); }
    .s-sakit { background: var(--st-sakit-bg); color: var(--st-sakit); }
    .s-alpha { background: var(--st-alpha-bg); color: var(--st-alpha); }
    .tag { border-radius: var(--radius-sm); background: var(--surface-pill); color: var(--on-pill); padding: 3px 9px; }

    /* ---------- Baris kartu bertumpuk ---------- */
    .row-list { display: grid; gap: 12px; margin: 0; padding: 0; list-style: none; }
    .row-card {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        border: 1px solid var(--card-border);
        border-radius: var(--radius-lg);
        background: var(--surface);
        color: inherit;
        text-decoration: none;
        min-width: 0;
    }
    a.row-card { transition: box-shadow .15s ease; }
    a.row-card:hover { box-shadow: 0 6px 18px rgba(15, 19, 34, .05); }
    .row-card .isi { flex: 1; min-width: 0; }
    .row-card .isi strong { display: block; color: var(--text); font-weight: 600; font-size: .92rem; line-height: 1.35; overflow-wrap: anywhere; }
    .row-card .isi span { display: block; color: var(--muted); font-size: .8rem; line-height: 1.45; }
    .disc {
        display: inline-grid;
        place-items: center;
        flex: none;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        font-size: 1.1rem;
    }
    .disc:not([class*=" s-"]) { background: var(--surface-pill); color: var(--on-pill); }

    /* ---------- Keadaan kosong dan pemberitahuan ---------- */
    .empty-state {
        display: grid;
        justify-items: center;
        gap: 6px;
        padding: 28px 20px;
        border-radius: 16px;
        background: var(--surface-2);
        text-align: center;
    }
    .empty-state .bi { font-size: 24px; line-height: 1; color: var(--accent-chart); margin-bottom: 4px; }
    .empty-state strong { color: var(--text); font-weight: 600; font-size: .95rem; }
    .empty-state p { max-width: 46ch; margin: 0; color: var(--text-secondary); font-size: .88rem; }
    .empty-state :is(.btn-brand, .btn-ghost, .btn-soft, .link-strong) { margin-top: 10px; }
    .di-kanvas > .empty-state { background: var(--surface); border-radius: var(--radius-lg); }

    .alert-inline {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 20px;
        padding: 14px 18px;
        border-radius: var(--radius-md);
        background: var(--st-izin-bg);
        color: var(--st-izin);
        font-size: .9rem;
        line-height: 1.5;
    }
    .alert-inline .bi { font-size: 1.1rem; line-height: 1.35; flex: none; }
    .alert-inline strong { font-weight: 600; color: inherit; }
    .alert-inline ul { margin: 4px 0 0; padding-left: 18px; }
    .alert-inline a { color: inherit; font-weight: 600; text-underline-offset: 3px; }
    .alert-inline.is-error { background: var(--st-alpha-bg); color: var(--st-alpha); }
    .alert-inline.is-warning { background: var(--st-sakit-bg); color: var(--st-sakit); }
    .alert-inline.is-success { background: var(--st-hadir-bg); color: var(--st-hadir); }

    /* ---------- Formulir ---------- */
    .form-label { color: var(--text); font-size: .86rem; font-weight: 600; margin-bottom: 6px; }
    .form-text { color: var(--muted); font-size: .8rem; }
    .form-control, .form-select {
        min-height: 44px;
        padding: 9px 14px;
        border: 1.25px solid var(--field-border);
        border-radius: var(--radius-control);
        background-color: var(--surface);
        color: var(--text);
        font-size: .92rem;
        transition: border-color .15s ease;
    }
    .form-select { padding-right: 40px; }
    .form-control:hover, .form-select:hover { border-color: var(--text-secondary); }
    .form-control:focus, .form-select:focus {
        border-color: var(--focus);
        background-color: var(--surface);
        color: var(--text);
        box-shadow: none;
        outline: 3px solid var(--focus);
        outline-offset: 1px;
    }
    .form-control::placeholder { color: var(--muted); opacity: 1; }
    .form-control:disabled, .form-control[readonly], .form-select:disabled { background-color: var(--surface-2); color: var(--text-secondary); border-color: var(--line); }
    .form-control[type="file"] { padding: 9px 14px; }
    .form-control::file-selector-button {
        margin: -9px 14px -9px -14px; padding: 9px 14px;
        border: 0; background: var(--surface-pill); color: var(--on-pill); font-weight: 600;
    }
    .form-control:hover:not(:disabled):not([readonly])::file-selector-button { background: var(--chip-disc); }
    .form-check-input { width: 1.2em; height: 1.2em; border: 1.25px solid var(--field-border); background-color: var(--surface); }
    .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }
    .form-check-input:focus { box-shadow: none; }
    .form-switch .form-check-input { width: 2.4em; height: 1.35em; }
    .is-invalid, .was-validated :invalid { border-color: var(--st-alpha) !important; }
    .invalid-feedback, .text-salah { color: var(--st-alpha); font-size: .82rem; font-weight: 500; }
    .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 260px), 1fr)); gap: 18px 20px; }
    .form-grid .penuh { grid-column: 1 / -1; }
    .form-kaki { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 24px; }
    .form-lebar { max-width: 860px; }

    .toolbar { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; margin-bottom: 20px; }
    .toolbar .isian { flex: 1 1 190px; min-width: 0; }
    .toolbar .isian-lebar { flex: 2 1 260px; }
    .toolbar .tombol { display: flex; flex-wrap: wrap; gap: 8px; }

    /* ---------- Tabel ---------- */
    /* relative: menahan teks .visually-hidden di dalam tabel agar tidak melebarkan halaman */
    .table-responsive { position: relative; }
    .table a.nama { color: var(--text); font-weight: 600; text-decoration: underline; text-decoration-color: var(--field-border); text-underline-offset: 4px; }
    .table a.nama:hover { color: var(--link); text-decoration-color: currentColor; }
    .table {
        --bs-table-bg: transparent;
        --bs-table-color: var(--text-secondary);
        --bs-table-hover-bg: var(--hover-ink);
        --bs-table-hover-color: var(--text);
        margin: 0;
        border-color: var(--line);
        font-size: .9rem;
        vertical-align: middle;
    }
    .table thead th {
        padding: 11px 16px;
        border-bottom: 0;
        background: var(--surface-2);
        color: var(--text-secondary);
        font-size: .82rem;
        font-weight: 600;
        white-space: nowrap;
    }
    /* Menutup celah subpiksel antar kolom */
    .table thead th:not(:last-child) { box-shadow: 1px 0 0 var(--surface-2); }
    .table thead th:first-child { border-radius: 10px 0 0 10px; }
    .table thead th:last-child { border-radius: 0 10px 10px 0; }
    .table tbody td, .table tbody th { padding: 14px 16px; border-bottom: 1px solid var(--line); font-weight: 400; }
    .table tbody tr:last-child > * { border-bottom: 0; }
    .table tbody strong { color: var(--text); font-weight: 600; }
    .table .angka { text-align: right; font-variant-numeric: tabular-nums; }
    .kode { font-variant-numeric: tabular-nums; white-space: nowrap; }

    /* Di layar kecil tiap baris tabel menjadi kartu ringkas: judul di atas, status di pojok, sisanya berdampingan */
    @media (max-width: 767.98px) {
        .table-stack thead { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); }
        .table-stack, .table-stack tbody { display: block; width: 100%; }
        .table-stack tbody tr { position: relative; display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 10px 12px; padding: 16px 0; border-bottom: 1px solid var(--line); }
        .table-stack tbody tr:first-child { padding-top: 2px; }
        .table-stack tbody tr:last-child { border-bottom: 0; padding-bottom: 0; }
        .table.table-stack tbody td { display: block; grid-column: span 6; min-width: 0; padding: 0; border: 0; text-align: left; overflow-wrap: anywhere; }
        .table.table-stack tbody td[data-label] { grid-column: span 3; }
        .table.table-stack tbody td.angka { grid-column: span 2; }
        .table.table-stack:where(.kolom-3) tbody td[data-label] { grid-column: span 2; }
        .table.table-stack:where(.kolom-2) tbody td.angka[data-label] { grid-column: span 3; }
        .table.table-stack tbody td:is([data-label="Dosen"], [data-label="Materi"], [data-label="Kehadiran"], [data-label="Persentase"]) { grid-column: span 6; }
        .table.table-stack tbody td[data-label="Dosen"] { order: -1; margin-top: -6px; }
        .table-stack td[data-label="Dosen"]::before { content: none !important; }
        .table-stack td[data-label]::before { content: attr(data-label); display: block; margin-bottom: 1px; color: var(--muted); font-size: .76rem; font-weight: 500; line-height: 1.4; }
        /* Sel yang menjadi judul kartu */
        .table.table-stack tbody td[data-label="Mata kuliah"] { grid-column: span 6; order: -2; }
        .table.table-stack tbody td:is([data-label="Mahasiswa"], [data-label="Nama"]) { grid-column: span 6; order: -3; }
        .table.table-stack tbody td:first-child:not([data-label]) { order: -3; }
        .table-stack td:is([data-label="Mata kuliah"], [data-label="Nama"], [data-label="Mahasiswa"])::before { content: none; }
        .table-stack td:is(:first-child:not([data-label]), [data-label="Mata kuliah"], [data-label="Nama"], [data-label="Mahasiswa"]) > strong { font-size: .96rem; }
        .metric-strip { grid-template-columns: repeat(auto-fit, minmax(88px, 1fr)); gap: 16px 14px; }
        .metric-strip dd { font-size: 1.4rem; }
        /* Label status pindah ke pojok kanan atas */
        .table.table-stack tbody td:has(> .status-pill) { position: absolute; top: 16px; right: 0; }
        .table-stack tbody tr:first-child td:has(> .status-pill) { top: 2px; }
        .table-stack td:has(> .status-pill)::before { content: none; }
        .table-stack tr:has(> td > .status-pill) > td:is(:first-child:not([data-label]), [data-label="Mata kuliah"], [data-label="Nama"], [data-label="Mahasiswa"]) { padding-right: 96px !important; }
        .table-stack .aksi { justify-content: flex-start; margin-left: 0; }
        .table-stack .aksi:has(> .icon-action:first-child) { margin-left: -12px; }
        .table-stack .aksi:empty { display: none; }
    }

    .pagination { --bs-pagination-bg: transparent; margin: 0; gap: 4px; flex-wrap: wrap; }
    .page-link {
        min-width: 40px; min-height: 40px; display: grid; place-items: center;
        border: 0; border-radius: var(--radius-control) !important;
        background: transparent; color: var(--text-secondary); font-size: .86rem; font-weight: 600;
    }
    .page-link:hover { background: var(--surface-pill); color: var(--on-pill); }
    .page-link:focus { box-shadow: none; }
    .page-item.active .page-link { background: var(--primary); color: #fff; }
    .page-item.disabled .page-link { background: transparent; color: var(--muted); opacity: .6; }
    .halaman { margin-top: 20px; }
    .halaman nav p { color: var(--muted); font-size: .84rem; margin: 0; }

    /* ---------- Ringkasan angka dalam satu kartu ---------- */
    .metric-strip { display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 18px 24px; margin: 0; }
    .metric-strip > div { min-width: 0; }
    .metric-strip dt { color: var(--muted); font-size: .82rem; font-weight: 500; }
    .metric-strip dd { margin: 4px 0 0; color: var(--text); font-size: 1.6rem; font-weight: 700; line-height: 1.1; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }

    .def-list { display: grid; grid-template-columns: minmax(110px, auto) 1fr; gap: 10px 20px; margin: 0; font-size: .9rem; }
    .def-list dt { color: var(--muted); font-weight: 500; }
    .def-list dd { margin: 0; color: var(--text); overflow-wrap: anywhere; }

    /* Batang persentase datar, dipakai di statistik dan rekap */
    .meter { height: 8px; border-radius: 4px; background: var(--ring-track); overflow: hidden; }
    .meter > span { display: block; height: 100%; width: calc(var(--val) * 1%); background: var(--accent-chart); }

    /* Alas QR selalu putih supaya kamera mudah membaca, termasuk di mode gelap */
    .qr-pad { display: inline-block; padding: 18px; border-radius: 18px; background: #fff; line-height: 0; }

    /* Jadwal mingguan, satu bagian per hari */
    .hari + .hari { margin-top: 28px; }
    .jam { flex: none; width: 104px; color: var(--text); font-size: .9rem; font-weight: 600; font-variant-numeric: tabular-nums; }
    @media (max-width: 575.98px) { .baris-jadwal { flex-wrap: wrap; } .baris-jadwal .jam { width: 100%; } }

    .grid-kartu { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 290px), 1fr)); gap: 20px; }
    .grid-dua { display: grid; grid-template-columns: minmax(0, 1.8fr) minmax(280px, 1fr); gap: 24px; align-items: start; }
    .grid-dua > .ui-card + .ui-card { margin-top: 0; }
    @media (max-width: 1099.98px) { .grid-dua { grid-template-columns: minmax(0, 1fr); } }

    /* ---------- Dialog dan dropdown ---------- */
    .modal-content { border: 1px solid var(--card-border); border-radius: var(--radius-xl); background: var(--surface); box-shadow: var(--shadow-pop); }
    .modal-header, .modal-footer { border-color: var(--line); padding: 18px 24px; }
    .modal-body { padding: 24px; }
    .modal-title { font-size: 1.08rem; }
    .dropdown-menu-modern {
        min-width: 240px; padding: 8px;
        border: 1px solid var(--line); border-radius: var(--radius-md);
        background: var(--surface); box-shadow: var(--shadow-pop);
    }
    .dropdown-menu-modern .dropdown-item {
        display: flex; align-items: center; gap: 12px;
        min-height: 44px; padding: 8px 12px; border-radius: 10px;
        color: var(--text); font-size: .9rem; font-weight: 500;
    }
    .dropdown-menu-modern .dropdown-item:is(:hover, :active, .active) { background: var(--hover-ink); color: var(--text); }
    .dropdown-menu-modern .dropdown-item:focus-visible { outline-offset: -2px; }
    .dropdown-menu-modern .dropdown-divider { border-color: var(--line); }

    /* ---------- Pemilih status di absensi manual ---------- */
    .sx { position: relative; display: inline-block; width: 100%; min-width: 150px; }
    .sx-btn {
        display: flex; align-items: center; justify-content: space-between; gap: 8px;
        width: 100%; height: 44px; padding: 0 12px 0 14px;
        border: 1.25px solid transparent; border-radius: var(--radius-control);
        background: var(--st-kosong-bg); color: var(--st-kosong-fg);
        font-family: inherit; font-size: .86rem; font-weight: 600;
        transition: border-color .15s ease;
    }
    .sx-btn:hover { border-color: currentColor; }
    .sx-chev { width: 12px; height: 12px; flex: none; transition: transform .15s ease; }
    .sx.open .sx-chev { transform: rotate(180deg); }
    .sx-btn[data-s="hadir"] { background: var(--st-hadir-bg); color: var(--st-hadir); }
    .sx-btn[data-s="izin"]  { background: var(--st-izin-bg);  color: var(--st-izin); }
    .sx-btn[data-s="sakit"] { background: var(--st-sakit-bg); color: var(--st-sakit); }
    .sx-btn[data-s="alpha"] { background: var(--st-alpha-bg); color: var(--st-alpha); }
    .sx-menu {
        position: fixed; z-index: 1055; display: none; flex-direction: column; gap: 2px;
        padding: 6px; border: 1px solid var(--line); border-radius: var(--radius-control);
        background: var(--surface); box-shadow: var(--shadow-pop);
    }
    .sx-menu.show { display: flex; }
    .sx-opt {
        display: flex; align-items: center; gap: 10px;
        width: 100%; min-height: 44px; padding: 8px 12px;
        border: 0; border-radius: var(--radius-sm);
        background: transparent; color: var(--text);
        font-family: inherit; font-size: .86rem; font-weight: 500; text-align: left;
        transition: background-color .15s ease;
    }
    .sx-opt:hover, .sx-opt.active { background: var(--hover-ink); }
    .sx-opt.active { font-weight: 700; }
    .sx-opt:focus-visible { outline-offset: -3px; }
    .sx-opt .dot { width: 9px; height: 9px; border-radius: 50%; flex: none; background: var(--muted); }
    .sx-opt[data-s="hadir"] .dot { background: var(--st-hadir); }
    .sx-opt[data-s="izin"]  .dot { background: var(--st-izin); }
    .sx-opt[data-s="sakit"] .dot { background: var(--st-sakit); }
    .sx-opt[data-s="alpha"] .dot { background: var(--st-alpha); }

    @media (max-width: 991.98px) {
        .icon-action { width: 44px; height: 44px; }
        .btn-kecil { min-height: 44px; }
        a.pill-filter, button.pill-filter { min-height: 44px; padding: 5px 16px; }
        .page-link { min-width: 44px; min-height: 44px; }
        .section-bar .link-subtle, .empty-state .link-strong, .def-list .link-strong, .table a.nama { display: inline-flex; align-items: center; min-height: 44px; }
    }
    @media (max-width: 575.98px) {
        .ui-card { padding: 18px 16px; }
        .form-kaki > * { flex: 1 1 auto; }
    }
</style>
