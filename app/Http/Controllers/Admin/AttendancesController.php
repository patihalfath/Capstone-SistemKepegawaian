<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Pegawai;
use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Exports\RekapAbsensiExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendancesController extends Controller
{
    /**
     * Menampilkan List Rekap Absensi (Harian, Mingguan, Bulanan)
     */
    public function AttendanceInList(Request $request)
    {
        // 1. Ambil Parameter Input
        $filterType = $request->input('filter_type', 'day');
        $dateInput = $request->input('dateInput') ?: date('Y-m-d');
        $search = $request->input('cari_pegawai');

        $parsedDate = \Carbon\Carbon::parse($dateInput);
        $year = $parsedDate->year;
        $month = $parsedDate->month;

        // 2. LOGIKA MINGGUAN
        $weekInputS = $parsedDate->copy()->startOfWeek();
        $weekInputE = $parsedDate->copy()->endOfWeek();
        $weekInputStatus = $weekInputS->format('d M Y') . ' - ' . $weekInputE->format('d M Y');

        $weekDates = [];
        for ($i = 0; $i < 7; $i++) {
            $weekDates[] = $weekInputS->copy()->addDays($i)->format('d/m');
        }

        // 3. LOGIKA BULANAN
        $daysInMonth = $parsedDate->daysInMonth;
        $monthDates = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $monthDates[] = str_pad($i, 2, '0', STR_PAD_LEFT) . '/' . str_pad($month, 2, '0', STR_PAD_LEFT);
        }

        // 4. QUERY PEGAWAI & ABSENSI
        $pegawai = \App\Models\Pegawai::with(['jabatan', 'attendances' => function ($query) use ($filterType, $dateInput, $weekInputS, $weekInputE, $year, $month) {
            if ($filterType == 'week') {
                $query->whereBetween('date', [$weekInputS->format('Y-m-d'), $weekInputE->format('Y-m-d')]);
            } elseif ($filterType == 'month') {
                $query->whereYear('date', $year)->whereMonth('date', $month);
            } else {
                $query->whereDate('date', $dateInput);
            }
        }])
            ->when($search, function ($query, $search) {
                $query->where('nama_pegawai', 'like', "%{$search}%")->orWhere('nip', 'like', "%{$search}%");
            })
            ->paginate(15);

        // 5. MAPPING ABSENSI
        $pegawai->getCollection()->transform(function ($p) {
            $p->absensi_list = $p->attendances->keyBy(function ($item) {
                return \Carbon\Carbon::parse($item->date)->format('d/m');
            });
            return $p;
        });

        // 6. STATISTIK HARIAN
        // BUG-2 FIX: Gunakan key bahasa Indonesia sesuai ENUM di database
        $dailyStats = \App\Models\Attendance::whereDate('date', $dateInput)->get();
        $pegawaiCount = \App\Models\Pegawai::count();
        $presentLateCount = $dailyStats->whereIn('status', ['Hadir', 'Terlambat'])->count();
        $lateCount        = $dailyStats->where('status', 'Terlambat')->count();
        $excusedCount     = $dailyStats->where('status', 'Izin')->count();
        $sickCount        = $dailyStats->where('status', 'Sakit')->count();
        $absentCount      = $pegawaiCount - $dailyStats->count();

        return view('admin.attendances.reportAttend.listattend', compact(
            'pegawai',
            'presentLateCount',
            'lateCount',
            'excusedCount',
            'sickCount',
            'absentCount',
            'weekDates',
            'monthDates',
            'weekInputStatus',
            'filterType'
        ));
    }

    /**
     * Detail Absensi per Item/Pegawai
     */
    public function DetailAttendancesitem($id)
    {
        $pegawaitask = Attendance::with('pegawai')->find($id);
        return view('admin.attendances.reportAttend.detailAttend', compact('pegawaitask'));
    }

    /**
     * Update Status Absensi secara Manual oleh Admin
     */
    public function StatusAttendanceUpdate(Request $request, $id)
    {
        $request->validate([
            'statusTask'  => 'required',
        ], [
            'statusTask.required' => 'Pilih Status',
        ]);

        $data = [
            'status' => $request->statusTask,
            'note' => $request->noteInput ?? null,
        ];

        Attendance::where('id', $id)->update($data);
        return redirect()->route('listAttendances');
    }

    /**
     * Rekap Mingguan Detail
     */
    public function AttendancesDetailWeek(Request $request)
    {
        try {
            $now = Carbon::now();
            $startOfWeek = $now->copy()->startOfWeek();
            $weekInput = $request->input('weekInputs');

            $parsedWeek = (!$weekInput || strlen($weekInput) < 10)
                ? $startOfWeek->copy()
                : Carbon::parse($weekInput)->startOfWeek();

            $weekInputS = $parsedWeek->copy()->startOfWeek();
            $weekInputE = $parsedWeek->copy()->endOfWeek();
            $weekInputStatus = $weekInputS->format('d M Y') . ' - ' . $weekInputE->format('d M Y');
            $weekInput = $weekInputS->format('Y-m-d');

            $data = [];
            for ($i = 0; $i < 7; $i++) {
                $data[] = $weekInputS->copy()->addDays($i)->format('d/m');
            }

            $search = $request->input('cari_pegawai');
            $jabatanFilter = $request->input('jabatan');

            $pegawai = Pegawai::with(['attendances' => function ($query) use ($weekInputS, $weekInputE) {
                $query->whereBetween('date', [$weekInputS->format('Y-m-d'), $weekInputE->format('Y-m-d')]);
            }, 'jabatan'])
                ->when($search, function ($query, $search) {
                    return $query->where('nama_pegawai', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                })
                ->when($jabatanFilter, function ($query) use ($jabatanFilter) {
                    return $query->where('jabatan_id', $jabatanFilter);
                })
                ->paginate(10);

            $pegawai->getCollection()->transform(function ($p) {
                $p->absensi_list = $p->attendances->keyBy(function ($item) {
                    return Carbon::parse($item->date)->format('d/m');
                });
                return $p;
            });

            return view('admin.attendances.reportAttend.detailAttendWeek', compact('data', 'pegawai', 'weekInputStatus'));
        } catch (\Exception $e) {
            // BUG-12 FIX: Jangan expose error mentah ke browser — log saja
            \Illuminate\Support\Facades\Log::error('AttendancesDetailWeek error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data rekap mingguan.');
        }
    }

    /**
     * Rekap Bulanan Detail
     */
    public function AttendancesDetailMonth(Request $request)
    {
        $selectedMonth = Carbon::parse($request->input('monthInputs') ?? Carbon::now()->startOfMonth());
        $monthInputStatus = $selectedMonth->format('F, Y');
        $monthInputS = $selectedMonth->copy()->startOfMonth()->format('Y-m-d');
        $monthInputE = $selectedMonth->copy()->endOfMonth()->format('Y-m-d');

        $daysInMonth = $selectedMonth->daysInMonth;
        $dataMonth = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dataMonth[] = $selectedMonth->copy()->day($i)->format('d/m');
        }

        $pegawai = Pegawai::with(['attendances' => function ($query) use ($monthInputS, $monthInputE) {
            $query->whereBetween('date', [$monthInputS, $monthInputE]);
        }, 'jabatan'])
            ->paginate(10);

        return view('admin.attendances.reportAttend.detailAttendMonth', compact('dataMonth', 'pegawai', 'monthInputStatus'));
    }

    /**
     * Sinkronisasi Status Mangkir (Absent)
     */
    public function StatusAbsen(Request $request)
    {
        $today = Carbon::today();
        $startDate = $today->copy()->startOfWeek();
        $workDays = [];
        while ($startDate->lt($today)) {
            if (!$startDate->isWeekend()) $workDays[] = $startDate->toDateString();
            $startDate->addDay();
        }

        $pegawaiIds = Pegawai::pluck('id');
        $upsertData = [];
        foreach ($pegawaiIds as $id) {
            foreach ($workDays as $date) {
                $upsertData[] = [
                    'pegawai_id' => $id,
                    'date'       => $date,
                    // BUG-3 FIX: Gunakan 'Alpa' sesuai ENUM di migration (bukan 'absent')
                    'status'     => 'Alpa',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        if (!empty($upsertData)) Attendance::upsert($upsertData, ['pegawai_id', 'date'], ['status']);
        return redirect()->back()->with('success', 'Sinkronisasi mangkir berhasil.');
    }

    /**
     * Export PDF Mingguan
     */
    public function viewpdfAbsenWeek(Request $request)
    {
        $mpdf = new \Mpdf\Mpdf(['orientation' => 'L']);
        $weekInput = $request->input('start_date') ?? Carbon::now()->startOfWeek()->format('Y-m-d');
        $parsedWeek = Carbon::parse($weekInput);
        $weekInputS = $parsedWeek->startOfWeek()->format('Y-m-d');
        $weekInputE = $parsedWeek->endOfWeek()->format('Y-m-d');

        $data = [];
        for ($i = 0; $i < 7; $i++) {
            $data[] = Carbon::parse($weekInputS)->addDays($i)->format('d/m');
        }

        $pegawai = Pegawai::with(['attendances' => function ($query) use ($weekInputS, $weekInputE) {
            $query->whereBetween('date', [$weekInputS, $weekInputE]);
        }, 'jabatan'])->get();

        $html = view("admin.import-export.export-absensi-minggu", compact('data', 'pegawai'))->render();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('Rekap-Mingguan.pdf', 'I');
    }

    /**
     * Export PDF Bulanan
     */
    public function viewpdfAbsenMonth(Request $request)
    {
        $mpdf = new \Mpdf\Mpdf(['orientation' => 'L', 'format' => 'A4-L']);
        $selectedMonth = Carbon::parse($request->input('start_date') ?? Carbon::now()->startOfMonth());
        $monthInputS = $selectedMonth->copy()->startOfMonth()->format('Y-m-d');
        $monthInputE = $selectedMonth->copy()->endOfMonth()->format('Y-m-d');

        $daysInMonth = $selectedMonth->daysInMonth;
        $dataMonth = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dataMonth[] = $selectedMonth->copy()->day($i)->format('d/m');
        }

        $pegawai = Pegawai::with(['attendances' => function ($query) use ($monthInputS, $monthInputE) {
            $query->whereBetween('date', [$monthInputS, $monthInputE]);
        }, 'jabatan'])->get();

        $html = view("admin.import-export.export-absensi-bulan", compact('dataMonth', 'pegawai'))->render();
        $mpdf->WriteHTML($html);
        return $mpdf->Output('Rekap-Bulanan.pdf', 'I');
    }

}
