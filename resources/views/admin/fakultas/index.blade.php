@extends('layouts.app')

@section('title', 'Fakultas')
@section('page_title', 'Fakultas')
@section('page_subtitle', $fakultasList->count() . ' fakultas terdaftar')
@section('page_actions')
    <a href="{{ route('admin.fakultas.create') }}" class="btn-brand"><i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah fakultas</a>
@endsection

@section('content')
<section class="ui-card">
    @if($fakultasList->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-building', 'judul' => 'Belum ada fakultas', 'isi' => 'Fakultas dibutuhkan sebelum program studi dan mata kuliah bisa dibuat.', 'tautan' => [route('admin.fakultas.create'), 'Tambah fakultas pertama']])
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Kode</th><th>Nama fakultas</th><th>Dekan</th><th class="angka">Program studi</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($fakultasList as $f)
                        <tr>
                            <td data-label="Kode"><span class="tag">{{ $f->kode_fakultas }}</span></td>
                            <td data-label="Nama"><strong>{{ $f->nama_fakultas }}</strong></td>
                            <td data-label="Dekan">{{ $f->dekan ?: '-' }}</td>
                            <td data-label="Program studi" class="angka">{{ $f->prodis_count }}</td>
                            <td>@include('partials.form.aksi-baris', ['rute' => 'admin.fakultas', 'id' => $f->id, 'namaData' => $f->nama_fakultas, 'catatan' => 'Program studi, mata kuliah, jadwal, dan absensi di bawahnya ikut terhapus.'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
