@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_subtitle', 'Sesi yang masih terbuka, jadwal hari ' . $hariIni . ', dan presensi terbaru mahasiswa.')

@section('content')
@php
    $kategori = ['semua' => 'Semua', 'sesi' => 'Sesi terbuka', 'jadwal' => 'Jadwal hari ini', 'mahasiswa' => 'Presensi mahasiswa'];
    $warna    = ['warning' => 's-sakit', 'success' => 's-hadir', 'info' => 's-izin'];
@endphp
<nav class="pill-group mb-4" aria-label="Saring notifikasi">
    @foreach($kategori as $kunci => $nama)
        <a href="{{ route('dosen.notifikasi.index', $kunci === 'semua' ? [] : ['kategori' => $kunci]) }}" class="pill-filter tnum" @if($filter === $kunci) aria-current="true" @endif>{{ $nama }} ({{ $ringkasan[$kunci] }})</a>
    @endforeach
</nav>

@if($notifikasis->isEmpty())
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-bell', 'judul' => 'Tidak ada notifikasi', 'isi' => $filter === 'semua' ? 'Pengingat jadwal, sesi terbuka, dan presensi mahasiswa akan muncul di sini.' : 'Tidak ada yang perlu dilihat di kategori ini sekarang.'])
    </section>
@else
    <ul class="row-list">
        @foreach($notifikasis as $n)
            <li class="row-card flex-wrap">
                <span class="disc {{ $warna[$n->prioritas] ?? '' }}" aria-hidden="true"><i class="bi {{ $n->ikon }}"></i></span>
                <span class="isi" style="flex-basis: 220px;">
                    <strong>{{ $n->judul }}</strong>
                    <span>{{ $n->pesan }}</span>
                    <span>{{ $n->waktu }}</span>
                </span>
                <a href="{{ $n->aksi_url }}" class="{{ $n->kategori === 'sesi' ? 'btn-brand' : 'btn-soft' }} btn-kecil">{{ $n->aksi_label }}</a>
            </li>
        @endforeach
    </ul>
@endif
@endsection
