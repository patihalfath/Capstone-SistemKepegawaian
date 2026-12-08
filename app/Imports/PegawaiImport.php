<?php

namespace App\Imports;

use App\Models\jabatan;
use App\Models\pegawai;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PegawaiImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            // Mencari ID Jabatan berdasarkan nama teks di Excel
            $jabatan = jabatan::where('jabatan', $row['jabatan'])->first();

            pegawai::create([
                'nip'           => $row['nip'],
                'nrp'           => $row['nrp'] ?? null,
                'nama_pegawai'  => $row['nama_pegawai'],
                'pangkat'       => $row['pangkat'] ?? null,
                'gol'           => $row['golongan'] ?? null,
                'alamat'        => $row['alamat'],
                'gender'        => ($row['gender'] == 'Laki-laki' || $row['gender'] == '1') ? 1 : 2,
                'tgl_lahir'     => $this->transformDate($row['tanggal_lahir']),
                'jabatan_id'    => $jabatan ? $jabatan->id : null,
                'foto'          => $row['foto'] ?? null,
                'tanda_tangan'  => $row['tanda_tangan'] ?? null, // Tambahan Kolom Tanda Tangan
                'telepon'       => $row['telepon'] ?? null,
                'user_id'       => null, // Biasanya user_id dihubungkan manual atau via sistem akun
            ]);
        }
    }

    /**
     * Helper untuk mengubah format tanggal Excel menjadi format database
     */
    private function transformDate($value)
    {
        if (empty($value)) return null;

        if (is_numeric($value)) {
            return \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value)->format('Y-m-d');
        }
        
        return date('Y-m-d', strtotime($value));
    }
}