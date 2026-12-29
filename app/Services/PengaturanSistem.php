<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/** Pengaturan dari halaman admin "Pengaturan sistem", dipakai juga oleh dashboard. */
class PengaturanSistem
{
    private const BAWAAN = [
        'nama_aplikasi'       => 'Absensi Kampus',
        'nama_kampus'         => 'Universitas Boyolali',
        'tahun_akademik'      => '2026/2027',
        'semester'            => 'Ganjil',
        'toleransi_terlambat' => 15,
        'minimal_kehadiran'   => 75,
        'alamat_kampus'       => '',
    ];

    public static function ambil(): array
    {
        $hasil = self::BAWAAN;

        if (Storage::disk('local')->exists('pengaturan_sistem.json')) {
            $tersimpan = json_decode(Storage::disk('local')->get('pengaturan_sistem.json'), true);
            if (is_array($tersimpan)) {
                $hasil = array_merge($hasil, $tersimpan);
            }
        }

        if (Schema::hasTable('pengaturan_sistems')) {
            $baris = DB::table('pengaturan_sistems')->first();
            if ($baris) {
                $hasil = array_merge($hasil, array_filter((array) $baris, fn ($v) => !is_null($v)));
            }
        }

        return $hasil;
    }

    /** Persentase kehadiran minimal untuk ikut ujian. */
    public static function minimalKehadiran(): int
    {
        return (int) self::ambil()['minimal_kehadiran'];
    }
}
