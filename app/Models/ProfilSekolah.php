<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfilSekolah extends Model
{
    use HasFactory;

    // Definisikan nama tabel secara eksplisit
    protected $table = 'profil_sekolah';

    // Izinkan pengisian massal untuk semua kolom
    protected $guarded = [];
}