@extends('layouts.app')

@section('title', 'Jadwal Mengajar')
@section('page_title', 'Jadwal mengajar')
@section('page_subtitle', $jadwals->count() . ' kelas dalam seminggu')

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
                        <span>{{ $j->ruang }}, {{ $j->mataKuliah->prodi->nama_prodi ?? 'tanpa prodi' }}, {{ $j->mataKuliah->sks ?? '-' }} SKS</span>
                    </span>
                    <a href="{{ route('dosen.absensi.create', ['jadwal_id' => $j->id]) }}" class="{{ $hari === $hariIni ? 'btn-brand' : 'btn-soft' }} btn-kecil">Buka sesi QR</a>
                </li>
            @endforeach
        </ul>
    </section>
@empty
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-calendar3', 'judul' => 'Belum ada jadwal mengajar', 'isi' => 'Hubungi admin kampus bila seharusnya kamu sudah punya kelas semester ini.'])
    </section>
@endforelse
@endsection
