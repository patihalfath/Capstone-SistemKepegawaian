<?php

namespace App\Exports;

use App\Models\Pegawai;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithDrawings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\MemoryDrawing;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class RekapAbsensiExport implements FromCollection, WithMapping, WithStyles, WithDrawings, WithHeadings
{
    protected $start, $end, $dates, $search, $dataPegawai;

    public function __construct($start, $end, $dates, $search = null)
    {
        $this->start = $start;
        $this->end = $end;
        $this->dates = $dates; 
        $this->search = $search;
    }

    public function collection()
    {
        $this->dataPegawai = Pegawai::with(['jabatan', 'attendances' => function ($q) {
            $q->whereBetween('date', [$this->start->toDateString(), $this->end->toDateString()]);
        }])
        ->when($this->search, function ($q) {
            $q->where('nama_pegawai', 'like', '%' . $this->search . '%')
              ->orWhere('nip', 'like', '%' . $this->search . '%')
              ->orWhere('nrp', 'like', '%' . $this->search . '%');
        })->get();

        return $this->dataPegawai;
    }

    public function headings(): array
    {
        $header1 = ['NO.', "NAMA\nPANGKAT/GOL/NIP/NRP", 'JABATAN'];
        $header1[] = 'TANGGAL';

        $header2 = ['', '', ''];
        foreach ($this->dates as $date) {
            $header2[] = $date->format('j'); 
        }

        return [$header1, $header2];
    }

    public function map($p): array
    {
        static $no = 1;

        // 1. Logika NIP atau NRP
        $identitas = !empty($p->nip) ? "NIP. " . $p->nip : (!empty($p->nrp) ? "NRP. " . $p->nrp : "");

        // 2. Gabungkan Pangkat dan Golongan (Contoh: Penata III/c)
        // Kita pakai trim dan filter supaya kalau salah satu kosong nggak jelek tampilannya
        $pangkatGol = trim(($p->pangkat ?? '') . ' ' . ($p->gol ?? ''));
        if (empty($pangkatGol)) { $pangkatGol = '-'; }

        // Teks menumpuk: Nama -> Pangkat/Gol -> NIP/NRP
        $infoPegawai = $p->nama_pegawai . "\n" . 
                       $pangkatGol . "\n" . 
                       $identitas;

        $row = [
            $no++,
            $infoPegawai,
            $p->jabatan->jabatan ?? '-'
        ];

        foreach ($this->dates as $d) {
            $abs = $p->attendances->first(fn($a) => Carbon::parse($a->date)->isSameDay($d));
            
            if ($abs && !empty($abs->waktu_masuk)) {
                $row[] = ''; // Tempat TTD
            } elseif ($abs) {
                $status = strtoupper(substr(trim($abs->status), 0, 1));
                $row[] = $status;
            } else {
                $row[] = ''; // Kosong sesuai request jika tidak ada absen
            }
        }

        return $row;
    }

    public function drawings()
    {
        $drawings = [];
        foreach ($this->dataPegawai as $rowIndex => $p) {
            foreach ($this->dates as $dateIndex => $d) {
                $abs = $p->attendances->first(fn($a) => Carbon::parse($a->date)->isSameDay($d));

                if ($abs && !empty($abs->waktu_masuk) && !empty($p->tanda_tangan)) {
                    $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($dateIndex + 4);
                    $rowNumber = $rowIndex + 3;
                    
                    $drawing = $this->createDrawingFromSignature($p->tanda_tangan, $columnLetter, $rowNumber);
                    if ($drawing) {
                        $drawings[] = $drawing;
                    }
                }
            }
        }
        return $drawings;
    }

    private function createDrawingFromSignature($ttd, $columnLetter, $rowNumber)
    {
        if (empty($ttd)) return null;

        $drawing = null;

        // Cek jika ttd berupa Base64 URI atau string Base64 panjang
        if (str_starts_with($ttd, 'data:image') || (strlen($ttd) > 200 && !str_contains($ttd, '.'))) {
            $base64 = $ttd;
            if (str_starts_with($base64, 'data:image')) {
                $base64 = substr($base64, strpos($base64, ',') + 1);
            }
            
            $imgData = base64_decode($base64);
            if ($imgData !== false) {
                $imgRes = @imagecreatefromstring($imgData);
                if ($imgRes !== false) {
                    $drawing = new MemoryDrawing();
                    $drawing->setImageResource($imgRes);
                    $drawing->setRenderingFunction(MemoryDrawing::RENDERING_PNG);
                    $drawing->setMimeType(MemoryDrawing::MIMETYPE_DEFAULT);
                }
            }
        } 
        // Jika berupa nama file biasa
        else {
            $searchPaths = [
                public_path('uploads/pegawai/' . $ttd),
                storage_path('app/public/uploads/pegawai/' . $ttd),
                base_path('public/uploads/pegawai/' . $ttd),
            ];

            foreach ($searchPaths as $path) {
                if (file_exists($path)) {
                    $drawing = new Drawing();
                    $drawing->setPath($path);
                    break;
                }
            }
        }

        // Set konfigurasi koordinat dan ukuran untuk drawing yang valid
        if ($drawing) {
            $drawing->setResizeProportional(false);
            $drawing->setWidth(50); 
            $drawing->setHeight(35);
            $drawing->setCoordinates($columnLetter . $rowNumber);
            $drawing->setOffsetX(10);
            $drawing->setOffsetY(30);
        }

        return $drawing;
    }

    public function styles(Worksheet $sheet)
    {
        $totalRows = count($this->dataPegawai) + 2;
        $countDates = count($this->dates);
        $lastTanggalColIndex = 3 + $countDates;
        $lastTanggalColLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($lastTanggalColIndex);

        $sheet->mergeCells('A1:A2');
        $sheet->mergeCells('B1:B2');
        $sheet->mergeCells('C1:C2');
        $sheet->mergeCells("D1:{$lastTanggalColLetter}1");

        $sheet->getRowDimension(1)->setRowHeight(20);
        $sheet->getRowDimension(2)->setRowHeight(30);
        for ($i = 3; $i <= $totalRows; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(90); 
        }

        $sheet->getColumnDimension('A')->setWidth(6);
        $sheet->getColumnDimension('B')->setWidth(45);
        $sheet->getColumnDimension('C')->setWidth(30);
        for ($col = 4; $col <= $lastTanggalColIndex; $col++) {
            $sheet->getColumnDimensionByColumn($col)->setWidth(10);
        }

        $sheet->getStyle("A1:{$lastTanggalColLetter}{$totalRows}")->getAlignment()
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setWrapText(true);

        // Rata Kiri untuk Nama & Jabatan
        $sheet->getStyle("B3:C{$totalRows}")->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setIndent(1);

        $sheet->getStyle("A1:{$lastTanggalColLetter}{$totalRows}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]]
        ]);

        $sheet->getStyle("A1:{$lastTanggalColLetter}2")->getFont()->setBold(true);

        return [];
    }
}