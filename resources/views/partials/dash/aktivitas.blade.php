{{-- Baris aktivitas mahasiswa. Var: $aktivitas --}}
@php
    $ikonAktivitas = [
        'sesi'      => ['bi-qr-code-scan', ''],
        'menunggu'  => ['bi-hourglass-split', ''],
        'disetujui' => ['bi-check-lg', 's-hadir'],
        'ditolak'   => ['bi-x-lg', 's-alpha'],
        'hadir'     => ['bi-check-lg', 's-hadir'],
        'izin'      => ['bi-envelope-paper', 's-izin'],
        'sakit'     => ['bi-bandaid', 's-sakit'],
        'alpha'     => ['bi-x-lg', 's-alpha'],
    ];
@endphp
<ul class="row-list">
    @foreach($aktivitas as $a)
        <li>
            <a class="row-card" href="{{ $a->url }}">
                <span class="disc {{ $ikonAktivitas[$a->jenis][1] ?? '' }}" aria-hidden="true"><i class="bi {{ $ikonAktivitas[$a->jenis][0] ?? 'bi-bell' }}"></i></span>
                <span class="isi">
                    <strong>{{ str_replace('Tercatat alpha', 'Tercatat alpa', $a->judul) }}</strong>
                    <span>{{ $a->isi }}</span>
                    <span>{{ $a->waktu?->diffForHumans() }}</span>
                </span>
            </a>
        </li>
    @endforeach
</ul>
