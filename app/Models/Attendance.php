<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;

class Attendance extends Model
{
    use HasFactory, HasTimestamps;

    protected $table = "attendances";
    protected $fillable = ['pegawai_id', 'date', 'waktu_masuk', 'waktu_keluar', 'status', 'note', 'attachment'];

    // Casting agar otomatis menjadi object Carbon
    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Accessor untuk Label Bahasa Indonesia
     * Panggil: $attendance->status_label
     */
    public function getStatusLabelAttribute()
    {
        $translations = [
            'Hadir' => 'Hadir',
            'Terlambat'    => 'Terlambat',
            'Izin' => 'Izin',
            'Sakit'    => 'Sakit',
            'Alpa'  => 'Alpa'
        ];
        return $translations[$this->status] ?? $this->status;
    }

    /**
     * Accessor untuk Warna CSS (Bootstrap/Stisla)
     * Panggil: $attendance->status_color
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'Hadir' => 'success',
            'Terlambat'    => 'warning',
            'Izin' => 'info',
            'Sakit'    => 'primary',
            'Alpa'  => 'danger',
        ];
        return $colors[$this->status] ?? 'secondary';
    }

    /**
     * Memudahkan pencocokan di View Rekap
     * Panggil: $attendance->formatted_date
     */
    public function getFormattedDateAttribute()
    {
        return $this->date->format('d/m');
    }

    public function pegawai()
    {
        // Pastikan foreign_key-nya sesuai, biasanya 'pegawai_id' atau 'user_id'
        return $this->belongsTo(Pegawai::class, 'pegawai_id');
    }
}
