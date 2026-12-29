{{--
    Ruang kelas 3D di welcome: ketuk mahasiswa untuk mencatat kehadirannya, atau pilih langkahnya.
    Baru dimuat saat bagian ini mendekati layar. Tanpa 3D yang tampil gambar diam dan ketiga langkahnya.
--}}
@php $aset = request()->getBasePath() . '/aset/3d/'; @endphp
<style>
    .kelas { display: grid; grid-template-columns: minmax(270px, 1fr) minmax(0, 2.5fr); align-items: center; gap: 0 20px; }
    .kelas-langkah { display: grid; gap: 8px; margin: 0; padding: 0; list-style: none; }
    .langkah-btn { display: grid; grid-template-columns: 84px minmax(0, 1fr); align-items: center; gap: 14px; width: 100%; min-height: 104px; padding: 10px 18px 10px 10px; border: 0; border-radius: var(--radius-xl); background: transparent; color: var(--text); text-align: left; transition: background .15s ease; }
    .langkah-btn img { display: block; width: 84px; height: auto; }
    .langkah-btn strong { display: block; font-size: 1.08rem; font-weight: 700; line-height: 1.3; }
    .langkah-btn small { display: block; margin-top: 4px; color: var(--text-secondary); font-size: .92rem; line-height: 1.5; }
    .langkah-btn:disabled { cursor: default; }
    .langkah-btn:hover:not(:disabled) { background: var(--hover-ink); }
    .langkah-btn[aria-pressed="true"] { background: var(--surface); }
    .kelas-panggung { position: relative; aspect-ratio: 4 / 3; touch-action: pan-y; -webkit-user-select: none; user-select: none; }
    .kelas-panggung > :is(img, canvas) { position: absolute; inset: 0; width: 100%; height: 100%; }
    .kelas-panggung img { object-fit: contain; -webkit-user-drag: none; }
    .kelas-panggung canvas { border-radius: 28px; opacity: 0; }
    .kelas-panggung.is-siap { cursor: grab; }
    .kelas-panggung.is-siap.is-tombol { cursor: pointer; }
    .kelas-panggung.is-siap.is-tarik { cursor: grabbing; }
    .kelas-panggung.is-siap canvas { opacity: 1; }
    .kelas-panggung.is-siap img { opacity: 0; transition: opacity .25s ease .1s; }
    .kelas-kaki { grid-column: 2; display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 8px 18px; min-height: 48px; }
    .kelas-kaki p { margin: 0; color: var(--text-secondary); font-size: .96rem; font-variant-numeric: tabular-nums; }
    .kelas-kaki strong { color: var(--text); }
    .kelas:not(.is-hidup) .kelas-kaki { visibility: hidden; }
    @media (max-width: 991.98px) {
        .kelas { grid-template-columns: minmax(0, 1fr); gap: 4px; }
        .kelas-langkah { order: 3; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-top: 10px; }
        .langkah-btn { grid-template-columns: minmax(0, 1fr); justify-items: center; align-content: start; gap: 6px; height: 100%; padding: 12px 10px 16px; text-align: center; }
        .kelas-kaki { grid-column: 1; }
    }
    @media (max-width: 767.98px) {
        /* Kelas dibuat selebar layar supaya mahasiswanya cukup besar untuk diketuk */
        .kelas-panggung { margin-inline: -16px; aspect-ratio: 1 / .88; }
        .kelas-langkah { grid-template-columns: minmax(0, 1fr); gap: 4px; }
        .langkah-btn { grid-template-columns: 72px minmax(0, 1fr); justify-items: start; align-content: center; gap: 12px; min-height: 84px; padding: 8px 16px 8px 8px; text-align: left; }
        .langkah-btn img { width: 72px; }
    }
</style>

<div class="kelas" id="kelas">
    <ol class="kelas-langkah">
        @foreach([
            ['laptop', 'Dosen menampilkan QR', 'QR hanya berlaku selama sesi dibuka.'],
            ['pindai', 'Kamu scan', 'Lewat browser ponsel, tanpa pasang aplikasi.'],
            ['daftar', 'Kehadiran tercatat', 'Riwayat dan persentasenya bisa kamu cek kapan saja.'],
        ] as $i => [$gambar, $judul, $isi])
            <li>
                <button type="button" class="langkah-btn" data-langkah="{{ $i + 1 }}" aria-pressed="false" disabled>
                    <img src="{{ $aset }}langkah-{{ $gambar }}.webp" width="760" height="640" loading="lazy" alt="">
                    <span><strong>{{ $judul }}</strong><small>{{ $isi }}</small></span>
                </button>
            </li>
        @endforeach
    </ol>
    <div class="kelas-panggung" id="kelas-panggung">
        <img src="{{ $aset }}kelas-absensi.webp" width="1600" height="1200" loading="lazy" draggable="false"
             alt="Model 3D ruang kelas: dosen berdiri di samping layar proyektor, enam mahasiswa duduk memegang ponsel.">
        <canvas aria-hidden="true"></canvas>
    </div>
    <div class="kelas-kaki">
        <p role="status" id="kelas-kabar">Ketuk mahasiswa di kelas ini untuk mencatat kehadirannya.</p>
        <button type="button" class="tautan" id="kelas-ulang" hidden>Ulangi</button>
    </div>
</div>

<script type="module">
    const { tenang, halus } = window.tigaD;
    const bagian = document.getElementById('kelas');
    const wadah = document.getElementById('kelas-panggung');
    const kabar = document.getElementById('kelas-kabar');
    const ulang = document.getElementById('kelas-ulang');
    const langkah = [...bagian.querySelectorAll('.langkah-btn')];

    async function mulai() {
        if (!window.tigaD.didukung()) return;
        const { THREE, model } = await window.tigaD.pustaka();
        const v = (x, y, z) => new THREE.Vector3(x, y, z);
        // Sudut pandang: titik yang dilihat, arah kamera, dan jarak pada bidang 4:3
        const PANDANG = {
            0: { ke: v(0.1, 2.5, -0.3), putar: 0.47, naik: 0.42, jauh: 46 },
            1: { ke: v(-0.6, 4.0, -5.0), putar: 0.24, naik: 0.2, jauh: 33 },
            2: { ke: v(2.6, 3.5, -2.6), putar: 0.55, naik: 0.3, jauh: 24 },
            3: { ke: v(0.1, 2.9, -0.6), putar: 0.34, naik: 0.4, jauh: 45 },
        };
        const mata = { ke: PANDANG[0].ke.clone(), putar: PANDANG[0].putar, naik: PANDANG[0].naik, jauh: PANDANG[0].jauh };
        let pilih = 0, geserX = 0, geserY = 0, dipegang = false, kali = 1, tugas = [];

        const p = await window.tigaD.panggung(wadah, wadah.querySelector('canvas'), {
            fov: 24.6, kunci: [12, 26, 22], area: { left: -17, right: 17, top: 17, bottom: -17, near: 1, far: 80 },
            setiap(dt, t) {
                // Antrean baru lebih dulu, karena tugas yang selesai bisa menambah tugas lanjutan
                const antre = tugas; tugas = [];
                for (const f of antre) if (f(t) !== false) tugas.push(f);
                const a = PANDANG[pilih], ikut = tenang ? 1 : 1 - Math.exp(-dt * 4.2);
                mata.ke.lerp(a.ke, ikut);
                mata.putar += (a.putar + geserX - mata.putar) * (dipegang ? 0.4 : ikut);
                mata.naik += (a.naik + geserY - mata.naik) * (dipegang ? 0.4 : ikut);
                mata.jauh += (a.jauh - mata.jauh) * ikut;
                const j = mata.jauh * kali, r = Math.cos(mata.naik) * j;
                p.kamera.position.set(mata.ke.x + Math.sin(mata.putar) * r, mata.ke.y + Math.sin(mata.naik) * j, mata.ke.z + Math.cos(mata.putar) * r);
                p.kamera.lookAt(mata.ke);
                return tugas.length || dipegang || Math.abs(a.putar + geserX - mata.putar) + Math.abs(a.naik + geserY - mata.naik) + Math.abs(a.jauh - mata.jauh) * 0.02 + a.ke.distanceTo(mata.ke) * 0.05 > 0.0008;
            },
        });
        p.ukuran = (l, t) => { kali = Math.max(1, (4 / 3) / (l / t) * 0.94); };

        const kelas = await model('kelas-absensi.glb');
        const ambil = (n) => kelas.getObjectByName(n);
        kelas.traverse((o) => { if (o.isMesh) { o.castShadow = !/^Layar/.test(o.name); o.receiveShadow = true; } });
        p.adegan.add(kelas);
        p.adegan.environmentIntensity = 0.36; p.matahari.intensity = 2.1;
        const kanvas2D = (l, t) => { const k = Object.assign(document.createElement('canvas'), { width: l, height: t }); const x = new THREE.CanvasTexture(k); x.colorSpace = THREE.SRGBColorSpace; x.flipY = false; x.anisotropy = 8; return [k.getContext('2d'), x]; };
        const polos = (map) => new THREE.MeshBasicMaterial({ map, toneMapped: false });

        /* Pola QR hiasan, sama dengan partials/pola-qr */
        function pola(c, x, y, s, warna) {
            const k = s / 120; c.fillStyle = warna;
            const f = (a, b, l, t) => c.fillRect(x + a * k, y + b * k, l * k, t * k);
            for (const [a, b] of [[0, 0], [78, 0], [0, 78]]) { f(a, b, 42, 6); f(a, b + 36, 42, 6); f(a, b, 6, 42); f(a + 36, b, 6, 42); f(a + 13, b + 13, 16, 16); }
            for (const [a, b] of [[52, 6], [52, 24], [6, 52], [24, 52], [52, 52], [70, 52], [88, 52], [52, 70], [52, 88], [70, 88], [88, 70], [106, 88], [88, 106]]) f(a, b, 10, 10);
        }
        const centang = (c, x, y, r) => { c.lineCap = c.lineJoin = 'round'; c.beginPath(); c.moveTo(x - r * 0.45, y + r * 0.02); c.lineTo(x - r * 0.12, y + r * 0.35); c.lineTo(x + r * 0.48, y - r * 0.34); c.stroke(); };

        // Ponsel mahasiswa: siap scan, lalu tercatat
        const [cs, texSiap] = kanvas2D(144, 272), [ch, texHadir] = kanvas2D(144, 272);
        cs.fillStyle = '#0F1322'; cs.fillRect(0, 0, 144, 272); cs.fillStyle = '#fff'; cs.fillRect(34, 92, 76, 76); pola(cs, 42, 100, 60, '#0F1322');
        cs.strokeStyle = '#F2672A'; cs.lineWidth = 7; cs.lineCap = 'round';
        for (const [x, y, a, b] of [[22, 80, 1, 1], [122, 80, -1, 1], [22, 180, 1, -1], [122, 180, -1, -1]]) { cs.beginPath(); cs.moveTo(x, y + 22 * b); cs.lineTo(x, y); cs.lineTo(x + 22 * a, y); cs.stroke(); }
        ch.fillStyle = '#4A65C9'; ch.fillRect(0, 0, 144, 272); ch.fillStyle = '#fff'; ch.beginPath(); ch.arc(72, 136, 46, 0, 7); ch.fill(); ch.strokeStyle = '#3E54A0'; ch.lineWidth = 13; centang(ch, 72, 136, 44);
        const matSiap = polos(texSiap), matHadir = polos(texHadir);

        // Layar proyektor: QR dan jumlah yang sudah hadir
        const [cl, texKelas] = kanvas2D(1104, 630); ambil('LayarKelas').material = polos(texKelas);
        const JUMLAH = 6; let hadir = 0, denyut = 0;
        function gambarProyektor() {
            const penuh = hadir === JUMLAH;
            cl.fillStyle = '#fff'; cl.fillRect(0, 0, 1104, 630);
            const s = 390 + denyut * 22, x = 72 + (390 - s) / 2, y = 120 + (390 - s) / 2;
            if (penuh) { cl.fillStyle = '#4A65C9'; cl.beginPath(); cl.arc(267, 315, 190, 0, 7); cl.fill(); cl.strokeStyle = '#fff'; cl.lineWidth = 44; centang(cl, 267, 315, 180); }
            else pola(cl, x, y, s, '#0F1322');
            cl.textBaseline = 'alphabetic'; cl.fillStyle = '#5A6072'; cl.font = '500 38px "Plus Jakarta Sans", sans-serif'; cl.fillText('Basis Data', 548, 196);
            cl.fillStyle = '#0F1322'; cl.font = '600 72px Outfit, sans-serif'; cl.fillText(penuh ? 'Semua hadir' : 'Scan QR ini', 544, 278);
            for (let i = 0; i < JUMLAH; i++) { cl.beginPath(); cl.arc(572 + i * 72, 372, 25, 0, 7); cl.fillStyle = i < hadir ? '#4A65C9' : '#DFE3EE'; cl.fill(); if (i < hadir) { cl.strokeStyle = '#fff'; cl.lineWidth = 7; centang(cl, 572 + i * 72, 372, 21); } }
            cl.fillStyle = '#3A3F52'; cl.font = '600 40px "Plus Jakarta Sans", sans-serif'; cl.fillText(`${hadir} dari ${JUMLAH} hadir`, 548, 482);
            texKelas.needsUpdate = true;
        }
        gambarProyektor();
        document.fonts?.ready.then(() => { gambarProyektor(); p.bangun(); });

        const lencana = ambil('Lencana'); lencana.visible = false;
        const oranye = new THREE.MeshBasicMaterial({ color: '#F2672A', transparent: true, toneMapped: false });
        const orang = Array.from({ length: JUMLAH }, (_, i) => {
            const badan = ambil(`Siswa_${i + 1}`), layar = ambil(`LayarHp_${i + 1}`);
            badan.material = badan.material.clone(); layar.material = matSiap; badan.castShadow = true;
            const tanda = lencana.clone(); tanda.visible = true; tanda.position.set(badan.position.x, badan.position.y + 5.2, badan.position.z); tanda.scale.setScalar(0); kelas.add(tanda);
            const sinar = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.055, 1, 10), oranye.clone()); sinar.visible = false; kelas.add(sinar);
            return { i, badan, layar, tanda, sinar, dasar: badan.position.y, dasarHp: layar.position.y, hadir: false, sibuk: false };
        });
        const sasaran = orang.flatMap((o) => [o.badan, o.layar]);
        const pemilik = (benda) => orang.find((o) => o.badan === benda || o.layar === benda);
        const tujuanSinar = v(-0.4, 5.1, -6.2), atas = v(0, 1, 0);
        const jalankan = (durasi, tiap, usai) => { let m = 0; tugas.push((t) => { m ||= t; const n = tenang ? 1 : Math.min(1, (t - m) / durasi); tiap(n); if (n >= 1) { usai?.(); return false; } }); p.bangun(); };
        const lompat = (o, tinggi = 0.45) => jalankan(380, (n) => { const y = Math.sin(n * Math.PI) * tinggi; o.badan.position.y = o.dasar + y; o.layar.position.y = o.dasarHp + y; });

        function tulisKabar() {
            kabar.innerHTML = hadir === 0 ? 'Ketuk mahasiswa di kelas ini untuk mencatat kehadirannya.' : hadir === JUMLAH ? '<strong>Semua hadir.</strong> Rekapnya langsung tersusun.' : `<strong>${hadir} dari ${JUMLAH}</strong> sudah tercatat hadir.`;
            ulang.hidden = hadir === 0;
        }
        function absen(o) {
            if (o.sibuk) return; if (o.hadir) return lompat(o, 0.3);
            o.sibuk = true; o.sinar.visible = true;
            const dari = o.layar.getWorldPosition(v()), arah = tujuanSinar.clone().sub(dari), panjang = arah.length(); arah.normalize();
            o.sinar.quaternion.setFromUnitVectors(atas, arah);
            const atur = (a, b) => { const l = Math.max(0.001, (b - a) * panjang); o.sinar.scale.set(1, l, 1); o.sinar.position.copy(dari).addScaledVector(arah, (a + b) / 2 * panjang); };
            jalankan(420, (n) => atur(0, halus(n)), () => {
                hadir++; o.hadir = true; o.layar.material = matHadir; gambarProyektor(); tulisKabar(); lompat(o);
                jalankan(260, (n) => { denyut = Math.sin(n * Math.PI); gambarProyektor(); });
                jalankan(300, (n) => atur(halus(n), 1), () => { o.sinar.visible = false; o.sibuk = false; });
                jalankan(520, (n) => { const k = n < 1 ? 1 - Math.pow(1 - n, 3) * Math.cos(n * 7) : 1; o.tanda.scale.setScalar(k); });
            });
        }
        function lihat(n) {
            pilih = n; geserX = geserY = 0;
            langkah.forEach((b) => b.setAttribute('aria-pressed', String(+b.dataset.langkah === n)));
            if (n === 1) jalankan(700, (k) => { denyut = Math.abs(Math.sin(k * Math.PI * 2)); gambarProyektor(); });
            if (n === 2) { const o = orang[1].hadir ? orang.find((x) => !x.hadir) : orang[1]; if (o) setTimeout(() => absen(o), tenang ? 0 : 650); }
            if (n === 3) orang.filter((o) => !o.hadir).forEach((o, i) => setTimeout(() => absen(o), tenang ? 0 : 350 + i * 260));
            p.bangun();
        }
        langkah.forEach((b) => { b.disabled = false; b.addEventListener('click', () => lihat(b.getAttribute('aria-pressed') === 'true' ? 0 : +b.dataset.langkah)); });
        ulang.addEventListener('click', () => {
            if (orang.some((o) => o.sibuk)) return;
            orang.forEach((o) => { o.hadir = false; o.layar.material = matSiap; o.tanda.scale.setScalar(0); });
            hadir = 0; gambarProyektor(); tulisKabar(); lihat(0); langkah[0].focus({ preventScroll: true });
        });

        let sorot = null;
        const beriSorot = (o) => { if (sorot === o) return; if (sorot) sorot.badan.material.emissive.set(0x000000); sorot = o; if (o) o.badan.material.emissive.set(0x26345f); wadah.classList.toggle('is-tombol', !!o); p.bangun(); };
        window.tigaD.sentuh(wadah, {
            tarik(dx, dy) { dipegang = true; beriSorot(null); geserX = Math.max(-0.85, Math.min(0.75, geserX - dx * 0.006)); geserY = Math.max(-0.22, Math.min(0.5, geserY + dy * 0.005)); p.bangun(); },
            lepas() { dipegang = false; p.bangun(); },
            ketuk(e) { const k = p.kena(e, sasaran); if (k) absen(pemilik(k.object)); },
            arah(e) { if (e.pointerType === 'mouse') { const k = p.kena(e, sasaran); beriSorot(k ? pemilik(k.object) : null); } },
        });
        wadah.addEventListener('pointerleave', () => beriSorot(null));

        await p.pasang();
        bagian.classList.add('is-hidup');
    }

    // Unduh saat bagian ini hampir terlihat saja
    const pengamat = new IntersectionObserver(([m]) => {
        if (!m.isIntersecting) return; pengamat.disconnect();
        mulai().catch((e) => console.warn('Kelas 3D tidak dimuat, gambar diam dipakai.', e));
    }, { rootMargin: '500px' });
    pengamat.observe(bagian);
</script>
