<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jabatan;
use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Support\Str;

class DummyPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Daftar jabatan unik
        $jabatanList = [
            ['nama' => 'Kepala Biro Kepegawaian', 'deskripsi' => 'Memimpin biro kepegawaian'],
            ['nama' => 'Kabag Perencanaan', 'deskripsi' => 'Kepala Bagian Perencanaan'],
            ['nama' => 'Analis SDM Aparatur', 'deskripsi' => 'Menganalisis SDM'],
            ['nama' => 'Ahli IT', 'deskripsi' => 'Menangani infrastruktur IT'],
            ['nama' => 'Staf Administrasi', 'deskripsi' => 'Mengurus administrasi umum'],
        ];

        $jabatans = [];
        foreach ($jabatanList as $j) {
            $jabatans[] = Jabatan::firstOrCreate(
                ['jabatan' => $j['nama']],
                ['deskripsi' => $j['deskripsi']]
            );
        }

        // Data dummy pegawai yang akan dimasukkan
        $pegawaiDummies = [
            [
                'name' => 'Samuel',
                'email' => 'samuel@kemhan.go.id',
                'nip' => '19700101200001',
                'nrp' => '10001',
                'pangkat' => 'Pembina Utama',
                'gol' => 'IV/e',
                'gender' => 1,
                'jabatan_id' => $jabatans[0]->id,
            ],
            [
                'name' => 'Patih',
                'email' => 'patih@kemhan.go.id',
                'nip' => '19800202201002',
                'nrp' => '10002',
                'pangkat' => 'Pembina',
                'gol' => 'IV/a',
                'gender' => 1,
                'jabatan_id' => $jabatans[1]->id,
            ],
            [
                'name' => 'Nina',
                'email' => 'nina@kemhan.go.id',
                'nip' => '19850303201503',
                'nrp' => '10003',
                'pangkat' => 'Penata Tk. I',
                'gol' => 'III/d',
                'gender' => 2,
                'jabatan_id' => $jabatans[2]->id,
            ],
            [
                'name' => 'Wisnu',
                'email' => 'wisnu@kemhan.go.id',
                'nip' => '19900404202004',
                'nrp' => '10004',
                'pangkat' => 'Penata',
                'gol' => 'III/c',
                'gender' => 1,
                'jabatan_id' => $jabatans[3]->id,
            ],
            [
                'name' => 'Ina',
                'email' => 'ina@kemhan.go.id',
                'nip' => '19950505202205',
                'nrp' => '10005',
                'pangkat' => 'Pengatur',
                'gol' => 'II/c',
                'gender' => 2,
                'jabatan_id' => $jabatans[4]->id,
            ]
        ];

        foreach ($pegawaiDummies as $pd) {
            // Cek user apakah sudah ada, kalau belum buat
            $user = User::firstOrCreate(
                ['email' => $pd['email']],
                [
                    'name' => $pd['name'],
                    'password' => bcrypt('password123'),
                    'type' => 0, // 0 = User/Pegawai
                ]
            );

            // Buat pegawai
            Pegawai::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nip' => $pd['nip'],
                    'nrp' => $pd['nrp'],
                    'nama_pegawai' => $pd['name'],
                    'pangkat' => $pd['pangkat'],
                    'gol' => $pd['gol'],
                    'jabatan_id' => $pd['jabatan_id'],
                    'alamat' => 'Jl. Merdeka No. ' . rand(10, 99),
                    'gender' => $pd['gender'],
                    'tgl_lahir' => '1980-01-01',
                    'telepon' => '0812' . rand(10000000, 99999999),
                ]
            );
        }
    }
}
