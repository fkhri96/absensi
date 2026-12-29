@extends('layouts.auth')

@section('title', 'Login admin')
@section('brand_title', 'Data akademik diatur dari satu panel.')
@section('brand_lead', 'Kelola data master, jadwal, radius kampus, dan laporan kehadiran.')
@section('langkah')
    <li>Siapkan prodi, dosen, dan mahasiswa</li>
    <li>Atur mata kuliah beserta jadwalnya</li>
    <li>Pantau kehadiran lewat laporan</li>
@endsection

@section('content')
    @include('partials.login-form', [
        'title'            => 'Masuk sebagai admin',
        'subtitle'         => 'Untuk pengelola data kampus.',
        'action'           => route('admin.login.process'),
        'emailPlaceholder' => 'admin@kampus.ac.id',
    ])
@endsection
