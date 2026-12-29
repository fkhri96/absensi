@extends('layouts.app')

@section('title', 'Mata Kuliah')
@section('page_title', 'Mata kuliah')
@section('page_subtitle', $mataKuliahs->count() . ' mata kuliah, ' . $mataKuliahs->sum('sks') . ' SKS, ' . $mataKuliahs->sum('total_sesi') . ' pertemuan tercatat')

@push('styles')
<style>
    .mk-card { display: flex; flex-direction: column; }
    .mk-card.ui-card + .mk-card.ui-card { margin-top: 0; }
    .mk-atas { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
    .mk-card h2 { margin: 0 0 4px; font-size: 1.08rem; line-height: 1.35; overflow-wrap: anywhere; }
    .mk-jadwal { flex: 1; margin: 14px 0 18px; padding: 0; list-style: none; font-size: .86rem; }
    .mk-jadwal li { display: flex; justify-content: space-between; gap: 12px; padding: 8px 0; border-top: 1px solid var(--line); font-variant-numeric: tabular-nums; }
    .mk-jadwal li span:last-child { color: var(--muted); text-align: right; }
    .mk-kaki { display: flex; flex-wrap: wrap; gap: 8px; }
</style>
@endpush

@section('content')
<form action="{{ route('dosen.matakuliah.index') }}" method="GET" class="toolbar" role="search">
    <div class="isian" style="max-width: 420px;">
        <label for="q" class="visually-hidden">Cari kode atau nama mata kuliah</label>
        <input type="search" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari kode atau nama mata kuliah">
    </div>
    <div class="tombol">
        <button type="submit" class="btn-soft"><i class="bi bi-search" aria-hidden="true"></i> Cari</button>
        @if(request()->filled('q'))<a href="{{ route('dosen.matakuliah.index') }}" class="btn-ghost">Hapus pencarian</a>@endif
    </div>
</form>

@if($mataKuliahs->isEmpty())
    <section class="ui-card">
        @include('partials.form.kosong', request()->filled('q')
            ? ['ikon' => 'bi-search', 'judul' => 'Mata kuliah tidak ditemukan', 'isi' => 'Tidak ada kode atau nama yang memuat "' . request('q') . '".']
            : ['ikon' => 'bi-journal-bookmark', 'judul' => 'Belum ada mata kuliah', 'isi' => 'Hubungi admin kampus bila seharusnya kamu sudah mengampu mata kuliah semester ini.'])
    </section>
@else
    <div class="grid-kartu">
        @foreach($mataKuliahs as $mk)
            <article class="ui-card mk-card">
                <div class="mk-atas">
                    <span class="tag">{{ $mk->kode_mk }}</span>
                    @if($mk->sesi_buka > 0)<span class="status-pill s-hadir">Sesi dibuka</span>@endif
                </div>
                <h2>{{ $mk->nama_mk }}</h2>
                <p class="subnama mb-0">{{ $mk->prodi->nama_prodi ?? 'Tanpa prodi' }}, {{ $mk->sks }} SKS, semester {{ $mk->semester }}</p>
                <ul class="mk-jadwal">
                    @forelse($mk->jadwals as $j)
                        <li><span>{{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</span><span>{{ $j->ruang }}</span></li>
                    @empty
                        <li><span>Belum ada jadwal</span></li>
                    @endforelse
                    <li><span>Pertemuan tercatat</span><span>{{ $mk->total_sesi }}</span></li>
                </ul>
                <div class="mk-kaki">
                    <a href="{{ route('dosen.matakuliah.show', $mk->id) }}" class="btn-soft btn-kecil" aria-label="Rekap kelas {{ $mk->nama_mk }}">Rekap kelas</a>
                    @if($mk->jadwals->isNotEmpty())
                        <a href="{{ route('dosen.absensi.create', ['jadwal_id' => $mk->jadwals->first()->id]) }}" class="btn-ghost btn-kecil" aria-label="Buka sesi QR {{ $mk->nama_mk }}">Buka sesi QR</a>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
