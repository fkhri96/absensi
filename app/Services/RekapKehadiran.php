<?php

namespace App\Services;

use App\Models\Mahasiswa;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Satu rumus kehadiran untuk dashboard dan halaman statistik:
 * hadir dibagi seluruh sesi yang sudah ditutup.
 *
 * Aplikasi belum punya data KRS, jadi peserta sebuah mata kuliah dianggap
 * mahasiswa yang pernah tercatat di mata kuliah itu.
 */
class RekapKehadiran
{
    /**
     * Baris per sesi untuk satu mahasiswa. Status null berarti sesi sudah
     * ditutup tanpa catatan kehadiran.
     */
    public static function mahasiswa(Mahasiswa $mahasiswa): Collection
    {
        $mkDiikuti = DB::table('absensis')
            ->join('sesi_absensis', 'sesi_absensis.id', '=', 'absensis.sesi_absensi_id')
            ->join('jadwals', 'jadwals.id', '=', 'sesi_absensis.jadwal_id')
            ->where('absensis.mahasiswa_id', $mahasiswa->id)
            ->distinct()
            ->pluck('jadwals.mata_kuliah_id');

        return DB::table('sesi_absensis as s')
            ->join('jadwals as j', 'j.id', '=', 's.jadwal_id')
            ->join('mata_kuliahs as mk', 'mk.id', '=', 'j.mata_kuliah_id')
            ->leftJoin('absensis as a', function ($join) use ($mahasiswa) {
                $join->on('a.sesi_absensi_id', '=', 's.id')->where('a.mahasiswa_id', $mahasiswa->id);
            })
            ->whereIn('mk.id', $mkDiikuti)
            ->where(fn ($q) => $q->whereNotNull('a.id')->orWhere('s.status', 'tutup'))
            ->orderBy('s.tanggal')
            ->get(['s.id', 's.tanggal', 'a.status', 'mk.id as mk_id', 'mk.kode_mk', 'mk.nama_mk']);
    }

    /** Persentase hadir dari baris sesi, null bila belum ada sesi. */
    public static function persen(Collection $baris): ?float
    {
        return $baris->isEmpty()
            ? null
            : round($baris->where('status', 'hadir')->count() / $baris->count() * 100, 1);
    }

    /**
     * Rekap per mata kuliah, dikunci dengan id mata kuliah:
     * sesi ditutup, peserta, hadir, dan persen (null bila belum bisa dihitung).
     */
    public static function mataKuliah(?Collection $idMataKuliah = null, ?CarbonInterface $sejak = null): Collection
    {
        $batasi = function ($query) use ($idMataKuliah) {
            return $query->when($idMataKuliah !== null, fn ($q) => $q->whereIn('j.mata_kuliah_id', $idMataKuliah));
        };

        $sesi = $batasi(DB::table('sesi_absensis as s')->join('jadwals as j', 'j.id', '=', 's.jadwal_id'))
            ->where('s.status', 'tutup')
            ->when($sejak, fn ($q) => $q->whereDate('s.tanggal', '>=', $sejak))
            ->groupBy('j.mata_kuliah_id')
            ->selectRaw('j.mata_kuliah_id as mk_id, count(*) as jumlah')
            ->pluck('jumlah', 'mk_id');

        $catatan = fn () => $batasi(DB::table('absensis as a')
            ->join('sesi_absensis as s', 's.id', '=', 'a.sesi_absensi_id')
            ->join('jadwals as j', 'j.id', '=', 's.jadwal_id'))
            ->groupBy('j.mata_kuliah_id');

        $peserta = $catatan()
            ->selectRaw('j.mata_kuliah_id as mk_id, count(distinct a.mahasiswa_id) as jumlah')
            ->pluck('jumlah', 'mk_id');

        $hadir = $catatan()
            ->where('s.status', 'tutup')
            ->where('a.status', 'hadir')
            ->when($sejak, fn ($q) => $q->whereDate('s.tanggal', '>=', $sejak))
            ->selectRaw('j.mata_kuliah_id as mk_id, count(*) as jumlah')
            ->pluck('jumlah', 'mk_id');

        return $sesi->map(function ($jumlahSesi, $id) use ($peserta, $hadir) {
            $seharusnya = $jumlahSesi * ($peserta[$id] ?? 0);

            return (object) [
                'sesi'       => (int) $jumlahSesi,
                'peserta'    => (int) ($peserta[$id] ?? 0),
                'hadir'      => (int) ($hadir[$id] ?? 0),
                'seharusnya' => $seharusnya,
                'persen'     => $seharusnya > 0 ? round(($hadir[$id] ?? 0) / $seharusnya * 100, 1) : null,
            ];
        });
    }
}
