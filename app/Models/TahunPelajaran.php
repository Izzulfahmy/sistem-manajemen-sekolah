<?php // app/Models/TahunPelajaran.php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunPelajaran extends Model {
    use HasFactory;
    protected $table = 'tahun_pelajaran';
    protected $fillable = ['tahun_ajaran', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];
}