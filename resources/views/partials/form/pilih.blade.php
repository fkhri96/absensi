{{-- Pilihan. Var: $nama, $label, $opsi (nilai => teks), $nilai, $kosong (teks opsi kosong), $wajib, $penuh --}}
<div class="{{ ($penuh ?? false) ? 'penuh' : '' }}">
    <label for="{{ $nama }}" class="form-label">{{ $label }}@if(!($wajib ?? false)) <span class="fw-normal" style="color: var(--muted)">(opsional)</span>@endif</label>
    <select id="{{ $nama }}" name="{{ $nama }}" class="form-select @error($nama) is-invalid @enderror"
            @if($wajib ?? false) required @endif
            @if($errors->has($nama)) aria-invalid="true" aria-describedby="{{ $nama }}-salah" @endif>
        @isset($kosong)<option value="">{{ $kosong }}</option>@endisset
        @foreach($opsi as $v => $teks)
            <option value="{{ $v }}" @selected((string) old($nama, $nilai ?? '') === (string) $v)>{{ $teks }}</option>
        @endforeach
    </select>
    @error($nama)<div class="invalid-feedback d-block" id="{{ $nama }}-salah">{{ $message }}</div>@enderror
</div>
