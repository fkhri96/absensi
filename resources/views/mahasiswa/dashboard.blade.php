@extends('layouts.app')

@section('title', 'Dashboard')
@section('role', 'mahasiswa')
@section('tanpa_kepala', '1')

@push('styles')
    @include('partials.dash.gaya')
@endpush

@section('content')
@php
    $jumlahJadwal = $jadwalHariIni->count();
    $jumlahSesi   = $sesiTerbuka->count();
    $sesiPertama  = $sesiTerbuka->first();
    $angka        = fn ($n) => rtrim(rtrim(number_format($n, 1, ',', ''), '0'), ',');
    $selisih      = $persentase === null ? null : round($persentase - $batas, 1);
@endphp

<div class="dash">
    <div class="dash-utama">
        <section class="hero" aria-label="Ringkasan hari ini">
            <div class="hero-isi">
                <h1>Halo, {{ trim(explode(',', auth()->user()->name)[0]) }}!</h1>
                @if($mahasiswa)
                    <p>{{ $jumlahJadwal ? "Kamu punya {$jumlahJadwal} jadwal kuliah hari ini" : 'Kamu tidak punya jadwal kuliah hari ini' }}{{ $jumlahSesi ? " dan {$jumlahSesi} sesi presensi menunggu kamu scan." : '.' }}</p>
                    <div class="hero-aksi">
                        <a class="btn-putih" href="{{ route('mahasiswa.absensi.index') }}"><i class="bi bi-qr-code-scan" aria-hidden="true"></i> Scan QR absensi</a>
                        <a class="hero-tautan" href="{{ route('mahasiswa.izin.index') }}">Ajukan izin</a>
                    </div>
                @else
                    <p>Data mahasiswa untuk akun ini belum dibuat. Hubungi admin kampus agar NIM dan program studimu didaftarkan, setelah itu jadwal dan presensi akan muncul di sini.</p>
                @endif
            </div>

            <div class="hero-sisi">
                <div class="pemindai">
                    <span class="pemindai-bingkai" aria-hidden="true">
                        <svg viewBox="0 0 92 92" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"><path d="M4 24V12a8 8 0 0 1 8-8h12M68 4h12a8 8 0 0 1 8 8v12M88 68v12a8 8 0 0 1-8 8H68M24 88H12a8 8 0 0 1-8-8V68"/></svg>
                        <i class="bi bi-qr-code"></i>
                    </span>
                    <div>
                        @if($sesiPertama)
                            <h2 class="hero-judul">{{ $sesiPertama->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}</h2>
                            <p class="hero-ket">Pertemuan ke-{{ $sesiPertama->pertemuan_ke }} sedang dibuka{{ $jumlahSesi > 1 ? ', ditambah ' . ($jumlahSesi - 1) . ' sesi lain' : '' }}</p>
                        @else
                            <h2 class="hero-judul">Tidak ada sesi terbuka</h2>
                            <p class="hero-ket">Berubah saat dosenmu membuka presensi</p>
                        @endif
                    </div>
                </div>
                @if($lokasi)
                    <div class="gps-baris">
                        <button type="button" id="btnCekJarak"
                                data-lat="{{ $lokasi->latitude }}" data-lng="{{ $lokasi->longitude }}" data-radius="{{ $lokasi->radius_meter }}">
                            <i class="bi bi-geo-alt" aria-hidden="true"></i> Cek jarak ke kampus
                        </button>
                        <output id="hasilJarak" aria-live="polite">Radius {{ $angka($lokasi->radius_meter / 1000) }} km</output>
                    </div>
                @endif
            </div>
        </section>

        <section class="ui-card" aria-labelledby="judul-rekap">
            <div class="section-bar">
                <h2 id="judul-rekap">Rekap kehadiran</h2>
                <a class="link-subtle" href="{{ route('mahasiswa.statistik.index') }}">Lihat statistik</a>
            </div>
            @if($persentase !== null)
                <div class="sorot">
                    <div class="sorot-angka">
                        <b>{{ $angka($persentase) }}%</b>
                        <span>hadir dari {{ $totalSesi }} sesi di semua mata kuliah</span>
                    </div>
                    <span class="status-pill {{ $selisih >= 0 ? 's-hadir' : 's-alpha' }}">{{ $angka(abs($selisih)) }} poin di {{ $selisih >= 0 ? 'atas' : 'bawah' }} batas ujian</span>
                </div>
            @endif
            @include('partials.dash.batang', [
                'data'   => $perBulan,
                'kosong' => 'Grafik terisi setelah kehadiran pertamamu tercatat.',
            ])
        </section>

        <section class="ui-card" aria-labelledby="judul-mk">
            <div class="section-bar">
                <div>
                    <h2 id="judul-mk">Kehadiran per mata kuliah</h2>
                    @if($perMataKuliah->isNotEmpty())<p>Yang terendah tampil lebih dulu</p>@endif
                </div>
                <a class="link-subtle" href="{{ route('mahasiswa.riwayat.index') }}">Buka riwayat</a>
            </div>
            @include('partials.dash.donat', [
                'data'   => $perMataKuliah,
                'kosong' => 'Persentase tiap mata kuliah muncul setelah presensi pertamamu.',
            ])
        </section>

        <section class="di-kanvas" aria-labelledby="judul-dosen">
            <div class="section-bar">
                <h2 id="judul-dosen">Dosen pengampu</h2>
                <a class="link-subtle" href="{{ route('mahasiswa.matakuliah.index') }}">Semua mata kuliah</a>
            </div>
            @if($pengampu->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-person-workspace" aria-hidden="true"></i>
                    <strong>Belum ada dosen pengampu</strong>
                    <p>Daftar ini terisi setelah admin menetapkan dosen untuk mata kuliah di program studimu.</p>
                </div>
            @else
                <ul class="row-list dua-kolom">
                    @foreach($pengampu as $p)
                        <li class="row-card">
                            @include('partials.avatar', ['user' => $p->user])
                            <span class="isi">
                                <strong>{{ $p->user->name }}</strong>
                                <span>{{ $p->mataKuliah }}</span>
                            </span>
                            <a class="icon-action" href="mailto:{{ $p->user->email }}" title="Kirim email" aria-label="Kirim email ke {{ $p->user->name }}"><i class="bi bi-envelope" aria-hidden="true"></i></a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <div class="dash-rail">
        @include('partials.dash.linimasa', [
            'baris'  => $jadwalHariIni,
            'peran'  => 'mahasiswa',
            'judul'  => 'Kuliah hari ini',
            'kosong' => ['Tidak ada kuliah hari ini', 'Lihat jadwal mingguan untuk kelas berikutnya.', route('mahasiswa.jadwal.index'), 'Buka jadwal'],
        ])

        <section class="di-kanvas" aria-labelledby="judul-notif">
            <div class="section-bar">
                <h2 id="judul-notif">Notifikasi terbaru</h2>
                <a class="link-subtle" href="{{ route('mahasiswa.notifikasi.index') }}">Lihat semua</a>
            </div>
            @if($aktivitas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-bell" aria-hidden="true"></i>
                    <strong>Belum ada notifikasi</strong>
                    <p>Sesi yang dibuka, hasil pengajuan izin, dan catatan kehadiran akan muncul di sini.</p>
                </div>
            @else
                @include('partials.dash.aktivitas')
            @endif
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Cek jarak ke kampus. Posisi hanya dihitung di perangkat, tidak dikirim ke server.
    (function () {
        var tombol = document.getElementById('btnCekJarak');
        var hasil  = document.getElementById('hasilJarak');
        if (!tombol) return;

        function jarakMeter(lat1, lng1, lat2, lng2) {
            var rad = Math.PI / 180;
            var a = Math.pow(Math.sin((lat2 - lat1) * rad / 2), 2)
                + Math.cos(lat1 * rad) * Math.cos(lat2 * rad) * Math.pow(Math.sin((lng2 - lng1) * rad / 2), 2);
            return 6371000 * 2 * Math.asin(Math.sqrt(a));
        }
        function tulis(teks, kelas) { hasil.textContent = teks; hasil.className = kelas || ''; }

        tombol.addEventListener('click', function () {
            if (!navigator.geolocation) { tulis('Browser ini tidak mendukung lokasi.', 'gagal'); return; }
            tombol.disabled = true;
            tulis('Mencari lokasimu...');
            navigator.geolocation.getCurrentPosition(function (pos) {
                tombol.disabled = false;
                var j = jarakMeter(pos.coords.latitude, pos.coords.longitude, +tombol.dataset.lat, +tombol.dataset.lng);
                var teks = j < 1000 ? Math.round(j) + ' m' : (j / 1000).toFixed(1).replace('.', ',') + ' km';
                if (j <= +tombol.dataset.radius) tulis(teks + ' dari kampus, di dalam radius.', 'ok');
                else tulis(teks + ' dari kampus, di luar radius.', 'gagal');
            }, function (err) {
                tombol.disabled = false;
                tulis(err.code === 1 ? 'Izin lokasi ditolak. Aktifkan di pengaturan browser.' : 'Lokasi tidak ditemukan. Coba lagi di tempat terbuka.', 'gagal');
            }, { enableHighAccuracy: true, timeout: 12000 });
        });
    })();
</script>
@endpush
