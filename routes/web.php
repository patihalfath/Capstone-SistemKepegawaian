<?php

use App\Http\Controllers\AbsensiController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\UserAkses;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AttendancesController;
use App\Http\Controllers\Admin\JamKerjaController;
use App\Http\Controllers\Admin\AnalitikController;
use App\Http\Controllers\Users\DetailAbsenController;
use App\Http\Controllers\Users\HomeController;
use App\Http\Controllers\Users\ProfileController;

Route::get('/', function () {
    // return view('welcome');
    return redirect('login');
});


// Route::get('/absensi/export-word', ...) sudah dipindahkan ke dalam group middleware admin di bawah

Route::get('/test', function () {
    return view('layout.app');
})->middleware(UserAkses::class);


Route::middleware(['guest'])->group(function () {
    Route::get('/register', [AuthController::class, 'registerView'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login/submit', [AuthController::class, 'loginSubmit'])->name('login.post');

    // FITUR LUPA PASSWORD
    Route::get('/forgot-password', [AuthController::class, 'forgotPasswordView'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetPasswordView'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth', 'admin:user')->group(function () {

    Route::get('/pegawai/dashboard', [HomeController::class, 'index'])->name('home.pegawai');
    Route::get('/', function () {
        // return route('home.pegawai');
        return redirect()->route('home.pegawai');
    });
    Route::get('/absen', [HomeController::class, 'index'])->name('absen.index');
    Route::get('/user-qrcode', [HomeController::class, 'downloadQr'])->name('user.qrcode');
    Route::post('/absen/masuk', [HomeController::class, 'absenMasukStore'])->name('absen.masukStore');
    Route::post('/absen/keluar', [HomeController::class, 'absenKeluarStore'])->name('absen.keluarStore');
    Route::post('/absen/izin', [HomeController::class, 'izinStore'])->name('absen.izinStore');
    // Route::get('/absenpegawai', DetailAbsenController::class)->name('absen.detail');
    Route::get('/pegawai/detailabsen', DetailAbsenController::class)->name('absen.detail');
    Route::get('/api/absensi', [DetailAbsenController::class, 'getAbsensi']);

    // Route::get('sop/pdf/{title}', [SopController::class, 'viewPdfSop'])->name('sop.pdf');


});

// Route Profile: Dikeluarkan agar bisa diakses SEMUA role yang login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware('auth', 'admin:admin,manager')->group(function () {


    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // ── Analitik Kehadiran ───────────────────────────────────────────────
    Route::get('/admin/analitik',       [AnalitikController::class, 'index'])       ->name('admin.analitik');
    Route::get('/admin/analitik/live',  [AnalitikController::class, 'liveActivity'])->name('admin.analitik.live');
    Route::get('/admin/analitik/stats', [AnalitikController::class, 'statsToday']) ->name('admin.analitik.stats');

    Route::controller(PegawaiController::class)->group(function () {

        // PEGAWAI ROUTE
        Route::get('/admin/pegawai', 'PegawaiIndex')->name('pegawai');
        Route::get('/admin/pegawai/tambah', 'PegawaitampilTambah')->name('pegawai.tambah');
        Route::post('/admin/pegawai/tambah', 'PegawaiStore')->name('pegawai.post');
        Route::get('/admin/pegawai/edit/{id}', 'PegawaiEdit')->name('pegawai.edit');
        Route::put('/admin/pegawai/edit/{id}', 'PegawaiUpdate')->name('pegawai.update');
        Route::delete('/admin/pegawai/{id}', 'PegawaiDelete')->name('pegawai.delete');

        Route::get('/export-pegawai/view/pdf', 'viewpdfPegawai')->name('export-pegawai');
        Route::get('/admin/export-excel-pegawai', 'excelPegawai')->name('excel.pegawai');
        Route::post('/admin/import-excel-pegawai', 'excelPegawaiImport')->name('import.pegawai');

        // JABATAN ROUTE
        Route::get('/admin/jabatan', 'JabatanIndex')->name('jabatan');
        Route::post('/admin/jabatan', 'JabatanStore')->name('jabatan.post');
        Route::delete('/admin/jabatan/{id}', 'JabatanDelete')->name('jabatan.delete');
        Route::get('/admin/jabatan/edit/{id}', 'JabatanEdit')->name('jabatan.edit');
        Route::put('/admin/jabatan/edit/{id}', 'JabatanUpdate')->name('jabatan.update');
        Route::get('/admin/jabatan/tambah', 'JabatanCreate')->name('jabatan.tambah');
        Route::get('/admin/export-excel-jabatan', 'excelJabatan')->name('excel.jabatan');
        Route::post('/admin/import-excel-jabatan', 'excelJabatanImport')->name('import.jabatan');
    });

    Route::controller(JamKerjaController::class)->group(function () {
        Route::get('/admin/jadwal', 'index')->name('admin.jamkerja.index');
        Route::post('/admin/jadwal/update', 'update')->name('admin.jamkerja.update');
        Route::post('/admin/jadwal/store', 'store')->name('admin.jamkerja.store');
        Route::delete('/admin/jadwal/destroy/{id}', 'destroy')->name('admin.jamkerja.destroy');
    });

    Route::controller(AttendancesController::class)->group(function () {
        // 1. HARIAN (Mengarah ke detailAttend.blade.php)
        Route::get('/admin/attendances/list', 'AttendanceInList')->name('listAttendances');

        // 2. MINGGUAN (Mengarah ke detailAttendWeek.blade.php)
        Route::get('/admin/attendances/detail/week', 'AttendancesDetailWeek')->name('detailAttendances');

        // 3. BULANAN (Mengarah ke detailAttendMonth.blade.php)
        Route::get('/admin/attendances/detail/month', 'AttendancesDetailMonth')->name('detailAttendancesMonth');

        // Route Pendukung Lainnya
        Route::get('/admin/attendances', 'AttendanceIn')->name('attendances.in');
        Route::post('/admin/attendances', 'AttendanceInStore')->name('attendances.inPost');
        Route::get('/admin/attendances/out', 'AttendanceOut')->name('attendances.out');
        Route::post('/admin/attendances/out', 'AttendanceOutStore')->name('attendances.outPost');

        Route::get('/admin/attendances/{id}/date', 'DetailAttendancesitem')->name('listAttendances.date');
        Route::put('/admin/attendances/{id}/date/update', 'StatusAttendanceUpdate')->name('listAttendances.update');

        // Export PDF
        Route::get('/export-absensi-minggu/view/pdf', 'viewpdfAbsenWeek')->name('export-absensi-minggu');
        Route::get('/export-absensi-bulan/view/pdf', 'viewpdfAbsenMonth')->name('export-absensi-bulan');

        // Tombol Sinkronisasi Absen (Status Absent Otomatis)
        Route::get('/admin/attendances/sync-absent', 'StatusAbsen')->name('absen.sync');
    });


    // Rute untuk Rekap Data (Harian, Mingguan, Bulanan)
    Route::get('/admin/rekapdata', [PegawaiController::class, 'rekapData'])->name('rekapdata.index');
    Route::get('/admin/rekapdata/export', [PegawaiController::class, 'exportExcel'])->name('rekapdata.export');
    Route::get('/admin/rekapdata/export-word', [PegawaiController::class, 'exportWord'])->name('rekapdata.exportWord');

    // BUG-9 FIX: Route export-word dipindahkan ke dalam middleware admin (hanya admin/manager)
    Route::get('/absensi/export-word', [AbsensiController::class, 'exportWord'])->name('absensi.export-word');
});
