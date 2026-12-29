{{-- Tombol simpan dan batal. Var: $simpan, $batal (url) --}}
<div class="form-kaki">
    <button type="submit" class="btn-brand">{{ $simpan ?? 'Simpan' }}</button>
    <a href="{{ $batal }}" class="btn-ghost">Batal</a>
</div>
