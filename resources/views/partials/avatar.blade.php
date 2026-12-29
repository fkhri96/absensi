{{-- Avatar: foto asli bila ada, selain itu inisial nama. Var: $user, $ukuran (px), $alt --}}
<span class="avatar" style="--av: {{ $ukuran ?? 44 }}px" aria-hidden="true">{{ $user?->inisial ?? '?' }}@if($user?->foto_url)<img src="{{ $user->foto_url }}" alt="" width="{{ $ukuran ?? 44 }}" height="{{ $ukuran ?? 44 }}" onerror="this.remove()">@endif</span>
