<div class="form-grid">
    @include('partials.form.input', ['nama' => 'kode_fakultas', 'label' => 'Kode fakultas', 'nilai' => $fakultas->kode_fakultas ?? '', 'contoh' => 'Contoh: FT', 'wajib' => true, 'atribut' => 'maxlength="20"'])
    @include('partials.form.input', ['nama' => 'nama_fakultas', 'label' => 'Nama fakultas', 'nilai' => $fakultas->nama_fakultas ?? '', 'contoh' => 'Contoh: Fakultas Teknik', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'dekan', 'label' => 'Nama dekan', 'nilai' => $fakultas->dekan ?? '', 'penuh' => true])
</div>
