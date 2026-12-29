@extends('layouts.app')

@section('title', $mataKuliah->nama_mk)
@section('page_title', $mataKuliah->nama_mk)
@section('page_subtitle', $mataKuliah->kode_mk . ', ' . ($mataKuliah->prodi->nama_prodi ?? 'tanpa prodi') . ', ' . $mataKuliah->sks . ' SKS, semester ' . $mataKuliah->semester)
@section('page_actions')
    <a href="{{ route('dosen.matakuliah.index') }}" class="btn-ghost">Semua mata kuliah</a>
    <a href="{{ route('dosen.absensi.create', array_filter(['jadwal_id' => $mataKuliah->jadwals->first()?->id])) }}" class="btn-brand"><i class="bi bi-qr-code" aria-hidden="true"></i> Buka sesi QR</a>
@endsection

@push('styles')
<style>
    .rekap-persen { display: grid; grid-template-columns: minmax(60px, 1fr) 44px; align-items: center; gap: 10px; min-width: 140px; }
    .rekap-persen b { color: var(--text); font-size: .86rem; font-weight: 600; text-align: right; font-variant-numeric: tabular-nums; }
</style>
@endpush

@section('content')
<section class="ui-card" aria-label="Ringkasan kelas">
    <dl class="metric-strip">
        <div><dt>Pertemuan tercatat</dt><dd>{{ $totalSesi }}</dd></div>
        <div><dt>Mahasiswa</dt><dd>{{ $mahasiswas->count() }}</dd></div>
        <div style="grid-column: span 2;">
            <dt>Jadwal</dt>
            @forelse($mataKuliah->jadwals as $j)
                <dd style="font-size: .95rem; font-weight: 600; line-height: 1.5; letter-spacing: 0;">{{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}, {{ $j->ruang }}</dd>
            @empty
                <dd style="font-size: .95rem; font-weight: 600; letter-spacing: 0;">Belum diatur</dd>
            @endforelse
        </div>
    </dl>
</section>

<section class="ui-card">
    <div class="pill-group mb-4" role="tablist" aria-label="Rekap kelas">
        <button type="button" class="pill-filter active" id="mhs-tab" data-bs-toggle="tab" data-bs-target="#mhs-pane" role="tab" aria-controls="mhs-pane" aria-selected="true">Kehadiran mahasiswa</button>
        <button type="button" class="pill-filter" id="sesi-tab" data-bs-toggle="tab" data-bs-target="#sesi-pane" role="tab" aria-controls="sesi-pane" aria-selected="false">Riwayat pertemuan</button>
    </div>

    <div class="tab-content">
        <div class="tab-pane show active" id="mhs-pane" role="tabpanel" aria-labelledby="mhs-tab" tabindex="0">
            @if($mahasiswas->isEmpty())
                @include('partials.form.kosong', ['ikon' => 'bi-people', 'judul' => 'Belum ada mahasiswa', 'isi' => 'Belum ada mahasiswa terdaftar di program studi mata kuliah ini.'])
            @else
                <div class="table-responsive">
                    <table class="table table-stack">
                        <thead><tr><th>Mahasiswa</th><th class="angka">Hadir</th><th class="angka">Izin</th><th class="angka">Sakit</th><th class="angka">Alpa</th><th>Persentase hadir</th></tr></thead>
                        <tbody>
                            @foreach($mahasiswas as $m)
                                <tr>
                                    <td><strong>{{ $m->user->name ?? '-' }}</strong> <span class="subnama kode">{{ $m->nim }}</span></td>
                                    <td data-label="Hadir" class="angka">{{ $m->hadir }}</td>
                                    <td data-label="Izin" class="angka">{{ $m->izin }}</td>
                                    <td data-label="Sakit" class="angka">{{ $m->sakit }}</td>
                                    <td data-label="Alpa" class="angka">{{ $m->alpha }}</td>
                                    <td data-label="Persentase">
                                        <div class="rekap-persen">
                                            <span class="meter" aria-hidden="true"><span style="--val: {{ $m->persentase }}"></span></span>
                                            <b>{{ $m->persentase }}%</b>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="tab-pane" id="sesi-pane" role="tabpanel" aria-labelledby="sesi-tab" tabindex="0">
            @if($sesiAbsensis->isEmpty())
                @include('partials.form.kosong', ['ikon' => 'bi-qr-code', 'judul' => 'Belum ada pertemuan', 'isi' => 'Buka sesi QR untuk mencatat pertemuan pertama.'])
            @else
                <div class="table-responsive">
                    <table class="table table-stack">
                        <thead><tr><th>Pertemuan</th><th>Tanggal</th><th>Materi</th><th class="angka">Tercatat</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                        <tbody>
                            @foreach($sesiAbsensis as $sesi)
                                <tr>
                                    <td><strong>Pertemuan {{ $sesi->pertemuan_ke }}</strong></td>
                                    <td data-label="Tanggal" class="kode">{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d M Y') }}</td>
                                    <td data-label="Materi">{{ $sesi->materi ?: '-' }}</td>
                                    <td data-label="Tercatat" class="angka">{{ $sesi->absensis_count }}</td>
                                    <td data-label="Status"><span class="status-pill {{ $sesi->status === 'buka' ? 's-hadir' : '' }}">{{ $sesi->status === 'buka' ? 'Dibuka' : 'Ditutup' }}</span></td>
                                    <td>
                                        <div class="aksi">
                                            <a href="{{ route('dosen.absensi.show', $sesi->id) }}" class="btn-soft btn-kecil" aria-label="Detail pertemuan {{ $sesi->pertemuan_ke }}">Detail</a>
                                            <a href="{{ route('dosen.absensi.manual', ['sesi_id' => $sesi->id]) }}" class="btn-ghost btn-kecil" aria-label="Koreksi pertemuan {{ $sesi->pertemuan_ke }}">Koreksi</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
