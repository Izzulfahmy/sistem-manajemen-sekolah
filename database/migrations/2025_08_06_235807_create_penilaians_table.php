<?php // database/migrations/...
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();
            $table->char('predikat', 1)->unique(); // A, B, C, D, E
            $table->string('rentang_nilai'); // Contoh: "90 - 100"
            $table->text('deskripsi');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('penilaian');
    }
};