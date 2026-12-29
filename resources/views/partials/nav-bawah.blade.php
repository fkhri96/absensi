{{--
    Navigasi bawah untuk ponsel dan tablet, bentuknya sama dengan layar ponsel di model 3D welcome.
    Tombol tengah oranye khusus untuk QR. "Menu" membuka laci berisi semua halaman.
    Var: $peran, $jumlahIzin
--}}
@php
    $isiNav = [
        'mahasiswa' => [
            ['mahasiswa.dashboard', 'mahasiswa.dashboard', 'bi-house', 'Beranda'],
            ['mahasiswa.jadwal.index', 'mahasiswa.jadwal.*', 'bi-calendar3', 'Jadwal'],
            ['mahasiswa.absensi.index', 'mahasiswa.absensi.*', 'bi-qr-code-scan', 'Scan', true],
            ['mahasiswa.statistik.index', 'mahasiswa.statistik.*', 'bi-bar-chart', 'Statistik'],
        ],
        'dosen' => [
            ['dosen.dashboard', 'dosen.dashboard', 'bi-house', 'Beranda'],
            ['dosen.jadwal.index', 'dosen.jadwal.*', 'bi-calendar3', 'Jadwal'],
            ['dosen.absensi.index', ['dosen.absensi.index', 'dosen.absensi.create', 'dosen.absensi.show'], 'bi-qr-code', 'Sesi QR', true],
            ['dosen.izin.index', 'dosen.izin.*', 'bi-envelope-paper', 'Izin', false, $jumlahIzin ?? 0],
        ],
        'admin' => [
            ['admin.dashboard', 'admin.dashboard', 'bi-house', 'Beranda'],
            ['admin.mahasiswa.index', 'admin.mahasiswa.*', 'bi-people', 'Mahasiswa'],
            ['admin.absensi.index', 'admin.absensi.*', 'bi-clipboard-check', 'Absensi'],
            ['admin.laporan.index', 'admin.laporan.*', 'bi-bar-chart', 'Laporan'],
        ],
    ][$peran] ?? [];
@endphp
<nav class="nav-bawah" aria-label="Navigasi cepat">
    <div class="nav-bawah-isi">
        @foreach($isiNav as $n)
            @php $aktif = request()->routeIs(...(array) $n[1]); @endphp
            <a href="{{ route($n[0]) }}" class="nav-bawah-item {{ !empty($n[4]) ? 'is-qr' : '' }} {{ $aktif ? 'is-aktif' : '' }}" @if($aktif) aria-current="page" @endif>
                <span class="nav-bawah-ikon"><i class="bi {{ $n[2] }}{{ $aktif && in_array($n[2], ['bi-house', 'bi-people', 'bi-bar-chart', 'bi-envelope-paper'], true) ? '-fill' : '' }}" aria-hidden="true"></i>@if(!empty($n[5]))<b aria-label="{{ $n[5] }} menunggu">{{ $n[5] > 9 ? '9+' : $n[5] }}</b>@endif</span>
                <span>{{ $n[3] }}</span>
            </a>
        @endforeach
        <button type="button" class="nav-bawah-item" id="btn-menu" aria-label="Buka menu" aria-controls="sidebar" aria-expanded="false" onclick="toggleSidebar()">
            <span class="nav-bawah-ikon"><i class="bi bi-list" aria-hidden="true"></i></span>
            <span>Menu</span>
        </button>
    </div>
</nav>
