<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelajaran extends Model
{
    use HasFactory;

    protected $table = 'pelajaran';

    // Sesuaikan dengan kolom baru
    protected $fillable = [
        'kode_pelajaran',
        'nama_pelajaran',
    ];
}