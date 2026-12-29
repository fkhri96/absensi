<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#3E54A0">
    <meta name="description" content="Absen kuliah lewat scan QR dari ponsel. Kehadiran langsung tercatat.">
    <title>Absensi Kampus, absen kuliah lewat scan QR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&display=swap" rel="stylesheet">
    @include('partials.tokens')
    @include('partials.komponen')
    <style>
        /* Outfit untuk judul (bulat seperti referensi), oranye hanya untuk menandai "scan" */
        :root { --judul: 'Outfit', var(--font); --scan: #F2672A; --coret: #4A65C9; --rona: #DCE7F7; --tinta: #0F1322; --pada-tinta: #fff; }
        [data-theme="dark"] { --coret: #A7B8FF; --rona: #26304F; --tinta: #F1F3FA; --pada-tinta: #0F1322; }

        html { scroll-behavior: smooth; }
        .wadah { width: 100%; max-width: 1288px; margin-inline: auto; padding-inline: 24px; }
        .coret { fill: none; stroke: var(--coret); stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }

        /* ---------- Pembuka ---------- */
        .buka { position: relative; margin-top: 24px; border: 1px solid var(--card-border); border-radius: 28px; background: var(--surface); overflow: hidden; }
        /* Rona tipis di sisi gambar supaya tangan yang terang tidak menyatu dengan kartu putih */
        .buka::before { content: ""; position: absolute; inset: 0 0 0 42%; background: linear-gradient(to right, transparent, var(--rona)); }
        .buka > * { position: relative; }
        .atas { display: flex; align-items: center; gap: 12px; padding: 22px 32px 0 48px; }
        .merek { display: inline-flex; align-items: center; gap: 11px; min-height: 44px; margin-right: auto; color: var(--text); font-size: 1.1rem; font-weight: 700; letter-spacing: -.015em; text-decoration: none; white-space: nowrap; }
        .merek .bi { color: var(--link); font-size: 22px; line-height: 1; }
        .atas .icon-action:hover { background: var(--hover-ink); }
        .profil { display: inline-flex; align-items: center; gap: 10px; min-height: 44px; min-width: 0; color: var(--text); font-size: .92rem; font-weight: 600; text-decoration: none; }
        .profil { max-width: 260px; }
        /* Beri ruang untuk nama dan foto akun di bilah atas */
        .sudah-masuk .panggung { margin-top: 0; }
        .profil:hover { color: var(--link); }

        .buka-isi { display: grid; grid-template-columns: minmax(0, 1.08fr) minmax(0, 1fr); align-items: center; }
        .buka-teks { padding: 24px 0 56px 48px; }
        .buka h1 { position: relative; width: fit-content; margin: 0; font-family: var(--judul); font-size: clamp(2.5rem, 5.7vw, 4.9rem); font-weight: 600; line-height: 1.1; letter-spacing: -.02em; }
        .buka h1 > span { display: block; width: fit-content; white-space: nowrap; }
        .garis { position: relative; }
        .garis svg { position: absolute; left: -2%; bottom: -.16em; width: 106%; height: .24em; fill: none; stroke: var(--scan); stroke-width: 5; stroke-linecap: round; overflow: visible; }
        .percik { position: absolute; left: calc(100% - .5em); top: -.72em; width: 1.7em; height: auto; }
        .buka-teks > p { max-width: 34ch; margin: 34px 0 0; color: var(--text-secondary); font-size: 1.1rem; line-height: 1.6; }
        .buka-aksi { display: flex; flex-wrap: wrap; align-items: center; gap: 14px 28px; margin-top: 32px; }
        .btn-tinta { display: inline-flex; align-items: center; justify-content: center; min-height: 56px; padding: 12px 30px; border-radius: var(--radius-pill); background: var(--tinta); color: var(--pada-tinta); font-size: 1rem; font-weight: 600; text-decoration: none; transition: background .15s ease; }
        .btn-tinta:hover { background: var(--primary); color: #fff; }
        .btn-tinta:active { background: var(--primary-700); color: #fff; }
        .tautan { display: inline-flex; align-items: center; min-height: 44px; padding: 0; border: 0; background: none; color: var(--text); font-size: 1rem; font-weight: 600; text-decoration: underline; text-decoration-color: var(--field-border); text-underline-offset: 6px; }
        .tautan:hover { color: var(--link); text-decoration-color: currentColor; }

        .pita { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 60px; padding: 0 48px; background: var(--p-indigo-700); color: #fff; font-size: .95rem; font-variant-numeric: tabular-nums; }
        .pita strong { font-weight: 700; }

        /* ---------- Cara absen: satu cerita, disambung panah ---------- */
        .bagian { margin-top: 96px; }
        .bagian h2 { margin: 0; font-family: var(--judul); font-size: clamp(1.8rem, 3.2vw, 2.6rem); font-weight: 600; line-height: 1.15; letter-spacing: -.015em; }
        .cerita { display: grid; grid-template-columns: minmax(0, 1fr) 88px minmax(0, 1fr) 88px minmax(0, 1fr); align-items: start; gap: 0 4px; margin: 16px 0 0; padding: 0; list-style: none; }
        .cerita .adegan img { display: block; width: 112%; max-width: none; height: auto; margin-inline: -6%; }
        .cerita h3 { margin: 4px 0 6px; font-size: 1.15rem; line-height: 1.35; text-align: center; }
        .cerita p { max-width: 30ch; margin: 0 auto; color: var(--text-secondary); font-size: .96rem; line-height: 1.6; text-align: center; }
        .cerita .panah svg { display: block; width: 88px; height: auto; margin-top: clamp(70px, 11vw, 150px); }
        /* ---------- Gerak: judul naik per baris, coretan tergambar, langkah muncul saat digulir ---------- */
        @media (prefers-reduced-motion: no-preference) {
            @keyframes naik { from { opacity: 0; transform: translateY(28px); } }
            @keyframes gores { from { stroke-dashoffset: 1; } }
            .buka h1 > span { animation: naik .6s cubic-bezier(.2, .8, .2, 1) both; }
            .buka h1 > span:nth-child(2) { animation-delay: .09s; }
            .buka h1 > span:nth-child(3) { animation-delay: .18s; }
            .buka-teks > p, .buka-aksi { animation: naik .6s cubic-bezier(.2, .8, .2, 1) .28s both; }
            .garis path, .percik path { stroke-dasharray: 1; animation: gores .7s ease-out .65s both; }
            .percik path { animation-delay: .9s; }
            @supports (animation-timeline: view()) {
                .cerita > li { animation: naik linear both; animation-timeline: view(); animation-range: entry 5% entry 70%; }
            }
        }

        /* ---------- Bantuan dan lokasi ---------- */
        .akhir { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.25fr); gap: 32px 64px; align-items: center; }
        .tanya-daftar { margin: 24px 0 0; }
        .tanya-daftar div { padding: 18px 0; border-top: 1px solid var(--line); }
        .tanya-daftar div:last-child { padding-bottom: 0; }
        .tanya-daftar dt { color: var(--text); font-size: 1.02rem; font-weight: 600; }
        .tanya-daftar dd { margin: 4px 0 0; color: var(--text-secondary); font-size: .96rem; line-height: 1.6; }
        .peta { position: relative; border-radius: 28px; background: var(--surface); overflow: hidden; }
        .peta iframe { display: block; width: 100%; height: 340px; border: 0; background: var(--surface-2); }
        .peta-kaki { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 6px 20px; padding: 14px 26px; color: var(--text); font-weight: 600; }

        .bawah { margin-top: 72px; padding-block: 20px 30px; color: var(--muted); font-size: .86rem; }
        .bawah a { display: inline-grid; place-items: center; min-width: 44px; min-height: 44px; margin: -14px -14px -14px -16px; color: inherit; text-decoration: none; }

        @media (max-width: 991.98px) {
            .buka-teks { padding-left: 32px; }
            .atas { padding-left: 32px; padding-right: 20px; }
            .pita { padding-inline: 32px; }
            .cerita { grid-template-columns: minmax(0, 1fr) 48px minmax(0, 1fr) 48px minmax(0, 1fr); }
            .cerita .panah svg { width: 48px; }
            .akhir { grid-template-columns: minmax(0, 1fr); }
        }
        @media (max-width: 767.98px) {
            .wadah { padding-inline: 16px; }
            .buka { margin-top: 16px; border-radius: 24px; }
            .buka::before { inset: 45% 0 0; background: linear-gradient(to bottom, transparent, var(--rona)); }
            .atas { padding: 12px 10px 0 22px; }
            .profil .nama-akun { display: none; }
            .buka-isi { grid-template-columns: minmax(0, 1fr); }
            .buka-teks { padding: 44px 22px 0; }
            .buka-teks > p { margin-top: 28px; font-size: 1.02rem; }
            .btn-tinta { width: 100%; }
            .buka-aksi { justify-content: center; gap: 8px 28px; margin-top: 26px; }
            .pita { min-height: 54px; padding-inline: 22px; font-size: .86rem; }
            .bagian { margin-top: 68px; }
            .cerita { grid-template-columns: minmax(0, 1fr); gap: 0; justify-items: center; }
            .cerita .adegan { width: 100%; max-width: 300px; }
            .cerita .panah svg { width: 64px; margin: 34px 0 22px; transform: rotate(90deg); }
            .peta iframe { height: 260px; }
        }
    </style>
</head>
<body>
@php
    $pengguna = auth()->user();
    $peran    = strtolower($pengguna->role ?? '');
    $dasbor   = in_array($peran, ['admin', 'dosen', 'mahasiswa'], true) ? route($peran . '.dashboard') : url('/');
@endphp
    <a class="skip-link" href="#main">Lewati ke konten utama</a>

    <div class="wadah">
        <div class="buka{{ $pengguna ? ' sudah-masuk' : '' }}">
            <header class="atas">
                <a class="merek" href="{{ route('home') }}"><i class="bi bi-qr-code" aria-hidden="true"></i> Absensi Kampus</a>
                @auth
                    <a class="profil" href="{{ route('profile.index') }}" aria-label="Profil {{ $pengguna->name }}">
                        @include('partials.avatar', ['user' => $pengguna, 'ukuran' => 38])
                        <span class="nama-akun text-truncate">{{ $pengguna->name }}</span>
                    </a>
                @endauth
                <button type="button" id="btn-theme-toggle" class="icon-action" title="Ganti ke mode gelap" aria-label="Ganti ke mode gelap"><i class="bi bi-moon" aria-hidden="true"></i></button>
            </header>

            <main id="main" tabindex="-1" class="buka-isi" style="outline: none;">
                <div class="buka-teks">
                    <h1>
                        <span>Absen kuliah</span>
                        <span>cukup sekali</span>
                        <span class="garis">scan QR<svg viewBox="0 0 220 18" preserveAspectRatio="none" aria-hidden="true"><path pathLength="1" d="M3 9C62 3 142 2 217 6C152 7 92 10 48 15"/></svg></span>
                        <svg class="percik coret" viewBox="0 0 110 62" aria-hidden="true"><path pathLength="1" d="M8 26L22 42"/><path pathLength="1" d="M32 8L37 34"/><path pathLength="1" d="M56 4C56 16 52 26 46 36"/><path pathLength="1" d="M50 46C62 34 74 36 76 46C78 56 68 58 68 50C70 40 90 38 104 56"/></svg>
                    </h1>
                    <p>Arahkan ponsel ke QR di layar dosen, kehadiranmu langsung tercatat.</p>
                    <div class="buka-aksi">
                        @auth
                            <a href="{{ $dasbor }}" class="btn-tinta">Buka dashboard</a>
                            <form action="{{ route('logout') }}" method="POST" class="form-logout m-0">
                                @csrf
                                <button type="submit" class="tautan">Keluar</button>
                            </form>
                        @else
                            <a href="{{ route('mahasiswa.login') }}" class="btn-tinta">Masuk sebagai mahasiswa</a>
                            <a href="{{ route('dosen.login') }}" class="tautan">Masuk sebagai dosen</a>
                        @endauth
                    </div>
                </div>
                @include('partials.ponsel-3d')
            </main>

            <div class="pita">
                <span id="wib-date">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
                <span><strong id="wib-time">{{ now('Asia/Jakarta')->format('H:i:s') }}</strong> WIB</span>
            </div>
        </div>
    </div>

    <section class="wadah bagian" aria-labelledby="judul-cara">
        <h2 id="judul-cara">Begini caranya</h2>
        <ol class="cerita">
            <li class="adegan">
                <img src="{{ request()->getBasePath() }}/aset/3d/langkah-laptop.webp" width="760" height="640" loading="lazy" alt="">
                <h3>Dosen menampilkan QR</h3>
                <p>QR hanya berlaku selama sesi dibuka.</p>
            </li>
            <li class="panah" aria-hidden="true"><svg viewBox="0 0 88 40" class="coret"><path d="M4 26C24 6 52 4 80 22M66 23L81 23L77 8"/></svg></li>
            <li class="adegan">
                <img src="{{ request()->getBasePath() }}/aset/3d/langkah-pindai.webp" width="760" height="640" loading="lazy" alt="">
                <h3>Kamu scan</h3>
                <p>Lewat browser ponsel, tanpa pasang aplikasi.</p>
            </li>
            <li class="panah" aria-hidden="true"><svg viewBox="0 0 88 40" class="coret"><path d="M4 14C24 34 52 36 80 18M65 16L81 17L78 32"/></svg></li>
            <li class="adegan">
                <img src="{{ request()->getBasePath() }}/aset/3d/langkah-daftar.webp" width="760" height="640" loading="lazy" alt="">
                <h3>Kehadiran tercatat</h3>
                <p>Riwayat dan persentasenya bisa kamu cek kapan saja.</p>
            </li>
        </ol>
    </section>

    @guest
        <section class="wadah bagian akhir" aria-labelledby="judul-bantuan">
            <div>
                <h2 id="judul-bantuan">Kalau ada kendala</h2>
                <dl class="tanya-daftar">
                    <div><dt>Belum punya akun</dt><dd>Akun dibuatkan kampus, tidak perlu mendaftar sendiri.</dd></div>
                    <div><dt>Kamera tidak bisa scan</dt><dd>Ketik kode sesi yang tampil di layar dosen.</dd></div>
                    <div><dt>Lupa kata sandi</dt><dd>Hubungi bagian akademik kampus.</dd></div>
                </dl>
            </div>
            <div class="peta">
                <iframe src="https://www.google.com/maps?q=-7.5160446,110.5897566&amp;z=17&amp;output=embed" title="Peta lokasi Universitas Boyolali (UBY)" width="600" height="340" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                <div class="peta-kaki">
                    <span>Universitas Boyolali (UBY)</span>
                    <a href="https://maps.app.goo.gl/yTRndwFAtVQmf8QP9" target="_blank" rel="noopener" class="tautan">Buka peta<span class="visually-hidden"> di Google Maps (tab baru)</span></a>
                </div>
            </div>
        </section>
    @endguest

    <footer class="wadah bawah">
        @guest<a href="{{ route('admin.login') }}" aria-label="Login admin">&copy;</a>@else&copy;@endguest
        {{ date('Y') }} Absensi Kampus
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('partials.skrip-publik')
    <script>
        @if(session('success') || session('error'))
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: @json(session('error') ? 'error' : 'success'),
                title: @json(session('error') ?: session('success')),
                timer: @json(session('error') ? null : 4000),
                showConfirmButton: false,
                showCloseButton: true
            });
        @endif

        document.addEventListener('submit', function (e) {
            if (!e.target.classList.contains('form-logout')) return;
            e.preventDefault();
            Swal.fire({
                titleText: 'Keluar dari akun?',
                text: 'Kamu perlu masuk lagi untuk membuka dashboard.',
                icon: 'question',
                showCancelButton: true,
                reverseButtons: true,
                confirmButtonColor: '#3E54A0',
                cancelButtonColor: '#5A6072',
                confirmButtonText: 'Keluar',
                cancelButtonText: 'Batal'
            }).then(function (hasil) { if (hasil.isConfirmed) e.target.submit(); });
        });
    </script>
</body>
</html>
