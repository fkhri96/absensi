@extends('layouts.auth')

@section('title', 'Pilih akun')

@section('content')
    <h1>Masuk ke Absensi Kampus</h1>
    <p class="masuk-sub">Pilih jenis akunmu.</p>
    <ul class="row-list">
        @foreach([
            ['mahasiswa.login', 'bi-mortarboard', 'Mahasiswa', 'Scan QR, jadwal, dan riwayat kehadiran'],
            ['dosen.login', 'bi-person-workspace', 'Dosen', 'Sesi presensi, izin, dan rekap kelas'],
            ['admin.login', 'bi-shield-lock', 'Admin', 'Data master, jadwal, dan pengaturan'],
        ] as [$rute, $ikon, $nama, $isi])
            <li>
                <a class="row-card" href="{{ route($rute) }}" style="background: var(--surface-2)">
                    <span class="disc" aria-hidden="true"><i class="bi {{ $ikon }}"></i></span>
                    <span class="isi"><strong>{{ $nama }}</strong><span>{{ $isi }}</span></span>
                </a>
            </li>
        @endforeach
    </ul>
@endsection
