{{-- Jadwal hari ini. Var: $baris (dari App\Services\JadwalHarian), $peran, $judul, $kosong, $sisa (jumlah yang tidak tampil), $semua (url) --}}
@php
    $penandaTampil = false;
    $adaBerikutnya = $baris->contains(fn ($b) => $b->nanti && !$b->aktif);
    $jumlahSemua   = $baris->count() + ($sisa ?? 0);
@endphp
<section class="ui-card calendar-card" aria-labelledby="judul-jadwal">
    <div class="calendar-kepala">
        <div>
            <h2 class="card-title" id="judul-jadwal">{{ $judul }}</h2>
            <p class="card-sub">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        @if($jumlahSemua)<span class="tag">{{ $jumlahSemua }} kelas</span>@endif
    </div>

    @if($baris->isEmpty())
        <div class="empty-state">
            <i class="bi bi-calendar3" aria-hidden="true"></i>
            <strong>{{ $kosong[0] }}</strong>
            <p>{{ $kosong[1] }}</p>
            @isset($kosong[2])<a class="link-strong" href="{{ $kosong[2] }}">{{ $kosong[3] }}</a>@endisset
        </div>
    @else
        <ol class="timeline">
            @foreach($baris as $b)
                @if($adaBerikutnya && !$penandaTampil && $b->nanti && !$b->aktif)
                    @php $penandaTampil = true; @endphp
                    <li class="timeline-now">
                        <time datetime="{{ now()->format('H:i') }}">{{ now()->format('H:i') }}</time>
                        <i aria-label="Waktu sekarang" role="img"></i>
                    </li>
                @endif
                @php
                    $mk    = $b->jadwal->mataKuliah;
                    $mulai = substr($b->jadwal->jam_mulai, 0, 5);
                    $buka  = $b->sesi?->status === 'buka';
                @endphp
                <li>
                    <time datetime="{{ $mulai }}">{{ $mulai }}</time>
                    <div class="slot-card {{ $b->aktif ? 'is-active' : ($b->nanti ? '' : 'is-lewat') }}">
                        <strong>{{ $mk->nama_mk ?? 'Mata kuliah' }}</strong>
                        <span>Sampai {{ substr($b->jadwal->jam_selesai, 0, 5) }}, {{ $b->jadwal->ruang }}</span>
                        @if($peran === 'admin')
                            <span>{{ $mk?->dosen?->user?->name ?? 'Belum ada dosen' }}</span>
                            @if($buka)<span><i class="bi bi-qr-code" aria-hidden="true"></i> Sesi presensi dibuka</span>@endif
                        @elseif($peran === 'mahasiswa')
                            @if($buka)
                                <a class="slot-tautan" href="{{ route('mahasiswa.absensi.index') }}"><i class="bi bi-qr-code-scan" aria-hidden="true"></i> Scan QR sekarang</a>
                            @endif
                        @elseif($b->sesi)
                            <a class="slot-tautan" href="{{ route('dosen.absensi.show', $b->sesi->id) }}">{{ $buka ? 'Tampilkan QR' : 'Lihat rekap sesi' }}</a>
                        @else
                            <a class="slot-tautan" href="{{ route('dosen.absensi.create', ['jadwal_id' => $b->jadwal->id]) }}">Buka sesi QR</a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
        @if(!empty($sisa))
            <a class="link-strong d-inline-block mt-3" href="{{ $semua }}">Lihat {{ $sisa }} kelas lainnya</a>
        @endif
    @endif
</section>
