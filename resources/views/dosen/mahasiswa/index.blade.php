@extends('layouts.app')

@section('title', 'Mahasiswa')
@section('page_title', 'Mahasiswa')
@section('page_subtitle', $mahasiswas->count() . ' mahasiswa di program studi yang kamu ajar')

@section('content')
<section class="ui-card">
    @if($mahasiswas->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-people', 'judul' => 'Belum ada mahasiswa', 'isi' => 'Daftar ini terisi setelah admin mendaftarkan mahasiswa di program studi mata kuliahmu.'])
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Mahasiswa</th><th>NIM</th><th>Program studi</th><th>Angkatan</th><th><span class="visually-hidden">Kontak</span></th></tr></thead>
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
                            <td data-label="Program studi">{{ $m->prodi->nama_prodi ?? '-' }}</td>
                            <td data-label="Angkatan" class="kode">{{ $m->angkatan }}</td>
                            <td><div class="aksi">@if($m->user?->email)<a class="icon-action" href="mailto:{{ $m->user->email }}" title="Kirim email" aria-label="Kirim email ke {{ $m->user->name }}"><i class="bi bi-envelope" aria-hidden="true"></i></a>@endif</div></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
