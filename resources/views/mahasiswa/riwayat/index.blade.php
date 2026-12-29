@extends('layouts.app')

@section('title', 'Riwayat Absensi')
@section('page_title', 'Riwayat absensi')
@section('page_subtitle', 'Semua catatan kehadiranmu, terbaru di atas.')
@section('role', 'mahasiswa')

@if($absensis->isNotEmpty())
@section('page_actions')
    <a href="{{ route('mahasiswa.laporan.cetak') }}" target="_blank" rel="noopener" class="btn-soft"><i class="bi bi-printer" aria-hidden="true"></i> Cetak rekap</a>
@endsection
@endif

@section('content')
@php $namaStatus = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa']; @endphp
<section class="ui-card" aria-label="Riwayat absensi">
    @if($absensis->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-clock-history', 'judul' => 'Belum ada riwayat', 'isi' => 'Kehadiran pertamamu tercatat di sini setelah scan QR di kelas.', 'tautan' => [route('mahasiswa.absensi.index'), 'Buka halaman scan']])
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Mata kuliah</th><th>Pertemuan</th><th>Tanggal kuliah</th><th>Dicatat</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($absensis as $a)
                        <tr>
                            <td><strong>{{ $a->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}</strong></td>
                            <td data-label="Pertemuan">Ke-{{ $a->sesiAbsensi->pertemuan_ke ?? '-' }}</td>
                            <td data-label="Tanggal kuliah">{{ $a->sesiAbsensi?->tanggal ? \Carbon\Carbon::parse($a->sesiAbsensi->tanggal)->translatedFormat('d M Y') : '-' }}</td>
                            <td data-label="Dicatat">{{ $a->created_at?->translatedFormat('d M Y, H:i') ?? '-' }}</td>
                            <td data-label="Status"><span class="status-pill s-{{ $a->status }}">{{ $namaStatus[$a->status] ?? ucfirst($a->status) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $absensis->links() }}</div>
    @endif
</section>
@endsection
