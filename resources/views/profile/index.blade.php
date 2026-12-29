@extends('layouts.app')

@section('title', 'Profil')
@section('page_title', 'Profil')
@section('page_subtitle', 'Data akun, foto, dan kata sandimu.')
@section('role', auth()->user()->role ?? 'mahasiswa')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<style>
    .profil { display: grid; grid-template-columns: minmax(260px, 320px) minmax(0, 1fr); gap: 24px; align-items: start; max-width: 1120px; }
    .profil .ui-card + .ui-card { margin-top: 0; }
    .profil-kartu { overflow: hidden; padding: 0; }
    .profil-atas { height: 96px; background: linear-gradient(to right, var(--brand-rail) 0 72px, var(--brand-panel) 72px); }
    .profil-isi { padding: 0 24px 24px; }
    .profil-isi .avatar { margin-top: -56px; border: 5px solid var(--surface); font-size: 2.2rem; }
    .profil-isi h2 { margin: 14px 0 2px; font-size: 1.2rem; line-height: 1.3; overflow-wrap: anywhere; }
    .profil-isi .def-list { grid-template-columns: minmax(0, 1fr); gap: 2px; margin: 18px 0 0; }
    .profil-isi .def-list dt:not(:first-child) { margin-top: 12px; }
    .bagian + .bagian { margin-top: 28px; padding-top: 28px; border-top: 1px solid var(--line); }
    .bagian h2 { margin: 0 0 4px; font-size: 1.05rem; }
    .bagian > p { margin: 0 0 18px; color: var(--muted); font-size: .88rem; }
    .foto-baris { display: flex; flex-wrap: wrap; gap: 10px; }
    .foto-baris .form-control { flex: 1 1 240px; min-width: 0; }
    .potong-area { height: 340px; border-radius: var(--radius-md); background: #111524; overflow: hidden; }
    .potong-area img { display: block; max-width: 100%; }
    .potong-alat { display: flex; justify-content: center; gap: 6px; margin-top: 14px; }
    .cropper-view-box, .cropper-face { border-radius: 50%; }
    @media (max-width: 991.98px) { .profil { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@section('content')
<div class="profil">
    <section class="ui-card profil-kartu" aria-label="Ringkasan akun">
        <div class="profil-atas"></div>
        <div class="profil-isi">
            <span class="avatar" style="--av: 112px">{{ $user->inisial }}<img id="preview-avatar" @if($user->foto_url) src="{{ $user->foto_url }}" @else hidden @endif alt="Foto profil {{ $user->name }}" width="112" height="112"></span>
            <h2>{{ $user->name }}</h2>
            <p class="subnama mb-0">{{ ucfirst($user->role ?? 'pengguna') }}</p>
            <dl class="def-list">
                <dt>Email</dt><dd>{{ $user->email }}</dd>
                @if($dosen)
                    <dt>NIDN</dt><dd>{{ $dosen->nidn ?: '-' }}</dd>
                    <dt>Jabatan fungsional</dt><dd>{{ $dosen->jabatan_fungsional ?: '-' }}</dd>
                @endif
                @if($mahasiswa)
                    <dt>NIM</dt><dd>{{ $mahasiswa->nim ?: '-' }}</dd>
                    <dt>Program studi</dt><dd>{{ $mahasiswa->prodi->nama_prodi ?? '-' }}</dd>
                @endif
                @if($dosen || $mahasiswa)
                    <dt>Nomor HP</dt><dd>{{ ($dosen->no_hp ?? $mahasiswa->no_hp ?? null) ?: 'Belum diisi' }}</dd>
                @endif
            </dl>
            @if($user->foto)
                <form action="{{ route('profile.foto.destroy') }}" method="POST" class="form-hapus mt-4" data-nama="foto profil">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-danger-soft btn-kecil">Hapus foto</button>
                </form>
            @endif
        </div>
    </section>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="ui-card">
        @csrf
        @method('PUT')

        <section class="bagian" aria-labelledby="judul-data">
            <h2 id="judul-data">Data diri</h2>
            <p>Email ini juga dipakai untuk masuk.</p>
            <div class="form-grid">
                @include('partials.form.input', ['nama' => 'name', 'label' => 'Nama lengkap', 'nilai' => $user->name, 'wajib' => true, 'atribut' => 'maxlength="150" autocomplete="name"'])
                @include('partials.form.input', ['nama' => 'email', 'label' => 'Email', 'jenis' => 'email', 'nilai' => $user->email, 'wajib' => true, 'atribut' => 'maxlength="150" autocomplete="email"'])
                @if($dosen || $mahasiswa)
                    @include('partials.form.input', ['nama' => 'no_hp', 'label' => 'Nomor HP', 'jenis' => 'tel', 'nilai' => $dosen->no_hp ?? $mahasiswa->no_hp ?? '', 'contoh' => '08xxxxxxxxxx', 'atribut' => 'maxlength="25" autocomplete="tel"'])
                @endif
            </div>
        </section>

        <section class="bagian" aria-labelledby="judul-foto">
            <h2 id="judul-foto">Foto profil</h2>
            <p id="foto-bantu">JPG, PNG, atau WEBP, paling besar 2 MB. Posisinya bisa diatur setelah foto dipilih.</p>
            <label for="foto" class="form-label">Pilih foto</label>
            <div class="foto-baris">
                <input type="file" id="foto" name="foto" accept="image/png,image/jpeg,image/webp" class="form-control @error('foto') is-invalid @enderror" aria-describedby="foto-bantu">
                <button type="button" id="btn-atur-ulang" class="btn-ghost" hidden>Atur posisi lagi</button>
            </div>
            @error('foto')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            <div class="form-text" id="status-foto" role="status"></div>
        </section>

        <section class="bagian" aria-labelledby="judul-sandi">
            <h2 id="judul-sandi">Kata sandi</h2>
            <p>Kosongkan kalau tidak ingin menggantinya.</p>
            <div class="form-grid">
                @include('partials.form.input', ['nama' => 'password', 'label' => 'Kata sandi baru', 'jenis' => 'password', 'bantu' => 'Minimal 6 karakter.', 'atribut' => 'minlength="6" autocomplete="new-password"'])
                @include('partials.form.input', ['nama' => 'password_confirmation', 'label' => 'Ulangi kata sandi baru', 'jenis' => 'password', 'atribut' => 'autocomplete="new-password"'])
            </div>
        </section>

        <div class="form-kaki"><button type="submit" class="btn-brand">Simpan profil</button></div>
    </form>
</div>

<div class="modal fade" id="modalCropFoto" tabindex="-1" data-bs-backdrop="static" aria-labelledby="judul-potong" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="judul-potong">Atur posisi foto</h2>
                <button type="button" class="btn-close" id="btn-batal-crop" data-bs-dismiss="modal" aria-label="Batal"></button>
            </div>
            <div class="modal-body">
                <div class="potong-area"><img id="image-to-crop" alt="Foto yang sedang diatur"></div>
                <div class="potong-alat">
                    <button type="button" class="icon-action" id="btn-zoom-in" title="Perbesar" aria-label="Perbesar"><i class="bi bi-zoom-in" aria-hidden="true"></i></button>
                    <button type="button" class="icon-action" id="btn-zoom-out" title="Perkecil" aria-label="Perkecil"><i class="bi bi-zoom-out" aria-hidden="true"></i></button>
                    <button type="button" class="icon-action" id="btn-rotate" title="Putar 90 derajat" aria-label="Putar 90 derajat"><i class="bi bi-arrow-clockwise" aria-hidden="true"></i></button>
                    <button type="button" class="icon-action" id="btn-reset-crop" title="Kembalikan posisi" aria-label="Kembalikan posisi"><i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i></button>
                </div>
                <p class="subnama text-center mt-2 mb-0">Geser foto, atau cubit layar untuk memperbesar.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="btn-oke-crop" class="btn-brand">Pakai foto ini</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFoto = document.getElementById('foto');
    const previewAvatar = document.getElementById('preview-avatar');
    const btnAturUlang = document.getElementById('btn-atur-ulang');
    const statusFoto = document.getElementById('status-foto');

    const modalEl = document.getElementById('modalCropFoto');
    const modalCrop = new bootstrap.Modal(modalEl);
    const imageToCrop = document.getElementById('image-to-crop');
    const btnOkeCrop = document.getElementById('btn-oke-crop');

    let cropper = null;
    let originalImageDataUrl = null;
    let sudahDiOke = false;

    // 1. Saat user memilih foto baru dari file input atau ikon kamera
    inputFoto.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        sudahDiOke = false;
        const reader = new FileReader();
        reader.onload = function (event) {
            originalImageDataUrl = event.target.result;
            imageToCrop.src = originalImageDataUrl;
            modalCrop.show();
        };
        reader.readAsDataURL(file);
    });

    // Geser ulang foto yang barusan dipilih
    btnAturUlang.addEventListener('click', function () {
        if (originalImageDataUrl) {
            imageToCrop.src = originalImageDataUrl;
            modalCrop.show();
        }
    });

    // 2. Jalankan Cropper saat Modal terbuka penuh
    modalEl.addEventListener('shown.bs.modal', function () {
        cropper = new Cropper(imageToCrop, {
            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 0.85,
            restore: false,
            guides: false,
            center: true,
            highlight: false,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
        });
    });

    // 3. Bersihkan Cropper saat Modal ditutup
    modalEl.addEventListener('hidden.bs.modal', function () {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        // Dibatalkan sebelum ada foto yang dikonfirmasi: kosongkan input
        if (!sudahDiOke) {
            inputFoto.value = '';
        }
    });

    // Kontrol Zoom, Rotate & Reset
    document.getElementById('btn-zoom-in').addEventListener('click', () => cropper && cropper.zoom(0.1));
    document.getElementById('btn-zoom-out').addEventListener('click', () => cropper && cropper.zoom(-0.1));
    document.getElementById('btn-rotate').addEventListener('click', () => cropper && cropper.rotate(90));
    document.getElementById('btn-reset-crop').addEventListener('click', () => cropper && cropper.reset());

    // 4. Pakai hasil potongan
    btnOkeCrop.addEventListener('click', function () {
        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            width: 400,
            height: 400,
            imageSmoothingQuality: 'high',
        });

        // Pratinjau menggantikan inisial atau foto lama
        previewAvatar.src = canvas.toDataURL('image/jpeg', 0.9);
        previewAvatar.hidden = false;

        // Masukkan hasil crop ke <input id="foto"> agar langsung terkirim saat profil disimpan
        canvas.toBlob(function (blob) {
            const fileHasilCrop = new File([blob], 'foto-profil.jpg', { type: 'image/jpeg' });
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(fileHasilCrop);
            inputFoto.files = dataTransfer.files;

            sudahDiOke = true;
            btnAturUlang.hidden = false;
            statusFoto.textContent = 'Foto baru siap. Simpan profil untuk memakainya.';
            modalCrop.hide();
        }, 'image/jpeg', 0.9);
    });
});
</script>
@endpush
