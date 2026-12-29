@php
    $hariKuliah = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $opsiMk = $mataKuliahs->mapWithKeys(fn ($mk) => [
        $mk->id => $mk->kode_mk . ' ' . $mk->nama_mk . ', ' . ($mk->dosen->user->name ?? 'belum ada dosen') . ' (' . ($mk->prodi->nama_prodi ?? 'tanpa prodi') . ')',
    ]);
@endphp
<div class="form-grid">
    @include('partials.form.pilih', ['nama' => 'mata_kuliah_id', 'label' => 'Mata kuliah dan dosen pengampu', 'opsi' => $opsiMk, 'nilai' => $jadwal->mata_kuliah_id ?? '', 'kosong' => 'Pilih mata kuliah', 'wajib' => true, 'penuh' => true])
    @include('partials.form.pilih', ['nama' => 'hari', 'label' => 'Hari', 'opsi' => array_combine($hariKuliah, $hariKuliah), 'nilai' => $jadwal->hari ?? '', 'kosong' => 'Pilih hari', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'jam_mulai', 'label' => 'Jam mulai', 'jenis' => 'time', 'nilai' => isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'jam_selesai', 'label' => 'Jam selesai', 'jenis' => 'time', 'nilai' => isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'ruang', 'label' => 'Ruang kuliah', 'nilai' => $jadwal->ruang ?? '', 'contoh' => 'Contoh: Lab Komputer 1', 'wajib' => true])
    @include('partials.form.input', ['nama' => 'tahun_akademik', 'label' => 'Tahun akademik', 'nilai' => $jadwal->tahun_akademik ?? '2026/2027 Ganjil', 'contoh' => 'Contoh: 2026/2027 Ganjil', 'wajib' => true])
</div>
