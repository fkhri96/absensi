{{-- Donat per mata kuliah. Var: $data (nilai, label, rinci), $batas (persen, opsional), $kosong --}}
@if($data->isEmpty())
    <div class="empty-state">
        <i class="bi bi-pie-chart" aria-hidden="true"></i>
        <strong>Belum ada data</strong>
        <p>{{ $kosong }}</p>
    </div>
@else
    <ul class="donat-grid">
        @foreach($data as $d)
            @php $kurang = isset($batas) && $d->nilai < $batas; @endphp
            <li>
                <span class="donat {{ $kurang ? 'is-kurang' : '' }}" style="--pct: {{ min(100, $d->nilai) }}">
                    <svg viewBox="0 0 68 68" aria-hidden="true">
                        <circle class="alas" cx="34" cy="34" r="28"/>
                        <circle class="nilai" cx="34" cy="34" r="28"/>
                        @isset($batas)<line class="batas" x1="57.5" y1="34" x2="66" y2="34" transform="rotate({{ $batas * 3.6 }} 34 34)"/>@endisset
                    </svg>
                    <b>{{ str_replace('.', ',', round($d->nilai, 1)) }}%</b>
                </span>
                <span class="donat-label">
                    {{ $d->label }}
                    <small>{{ $d->rinci }}</small>
                    @if($kurang)<small class="is-kurang">Di bawah batas {{ $batas }}%</small>@endif
                </span>
            </li>
        @endforeach
    </ul>
@endif
