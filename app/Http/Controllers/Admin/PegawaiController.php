<?php

namespace App\Http\Controllers\Admin;

use App\Exports\JabatanExport;
use App\Exports\PegawaiExport;
use Carbon\Carbon;
use App\Models\User;
use App\Models\jabatan;
use App\Models\pegawai;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Imports\JabatanImport;
use App\Imports\PegawaiImport;
use Illuminate\Support\Facades\File;
use App\Exports\RekapAbsensiExport;
use Maatwebsite\Excel\Facades\Excel;


class PegawaiController extends Controller
{

    //INDEX

    // Cari fungsi PegawaiIndex di PegawaiController.php dan ubah menjadi:

    public function PegawaiIndex()
    {
        $max_data = 5;

        // Tambahkan 'user' di sini
        $pegawai = Pegawai::with(['jabatan', 'user'])->get();

        return view('admin.pegawai.pegawai', compact('pegawai'));
    }

    public function PegawaitampilTambah()
    {
        $jabatan = Jabatan::all();

        return view('admin.pegawai.tambah', compact('jabatan'));
    }

    public function JabatanIndex()
    {

        $max_data = 5;

        $jabatan = Jabatan::get();


        return view('admin.pegawai.jabatan.jabatan', compact('jabatan'));
    }

    // INSERT DATA

    public function PegawaiStore(Request $request)
    {
        try {
            // 1. VALIDASI DATA (Sesuai permintaan: required, max string, dan tanda tangan sebagai string)
            $request->validate([
                'name'          => 'required|string|min:3|max:255',
                'nip'           => 'nullable|string|max:50',
                'nrp'           => 'nullable|string|max:50',
                'pangkat'       => 'nullable|string|max:100',
                'gol'           => 'nullable|string|max:20',
                'jabatan'       => 'required|exists:jabatan,id',
                'telepon'       => 'required|string|max:20',
                'email'         => 'required|email|unique:users,email',
                'password'      => 'required|string|min:8',
                'gender'        => 'required|in:1,2',
                'tgl_lahir'     => 'required|date',
                'alamat'        => 'nullable|string|max:500',
                'tanda_tangan'  => 'required|string', // Validasi string Base64 dari canvas
            ]);

            // 2. PROSES TANDA TANGAN (Base64 to Image File)
            $signature_name = null;
            if ($request->tanda_tangan) {
                $data_uri = $request->tanda_tangan;

                // Pisahkan metadata base64 dengan datanya
                if (preg_match('/^data:image\/(\w+);base64,/', $data_uri, $type)) {
                    $data = substr($data_uri, strpos($data_uri, ',') + 1);
                    $type = strtolower($type[1]); // png

                    $data = base64_decode($data);
                    if ($data === false) {
                        return back()->withErrors('Gagal memproses tanda tangan.');
                    }
                } else {
                    return back()->withErrors('Format tanda tangan tidak valid.');
                }

                $signature_name = "sig_" . time() . "_" . Str::slug($request->name) . "." . $type;
                $target_path = public_path('uploads/pegawai');

                // Buat folder jika belum ada
                if (!File::isDirectory($target_path)) {
                    File::makeDirectory($target_path, 0777, true, true);
                }

                // Simpan file tanda tangan ke folder public/uploads/pegawai
                File::put($target_path . '/' . $signature_name, $data);
            }

            // 3. SIMPAN DATA PEGAWAI
            $pegawai = Pegawai::create([
                'nama_pegawai'  => $request->name,
                'nip'           => $request->nip,
                'nrp'           => $request->nrp,
                'pangkat'       => $request->pangkat,
                'gol'           => $request->gol,
                'jabatan_id'    => $request->jabatan,
                'telepon'       => $request->telepon,
                'gender'        => $request->gender,
                'tgl_lahir'     => $request->tgl_lahir,
                'alamat'        => $request->alamat,
                'tanda_tangan'  => $signature_name,
                // Foto diset null atau kosong karena inputnya dihapus
                'foto'          => null,
            ]);

            // 4. BUAT AKUN USER
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => bcrypt($request->password),
                'type'     => '0', // Default type pegawai
            ]);

            // 5. HUBUNGKAN PEGAWAI DENGAN USER
            $pegawai->update(['user_id' => $user->id]);

            return redirect()->route('pegawai')->with('success', 'Pegawai Berhasil Ditambahkan!');
        } catch (\Exception $e) {
            // BUG-7 FIX: Log error agar bisa dianalisis, jangan biarkan silent
            \Illuminate\Support\Facades\Log::error('PegawaiStore gagal: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal Menambahkan Pegawai: ' . $e->getMessage());
        }
    }

    public function JabatanStore(Request $request)
    {
        try {
            $request->validate([
                'jabatan'  => 'required|min:3|max:50',
                'deskripsi' => 'required|min:3|max:50',
            ], [
                'jabatan.required' => 'Jabatan wajib diisi',
                'deskripsi.required' => 'Deskripsi wajib diisi',
                'min' => 'Input minimal memiliki 3 karakter',
                'max' => 'Input maximal memiliki 50 karakter',
            ]);

            $data = [
                'jabatan' => $request->input('jabatan'),
                'deskripsi' => $request->input('deskripsi'),
            ];

            // dd($data);

            Jabatan::create($data);

            return redirect()->route('jabatan')
                ->with('success', 'Jabatan Berhasil Ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal Menambahkan Jabatan!');
        }
    }

    // EDIT DATA

    public function PegawaiEdit($id)
    {
        $pegawai = Pegawai::find($id);

        $jabatan = Jabatan::all();

        return view('admin.pegawai.edit', compact('pegawai', 'jabatan'));
    }

    public function PegawaiUpdate(Request $request, string $id)
    {
        try {
            // 1. Cari datanya
            $pegawai = Pegawai::findOrFail($id);

            // 2. Validasi (NIP & NRP di-ignore biar gak bentrok sama diri sendiri)
            $request->validate([
                'nip'          => 'required|unique:pegawai,nip,' . $id,
                'nrp'          => 'nullable|unique:pegawai,nrp,' . $id,
                'nama_pegawai' => 'required',
                'jabatan'      => 'required', // Pastikan input jabatan ada isinya
            ]);

            // 3. Update data satu-satu (Cara paling aman)
            $pegawai->nama_pegawai = $request->nama_pegawai;
            $pegawai->nip          = $request->nip;
            $pegawai->nrp          = $request->nrp;
            $pegawai->pangkat      = $request->pangkat;
            $pegawai->gol          = $request->gol;

            // KUNCI UTAMA: Masukin input 'jabatan' (nilainya "2") ke kolom 'jabatan_id'
            $pegawai->jabatan_id   = $request->jabatan;

            // 4. Handle Foto (Jika ada upload baru)
            if ($request->hasFile('foto')) {
                $uploadPath = public_path('uploads/pegawai');

                if ($pegawai->foto && File::exists($uploadPath . '/' . $pegawai->foto)) {
                    File::delete($uploadPath . '/' . $pegawai->foto);
                }
                $image = $request->file('foto');
                $image_name = "foto_" . time() . "_" . $image->getClientOriginalName();
                $image->move($uploadPath, $image_name);
                $pegawai->foto = $image_name;
            }

            if ($request->hasFile('tanda_tangan')) {
                $targetPath = public_path('uploads/pegawai');

                // Hapus tanda tangan lama jika ada file baru yang diunggah
                if ($pegawai->tanda_tangan && File::exists($targetPath . '/' . $pegawai->tanda_tangan)) {
                    File::delete($targetPath . '/' . $pegawai->tanda_tangan);
                }

                $signature = $request->file('tanda_tangan');
                $signature_name = "sig_" . time() . "_" . str_replace(' ', '_', $pegawai->nama_pegawai) . ".png";
                $signature->move($targetPath, $signature_name);

                // Simpan nama file baru ke database
                $pegawai->tanda_tangan = $signature_name;
            }
            // 5. Simpan ke database
            $pegawai->save();

            return redirect()->route('pegawai')->with('success', 'Pegawai Berhasil Diperbarui!');
        } catch (\Exception $e) {
            // BUG-7 FIX: Log error agar bisa dianalisis
            \Illuminate\Support\Facades\Log::error('PegawaiUpdate gagal: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal Memperbarui Pegawai: ' . $e->getMessage());
        }
    }

    public function JabatanEdit($id)
    {
        $jabatan = Jabatan::find($id);

        return view('admin.pegawai.jabatan.edit', compact('jabatan'));
    }

    public function JabatanUpdate(Request $request, string $id)
    {
        try {
            $jabatan = Jabatan::find($id);
            $request->validate([
                'jabatan'  => 'required|min:3|max:50',
                'deskripsi' => 'required|min:3|max:50',
            ], [
                'jabatan.required' => 'Jabatan wajib diisi',
                'deskripsi.required' => 'Deskripsi wajib diisi',
                'min' => 'Input minimal memiliki 3 karakter',
                'max' => 'Input maximal memiliki 50 karakter',
            ]);

            $data = [
                'jabatan' => $request->input('jabatan'),
                'deskripsi' => $request->input('deskripsi'),
            ];

            // dd($data);

            Jabatan::where('id', $id)->update($data);

            return redirect()->route('jabatan')
                ->with('success', 'Jabatan Berhasil Diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal Memperbarui Jabatan!');
        }
    }

    // Tambahkan fungsi ini di PegawaiController.php
    public function JabatanCreate()
    {
        return view('admin.pegawai.jabatan.tambah');
        // Pastikan file tambahnya ada di folder: resources/views/admin/pegawai/jabatan/tambah.blade.php
    }

    //DELETE DATA

    public function PegawaiDelete(Request $request, string $id)
    {
        try {
            $pegawai = Pegawai::findOrFail($id);

            $uploadPath = public_path('uploads/pegawai');

            // Hapus Foto
            if ($pegawai->foto && File::exists($uploadPath . '/' . $pegawai->foto)) {
                File::delete($uploadPath . '/' . $pegawai->foto);
            }

            // Hapus Tanda Tangan
            if ($pegawai->tanda_tangan && File::exists($uploadPath . '/' . $pegawai->tanda_tangan)) {
                File::delete($uploadPath . '/' . $pegawai->tanda_tangan);
            }

            // Hapus User
            if ($pegawai->user_id) {
                User::where('id', $pegawai->user_id)->delete();
            }

            // Hapus Pegawai
            $pegawai->delete();

            return redirect()->route('pegawai')
                ->with('success', 'Pegawai Berhasil Dihapus!');
        } catch (\Exception $e) {
            // BUG-7 FIX: Log error agar bisa dianalisis
            \Illuminate\Support\Facades\Log::error('PegawaiDelete gagal: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal Menghapus Pegawai: ' . $e->getMessage());
        }
    }

    public function JabatanDelete(Request $request, string $id)
    {
        try {
            $jabatan = Jabatan::find($id);
            Jabatan::where('id', $id)->delete();
            return redirect()->route('jabatan')
                ->with('success', 'Jabatan Berhasil Dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal Menghapus Jabatan!');
        }
    }

    public function viewpdfPegawai()
    {
        // Menggunakan Landscape agar kolom NRP, Pangkat, dan Tanda Tangan muat dengan lega
        $mpdf = new \Mpdf\Mpdf(['orientation' => 'L']);

        // Mengambil data pegawai hanya dengan relasi jabatan
        $pegawai = Pegawai::with(['jabatan'])
            ->orderBy('nip', 'asc')
            ->get();

        // Render view ke HTML
        // Pastikan file blade ini sudah disesuaikan kolomnya
        $html = view("admin.import-export.export-pegawai", compact('pegawai'))->render();

        $mpdf->WriteHTML($html);

        $fileName = 'Laporan-Data-Pegawai-' . date('d-m-Y') . '.pdf';

        // 'I' untuk membuka di browser, 'D' jika ingin langsung download
        return $mpdf->Output($fileName, 'I');
    }

    public function excelJabatan()
    {
        // return Excel::download(new BagianExport, 'bagian-'.Carbon::now()->timestamp.'.xlsx');
        return (new JabatanExport)->download('jabatan-' . Carbon::now()->timestamp . '.xlsx');
    }

    public function excelPegawai()
    {
        // return Excel::download(new BagianExport, 'bagian-'.Carbon::now()->timestamp.'.xlsx');
        return (new PegawaiExport)->download('pegawai-' . Carbon::now()->timestamp . '.xlsx');
    }

    public function excelJabatanImport(Request $request)
    {
        // dd($request->file('file'));
        if ($request->hasFile('file')) {
            Excel::import(new JabatanImport, $request->file('file'));
        } else {
            return back()->withErrors('No file uploaded');
        }


        return redirect()->route('jabatan');
    }

    public function excelPegawaiImport(Request $request)
    {
        // dd($request->file('file'));
        if ($request->hasFile('file')) {
            Excel::import(new PegawaiImport, $request->file('file'));
        } else {
            return back()->withErrors('No file uploaded');
        }


        return redirect()->route('pegawai');
    }


    public function rekapData(Request $request)
    {
        $filterType = $request->input('type', 'day');
        $dateInput = $request->input('date', date('Y-m-d'));
        $search = $request->input('search');

        $parsedDate = Carbon::parse($dateInput);

        // RANGE TANGGAL
        if ($filterType == 'week') {
            $start = $parsedDate->copy()->startOfWeek();
            $end = $parsedDate->copy()->endOfWeek();
        } elseif ($filterType == 'month') {
            $start = $parsedDate->copy()->startOfMonth();
            $end = $parsedDate->copy()->endOfMonth();
        } else {
            $start = $end = $parsedDate;
        }

        // LIST TANGGAL
        $dates = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            // Jika BUKAN hari Sabtu (6) dan BUKAN hari Minggu (0)
            if (!$d->isWeekend()) {
                $dates[] = $d->copy();
            }
        }

        // QUERY DATA
        $pegawai = Pegawai::with([
            'jabatan',
            'attendances' => function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
            }
        ])
            ->when($search, function ($q) use ($search) {
                $q->where('nama_pegawai', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            })
            ->paginate(15);

        return view('admin.rekapdata', [
            'pegawai' => $pegawai,
            'dates' => $dates,
            'filterType' => $filterType,
            'dateInput' => $dateInput,
            'search' => $search
        ]);
    }

    public function exportExcel(Request $request)
    {
        $filterType = $request->input('type', 'day');
        $dateInput = $request->input('date', date('Y-m-d'));
        $search = $request->input('search');

        $parsedDate = Carbon::parse($dateInput);

        if ($filterType == 'week') {
            $start = $parsedDate->copy()->startOfWeek();
            $end = $parsedDate->copy()->endOfWeek();
        } elseif ($filterType == 'month') {
            $start = $parsedDate->copy()->startOfMonth();
            $end = $parsedDate->copy()->endOfMonth();
        } else {
            $start = $end = $parsedDate;
        }

        $dates = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            /** * MODIFIKASI DISINI: 
             * !$d->isWeekend() akan memfilter agar hari Sabtu dan Minggu 
             * tidak dimasukkan ke dalam array $dates.
             */
            if (!$d->isWeekend()) {
                $dates[] = $d->copy();
            }
        }

        $fileName = "Rekap_Absensi_{$filterType}_{$dateInput}.xlsx";

        return Excel::download(
            new RekapAbsensiExport($start, $end, $dates, $search),
            $fileName
        );
    }

    public function exportWord(Request $request)
    {
        $filterType = $request->input('type', 'day');
        $dateInput = $request->input('date', date('Y-m-d'));
        $search = $request->input('search');

        $parsedDate = Carbon::parse($dateInput);

        if ($filterType == 'week') {
            $start = $parsedDate->copy()->startOfWeek();
            $end = $parsedDate->copy()->endOfWeek();
        } elseif ($filterType == 'month') {
            $start = $parsedDate->copy()->startOfMonth();
            $end = $parsedDate->copy()->endOfMonth();
        } else {
            $start = $end = $parsedDate;
        }

        $dates = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            // HANYA TAMBAHKAN JIKA BUKAN SABTU (6) ATAU MINGGU (7)
            if (!$d->isWeekend()) {
                $dates[] = $d->copy();
            }
        }

        $pegawai = Pegawai::with([
            'jabatan',
            'attendances' => function ($q) use ($start, $end) {
                $q->whereBetween('date', [$start->toDateString(), $end->toDateString()]);
            }
        ])->get();

        // AMBIL DATA KABAG DATIN UNTUK TANDA TANGAN (Sesuaikan NIP/Nama)
        $kabagDatin = Pegawai::where('nama_pegawai', 'LIKE', '%Syahrul Romadhan%')->first();

        $view = view('admin.rekap_word_template', [
            'pegawai' => $pegawai,
            'dates' => $dates,
            'dateInput' => $dateInput,
            'kabagDatin' => $kabagDatin // Kirim data ini ke view
        ])->render();

        $fileName = "Rekap_Absensi_" . date('F_Y', strtotime($dateInput)) . ".doc";

        return response($view)
            ->header('Content-Type', 'application/vnd.ms-word')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
    }
}
