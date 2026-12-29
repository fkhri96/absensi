@extends('layouts.app')

@section('title', 'Dosen')
@section('page_title', 'Dosen')
@section('page_subtitle', $dosens->total() . (request()->filled('search') ? ' dosen cocok dengan pencarian' : ' dosen terdaftar'))
@section('page_actions')
    <a href="{{ route('admin.dosen.create') }}" class="btn-brand"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah dosen</a>
@endsection

@section('content')
<section class="ui-card">
    @include('partials.form.cari', ['aksi' => route('admin.dosen.index'), 'contoh' => 'Cari NIDN atau nama dosen'])

    @if($dosens->isEmpty())
        @if(request()->filled('search'))
            @include('partials.form.kosong', ['ikon' => 'bi-search', 'judul' => 'Dosen tidak ditemukan', 'isi' => 'Tidak ada NIDN atau nama yang memuat "' . request('search') . '". Periksa ejaannya atau hapus pencarian.'])
        @else
            @include('partials.form.kosong', ['ikon' => 'bi-person-workspace', 'judul' => 'Belum ada dosen', 'isi' => 'Tambahkan dosen agar mata kuliah bisa diberi pengampu.', 'tautan' => [route('admin.dosen.create'), 'Tambah dosen pertama']])
        @endif
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Dosen</th><th>NIDN</th><th>Fakultas</th><th>Jabatan</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($dosens as $d)
                        <tr>
                            <td>
                                <div class="identitas">
                                    @include('partials.avatar', ['user' => $d->user, 'ukuran' => 40])
                                    <div class="avatar-teks"><strong>{{ $d->user->name ?? '-' }}</strong><small>{{ $d->user->email ?? '' }}</small></div>
                                </div>
                            </td>
                            <td data-label="NIDN" class="kode">{{ $d->nidn }}</td>
                            <td data-label="Fakultas">{{ $d->fakultas->nama_fakultas ?? '-' }}</td>
                            <td data-label="Jabatan">{{ $d->jabatan_fungsional ?: '-' }}</td>
                            <td>@include('partials.form.aksi-baris', ['rute' => 'admin.dosen', 'id' => $d->id, 'namaData' => $d->user->name ?? $d->nidn, 'catatan' => 'Akun, mata kuliah yang diampu, jadwal, dan absensinya ikut terhapus.'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $dosens->links() }}</div>
    @endif
</section>
@endsection
