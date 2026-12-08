<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('beritas', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->string('slug', 280)->unique();
            $table->string('kategori', 50)->default('PENGUMUMAN')->index();
            $table->date('tanggal');
            $table->text('ringkasan')->nullable();
            $table->string('gambar')->nullable();
            $table->longText('konten')->nullable();
            $table->enum('status', ['draft', 'published'])->default('published')->index();
            $table->string('penulis', 150)->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();

            $table->index(['status', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beritas');
    }
};
