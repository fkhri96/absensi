@extends('layouts.app')

@section('title', 'Statistik Kehadiran')
@section('page_title', 'Statistik kehadiran')
@section('page_subtitle', 'Dihitung dari semua sesi yang sudah ditutup di mata kuliah yang kamu ikuti.')
@section('role', 'mahasiswa')

@push('styles')
    @include('partials.dash.gaya')
<style>
    /* Satu batang untuk seluruh sesi, dibagi menurut status */
    .komposisi { display: flex; gap: 2px; height: 20px; margin-bottom: 22px; border-radius: 6px; overflow: hidden; }
    .komposisi span { min-width: 3px; }
    .komposisi-legenda { display: grid; grid-template-columns: repeat(auto-fit, minmax(118px, 1fr)); gap: 18px 24px; margin: 0; }
    .komposisi-legenda dt { display: flex; align-items: center; gap: 8px; color: var(--text-secondary); font-size: .86rem; font-weight: 500; }
    .komposisi-legenda i { flex: none; width: 12px; height: 12px; border-radius: 4px; }
    .komposisi-legenda dd { margin: 4px 0 0; color: var(--text); font-size: 1.6rem; font-weight: 700; line-height: 1.1; letter-spacing: -.02em; font-variant-numeric: tabular-nums; }
    .batas-kurang { display: block; margin-top: 4px; color: var(--st-alpha); font-size: .8rem; font-weight: 600; }
    .statistik .meter { height: 10px; border-radius: 5px; background: var(--grafik-alas); }
    .statistik .meter > span { border-radius: 0 4px 4px 0; background: var(--bar-fill); }
    .statistik .is-kurang .meter > span { background: var(--grafik-alpha); }
</style>
@endpush

@section('content')
@php
    $angka  = fn ($n) => rtrim(rtrim(number_format($n, 1, ',', ''), '0'), ',');
    $status = [
        'hadir'  => ['Hadir', 'var(--grafik-hadir)'],
        'izin'   => ['Izin', 'var(--grafik-izin)'],
        'sakit'  => ['Sakit', 'var(--grafik-sakit)'],
        'alpha'  => ['Alpa', 'var(--grafik-alpha)'],
        'kosong' => ['Tidak tercatat', 'var(--muted)'],
    ];
@endphp
@if($total->sesi === 0)
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-pie-chart', 'judul' => 'Belum ada statistik', 'isi' => 'Angkanya terisi setelah kehadiran pertamamu tercatat.', 'tautan' => [route('mahasiswa.absensi.index'), 'Buka halaman scan']])
    </section>
@else
    @php $selisih = round($total->persen - $batas, 1); @endphp
    <section class="ui-card" aria-label="Kehadiran keseluruhan">
        <div class="sorot">
            <div class="sorot-angka">
                <b>{{ $angka($total->persen) }}%</b>
                <span>hadir {{ $total->hadir }} dari {{ $total->sesi }} sesi di semua mata kuliah</span>
            </div>
            <span class="status-pill {{ $selisih >= 0 ? 's-hadir' : 's-alpha' }}">{{ $angka(abs($selisih)) }} poin di {{ $selisih >= 0 ? 'atas' : 'bawah' }} batas ujian {{ $batas }}%</span>
        </div>
        <div class="komposisi" aria-hidden="true">
            @foreach($status as $kunci => [$nama, $warna])
                @if($total->$kunci > 0)<span style="flex: {{ $total->$kunci }} 0 0; background: {{ $warna }}"></span>@endif
            @endforeach
        </div>
        <dl class="komposisi-legenda">
            @foreach($status as $kunci => [$nama, $warna])
                <div><dt><i style="background: {{ $warna }}" aria-hidden="true"></i>{{ $nama }}</dt><dd>{{ $total->$kunci }}</dd></div>
            @endforeach
        </dl>
    </section>

    <section class="ui-card statistik" aria-labelledby="judul-per-mk">
        <div class="section-bar">
            <div>
                <h2 id="judul-per-mk">Per mata kuliah</h2>
                <p>Yang terendah tampil lebih dulu</p>
            </div>
            <a class="link-subtle" href="{{ route('mahasiswa.riwayat.index') }}">Buka riwayat</a>
        </div>
        <div class="table-responsive">
            <table class="table table-stack">
                <thead><tr><th>Mata kuliah</th><th>Kehadiran</th><th class="angka">Hadir</th><th class="angka">Izin</th><th class="angka">Sakit</th><th class="angka">Alpa</th><th class="angka">Tidak tercatat</th></tr></thead>
                <tbody>
                    @foreach($perMataKuliah as $mk)
                        @php $kurang = $mk->persen < $batas; @endphp
                        <tr class="{{ $kurang ? 'is-kurang' : '' }}">
                            <td><strong>{{ $mk->nama }}</strong> <span class="subnama kode">{{ $mk->kode }}</span>@if($kurang)<span class="batas-kurang">Di bawah batas {{ $batas }}%</span>@endif</td>
                            <td data-label="Kehadiran"><div class="kelas-ukur"><span class="meter" aria-hidden="true"><span style="--val: {{ $mk->persen }}"></span></span><b>{{ $angka($mk->persen) }}%</b></div></td>
                            <td data-label="Hadir" class="angka">{{ $mk->hadir }} dari {{ $mk->sesi }}</td>
                            <td data-label="Izin" class="angka">{{ $mk->izin }}</td>
                            <td data-label="Sakit" class="angka">{{ $mk->sakit }}</td>
                            <td data-label="Alpa" class="angka">{{ $mk->alpha }}</td>
                            <td data-label="Tidak tercatat" class="angka">{{ $mk->kosong }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endif
@endsection
