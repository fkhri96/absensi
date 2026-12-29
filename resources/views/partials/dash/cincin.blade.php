{{-- Komposisi status presensi. Var: $jumlah (status => jumlah), $kosong --}}
@php
    $nama     = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'];
    $total    = collect($nama)->keys()->sum(fn ($s) => $jumlah[$s] ?? 0);
    $keliling = 2 * M_PI * 65;
    $terisi   = collect($nama)->keys()->filter(fn ($s) => ($jumlah[$s] ?? 0) > 0)->count();
    $mulai    = 0;
@endphp
@if($total === 0)
    <div class="empty-state">
        <i class="bi bi-pie-chart" aria-hidden="true"></i>
        <strong>Belum ada catatan bulan ini</strong>
        <p>{{ $kosong }}</p>
    </div>
@else
    <div class="cincin-wadah">
        <div class="cincin">
            <svg viewBox="0 0 148 148" aria-hidden="true">
                @foreach($nama as $status => $teks)
                    @php
                        $panjang = ($jumlah[$status] ?? 0) / $total * $keliling;
                        $busur   = $terisi > 1 ? max(1.5, $panjang - 2.5) : $panjang;
                    @endphp
                    @if($panjang > 0)
                        <circle cx="74" cy="74" r="65" stroke="var(--grafik-{{ $status }})" stroke-dasharray="{{ round($busur, 2) }} {{ round($keliling - $busur, 2) }}" stroke-dashoffset="{{ round(-$mulai, 2) }}"/>
                    @endif
                    @php $mulai += $panjang; @endphp
                @endforeach
            </svg>
            <div class="cincin-tengah"><b>{{ number_format($total, 0, ',', '.') }}</b> catatan</div>
        </div>
        <ul class="cincin-legenda">
            @foreach($nama as $status => $teks)
                <li>
                    <i style="background: var(--grafik-{{ $status }})" aria-hidden="true"></i>
                    <span>{{ $teks }}<small>{{ number_format($jumlah[$status] ?? 0, 0, ',', '.') }}<span class="visually-hidden"> catatan</span></small></span>
                    <b>{{ round(($jumlah[$status] ?? 0) / $total * 100) }}%</b>
                </li>
            @endforeach
        </ul>
    </div>
@endif
