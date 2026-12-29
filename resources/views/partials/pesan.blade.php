{{-- Banner gagal, peringatan, dan kesalahan validasi. Pesan sukses tampil sebagai toast di layout. --}}
@if(session('error'))
    <div class="alert-inline is-error" role="alert">
        <i class="bi bi-exclamation-octagon" aria-hidden="true"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif
@if(session('warning'))
    <div class="alert-inline is-warning" role="alert">
        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
        <div>{{ session('warning') }}</div>
    </div>
@endif
@if(isset($errors) && $errors->any())
    <div class="alert-inline is-error" role="alert">
        <i class="bi bi-exclamation-octagon" aria-hidden="true"></i>
        <div>
            <strong>Ada isian yang perlu diperbaiki.</strong>
            <ul>
                @foreach($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
