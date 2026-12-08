<?php

namespace App\Http\Controllers\auth;

use App\Models\User;
use App\Models\pegawai;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;

class AuthController extends Controller
{
    public function registerView() {
        return view('auth.register');
    }

    public function register(Request $request) {
    $request->validate([
        'nip'          => 'nullable|string|unique:pegawai,nip',
        'nrp'          => 'nullable|string|unique:pegawai,nrp',
        'name'         => 'required|string|max:255',
        'email'        => 'required|string|email|unique:users',
        'password'     => 'required|min:8',
        'gender'       => 'required|in:1,2',
        'telepon'      => 'required|numeric',
        'tgl_lahir'    => 'required|date',
        'alamat'       => 'required|string',
        'pangkat'      => 'nullable|string|max:50',
        'gol'          => 'nullable|string|max:50',
        'tanda_tangan' => 'required|string', // Menangkap Base64
    ]);

    try {
        DB::beginTransaction();

        // --- LOGIKA PROSES BASE64 MENJADI FILE ---
        $signatureData = $request->tanda_tangan; // Isinya: data:image/png;base64,xxxx
        
        // Bersihkan prefix base64 jika ada
        if (strpos($signatureData, ',') !== false) {
            $signatureData = explode(',', $signatureData)[1];
        }

        $decodedSignature = base64_decode($signatureData);
        $fileName = 'sig_' . time() . '_' . str_replace(' ', '_', $request->name) . '.png';
        $folderPath = public_path('uploads/pegawai');

        // Pastikan folder ada
        if (!file_exists($folderPath)) {
            mkdir($folderPath, 0777, true);
        }

        // Simpan file ke folder public/uploads/pegawai
        file_put_contents($folderPath . '/' . $fileName, $decodedSignature);
        // ------------------------------------------

        // 1. Create User Account
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'type'     => 0, 
        ]);

        // 2. Create Pegawai Data
        pegawai::create([
            'user_id'       => $user->id, 
            'nip'           => $request->nip,
            'nrp'           => $request->nrp,
            'nama_pegawai'  => $request->name,
            'pangkat'       => $request->pangkat,
            'gol'           => $request->gol,
            'alamat'        => $request->alamat,
            'gender'        => $request->gender,
            'telepon'       => $request->telepon,
            'tgl_lahir'     => $request->tgl_lahir,
            'tanda_tangan'  => $fileName, // SIMPAN NAMA FILENYA SAJA KE DB
            'jabatan_id'    => null, 
        ]);

        DB::commit();
        return redirect()->route('login')->with('success', 'Registrasi Berhasil!');
    } catch (\Exception $e) {
        DB::rollback();
        return back()->withInput()->with('gagal', 'Gagal: ' . $e->getMessage());
    }
}

    public function loginView() {
        if (Auth::check()) {
            // BUG-4 FIX: Gunakan named route yang benar, bukan hardcode '/admin' (404)
            $type = Auth::user()->type;
            if ($type === 'admin' || $type === 'manager') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home.pegawai');
        }
        return view('auth.login');
    }

    public function loginSubmit(Request $request) {
    // 1. Cek apakah ini Login Opsi 2 (NIP/NRP) 
    // Kita cek apakah field 'nip_nrp' ada isinya
    if ($request->filled('nip_nrp')) {
        $pegawai = \App\Models\pegawai::where('nip', $request->nip_nrp)
                    ->orWhere('nrp', $request->nip_nrp)
                    ->first();

        if ($pegawai && $pegawai->user_id) {
            $user = \App\Models\User::find($pegawai->user_id);
            if ($user) {
                Auth::login($user, $request->has('remember')); 
                return $this->handleRedirect($user);
            }
        }
        return back()->with('gagal', 'NIP atau NRP tidak terdaftar')->withInput();
    }

    // 2. Jika 'nip_nrp' kosong, berarti user mencoba Login Opsi 1 (Email + Password)
    // Pastikan validasi tidak menghentikan proses jika input email/password memang dikirim
    $request->validate([
        'email' => 'required_without:nip_nrp|email|nullable',
        'password' => 'required_without:nip_nrp|nullable',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials, $request->has('remember'))) {
        return $this->handleRedirect(Auth::user());
    }

    return back()->with('gagal', 'Email atau Password salah')->withInput();
}

// Helper untuk redirect setelah sukses
private function handleRedirect($user) {
    request()->session()->regenerate();

    // 1. Jika User adalah Admin atau Manager
    if($user->type === 'admin' || $user->type === 'manager' || $user->type == '1'){ 
        return redirect()->intended('/admin/dashboard');
    }

    // 2. Jika User adalah Pegawai (Type 0)
    if($user->type == '0' || $user->type === 'pegawai'){
        return redirect()->intended('/pegawai/dashboard');
    }

    // 3. Default jika tidak memenuhi syarat di atas
    return redirect()->intended('/');
}

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function forgotPasswordView() {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request) {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.exists' => 'Email tidak terdaftar dalam sistem kami.'
        ]);

        $status = Password::sendResetLink($request->only('email'));

        // Mengirimkan 'success' yang akan ditangkap layout.app untuk Swal
        return $status === Password::RESET_LINK_SENT
    ? back()->with('success', 'Link reset password telah dikirim ke email Anda!')
    : back()->withErrors(['email' => 'Gagal mengirimkan link reset password.']);
    }

    public function resetPasswordView($token) {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function updatePassword(Request $request) {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal harus 8 karakter.'
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // Jika sukses, lempar ke login dengan flash session 'success'
        // Jika gagal, kembali dengan error 'email' (token invalid, expired, dll)
        return $status === Password::PASSWORD_RESET
    ? redirect()->route('login')->with('success', 'Password Anda berhasil diperbarui!')
    : back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kadaluwarsa.']);
    }
}