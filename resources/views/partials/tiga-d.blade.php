{{--
    Dasar bersama untuk model 3D di welcome (partials/ponsel-3d dan partials/kelas-3d).
    Pustaka baru diunduh saat model pertama dibutuhkan, lalu dipakai bergantian.
    three.module.min.js memanggil three.core.js yang belum dipadatkan; baris kedua mengalihkannya ke versi min.
--}}
<script type="importmap">{"imports":{"three":"https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.module.min.js","https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.core.js":"https://cdn.jsdelivr.net/npm/three@0.188.0/build/three.core.min.js","three/addons/":"https://cdn.jsdelivr.net/npm/three@0.188.0/examples/jsm/"}}</script>
<script type="module">
    const ASET = @json(request()->getBasePath() . '/aset/3d/');
    const tenang = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let pustaka;

    window.tigaD = {
        tenang,
        didukung: () => !!window.WebGL2RenderingContext && !navigator.connection?.saveData,
        halus: (x) => { x = Math.min(1, Math.max(0, x)); return x * x * (3 - 2 * x); },
        gambar: (nama) => new Promise((ok, gagal) => { const g = new Image(); g.onload = () => ok(g); g.onerror = gagal; g.src = ASET + nama; }),
        pustaka: () => pustaka ||= Promise.all([
            import('three'), import('three/addons/loaders/GLTFLoader.js'), import('three/addons/loaders/DRACOLoader.js'), import('three/addons/environments/RoomEnvironment.js'),
        ]).then(([THREE, { GLTFLoader }, { DRACOLoader }, { RoomEnvironment }]) => {
            const draco = new DRACOLoader().setDecoderPath('https://cdn.jsdelivr.net/npm/three@0.188.0/examples/jsm/libs/draco/gltf/');
            const pemuat = new GLTFLoader().setDRACOLoader(draco);
            return { THREE, RoomEnvironment, model: (nama) => pemuat.loadAsync(ASET + nama).then((b) => b.scene) };
        }),
        /* Perender, lampu, dan putaran gambar yang berhenti sendiri saat adegan diam atau di luar layar */
        async panggung(wadah, kanvas, { fov, kunci, area, setiap }) {
            const { THREE, RoomEnvironment } = await this.pustaka();
            const perender = new THREE.WebGLRenderer({ canvas: kanvas, antialias: true, alpha: true });
            perender.shadowMap.enabled = true;
            perender.toneMapping = THREE.NeutralToneMapping;
            const adegan = new THREE.Scene(), pmrem = new THREE.PMREMGenerator(perender);
            adegan.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;
            adegan.environmentIntensity = 0.55;
            pmrem.dispose();
            const matahari = new THREE.DirectionalLight(0xffffff, 2.5);
            matahari.position.set(...kunci);
            matahari.castShadow = true;
            matahari.shadow.mapSize.set(2048, 2048);
            matahari.shadow.radius = 5;
            matahari.shadow.bias = -0.0006;
            matahari.shadow.normalBias = 0.06;
            Object.assign(matahari.shadow.camera, area);
            adegan.add(matahari, new THREE.HemisphereLight(0xffffff, 0xbfcdf2, 0.9));
            const kamera = new THREE.PerspectiveCamera(fov, 1, 1, 200);

            let bingkai = 0, lalu = 0, terlihat = true;
            const detak = (t) => {
                const dt = Math.min(0.05, (t - (lalu || t)) / 1000); lalu = t;
                const lanjut = setiap(dt, t);
                perender.render(adegan, kamera);
                bingkai = lanjut && terlihat ? requestAnimationFrame(detak) : 0;
                if (!bingkai) lalu = 0;
            };
            const p = { THREE, perender, adegan, kamera, matahari, bangun() { if (!bingkai) bingkai = requestAnimationFrame(detak); }, ukuran() {} };
            const ukur = () => {
                const l = kanvas.offsetWidth, t = kanvas.offsetHeight; if (!l || !t) return;
                perender.setPixelRatio(Math.min(devicePixelRatio, 2));
                perender.setSize(l, t, false);
                kamera.aspect = l / t; p.ukuran(l, t); kamera.updateProjectionMatrix(); p.bangun();
            };
            p.pasang = async () => {
                ukur();
                await perender.compileAsync(adegan, kamera);
                new ResizeObserver(ukur).observe(wadah);
                new IntersectionObserver(([m]) => { terlihat = m.isIntersecting; if (terlihat) p.bangun(); }).observe(wadah);
                kanvas.addEventListener('webglcontextlost', () => wadah.classList.remove('is-siap'));
                await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
                wadah.classList.add('is-siap');
            };
            /* Sinar dari titik sentuh ke benda; hasil terdekat atau null */
            const sinar = new THREE.Raycaster(), titik = new THREE.Vector2();
            p.kena = (e, benda) => {
                const k = kanvas.getBoundingClientRect();
                titik.set((e.clientX - k.left) / k.width * 2 - 1, 1 - (e.clientY - k.top) / k.height * 2);
                sinar.setFromCamera(titik, kamera);
                return sinar.intersectObjects(benda, false)[0] || null;
            };
            return p;
        },
        /* Bedakan ketukan dan tarikan pada satu permukaan */
        sentuh(wadah, { tarik, lepas, ketuk, arah }) {
            let m = null;
            wadah.addEventListener('pointerdown', (e) => {
                if (e.button || e.target.closest('button, a')) return;
                m = { x: e.clientX, y: e.clientY, lx: e.clientX, ly: e.clientY, t: e.timeStamp, jauh: 0 };
                try { wadah.setPointerCapture(e.pointerId); } catch {}
            });
            wadah.addEventListener('pointermove', (e) => {
                if (!m) return arah?.(e);
                const dx = e.clientX - m.lx, dy = e.clientY - m.ly, dt = Math.max(1, e.timeStamp - (m.lt || m.t));
                m.jauh = Math.max(m.jauh, Math.hypot(e.clientX - m.x, e.clientY - m.y));
                Object.assign(m, { lx: e.clientX, ly: e.clientY, lt: e.timeStamp });
                if (m.jauh > 6) { wadah.classList.add('is-tarik'); tarik(dx, e.pointerType === 'mouse' ? dy : 0, dt / 1000); }
            });
            const usai = (e, batal) => {
                if (!m) return; const k = m; m = null; wadah.classList.remove('is-tarik');
                if (!batal && k.jauh <= 6) ketuk(e); else lepas?.(e.timeStamp - (k.lt || 0) < 80);
            };
            wadah.addEventListener('pointerup', (e) => usai(e, false));
            wadah.addEventListener('pointercancel', (e) => usai(e, true));
        },
    };
</script>
