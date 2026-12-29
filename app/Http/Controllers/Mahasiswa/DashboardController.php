<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PengaturanLokasi;
use App\Models\Perizinan;
use App\Models\SesiAbsensi;
use App\Services\JadwalHarian;
use App\Services\PengaturanSistem;
use App\Services\RekapKehadiran;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function index()
    {
        $user      = auth()->user();
        $mahasiswa = Mahasiswa::with('prodi')->where('user_id', $user->id)->first();
        $lokasi    = PengaturanLokasi::first();

        if (!$mahasiswa) {
            return view('mahasiswa.dashboard', [
                'mahasiswa'     => null,
                'lokasi'        => $lokasi,
                'batas'         => PengaturanSistem::minimalKehadiran(),
                'jadwalHariIni' => collect(),
                'sesiTerbuka'   => collect(),
                'persentase'    => null,
                'totalSesi'     => 0,
                'perBulan'      => collect(),
                'perMataKuliah' => collect(),
                'pengampu'      => collect(),
                'aktivitas'     => collect(),
            ]);
        }

        $sudahAbsen = Absensi::where('mahasiswa_id', $mahasiswa->id)->pluck('sesi_absensi_id');

        // Hanya sesi milik prodi mahasiswa yang belum diisi, sesi prodi lain ditolak saat scan
        $sesiTerbuka = SesiAbsensi::with('jadwal.mataKuliah')
            ->where('status', 'buka')
            ->whereHas('jadwal.mataKuliah', fn ($q) => $q->where('prodi_id', $mahasiswa->prodi_id))
            ->whereNotIn('id', $sudahAbsen)
            ->latest()
            ->get();

        $rekap = RekapKehadiran::mahasiswa($mahasiswa);

        $perBulan = $rekap
            ->groupBy(fn ($b) => substr($b->tanggal, 0, 7))
            ->sortKeys()
            ->take(-6)
            ->map(fn ($baris, $bulan) => (object) [
                'nilai' => RekapKehadiran::persen($baris),
                'label' => Carbon::parse($bulan . '-01')->translatedFormat('M Y'),
                'rinci' => $baris->where('status', 'hadir')->count() . '/' . $baris->count() . ' sesi',
            ])
            ->values();

        $perMataKuliah = $rekap
            ->groupBy('mk_id')
            ->map(fn ($baris) => (object) [
                'nilai' => RekapKehadiran::persen($baris),
                'label' => $baris->first()->nama_mk,
                'rinci' => $baris->where('status', 'hadir')->count() . ' dari ' . $baris->count() . ' sesi',
            ])
            ->sortBy('nilai')
            ->take(6)
            ->values();

        $pengampu = MataKuliah::with('dosen.user')
            ->where('prodi_id', $mahasiswa->prodi_id)
            ->whereNotNull('dosen_id')
            ->orderBy('nama_mk')
            ->get()
            ->groupBy('dosen_id')
            ->take(4)
            ->map(fn ($daftar) => (object) [
                'user'       => $daftar->first()->dosen?->user,
                'mataKuliah' => $daftar->pluck('nama_mk')->join(', '),
            ])
            ->filter(fn ($p) => $p->user)
            ->values();

        return view('mahasiswa.dashboard', [
            'mahasiswa'     => $mahasiswa,
            'lokasi'        => $lokasi,
            'batas'         => PengaturanSistem::minimalKehadiran(),
            'jadwalHariIni' => JadwalHarian::ambil(
                fn ($q) => $q->whereHas('mataKuliah', fn ($mk) => $mk->where('prodi_id', $mahasiswa->prodi_id))
            ),
            'sesiTerbuka'   => $sesiTerbuka,
            'persentase'    => RekapKehadiran::persen($rekap),
            'totalSesi'     => $rekap->count(),
            'perBulan'      => $perBulan,
            'perMataKuliah' => $perMataKuliah,
            'pengampu'      => $pengampu,
            'aktivitas'     => $this->aktivitas($mahasiswa, 4),
        ]);
    }

    public function notifikasi()
    {
        $mahasiswa = Mahasiswa::where('user_id', auth()->id())->first();

        return view('mahasiswa.notifikasi.index', [
            'aktivitas' => $mahasiswa ? $this->aktivitas($mahasiswa, 30) : collect(),
        ]);
    }

    /** Sesi yang baru dibuka, hasil pengajuan izin, dan catatan kehadiran, terbaru di atas. */
    private function aktivitas(Mahasiswa $mahasiswa, int $batas): Collection
    {
        $sesi = SesiAbsensi::with('jadwal.mataKuliah')
            ->where('status', 'buka')
            ->whereHas('jadwal.mataKuliah', fn ($q) => $q->where('prodi_id', $mahasiswa->prodi_id))
            ->whereDoesntHave('absensis', fn ($q) => $q->where('mahasiswa_id', $mahasiswa->id))
            ->latest()
            ->take($batas)
            ->get()
            ->map(fn ($s) => (object) [
                'jenis' => 'sesi',
                'judul' => 'Sesi dibuka: ' . ($s->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah'),
                'isi'   => 'Pertemuan ke-' . $s->pertemuan_ke . '. Scan QR di kelas untuk mencatat kehadiran.',
                'waktu' => $s->created_at,
                'url'   => route('mahasiswa.absensi.index'),
            ]);

        $izin = Perizinan::with('jadwal.mataKuliah')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest('updated_at')
            ->take($batas)
            ->get()
            ->map(fn ($p) => (object) [
                'jenis' => $p->status === 'pending' ? 'menunggu' : $p->status,
                'judul' => 'Pengajuan ' . $p->jenis . ' ' . ($p->status === 'pending' ? 'menunggu persetujuan' : $p->status),
                'isi'   => ($p->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah') . ', ' . Carbon::parse($p->tanggal)->translatedFormat('d F Y') . '.',
                'waktu' => $p->updated_at,
                'url'   => route('mahasiswa.izin.index'),
            ]);

        $absen = Absensi::with('sesiAbsensi.jadwal.mataKuliah')
            ->where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->take($batas)
            ->get()
            ->map(fn ($a) => (object) [
                'jenis' => $a->status,
                'judul' => 'Tercatat ' . $a->status . ': ' . ($a->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? 'Mata kuliah'),
                'isi'   => 'Pertemuan ke-' . ($a->sesiAbsensi->pertemuan_ke ?? '-') . '.',
                'waktu' => $a->created_at,
                'url'   => route('mahasiswa.riwayat.index'),
            ]);

        return $sesi->toBase()->concat($izin)->concat($absen)->sortByDesc('waktu')->take($batas)->values();
    }
}
