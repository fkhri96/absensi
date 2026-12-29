@php $ubah = isset($mahasiswa); @endphp
<div class="form-grid">
    @include('partials.form.input', ['nama' => 'name', 'label' => 'Nama lengkap', 'nilai' => $mahasiswa->user->name ?? '', 'wajib' => true, 'penuh' => true])
    @include('partials.form.input', ['nama' => 'nim', 'label' => 'NIM', 'nilai' => $mahasiswa->nim ?? '', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'angkatan', 'label' => 'Angkatan', 'jenis' => 'number', 'nilai' => $mahasiswa->angkatan ?? date('Y'), 'wajib' => true, 'atribut' => 'min="1900" max="2100" inputmode="numeric"'])
    @include('partials.form.input', ['nama' => 'email', 'label' => 'Email untuk masuk', 'jenis' => 'email', 'nilai' => $mahasiswa->user->email ?? '', 'wajib' => true, 'atribut' => 'autocomplete="off"'])
    @include('partials.form.input', ['nama' => 'password', 'label' => $ubah ? 'Kata sandi baru' : 'Kata sandi', 'jenis' => 'password', 'wajib' => !$ubah, 'bantu' => $ubah ? 'Kosongkan bila tidak ingin mengganti kata sandi.' : 'Minimal 6 karakter.', 'atribut' => 'minlength="6" autocomplete="new-password"'])
    @include('partials.form.pilih', ['nama' => 'prodi_id', 'label' => 'Program studi', 'opsi' => $prodis->mapWithKeys(fn ($p) => [$p->id => $p->nama_prodi . ' (' . $p->jenjang . ')']), 'nilai' => $mahasiswa->prodi_id ?? '', 'kosong' => 'Belum ditentukan'])
    @include('partials.form.pilih', ['nama' => 'jenis_kelamin', 'label' => 'Jenis kelamin', 'opsi' => ['L' => 'Laki-laki', 'P' => 'Perempuan'], 'nilai' => $mahasiswa->jenis_kelamin ?? '', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'no_hp', 'label' => 'No. HP', 'jenis' => 'tel', 'nilai' => $mahasiswa->no_hp ?? '', 'atribut' => 'maxlength="20"'])
    @include('partials.form.input', ['nama' => 'alamat', 'label' => 'Alamat', 'nilai' => $mahasiswa->alamat ?? ''])
</div>
