<?php
// app/Models/Jadwal.php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jadwal extends Model {
    use HasFactory;
    protected $table = 'jadwal';
    protected $fillable = ['kelas_id', 'pelajaran_id', 'guru_id'];

    // Definisikan relasi sebaliknya
    public function pelajaran(): BelongsTo {
        return $this->belongsTo(Pelajaran::class);
    }
    public function guru(): BelongsTo {
        return $this->belongsTo(Guru::class);
    }
}