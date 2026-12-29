@extends('layouts.app')

@section('title', 'Jadwal Kuliah')
@section('page_title', 'Jadwal kuliah')
@section('page_subtitle', $jadwals->count() . ' kelas dalam seminggu')
@section('role', 'mahasiswa')

@section('content')
@php $hariIni = now()->translatedFormat('l'); @endphp
@forelse($jadwals->groupBy('hari') as $hari => $daftar)
    <section class="hari" aria-label="Jadwal {{ $hari }}">
        <div class="section-bar">
            <h2>{{ $hari }}</h2>
            @if($hari === $hariIni)<span class="tag">Hari ini</span>@endif
        </div>
        <ul class="row-list">
            @foreach($daftar as $j)
                <li class="row-card baris-jadwal">
                    <span class="jam">{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</span>
                    <span class="isi">
                        <strong>{{ $j->mataKuliah->nama_mk ?? 'Mata kuliah' }}</strong>
                        <span>{{ $j->ruang }}, {{ $j->mataKuliah?->dosen?->user?->name ?? 'belum ada dosen' }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </section>
@empty
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-calendar3', 'judul' => 'Belum ada jadwal kuliah', 'isi' => 'Jadwal muncul setelah admin kampus mengaturnya untuk program studimu.'])
    </section>
@endforelse
@endsection
