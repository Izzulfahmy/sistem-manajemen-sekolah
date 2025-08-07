<?php // database/seeders/PenilaianSeeder.php
namespace Database\Seeders;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class PenilaianSeeder extends Seeder {
    public function run(): void {
        $predikats = [
            ['predikat' => 'A', 'rentang_nilai' => '90 - 100', 'deskripsi' => 'Sangat Baik'],
            ['predikat' => 'B', 'rentang_nilai' => '80 - 89', 'deskripsi' => 'Baik'],
            ['predikat' => 'C', 'rentang_nilai' => '70 - 79', 'deskripsi' => 'Cukup'],
            ['predikat' => 'D', 'rentang_nilai' => '60 - 69', 'deskripsi' => 'Kurang'],
            ['predikat' => 'E', 'rentang_nilai' => '< 60', 'deskripsi' => 'Sangat Kurang'],
        ];
        foreach ($predikats as $predikat) {
            Penilaian::updateOrCreate(['predikat' => $predikat['predikat']], $predikat);
        }
    }
}