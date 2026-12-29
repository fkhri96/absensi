{{-- Kotak cari di atas tabel. Var: $aksi (url), $contoh --}}
<form action="{{ $aksi }}" method="GET" class="toolbar" role="search">
    <div class="isian">
        <label for="search" class="visually-hidden">{{ $contoh }}</label>
        <input type="search" id="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="{{ $contoh }}">
    </div>
    <div class="tombol">
        <button type="submit" class="btn-soft"><i class="bi bi-search" aria-hidden="true"></i> Cari</button>
        @if(request()->filled('search'))
            <a href="{{ $aksi }}" class="btn-ghost">Hapus pencarian</a>
        @endif
    </div>
</form>
