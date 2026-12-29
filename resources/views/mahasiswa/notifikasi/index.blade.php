@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_subtitle', 'Sesi yang dibuka dosen, hasil pengajuan izin, dan catatan kehadiranmu.')
@section('role', 'mahasiswa')

@section('content')
@php
    $perHari = $aktivitas->groupBy(fn ($a) => match (true) {
        (bool) $a->waktu?->isToday()     => 'Hari ini',
        (bool) $a->waktu?->isYesterday() => 'Kemarin',
        default                          => 'Sebelumnya',
    });
@endphp
@forelse($perHari as $kapan => $daftar)
    <section class="hari" aria-label="Notifikasi {{ strtolower($kapan) }}" style="max-width: 860px;">
        <div class="section-bar"><h2>{{ $kapan }}</h2></div>
        @include('partials.dash.aktivitas', ['aktivitas' => $daftar])
    </section>
@empty
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-bell', 'judul' => 'Belum ada notifikasi', 'isi' => 'Saat dosen membuka sesi atau memproses izinmu, kabarnya muncul di sini.'])
    </section>
@endforelse
@endsection
