<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonis', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 100);
            $table->string('jurusan', 30)->nullable();
            $table->string('angkatan', 20)->nullable();
            $table->text('isi');
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(0)->index();
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonis');
    }
};
