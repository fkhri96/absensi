@extends('layouts.app')

@section('title', 'Dashboard')
@section('role', 'admin')
@section('tanpa_kepala', '1')

@push('styles')
    @include('partials.dash.gaya')
@endpush

@section('content')
@php
    $jadwalAda    = $jadwalHariIni->count();
    $jadwalDibuka = $jadwalHariIni->filter(fn ($b) => $b->sesi)->count();
    $belumJadwal  = $master['matakuliah'] - $matkulTerjadwal;
    $namaStatus   = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'];
    $radius       = $lokasi ? rtrim(rtrim(number_format($lokasi->radius_meter / 1000, 1, ',', ''), '0'), ',') : null;
    $modul        = [
        ['admin.mahasiswa.index', 'Mahasiswa', $master['mahasiswa'], 'bi-people'],
        ['admin.dosen.index', 'Dosen', $master['dosen'], 'bi-person-workspace'],
        ['admin.matakuliah.index', 'Mata kuliah', $master['matakuliah'], 'bi-journal-bookmark'],
        ['admin.jadwal.index', 'Jadwal', $master['jadwal'], 'bi-calendar3'],
        ['admin.prodi.index', 'Program studi', $master['prodi'], 'bi-diagram-3'],
        ['admin.fakultas.index', 'Fakultas', $master['fakultas'], 'bi-building'],
    ];
@endphp

<div class="dash">
    <div class="dash-utama">
        <section class="hero" aria-label="Ringkasan hari ini">
            <div class="hero-isi">
                <h1>Halo, {{ trim(explode(',', auth()->user()->name)[0]) }}!</h1>
                <p>
                    {{ $jadwalAda ? "Ada {$jadwalAda} jadwal kuliah hari ini, " . ($jadwalDibuka ? "{$jadwalDibuka} sudah membuka sesi presensi." : 'belum ada yang membuka sesi presensi.') : 'Tidak ada jadwal kuliah hari ini.' }}
                    {{ $lokasi ? '' : 'Titik lokasi kampus belum diatur.' }}
                    {{ $belumJadwal > 0 ? "{$belumJadwal} mata kuliah belum punya jadwal." : '' }}
                </p>
                <div class="hero-aksi">
                    <a class="btn-putih" href="{{ route('admin.absensi.index') }}"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Lihat data absensi</a>
                    <a class="hero-tautan" href="{{ route('admin.qr.index') }}">Atur radius dan QR</a>
                </div>
            </div>
            <div class="hero-sisi">
                <p class="hero-angka"><b>{{ number_format($hadirHariIni, 0, ',', '.') }}</b> <span>kehadiran tercatat hari ini</span></p>
                <dl class="hero-rinci">
                    <div><dt>Sesi terbuka</dt><dd>{{ $sesiAktif }}</dd></div>
                    <div><dt>Radius kampus</dt><dd>{{ $radius ? $radius . ' km' : 'Belum diatur' }}</dd></div>
                </dl>
            </div>
        </section>

        <div class="dash-dua">
            <section class="ui-card" aria-labelledby="judul-prodi">
                <div class="section-bar">
                    <div>
                        <h2 id="judul-prodi">Kehadiran per prodi</h2>
                        <p>{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                    <a class="link-subtle" href="{{ route('admin.laporan.index') }}">Laporan</a>
                </div>
                @include('partials.dash.peringkat', [
                    'data'   => $perProdi,
                    'kosong' => 'Terisi setelah ada sesi presensi yang ditutup bulan ini.',
                ])
            </section>

            <section class="ui-card" aria-labelledby="judul-status">
                <div class="section-bar">
                    <div>
                        <h2 id="judul-status">Status presensi</h2>
                        <p>{{ now()->translatedFormat('F Y') }}</p>
                    </div>
                </div>
                @include('partials.dash.cincin', [
                    'jumlah' => $statusBulanIni,
                    'kosong' => 'Terisi begitu ada mahasiswa yang scan atau diabsen manual.',
                ])
            </section>
        </div>

        <section class="ui-card" aria-labelledby="judul-master">
            <div class="section-bar"><h2 id="judul-master">Data master</h2></div>
            <ul class="modul">
                @foreach($modul as [$rute, $nama, $jumlah, $ikon])
                    <li><a href="{{ route($rute) }}"><i class="bi {{ $ikon }}" aria-hidden="true"></i><b>{{ number_format($jumlah, 0, ',', '.') }}</b><span>{{ $nama }}</span></a></li>
                @endforeach
            </ul>
        </section>

        <section class="ui-card" aria-labelledby="judul-aktivitas">
            <div class="section-bar">
                <h2 id="judul-aktivitas">Presensi terakhir masuk</h2>
                <a class="link-subtle" href="{{ route('admin.laporan.index') }}">Buka laporan</a>
            </div>
            @if($aktivitasTerbaru->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                    <strong>Belum ada presensi</strong>
                    <p>Catatan muncul begitu mahasiswa melakukan scan atau dosen mengisi absensi manual.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-stack">
                        <thead><tr><th>Mahasiswa</th><th>Mata kuliah</th><th>Status</th><th>Waktu</th></tr></thead>
                        <tbody>
                            @foreach($aktivitasTerbaru as $a)
                                <tr>
                                    <td><strong>{{ $a->mahasiswa->user->name ?? 'Mahasiswa' }}</strong> <span class="subnama kode">{{ $a->mahasiswa->nim ?? '' }}</span></td>
                                    <td data-label="Mata kuliah"><span>{{ $a->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? '-' }} <span class="subnama">Pertemuan {{ $a->sesiAbsensi->pertemuan_ke ?? '-' }}</span></span></td>
                                    <td data-label="Status"><span class="status-pill s-{{ $a->status }}">{{ $namaStatus[$a->status] ?? ucfirst($a->status) }}</span></td>
                                    <td data-label="Waktu">{{ $a->created_at?->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>

    <div class="dash-rail">
        @include('partials.dash.linimasa', [
            'baris'  => $jadwalHariIni->take(6),
            'sisa'   => max(0, $jadwalAda - 6),
            'semua'  => route('admin.jadwal.index'),
            'peran'  => 'admin',
            'judul'  => 'Jadwal hari ini',
            'kosong' => ['Tidak ada jadwal kuliah hari ini', 'Jadwal kampus diatur di menu Jadwal.', route('admin.jadwal.index'), 'Buka jadwal'],
        ])
        @include('partials.dash.sesi', [
            'daftar' => $sesiTerbaru,
            'url'    => fn ($s) => route('admin.absensi.index', ['search' => $s->jadwal->mataKuliah->nama_mk ?? '', 'tanggal' => substr($s->tanggal, 0, 10)]),
            'semua'  => route('admin.absensi.index'),
            'kosong' => 'Sesi yang dibuka dosen akan tercatat di sini.',
        ])
    </div>
</div>
@endsection
