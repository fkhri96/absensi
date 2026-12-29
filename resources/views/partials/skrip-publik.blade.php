{{-- Tema dan jam WIB untuk halaman tanpa sidebar: welcome dan login. --}}
<script>
    (function () {
        var akar = document.documentElement;
        var tombol = document.getElementById('btn-theme-toggle');
        function perbarui() {
            var gelap = akar.getAttribute('data-theme') === 'dark';
            var label = gelap ? 'Ganti ke mode terang' : 'Ganti ke mode gelap';
            tombol.querySelector('i').className = gelap ? 'bi bi-sun' : 'bi bi-moon';
            tombol.title = label;
            tombol.setAttribute('aria-label', label);
        }
        tombol.addEventListener('click', function () {
            var baru = akar.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            akar.setAttribute('data-theme', baru);
            akar.setAttribute('data-bs-theme', baru);
            try { localStorage.setItem('absensi_theme', baru); } catch (e) {}
            perbarui();
        });
        perbarui();
    })();

    // Jam mengikuti waktu server, bukan jam perangkat
    (function () {
        var elJam = document.getElementById('wib-time');
        var elTanggal = document.getElementById('wib-date');
        var selisih = {{ (int) round(microtime(true) * 1000) }} - Date.now();
        var fJam = new Intl.DateTimeFormat('en-GB', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' });
        var fTanggal = new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        (function detak() {
            var kini = new Date(Date.now() + selisih);
            elJam.textContent = fJam.format(kini);
            elTanggal.textContent = fTanggal.format(kini);
            setTimeout(detak, 1000 - (kini.getTime() % 1000) + 5);
        })();
    })();
</script>
