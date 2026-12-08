<?php

namespace App\Http\Controllers\Users;

use App\Models\task;
use App\Models\pegawai;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\pegawaiTask;
use Illuminate\Support\Facades\Auth;

class UserTaskController extends Controller
{
    public function index(Request $request){
        $userId = Auth::user()->id;
        $status = $request->input('status');

        $pending = 'pending';
        $proses = 'process';
        $done = 'done';

        // Filter task berdasarkan user yang sedang login
        $pegawai = pegawaiTask::with('pegawai', 'task')
            ->when($status, function($query, $status) {
                return $query->where('status', $status);
            })
            ->whereHas('pegawai', function($query) use ($userId) {
                $query->where('pegawai.user_id', $userId);
            })
            ->get();

        // Statistik counts (Tetap sama karena tidak melibatkan SOP/Bagian)
        $allCount = pegawaiTask::whereHas('pegawai', function($query) use ($userId) {
                $query->where('user_id', $userId);
            })->count();

        $pendingCount = pegawaiTask::where('status', 'pending')
            ->whereHas('pegawai', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->count();

        $prosesCount = pegawaiTask::where('status', 'process')
            ->whereHas('pegawai', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->count();

        $doneCount = pegawaiTask::where('status', 'done')
            ->whereHas('pegawai', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->count();

        return view('user.task.task', compact('pegawai','allCount','pendingCount','prosesCount','doneCount'));
    }

    public function detailTask($id){
        // Menghapus pengambilan data SOP karena model/relasi sudah tidak dipakai
        $pegawaitask = pegawaiTask::with('pegawai','task')->find($id);
        
        if (!$pegawaitask) {
            return redirect()->back()->with('gagal', 'Tugas tidak ditemukan');
        }

        // Return view tanpa variabel $sop
        return view('user.task.detailTask', compact('pegawaitask'));
    }

    public function statusTask(Request $request, string $id){
        $pegawaitask = pegawaiTask::with('pegawai','task')->find($id);

        // BUG-8 FIX: Cek jika task tidak ditemukan
        if (!$pegawaitask) {
            return redirect()->route('usertask.index')->with('gagal', 'Tugas tidak ditemukan');
        }

        $pegawai_id = $pegawaitask->pegawai_id;
        $task_id    = $pegawaitask->task_id;

        // BUG-8 FIX: Inisialisasi $file_name = null agar tidak undefined jika tidak ada upload
        $file_name = null;

        $request->validate([
            'statusTask' => 'required',
            'buktiFile'  => 'file|mimes:jpg,jpeg,png,pdf|max:5048',
        ],[
            'statusTask.required' => 'Pilih Status',
            'max'                 => 'File Maksimal 5 MB',
        ]);

        $title = str_replace(' ', '', $request->titleTask);
        $status = $request->statusTask;

        if($status === 'done'){
            $request->validate([
                'buktiFile' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5048',
            ],[
                'buktiFile.required' => 'Upload File Bukti Terlebih Dahulu',
            ]);
        }

        if ($request->hasFile('buktiFile')) {
            if (isset($pegawaitask->bukti) && file_exists(public_path('bukti')."/".$pegawaitask->bukti)) {
                unlink(public_path('bukti')."/".$pegawaitask->bukti);
            }

            $file = $request->file('buktiFile');
            $fileNameOrigin = $file->getClientOriginalName();
            $cleaned_name = str_replace(' ', '_', $fileNameOrigin);
            $file_name = time()."_". "$title" ."_".$cleaned_name;
            $file->move(public_path('bukti'), $file_name);
        }

        $pegawai = Pegawai::find($pegawai_id);
        $pegawai->tasks()->updateExistingPivot($task_id , [
            'status' => $status,
            'bukti'  => isset($file_name) ? $file_name : $pegawaitask->bukti
        ]);

        return redirect()->route('usertask.index');
    }

    public function buktiTask($id){
        $pegawaitask = pegawaiTask::with('pegawai','task')->find($id);
        $buktiPath = public_path('bukti')."/".$pegawaitask->bukti;

        return view('user.task.buktiTask', compact('pegawaitask', 'buktiPath'));
    }
}