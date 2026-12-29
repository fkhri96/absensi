@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan kehadiran')
@section('page_subtitle', 'Rekap tiap pertemuan di mata kuliah yang kamu ampu.')
@section('page_actions')
    <a href="{{ route('dosen.laporan.cetak', array_filter(['mata_kuliah_id' => $selectedMk])) }}" target="_blank" rel="noopener" class="btn-brand"><i class="bi bi-printer" aria-hidden="true"></i> Cetak rekap</a>
@endsection

@section('content')
<section class="ui-card">
    <form action="{{ route('dosen.laporan.index') }}" method="GET" class="toolbar">
        <div class="isian isian-lebar" style="max-width: 420px;">
            <label for="mata_kuliah_id" class="form-label">Mata kuliah</label>
            <select name="mata_kuliah_id" id="mata_kuliah_id" class="form-select">
                <option value="">Semua mata kuliah</option>
                @foreach($mataKuliahs as $mk)
                    <option value="{{ $mk->id }}" @selected($selectedMk == $mk->id)>{{ $mk->nama_mk }} ({{ $mk->kode_mk }})</option>
                @endforeach
            </select>
        </div>
        <div class="tombol">
            <button type="submit" class="btn-soft">Terapkan</button>
            @if($selectedMk)<a href="{{ route('dosen.laporan.index') }}" class="btn-ghost">Hapus saringan</a>@endif
        </div>
    </form>

    @if($sesis->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-bar-chart', 'judul' => 'Belum ada pertemuan', 'isi' => 'Rekap terisi setelah kamu membuka sesi QR atau mengisi absensi manual.'])
    @else
        <div class="table-responsive">
            <table class="table table-stack">
                <thead><tr><th>Tanggal</th><th>Mata kuliah</th><th>Pertemuan</th><th>Materi</th><th class="angka">Hadir</th><th class="angka">Izin / sakit</th><th class="angka">Alpa</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($sesis as $sesi)
                        <tr>
                            <td data-label="Tanggal" class="kode">{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d M Y') }}</td>
                            <td data-label="Mata kuliah"><strong>{{ $sesi->jadwal->mataKuliah->nama_mk ?? '-' }}</strong></td>
                            <td data-label="Pertemuan">Ke-{{ $sesi->pertemuan_ke }}</td>
                            <td data-label="Materi">{{ $sesi->materi ?: '-' }}</td>
                            <td data-label="Hadir" class="angka">{{ $sesi->absensis->where('status', 'hadir')->count() }}</td>
                            <td data-label="Izin / sakit" class="angka">{{ $sesi->absensis->whereIn('status', ['izin', 'sakit'])->count() }}</td>
                            <td data-label="Alpa" class="angka">{{ $sesi->absensis->where('status', 'alpha')->count() }}</td>
                            <td><div class="aksi"><a href="{{ route('dosen.absensi.show', $sesi->id) }}" class="btn-soft btn-kecil" aria-label="Detail pertemuan {{ $sesi->pertemuan_ke }} {{ $sesi->jadwal->mataKuliah->nama_mk ?? '' }}">Detail</a></div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $sesis->withQueryString()->links() }}</div>
    @endif
</section>
@endsection
