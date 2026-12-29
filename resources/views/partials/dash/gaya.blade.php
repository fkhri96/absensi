@include('partials.hero')
{{--
    Gaya khusus dashboard. Palet dan komponen dari design.md 5.4 sampai 5.7.
    Kartu sapaan ada di partials/hero.
--}}
<style>
    :root {
        /* Warna status untuk grafik, urutannya lolos uji buta warna */
        --grafik-hadir: #178A5C;
        --grafik-izin: #5B74D8;
        --grafik-sakit: #C77A0A;
        --grafik-alpha: #CF3759;
        --grafik-alas: var(--p-periwinkle-100);
    }
    [data-theme="dark"] {
        --grafik-hadir: #2FA876;
        --grafik-izin: #6E87EA;
        --grafik-sakit: #C98A1E;
        --grafik-alpha: #E0607C;
        --grafik-alas: #2B3554;
        --bar-fill: #6E87EA;
    }

    .dash { display: grid; grid-template-columns: minmax(0, 1fr) minmax(300px, 344px); gap: 24px; align-items: start; }
    .dash-utama, .dash-rail { display: grid; gap: 24px; min-width: 0; }
    .dash-dua { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 24px; }
    .dash section { min-width: 0; }
    .dash .ui-card + .ui-card { margin-top: 0; }
    .dash .section-bar h2 { font-size: 1.12rem; letter-spacing: -.015em; }

    /* ---------- Isi blok kanan kartu sapaan ---------- */
    .hero-angka { display: flex; align-items: center; gap: 14px; margin: 0; color: #fff; font-size: .9rem; font-weight: 500; line-height: 1.35; }
    .hero-angka b { font-size: 3.1rem; font-weight: 700; line-height: .95; letter-spacing: -.04em; font-variant-numeric: tabular-nums; }
    .hero-angka span { max-width: 14ch; }
    .hero-rinci { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; margin: 0; padding-top: 16px; border-top: 1px solid rgba(255, 255, 255, .28); }
    .hero-rinci dt { color: #fff; font-size: .8rem; font-weight: 500; }
    .hero-rinci dd { margin: 2px 0 0; color: #fff; font-size: 1.15rem; font-weight: 700; font-variant-numeric: tabular-nums; }

    /* Bingkai pemindai mahasiswa */
    .pemindai { display: flex; align-items: center; gap: 18px; }
    .pemindai-bingkai { position: relative; display: grid; place-items: center; flex: none; width: 84px; height: 84px; color: #fff; font-size: 38px; line-height: 1; }
    .pemindai-bingkai svg { position: absolute; inset: 0; }
    .gps-baris { display: flex; flex-wrap: wrap; align-items: center; gap: 6px 14px; padding-top: 14px; border-top: 1px solid rgba(255, 255, 255, .28); }
    .gps-baris button { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0; border: 0; background: transparent; color: #fff; font-family: inherit; font-size: .86rem; font-weight: 600; text-decoration: underline; text-decoration-color: rgba(255, 255, 255, .55); text-underline-offset: 5px; }
    .gps-baris button:hover { text-decoration-color: #fff; }
    .gps-baris button:disabled { opacity: .7; }
    .gps-baris output { color: #fff; font-size: .82rem; line-height: 1.45; }

    /* ---------- Angka utama di kartu grafik ---------- */
    .sorot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 24px; margin-bottom: 26px; }
    .sorot-angka { display: flex; align-items: center; gap: 16px; min-width: 0; }
    .sorot-angka b { color: var(--text); font-size: 3rem; font-weight: 700; line-height: 1; letter-spacing: -.04em; font-variant-numeric: tabular-nums; }
    .sorot-angka span { max-width: 26ch; color: var(--text-secondary); font-size: .86rem; line-height: 1.45; }

    /* ---------- Batang per bulan ---------- */
    .batang { --tinggi: 156px; --atas: 28px; position: relative; padding-left: 48px; }
    .batang-sumbu span { position: absolute; left: 0; width: 40px; color: var(--muted); font-size: .74rem; line-height: 1; text-align: right; transform: translateY(-50%); font-variant-numeric: tabular-nums; }
    .batang-batas { position: absolute; left: 48px; right: 0; z-index: 1; border-top: 1.5px dashed var(--text); pointer-events: none; }
    .batang-sumbu .is-batas { color: var(--text); font-weight: 700; }
    .batang-kolom { display: grid; grid-template-columns: repeat(var(--kolom), minmax(0, 1fr)); margin: 0; padding: 0; list-style: none; }
    .batang-kolom li { display: grid; grid-template-rows: var(--atas) var(--tinggi) auto; justify-items: center; min-width: 0; text-align: center; }
    .batang-nilai { color: var(--text); font-size: .84rem; font-weight: 700; line-height: 1.2; font-variant-numeric: tabular-nums; }
    .batang-alas { display: flex; align-items: flex-end; width: 28px; height: 100%; border-radius: 8px; background: var(--grafik-alas); overflow: hidden; }
    .batang-isi { width: 100%; height: calc(var(--val) * 1%); border-radius: 4px 4px 0 0; background: var(--bar-fill); }
    .batang-label { margin-top: 10px; color: var(--text); font-size: .8rem; font-weight: 500; line-height: 1.35; }
    .batang-label small { display: block; color: var(--muted); font-size: .74rem; font-weight: 400; font-variant-numeric: tabular-nums; }
    .batang-ket { display: flex; align-items: center; gap: 10px; margin: 18px 0 0; color: var(--text-secondary); font-size: .8rem; }
    .batang-ket::before { content: ""; flex: none; width: 24px; border-top: 1.5px dashed var(--text); }

    /* ---------- Peringkat mendatar, untuk nama yang panjang ---------- */
    .peringkat { display: grid; gap: 20px; margin: 0; padding: 0; list-style: none; }
    .peringkat-atas { display: flex; align-items: baseline; justify-content: space-between; gap: 16px; margin-bottom: 8px; }
    .peringkat-atas strong { min-width: 0; color: var(--text); font-size: .92rem; font-weight: 600; line-height: 1.35; overflow-wrap: anywhere; }
    .peringkat-atas b { flex: none; color: var(--text); font-size: 1.1rem; font-weight: 700; letter-spacing: -.01em; font-variant-numeric: tabular-nums; }
    .peringkat small { display: block; margin-top: 7px; color: var(--muted); font-size: .8rem; font-variant-numeric: tabular-nums; }
    .dash .meter { height: 10px; border-radius: 5px; background: var(--grafik-alas); }
    .dash .meter > span { border-radius: 0 4px 4px 0; background: var(--bar-fill); }

    /* ---------- Cincin komposisi status ---------- */
    .cincin-wadah { display: grid; grid-template-columns: 148px minmax(0, 1fr); align-items: center; gap: 24px; }
    .cincin { position: relative; display: grid; place-items: center; width: 148px; height: 148px; }
    .cincin svg { position: absolute; inset: 0; transform: rotate(-90deg); }
    .cincin circle { fill: none; stroke-width: 18; }
    .cincin-tengah { color: var(--muted); font-size: .78rem; line-height: 1.3; text-align: center; }
    .cincin-tengah b { display: block; color: var(--text); font-size: 1.75rem; font-weight: 700; line-height: 1.1; letter-spacing: -.03em; font-variant-numeric: tabular-nums; }
    .cincin-legenda { display: grid; margin: 0; padding: 0; list-style: none; }
    .cincin-legenda li { position: relative; display: grid; grid-template-columns: 12px minmax(0, 1fr) auto; align-items: center; gap: 10px; padding: 9px 0; color: var(--text); font-size: .88rem; font-weight: 500; }
    .cincin-legenda li + li { border-top: 1px solid var(--line); }
    .cincin-legenda i { width: 12px; height: 12px; border-radius: 4px; }
    .cincin-legenda b { font-weight: 700; font-variant-numeric: tabular-nums; }
    .cincin-legenda small { display: block; color: var(--muted); font-size: .78rem; font-weight: 400; line-height: 1.35; font-variant-numeric: tabular-nums; }

    /* ---------- Donat per mata kuliah ---------- */
    .donat-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 26px 24px; margin: 0; padding: 0; list-style: none; }
    .donat-grid li { display: grid; grid-template-columns: 92px minmax(0, 1fr); align-items: center; gap: 16px; min-width: 0; }
    .donat { position: relative; display: grid; place-items: center; width: 92px; height: 92px; }
    .donat svg { position: absolute; inset: 0; transform: rotate(-90deg); overflow: visible; }
    .donat circle { fill: none; stroke-width: 7; }
    .donat .alas { stroke: var(--grafik-alas); }
    .donat .nilai { stroke: var(--bar-fill); stroke-dasharray: 175.93; stroke-dashoffset: calc(175.93 * (1 - var(--pct) / 100)); }
    .donat.is-kurang .nilai { stroke: var(--grafik-alpha); }
    .donat .batas { stroke: var(--text); stroke-width: 1.75; }
    .donat b { color: var(--text); font-size: 1.1rem; font-weight: 700; line-height: 1; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
    .donat-label { color: var(--text); font-size: .86rem; font-weight: 600; line-height: 1.35; overflow-wrap: anywhere; }
    .donat-label small { display: block; margin-top: 3px; color: var(--muted); font-size: .78rem; font-weight: 400; font-variant-numeric: tabular-nums; }
    .donat-label small.is-kurang { color: var(--st-alpha); font-weight: 600; }

    /* ---------- Tabel kelas dosen ---------- */
    .kelas-ukur { display: grid; grid-template-columns: minmax(72px, 1fr) auto; align-items: center; gap: 12px; min-width: 150px; }
    .kelas-ukur b { min-width: 46px; color: var(--text); font-size: .92rem; font-weight: 700; text-align: right; font-variant-numeric: tabular-nums; }
    .kelas-ukur span.jumlah { color: var(--text-secondary); font-size: .84rem; font-variant-numeric: tabular-nums; white-space: nowrap; }

    /* ---------- Data master ---------- */
    .modul { display: grid; grid-template-columns: repeat(auto-fit, minmax(104px, 1fr)); gap: 6px; margin: 0 -12px -8px; padding: 0; list-style: none; }
    .modul a { display: block; height: 100%; padding: 12px; border-radius: var(--radius-md); color: var(--text); text-decoration: none; transition: background-color .15s ease; }
    .modul a:hover { background: var(--hover-ink); color: var(--text); }
    .modul .bi { color: var(--link); font-size: 20px; line-height: 1; }
    .modul b { display: block; margin-top: 12px; font-size: 1.6rem; font-weight: 700; line-height: 1.1; letter-spacing: -.03em; font-variant-numeric: tabular-nums; }
    .modul span { display: block; margin-top: 3px; color: var(--text-secondary); font-size: .84rem; line-height: 1.35; }

    .dua-kolom { grid-template-columns: repeat(auto-fit, minmax(min(100%, 290px), 1fr)); }

    /* ---------- Linimasa jadwal ---------- */
    .calendar-card { padding: 24px 20px; }
    .calendar-kepala { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .timeline { display: grid; gap: 12px; margin: 0; padding: 0; list-style: none; }
    .timeline > li { display: grid; grid-template-columns: 44px minmax(0, 1fr); column-gap: 12px; align-items: stretch; }
    .timeline time { padding-top: 15px; color: var(--text-secondary); font-size: .8rem; font-weight: 600; font-variant-numeric: tabular-nums; }
    .slot-card { padding: 13px 16px; border-radius: var(--radius-md); background: var(--surface-2); color: inherit; }
    .slot-card strong { display: block; color: var(--text); font-size: .9rem; font-weight: 600; line-height: 1.35; overflow-wrap: anywhere; }
    .slot-card span { display: block; margin-top: 2px; color: var(--text-secondary); font-size: .8rem; line-height: 1.45; font-variant-numeric: tabular-nums; }
    .slot-card.is-active { background: var(--brand-active-card); }
    .slot-card.is-active strong, .slot-card.is-active span { color: #fff; }
    .slot-card.is-lewat { background: transparent; box-shadow: inset 0 0 0 1px var(--line); }
    .slot-tautan { display: inline-flex; align-items: center; gap: 7px; min-height: 30px; margin-top: 4px; color: var(--link); font-size: .82rem; font-weight: 600; text-underline-offset: 4px; }
    .slot-tautan:hover { color: var(--link); }
    .slot-card.is-active .slot-tautan { color: #fff; }
    .slot-card.is-active :focus-visible { outline-color: #fff; }
    .timeline > li.timeline-now { align-items: center; }
    .timeline-now time { padding: 0; color: var(--text); font-weight: 700; }
    .timeline-now i { position: relative; display: block; border-top: 1.5px dashed var(--text); }
    .timeline-now i::before { content: ""; position: absolute; left: 0; top: -4px; width: 7px; height: 7px; border-radius: 50%; background: var(--text); }

    @media (max-width: 1439.98px) {
        [data-navbar="besar"] .donat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 1279.98px) {
        .dash { grid-template-columns: minmax(0, 1fr); }
        .dash-rail { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start; }
    }
    @media (max-width: 767.98px) {
        .dash, .dash-utama, .dash-rail, .dash-dua { gap: 20px; }
        .donat-grid, [data-navbar="besar"] .donat-grid { grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); }
        .dash-rail, .dash-dua { grid-template-columns: minmax(0, 1fr); }
        .sorot-angka b, .hero-angka b { font-size: 2.5rem; }
        .batang { padding-left: 40px; }
        .batang-batas { left: 40px; }
        .batang-sumbu span { width: 34px; }
        .batang-alas { width: 24px; }
        .slot-tautan { min-height: 44px; margin-top: 0; }
        .kelas-ukur { width: 100%; }
    }
    @media (max-width: 420px) {
        .cincin-wadah { grid-template-columns: minmax(0, 1fr); justify-items: center; }
        .cincin-legenda { width: 100%; }
        .batang-nilai { font-size: .76rem; }
    }
</style>
