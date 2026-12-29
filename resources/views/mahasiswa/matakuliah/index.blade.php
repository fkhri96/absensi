@extends('layouts.app')

@section('title', 'Mata Kuliah')
@section('page_title', 'Mata kuliah')
@section('page_subtitle', $mataKuliahs->count() . ' mata kuliah, ' . $mataKuliahs->sum('sks') . ' SKS')
@section('role', 'mahasiswa')

@section('content')
<section class="ui-card" aria-label="Daftar mata kuliah">
    @if($mataKuliahs->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-journal-bookmark', 'judul' => 'Belum ada mata kuliah', 'isi' => 'Mata kuliah muncul setelah admin kampus menambahkannya ke program studimu.'])
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-2">
                <thead><tr><th>Mata kuliah</th><th>Dosen</th><th>Semester</th><th class="angka">SKS</th></tr></thead>
                <tbody>
                    @foreach($mataKuliahs as $mk)
                        <tr>
                            <td><strong>{{ $mk->nama_mk }}</strong> <span class="subnama kode">{{ $mk->kode_mk }}</span></td>
                            <td data-label="Dosen">{{ $mk->dosen?->user?->name ?? 'Belum ditentukan' }}</td>
                            <td data-label="Semester">{{ $mk->semester ?? '-' }}</td>
                            <td data-label="SKS" class="angka">{{ $mk->sks ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
