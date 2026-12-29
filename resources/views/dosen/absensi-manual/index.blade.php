@extends('layouts.app')

@section('title', 'Absensi Manual')
@section('page_title', 'Absensi manual')
@section('page_subtitle', 'Isi atau koreksi kehadiran tanpa QR, per pertemuan.')

@php
    // nilai di database => label tampil
    $opsiStatus = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'];
@endphp

@push('styles')
<style>
    .lipat > summary { display: flex; align-items: center; justify-content: space-between; gap: 12px; min-height: 44px; margin: -10px 0; color: var(--text); font-size: 1.08rem; font-weight: 700; list-style: none; }
    .lipat > summary::-webkit-details-marker { display: none; }
    .lipat > summary .bi { font-size: .9rem; transition: transform .15s ease; }
    .lipat[open] > summary .bi { transform: rotate(180deg); }
    .lipat[open] > summary { margin-bottom: 14px; }
    .tabel-manual .form-control { min-width: 150px; }
    .simpan-bar { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px 16px; margin: 20px -24px -24px; padding: 14px 24px; border-top: 1px solid var(--line); border-radius: 0 0 var(--radius-xl) var(--radius-xl); background: var(--surface); }
    .simpan-bar span { color: var(--muted); font-size: .86rem; font-variant-numeric: tabular-nums; }
    .simpan-bar div { display: flex; gap: 8px; }
    @media (max-width: 767.98px) {
        /* Nama dan status satu baris, keterangan di bawahnya */
        .tabel-manual.table-stack tbody tr { grid-template-columns: minmax(0, 1fr) 148px; align-items: center; }
        .tabel-manual.table-stack tbody tr > td { grid-column: auto; }
        .tabel-manual.table-stack tbody td[data-label="Status"] { grid-column: auto; }
        .tabel-manual.table-stack tbody td[data-label="Keterangan"] { grid-column: 1 / -1; }
        .tabel-manual.table-stack tbody tr:has(.is-danger) td[data-label="Keterangan"] { grid-column: 1 / -1; padding-right: 52px; }
        .tabel-manual.table-stack tbody td:last-child { position: absolute; right: -6px; bottom: 16px; }
        .tabel-manual.table-stack tbody tr:last-child td:last-child { bottom: 0; }
        .tabel-manual td::before { content: none !important; }
        .simpan-bar { justify-content: stretch; }
        .simpan-bar div { flex: 1 1 100%; }
        .simpan-bar div > * { flex: 1; }
    }
    @media (max-width: 575.98px) { .simpan-bar { margin: 18px -16px -18px; padding: 12px 16px; } }
    /* Di atas navigasi bawah, dengan ruang untuk tombol QR yang menonjol */
    @media (max-width: 991.98px) { .simpan-bar { bottom: var(--nav-bawah); padding-bottom: 32px; } }
</style>
@endpush

@section('content')
@if($jadwalList->isEmpty())
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-calendar3', 'judul' => 'Belum ada jadwal mengajar', 'isi' => 'Pertemuan dibuat dari jadwal. Minta admin kampus menambahkan jadwal untuk mata kuliahmu.'])
    </section>
@else
    <details class="ui-card lipat" @if(!$sesi) open @endif>
        <summary>Buat pertemuan baru <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
        <form method="POST" action="{{ route('dosen.absensi.manual.buat') }}">
            @csrf
            <div class="form-grid">
                @include('partials.form.pilih', [
                    'nama'  => 'jadwal_id',
                    'label' => 'Kelas',
                    'opsi'  => $jadwalList->mapWithKeys(fn ($j) => [$j->id => ($j->mataKuliah->nama_mk ?? 'Mata kuliah') . ', ' . $j->hari . ' ' . substr($j->jam_mulai, 0, 5)]),
                    'nilai' => '',
                    'wajib' => true,
                    'penuh' => true,
                ])
                @include('partials.form.input', ['nama' => 'tanggal', 'label' => 'Tanggal', 'jenis' => 'date', 'nilai' => now()->toDateString(), 'wajib' => true])
                @include('partials.form.input', ['nama' => 'pertemuan_ke', 'label' => 'Pertemuan ke', 'jenis' => 'number', 'nilai' => '', 'contoh' => 'Lanjut otomatis bila kosong', 'atribut' => 'min="1" max="99"'])
                @include('partials.form.input', ['nama' => 'materi', 'label' => 'Materi', 'nilai' => '', 'penuh' => true, 'atribut' => 'maxlength="255"'])
            </div>
            <div class="form-kaki"><button type="submit" class="btn-brand">Buat dan isi absensi</button></div>
        </form>
    </details>

    <section class="ui-card">
        <form method="GET" action="{{ route('dosen.absensi.manual') }}" class="toolbar {{ $sesi ? '' : 'mb-0' }}">
            <div class="isian isian-lebar">
                <label for="sesi_id" class="form-label">Pertemuan yang diisi</label>
                <select name="sesi_id" id="sesi_id" class="form-select" required>
                    <option value="">{{ $sesiList->isEmpty() ? 'Belum ada pertemuan' : 'Pilih pertemuan' }}</option>
                    @foreach($sesiList as $s)
                        <option value="{{ $s->id }}" @selected($sesi?->id === $s->id)>{{ $s->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}, pertemuan {{ $s->pertemuan_ke }}, {{ \Carbon\Carbon::parse($s->tanggal)->translatedFormat('d M Y') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="tombol"><button type="submit" class="btn-soft">Buka daftar</button></div>
        </form>

        @if($sesi)
            @if($mahasiswa->isEmpty())
                @include('partials.form.kosong', ['ikon' => 'bi-people', 'judul' => 'Belum ada mahasiswa di kelas ini', 'isi' => 'Belum ada mahasiswa terdaftar di program studi mata kuliah ini.'])
            @else
                <form method="POST" action="{{ route('dosen.absensi.manual.simpan', $sesi) }}">
                    @csrf
                    @method('PUT')
                    <table class="table table-stack tabel-manual">
                        <thead><tr><th>Mahasiswa</th><th style="width: 200px;">Status</th><th>Keterangan</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                        <tbody>
                            @foreach($mahasiswa as $mhs)
                                @php
                                    $absen   = $statusMap->get($mhs->id);
                                    $nilai   = $absen->status ?? '';
                                    $namaMhs = $mhs->user->name ?? $mhs->nim;
                                @endphp
                                <tr>
                                    <td><strong>{{ $namaMhs }}</strong> <span class="subnama kode">{{ $mhs->nim }}</span></td>
                                    <td data-label="Status">
                                        <div class="sx">
                                            <input type="hidden" name="status[{{ $mhs->id }}]" value="{{ $nilai }}">
                                            <button type="button" class="sx-btn" data-s="{{ $nilai ?: 'kosong' }}" data-nama="{{ $namaMhs }}" aria-haspopup="listbox" aria-expanded="false">
                                                <span class="sx-label">{{ $opsiStatus[$nilai] ?? 'Belum diisi' }}</span>
                                                <svg class="sx-chev" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            </button>
                                            <div class="sx-menu" role="listbox" aria-label="Status {{ $namaMhs }}">
                                                <button type="button" role="option" class="sx-opt" data-s="kosong" data-v=""><span class="dot"></span>Belum diisi</button>
                                                @foreach($opsiStatus as $val => $label)
                                                    <button type="button" role="option" class="sx-opt" data-s="{{ $val }}" data-v="{{ $val }}"><span class="dot"></span>{{ $label }}</button>
                                                @endforeach
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Keterangan"><input type="text" name="keterangan[{{ $mhs->id }}]" class="form-control" value="{{ $absen->keterangan ?? '' }}" maxlength="255" placeholder="Keterangan (opsional)" aria-label="Keterangan {{ $namaMhs }}"></td>
                                    <td>
                                        <div class="aksi">
                                            @if($absen)
                                                <button type="submit" form="form-hapus-{{ $absen->id }}" class="icon-action is-danger" title="Hapus catatan" aria-label="Hapus catatan {{ $namaMhs }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="simpan-bar">
                        <span>{{ $statusMap->count() }} dari {{ $mahasiswa->count() }} mahasiswa sudah tercatat</span>
                        <div>
                            <button type="button" class="btn-ghost" id="btn-semua-hadir">Semua hadir</button>
                            <button type="submit" class="btn-brand">Simpan</button>
                        </div>
                    </div>
                </form>

                {{-- Form hapus di luar form utama, dipanggil lewat atribut form pada tombolnya --}}
                @foreach($mahasiswa as $mhs)
                    @if($absen = $statusMap->get($mhs->id))
                        <form id="form-hapus-{{ $absen->id }}" method="POST" action="{{ route('dosen.absensi.manual.hapus', [$sesi, $absen]) }}" class="d-none form-hapus" data-nama="catatan {{ $mhs->user->name ?? $mhs->nim }}" data-catatan="Statusnya kembali menjadi belum diisi.">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif
                @endforeach
            @endif
        @endif
    </section>
@endif
@endsection

@push('scripts')
<script>
(function () {
    const LABEL = { '': 'Belum diisi', hadir: 'Hadir', izin: 'Izin', sakit: 'Sakit', alpha: 'Alpa' };
    const semua = [];
    let aktif = null;

    function setNilai(sx, val) {
        sx.input.value = val;
        sx.btn.dataset.s = val || 'kosong';
        sx.label.textContent = LABEL[val] ?? LABEL[''];
        sx.btn.setAttribute('aria-label', 'Status ' + sx.btn.dataset.nama + ': ' + sx.label.textContent);
        sx.opsi.forEach(function (o) {
            const pilih = o.dataset.v === val;
            o.classList.toggle('active', pilih);
            o.setAttribute('aria-selected', pilih ? 'true' : 'false');
        });
    }

    function posisikan(sx) {
        const r = sx.btn.getBoundingClientRect();
        const tinggi = sx.menu.offsetHeight;
        const muatBawah = window.innerHeight - r.bottom > tinggi + 12;
        sx.menu.style.left  = r.left + 'px';
        sx.menu.style.width = r.width + 'px';
        sx.menu.style.top   = (muatBawah ? r.bottom + 6 : r.top - tinggi - 6) + 'px';
    }

    function tutup(kembaliFokus) {
        if (!aktif) return;
        const sx = aktif;
        aktif = null;
        sx.menu.classList.remove('show');
        sx.btn.setAttribute('aria-expanded', 'false');
        sx.root.classList.remove('open');
        if (kembaliFokus === true) sx.btn.focus({ preventScroll: true });
    }

    function buka(sx) {
        tutup();
        sx.menu.classList.add('show');
        sx.btn.setAttribute('aria-expanded', 'true');
        sx.root.classList.add('open');
        aktif = sx;
        posisikan(sx);
        (sx.opsi.find((o) => o.classList.contains('active')) || sx.opsi[0]).focus({ preventScroll: true });
    }

    document.querySelectorAll('.sx').forEach(function (root) {
        const sx = {
            root:  root,
            input: root.querySelector('input[type="hidden"]'),
            btn:   root.querySelector('.sx-btn'),
            label: root.querySelector('.sx-label'),
            menu:  root.querySelector('.sx-menu'),
            opsi:  Array.from(root.querySelectorAll('.sx-opt'))
        };
        semua.push(sx);
        setNilai(sx, sx.input.value);

        sx.btn.addEventListener('click', function (e) {
            e.stopPropagation();
            aktif === sx ? tutup() : buka(sx);
        });
        sx.menu.addEventListener('click', function (e) {
            e.stopPropagation();
            const o = e.target.closest('.sx-opt');
            if (o) { setNilai(sx, o.dataset.v); tutup(true); }
        });
        sx.menu.addEventListener('keydown', function (e) {
            const i = sx.opsi.indexOf(document.activeElement);
            if (e.key === 'ArrowDown') { e.preventDefault(); sx.opsi[(i + 1) % sx.opsi.length].focus(); }
            if (e.key === 'ArrowUp')   { e.preventDefault(); sx.opsi[(i - 1 + sx.opsi.length) % sx.opsi.length].focus(); }
            if (e.key === 'Tab') tutup();
        });
    });

    document.addEventListener('click', tutup);
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') tutup(true); });
    window.addEventListener('scroll', function (e) { if (aktif && !aktif.menu.contains(e.target)) tutup(); }, true);
    window.addEventListener('resize', tutup);

    const semuaHadir = document.getElementById('btn-semua-hadir');
    if (semuaHadir) semuaHadir.addEventListener('click', function () {
        semua.forEach(function (sx) { setNilai(sx, 'hadir'); });
        Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: 'Semua diisi hadir. Tekan Simpan untuk menyimpan.', showConfirmButton: false, timer: 3500 });
    });
})();
</script>
@endpush
