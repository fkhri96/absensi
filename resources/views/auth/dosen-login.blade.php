@extends('layouts.auth')

@section('title', 'Login dosen')
@section('brand_title', 'Buka sesi, mahasiswa tinggal memindai.')
@section('brand_lead', 'Tampilkan QR untuk kelasmu, lalu lihat siapa saja yang sudah hadir.')
@section('langkah')
    <li>Pilih kelas dan pertemuan</li>
    <li>Tampilkan QR di layar kelas</li>
    <li>Tutup sesi, rekapnya sudah tersusun</li>
@endsection

@section('content')
    @include('partials.login-form', [
        'title'            => 'Masuk sebagai dosen',
        'subtitle'         => 'Pakai akun dosen dari kampus.',
        'action'           => route('dosen.login.process'),
        'emailPlaceholder' => 'dosen@kampus.ac.id',
    ])
@endsection
