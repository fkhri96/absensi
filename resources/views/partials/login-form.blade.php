{{-- Form login admin, dosen, dan mahasiswa. Var: $title, $subtitle, $action, $emailPlaceholder --}}
<h1>{{ $title }}</h1>
<p class="masuk-sub">{{ $subtitle }}</p>

@if(session('success'))
    <div class="alert-inline is-success" role="status"><i class="bi bi-check-circle" aria-hidden="true"></i><div>{{ session('success') }}</div></div>
@endif
@if(session('error') || $errors->any())
    <div class="alert-inline is-error" role="alert"><i class="bi bi-exclamation-octagon" aria-hidden="true"></i><div>{{ session('error') ?: $errors->first() }}</div></div>
@endif

<form action="{{ $action }}" method="POST" class="form-masuk">
    @csrf
    <div class="masuk-isian">
        <label for="email" class="form-label">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror"
               placeholder="{{ $emailPlaceholder }}" autocomplete="username" autofocus required>
    </div>
    <div class="masuk-isian">
        <label for="password" class="form-label">Kata sandi</label>
        <div class="sandi">
            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
            <button type="button" class="icon-action" data-toggle-password="password" aria-label="Tampilkan kata sandi"><i class="bi bi-eye" aria-hidden="true"></i></button>
        </div>
    </div>
    <button type="submit" class="btn-brand">Masuk</button>
</form>

<p class="masuk-bantu">Lupa kata sandi? Hubungi bagian akademik kampus. <a class="link-strong" href="{{ route('home') }}">Kembali ke halaman utama</a></p>
