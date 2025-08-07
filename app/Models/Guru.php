<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    // TAMBAHKAN BARIS INI untuk memberitahu Laravel
    // agar menggunakan tabel 'guru' bukan 'gurus'
    protected $table = 'guru';
    
    // Anda bisa tambahkan ini untuk kemudahan pengisian data massal
    protected $fillable = [
        'nama_guru',
        'tempat_lahir',
        'tanggal_lahir',
        'program_studi',
        'alamat',
    ];
}