@extends('layouts.auth')

@section('title', 'Login mahasiswa')
@section('brand_title', 'Pindai QR di kelas, kehadiran langsung tercatat.')
@section('brand_lead', 'Lihat jadwal hari ini, scan QR, dan cek riwayat kehadiranmu.')
@section('langkah')
    <li>Buka halaman scan di ponselmu</li>
    <li>Arahkan kamera ke QR di layar dosen</li>
    <li>Cek kehadiranmu di riwayat</li>
@endsection

@section('content')
    @include('partials.login-form', [
        'title'            => 'Masuk sebagai mahasiswa',
        'subtitle'         => 'Pakai akun mahasiswa dari kampus.',
        'action'           => route('mahasiswa.login.process'),
        'emailPlaceholder' => 'mahasiswa@kampus.ac.id',
    ])
@endsection
