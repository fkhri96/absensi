<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Perizinan;
use App\Models\SesiAbsensi;
use App\Services\JadwalHarian;
use App\Services\RekapKehadiran;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private const PERTEMUAN_SEMESTER = 16;

    public function index()
    {
        $dosen   = Dosen::where('user_id', auth()->id())->first();
        $dosenId = $dosen->id ?? 0;

        // Cakupan sama dengan halaman Sesi Absensi: jadwal yang ditugaskan langsung atau lewat mata kuliahnya
        $milikDosen = fn ($q) => $q->where(fn ($w) => $w
            ->where('dosen_id', $dosenId)
            ->orWhereHas('mataKuliah', fn ($mk) => $mk->where('dosen_id', $dosenId)));

        $jadwals     = Jadwal::with('mataKuliah')->where($milikDosen)->get();
        $jadwalIds   = $jadwals->pluck('id');
        $mataKuliahs = $jadwals->pluck('mataKuliah')->filter()->unique('id')->sortBy('nama_mk')->values();

        $sesiAktif = SesiAbsensi::with('jadwal.mataKuliah')
            ->withCount(['absensis as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
            ->whereIn('jadwal_id', $jadwalIds)
            ->where('status', 'buka')
            ->latest()
            ->get();

        $rekap = RekapKehadiran::mataKuliah($mataKuliahs->pluck('id'));

        // Pertemuan yang sudah dibuka, dibandingkan dengan 16 pertemuan per jadwal
        $pertemuan = SesiAbsensi::whereIn('jadwal_id', $jadwalIds)
            ->selectRaw('jadwal_id, count(distinct pertemuan_ke) as jumlah')
            ->groupBy('jadwal_id')
            ->pluck('jumlah', 'jadwal_id');

        // Kehadiran terendah di atas, kelas tanpa sesi yang ditutup di bawah
        $kelas = $mataKuliahs
            ->map(function ($mk) use ($jadwals, $pertemuan, $rekap, $dosenId) {
                $jadwalMk = $jadwals->where('mata_kuliah_id', $mk->id);

                return (object) [
                    'id'      => $mk->id,
                    'nama'    => $mk->nama_mk,
                    'kode'    => $mk->kode_mk,
                    'milik'   => $mk->dosen_id === $dosenId,
                    'persen'  => $rekap->get($mk->id)?->persen,
                    'selesai' => $jadwalMk->sum(fn ($j) => $pertemuan[$j->id] ?? 0),
                    'target'  => $jadwalMk->count() * self::PERTEMUAN_SEMESTER,
                ];
            })
            ->sortBy(fn ($k) => $k->persen ?? 101)
            ->values();

        $izinQuery = Perizinan::where('dosen_id', $dosenId)->where('status', 'pending');

        return view('dosen.dashboard', [
            'dosen'          => $dosen,
            'sesiAktif'      => $sesiAktif,
            'jadwalHariIni'  => JadwalHarian::ambil($milikDosen),
            'adaJadwal'      => $jadwals->isNotEmpty(),
            'kelas'          => $kelas,
            'jumlahIzin'     => (clone $izinQuery)->count(),
            'izinMenunggu'   => $izinQuery->with(['mahasiswa.user', 'jadwal.mataKuliah'])->latest()->take(4)->get(),
            'sesiTerbaru'    => SesiAbsensi::with('jadwal.mataKuliah')
                ->withCount(['absensis as hadir_count' => fn ($q) => $q->where('status', 'hadir')])
                ->whereIn('jadwal_id', $jadwalIds)
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }

    public function notifikasi(Request $request)
    {
        $dosen     = Dosen::where('user_id', auth()->id())->first();
        $matkulIds = $dosen ? $dosen->mataKuliahs()->pluck('id') : collect();
        $jadwalIds = Jadwal::whereIn('mata_kuliah_id', $matkulIds)->pluck('id');

        $hariMap = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];
        $hariIni = $hariMap[now()->format('l')] ?? 'Senin';

        $notifikasis = collect();

        // 1. Notifikasi Sesi Absensi yang Masih Terbuka
        $sesiTerbuka = SesiAbsensi::with('jadwal.mataKuliah')
            ->withCount('absensis')
            ->whereIn('jadwal_id', $jadwalIds)
            ->where('status', 'buka')
            ->latest()
            ->get();

        foreach ($sesiTerbuka as $sesi) {
            $namaMk = $sesi->jadwal->mataKuliah->nama_mk ?? 'Mata Kuliah';
            $notifikasis->push((object) [
                'kategori'   => 'sesi',
                'prioritas'  => 'warning',
                'ikon'       => 'bi-qr-code',
                'judul'      => "Sesi masih terbuka: {$namaMk}",
                'pesan'      => "Pertemuan ke-{$sesi->pertemuan_ke} ({$sesi->absensis_count} mahasiswa tercatat). Tutup sesi jika perkuliahan telah berakhir.",
                'waktu'      => $sesi->created_at ? $sesi->created_at->diffForHumans() : 'Sedang berlangsung',
                'timestamp'  => $sesi->created_at ?? now(),
                'aksi_label' => 'Kelola sesi',
                'aksi_url'   => route('dosen.absensi.show', $sesi->id),
            ]);
        }

        // 2. Notifikasi Pengingat Jadwal Mengajar Hari Ini
        $jadwalHariIni = Jadwal::with('mataKuliah')
            ->whereIn('mata_kuliah_id', $matkulIds)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        foreach ($jadwalHariIni as $jadwal) {
            $namaMk     = $jadwal->mataKuliah->nama_mk ?? 'Mata Kuliah';
            $jamMulai   = Carbon::parse($jadwal->jam_mulai)->format('H:i');
            $jamSelesai = Carbon::parse($jadwal->jam_selesai)->format('H:i');

            $sesiHariIni = SesiAbsensi::where('jadwal_id', $jadwal->id)
                ->whereDate('tanggal', today())
                ->first();

            if ($sesiHariIni) {
                $notifikasis->push((object) [
                    'kategori'   => 'jadwal',
                    'prioritas'  => 'success',
                    'ikon'       => 'bi-calendar-check',
                    'judul'      => "Sesi hari ini sudah dibuka: {$namaMk}",
                    'pesan'      => "Pukul {$jamMulai} - {$jamSelesai} di {$jadwal->ruang}. Sesi pertemuan ke-{$sesiHariIni->pertemuan_ke} sudah dibuat.",
                    'waktu'      => "Hari ini, {$jamMulai}",
                    'timestamp'  => Carbon::today()->setTimeFromTimeString($jadwal->jam_mulai),
                    'aksi_label' => 'Lihat sesi',
                    'aksi_url'   => route('dosen.absensi.show', $sesiHariIni->id),
                ]);
            } else {
                $notifikasis->push((object) [
                    'kategori'   => 'jadwal',
                    'prioritas'  => 'primary',
                    'ikon'       => 'bi-alarm',
                    'judul'      => "Jadwal mengajar: {$namaMk}",
                    'pesan'      => "Jadwal hari {$hariIni} pukul {$jamMulai} - {$jamSelesai} di {$jadwal->ruang}. Sesi QR absensi hari ini belum dibuka.",
                    'waktu'      => "Hari ini, {$jamMulai}",
                    'timestamp'  => Carbon::today()->setTimeFromTimeString($jadwal->jam_mulai),
                    'aksi_label' => 'Buka sesi QR',
                    'aksi_url'   => route('dosen.absensi.create', ['jadwal_id' => $jadwal->id]),
                ]);
            }
        }

        // 3. Notifikasi Aktivitas Presensi Mahasiswa Terbaru
        $sesiIds = SesiAbsensi::whereIn('jadwal_id', $jadwalIds)->pluck('id');
        $absensiTerbaru = Absensi::with(['mahasiswa.user', 'sesiAbsensi.jadwal.mataKuliah'])
            ->whereIn('sesi_absensi_id', $sesiIds)
            ->latest()
            ->take(12)
            ->get();

        foreach ($absensiTerbaru as $absen) {
            $namaMhs = $absen->mahasiswa->user->name ?? 'Mahasiswa';
            $nimMhs  = $absen->mahasiswa->nim ?? '-';
            $namaMk  = $absen->sesiAbsensi->jadwal->mataKuliah->nama_mk ?? 'Mata Kuliah';
            $status  = ['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpa'][$absen->status] ?? 'Hadir';
            $isIzin  = in_array(strtolower($absen->status ?? ''), ['izin', 'sakit']);

            $notifikasis->push((object) [
                'kategori'   => 'mahasiswa',
                'prioritas'  => $isIzin ? 'info' : 'secondary',
                'ikon'       => $isIzin ? 'bi-envelope-paper' : 'bi-person-check',
                'judul'      => "{$namaMhs}: {$status}",
                'pesan'      => "NIM {$nimMhs}, {$namaMk} pertemuan ke-" . ($absen->sesiAbsensi->pertemuan_ke ?? '-') . ".",
                'waktu'      => $absen->created_at ? $absen->created_at->diffForHumans() : 'Baru saja',
                'timestamp'  => $absen->created_at ?? now(),
                'aksi_label' => 'Lihat sesi',
                'aksi_url'   => route('dosen.absensi.show', $absen->sesi_absensi_id),
            ]);
        }

        $ringkasan = [
            'semua'     => $notifikasis->count(),
            'sesi'      => $notifikasis->where('kategori', 'sesi')->count(),
            'jadwal'    => $notifikasis->where('kategori', 'jadwal')->count(),
            'mahasiswa' => $notifikasis->where('kategori', 'mahasiswa')->count(),
        ];

        $filter = $request->query('kategori', 'semua');
        if ($filter !== 'semua') {
            $notifikasis = $notifikasis->where('kategori', $filter)->values();
        }

        return view('dosen.notifikasi.index', compact('notifikasis', 'ringkasan', 'filter', 'hariIni'));
    }
}