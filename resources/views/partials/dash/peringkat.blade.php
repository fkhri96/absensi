{{-- Peringkat mendatar. Var: $data (nilai, label, rinci), $kosong --}}
@php $angka = fn ($n) => rtrim(rtrim(number_format($n, 1, ',', ''), '0'), ','); @endphp
@if($data->isEmpty())
    <div class="empty-state">
        <i class="bi bi-bar-chart" aria-hidden="true"></i>
        <strong>Belum ada rekap</strong>
        <p>{{ $kosong }}</p>
    </div>
@else
    <ol class="peringkat">
        @foreach($data as $b)
            <li>
                <div class="peringkat-atas"><strong>{{ $b->label }}</strong><b>{{ $angka($b->nilai) }}%</b></div>
                <div class="meter" aria-hidden="true"><span style="--val: {{ $b->nilai }}"></span></div>
                <small>{{ $b->rinci }}</small>
            </li>
        @endforeach
    </ol>
@endif
