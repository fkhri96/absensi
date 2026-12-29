<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\SesiAbsensi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/** Jadwal hari ini lengkap dengan posisi waktunya, dipakai linimasa di tiga dashboard. */
class JadwalHarian
{
    /** @param callable(Builder): mixed|null $batasi pembatas query jadwal, misalnya per prodi atau per dosen */
    public static function ambil(?callable $batasi = null): Collection
    {
        $query = Jadwal::with(['mataKuliah.dosen.user', 'mataKuliah.prodi'])
            ->where('hari', now()->translatedFormat('l'))
            ->orderBy('jam_mulai');

        if ($batasi) {
            $batasi($query);
        }

        $jadwals = $query->get();
        $sesi = SesiAbsensi::whereIn('jadwal_id', $jadwals->pluck('id'))
            ->whereDate('tanggal', today())
            ->latest('id')
            ->get()
            ->unique('jadwal_id')
            ->keyBy('jadwal_id');

        $sekarang = now()->format('H:i:s');

        return $jadwals->map(function (Jadwal $jadwal) use ($sesi, $sekarang) {
            $sesiHariIni = $sesi->get($jadwal->id);
            $berlangsung = $jadwal->jam_mulai <= $sekarang && $jadwal->jam_selesai >= $sekarang;

            return (object) [
                'jadwal' => $jadwal,
                'sesi'   => $sesiHariIni,
                'aktif'  => $berlangsung || $sesiHariIni?->status === 'buka',
                'nanti'  => $jadwal->jam_mulai > $sekarang,
            ];
        });
    }
}
