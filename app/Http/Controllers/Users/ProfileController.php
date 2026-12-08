<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pegawai;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil data pegawai TANPA kena global scope
        $pegawai = Pegawai::withoutGlobalScope('non_admin')
            ->where('user_id', $user->id)
            ->first();

        return view('user.profile', compact('user', 'pegawai'));
    }

    public function edit()
    {
        $user = Auth::user();

        // Ambil atau buat baru TANPA global scope
        $pegawai = Pegawai::withoutGlobalScope('non_admin')
            ->firstOrNew(['user_id' => $user->id]);

        return view('user.edit_profile', compact('user', 'pegawai'));
    }

    public function update(Request $request)
{
    $user = Auth::user();

    // BUG-11 FIX: Tambahkan validasi input yang proper
    $request->validate([
        'nama_pegawai' => 'nullable|string|max:255',
        'telepon'      => 'nullable|string|max:20',
        'nip'          => 'nullable|string|max:50',
        'nrp'          => 'nullable|string|max:50',
        'pangkat'      => 'nullable|string|max:100',
        'gol'          => 'nullable|string|max:20',
        'gender'       => 'nullable|in:1,2',
        'tgl_lahir'    => 'nullable|date',
        'alamat'       => 'nullable|string|max:500',
        'foto'         => 'nullable|file|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    // Ambil atau buat data pegawai TANPA global scope
    $pegawai = Pegawai::withoutGlobalScope('non_admin')
        ->firstOrNew(['user_id' => $user->id]);

    // Isi data dasar
    $pegawai->nama_pegawai = $request->nama_pegawai;
    $pegawai->telepon      = $request->telepon;
    $pegawai->nip          = $request->nip;
    $pegawai->nrp          = $request->nrp;
    $pegawai->pangkat      = $request->pangkat;
    $pegawai->gol          = $request->gol;
    $pegawai->gender       = $request->gender;
    $pegawai->tgl_lahir    = $request->tgl_lahir;
    $pegawai->alamat       = $request->alamat;

    // --- LOGIKA TANDA TANGAN (Base64 to File) ---
    if ($request->filled('tanda_tangan')) {
        $signatureData = $request->tanda_tangan;

        // Cek apakah ini Base64 baru (biasanya diawali 'data:image/png;base64')
        if (str_contains($signatureData, 'base64')) {
            $folderPath = public_path('uploads/pegawai');

            // Hapus TTD lama jika ada
            if ($pegawai->tanda_tangan && file_exists($folderPath . '/' . $pegawai->tanda_tangan)) {
                @unlink($folderPath . '/' . $pegawai->tanda_tangan);
            }

            // Decode Base64
            $image_parts = explode(";base64,", $signatureData);
            $image_base64 = base64_decode($image_parts[1]);
            
            // Nama file baru
            $fileName = 'sig_' . time() . '_' . str_replace(' ', '_', $user->name) . '.png';
            
            // Simpan file ke folder
            file_put_contents($folderPath . '/' . $fileName, $image_base64);
            
            // Simpan NAMA FILE ke database
            $pegawai->tanda_tangan = $fileName;
        }
    }

    // Upload foto (Tetap seperti kode kamu)
    if ($request->hasFile('foto')) {
        $file = $request->file('foto');
        $nama_foto = time() . "_" . $file->getClientOriginalName();
        $file->move(public_path('uploads/pegawai'), $nama_foto);
        $pegawai->foto = $nama_foto;
    }

    $pegawai->save();

    return redirect()->route('profile.index')
        ->with('success', 'Profil berhasil diperbarui!');
}
}