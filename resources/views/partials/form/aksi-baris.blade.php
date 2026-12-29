{{-- Aksi baris tabel admin. Var: $rute (awalan route), $id, $namaData, $catatan, $detail --}}
<div class="aksi">
    @if($detail ?? false)
        <a href="{{ route($rute . '.show', $id) }}" class="icon-action" title="Lihat detail" aria-label="Lihat detail {{ $namaData }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
    @endif
    <a href="{{ route($rute . '.edit', $id) }}" class="icon-action" title="Ubah" aria-label="Ubah {{ $namaData }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
    <form action="{{ route($rute . '.destroy', $id) }}" method="POST" class="form-hapus" data-nama="{{ $namaData }}" data-catatan="{{ $catatan ?? '' }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="icon-action is-danger" title="Hapus" aria-label="Hapus {{ $namaData }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
    </form>
</div>
