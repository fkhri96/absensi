@extends('layouts.app')

@section('title', 'Pengaturan QR')
@section('page_title', 'Pengaturan QR dan lokasi')
@section('page_subtitle', 'Tentukan titik kampus dan seberapa jauh mahasiswa boleh berada saat melakukan presensi.')

@section('content')
@php
    $radiusKm   = $setting ? $setting->radius_meter / 1000 : 1;
    $radiusTeks = rtrim(rtrim(number_format($radiusKm, 2, ',', ''), '0'), ',');
    $wajib      = (bool) ($setting->wajib_gps ?? false);
    $adaTitik   = $setting && ((float) $setting->latitude || (float) $setting->longitude);
@endphp

<div class="grid-dua">
    <form action="{{ route('admin.qr.update') }}" method="POST" class="ui-card">
        @csrf
        @method('PUT')

        <div class="section-bar">
            <h2>Lokasi kampus</h2>
            <button type="button" id="btn-lokasi-terkini" class="pill-filter">
                <i class="bi bi-crosshair" aria-hidden="true"></i> <span>Pakai lokasi saya sekarang</span>
            </button>
        </div>

        <div class="form-grid">
            @include('partials.form.input', ['nama' => 'latitude', 'label' => 'Latitude', 'nilai' => $setting->latitude ?? '', 'contoh' => 'Contoh: -7.536064', 'wajib' => true, 'atribut' => 'inputmode="text"'])
            @include('partials.form.input', ['nama' => 'longitude', 'label' => 'Longitude', 'nilai' => $setting->longitude ?? '', 'contoh' => 'Contoh: 110.602050', 'wajib' => true, 'atribut' => 'inputmode="text"'])
        </div>
        <p id="info-gps-admin" class="form-text mt-2 mb-4" aria-live="polite"></p>

        <div class="form-grid">
            @include('partials.form.input', ['nama' => 'radius_km', 'label' => 'Radius maksimal (km)', 'jenis' => 'number', 'nilai' => max(1, $radiusKm), 'wajib' => true, 'bantu' => 'Antara 1 dan 20 km dari titik kampus.', 'atribut' => 'min="1" max="20" step="0.1"'])
        </div>

        <div class="form-check form-switch mt-4">
            <input class="form-check-input" type="checkbox" role="switch" id="wajib_lokasi" name="wajib_lokasi" value="1" @checked(old('wajib_lokasi', $errors->any() ? false : $wajib))>
            <label class="form-check-label ps-1" for="wajib_lokasi" style="color: var(--text); font-weight: 600;">Wajibkan mahasiswa berada di dalam radius</label>
        </div>

        <div class="form-kaki">
            <button type="submit" class="btn-brand">Simpan pengaturan</button>
        </div>
    </form>

    <section class="ui-card">
        <div class="section-bar"><h2>Yang berlaku sekarang</h2></div>
        <dl class="def-list">
            <dt>Validasi lokasi</dt>
            <dd><span class="status-pill {{ $wajib ? 's-hadir' : '' }}">{{ $wajib ? 'Aktif' : 'Tidak aktif' }}</span></dd>
            <dt>Radius</dt>
            <dd class="tnum">{{ $setting ? $radiusTeks . ' km' : 'Belum diatur' }}</dd>
            <dt>Titik kampus</dt>
            <dd class="tnum">
                @if($adaTitik)
                    <a class="link-strong" href="https://www.google.com/maps?q={{ $setting->latitude }},{{ $setting->longitude }}" target="_blank" rel="noopener">Buka di Google Maps</a>
                @else
                    Belum diatur
                @endif
            </dd>
            <dt>Kode QR</dt>
            <dd>Berganti otomatis tiap {{ $setting->durasi_qr ?? 60 }} detik</dd>
        </dl>
    </section>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const tombol = document.getElementById('btn-lokasi-terkini');
        const teks   = tombol.querySelector('span');
        const lat    = document.getElementById('latitude');
        const lng    = document.getElementById('longitude');
        const info   = document.getElementById('info-gps-admin');

        function tulis(pesan, warna) {
            info.textContent = pesan;
            info.style.color = warna || '';
        }

        tombol.addEventListener('click', function () {
            if (!navigator.geolocation) {
                tulis('Browser ini tidak mendukung akses lokasi. Isi koordinat secara manual.', 'var(--st-alpha)');
                return;
            }
            tombol.disabled = true;
            teks.textContent = 'Mencari lokasi...';
            tulis('Menunggu lokasi dari perangkat...');

            const selesai = function () {
                tombol.disabled = false;
                teks.textContent = 'Pakai lokasi saya sekarang';
            };

            navigator.geolocation.getCurrentPosition(function (pos) {
                lat.value = pos.coords.latitude.toFixed(6);
                lng.value = pos.coords.longitude.toFixed(6);
                document.getElementById('wajib_lokasi').checked = true;
                tulis('Koordinat terisi dengan ketelitian sekitar ' + Math.round(pos.coords.accuracy) + ' m. Simpan untuk menerapkan.', 'var(--st-hadir)');
                selesai();
            }, function (err) {
                const pesan = {
                    1: 'Akses lokasi ditolak. Izinkan lokasi di browser, lalu coba lagi lewat HTTPS atau localhost.',
                    2: 'Lokasi tidak tersedia. Nyalakan GPS perangkat, lalu coba lagi.',
                    3: 'Pencarian lokasi terlalu lama. Coba lagi.'
                };
                tulis(pesan[err.code] || 'Lokasi gagal diambil. Coba lagi.', 'var(--st-alpha)');
                selesai();
            }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 });
        });
    })();
</script>
@endpush
