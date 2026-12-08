<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nis', 30)->unique();
            $table->string('nama', 150);
            $table->string('kelas', 30)->index();
            $table->string('jurusan', 20)->index();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->timestamps();
        });

        Schema::create('nilais', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->string('mapel', 100);
            $table->unsignedTinyInteger('tugas');
            $table->unsignedTinyInteger('uts');
            $table->unsignedTinyInteger('uas');
            $table->string('semester', 20)->default('Ganjil');
            $table->string('guru_email', 100)->nullable()->index();
            $table->timestamps();

            $table->unique(['siswa_id', 'mapel', 'semester']);
        });

        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alpha']);
            $table->string('guru_email', 100)->nullable()->index();
            $table->timestamps();

            $table->unique(['siswa_id', 'tanggal']);
            $table->index(['tanggal', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
        Schema::dropIfExists('nilais');
        Schema::dropIfExists('siswas');
    }
};
