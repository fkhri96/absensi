@extends('layouts.app')

@php
    $pengaturan  = \App\Models\PengaturanLokasi::first();
    $durasiDetik = $pengaturan->durasi_qr ?? 60;
    $autoRefresh = $pengaturan->refresh_otomatis ?? true;
    $dibuka      = $sesi->status === 'buka';
    $urlScan     = route('mahasiswa.absensi.scan_langsung', ['token' => $sesi->token_qr ?? 'KOSONG']);
    $namaStatus  = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'];
@endphp

@section('title', 'QR presensi')
@section('page_title', $sesi->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah')
@section('page_subtitle', 'Pertemuan ke-' . $sesi->pertemuan_ke . ', ' . \Carbon\Carbon::parse($sesi->tanggal)->translatedFormat('l, d F Y') . ', ' . ($sesi->jadwal->ruang ?? ''))
@section('page_actions')
    <a href="{{ route('dosen.absensi.index') }}" class="btn-ghost">Semua sesi</a>
    <a href="{{ route('dosen.absensi.manual', ['sesi_id' => $sesi->id]) }}" class="btn-soft">Koreksi manual</a>
@endsection

@push('styles')
<style>
    .sesi-grid { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 6fr); gap: 24px; align-items: start; }
    .sesi-qr { text-align: center; }
    .sesi-grid > .ui-card { margin-top: 0; }
    .sesi-qr .qr-pad { display: block; width: min(420px, 100%); margin: 18px auto 12px; }
    .sesi-qr .qr-pad img { display: block; width: 100%; height: auto; aspect-ratio: 1; }
    [data-theme="light"] .sesi-qr .qr-pad { border: 1px solid var(--line); }
    .token { margin: 18px 0; }
    .token span { display: block; color: var(--muted); font-size: .82rem; }
    .token strong { display: block; margin-top: 2px; color: var(--text); font-size: 1.5rem; font-weight: 700; user-select: all; overflow-wrap: anywhere; font-variant-numeric: tabular-nums; }
    @media (max-width: 1099.98px) { .sesi-grid { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@section('content')
<div class="sesi-grid">
    <section class="ui-card sesi-qr" aria-label="Kode QR">
        <span class="status-pill {{ $dibuka ? 's-hadir' : '' }}">{{ $dibuka ? 'Sesi dibuka' : 'Sesi ditutup' }}</span>

        @if($dibuka)
            <div>
                <div class="qr-pad">
                    <img id="img-qr-dosen" width="300" height="300"
                         src="https://api.qrserver.com/v1/create-qr-code/?size=480x480&margin=0&ecc=L&data={{ urlencode($urlScan) }}"
                         alt="QR presensi pertemuan ke-{{ $sesi->pertemuan_ke }}">
                </div>
            </div>
            @if($autoRefresh)
                <p class="card-sub">QR berganti dalam <strong class="tnum" id="qr-countdown">{{ $durasiDetik }}</strong> detik</p>
            @endif
            <div class="token">
                <span>Kode untuk mahasiswa yang tidak bisa scan</span>
                <strong id="teks-token-manual">{{ $sesi->token_qr ?? '-' }}</strong>
            </div>
        @else
            <div class="empty-state my-4">
                <i class="bi bi-qr-code" aria-hidden="true"></i>
                <strong>QR tidak aktif</strong>
                <p>Mahasiswa tidak bisa mencatat kehadiran sampai sesi ini dibuka lagi.</p>
            </div>
        @endif

        <form action="{{ route('dosen.absensi.toggle', $sesi->id) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="{{ $dibuka ? 'btn-danger-soft' : 'btn-brand' }} w-100">{{ $dibuka ? 'Tutup sesi' : 'Buka lagi sesi ini' }}</button>
        </form>
    </section>

    <section class="ui-card" aria-labelledby="judul-tercatat">
        <div class="section-bar">
            <div>
                <h2 id="judul-tercatat">Mahasiswa tercatat (<span id="jumlah-hadir">{{ $sesi->absensis->count() }}</span>)</h2>
                @if($dibuka)<p id="status-segar">Diperbarui otomatis tiap 4 detik</p>@endif
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-stack">
                <thead><tr><th>Mahasiswa</th><th>Waktu</th><th>Status</th></tr></thead>
                <tbody id="tbody-absensi">
                    @forelse($sesi->absensis->sortByDesc('created_at') as $absen)
                        <tr>
                            <td><strong>{{ $absen->mahasiswa->user->name ?? '-' }}</strong> <span class="subnama kode">{{ $absen->mahasiswa->nim ?? '' }}</span></td>
                            <td data-label="Waktu" class="kode">{{ $absen->created_at?->format('H:i:s') ?? '-' }}</td>
                            <td data-label="Status"><span class="status-pill s-{{ $absen->status }}">{{ $namaStatus[$absen->status] ?? $absen->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3">
                            @include('partials.form.kosong', ['ikon' => 'bi-people', 'judul' => 'Belum ada yang tercatat', 'isi' => $dibuka ? 'Nama muncul di sini begitu mahasiswa berhasil scan.' : 'Sesi ini ditutup tanpa catatan kehadiran.'])
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

@if($dibuka)
@push('scripts')
<script>
    (function () {
        const img       = document.getElementById('img-qr-dosen');
        const token     = document.getElementById('teks-token-manual');
        const hitung    = document.getElementById('qr-countdown');
        const status    = document.getElementById('status-segar');
        const dasarUrl  = @json(url('/mahasiswa/absensi/scan-langsung')) + '/';
        const interval  = {{ (int) $durasiDetik }};
        const otomatis  = {{ $autoRefresh ? 'true' : 'false' }};
        let sisa = interval;

        async function mintaTokenBaru() {
            try {
                const res = await fetch(@json(route('dosen.absensi.refresh_token', $sesi->id)), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.status === 'ok' && data.token) {
                    token.textContent = data.token;
                    img.src = 'https://api.qrserver.com/v1/create-qr-code/?size=480x480&margin=0&ecc=L&data='
                        + encodeURIComponent(dasarUrl + encodeURIComponent(data.token));
                }
            } catch (err) { /* dicoba lagi pada putaran berikutnya */ }
        }

        async function segarkanDaftar() {
            try {
                const res = await fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error(res.status);
                const doc = new DOMParser().parseFromString(await res.text(), 'text/html');
                const isi = doc.getElementById('tbody-absensi');
                const jumlah = doc.getElementById('jumlah-hadir');
                if (isi) document.getElementById('tbody-absensi').innerHTML = isi.innerHTML;
                if (jumlah) document.getElementById('jumlah-hadir').textContent = jumlah.textContent;
                status.textContent = 'Diperbarui otomatis tiap 4 detik';
            } catch (err) {
                status.textContent = 'Daftar gagal diperbarui, mencoba lagi. Periksa koneksi internet.';
            }
        }

        if (otomatis && hitung) {
            setInterval(function () {
                sisa--;
                if (sisa <= 0) { sisa = interval; mintaTokenBaru(); }
                hitung.textContent = sisa;
            }, 1000);
        }
        setInterval(segarkanDaftar, 4000);
    })();
</script>
@endpush
@endif
