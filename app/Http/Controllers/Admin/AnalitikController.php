<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AnalitikController extends Controller
{
    /**
     * Status yang digunakan di kemhanyes:
     * 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'
     */

    public function index()
    {
        $today        = Carbon::today();
        // withoutGlobalScope agar semua pegawai terhitung (termasuk yang terhubung admin)
        $totalPegawai = Pegawai::withoutGlobalScope('non_admin')->count();

        // Statistik Kehadiran Hari Ini
        $attendancesToday = Attendance::whereDate('date', $today)->get();
        $hadirCount  = $attendancesToday->whereIn('status', ['Hadir', 'Terlambat'])->count();
        $izinCount   = $attendancesToday->where('status', 'Izin')->count();
        $sakitCount  = $attendancesToday->where('status', 'Sakit')->count();
        $absentCount = $attendancesToday->where('status', 'Alpa')->count();
        $belumAbsen  = max(0, $totalPegawai - $attendancesToday->count());
        $alphaCount  = $absentCount + $belumAbsen;
        $persenHadir = $totalPegawai > 0 ? round(($hadirCount / $totalPegawai) * 100, 1) : 0;

        // Tren 14 hari terakhir
        $trendData = [];
        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $abs  = Attendance::whereDate('date', $date)->get();
            $trendData[] = [
                'label' => $date->format('d/m'),
                'hadir' => $abs->whereIn('status', ['Hadir', 'Terlambat'])->count(),
                'izin'  => $abs->whereIn('status', ['Izin', 'Sakit'])->count(),
                'alpha' => $abs->where('status', 'Alpa')->count(),
            ];
        }

        // Heatmap kalender bulan ini
        $daysInMonth  = Carbon::now()->daysInMonth;
        $startMonth   = Carbon::now()->copy()->startOfMonth();
        $endMonth     = Carbon::now()->copy()->endOfMonth();
        $absensiMonth = Attendance::whereBetween('date', [$startMonth, $endMonth])
            ->get()->groupBy(fn($a) => Carbon::parse($a->date)->format('Y-m-d'));

        $heatmapData = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dt    = Carbon::now()->copy()->setDay($d);
            $key   = $dt->format('Y-m-d');
            $group = $absensiMonth->get($key, collect());
            $h     = $group->whereIn('status', ['Hadir', 'Terlambat'])->count();
            $heatmapData[] = [
                'day'       => $d,
                'dayName'   => $dt->isoFormat('ddd'),
                'isWeekend' => $dt->isWeekend(),
                'hadir'     => $h,
                'total'     => $group->count(),
                'pct'       => $dt->isWeekend() ? -1 : ($totalPegawai > 0 ? round(($h / $totalPegawai) * 100) : 0),
            ];
        }

        // Rekap 6 bulan (bar chart)
        $monthlyRecap = [];
        for ($m = 5; $m >= 0; $m--) {
            $mStart = Carbon::now()->subMonths($m)->startOfMonth();
            $mEnd   = Carbon::now()->subMonths($m)->endOfMonth();
            $mAbs   = Attendance::whereBetween('date', [$mStart, $mEnd])->get();
            $monthlyRecap[] = [
                'label' => $mStart->isoFormat('MMM YY'),
                'hadir' => $mAbs->whereIn('status', ['Hadir', 'Terlambat'])->count(),
                'izin'  => $mAbs->where('status', 'Izin')->count(),
                'sakit' => $mAbs->where('status', 'Sakit')->count(),
                'alpha' => $mAbs->where('status', 'Alpa')->count(),
            ];
        }

        // Pola kedatangan (per jam)
        $arrivals   = Attendance::whereDate('date', $today)->whereNotNull('waktu_masuk')->get();
        $hourlyData = [];
        for ($h = 7; $h <= 16; $h++) $hourlyData[$h] = 0;
        foreach ($arrivals as $a) {
            if ($a->waktu_masuk) {
                $hour = (int) Carbon::parse($a->waktu_masuk)->format('H');
                if ($hour >= 7 && $hour <= 16) $hourlyData[$hour]++;
            }
        }

        // Live activity feed — tampilkan 10 terbaru
        $liveActivity = Attendance::with('pegawai.jabatan')
            ->whereDate('date', $today)->latest('updated_at')->take(10)->get();

        // Per jabatan/divisi — pakai withoutGlobalScope agar semua pegawai ikut
        $jabatanSummary = Pegawai::withoutGlobalScope('non_admin')
            ->with(['jabatan', 'attendances' => fn($q) => $q->whereDate('date', $today)])
            ->get()
            ->groupBy('jabatan.jabatan')
            ->map(function ($group, $jabatanName) {
                $hadir = $group->filter(fn($p) => $p->attendances->whereIn('status', ['Hadir', 'Terlambat'])->count() > 0)->count();
                $izin  = $group->filter(fn($p) => $p->attendances->where('status', 'Izin')->count() > 0)->count();
                $sakit = $group->filter(fn($p) => $p->attendances->where('status', 'Sakit')->count() > 0)->count();
                return [
                    'nama'  => $jabatanName ?? 'Tanpa Jabatan',
                    'total' => $group->count(),
                    'hadir' => $hadir,
                    'izin'  => $izin,
                    'sakit' => $sakit,
                    'alpha' => max(0, $group->count() - $hadir - $izin - $sakit),
                    'pct'   => $group->count() > 0 ? round(($hadir / $group->count()) * 100) : 0,
                ];
            })->values();

        return view('admin.analitik', compact(
            'today', 'totalPegawai', 'hadirCount', 'izinCount', 'sakitCount',
            'alphaCount', 'persenHadir', 'trendData', 'heatmapData', 'daysInMonth',
            'monthlyRecap', 'hourlyData', 'liveActivity', 'jabatanSummary'
        ));
    }

    public function liveActivity()
    {
        $today = Carbon::today();
        $items = Attendance::with('pegawai.jabatan')
            ->whereDate('date', $today)->latest('updated_at')->take(15)->get()
            ->map(fn($a) => [
                'nama'       => $a->pegawai->nama_pegawai ?? '-',
                'jabatan'    => $a->pegawai->jabatan->jabatan ?? '-',
                'status'     => $a->status_label,
                // BUG FIX: kembalikan slug status (bukan warna Bootstrap)
                // agar bisa dipakai sebagai CSS class pill-{slug}
                'slug'       => $this->statusToSlug($a->status),
                'waktu'      => $a->updated_at->diffForHumans(),
                'jam_masuk'  => $a->waktu_masuk  ? Carbon::parse($a->waktu_masuk)->format('H:i')  : null,
                'jam_keluar' => $a->waktu_keluar ? Carbon::parse($a->waktu_keluar)->format('H:i') : null,
            ]);
        return response()->json($items);
    }

    public function statsToday()
    {
        $today        = Carbon::today();
        $totalPegawai = Pegawai::withoutGlobalScope('non_admin')->count();
        $abs          = Attendance::whereDate('date', $today)->get();
        $hadir        = $abs->whereIn('status', ['Hadir', 'Terlambat'])->count();
        $izin         = $abs->where('status', 'Izin')->count();
        $sakit        = $abs->where('status', 'Sakit')->count();
        $absen        = $abs->where('status', 'Alpa')->count();
        $belum        = max(0, $totalPegawai - $abs->count());
        return response()->json([
            'hadir'   => $hadir,
            'izin'    => $izin,
            'sakit'   => $sakit,
            'alpha'   => $absen + $belum,
            'total'   => $totalPegawai,
            'updated' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Konversi status DB kemhanyes ke slug pill CSS
     * DB values: 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa'
     */
    private function statusToSlug(string $status): string
    {
        return match ($status) {
            'Hadir'     => 'present',
            'Terlambat' => 'late',
            'Izin'      => 'excused',
            'Sakit'     => 'sick',
            'Alpa'      => 'absent',
            default     => 'absent',
        };
    }
}
