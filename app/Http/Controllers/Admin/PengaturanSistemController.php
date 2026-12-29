<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PengaturanSistem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class PengaturanSistemController extends Controller
{
    public function index()
    {
        $setting = (object) PengaturanSistem::ambil();

        return view('admin.pengaturan-sistem.index', compact('setting'));
    }

    public function store(Request $request)
    {
        return $this->update($request);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_aplikasi'       => 'required|string|max:100',
            'nama_kampus'         => 'required|string|max:150',
            'tahun_akademik'      => 'required|string|max:20',
            'semester'            => 'required|in:Ganjil,Genap',
            'toleransi_terlambat' => 'required|integer|min:0|max:120',
            'minimal_kehadiran'   => 'required|integer|min:0|max:100',
            'alamat_kampus'       => 'nullable|string|max:255',
        ]);

        if (Schema::hasTable('pengaturan_sistems')) {
            $columns = Schema::getColumnListing('pengaturan_sistems');
            $dbData  = array_intersect_key($validated, array_flip($columns));

            if (!empty($dbData)) {
                $existing = DB::table('pengaturan_sistems')->first();
                if ($existing) {
                    if (in_array('updated_at', $columns)) {
                        $dbData['updated_at'] = now();
                    }
                    DB::table('pengaturan_sistems')->where('id', $existing->id)->update($dbData);
                } else {
                    if (in_array('created_at', $columns)) {
                        $dbData['created_at'] = now();
                    }
                    if (in_array('updated_at', $columns)) {
                        $dbData['updated_at'] = now();
                    }
                    DB::table('pengaturan_sistems')->insert($dbData);
                }
            }
        }

        Storage::disk('local')->put('pengaturan_sistem.json', json_encode($validated, JSON_PRETTY_PRINT));

        return back()->with('success', 'Pengaturan sistem akademik berhasil disimpan.');
    }
}