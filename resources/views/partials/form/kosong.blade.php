{{-- Keadaan kosong tabel. Var: $ikon, $judul, $isi, $tautan [url, teks] --}}
<div class="empty-state">
    <i class="bi {{ $ikon }}" aria-hidden="true"></i>
    <strong>{{ $judul }}</strong>
    <p>{{ $isi }}</p>
    @isset($tautan)<a class="link-strong" href="{{ $tautan[0] }}">{{ $tautan[1] }}</a>@endisset
</div>
