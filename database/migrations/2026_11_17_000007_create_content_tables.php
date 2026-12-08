<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesans', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('email', 100);
            $table->string('telp', 30);
            $table->string('subjek', 200);
            $table->text('pesan');
            $table->enum('status', ['baru', 'dibaca'])->default('baru')->index();
            $table->timestamp('tanggal')->useCurrent();
            $table->timestamps();
        });

        Schema::create('statistiks', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('siswa')->default(0);
            $table->unsignedInteger('guru')->default(0);
            $table->unsignedInteger('program')->default(0);
            $table->unsignedInteger('kelas')->default(0);
            $table->string('pengunjung', 20)->default('0');
            $table->timestamps();
        });

        Schema::create('jurusans', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 60)->unique();
            $table->string('nama', 30);
            $table->string('nama_lengkap', 150);
            $table->string('kode', 30);
            $table->string('logo')->nullable();
            $table->string('hero_image')->nullable();
            $table->text('deskripsi');
            $table->json('kompetensi');
            $table->json('karier');
            $table->json('fasilitas');
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurusans');
        Schema::dropIfExists('statistiks');
        Schema::dropIfExists('pesans');
    }
};
