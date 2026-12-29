<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jadwal;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\PengaturanLokasi;
use App\Models\Prodi;
use App\Models\SesiAbsensi;
use App\Services\JadwalHarian;
use App\Services\RekapKehadiran;

class DashboardController extends Controller
{
    public function index()
    {
        $awalBulan = now()->startOfMonth();

        // Kehadiran per prodi bulan berjalan, dijumlahkan dari rekap per mata kuliah
        $rekap  = RekapKehadiran::mataKuliah(null, $awalBulan);
        $prodis = Prodi::orderBy('nama_prodi')->get()->keyBy('id');
        $perProdi = MataKuliah::whereIn('id', $rekap->keys())
            ->get(['id', 'prodi_id'])
            ->groupBy('prodi_id')
            ->map(function ($daftar, $prodiId) use ($rekap, $prodis) {
                $hadir      = $daftar->sum(fn ($mk) => $rekap[$mk->id]->hadir);
                $seharusnya = $daftar->sum(fn ($mk) => $rekap[$mk->id]->seharusnya);

                return (object) [
                    'nilai' => $seharusnya > 0 ? round($hadir / $seharusnya * 100, 1) : null,
                    'label' => $prodis[$prodiId]->nama_prodi ?? 'Tanpa prodi',
                    'rinci' => number_format($hadir, 0, ',', '.') . ' hadir dari ' . number_format($seharusnya, 0, ',', '.') . ' presensi seharusnya',
                ];
            })
            ->filter(fn ($p) => $p->nilai !== null)
            ->sortByDesc('nilai')
            ->take(6)
            ->values();

        $statusBulanIni = Absensi::whereHas('sesiAbsensi', fn ($q) => $q->whereDate('tanggal', '>=', $awalBulan))
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $jadwalHariIni = JadwalHarian::ambil();
        $totalMatkul   = MataKuliah::count();

        return view('admin.dashboard', [
            'master' => [
                'fakultas'   => Fakultas::count(),
                'prodi'      => $prodis->count(),
                'dosen'      => Dosen::count(),
                'mahasiswa'  => Mahasiswa::count(),
                'matakuliah' => $totalMatkul,
                'jadwal'     => Jadwal::count(),
            ],
            'sesiAktif'        => SesiAbsensi::where('status', 'buka')->count(),
            'hadirHariIni'     => Absensi::where('status', 'hadir')
                ->whereHas('sesiAbsensi', fn ($q) => $q->whereDate('tanggal', today()))
                ->count(),
            'lokasi'           => PengaturanLokasi::first(),
            'perProdi'         => $perProdi,
            'statusBulanIni'   => $statusBulanIni,
            'totalMatkul'      => $totalMatkul,
            'matkulTerjadwal'  => Jadwal::distinct()->count('mata_kuliah_id'),
            'jadwalHariIni'    => $jadwalHariIni,
            'sesiTerbaru'      => SesiAbsensi::with('jadwal.mataKuliah.dosen.user')
                ->withCount(['absensis as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
                ->latest()
                ->take(4)
                ->get(),
            'aktivitasTerbaru' => Absensi::with(['mahasiswa.user', 'sesiAbsensi.jadwal.mataKuliah'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
