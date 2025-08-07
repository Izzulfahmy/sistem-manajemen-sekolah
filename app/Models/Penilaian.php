<?php // app/Models/Penilaian.php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model {
    use HasFactory;
    protected $table = 'penilaian';
    protected $fillable = ['predikat', 'rentang_nilai', 'deskripsi'];
}