{{-- Sesi terbaru. Var: $daftar, $url (closure sesi => url), $semua (url), $kosong --}}
<section class="di-kanvas" aria-labelledby="judul-sesi">
    <div class="section-bar">
        <h2 id="judul-sesi">Sesi terbaru</h2>
        <a class="link-subtle" href="{{ $semua }}">Lihat semua</a>
    </div>
    @if($daftar->isEmpty())
        <div class="empty-state">
            <i class="bi bi-qr-code" aria-hidden="true"></i>
            <strong>Belum ada sesi presensi</strong>
            <p>{{ $kosong }}</p>
        </div>
    @else
        <ul class="row-list">
            @foreach($daftar as $sesi)
                <li>
                    <a class="row-card" href="{{ $url($sesi) }}">
                        <span class="isi">
                            <strong>{{ $sesi->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah' }}</strong>
                            <span>Pertemuan {{ $sesi->pertemuan_ke }}, {{ \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('d M') }}, {{ $sesi->hadir_count }} hadir</span>
                        </span>
                        <span class="status-pill {{ $sesi->status === 'buka' ? 's-hadir' : '' }}">{{ $sesi->status === 'buka' ? 'Dibuka' : 'Ditutup' }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</section>
