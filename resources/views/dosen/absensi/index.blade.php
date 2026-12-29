@extends('layouts.app')

@section('title', 'Sesi Absensi QR')
@section('page_title', 'Sesi absensi QR')
@section('page_subtitle', 'Tampilkan QR di kelas, tutup sesi setelah selesai, dan lihat siapa saja yang tercatat.')
@section('page_actions')
    <a href="{{ route('dosen.absensi.create') }}" class="btn-brand"><i class="bi bi-qr-code" aria-hidden="true"></i> Buka sesi baru</a>
@endsection

@section('content')
<section class="ui-card">
    @if($sesis->isEmpty())
        @include('partials.form.kosong', ['ikon' => 'bi-qr-code', 'judul' => 'Belum ada sesi presensi', 'isi' => 'Buka sesi pertama untuk menampilkan QR yang bisa di-scan mahasiswa.', 'tautan' => [route('dosen.absensi.create'), 'Buka sesi baru']])
    @else
        <div class="table-responsive">
            <table class="table table-stack kolom-3">
                <thead><tr><th>Tanggal</th><th>Mata kuliah</th><th>Pertemuan</th><th class="angka">Tercatat</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
                <tbody>
                    @foreach($sesis as $sesi)
                        @php $namaMk = $sesi->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah'; @endphp
                        <tr>
                            <td data-label="Tanggal" class="kode">{{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d M Y') }}</td>
                            <td data-label="Mata kuliah"><span><strong>{{ $namaMk }}</strong> <span class="subnama">{{ $sesi->materi && $sesi->materi !== '-' ? $sesi->materi : 'Materi belum diisi' }}</span></span></td>
                            <td data-label="Pertemuan">Ke-{{ $sesi->pertemuan_ke }}</td>
                            <td data-label="Tercatat" class="angka">{{ $sesi->absensis->count() }}</td>
                            <td data-label="Status"><span class="status-pill {{ $sesi->status === 'buka' ? 's-hadir' : '' }}">{{ $sesi->status === 'buka' ? 'Dibuka' : 'Ditutup' }}</span></td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('dosen.absensi.show', $sesi->id) }}" class="btn-soft btn-kecil me-1">{{ $sesi->status === 'buka' ? 'Tampilkan QR' : 'Lihat sesi' }}</a>
                                    <form action="{{ route('dosen.absensi.toggle', $sesi->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn-ghost btn-kecil" aria-label="{{ $sesi->status === 'buka' ? 'Tutup' : 'Buka lagi' }} sesi {{ $namaMk }} pertemuan {{ $sesi->pertemuan_ke }}">{{ $sesi->status === 'buka' ? 'Tutup' : 'Buka lagi' }}</button>
                                    </form>
                                    <form action="{{ route('dosen.absensi.destroy', $sesi->id) }}" method="POST" class="form-hapus" data-nama="sesi {{ $namaMk }} pertemuan {{ $sesi->pertemuan_ke }}" data-catatan="{{ $sesi->absensis->count() }} catatan kehadiran di sesi ini ikut terhapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-action is-danger" title="Hapus" aria-label="Hapus sesi {{ $namaMk }} pertemuan {{ $sesi->pertemuan_ke }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="halaman">{{ $sesis->links() }}</div>
    @endif
</section>
@endsection
