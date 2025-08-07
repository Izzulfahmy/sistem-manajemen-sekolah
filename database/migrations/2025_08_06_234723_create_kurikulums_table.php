<?php // database/migrations/...
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kurikulum', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kurikulum');
            $table->string('fase'); // Contoh: "Fase E", "Fase F"
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('kurikulum');
    }
};