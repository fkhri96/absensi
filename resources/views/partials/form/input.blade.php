{{-- Isian teks. Var: $nama, $label, $nilai, $jenis, $wajib, $contoh, $bantu, $atribut (string atribut tambahan), $penuh --}}
<div class="{{ ($penuh ?? false) ? 'penuh' : '' }}">
    <label for="{{ $nama }}" class="form-label">{{ $label }}@if(!($wajib ?? false)) <span class="fw-normal" style="color: var(--muted)">(opsional)</span>@endif</label>
    <input type="{{ $jenis ?? 'text' }}" id="{{ $nama }}" name="{{ $nama }}"
           @if(($jenis ?? 'text') !== 'password') value="{{ old($nama, $nilai ?? '') }}" @endif
           class="form-control @error($nama) is-invalid @enderror"
           @isset($contoh) placeholder="{{ $contoh }}" @endisset
           @if($wajib ?? false) required @endif
           @if($errors->has($nama)) aria-invalid="true" aria-describedby="{{ $nama }}-salah" @elseif(isset($bantu)) aria-describedby="{{ $nama }}-bantu" @endif
           {!! $atribut ?? '' !!}>
    @error($nama)<div class="invalid-feedback d-block" id="{{ $nama }}-salah">{{ $message }}</div>@enderror
    @isset($bantu)<div class="form-text" id="{{ $nama }}-bantu">{{ $bantu }}</div>@endisset
</div>
