<?php

namespace Database\Seeders;

use App\Models\jabatan;
use App\Models\pegawai;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // 1. Buat Jabatan Default untuk kebutuhan data pegawai nanti
    $jabatanStaff = jabatan::firstOrCreate(['jabatan' => 'Staff']);

    // 2. Buat User Admin (Murni hanya di tabel users)
    User::create([
        'name'     => 'Administrator',
        'email'    => 'admin@gmail.com',
        'password' => bcrypt('admin123'),
        'type'     => 2, // 2 = Admin (Cek casting di model User)
    ]);

    // 3. Buat User Pegawai (User + Data Pegawai)
    $userPegawai = User::create([
        'name'     => 'Budi Pegawai',
        'email'    => 'pegawai@gmail.com',
        'password' => bcrypt('pegawai123'),
        'type'     => 0, // 0 = User/Pegawai
    ]);

    // Hanya Budi yang dibuatkan data di tabel pegawai
    pegawai::create([
        'user_id'      => $userPegawai->id,
        'nip'          => '19900101202301',
        'nrp'          => '7700123',
        'nama_pegawai' => 'Budi Pegawai',
        'pangkat'      => 'Pengatur',
        'gol'          => 'II/c',
        'jabatan_id'   => $jabatanStaff->id,
        'alamat'       => 'Jl. Contoh No. 123',
        'gender'       => 1,
        'tgl_lahir'    => '1990-05-15',
        'telepon'      => '08123456789',
    ]);

    // 4. Opsional: Buat data dummy pegawai lainnya via Factory
    // Pastikan PegawaiFactory juga membuatkan User secara otomatis
    pegawai::factory(5)->create();
}
}
