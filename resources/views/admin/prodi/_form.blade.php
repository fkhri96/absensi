<div class="form-grid">
    @include('partials.form.pilih', ['nama' => 'fakultas_id', 'label' => 'Fakultas', 'opsi' => $fakultasList->pluck('nama_fakultas', 'id'), 'nilai' => $prodi->fakultas_id ?? '', 'kosong' => 'Pilih fakultas', 'wajib' => true, 'penuh' => true])
    @include('partials.form.input', ['nama' => 'nama_prodi', 'label' => 'Nama program studi', 'nilai' => $prodi->nama_prodi ?? '', 'contoh' => 'Contoh: Teknik Informatika', 'wajib' => true, 'penuh' => true])
    @include('partials.form.input', ['nama' => 'kode_prodi', 'label' => 'Kode prodi', 'nilai' => $prodi->kode_prodi ?? '', 'contoh' => 'Contoh: TI', 'wajib' => true, 'atribut' => 'maxlength="20"'])
    @include('partials.form.pilih', ['nama' => 'jenjang', 'label' => 'Jenjang', 'opsi' => ['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1', 'S2' => 'S2'], 'nilai' => $prodi->jenjang ?? 'S1', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'kaprodi', 'label' => 'Ketua program studi', 'nilai' => $prodi->kaprodi ?? '', 'penuh' => true])
</div>
