<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jurusans', function (Blueprint $table): void {
            // Detail singkat yang tampil di kartu "Info Singkat" halaman jurusan.
            $table->string('durasi', 30)->default('3 Tahun')->after('kode');
            $table->string('akreditasi', 10)->default('A')->after('durasi');
            $table->string('kuota', 30)->default('36 Siswa')->after('akreditasi');
        });
    }

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table): void {
            $table->dropColumn(['durasi', 'akreditasi', 'kuota']);
        });
    }
};
