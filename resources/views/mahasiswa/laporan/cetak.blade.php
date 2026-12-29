<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap kehadiran {{ auth()->user()->name }}</title>
    @include('partials.gaya-cetak')
</head>
<body onload="window.print()">
    @php $namaStatus = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa']; @endphp
    <header>
        <h1>Rekap kehadiran mahasiswa</h1>
        <p>Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB dari Absensi Kampus.</p>
    </header>
    <dl>
        <dt>Nama</dt><dd>{{ auth()->user()->name }}</dd>
        <dt>NIM</dt><dd>{{ $mahasiswa->nim ?? '-' }}</dd>
        <dt>Program studi</dt><dd>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</dd>
    </dl>
    <table>
        <thead><tr><th>No</th><th>Mata kuliah</th><th>Pertemuan</th><th>Tanggal kuliah</th><th>Dicatat</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($absensis as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $a->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? '-' }}</td>
                    <td>Ke-{{ $a->sesiAbsensi->pertemuan_ke ?? '-' }}</td>
                    <td>{{ $a->sesiAbsensi?->tanggal ? \Carbon\Carbon::parse($a->sesiAbsensi->tanggal)->translatedFormat('d M Y') : '-' }}</td>
                    <td>{{ $a->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                    <td>{{ $namaStatus[$a->status] ?? ucfirst($a->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada kehadiran yang tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
