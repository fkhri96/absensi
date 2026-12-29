@extends('layouts.app')

@section('title', 'Mata Kuliah')
@section('page_title', 'Mata kuliah')
@section('page_subtitle', $mataKuliahs->total() . (request()->filled('search') ? ' mata kuliah cocok dengan pencarian' : ' mata kuliah terdaftar'))
@section('page_actions')
    <a href="{{ route('admin.matakuliah.create') }}" class="btn-brand"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah mata kuliah</a>
@endsection

@section('content')
<section class="ui-card">
    @include('partials.form.cari', ['aksi' => route('admin.matakuliah.index'), 'contoh' => 'Cari kode atau nama mata kuliah'])

    @if($mataKuliahs->isEmpty())
        @if(request()->filled('search'))
            @include('partials.form.kosong', ['ikon' => 'bi-search', 'judul' => 'Mata kuliah tidak ditemukan', 'isi' => 'Tidak ada kode atau nama yang memuat "' . request('search') . '". Periksa ejaannya atau hapus pencarian.'])
        @else
            @include('partials.form.kosong', ['ikon' => 'bi-journal-bookmark', 'judul' => 'Belum ada mata kuliah', 'isi' => 'Siapkan program studi dan dosen lebih dulu, lalu tambahkan mata kuliahnya.', 'tautan' => [route('admin.matakuliah.create'), 'Tambah mata kuliah pertama']])
        @endif
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Mata kuliah</th><th>SKS</th><th>Semester</th><th>Program studi</th><th>Dosen pengampu</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($mataKuliahs as $mk)
                        <tr>
                            <td><strong>{{ $mk->nama_mk }}</strong> <span class="subnama kode">{{ $mk->kode_mk }}</span></td>
                            <td data-label="SKS" class="tnum">{{ $mk->sks }}</td>
                            <td data-label="Semester" class="tnum">{{ $mk->semester }}</td>
                            <td data-label="Program studi">{{ $mk->prodi->nama_prodi ?? '-' }}</td>
                            <td data-label="Dosen">{{ $mk->dosen->user->name ?? '-' }}</td>
                            <td>@include('partials.form.aksi-baris', ['rute' => 'admin.matakuliah', 'id' => $mk->id, 'namaData' => $mk->nama_mk, 'catatan' => 'Jadwal, sesi, dan absensinya ikut terhapus.'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $mataKuliahs->links() }}</div>
    @endif
</section>
@endsection
