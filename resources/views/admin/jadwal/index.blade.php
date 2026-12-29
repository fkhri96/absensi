@extends('layouts.app')

@section('title', 'Jadwal')
@section('page_title', 'Jadwal kuliah')
@section('page_subtitle', $jadwals->total() . ' jadwal' . (request()->filled('hari') ? ' di hari ' . request('hari') : ' dalam seminggu'))
@section('page_actions')
    <a href="{{ route('admin.jadwal.create') }}" class="btn-brand"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah jadwal</a>
@endsection

@section('content')
<section class="ui-card">
    <nav class="pill-group mb-4" aria-label="Saring menurut hari">
        <a href="{{ route('admin.jadwal.index') }}" class="pill-filter" @if(!request()->filled('hari')) aria-current="true" @endif>Semua hari</a>
        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $h)
            <a href="{{ route('admin.jadwal.index', ['hari' => $h]) }}" class="pill-filter" @if(request('hari') === $h) aria-current="true" @endif>{{ $h }}</a>
        @endforeach
    </nav>

    @if($jadwals->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-calendar3', 'judul' => request()->filled('hari') ? 'Tidak ada jadwal di hari ' . request('hari') : 'Belum ada jadwal kuliah', 'isi' => 'Jadwal dibutuhkan agar dosen bisa membuka sesi presensi.', 'tautan' => [route('admin.jadwal.create'), 'Tambah jadwal']])
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Hari dan jam</th><th>Mata kuliah</th><th>Dosen pengampu</th><th>Ruang</th><th>Tahun akademik</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($jadwals as $j)
                        <tr>
                            <td data-label="Waktu"><span><strong>{{ $j->hari }}</strong> <span class="subnama kode">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</span></span></td>
                            <td data-label="Mata kuliah"><span><strong>{{ $j->mataKuliah->nama_mk ?? '-' }}</strong> <span class="subnama">{{ $j->mataKuliah->prodi->nama_prodi ?? '' }}</span></span></td>
                            <td data-label="Dosen">{{ $j->mataKuliah->dosen->user->name ?? '-' }}</td>
                            <td data-label="Ruang">{{ $j->ruang }}</td>
                            <td data-label="Tahun">{{ $j->tahun_akademik }}</td>
                            <td>@include('partials.form.aksi-baris', ['rute' => 'admin.jadwal', 'id' => $j->id, 'namaData' => 'jadwal ' . ($j->mataKuliah->nama_mk ?? '') . ' hari ' . $j->hari, 'catatan' => 'Sesi dan absensi pada jadwal ini ikut terhapus.'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $jadwals->links() }}</div>
    @endif
</section>
@endsection
