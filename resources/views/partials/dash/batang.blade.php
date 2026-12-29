{{-- Batang per bulan. Var: $data (nilai, label, rinci), $batas (persen, opsional), $kosong --}}
@php $angka = fn ($n) => rtrim(rtrim(number_format($n, 1, ',', ''), '0'), ','); @endphp
@if($data->isEmpty())
    <div class="empty-state">
        <i class="bi bi-bar-chart" aria-hidden="true"></i>
        <strong>Belum ada rekap</strong>
        <p>{{ $kosong }}</p>
    </div>
@else
    <div class="batang">
        <div class="batang-sumbu" aria-hidden="true">
            @if(!isset($batas) || $batas < 90)<span style="top: var(--atas)">100%</span>@endif
            @isset($batas)<span class="is-batas" style="top: calc(var(--atas) + var(--tinggi) * {{ (100 - $batas) / 100 }})">{{ $batas }}%</span>@endisset
            @if(!isset($batas) || $batas > 10)<span style="top: calc(var(--atas) + var(--tinggi))">0%</span>@endif
        </div>
        @isset($batas)<div class="batang-batas" style="top: calc(var(--atas) + var(--tinggi) * {{ (100 - $batas) / 100 }})"></div>@endisset
        <ul class="batang-kolom" style="--kolom: {{ $data->count() }}">
            @foreach($data as $b)
                <li>
                    <span class="batang-nilai">{{ $angka($b->nilai) }}%</span>
                    <span class="batang-alas" aria-hidden="true"><span class="batang-isi" style="--val: {{ $b->nilai }}"></span></span>
                    <span class="batang-label">{{ $b->label }}@if(!empty($b->rinci))<small>{{ $b->rinci }}</small>@endif</span>
                </li>
            @endforeach
        </ul>
    </div>
    @isset($batas)<p class="batang-ket">Batas kehadiran untuk ikut ujian, {{ $batas }}%</p>@endisset
@endif
