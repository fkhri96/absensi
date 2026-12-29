@php
    $idDosenMenu = \App\Models\Dosen::where('user_id', auth()->id())->value('id');
    $izinMenunggu = $idDosenMenu
        ? \App\Models\Perizinan::where('dosen_id', $idDosenMenu)->where('status', 'pending')->count()
        : 0;
@endphp
@include('partials.menu.item', ['rute' => 'dosen.dashboard', 'ikon' => 'bi-grid-1x2', 'nama' => 'Dashboard'])
@include('partials.menu.item', ['rute' => 'dosen.absensi.index', 'pola' => ['dosen.absensi.index', 'dosen.absensi.create', 'dosen.absensi.show'], 'ikon' => 'bi-qr-code', 'nama' => 'Sesi Absensi QR'])
@include('partials.menu.item', ['rute' => 'dosen.absensi.manual', 'pola' => 'dosen.absensi.manual*', 'ikon' => 'bi-clipboard-check', 'nama' => 'Absensi Manual'])
@include('partials.menu.item', ['rute' => 'dosen.matakuliah.index', 'pola' => 'dosen.matakuliah.*', 'ikon' => 'bi-journal-bookmark', 'nama' => 'Mata Kuliah'])
@include('partials.menu.item', ['rute' => 'dosen.jadwal.index', 'pola' => 'dosen.jadwal.*', 'ikon' => 'bi-calendar3', 'nama' => 'Jadwal Mengajar'])
@include('partials.menu.item', ['rute' => 'dosen.izin.index', 'pola' => 'dosen.izin.*', 'ikon' => 'bi-envelope-paper', 'nama' => 'Persetujuan Izin', 'lencana' => $izinMenunggu])
@include('partials.menu.item', ['rute' => 'dosen.mahasiswa.index', 'pola' => 'dosen.mahasiswa.*', 'ikon' => 'bi-people', 'nama' => 'Mahasiswa'])
@include('partials.menu.item', ['rute' => 'dosen.laporan.index', 'pola' => 'dosen.laporan.*', 'ikon' => 'bi-bar-chart', 'nama' => 'Laporan'])
@include('partials.menu.item', ['rute' => 'dosen.profile.index', 'pola' => ['dosen.profile.*', 'profile.*'], 'ikon' => 'bi-person', 'nama' => 'Profil'])
