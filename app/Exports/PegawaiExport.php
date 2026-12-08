<?php

namespace App\Exports;

use App\Models\pegawai;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PegawaiExport implements FromQuery, WithMapping, WithHeadings
{
    use Exportable;

    public function query()
    {
        // Mengambil data pegawai beserta relasi jabatannya
        return pegawai::with('jabatan');
    }

    /**
    * Mendefinisikan data apa saja yang masuk ke setiap kolom
    */
    public function map($pegawai): array {
        return [
            $pegawai->nip,
            $pegawai->nrp,           // Tambahan NRP
            $pegawai->nama_pegawai,
            $pegawai->pangkat,       // Tambahan Pangkat
            $pegawai->gol,           // Tambahan Golongan
            $pegawai->jabatan->jabatan ?? '-', // Mengambil nama jabatan dari relasi
            $pegawai->gender == 1 ? 'Laki-laki' : 'Perempuan', // Format gender agar lebih terbaca
            $pegawai->telepon,
            $pegawai->alamat,
            $pegawai->tgl_lahir,
        ];
    }

    /**
    * Mendefinisikan Header/Judul Kolom di Excel
    */
    public function headings(): array
    {
        return [
            "NIP", 
            "NRP", 
            "Nama Pegawai", 
            "Pangkat", 
            "Golongan", 
            "Jabatan", 
            "Gender", 
            "Telepon", 
            "Alamat", 
            "Tanggal Lahir"
        ];
    }
}