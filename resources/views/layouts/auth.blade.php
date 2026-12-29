<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#3E54A0">
    <title>@yield('title', 'Masuk') | Absensi Kampus</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @include('partials.tokens')
    @include('partials.komponen')
    <style>
        :root { --masuk-sisi: var(--p-indigo-600); }
        [data-theme="dark"] { --masuk-sisi: #384D9E; }

        .masuk { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); min-height: 100vh; min-height: 100dvh; padding: 20px; }

        /* Panel dua warna, motif yang sama dengan sidebar */
        .masuk-panel { display: grid; grid-template-rows: 1fr auto; border-radius: var(--radius-shell); background: var(--brand-panel); color: #fff; overflow: hidden; }
        .masuk-atas { padding: 32px 40px 40px; }
        .merek { display: inline-flex; align-items: center; gap: 12px; min-height: 44px; color: inherit; font-size: 1.15rem; font-weight: 700; letter-spacing: -.01em; text-decoration: none; }
        .merek .bi { font-size: 22px; line-height: 1; }
        .masuk-panel :focus-visible { outline-color: #fff; }
        .masuk-judul { max-width: 18ch; margin: 44px 0 14px; font-size: clamp(1.7rem, 2.7vw, 2.4rem); font-weight: 700; line-height: 1.15; letter-spacing: -.03em; }
        .masuk-lead { max-width: 44ch; margin: 0; color: #E6EAF9; font-size: 1rem; line-height: 1.6; }
        .masuk-bawah { display: grid; grid-template-columns: auto minmax(0, 1fr); align-items: center; gap: 24px 36px; padding: 36px 40px; border-radius: var(--radius-shell) var(--radius-shell) 0 0; background: var(--masuk-sisi); }
        .bingkai { position: relative; display: grid; place-items: center; width: clamp(120px, 13vw, 172px); aspect-ratio: 1; color: #fff; }
        .bingkai > svg:first-child { position: absolute; inset: 0; width: 100%; height: 100%; }
        .bingkai .isi-qr { width: 56%; height: 56%; }
        .langkah { display: grid; gap: 14px; margin: 0; padding: 0; list-style: none; counter-reset: langkah; }
        .langkah li { display: grid; grid-template-columns: 22px minmax(0, 1fr); gap: 10px; color: #fff; font-size: .95rem; line-height: 1.5; counter-increment: langkah; }
        .langkah li::before { content: counter(langkah) "."; font-weight: 700; font-variant-numeric: tabular-nums; }

        .masuk-utama { display: grid; grid-template-rows: auto 1fr auto; justify-items: center; min-width: 0; padding: 0 clamp(0px, 3vw, 40px); }
        .masuk-bar { display: flex; align-items: center; gap: 12px; width: 100%; min-height: 44px; }
        .masuk-bar .merek { display: none; color: var(--text); }
        .jam-wib { margin-left: auto; color: var(--text-secondary); font-size: .86rem; font-variant-numeric: tabular-nums; }
        .jam-wib strong { color: var(--text); font-weight: 700; }
        .masuk-kartu { align-self: center; width: 100%; max-width: 456px; margin: 24px 0; padding: 38px 36px; border: 1px solid var(--card-border); border-radius: 24px; background: var(--surface); }
        .masuk-kartu h1 { margin: 0 0 6px; font-size: 1.65rem; line-height: 1.2; letter-spacing: -.025em; }
        .masuk-sub { margin: 0 0 26px; color: var(--text-secondary); font-size: .95rem; }
        .masuk-isian + .masuk-isian { margin-top: 18px; }
        .masuk-kartu .form-control { min-height: 48px; }
        .sandi { position: relative; }
        .sandi .form-control { padding-right: 56px; }
        .sandi .icon-action { position: absolute; top: 2px; right: 4px; width: 44px; height: 44px; }
        .masuk-kartu .btn-brand { width: 100%; min-height: 48px; margin-top: 26px; }
        .masuk-bantu { margin: 20px 0 0; color: var(--muted); font-size: .86rem; line-height: 1.6; }
        .masuk-bantu a { display: flex; align-items: center; width: fit-content; min-height: 44px; }
        .masuk-kaki { margin: 0; padding: 12px 0; color: var(--muted); font-size: .82rem; }

        @media (max-width: 991.98px) {
            .masuk { grid-template-columns: minmax(0, 1fr); padding: 12px 16px 16px; }
            .masuk-panel { display: none; }
            .masuk-bar .merek { display: inline-flex; }
        }
        @media (max-width: 575.98px) {
            .masuk-kartu { padding: 28px 20px; }
            .jam-wib .tanggal { display: none; }
            .masuk-bar .merek { gap: 9px; font-size: 1.02rem; }
            .masuk-bar > * { white-space: nowrap; }
        }
    </style>
</head>
<body>
<div class="masuk">
    <aside class="masuk-panel" aria-label="Tentang Absensi Kampus">
        <div class="masuk-atas">
            <a class="merek" href="{{ route('home') }}"><i class="bi bi-qr-code" aria-hidden="true"></i> Absensi Kampus</a>
            <p class="masuk-judul">@yield('brand_title', 'Presensi kampus, cukup sekali pindai.')</p>
            <p class="masuk-lead">@yield('brand_lead', 'Dosen membuka sesi, mahasiswa memindai QR, dan rekap kehadiran tersusun sendiri.')</p>
        </div>
        <div class="masuk-bawah">
            <span class="bingkai" aria-hidden="true">
                <svg viewBox="0 0 92 92" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M4 22V11a7 7 0 0 1 7-7h11M70 4h11a7 7 0 0 1 7 7v11M88 70v11a7 7 0 0 1-7 7H70M22 88H11a7 7 0 0 1-7-7V70"/></svg>
                @include('partials.pola-qr', ['kelas' => 'isi-qr'])
            </span>
            <ol class="langkah">
                @hasSection('langkah')
                    @yield('langkah')
                @else
                    <li>Dosen membuka sesi dan menampilkan QR</li>
                    <li>Mahasiswa memindainya dari ponsel</li>
                    <li>Kehadiran masuk ke rekap</li>
                @endif
            </ol>
        </div>
    </aside>

    <main class="masuk-utama">
        <div class="masuk-bar">
            <a class="merek" href="{{ route('home') }}"><i class="bi bi-qr-code" aria-hidden="true"></i> Absensi Kampus</a>
            <span class="jam-wib"><span class="tanggal"><span id="wib-date">{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>, </span><strong id="wib-time">{{ now('Asia/Jakarta')->format('H:i:s') }}</strong> WIB</span>
            <button type="button" id="btn-theme-toggle" class="icon-action" title="Ganti ke mode gelap" aria-label="Ganti ke mode gelap"><i class="bi bi-moon" aria-hidden="true"></i></button>
        </div>

        <div class="masuk-kartu">
            @yield('content')
        </div>

        <p class="masuk-kaki">&copy; {{ date('Y') }} Sistem Absensi Kampus</p>
    </main>
</div>

@include('partials.skrip-publik')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var isian = document.getElementById(tombol.dataset.togglePassword);
            var tampil = isian.type === 'password';
            isian.type = tampil ? 'text' : 'password';
            tombol.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    });

    // Cegah klik ganda selama login diperiksa
    document.querySelectorAll('form.form-masuk').forEach(function (form) {
        var tombol = form.querySelector('[type="submit"]');
        var teks = tombol.textContent;
        form.addEventListener('submit', function () { tombol.disabled = true; tombol.textContent = 'Memeriksa...'; });
        // Tombol Back browser bisa mengembalikan halaman dalam keadaan terkunci
        window.addEventListener('pageshow', function (e) { if (e.persisted) { tombol.disabled = false; tombol.textContent = teks; } });
    });
</script>
</body>
</html>
