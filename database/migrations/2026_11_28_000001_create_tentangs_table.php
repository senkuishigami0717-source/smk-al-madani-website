<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tentangs', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 150)->default('Tentang SMK AL-MADANI');
            $table->text('paragraf')->nullable();
            $table->string('gambar')->nullable();
            $table->text('visi')->nullable();
            $table->json('misi')->nullable();
            $table->json('sejarah')->nullable();
            $table->json('fasilitas')->nullable();
            $table->json('struktur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tentangs');
    }
};
