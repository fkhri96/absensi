@extends('layouts.app')

@section('title', 'Program Studi')
@section('page_title', 'Program studi')
@section('page_subtitle', $prodis->count() . ' program studi terdaftar')
@section('page_actions')
    <a href="{{ route('admin.prodi.create') }}" class="btn-brand"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah program studi</a>
@endsection

@section('content')
<section class="ui-card">
    @if($prodis->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-diagram-3', 'judul' => 'Belum ada program studi', 'isi' => 'Program studi menentukan mata kuliah dan sesi presensi yang bisa diikuti mahasiswa.', 'tautan' => [route('admin.prodi.create'), 'Tambah program studi pertama']])
    @else
        <div class="table-responsive">
            <table class="table table-stack">
                <thead><tr><th>Kode</th><th>Program studi</th><th>Jenjang</th><th>Fakultas</th><th>Kaprodi</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($prodis as $p)
                        <tr>
                            <td data-label="Kode"><span class="tag">{{ $p->kode_prodi }}</span></td>
                            <td data-label="Nama"><strong>{{ $p->nama_prodi }}</strong></td>
                            <td data-label="Jenjang">{{ $p->jenjang }}</td>
                            <td data-label="Fakultas">{{ $p->fakultas->nama_fakultas ?? '-' }}</td>
                            <td data-label="Kaprodi">{{ $p->kaprodi ?: '-' }}</td>
                            <td>@include('partials.form.aksi-baris', ['rute' => 'admin.prodi', 'id' => $p->id, 'namaData' => $p->nama_prodi, 'catatan' => 'Mata kuliah, jadwal, dan absensi di bawahnya ikut terhapus.'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
