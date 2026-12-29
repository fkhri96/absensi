{{--
    Model 3D pembuka welcome: tangan memegang ponsel berisi aplikasi absensi.
    Urutannya: gambar diam tampil lebih dulu, lalu kanvas 3D mengambil alih pada pose yang sama.
    Bila WebGL, jaringan, atau mode hemat data tidak memungkinkan, gambar diam tetap dipakai.
--}}
@php $aset = request()->getBasePath() . '/aset/3d/'; @endphp
<style>
    .panggung { position: relative; width: 100%; max-width: 660px; aspect-ratio: 31 / 32; margin: -30px 0 0 auto; align-self: end; touch-action: pan-y; }
    .panggung.is-siap { cursor: grab; }
    .panggung.is-tarik { cursor: grabbing; }
    .panggung-isi, .panggung-isi > * { position: absolute; inset: 0; width: 100%; height: 100%; }
    .panggung-isi img { user-select: none; -webkit-user-drag: none; }
    .panggung canvas { opacity: 0; }
    .panggung.is-siap canvas { opacity: 1; }
    .panggung.is-siap img { opacity: 0; transition: opacity .25s ease .1s; }
    .panggung .coret { position: absolute; overflow: visible; pointer-events: none; }
    .coret-kiri { left: 4%; top: 24%; width: 8%; height: auto; }
    .coba { position: absolute; right: 2%; top: 13%; display: grid; justify-items: center; gap: 2px; min-width: 44px; min-height: 44px; padding: 6px 8px; border: 0; border-radius: var(--radius-control); background: none; color: var(--text); font-size: .95rem; font-weight: 600; line-height: 1.3; }
    .coba[hidden] { display: none; }
    .coba svg { width: 64px; height: auto; }
    .coba:hover:not(:disabled) { color: var(--link); }
    .coba:active:not(:disabled) { background: var(--hover-ink); }
    .coba:disabled { color: var(--text-secondary); }
    @media (prefers-reduced-motion: no-preference) {
        .panggung-isi { animation: ponsel-masuk 1s cubic-bezier(.2, .8, .2, 1) both; }
        @keyframes ponsel-masuk { from { opacity: 0; transform: translate(16%, 10%) rotate(15deg); } }
    }
    @media (max-width: 1199.98px) { .coba { top: 7%; right: 1%; max-width: 6.4em; font-size: .86rem; } .coba svg { width: 48px; } }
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
    <button type="button" class="coba" id="btn-coba-scan" hidden>
        <svg class="coret" style="position: static" viewBox="0 0 64 60" aria-hidden="true"><path d="M58 54C62 22 40 4 8 10M19 2L7 11L18 22"/></svg>
        Coba contoh scan
    </button>
    <p class="visually-hidden" role="status" id="kabar-scan"></p>
</div>

{{-- three.module.min.js memanggil three.core.js yang belum dipadatkan; baris kedua mengalihkannya ke versi min --}}
<script type="importmap">{"imports":{"three":"https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.module.min.js","https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.core.js":"https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.core.min.js","three/addons/":"https://cdn.jsdelivr.net/npm/three@0.188.0/examples/jsm/"}}</script>
<script type="module">
    const ASET = @json($aset);
    const panggung = document.getElementById('panggung');
    const kanvas = panggung.querySelector('canvas');
    const tombol = document.getElementById('btn-coba-scan');
    const kabar = document.getElementById('kabar-scan');
    const tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;

    const muatGambar = (nama) => new Promise((ok, gagal) => {
        const g = new Image(); g.onload = () => ok(g); g.onerror = gagal; g.src = ASET + nama;
    });

    async function mulai() {
        if (!window.WebGL2RenderingContext || navigator.connection?.saveData) return;
        const [THREE, { GLTFLoader }, { RoomEnvironment }] = await Promise.all([
            import('three'), import('three/addons/loaders/GLTFLoader.js'), import('three/addons/environments/RoomEnvironment.js'),
        ]);
        const [berkas, ...layar] = await Promise.all([
            new GLTFLoader().loadAsync(ASET + 'ponsel-absensi.glb'),
            muatGambar('layar-beranda.webp'), muatGambar('layar-scan.webp'), muatGambar('layar-hadir.webp'),
        ]);

        const perender = new THREE.WebGLRenderer({ canvas: kanvas, antialias: true, alpha: true });
        perender.shadowMap.enabled = true;
        perender.toneMapping = THREE.NeutralToneMapping;
        const adegan = new THREE.Scene();
        const pmrem = new THREE.PMREMGenerator(perender);
        adegan.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
        adegan.environmentIntensity = 0.55;
        pmrem.dispose();

        const kamera = new THREE.PerspectiveCamera(30, 31 / 32, 1, 200);
        kamera.position.set(0.7, -0.6, 37.5);
        kamera.lookAt(0.7, -1.35, 0);

        const kunci = new THREE.DirectionalLight(0xffffff, 2.5);
        kunci.position.set(-11, 16, 26);
        kunci.castShadow = true;
        kunci.shadow.mapSize.set(2048, 2048);
        kunci.shadow.radius = 5;
        kunci.shadow.bias = -0.0006;
        kunci.shadow.normalBias = 0.06;
        Object.assign(kunci.shadow.camera, { left: -14, right: 14, top: 14, bottom: -22, near: 1, far: 70 });
        adegan.add(kunci, new THREE.HemisphereLight(0xffffff, 0xbfcdf2, 0.9));

        // Layar ponsel digambar di kanvas 2D supaya bisa berganti halaman
        const lembar = document.createElement('canvas');
        lembar.width = 750; lembar.height = 1614;
        const c = lembar.getContext('2d');
        const tekstur = new THREE.CanvasTexture(lembar);
        tekstur.colorSpace = THREE.SRGBColorSpace;
        tekstur.flipY = false;
        tekstur.anisotropy = perender.capabilities.getMaxAnisotropy();
        function gambarLayar(dari, ke = dari, geser = 0, garis = null, tekan = 0) {
            c.drawImage(layar[dari], -geser * 750, 0, 750, 1614);
            if (geser > 0) c.drawImage(layar[ke], (1 - geser) * 750, 0, 750, 1614);
            c.fillStyle = '#F2672A';
            if (garis !== null) { c.beginPath(); c.roundRect(69, 492 + garis * 480, 612, 18, 9); c.fill(); }
            if (tekan > 0) { c.globalAlpha = 1 - tekan; c.lineWidth = 12; c.strokeStyle = '#F2672A'; c.beginPath(); c.arc(375, 1506, 72 + tekan * 90, 0, Math.PI * 2); c.stroke(); c.globalAlpha = 1; }
            tekstur.needsUpdate = true;
        }
        gambarLayar(0);

        const model = berkas.scene;
        model.traverse((o) => {
            if (!o.isMesh) return;
            const nama = o.material.name;
            if (nama === 'layar') {
                o.material = new THREE.MeshBasicMaterial({ map: tekstur, toneMapped: false });
                // Bayangan jari jatuh di lapisan bening di atas layar
                const bayang = new THREE.Mesh(o.geometry, new THREE.ShadowMaterial({ opacity: 0.28 }));
                bayang.position.copy(o.position).add(new THREE.Vector3(0, 0, 0.02));
                bayang.receiveShadow = true;
                o.parent.add(bayang);
            } else {
                o.castShadow = nama !== 'kaca';
                o.receiveShadow = true;
            }
        });
        const poros = new THREE.Group();
        poros.add(model);
        adegan.add(poros);

        // Pose dikejar halus; perenderan berhenti sendiri setelah semuanya diam
        const DIAM = { x: 0.03, y: -0.3 };
        const kini = { ...DIAM }, tuju = { ...DIAM };
        let tarik = 0, gulir = 0, tunjuk = { x: 0, y: 0 }, bingkai = 0, lalu = 0, aksi = null, terlihat = true;

        function ukur() {
            const k = kanvas.getBoundingClientRect();
            const lebar = kanvas.offsetWidth || k.width, tinggi = kanvas.offsetHeight || k.height;
            perender.setPixelRatio(Math.min(devicePixelRatio, 2));
            perender.setSize(lebar, tinggi, false);
            kamera.aspect = lebar / tinggi;
            kamera.updateProjectionMatrix();
            bangun();
        }
        function detak(t) {
            const dt = Math.min(0.05, (t - (lalu || t)) / 1000); lalu = t;
            if (aksi) aksi(t);
            tuju.y = DIAM.y + tunjuk.x * 0.32 + tarik + gulir * 0.7;
            tuju.x = DIAM.x + tunjuk.y * 0.12;
            const ikut = tenang ? 1 : 1 - Math.exp(-dt * 7);
            kini.x += (tuju.x - kini.x) * ikut;
            kini.y += (tuju.y - kini.y) * ikut;
            poros.rotation.set(kini.x, kini.y, 0);
            perender.render(adegan, kamera);
            const bergerak = aksi || Math.abs(tuju.x - kini.x) + Math.abs(tuju.y - kini.y) > 0.0008;
            bingkai = bergerak && terlihat ? requestAnimationFrame(detak) : 0;
            if (!bingkai) lalu = 0;
        }
        function bangun() { if (!bingkai) bingkai = requestAnimationFrame(detak); }

        // Alur contoh: tekan tombol scan, QR terbaca, kamu hadir, kembali ke beranda
        const halus = (x) => { x = Math.min(1, Math.max(0, x)); return x * x * (3 - 2 * x); };
        function contohScan(diumumkan) {
            if (aksi) return;
            let awal = 0; tombol.disabled = true; if (diumumkan) kabar.textContent = 'Contoh: memindai QR.';
            let terbaca = false;
            aksi = (t) => {
                awal ||= t; const s = (t - awal) / 1000;
                if (s >= 2.3 && !terbaca) { terbaca = true; if (diumumkan) kabar.textContent = 'Contoh: QR terbaca, kamu hadir.'; }
                const g = tenang ? (x) => (x > 0 ? 1 : 0) : halus;
                if (s < 0.35) gambarLayar(0, 0, 0, null, s / 0.35);
                else if (s < 0.7) gambarLayar(0, 1, g((s - 0.35) / 0.35));
                else if (s < 2.3) gambarLayar(1, 1, 0, tenang ? 0.5 : 0.5 - 0.5 * Math.cos((s - 0.7) / 1.6 * Math.PI * 3));
                else if (s < 2.65) gambarLayar(1, 2, g((s - 2.3) / 0.35));
                else if (s < 4.5) gambarLayar(2);
                else if (s < 4.85) gambarLayar(2, 0, g((s - 4.5) / 0.35));
                else { gambarLayar(0); aksi = null; tombol.disabled = false; }
            };
            bangun();
        }

        const layarSentuh = matchMedia('(pointer: coarse)').matches;
        if (!tenang && !layarSentuh) addEventListener('pointermove', (e) => {
            if (panggung.classList.contains('is-tarik')) return;
            tunjuk = { x: e.clientX / innerWidth * 2 - 1, y: e.clientY / innerHeight * 2 - 1 }; bangun();
        }, { passive: true });
        if (!tenang) addEventListener('scroll', () => { gulir = Math.min(1, scrollY / innerHeight); bangun(); }, { passive: true });

        let awalX = 0, awalTarik = 0;
        panggung.addEventListener('pointerdown', (e) => {
            if (e.button || e.target.closest('button')) return;
            awalX = e.clientX; awalTarik = tarik; panggung.setPointerCapture(e.pointerId); panggung.classList.add('is-tarik');
        });
        panggung.addEventListener('pointermove', (e) => {
            if (!panggung.classList.contains('is-tarik')) return;
            tarik = awalTarik + (e.clientX - awalX) * 0.012; bangun();
        });
        const lepas = () => { panggung.classList.remove('is-tarik'); tarik = 0; bangun(); };
        panggung.addEventListener('pointerup', lepas);
        panggung.addEventListener('pointercancel', lepas);

        tombol.addEventListener('click', () => contohScan(true));
        new ResizeObserver(ukur).observe(panggung);
        new IntersectionObserver(([m]) => { terlihat = m.isIntersecting; if (terlihat) bangun(); }).observe(panggung);
        kanvas.addEventListener('webglcontextlost', () => { panggung.classList.remove('is-siap'); tombol.hidden = true; });

        ukur();
        await perender.compileAsync(adegan, kamera);
        requestAnimationFrame(() => requestAnimationFrame(() => {
            panggung.classList.add('is-siap');
            tombol.hidden = false;
            if (!tenang) setTimeout(() => contohScan(false), 900);
        }));
    }

    const siapkan = () => mulai().catch((e) => console.warn('Model 3D tidak dimuat, gambar diam dipakai.', e));
    if (document.readyState === 'complete') siapkan(); else addEventListener('load', siapkan, { once: true });
</script>
