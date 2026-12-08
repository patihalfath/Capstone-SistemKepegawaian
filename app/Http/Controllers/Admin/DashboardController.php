<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Task; // Pastikan menggunakan PascalCase untuk Model
use App\Models\Pegawai;
use App\Models\Attendance; // Tambahkan jika Anda memiliki model SOP
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->format('Y-m-d');

        // 1. Ambil Data Pegawai & Relasi Absensi Hari Ini
        $pegawaiQuery = Pegawai::with(['jabatan', 'attendances' => function($query) use ($today) {
            $query->whereDate('date', $today);
        }]);

        // 1. Ambil Data Pegawai & Relasi Absensi Hari Ini
$pegawaiData = Pegawai::all(); // Untuk statistik total

// Ganti baris ini agar urutannya konsisten (misal urut nama A-Z)
$pegawai = Pegawai::with(['jabatan', 'attendances' => function($query) use ($today) {
    $query->whereDate('date', $today);
}])
->orderBy('nama_pegawai', 'asc') // Urutkan berdasarkan nama agar sama dengan list
->get(); // Ambil semua data (jangan dipaginate jika ingin muncul semua)

        // 2. Ambil Data Absensi Hari Ini untuk Statistik
        $attendances = Attendance::whereDate('date', $today)->get();
        
        // 3. Ambil Data Lainnya (Task & SOP)
        $tasks = Task::latest()->paginate(5);
        // Pastikan Anda mendefinisikan variabel ini atau hapus jika tidak digunakan
        $sopCount = 0; // Ganti dengan Sop::count() jika ada tabel SOP

        // 4. Kalkulasi Dashboard Card
        $pegawaiCount = $pegawaiData->count();

        // ┌─────────────────────────────────────────────────────────┐
        // │  BUG FIX: Status di DB disimpan dalam Bahasa Indonesia  │
        // │  oleh HomeController (baris 89 & 228):                  │
        // │  'Hadir', 'Terlambat', 'Izin', 'Sakit'                 │
        // │  Bukan 'present', 'late', 'excused', 'sick'             │
        // └─────────────────────────────────────────────────────────┘
        $presentCount = $attendances->where('status', 'Hadir')->count();
        $lateCount    = $attendances->where('status', 'Terlambat')->count();
        $excusedCount = $attendances->where('status', 'Izin')->count();
        $sickCount    = $attendances->where('status', 'Sakit')->count();

        // Total yang hadir fisik (Tepat waktu + Terlambat)
        $presentLateCount = $presentCount + $lateCount;

        // Menghitung Tanpa Keterangan (Alpa)
        // Rumus: Total Pegawai - (Hadir + Terlambat + Izin + Sakit)
        $absentCount = $pegawaiCount - ($presentLateCount + $excusedCount + $sickCount);

        // Menghitung Total Task
        $taskCount = Task::count();

        return view('admin.welcome', compact(
            'pegawaiCount',
            'presentLateCount',
            'taskCount',
            'sopCount',
            'pegawai',
            'tasks', // Gunakan nama variabel yang jamak untuk collection/pagination
            'excusedCount',
            'sickCount',
            'absentCount'
        ));
    }
}