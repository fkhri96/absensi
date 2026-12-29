@extends('layouts.app')

@section('title', 'Buka sesi QR')
@section('page_title', 'Buka sesi QR baru')
@section('page_subtitle', 'QR langsung aktif setelah sesi dibuat, dan tetap aktif sampai kamu menutupnya.')

@section('content')
@if($jadwals->isEmpty())
    <div class="ui-card form-lebar">
        @include('partials.form.kosong', ['ikon' => 'bi-calendar3', 'judul' => 'Belum ada jadwal mengajar', 'isi' => 'Sesi presensi dibuat dari jadwal. Minta admin kampus menambahkan jadwal untuk mata kuliahmu.', 'tautan' => [route('dosen.matakuliah.index'), 'Lihat mata kuliah']])
    </div>
@else
    <form action="{{ route('dosen.absensi.store') }}" method="POST" class="ui-card form-lebar">
        @csrf
        <div class="form-grid">
            @include('partials.form.pilih', [
                'nama'   => 'jadwal_id',
                'label'  => 'Kelas',
                'opsi'   => $jadwals->mapWithKeys(fn ($j) => [$j->id => ($j->mataKuliah->nama_mk ?? 'Mata kuliah') . ', ' . $j->hari . ' ' . substr($j->jam_mulai, 0, 5) . ', ' . $j->ruang]),
                'nilai'  => request('jadwal_id'),
                'kosong' => 'Pilih jadwal mengajar',
                'wajib'  => true,
                'penuh'  => true,
            ])
            @include('partials.form.input', ['nama' => 'pertemuan_ke', 'label' => 'Pertemuan ke', 'jenis' => 'number', 'nilai' => 1, 'wajib' => true, 'atribut' => 'min="1" max="16"'])
            @include('partials.form.input', ['nama' => 'materi', 'label' => 'Materi', 'nilai' => '', 'contoh' => 'Contoh: Normalisasi basis data', 'atribut' => 'maxlength="255"'])
        </div>
        @include('partials.form.kaki', ['simpan' => 'Buka sesi dan tampilkan QR', 'batal' => route('dosen.absensi.index')])
    </form>
@endif
@endsection
