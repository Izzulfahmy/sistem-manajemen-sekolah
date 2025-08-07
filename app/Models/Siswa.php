<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- Tambahkan ini

class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    
    // Sesuaikan fillable
    protected $fillable = [
        'nis',
        'nama_lengkap',
        'kelas_id', // <-- Ubah dari 'kelas'
        'alamat',
    ];

    // Tambahkan relasi ini
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }
}