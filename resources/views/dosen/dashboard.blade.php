@extends('layouts.app')

@section('title', 'Dashboard')
@section('role', 'dosen')
@section('tanpa_kepala', '1')

@push('styles')
    @include('partials.dash.gaya')
@endpush

@section('content')
@php
    $sesiPertama  = $sesiAktif->first();
    $jumlahJadwal = $jadwalHariIni->count();
    $berikutnya   = $jadwalHariIni->first(fn ($b) => !$b->sesi && ($b->aktif || $b->nanti));
    $angka        = fn ($n) => rtrim(rtrim(number_format($n, 1, ',', ''), '0'), ',');
@endphp

<div class="dash">
    <div class="dash-utama">
        <section class="hero" aria-label="Ringkasan hari ini">
            <div class="hero-isi">
                <h1>Halo, {{ trim(explode(',', auth()->user()->name)[0]) }}!</h1>
                @if(!$dosen)
                    <p>Data dosen untuk akun ini belum dibuat. Hubungi admin kampus agar NIDN dan mata kuliahmu didaftarkan.</p>
                @elseif(!$adaJadwal)
                    <p>Belum ada jadwal mengajar atas namamu. Setelah admin menetapkan jadwal, kamu bisa membuka sesi presensi dari sini.</p>
                @else
                    <p>
                        {{ $jumlahJadwal ? "Kamu mengajar {$jumlahJadwal} kelas hari ini." : 'Tidak ada kelas hari ini.' }}
                        {{ $jumlahIzin ? "{$jumlahIzin} pengajuan izin menunggu keputusanmu." : 'Tidak ada pengajuan izin yang menunggu.' }}
                    </p>
                    <div class="hero-aksi">
                        <a class="btn-putih" href="{{ route('dosen.absensi.create') }}"><i class="bi bi-qr-code" aria-hidden="true"></i> Buka sesi QR baru</a>
                        <a class="hero-tautan" href="{{ route('dosen.absensi.manual') }}">Isi absensi manual</a>
                    </div>
                @endif
            </div>

            <div class="hero-sisi">
                @if($sesiPertama)
                    <div>
                        <h2 class="hero-judul">{{ $sesiPertama->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}</h2>
                        <p class="hero-ket">Pertemuan ke-{{ $sesiPertama->pertemuan_ke }} sedang dibuka{{ $sesiAktif->count() > 1 ? ', ditambah ' . ($sesiAktif->count() - 1) . ' sesi lain' : '' }}</p>
                    </div>
                    <p class="hero-angka"><b>{{ $sesiPertama->hadir_count }}</b> <span>mahasiswa sudah hadir</span></p>
                    <div><a class="btn-putih" href="{{ route('dosen.absensi.show', $sesiPertama->id) }}">Tampilkan QR</a></div>
                @elseif($berikutnya)
                    <div>
                        <h2 class="hero-judul">{{ $berikutnya->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}</h2>
                        <p class="hero-ket">{{ $berikutnya->aktif ? 'Berlangsung sekarang' : 'Kelas berikutnya' }} di {{ $berikutnya->jadwal->ruang }}</p>
                    </div>
                    <p class="hero-angka"><b>{{ substr($berikutnya->jadwal->jam_mulai, 0, 5) }}</b> <span>sampai {{ substr($berikutnya->jadwal->jam_selesai, 0, 5) }}</span></p>
                    <div><a class="btn-putih" href="{{ route('dosen.absensi.create', ['jadwal_id' => $berikutnya->jadwal->id]) }}">Buka sesi kelas ini</a></div>
                @else
                    <div>
                        <h2 class="hero-judul">Tidak ada sesi yang terbuka</h2>
                        <p class="hero-ket">QR presensi dan jumlah mahasiswa hadir tampil di sini begitu kamu membuka sesi.</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="ui-card" aria-labelledby="judul-kelas">
            <div class="section-bar">
                <div>
                    <h2 id="judul-kelas">Kelas yang kamu ampu</h2>
                    @if($kelas->isNotEmpty())<p>Diurutkan dari kehadiran terendah</p>@endif
                </div>
                <a class="link-subtle" href="{{ route('dosen.laporan.index') }}">Lihat laporan</a>
            </div>
            @if($kelas->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-journal-bookmark" aria-hidden="true"></i>
                    <strong>Belum ada kelas</strong>
                    <p>Muncul setelah kamu punya mata kuliah dengan jadwal.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-stack">
                        <thead><tr><th>Mata kuliah</th><th>Rata-rata kehadiran</th><th>Pertemuan terlaksana</th></tr></thead>
                        <tbody>
                            @foreach($kelas as $k)
                                <tr>
                                    <td>@if($k->milik)<a class="nama" href="{{ route('dosen.matakuliah.show', $k->id) }}">{{ $k->nama }}</a>@else<strong>{{ $k->nama }}</strong>@endif <span class="subnama">{{ $k->kode }}</span></td>
                                    <td data-label="Kehadiran">
                                        @if($k->persen === null)
                                            <span class="subnama">Belum ada sesi ditutup</span>
                                        @else
                                            <div class="kelas-ukur"><span class="meter" aria-hidden="true"><span style="--val: {{ $k->persen }}"></span></span><b>{{ $angka($k->persen) }}%</b></div>
                                        @endif
                                    </td>
                                    <td data-label="Pertemuan">
                                        <div class="kelas-ukur"><span class="meter" aria-hidden="true"><span style="--val: {{ min(100, $k->selesai / $k->target * 100) }}"></span></span><span class="jumlah">{{ $k->selesai }} dari {{ $k->target }}</span></div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="di-kanvas" aria-labelledby="judul-izin">
            <div class="section-bar">
                <h2 id="judul-izin">Izin menunggu</h2>
                <a class="link-subtle" href="{{ route('dosen.izin.index') }}">{{ $jumlahIzin > 4 ? "Semua ({$jumlahIzin})" : 'Lihat semua' }}</a>
            </div>
            @if($izinMenunggu->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-envelope-check" aria-hidden="true"></i>
                    <strong>Tidak ada izin yang menunggu</strong>
                    <p>Pengajuan izin atau sakit dari mahasiswa akan muncul di sini untuk ditinjau.</p>
                </div>
            @else
                <ul class="row-list dua-kolom">
                    @foreach($izinMenunggu as $izin)
                        <li class="row-card">
                            @include('partials.avatar', ['user' => $izin->mahasiswa?->user])
                            <span class="isi">
                                <strong>{{ $izin->mahasiswa->user->name ?? 'Mahasiswa' }}</strong>
                                <span>{{ ucfirst($izin->jenis) }}, {{ $izin->jadwal->mataKuliah->nama_mk ?? 'mata kuliah' }}, {{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('d M') }}</span>
                            </span>
                            <a class="btn-soft btn-kecil" href="{{ route('dosen.izin.index') }}#izin-{{ $izin->id }}" aria-label="Tinjau izin {{ $izin->mahasiswa->user->name ?? 'mahasiswa' }}">Tinjau</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <div class="dash-rail">
        @include('partials.dash.linimasa', [
            'baris'  => $jadwalHariIni,
            'peran'  => 'dosen',
            'judul'  => 'Mengajar hari ini',
            'kosong' => ['Tidak ada kelas hari ini', 'Lihat jadwal mingguan untuk kelas berikutnya.', route('dosen.jadwal.index'), 'Buka jadwal'],
        ])
        @include('partials.dash.sesi', [
            'daftar' => $sesiTerbaru,
            'url'    => fn ($s) => route('dosen.absensi.show', $s->id),
            'semua'  => route('dosen.absensi.index'),
            'kosong' => 'Sesi yang kamu buka akan tercatat di sini beserta jumlah hadirnya.',
        ])
    </div>
</div>
@endsection
