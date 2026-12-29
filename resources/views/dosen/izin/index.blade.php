@extends('layouts.app')

@section('title', 'Persetujuan Izin')
@section('page_title', 'Persetujuan izin')
@section('page_subtitle', 'Pengajuan izin dan sakit dari mahasiswa di mata kuliahmu.')

@push('styles')
<style>
    .izin-baris { flex-wrap: wrap; align-items: flex-start; padding: 18px 20px; scroll-margin-top: 16px; }
    .izin-baris:target { outline: 3px solid var(--focus); outline-offset: 2px; }
    .izin-baris .isi { flex: 1 1 280px; }
    .izin-baris .alasan { margin: 8px 0 0; color: var(--text-secondary); font-size: .9rem; line-height: 1.55; overflow-wrap: anywhere; }
    .izin-kanan { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    .izin-kanan form { margin: 0; }
    @media (max-width: 767.98px) {
        .izin-baris { display: grid; grid-template-columns: 44px minmax(0, 1fr); gap: 12px; padding: 16px; }
        .izin-kanan { grid-column: 1 / -1; }
        .izin-kanan:has(form) form { flex: 1; }
        .izin-kanan form .btn-kecil { width: 100%; }
    }
</style>
@endpush

@section('content')
@if($perizinans->isEmpty())
    <section class="ui-card">
        @include('partials.form.kosong', ['ikon' => 'bi-envelope-check', 'judul' => 'Belum ada pengajuan izin', 'isi' => 'Surat izin atau sakit yang dikirim mahasiswa akan muncul di sini.'])
    </section>
@else
    <ul class="row-list">
        @foreach($perizinans as $izin)
            @php $nama = $izin->mahasiswa->user->name ?? 'Mahasiswa'; @endphp
            <li class="row-card izin-baris" id="izin-{{ $izin->id }}">
                @include('partials.avatar', ['user' => $izin->mahasiswa?->user])
                <div class="isi">
                    <strong>{{ $nama }}</strong>
                    <span class="tnum">{{ $izin->mahasiswa->nim ?? '' }}</span>
                    <span>{{ $izin->jadwal->mataKuliah->nama_mk ?? '-' }}, {{ \Carbon\Carbon::parse($izin->tanggal)->translatedFormat('l, d F Y') }}</span>
                    <p class="alasan">{{ $izin->keterangan }}</p>
                </div>
                <div class="izin-kanan">
                    <span class="status-pill s-{{ $izin->jenis }}">{{ ucfirst($izin->jenis) }}</span>
                    @if($izin->bukti)
                        <a href="{{ asset('storage/' . $izin->bukti) }}" target="_blank" rel="noopener" class="btn-ghost btn-kecil"><i class="bi bi-paperclip" aria-hidden="true"></i> Buka surat</a>
                    @else
                        <span class="subnama">Tanpa lampiran</span>
                    @endif
                    @if($izin->status === 'pending')
                        <form action="{{ route('dosen.izin.update', $izin->id) }}" method="POST" class="form-izin" data-nama="{{ $nama }}" data-jenis="{{ $izin->jenis }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="ditolak">
                            <button type="submit" class="btn-danger-soft btn-kecil" aria-label="Tolak izin {{ $nama }}">Tolak</button>
                        </form>
                        <form action="{{ route('dosen.izin.update', $izin->id) }}" method="POST" class="form-izin" data-nama="{{ $nama }}" data-jenis="{{ $izin->jenis }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="disetujui">
                            <button type="submit" class="btn-brand btn-kecil" aria-label="Setujui izin {{ $nama }}">Setujui</button>
                        </form>
                    @else
                        <span class="status-pill {{ $izin->status === 'disetujui' ? 's-hadir' : 's-alpha' }}">{{ ucfirst($izin->status) }}</span>
                    @endif
                </div>
            </li>
        @endforeach
    </ul>
    <div class="halaman">{{ $perizinans->links() }}</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form.classList.contains('form-izin')) return;

        e.preventDefault();
        const setuju = form.elements.status.value === 'disetujui';
        Swal.fire({
            titleText: (setuju ? 'Setujui' : 'Tolak') + ' pengajuan ' + form.dataset.nama + '?',
            text: setuju
                ? 'Kehadirannya di sesi tanggal itu dicatat sebagai ' + form.dataset.jenis + '.'
                : 'Mahasiswa akan melihat pengajuannya ditolak.',
            icon: setuju ? 'question' : 'warning',
            showCancelButton: true,
            reverseButtons: true,
            confirmButtonColor: setuju ? '#3E54A0' : '#A31639',
            cancelButtonColor: '#5A6072',
            confirmButtonText: setuju ? 'Setujui' : 'Tolak',
            cancelButtonText: 'Batal'
        }).then((hasil) => { if (hasil.isConfirmed) form.submit(); });
    });
</script>
@endpush
