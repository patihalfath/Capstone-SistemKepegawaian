<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    // =====================================================================
    // EXPORT WORD — Rekap Absensi Bulanan
    // =====================================================================
    public function exportWord(Request $request)
    {
        // ── 1. Validasi input ─────────────────────────────────────────────
        $request->validate([
            'date' => 'required|date_format:Y-m',
        ]);

        $dateInput = $request->date; // format: "2026-03"

        // ── 2. Hitung rentang tanggal dalam bulan ─────────────────────────
        $start = Carbon::parse($dateInput)->startOfMonth();
        $end   = Carbon::parse($dateInput)->endOfMonth();

        // Kumpulkan semua tanggal dalam bulan (Carbon objects)
        $dates = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dates[] = $cursor->copy();
            $cursor->addDay();
        }

        // ── 3. Ambil data pegawai + absensi ───────────────────────────────
        $pegawai = Pegawai::with([
            'jabatan',
            'attendances' => function ($q) use ($start, $end) {
                $q->whereBetween('date', [
                    $start->toDateString(),
                    $end->toDateString(),
                ]);
            },
        ])->get();

        // ── 4. Ambil data Kabag Datin ─────────────────────────────────────
        // Sesuaikan kondisi pencarian dengan data aktual di DB Anda
        $kabagDatin = Pegawai::whereHas('jabatan', function ($q) {
            $q->where('jabatan', 'like', '%kabag%')
                ->orWhere('jabatan', 'like', '%kepala%');
        })->first();

        // Fallback: jika tidak ditemukan lewat jabatan, ambil berdasarkan NRP
        if (!$kabagDatin) {
            $kabagDatin = Pegawai::where('nrp', '11050016200871')->first();
        }

        // ── 5. Build array signatures[pegawai_id][tanggal] = base64 ───────
        $signatures = $this->buildSignatures($pegawai, $dates);

        // ── 6. Build base64 TTD Kabag Datin ──────────────────────────────
        $sigKabag = $kabagDatin
            ? $this->imageToBase64($kabagDatin->tanda_tangan)
            : '';

        // ── 7. Render view ke HTML lalu stream sebagai .doc ───────────────
        $html = view('exports.rekap_word_template', compact(
            'pegawai',
            'dates',
            'dateInput',
            'kabagDatin',
            'signatures',   // ← array base64 per pegawai per tanggal
            'sigKabag'      // ← base64 TTD kabag datin
        ))->render();

        $filename = 'Rekap_Absensi_' . Carbon::parse($dateInput)->format('F_Y') . '.doc';

        return response($html, 200, [
            'Content-Type'        => 'application/msword',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'no-cache, no-store, must-revalidate',
        ]);
    }

    // =====================================================================
    // HELPER: Build array signatures
    // Mirip logic drawings() di ExcelExport, tapi output Base64 untuk Word
    // =====================================================================
    private function buildSignatures($pegawai, $dates): array
    {
        $signatures = [];

        foreach ($pegawai as $p) {
            if (empty($p->tanda_tangan)) {
                continue;
            }

            foreach ($dates as $d) {
                $dateStr = $d->toDateString();

                $att = $p->attendances->first(
                    fn($a) => Carbon::parse($a->date)->isSameDay($d)
                );

                // Kondisi sama persis dengan drawings() di Excel:
                // ada record attendance + ada waktu_masuk (berarti benar-benar presensi)
                if ($att && !empty($att->waktu_masuk)) {
                    $base64 = $this->imageToBase64($p->tanda_tangan);
                    if ($base64) {
                        $signatures[$p->id][$dateStr] = $base64;
                    }
                }
            }
        }

        return $signatures;
    }

    // =====================================================================
    // HELPER: Konversi tanda_tangan → data URI Base64
    // Handle 3 kemungkinan isi kolom tanda_tangan di DB:
    //   1. Sudah data URI  : "data:image/png;base64,..."
    //   2. Raw Base64      : string panjang tanpa titik/ekstensi
    //   3. Nama file       : "sig_1234_nama.png"
    // =====================================================================
    private function imageToBase64(?string $ttd): string
    {
        if (empty($ttd)) {
            return '';
        }

        // Case 1: sudah data URI lengkap
        if (str_starts_with($ttd, 'data:image')) {
            return $ttd;
        }

        // Case 2: raw Base64 (tidak ada titik = bukan nama file)
        if (strlen($ttd) > 200 && !str_contains($ttd, '.')) {
            return 'data:image/png;base64,' . $ttd;
        }

        // Case 3: nama file → cari di beberapa path, convert ke Base64
        $searchPaths = [
            public_path('uploads/pegawai/' . $ttd),
            storage_path('app/public/uploads/pegawai/' . $ttd),
            base_path('public/uploads/pegawai/' . $ttd),
        ];

        foreach ($searchPaths as $path) {
            if (file_exists($path)) {
                $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = in_array($ext, ['jpg', 'jpeg']) ? 'image/jpeg' : 'image/png';
                return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
            }
        }

        return ''; // file tidak ditemukan
    }
}
