@php $ubah = isset($dosen); @endphp
<div class="form-grid">
    @include('partials.form.input', ['nama' => 'name', 'label' => 'Nama lengkap dan gelar', 'nilai' => $dosen->user->name ?? '', 'wajib' => true, 'penuh' => true])
    @include('partials.form.input', ['nama' => 'nidn', 'label' => 'NIDN', 'nilai' => $dosen->nidn ?? '', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'nip', 'label' => 'NIP', 'nilai' => $dosen->nip ?? '', 'atribut' => 'maxlength="30"'])
    @include('partials.form.input', ['nama' => 'email', 'label' => 'Email untuk masuk', 'jenis' => 'email', 'nilai' => $dosen->user->email ?? '', 'wajib' => true, 'atribut' => 'autocomplete="off"'])
    @include('partials.form.input', ['nama' => 'password', 'label' => $ubah ? 'Kata sandi baru' : 'Kata sandi', 'jenis' => 'password', 'wajib' => !$ubah, 'bantu' => $ubah ? 'Kosongkan bila tidak ingin mengganti kata sandi.' : 'Minimal 6 karakter.', 'atribut' => 'minlength="6" autocomplete="new-password"'])
    @include('partials.form.pilih', ['nama' => 'fakultas_id', 'label' => 'Fakultas', 'opsi' => $fakultasList->pluck('nama_fakultas', 'id'), 'nilai' => $dosen->fakultas_id ?? '', 'kosong' => 'Belum ditentukan'])
    @include('partials.form.input', ['nama' => 'jabatan_fungsional', 'label' => 'Jabatan fungsional', 'nilai' => $dosen->jabatan_fungsional ?? '', 'contoh' => 'Contoh: Lektor'])
    @include('partials.form.input', ['nama' => 'no_hp', 'label' => 'No. HP', 'jenis' => 'tel', 'nilai' => $dosen->no_hp ?? '', 'atribut' => 'maxlength="20"'])
</div>
