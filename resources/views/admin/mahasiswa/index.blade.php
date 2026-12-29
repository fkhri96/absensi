@extends('layouts.app')

@section('title', 'Mahasiswa')
@section('page_title', 'Mahasiswa')
@section('page_subtitle', $mahasiswas->total() . (request()->filled('search') ? ' mahasiswa cocok dengan pencarian' : ' mahasiswa terdaftar'))
@section('page_actions')
    <a href="{{ route('admin.mahasiswa.create') }}" class="btn-brand"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah mahasiswa</a>
@endsection

@section('content')
<section class="ui-card">
    @include('partials.form.cari', ['aksi' => route('admin.mahasiswa.index'), 'contoh' => 'Cari NIM, nama, atau email'])

    @if($mahasiswas->isEmpty())
        @if(request()->filled('search'))
            @include('partials.form.kosong', ['ikon' => 'bi-search', 'judul' => 'Mahasiswa tidak ditemukan', 'isi' => 'Tidak ada NIM, nama, atau email yang memuat "' . request('search') . '". Periksa ejaannya atau hapus pencarian.'])
        @else
            @include('partials.form.kosong', ['ikon' => 'bi-people', 'judul' => 'Belum ada mahasiswa', 'isi' => 'Mahasiswa yang ditambahkan bisa langsung masuk dan mencatat kehadiran.', 'tautan' => [route('admin.mahasiswa.create'), 'Tambah mahasiswa pertama']])
        @endif
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Program studi</th><th>Angkatan</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($mahasiswas as $m)
                        <tr>
                            <td>
                                <div class="identitas">
                                    @include('partials.avatar', ['user' => $m->user, 'ukuran' => 40])
                                    <div class="avatar-teks"><strong>{{ $m->user->name ?? '-' }}</strong><small>{{ $m->user->email ?? '' }}</small></div>
                                </div>
                            </td>
                            <td data-label="NIM" class="kode">{{ $m->nim }}</td>
                            <td data-label="Program studi">{{ $m->prodi->nama_prodi ?? 'Belum diatur' }}</td>
                            <td data-label="Angkatan" class="kode">{{ $m->angkatan }}</td>
                            <td>@include('partials.form.aksi-baris', ['rute' => 'admin.mahasiswa', 'id' => $m->id, 'namaData' => $m->user->name ?? $m->nim, 'catatan' => 'Akun, izin, dan seluruh catatan absensinya ikut terhapus.', 'detail' => true])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $mahasiswas->links() }}</div>
    @endif
</section>
@endsection
