<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = "pegawai";

    // Bersihkan field yang sudah dihapus dari database
    protected $fillable = [
        "nip",
        "nama_pegawai",
        "pangkat",
        "gol",
        "nrp",
        "tanda_tangan",
        "alamat",
        "gender",
        "tgl_lahir",
        "jabatan_id",
        "foto",
        "telepon",
        "user_id"
    ];

    /**
     * Accessor untuk Gender
     * Digunakan untuk menampilkan teks di View, tapi di DB tetap tersimpan angka (1/2)
     */
    public function getGenderLabelAttribute()
    {
        return $this->gender == 1 ? 'Laki-laki' : ($this->gender == 2 ? 'Perempuan' : 'Tidak Diketahui');
    }

    public function tasks(): BelongsToMany
    {
        // Gunakan \App\Models\Task jika namespace bermasalah
        return $this->belongsToMany(task::class, 'pegawai_task')->withPivot('id', 'status', 'bukti');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function attendances() {
    return $this->hasMany(Attendance::class, 'pegawai_id');
}

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getIdentitasAttribute()
    {
        return $this->nip ?? $this->nrp ?? '-';
    }

    public function getPangkatLengkapAttribute()
    {
        if (!$this->pangkat && !$this->gol) return '-';
        return "{$this->pangkat} ({$this->gol})";
    }

    protected static function booted()
    {
        static::addGlobalScope('non_admin', function ($builder) {
            // BUG-5 FIX: Filter berdasarkan tipe user (bukan hardcode ID=1)
            // Hanya tampilkan pegawai yang terhubung ke user dengan type=0 (pegawai biasa)
            // atau yang user_id-nya null (belum terhubung ke akun)
            $builder->where(function ($q) {
                $q->whereHas('user', function ($u) {
                    $u->where('type', 0);
                })->orWhereNull('user_id');
            });
        });
    }


}
