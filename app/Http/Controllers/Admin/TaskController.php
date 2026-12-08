<?php

namespace App\Http\Controllers\Admin;

use App\Models\task;
use App\Models\jabatan;
use App\Models\pegawai;
use App\Models\pegawaiTask;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{
    public function index(Request $request)
{
    $jabatanFilter = $request->input('jabatan');
    $search = $request->input('cari_pegawai');
    $status = $request->input('status');
    
    $jabatan = jabatan::get();

    // 1. Query Utama untuk Tabel
    $pegawai = pegawaiTask::with(['pegawai.jabatan', 'task']) 
    ->when($search, function ($query, $search) {
        return $query->whereHas('pegawai', function ($q) use ($search) {
            $q->where('nama_pegawai', 'like', "%{$search}%")
              ->orWhere('nip', 'like', "%{$search}%")
              ->orWhere('nrp', 'like', "%{$search}%"); // Tambahkan NRP jika perlu
        });
    })
    ->when($jabatanFilter, function ($query, $jabatanFilter) {
        return $query->whereHas('pegawai', function ($q) use ($jabatanFilter) {
            $q->where('jabatan_id', $jabatanFilter);
        });
    })
    ->when($status, function ($query, $status) {
        return $query->where('status', $status);
    })
    ->latest()
    ->paginate(10);

    // 2. Perbaikan Logika Count (Langsung ke kolom status di pegawai_task)
    $statusCount  = pegawaiTask::count();
    $pendingCount = pegawaiTask::where('status', 'pending')->count();
    $processCount = pegawaiTask::where('status', 'process')->count();
    $doneCount    = pegawaiTask::where('status', 'done')->count();

    return view('admin.task.task', compact(
        'pegawai', 
        'jabatan', 
        'statusCount', 
        'pendingCount', 
        'processCount', 
        'doneCount'
    ));
}


    public function create(Request $request) {
    // Mengambil semua data task tanpa filter bagian
    $task = task::get();

    // Mengambil semua data pegawai dengan relasi jabatan dan shift
    $pegawai = pegawai::with('jabatan')->get();

    // Mengirimkan data ke view tanpa variabel bagian dan sop
    return view('admin.task.tambah', compact('task', 'pegawai'));
}

    public function store(Request $request) {
    // 1. Validasi
    $request->validate([
        'tugasInput'    => 'required|min:3|max:30',
        'descInput'     => 'required|min:3|max:50',
        'mulaiInput'    => 'required',
        'deadlineInput' => 'required',
        'fileInput'     => 'nullable|mimes:pdf,doc,docx,jpg,png|max:2048', // Tambahkan validasi file
    ], [
        'tugasInput.required' => 'Title wajib diisi',
        'descInput.required'  => 'Deskripsi wajib diisi',
        'min'                 => 'Input minimal memiliki 3 karakter',
        'max'                 => 'Input karakter terlalu panjang',
    ]);

    // 2. Siapkan data dasar
    $data = [
        'tugas'          => $request->tugasInput,
        'desc'           => $request->descInput,
        'waktu_mulai'    => $request->mulaiInput,
        'waktu_deadline' => $request->deadlineInput,
    ];

    // 3. LOGIC UPLOAD FILE (Tambahkan ini)
    if ($request->hasFile('fileInput')) {
        $file = $request->file('fileInput');
        $namaFile = time() . '_' . $file->getClientOriginalName();
        
        // Simpan fisik file ke storage/app/public/tugas
        $file->storeAs('public/tugas', $namaFile);
        
        // Masukkan nama file ke dalam array $data agar ikut tersimpan ke DB
        $data['file'] = $namaFile; 
    }

    // 4. Simpan ke database
    $taskStore = task::create($data);

    return redirect()->route('task.create')->with('success', 'Tugas berhasil dibuat dengan lampiran!');
}

    public function edit($id) {
    // Mencari data task berdasarkan ID
    $task = task::find($id);

    // Jika task tidak ditemukan, opsional bisa tambahkan proteksi
    if (!$task) {
        return redirect()->route('task.create')->with('error', 'Data tidak ditemukan');
    }

    // Hanya mengirimkan variabel $task ke view
    return view('admin.task.edit', compact('task'));
}

    public function update(Request $request, string $id){
        $request->validate([
        'tugasInput'    => 'required|min:3|max:30',
        'descInput'     => 'required|min:3|max:50',
        'mulaiInput'    => 'required',
        'deadlineInput' => 'required',
    ], [
        'tugasInput.required' => 'Title wajib diisi',
        'descInput.required'  => 'Deskripsi wajib diisi',
        'min'                 => 'Input minimal memiliki 3 karakter',
        'max'                 => 'Input karakter terlalu panjang',
    ]);

        $data = [
        'tugas'          => $request->tugasInput,
        'desc'           => $request->descInput,
        'waktu_mulai'    => $request->mulaiInput,
        'waktu_deadline' => $request->deadlineInput,
    ];

        // dd($data);

        $taskStore = task::create($data);

    return redirect()->route('task.create');
    }


    public function destroy(string $id){
        // dd($request->all());
        task::where('id', $id)->delete();
        return redirect()->route('task.create');
    }

    public function detailTask($id) {
    // Mencari data task dengan relasi yang masih diperlukan (misal: pegawai/user jika ada)
    $task = task::find($id);

    // Cek jika data task tidak ditemukan agar tidak error
    if (!$task) {
        return redirect()->back()->with('error', 'Data Task tidak ditemukan.');
    }

    // Mengembalikan view hanya dengan variabel task
    return view('admin.task.detail', compact('task'));
}

    public function storePegawai(Request $request) {
    // 1. Validasi tetap sama karena masih butuh input tasks dan pegawai
    $request->validate([
        'tasks'        => 'required',
        'pegawaiInput' => 'required',
    ], [
        'tasks.required'        => 'Pilih Tugas Terlebih Dahulu',
        'pegawaiInput.required' => 'Pilih Pegawai Yang Ingin Di Beri Tugas',
    ]);
    
    $pegawaiIdd = $request->pegawaiInput;
    $tugas = $request->tasks;

    // 2. Hapus relasi 'bagian' dari with()
    $pegawaiId = pegawai::with('jabatan',)->findMany($request->pegawaiInput);

    // 3. Pengecekan duplikasi tugas
    $checkPegawaiTask = pegawaiTask::whereIn('pegawai_id', (array)$pegawaiIdd)
        ->whereIn('task_id', (array)$tugas)
        ->exists();

    if ($checkPegawaiTask) {
        return redirect()->route('task.create')->with('info', 'Ada beberapa tugas yang sudah diberikan kepada pegawai');
    }
    
    // 4. Proses Sync tugas ke pegawai
    foreach ($pegawaiId as $pegawai) {
        $pegawai->tasks()->syncWithoutDetaching($tugas);
    }

    return redirect()->route('task.index');
}

    public function statusTask($id) {
    // 1. Ambil data pegawaiTask dengan relasi pegawai dan task saja
    $pegawaitask = pegawaiTask::with('pegawai', 'task')->find($id);

    // 2. Proteksi jika data tidak ditemukan
    if (!$pegawaitask) {
        return redirect()->back()->with('error', 'Data status tugas tidak ditemukan.');
    }

    // 3. Hapus variabel $sop dan kembalikan hanya variabel yang diperlukan
    return view('admin.task.detailStatus', compact('pegawaitask'));
}

    public function ubahStatus(Request $request,$id){
        $pegawaitask = pegawaiTask::with('pegawai','task')->find($id);
        $pegawai_id = $pegawaitask->pegawai_id;  // Mendapatkan pegawai_id
        $task_id = $pegawaitask->task_id;        // Mendapatkan task_id
        $status = $request->statusTask;

        $pegawai = Pegawai::find($pegawai_id);
        $pegawai->tasks()->updateExistingPivot($task_id , [
            'status' => $status,

        ]);

        return redirect()->route('task.index');
    }

    public function buktiTask($id){
        $pegawaitask = pegawaiTask::with('pegawai','task')->find($id);
        $buktiPath = public_path('bukti')."/".$pegawaitask->bukti;
    
      

        return view('user.task.buktiTask', compact('pegawaitask', 'buktiPath'));
    }
}
