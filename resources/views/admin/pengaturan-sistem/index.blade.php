@extends('layouts.app')

@section('title', 'Pengaturan Sistem')
@section('page_title', 'Pengaturan sistem')
@section('page_subtitle', 'Identitas kampus, periode akademik, dan aturan kehadiran.')

@section('content')
<form action="{{ route('admin.sistem.update') }}" method="POST" class="ui-card form-lebar">
    @csrf
    @method('PUT')

    <div class="section-bar"><h2>Identitas kampus</h2></div>
    <div class="form-grid">
        @include('partials.form.input', ['nama' => 'nama_aplikasi', 'label' => 'Nama aplikasi', 'nilai' => $setting->nama_aplikasi, 'wajib' => true, 'atribut' => 'maxlength="100"'])
        @include('partials.form.input', ['nama' => 'nama_kampus', 'label' => 'Nama perguruan tinggi', 'nilai' => $setting->nama_kampus, 'wajib' => true, 'atribut' => 'maxlength="150"'])
        @include('partials.form.input', ['nama' => 'alamat_kampus', 'label' => 'Alamat kampus', 'nilai' => $setting->alamat_kampus, 'penuh' => true, 'atribut' => 'maxlength="255"'])
    </div>

    <div class="section-bar mt-5"><h2>Periode akademik</h2></div>
    <div class="form-grid">
        @include('partials.form.input', ['nama' => 'tahun_akademik', 'label' => 'Tahun akademik aktif', 'nilai' => $setting->tahun_akademik, 'contoh' => 'Contoh: 2026/2027', 'wajib' => true, 'atribut' => 'maxlength="20"'])
        @include('partials.form.pilih', ['nama' => 'semester', 'label' => 'Semester aktif', 'opsi' => ['Ganjil' => 'Ganjil', 'Genap' => 'Genap'], 'nilai' => $setting->semester, 'wajib' => true])
    </div>

    <div class="section-bar mt-5"><h2>Aturan kehadiran</h2></div>
    <div class="form-grid">
        @include('partials.form.input', ['nama' => 'toleransi_terlambat', 'label' => 'Toleransi terlambat (menit)', 'jenis' => 'number', 'nilai' => $setting->toleransi_terlambat, 'wajib' => true, 'atribut' => 'min="0" max="120"'])
        @include('partials.form.input', ['nama' => 'minimal_kehadiran', 'label' => 'Kehadiran minimal untuk ujian (%)', 'jenis' => 'number', 'nilai' => $setting->minimal_kehadiran, 'wajib' => true, 'atribut' => 'min="0" max="100"'])
    </div>

    <div class="form-kaki">
        <button type="submit" class="btn-brand">Simpan pengaturan</button>
    </div>
</form>
@endsection
