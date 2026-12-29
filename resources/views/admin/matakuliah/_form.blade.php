<div class="form-grid">
    @include('partials.form.input', ['nama' => 'nama_mk', 'label' => 'Nama mata kuliah', 'nilai' => $matakuliah->nama_mk ?? '', 'contoh' => 'Contoh: Pemrograman Web', 'wajib' => true, 'penuh' => true])
    @include('partials.form.input', ['nama' => 'kode_mk', 'label' => 'Kode mata kuliah', 'nilai' => $matakuliah->kode_mk ?? '', 'contoh' => 'Contoh: IF101', 'wajib' => true, 'atribut' => 'maxlength="20"'])
    @include('partials.form.pilih', ['nama' => 'prodi_id', 'label' => 'Program studi', 'opsi' => $prodis->mapWithKeys(fn ($p) => [$p->id => $p->nama_prodi . ' (' . $p->jenjang . ')']), 'nilai' => $matakuliah->prodi_id ?? '', 'kosong' => 'Pilih program studi', 'wajib' => true])
    @include('partials.form.pilih', ['nama' => 'dosen_id', 'label' => 'Dosen pengampu', 'opsi' => $dosens->mapWithKeys(fn ($d) => [$d->id => ($d->user->name ?? 'Tanpa nama') . ' (NIDN ' . $d->nidn . ')']), 'nilai' => $matakuliah->dosen_id ?? '', 'kosong' => 'Pilih dosen pengampu', 'wajib' => true, 'penuh' => true])
    @include('partials.form.input', ['nama' => 'sks', 'label' => 'Jumlah SKS', 'jenis' => 'number', 'nilai' => $matakuliah->sks ?? 3, 'wajib' => true, 'atribut' => 'min="1" max="6"'])
    @include('partials.form.input', ['nama' => 'semester', 'label' => 'Semester', 'jenis' => 'number', 'nilai' => $matakuliah->semester ?? 1, 'wajib' => true, 'atribut' => 'min="1" max="8"'])
</div>
