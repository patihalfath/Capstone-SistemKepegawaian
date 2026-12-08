<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JamKerja;
use Illuminate\Http\Request;

class JamKerjaController extends Controller
{

    public function index()
    {
        $semuaJam = JamKerja::all();
        return view('admin.jamkerja.jamkerja', compact('semuaJam'));
    }

    public function update(Request $request)
    {
        try{
        JamKerja::truncate();

        foreach ($request->masuk as $hari => $jamMasuk) {

            if (!empty($jamMasuk)) {

                JamKerja::create([
                    'hari' => $hari,
                    'jam_masuk' => $jamMasuk,
                    'jam_keluar' => $request->keluar[$hari] ?? null
                ]);
            }
        }

        return redirect()->back()->with('success', 'Jadwal Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal Memperbarui Jadwal!');
        }
    }
}
