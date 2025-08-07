<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $fillable = ['nama_kelas', 'guru_id'];

    /**
     * Relasi ke tabel Guru untuk menentukan siapa Wali Kelas.
     * Nama method 'waliKelas' harus cocok dengan yang digunakan di KelasResource.
     */
    public function waliKelas(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }

    /**
     * Relasi ke tabel Jadwal untuk mendapatkan daftar pelajaran di kelas ini.
     * Nama method 'jadwals' ini yang menyebabkan error karena belum ada.
     */
    public function jadwals(): HasMany
    {
        return $this->hasMany(Jadwal::class);
    }
}