{{-- Satu baris menu: ikon di rel, teks di panel. Var: $rute, $ikon, $nama, $pola (pola route), $lencana --}}
@php($terpilih = request()->routeIs(...(array) ($pola ?? $rute)))
<a href="{{ route($rute) }}" class="sidebar-link {{ $terpilih ? 'is-active' : '' }}" data-nama="{{ $nama }}" @if($terpilih) aria-current="page" @endif>
    <span class="sidebar-link-ico" aria-hidden="true"><i class="bi {{ $ikon }}"></i></span>
    <span class="sidebar-link-label">
        <span class="text-truncate">{{ $nama }}</span>
        @if(!empty($lencana))
            <span class="sidebar-count" aria-label="{{ $lencana }} menunggu">{{ $lencana }}</span>
        @endif
    </span>
</a>
