@extends('layouts.app')

@section('title', 'Detail mahasiswa')
@section('page_title', $mahasiswa->user->name ?? 'Detail mahasiswa')
@section('page_subtitle', 'NIM ' . $mahasiswa->nim)
@section('page_actions')
    <a href="{{ route('admin.mahasiswa.index') }}" class="btn-ghost">Kembali</a>
    <a href="{{ route('admin.mahasiswa.edit', $mahasiswa->id) }}" class="btn-brand"><i class="bi bi-pencil" aria-hidden="true"></i> Ubah data</a>
@endsection

@section('content')
@php
    $namaStatus = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'];
    $catatan    = $mahasiswa->absensis->sortByDesc(fn ($a) => $a->sesiAbsensi->tanggal ?? '');
@endphp
<div class="grid-dua">
    <section class="ui-card">
        <div class="section-bar">
            <h2>Absensi terakhir</h2>
            <p>{{ $catatan->count() }} catatan</p>
        </div>
        @if($catatan->isEmpty())
            @include('partials.form.kosong', ['ikon' => 'bi-clipboard-check', 'judul' => 'Belum ada absensi', 'isi' => 'Catatan muncul setelah mahasiswa ini melakukan scan atau dicatat dosen.'])
        @else
            <div class="table-responsive">
                <table class="table table-stack">
                    <thead><tr><th>Mata kuliah</th><th>Tanggal</th><th>Pertemuan</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach($catatan->take(10) as $a)
                            <tr>
                                <td><strong>{{ $a->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? '-' }}</strong></td>
                                <td data-label="Tanggal">{{ $a->sesiAbsensi ? \Carbon\Carbon::parse($a->sesiAbsensi->tanggal)->translatedFormat('d M Y') : '-' }}</td>
                                <td data-label="Pertemuan">Ke-{{ $a->sesiAbsensi->pertemuan_ke ?? '-' }}</td>
                                <td data-label="Status"><span class="status-pill s-{{ $a->status }}">{{ $namaStatus[$a->status] ?? $a->status }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section class="ui-card">
        <div class="identitas mb-4">
            @include('partials.avatar', ['user' => $mahasiswa->user, 'ukuran' => 64])
            <div class="avatar-teks"><strong>{{ $mahasiswa->user->name ?? '-' }}</strong><small>{{ $mahasiswa->user->email ?? '' }}</small></div>
        </div>
        <dl class="def-list">
            <dt>Program studi</dt><dd>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</dd>
            <dt>Fakultas</dt><dd>{{ $mahasiswa->prodi->fakultas->nama_fakultas ?? '-' }}</dd>
            <dt>Angkatan</dt><dd class="tnum">{{ $mahasiswa->angkatan }}</dd>
            <dt>Jenis kelamin</dt><dd>{{ $mahasiswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
            <dt>No. HP</dt><dd class="tnum">{{ $mahasiswa->no_hp ?: '-' }}</dd>
            <dt>Alamat</dt><dd>{{ $mahasiswa->alamat ?: '-' }}</dd>
        </dl>
    </section>
</div>
@endsection
