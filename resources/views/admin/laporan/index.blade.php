@extends('layouts.app')

@section('title', 'Laporan')
@section('page_title', 'Laporan kehadiran')
@section('page_subtitle', 'Saring catatan kehadiran menurut mata kuliah, rentang tanggal, atau status.')
@section('page_actions')
    <button type="button" onclick="window.print()" class="btn-ghost"><i class="bi bi-printer" aria-hidden="true"></i> Cetak halaman ini</button>
@endsection

@section('content')
@php
    $namaStatus = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'];
    $menyaring  = collect(['mata_kuliah_id', 'tanggal_mulai', 'tanggal_selesai', 'status'])->contains(fn ($k) => request()->filled($k));
    $ribuan     = fn ($n) => number_format($n, 0, ',', '.');
@endphp

<section class="ui-card" aria-label="Ringkasan">
    <dl class="metric-strip">
        <div><dt>Total catatan</dt><dd>{{ $ribuan($ringkasan['total']) }}</dd></div>
        @foreach($namaStatus as $kunci => $nama)
            <div><dt>{{ $nama }}</dt><dd>{{ $ribuan($ringkasan[$kunci]) }}</dd></div>
        @endforeach
    </dl>
</section>

<section class="ui-card">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="toolbar">
        <div class="isian isian-lebar">
            <label for="mata_kuliah_id" class="form-label">Mata kuliah</label>
            <select id="mata_kuliah_id" name="mata_kuliah_id" class="form-select">
                <option value="">Semua mata kuliah</option>
                @foreach($mataKuliahs as $mk)
                    <option value="{{ $mk->id }}" @selected(request('mata_kuliah_id') == $mk->id)>{{ $mk->nama_mk }} ({{ $mk->dosen->user->name ?? 'belum ada dosen' }})</option>
                @endforeach
            </select>
        </div>
        <div class="isian">
            <label for="tanggal_mulai" class="form-label">Dari tanggal</label>
            <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control">
        </div>
        <div class="isian">
            <label for="tanggal_selesai" class="form-label">Sampai tanggal</label>
            <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control">
        </div>
        <div class="isian">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach($namaStatus as $kunci => $nama)
                    <option value="{{ $kunci }}" @selected(request('status') === $kunci)>{{ $nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="tombol">
            <button type="submit" class="btn-soft">Terapkan</button>
            @if($menyaring)<a href="{{ route('admin.laporan.index') }}" class="btn-ghost">Hapus saringan</a>@endif
        </div>
    </form>

    @if($laporans->isEmpty())
        @include('partials.form.kosong', $menyaring
            ? ['ikon' => 'bi-search', 'judul' => 'Tidak ada catatan yang cocok', 'isi' => 'Longgarkan rentang tanggal atau pilih status lain.']
            : ['ikon' => 'bi-bar-chart', 'judul' => 'Belum ada catatan kehadiran', 'isi' => 'Laporan terisi setelah presensi pertama tercatat.'])
    @else
        <div class="table-responsive">
            <table class="table table-stack">
                <thead><tr><th>Tanggal</th><th style="min-width: 150px;">Mahasiswa</th><th>Mata kuliah</th><th>Dosen pengampu</th><th>Pertemuan</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($laporans as $item)
                        <tr>
                            <td data-label="Tanggal" class="kode">{{ $item->sesiAbsensi ? \Carbon\Carbon::parse($item->sesiAbsensi->tanggal)->translatedFormat('d M Y') : '-' }}</td>
                            <td data-label="Mahasiswa"><span><strong>{{ $item->mahasiswa->user->name ?? '-' }}</strong> <span class="subnama kode">{{ $item->mahasiswa->nim ?? '' }}</span></span></td>
                            <td data-label="Mata kuliah">{{ $item->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? '-' }}</td>
                            <td data-label="Dosen">{{ $item->sesiAbsensi->jadwal->mataKuliah->dosen->user->name ?? '-' }}</td>
                            <td data-label="Pertemuan">Ke-{{ $item->sesiAbsensi->pertemuan_ke ?? '-' }}</td>
                            <td data-label="Status"><span class="status-pill s-{{ $item->status }}">{{ $namaStatus[$item->status] ?? $item->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $laporans->withQueryString()->links() }}</div>
    @endif
</section>
@endsection
