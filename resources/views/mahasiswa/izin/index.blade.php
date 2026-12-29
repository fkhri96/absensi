@extends('layouts.app')

@section('title', 'Izin dan Sakit')
@section('page_title', 'Izin dan sakit')
@section('page_subtitle', 'Surat dikirim ke dosen mata kuliah yang kamu pilih.')
@section('role', 'mahasiswa')

@push('styles')
<style>
    .izin-tata { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr); gap: 24px 32px; align-items: start; }
    .izin-baris { flex-wrap: wrap; align-items: flex-start; padding: 18px 20px; }
    .izin-baris .isi { flex: 1 1 220px; }
    .izin-baris .alasan { margin: 8px 0 0; color: var(--text-secondary); font-size: .9rem; line-height: 1.55; overflow-wrap: anywhere; }
    .izin-kaki { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; width: 100%; }
    .izin-kaki form { margin: 0; }
    @media (max-width: 1099.98px) { .izin-tata { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@section('content')
<div class="izin-tata">
    <section class="ui-card" aria-labelledby="judul-ajukan">
        <div class="section-bar"><h2 id="judul-ajukan">Ajukan izin</h2></div>
        <form action="{{ route('mahasiswa.izin.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-grid">
                @include('partials.form.pilih', [
                    'nama' => 'jadwal_id', 'label' => 'Mata kuliah', 'kosong' => 'Pilih mata kuliah', 'wajib' => true, 'penuh' => true,
                    'opsi' => $jadwals->mapWithKeys(fn ($j) => [$j->id => $j->hari . ' ' . substr($j->jam_mulai, 0, 5) . ', ' . ($j->mataKuliah->nama_mk ?? 'Mata kuliah') . ' (' . ($j->dosen?->user?->name ?? $j->mataKuliah?->dosen?->user?->name ?? 'belum ada dosen') . ')']),
                ])
                @include('partials.form.pilih', ['nama' => 'jenis', 'label' => 'Jenis', 'wajib' => true, 'opsi' => ['izin' => 'Izin', 'sakit' => 'Sakit']])
                @include('partials.form.input', ['nama' => 'tanggal', 'label' => 'Tanggal kuliah', 'jenis' => 'date', 'wajib' => true, 'nilai' => date('Y-m-d')])
                <div class="penuh">
                    <label for="keterangan" class="form-label">Alasan</label>
                    <textarea id="keterangan" name="keterangan" rows="4" maxlength="500" class="form-control @error('keterangan') is-invalid @enderror" aria-describedby="keterangan-bantu" required>{{ old('keterangan') }}</textarea>
                    @error('keterangan')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text" id="keterangan-bantu">Paling banyak 500 karakter.</div>
                </div>
                <div class="penuh">
                    <label for="bukti_file" class="form-label">Surat izin atau surat dokter <span class="fw-normal" style="color: var(--muted)">(opsional)</span></label>
                    <input type="file" id="bukti_file" name="bukti_file" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('bukti_file') is-invalid @enderror" aria-describedby="bukti-bantu">
                    @error('bukti_file')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text" id="bukti-bantu">JPG, PNG, atau PDF, paling besar 2 MB.</div>
                </div>
            </div>
            <div class="form-kaki"><button type="submit" class="btn-brand">Kirim ke dosen</button></div>
        </form>
    </section>

    <section class="di-kanvas" aria-labelledby="judul-riwayat">
        <div class="section-bar"><h2 id="judul-riwayat">Pengajuanmu</h2></div>
        @if($izins->isEmpty())
            <div class="ui-card">
                @include('partials.form.kosong', ['ikon' => 'bi-envelope-paper', 'judul' => 'Belum ada pengajuan', 'isi' => 'Setelah kamu mengirim surat, status persetujuan dari dosen tampil di sini.'])
            </div>
        @else
            <ul class="row-list">
                @foreach($izins as $izin)
                    <li class="row-card izin-baris">
                        <div class="isi">
                            <strong>{{ $izin->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}</strong>
                            <span>{{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('l, d F Y') }}, {{ $izin->dosen->user->name ?? 'belum ada dosen' }}</span>
                            <p class="alasan">{{ $izin->keterangan }}</p>
                        </div>
                        <span class="status-pill {{ ['disetujui' => 's-hadir', 'ditolak' => 's-alpha'][$izin->status] ?? '' }}">{{ $izin->status === 'pending' ? 'Menunggu' : ucfirst($izin->status) }}</span>
                        <div class="izin-kaki">
                            <span class="tag">{{ ucfirst($izin->jenis) }}</span>
                            @if($izin->bukti)
                                <a href="{{ asset('storage/' . $izin->bukti) }}" target="_blank" rel="noopener" class="btn-ghost btn-kecil"><i class="bi bi-paperclip" aria-hidden="true"></i> Buka surat</a>
                            @endif
                            @if($izin->status === 'pending')
                                <form action="{{ route('mahasiswa.izin.destroy', $izin->id) }}" method="POST" class="form-hapus" data-nama="pengajuan {{ $izin->jenis }} {{ $izin->jadwal->mataKuliah->nama_mk ?? '' }}" data-catatan="Surat yang dilampirkan ikut terhapus.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger-soft btn-kecil" aria-label="Batalkan pengajuan {{ $izin->jadwal->mataKuliah->nama_mk ?? '' }}">Batalkan</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
            <div class="halaman">{{ $izins->links() }}</div>
        @endif
    </section>
</div>
@endsection
