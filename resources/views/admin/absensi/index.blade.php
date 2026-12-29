@extends('layouts.app')

@section('title', 'Data Absensi')
@section('page_title', 'Data absensi')
@section('page_subtitle', 'Sesi presensi yang dibuka dosen beserta jumlah mahasiswa yang tercatat.')

@section('content')
@php $menyaring = request()->filled('search') || request()->filled('tanggal'); @endphp
<section class="ui-card">
    <form action="{{ route('admin.absensi.index') }}" method="GET" class="toolbar">
        <div class="isian isian-lebar">
            <label for="search" class="form-label">Mata kuliah atau dosen</label>
            <input type="search" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Ketik nama mata kuliah atau dosen">
        </div>
        <div class="isian">
            <label for="tanggal" class="form-label">Tanggal sesi</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ request('tanggal') }}" class="form-control">
        </div>
        <div class="tombol">
            <button type="submit" class="btn-soft">Terapkan</button>
            @if($menyaring)<a href="{{ route('admin.absensi.index') }}" class="btn-ghost">Hapus saringan</a>@endif
        </div>
    </form>

    @if($sesis->isEmpty())
        @if($menyaring)
            @include('partials.form.kosong', ['ikon' => 'bi-search', 'judul' => 'Tidak ada sesi yang cocok', 'isi' => 'Coba kata kunci lain atau kosongkan tanggalnya.'])
        @else
            @include('partials.form.kosong', ['ikon' => 'bi-clipboard-check', 'judul' => 'Belum ada sesi absensi', 'isi' => 'Sesi muncul di sini setelah dosen membuka QR atau mengisi absensi manual.'])
        @endif
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-2">
                <thead><tr><th>Tanggal</th><th>Mata kuliah</th><th>Dosen pengampu</th><th>Pertemuan</th><th class="angka">Hadir</th><th class="angka">Tercatat</th><th>Sesi</th></tr></thead>
                <tbody>
                    @foreach($sesis as $s)
                        <tr>
                            <td data-label="Tanggal" class="kode">{{ \Carbon\Carbon::parse($s->tanggal)->translatedFormat('d M Y') }}</td>
                            <td data-label="Mata kuliah"><span><strong>{{ $s->jadwal->mataKuliah->nama_mk ?? '-' }}</strong> <span class="subnama">{{ $s->jadwal->mataKuliah->prodi->nama_prodi ?? '' }}</span></span></td>
                            <td data-label="Dosen">{{ $s->jadwal->mataKuliah->dosen->user->name ?? '-' }}</td>
                            <td data-label="Pertemuan">Ke-{{ $s->pertemuan_ke }}</td>
                            <td data-label="Hadir" class="angka">{{ $s->hadir_count }}</td>
                            <td data-label="Tercatat" class="angka">{{ $s->absensis_count }}</td>
                            <td data-label="Sesi"><span class="status-pill {{ $s->status === 'buka' ? 's-hadir' : '' }}">{{ $s->status === 'buka' ? 'Dibuka' : 'Ditutup' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $sesis->links() }}</div>
    @endif
</section>
@endsection
