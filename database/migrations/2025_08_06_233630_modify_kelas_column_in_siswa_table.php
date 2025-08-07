<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            // Hapus kolom 'kelas' yang lama jika ada
            if (Schema::hasColumn('siswa', 'kelas')) {
                $table->dropColumn('kelas');
            }

            // Tambahkan kolom 'kelas_id' yang baru
            // `after('nama_lengkap')` bersifat opsional, hanya untuk merapikan urutan kolom
            $table->foreignId('kelas_id')->nullable()->after('nama_lengkap')->constrained('kelas');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['kelas_id']);
            $table->dropColumn('kelas_id');
            $table->string('kelas'); // Kembalikan kolom lama jika migrasi di-rollback
        });
    }
};