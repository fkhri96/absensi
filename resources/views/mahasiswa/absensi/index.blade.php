@extends('layouts.app')

@section('title', 'Scan QR Absensi')
@section('page_title', 'Scan QR absensi')
@section('page_subtitle', 'Arahkan kamera ke QR di layar dosen. Kehadiran tersimpan sendiri begitu QR terbaca.')
@section('role', 'mahasiswa')

@push('styles')
<style>
    .pindai { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(280px, 1fr); gap: 24px; align-items: start; max-width: 1040px; }
    .pindai .ui-card + .ui-card { margin-top: 0; }
    .kamera { position: relative; width: 100%; max-width: 480px; aspect-ratio: 1; margin: 18px auto; border-radius: var(--radius-lg); background: #111524; overflow: hidden; }
    .kamera video { width: 100%; height: 100%; object-fit: cover; }
    .kamera svg { position: absolute; inset: 14%; width: 72%; height: 72%; color: #fff; pointer-events: none; }
    .pindai-status { margin: 0; color: var(--text-secondary); font-size: .92rem; font-weight: 600; text-align: center; }
    .pindai-status[data-keadaan="berhasil"] { color: var(--st-hadir); }
    .pindai-status[data-keadaan="gagal"] { color: var(--st-alpha); }
    .pindai-lokasi { display: flex; align-items: flex-start; justify-content: center; gap: 8px; margin: 8px 0 0; color: var(--muted); font-size: .84rem; }
    .cadangan h2 { margin: 0 0 6px; font-size: 1.02rem; }
    .cadangan > p { margin: 0 0 16px; color: var(--muted); font-size: .88rem; }
    .cadangan section + section { margin-top: 24px; padding-top: 24px; border-top: 1px solid var(--line); }
    .kode-baris { display: flex; flex-wrap: wrap; gap: 10px; }
    .kode-baris .form-control { flex: 1 1 180px; min-width: 0; }
    @media (max-width: 991.98px) { .pindai { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@section('content')
<div class="pindai">
    <section class="ui-card" aria-label="Kamera pemindai">
        <div class="pill-group justify-content-center" role="group" aria-label="Pilih kamera">
            <button type="button" id="btn-cam-back" class="pill-filter" aria-pressed="true">Kamera belakang</button>
            <button type="button" id="btn-cam-front" class="pill-filter" aria-pressed="false">Kamera depan</button>
        </div>

        <div class="kamera">
            <video id="camera-video" playsinline autoplay muted aria-label="Tampilan kamera"></video>
            <canvas id="scan-canvas" hidden></canvas>
            <svg viewBox="0 0 92 92" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M4 18v-8a6 6 0 0 1 6-6h8M74 4h8a6 6 0 0 1 6 6v8M88 74v8a6 6 0 0 1-6 6h-8M18 88h-8a6 6 0 0 1-6-6v-8"/></svg>
        </div>

        <p id="status-kamera" class="pindai-status" role="status">Menyalakan kamera...</p>
        <p class="pindai-lokasi"><i class="bi bi-geo-alt" aria-hidden="true"></i> <span id="status-gps">Membaca lokasi perangkat...</span></p>

        <form id="form-scan-qr" action="{{ route('mahasiswa.absensi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="token_qr" id="input-token-qr">
            <input type="hidden" name="latitude" id="input-latitude">
            <input type="hidden" name="longitude" id="input-longitude">
        </form>
    </section>

    <div class="ui-card cadangan">
        <section aria-labelledby="judul-kode">
            <h2 id="judul-kode">Ketik kode sesi</h2>
            <p id="kode-bantu">Pakai cara ini kalau kamera tidak bisa membaca QR. Kodenya ada di layar dosen.</p>
            <form action="{{ route('mahasiswa.absensi.store') }}" method="POST">
                @csrf
                <input type="hidden" name="latitude" id="manual-latitude">
                <input type="hidden" name="longitude" id="manual-longitude">
                <label for="token_manual" class="form-label">Kode sesi</label>
                <div class="kode-baris">
                    <input type="text" id="token_manual" name="token_qr" class="form-control" aria-describedby="kode-bantu" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
                    <button type="submit" class="btn-brand">Catat hadir</button>
                </div>
            </form>
        </section>

        <section aria-labelledby="judul-foto">
            <h2 id="judul-foto">Baca QR dari foto</h2>
            <p>Ambil foto layar dosen, atau pilih foto QR yang sudah ada di ponselmu.</p>
            <label for="qr-input-file" class="form-label">Foto QR</label>
            <input type="file" id="qr-input-file" class="form-control" accept="image/*" capture="environment">
            <p id="status-upload-qr" class="pindai-status text-start mt-2" role="status"></p>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const video = document.getElementById('camera-video');
    const canvas = document.getElementById('scan-canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    const statusText = document.getElementById('status-kamera');
    const statusGps = document.getElementById('status-gps');
    const btnCamBack = document.getElementById('btn-cam-back');
    const btnCamFront = document.getElementById('btn-cam-front');
    const formScan = document.getElementById('form-scan-qr');
    const inputToken = document.getElementById('input-token-qr');
    const fileInput = document.getElementById('qr-input-file');
    const statusUpload = document.getElementById('status-upload-qr');

    let currentStream = null;
    let scanTimer = null;
    let sudahTerbaca = false;

    function tulisStatus(el, teks, keadaan) {
        el.textContent = teks;
        el.dataset.keadaan = keadaan || '';
    }

    // 1. Lokasi perangkat, dikirim bersama presensi
    if (navigator.geolocation) {
        navigator.geolocation.watchPosition(
            (pos) => {
                ['input', 'manual'].forEach((awalan) => {
                    document.getElementById(awalan + '-latitude').value = pos.coords.latitude;
                    document.getElementById(awalan + '-longitude').value = pos.coords.longitude;
                });
                statusGps.textContent = 'Lokasi terbaca (' + pos.coords.latitude.toFixed(5) + ', ' + pos.coords.longitude.toFixed(5) + ')';
            },
            () => { statusGps.textContent = 'Lokasi tidak terbaca. Aktifkan GPS dan izinkan akses lokasi di browser.'; },
            { enableHighAccuracy: true, maximumAge: 10000 }
        );
    } else {
        statusGps.textContent = 'Browser ini tidak mendukung pembacaan lokasi.';
    }

    function submitHasilScan(rawText) {
        if (sudahTerbaca || !rawText) return;
        sudahTerbaca = true;

        if (navigator.vibrate) navigator.vibrate(200);
        if (scanTimer) clearInterval(scanTimer);

        // Hasil scan bisa berupa URL penuh, controller yang mengambil tokennya
        inputToken.value = rawText.trim();
        tulisStatus(statusText, 'QR terbaca, menyimpan kehadiran...', 'berhasil');

        setTimeout(() => formScan.submit(), 100);
    }

    // 2. Pemindai bawaan browser (BarcodeDetector), dengan jsQR sebagai cadangan
    async function mulaiPemindaian() {
        if (scanTimer) clearInterval(scanTimer);

        let nativeDetector = null;
        if ('BarcodeDetector' in window) {
            try {
                nativeDetector = new BarcodeDetector({ formats: ['qr_code'] });
            } catch (e) {}
        }

        scanTimer = setInterval(async () => {
            if (sudahTerbaca || video.readyState !== video.HAVE_ENOUGH_DATA) return;

            if (nativeDetector) {
                try {
                    const barcodes = await nativeDetector.detect(video);
                    if (barcodes.length > 0 && barcodes[0].rawValue) {
                        submitHasilScan(barcodes[0].rawValue);
                        return;
                    }
                } catch (e) {}
            }

            const w = 500;
            const h = Math.round(video.videoHeight * (w / video.videoWidth));
            canvas.width = w;
            canvas.height = h;
            ctx.drawImage(video, 0, 0, w, h);

            const imageData = ctx.getImageData(0, 0, w, h);
            const code = jsQR(imageData.data, w, h, { inversionAttempts: "attemptBoth" });
            if (code && code.data) {
                submitHasilScan(code.data);
            }
        }, 150);
    }

    // 3. Kamera depan dan belakang
    async function bukaKamera(mode = "environment") {
        btnCamBack.setAttribute('aria-pressed', mode === "environment");
        btnCamFront.setAttribute('aria-pressed', mode === "user");
        video.style.transform = (mode === "user") ? "scaleX(-1)" : "scaleX(1)";

        if (currentStream) {
            currentStream.getTracks().forEach(t => t.stop());
        }

        tulisStatus(statusText, 'Menyalakan kamera...');

        try {
            currentStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: { ideal: mode }, width: { ideal: 1280 }, height: { ideal: 720 } },
                audio: false
            });
            video.srcObject = currentStream;
            await video.play();

            tulisStatus(statusText, (mode === "environment" ? "Kamera belakang" : "Kamera depan") + " aktif, arahkan ke QR.");
            mulaiPemindaian();
        } catch (err) {
            if (mode === "environment") {
                bukaKamera("user");
            } else {
                tulisStatus(statusText, 'Kamera tidak bisa dibuka. Izinkan akses kamera di browser, atau ketik kode sesi.', 'gagal');
            }
        }
    }

    btnCamBack.addEventListener('click', () => bukaKamera("environment"));
    btnCamFront.addEventListener('click', () => bukaKamera("user"));
    bukaKamera("environment");

    // 4. Baca QR dari foto
    fileInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;

        tulisStatus(statusUpload, 'Membaca QR dari foto...');
        const img = new Image();
        img.onload = function () {
            const maxDim = 900;
            let w = img.width, h = img.height;
            if (w > maxDim || h > maxDim) {
                if (w > h) { h = Math.round(h * maxDim / w); w = maxDim; }
                else { w = Math.round(w * maxDim / h); h = maxDim; }
            }
            canvas.width = w;
            canvas.height = h;
            ctx.drawImage(img, 0, 0, w, h);

            const imageData = ctx.getImageData(0, 0, w, h);
            const code = jsQR(imageData.data, w, h, { inversionAttempts: "attemptBoth" });
            if (code && code.data) {
                submitHasilScan(code.data);
            } else {
                tulisStatus(statusUpload, 'QR tidak terbaca. Coba foto yang lebih dekat dan tidak buram.', 'gagal');
                fileInput.value = '';
            }
        };
        img.onerror = function () {
            tulisStatus(statusUpload, 'File ini bukan foto yang bisa dibuka.', 'gagal');
            fileInput.value = '';
        };
        img.src = URL.createObjectURL(file);
    });
});
</script>
@endpush
