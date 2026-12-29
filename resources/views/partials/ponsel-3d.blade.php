{{--
    Model 3D pembuka welcome: tangan memegang ponsel yang layarnya bisa diketuk.
    Gambar diam tampil lebih dulu, lalu kanvas 3D mengambil alih pada pose yang sama.
    Bila 3D tidak memungkinkan, gambar diam tetap dipakai dan petunjuknya tidak muncul.
--}}
@php $aset = request()->getBasePath() . '/aset/3d/'; @endphp
<style>
    .panggung { position: relative; width: 100%; max-width: 660px; aspect-ratio: 31 / 32; margin: -30px 0 0 auto; align-self: end; touch-action: pan-y; -webkit-user-select: none; user-select: none; }
    .panggung.is-siap { cursor: grab; }
    .panggung.is-siap.is-tombol { cursor: pointer; }
    .panggung.is-siap.is-tarik { cursor: grabbing; }
    .panggung-isi, .panggung-isi > * { position: absolute; inset: 0; width: 100%; height: 100%; }
    .panggung-isi img { -webkit-user-drag: none; }
    .panggung canvas { opacity: 0; }
    .panggung.is-siap canvas { opacity: 1; }
    .panggung.is-siap img { opacity: 0; transition: opacity .25s ease .1s; }
    .panggung .coret { position: absolute; overflow: visible; pointer-events: none; }
    .coret-kiri { left: 4%; top: 24%; width: 8%; height: auto; }
    .panggung:not(.is-siap) :is(.coba, .petunjuk) { display: none; }
    .coba { position: absolute; right: 2%; top: 13%; display: grid; justify-items: center; gap: 2px; min-width: 44px; min-height: 44px; padding: 6px 8px; border: 0; border-radius: var(--radius-control); background: none; color: var(--text); font-size: .95rem; font-weight: 600; line-height: 1.3; }
    .coba svg { width: 64px; height: auto; }
    .coba:hover:not(:disabled) { color: var(--link); }
    .coba:active:not(:disabled) { background: var(--hover-ink); }
    .coba:disabled { color: var(--text-secondary); }
    .petunjuk { position: absolute; left: 5%; bottom: 9%; max-width: 9.5em; margin: 0; color: var(--text-secondary); font-size: .9rem; font-weight: 500; line-height: 1.45; pointer-events: none; }
    @media (prefers-reduced-motion: no-preference) {
        .panggung-isi { animation: ponsel-masuk 1s cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes ponsel-masuk { from { opacity: 0; transform: translate(16%, 10%) rotate(15deg); } }
    }
    @media (max-width: 1199.98px) { .coba { top: 7%; right: 1%; max-width: 6.4em; font-size: .86rem; } .coba svg { width: 48px; } .petunjuk { left: 3%; max-width: 6.6em; font-size: .82rem; } }
    /* Rata kanan supaya potongan lengan jatuh tepat di tepi kartu */
    @media (max-width: 767.98px) { .panggung { max-width: 440px; margin-top: 6px; } }
</style>

<div class="panggung" id="panggung">
    <div class="panggung-isi">
        <img src="{{ $aset }}ponsel-absensi.webp" width="1240" height="1280" fetchpriority="high" draggable="false"
             alt="Model 3D tangan memegang ponsel. Layarnya berisi contoh aplikasi absensi: jadwal hari ini, presensi terakhir, dan tombol scan QR.">
        <canvas aria-hidden="true"></canvas>
    </div>
    <svg class="coret coret-kiri" viewBox="0 0 36 84" aria-hidden="true"><path d="M31 76C17 60 15 38 27 22M13 80C-5 56-3 28 11 4"/></svg>
    <button type="button" class="coba" id="btn-coba-scan">
        <svg class="coret" style="position: static" viewBox="0 0 64 60" aria-hidden="true"><path d="M58 54C62 22 40 4 8 10M19 2L7 11L18 22"/></svg>
        Coba contoh scan
    </button>
    <p class="petunjuk" aria-hidden="true">Ketuk layarnya, putar ponselnya</p>
    <p class="visually-hidden" role="status" id="kabar-scan"></p>
</div>

<script type="module">
    const { tenang, halus } = window.tigaD;
    const wadah = document.getElementById('panggung');
    const tombol = document.getElementById('btn-coba-scan');
    const kabar = document.getElementById('kabar-scan');
    const URL_MASUK = @json(auth()->check() ? $dasbor : route('mahasiswa.login'));

    async function mulai() {
        if (!window.tigaD.didukung()) return;
        const HALAMAN = ['beranda', 'jadwal', 'scan', 'hadir', 'statistik', 'profil'];
        const DIAM = { x: 0.03, y: -0.3 };
        const kini = { x: DIAM.x, y: DIAM.y }, laju = { y: 0 };
        let putar = 0, angguk = 0, dipegang = false, gulir = 0, tunjuk = { x: 0, y: 0 }, aksi = null;

        const { pustaka } = window.tigaD;
        const [p, { model }, ...lembarGambar] = await Promise.all([
            window.tigaD.panggung(wadah, wadah.querySelector('canvas'), {
                fov: 30, kunci: [-11, 16, 26], area: { left: -14, right: 14, top: 14, bottom: -22, near: 1, far: 70 },
                setiap(dt, t) {
                    if (aksi) aksi(t);
                    if (!dipegang) {
                        // Pegas: lemparan boleh berputar penuh, lalu selalu berhenti menghadap depan
                        const depan = Math.round((putar + laju.y * 0.22) / (Math.PI * 2)) * Math.PI * 2;
                        laju.y += ((depan - putar) * 20 - laju.y * 6.5) * dt;
                        putar += laju.y * dt; angguk += (0 - angguk) * (1 - Math.exp(-dt * 6));
                        if (tenang) { putar = 0; angguk = 0; laju.y = 0; }
                    }
                    const tuju = { x: DIAM.x + tunjuk.y * 0.12 + angguk, y: DIAM.y + tunjuk.x * 0.32 + gulir * 0.7 };
                    const ikut = tenang ? 1 : 1 - Math.exp(-dt * 7);
                    kini.x += (tuju.x - kini.x) * ikut; kini.y += (tuju.y - kini.y) * ikut;
                    poros.rotation.set(kini.x, kini.y + putar, 0);
                    return aksi || dipegang || Math.abs(tuju.x - kini.x) + Math.abs(tuju.y - kini.y) + Math.abs(laju.y) * 0.05 + Math.abs(Math.sin(putar / 2)) > 0.0008;
                },
            }),
            pustaka(), ...HALAMAN.map((h) => window.tigaD.gambar(`layar-${h}.webp`)),
        ]);
        const { THREE, adegan, kamera, perender } = p;
        const gambar = Object.fromEntries(HALAMAN.map((h, i) => [h, lembarGambar[i]]));
        kamera.position.set(0.7, -0.6, 37.5);
        kamera.lookAt(0.7, -1.35, 0);

        // Layar ponsel digambar di kanvas 2D supaya bisa berganti halaman
        const lembar = Object.assign(document.createElement('canvas'), { width: 750, height: 1614 });
        const c = lembar.getContext('2d');
        const tekstur = new THREE.CanvasTexture(lembar);
        tekstur.colorSpace = THREE.SRGBColorSpace; tekstur.flipY = false; tekstur.anisotropy = perender.capabilities.getMaxAnisotropy();
        let halaman = 'beranda', sebelum = 'beranda';
        function gambarLayar({ ke = halaman, geser = 0, arah = 1, garis = null, riak = null } = {}) {
            c.drawImage(gambar[halaman], -geser * 750 * arah, 0, 750, 1614);
            if (geser > 0) c.drawImage(gambar[ke], (1 - geser) * 750 * arah, 0, 750, 1614);
            c.fillStyle = '#F2672A';
            if (garis !== null) { c.beginPath(); c.roundRect(69, 492 + garis * 480, 612, 18, 9); c.fill(); }
            if (riak) { c.globalAlpha = 0.45 * (1 - riak.n); c.fillStyle = halaman === 'beranda' || halaman === 'jadwal' ? '#4A65C9' : '#FFFFFF'; c.beginPath(); c.arc(riak.x, riak.y, 30 + riak.n * 110, 0, Math.PI * 2); c.fill(); c.globalAlpha = 1; }
            tekstur.needsUpdate = true;
        }
        gambarLayar();

        const benda = await model('ponsel-absensi.glb');
        let kaca; const semua = [];
        benda.traverse((o) => {
            if (!o.isMesh) return; semua.push(o);
            if (o.material.name === 'layar') { o.material = new THREE.MeshBasicMaterial({ map: tekstur, toneMapped: false }); kaca = o; }
            else { o.castShadow = o.material.name !== 'kaca'; o.receiveShadow = true; }
        });
        // Bayangan jari jatuh di lapisan bening di atas layar
        const bayang = new THREE.Mesh(kaca.geometry, new THREE.ShadowMaterial({ opacity: 0.28 }));
        bayang.position.copy(kaca.position).add(new THREE.Vector3(0, 0, 0.02)); bayang.receiveShadow = true; kaca.parent.add(bayang);
        const poros = new THREE.Group(); poros.add(benda); adegan.add(poros);

        /* ---------- Aplikasi contoh di layar: daerah yang bisa diketuk per halaman, dalam satuan gambar 250 x 538 ---------- */
        const URUT = ['beranda', 'jadwal', 'scan', 'hadir', 'statistik', 'profil'];
        const BAWAH = [[0, 473, 54, 65, 'beranda'], [54, 473, 47, 65, 'jadwal'], [101, 473, 48, 65, 'scan'], [149, 473, 47, 65, 'statistik'], [196, 473, 54, 65, 'profil']];
        const DAERAH = {
            beranda: [[151, 36, 86, 30, 'profil'], [15, 203, 126, 122, 'scan'], [151, 203, 99, 122, 'jadwal'], [15, 363, 220, 100, 'statistik'], ...BAWAH],
            jadwal: [[15, 143, 220, 70, 'scan'], ...BAWAH], statistik: BAWAH, profil: [[31, 279, 188, 46, 'masuk'], ...BAWAH],
            scan: [[65, 411, 120, 42, 'batal']], hadir: [[55, 437, 140, 42, 'statistik']],
        };
        const cariDaerah = (uv) => { const x = uv.x * 250, y = uv.y * 538; return DAERAH[halaman].find(([a, b, l, t]) => x >= a && x <= a + l && y >= b && y <= b + t)?.[4]; };
        const diLayar = (e) => { const k = p.kena(e, semua); return k && k.object === kaca ? k.uv : null; };

        function pindah(ke, titik, usai) {
            const awalan = halaman, arah = URUT.indexOf(ke) >= URUT.indexOf(awalan) ? 1 : -1; let mulaiT = 0;
            aksi = (t) => {
                mulaiT ||= t; const s = (t - mulaiT) / 1000 - (titik ? 0.16 : 0);
                if (s < 0) return gambarLayar({ riak: { x: titik.x * 750, y: titik.y * 1614, n: 1 + s / 0.16 } });
                const g = tenang ? 1 : halus(s / 0.32);
                if (g < 1) return gambarLayar({ ke, geser: g, arah });
                sebelum = awalan; halaman = ke; aksi = null; gambarLayar(); usai?.();
            };
            p.bangun();
        }
        function pindai(usai) {
            let mulaiT = 0; kabar.textContent = 'Contoh: memindai QR.';
            aksi = (t) => {
                mulaiT ||= t; const s = (t - mulaiT) / 1000;
                gambarLayar({ garis: tenang ? 0.5 : 0.5 - 0.5 * Math.cos(s / 1.6 * Math.PI * 3) });
                if (s > 1.6) pindah('hadir', null, () => { kabar.textContent = 'Contoh: QR terbaca, kamu hadir.'; if (!tenang) laju.y += 2.6; usai?.(); });
            };
            p.bangun();
        }
        function buka(tujuan, titik) {
            if (aksi && halaman !== 'scan') return;
            if (tujuan === 'masuk') { location.href = URL_MASUK; return; }
            if (tujuan === 'batal') return pindah(sebelum === 'scan' || sebelum === 'hadir' ? 'beranda' : sebelum, titik);
            if (tujuan === halaman) return;
            pindah(tujuan, titik, tujuan === 'scan' ? () => pindai() : null);
        }
        function contoh() {
            if (tombol.disabled) return; tombol.disabled = true;
            const jalan = () => pindah('scan', { x: 0.5, y: 0.933 }, () => pindai(() => {
                let mulaiT = 0; aksi = (t) => { mulaiT ||= t; if (t - mulaiT > 1700) { aksi = null; pindah('beranda', null, () => { tombol.disabled = false; }); } }; p.bangun();
            }));
            if (halaman === 'beranda') jalan(); else { aksi = null; pindah('beranda', null, jalan); }
        }

        window.tigaD.sentuh(wadah, {
            tarik(dx, dy, dt) { dipegang = true; putar += dx * 0.011; laju.y = laju.y * 0.6 + dx * 0.011 / dt * 0.4; angguk = Math.max(-0.5, Math.min(0.5, angguk + dy * 0.006)); p.bangun(); },
            lepas(cepat) { dipegang = false; laju.y = cepat ? Math.max(-14, Math.min(14, laju.y)) : 0; p.bangun(); },
            ketuk(e) {
                const uv = diLayar(e); if (!uv || tombol.disabled) return;
                const tujuan = cariDaerah(uv);
                if (tujuan) { if (!tenang) { laju.y += (uv.x - 0.5) * 1.4; angguk += (uv.y - 0.5) * 0.12; } buka(tujuan, { x: uv.x, y: uv.y }); }
            },
            arah(e) { if (e.pointerType !== 'mouse') return; const uv = diLayar(e); wadah.classList.toggle('is-tombol', !!uv && !!cariDaerah(uv)); },
        });
        if (!tenang && matchMedia('(pointer: fine)').matches) addEventListener('pointermove', (e) => {
            if (dipegang) return; tunjuk = { x: e.clientX / innerWidth * 2 - 1, y: e.clientY / innerHeight * 2 - 1 }; p.bangun();
        }, { passive: true });
        if (!tenang) addEventListener('scroll', () => { gulir = Math.min(1, scrollY / innerHeight); p.bangun(); }, { passive: true });
        tombol.addEventListener('click', contoh);

        await p.pasang();
        if (!tenang) setTimeout(() => { if (halaman === 'beranda' && !aksi) contoh(); }, 900);
    }

    const siapkan = () => mulai().catch((e) => console.warn('Ponsel 3D tidak dimuat, gambar diam dipakai.', e));
    if (document.readyState === 'complete') siapkan(); else addEventListener('load', siapkan, { once: true });
</script>
