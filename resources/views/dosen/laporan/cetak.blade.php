<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap kehadiran perkuliahan</title>
    @include('partials.gaya-cetak')
</head>
<body onload="window.print()">
    <header>
        <h1>Rekap kehadiran perkuliahan</h1>
        <p>{{ $mataKuliah ? $mataKuliah->nama_mk . ' (' . $mataKuliah->kode_mk . ')' : 'Semua mata kuliah yang diampu' }}</p>
        <p>Dosen: {{ auth()->user()->name }}. Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WIB.</p>
    </header>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>Mata kuliah</th><th>Pertemuan</th><th>Materi</th><th class="angka">Hadir</th><th class="angka">Izin / sakit</th><th class="angka">Alpa</th></tr></thead>
        <tbody>
            @forelse($sesis as $i => $sesi)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d M Y') }}</td>
                    <td>{{ $sesi->jadwal->mataKuliah->nama_mk ?? '-' }}</td>
                    <td>Ke-{{ $sesi->pertemuan_ke }}</td>
                    <td>{{ $sesi->materi ?: '-' }}</td>
                    <td class="angka">{{ $sesi->absensis->where('status', 'hadir')->count() }}</td>
                    <td class="angka">{{ $sesi->absensis->whereIn('status', ['izin', 'sakit'])->count() }}</td>
                    <td class="angka">{{ $sesi->absensis->where('status', 'alpha')->count() }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Belum ada pertemuan yang tercatat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
