<?php

namespace App\Http\Controllers\Users;

use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\Attendance;
use App\Models\JamKerja;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

    private function getPegawai()
    {
        return Pegawai::with('jabatan')
            ->where('user_id', Auth::id())
            ->first();
    }

    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');

        $pegawai = $this->getPegawai();
        $absen_hari_ini = null;

        if ($pegawai) {

            $absen_hari_ini = Attendance::where('pegawai_id', $pegawai->id)
                ->whereDate('date', Carbon::today())
                ->first();
        }

        return view('user.home', [
            'pegawai' => $pegawai,
            'absen_hari_ini' => $absen_hari_ini
        ]);
    }

    public function absenMasukStore(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $pegawai = $this->getPegawai();
        $now = Carbon::now();
        $now->setLocale('id');

        // BUG-6 FIX: Cek jika pegawai tidak ditemukan
        if (!$pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan. Hubungi administrator.'
            ], 404);
        }

        $namaHari = $now->translatedFormat('l');

        $jadwal = JamKerja::whereRaw('LOWER(hari) = ?', [strtolower($namaHari)])->first();

        if (!$jadwal) {

            return response()->json([
                'success' => false,
                'message' => 'Jadwal kerja hari ' . $namaHari . ' tidak ditemukan'
            ], 422);
        }

        $sekarang = Carbon::now();

        $jamMasuk = Carbon::parse(Carbon::today()->toDateString() . ' ' . $jadwal->jam_masuk);

        $cek = Attendance::where('pegawai_id', $pegawai->id)
            ->whereDate('date', $now->toDateString())
            ->first();

        if ($cek) {

            return response()->json([
                'success' => false,
                'message' => 'Anda sudah absen masuk hari ini'
            ], 422);
        }

        // sebelum jam masuk = present
        // setelah jam masuk = late
        $status = $sekarang->gt($jamMasuk) ? 'Terlambat' : 'Hadir';

        $absen = Attendance::create([
            'pegawai_id'  => $pegawai->id,
            'date'        => $now->toDateString(),
            'waktu_masuk' => $sekarang->format('H:i:s'),
            'status'      => $status
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'status' => strtoupper($absen->status),
                'masuk'  => $absen->waktu_masuk,
                'keluar' => '--:--'
            ]
        ]);
    }

    public function absenKeluarStore(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');

        $pegawai = $this->getPegawai();
        $now = Carbon::now();
        $now->setLocale('id');

        // BUG-6 FIX: Cek jika pegawai tidak ditemukan
        if (!$pegawai) {
            return response()->json([
                'success' => false,
                'message' => 'Data pegawai tidak ditemukan. Hubungi administrator.'
            ], 404);
        }

        $namaHari = $now->translatedFormat('l');

        $jadwal = JamKerja::whereRaw('LOWER(hari) = ?', [strtolower($namaHari)])->first();

        if (!$jadwal) {

            return response()->json([
                'success' => false,
                'message' => 'Jadwal kerja hari ini tidak ditemukan'
            ], 422);
        }

        $jamKeluar = Carbon::parse(Carbon::today()->toDateString() . ' ' . $jadwal->jam_keluar);

        $absen = Attendance::where('pegawai_id', $pegawai->id)
            ->whereDate('date', $now->toDateString())
            ->first();

        if (!$absen) {

            return response()->json([
                'success' => false,
                'message' => 'Anda harus absen masuk terlebih dahulu'
            ], 422);
        }

        if ($absen->waktu_keluar) {

            return response()->json([
                'success' => false,
                'message' => 'Anda sudah absen keluar'
            ], 422);
        }

        $sekarang = Carbon::now();

        // Tidak boleh absen keluar sebelum jam keluar
        if ($sekarang->lt($jamKeluar)) {

            return response()->json([
                'success' => false,
                'message' => 'Belum waktunya absen keluar. Jam keluar ' . $jadwal->jam_keluar
            ], 422);
        }

        $absen->update([
            'waktu_keluar' => $sekarang->format('H:i:s')
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'status' => strtoupper($absen->status),
                'masuk'  => $absen->waktu_masuk,
                'keluar' => $sekarang->format('H:i:s')
            ]
        ]);
    }

    public function izinStore(Request $request)
{
    date_default_timezone_set('Asia/Jakarta');
    $pegawai = $this->getPegawai();
    $now = Carbon::now();

    // BUG-6 FIX: Cek jika pegawai tidak ditemukan
    if (!$pegawai) {
        return response()->json([
            'success' => false,
            'message' => 'Data pegawai tidak ditemukan. Hubungi administrator.'
        ], 404);
    }

    // 1. Validasi Input
    $request->validate([
        'status' => 'required|in:Izin,Sakit',
        'note' => 'required|string|max:255',
        'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048'
    ]);

    // 2. Cek apakah hari ini sudah ada record (Absen/Izin)
    $cek = Attendance::where('pegawai_id', $pegawai->id)
        ->whereDate('date', $now->toDateString())
        ->first();

    if ($cek) {
        return response()->json([
            'success' => false,
            'message' => 'Anda sudah melakukan absensi atau pengajuan hari ini.'
        ], 422);
    }

    // 3. Handle Upload File (Jika ada)
    $filename = null;
    if ($request->hasFile('attachment')) {
        $file = $request->file('attachment');
        $filename = time() . '_' . $pegawai->id . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/attachments'), $filename);
    }

    // 4. Simpan ke Database
    Attendance::create([
        'pegawai_id' => $pegawai->id,
        'date' => $now->toDateString(),
        'status' => $request->status,
        'note' => $request->note,
        'attachment' => $filename,
        'waktu_masuk' => null, // Izin tidak punya jam masuk
        'waktu_keluar' => null
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Pengajuan ' . $request->status . ' berhasil dikirim.'
    ]);
}
}
