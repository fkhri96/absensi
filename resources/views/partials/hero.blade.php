{{-- Kartu dua warna, motif yang sama dengan sidebar. Dipakai di dashboard. --}}
<style>
    :root { --hero-sisi: var(--p-indigo-600); }
    [data-theme="dark"] { --hero-sisi: #384D9E; }

    .hero { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(250px, 1fr); border-radius: var(--radius-shell); background: var(--brand-panel); color: #fff; overflow: hidden; }
    .hero :focus-visible { outline-color: #fff; }
    .hero-isi { align-self: center; padding: 34px 32px; }
    .hero h1 { margin: 0 0 10px; color: #fff; font-size: 1.85rem; line-height: 1.18; letter-spacing: -.025em; overflow-wrap: anywhere; }
    .hero-isi > p { max-width: 50ch; margin: 0; color: #E6EAF9; font-size: .95rem; line-height: 1.6; }
    .hero-aksi { display: flex; flex-wrap: wrap; align-items: center; gap: 12px 22px; margin-top: 22px; }
    .btn-putih {
        display: inline-flex; align-items: center; justify-content: center; gap: 9px; min-height: 46px; padding: 10px 20px;
        border: 0; border-radius: var(--radius-control); background: #fff; color: var(--p-indigo-800);
        font-family: inherit; font-size: .9rem; font-weight: 600; line-height: 1.25; text-decoration: none; transition: background-color .15s ease;
    }
    .btn-putih:hover { background: var(--p-periwinkle-100); color: var(--p-indigo-800); }
    .btn-putih:active { background: #CDD4E8; }
    .hero-tautan { display: inline-flex; align-items: center; min-height: 44px; color: #fff; font-size: .9rem; font-weight: 600; text-decoration-color: rgba(255, 255, 255, .55); text-underline-offset: 5px; }
    .hero-tautan:hover { color: #fff; text-decoration-color: #fff; }

    .hero-sisi { display: grid; align-content: center; gap: 16px; padding: 30px 28px; border-radius: var(--radius-shell) 0 0 var(--radius-shell); background: var(--hero-sisi); }
    .hero-judul { margin: 0; color: #fff; font-size: 1.05rem; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
    .hero-ket { margin: 4px 0 0; color: #fff; font-size: .85rem; line-height: 1.5; }

    @media (max-width: 767.98px) {
        .hero { grid-template-columns: minmax(0, 1fr); border-radius: var(--radius-xl); }
        .hero-isi { padding: 26px 20px; }
        .hero h1 { font-size: 1.5rem; }
        .hero-sisi { padding: 24px 20px; border-radius: var(--radius-shell) var(--radius-shell) 0 0; }
    }
</style>
