<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->string('guru_email', 100)->index();
            $table->string('hari', 10)->index();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('kelas', 50)->index();
            $table->string('mapel', 150);
            $table->string('ruang', 100)->nullable();
            $table->timestamps();

            $table->index(['guru_email', 'hari']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};
