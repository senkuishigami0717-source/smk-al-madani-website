<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ekskuls', function (Blueprint $table) {
            $table->string('pembina', 150)->nullable()->after('deskripsi');
            $table->string('jadwal', 150)->nullable()->after('pembina');
            $table->string('status_pendaftaran', 30)->nullable()->after('jadwal');
            $table->text('kegiatan_rutin')->nullable()->after('status_pendaftaran');
            $table->text('prestasi')->nullable()->after('kegiatan_rutin');
            $table->text('manfaat')->nullable()->after('prestasi');
            $table->string('kontak_pendaftaran', 255)->nullable()->after('manfaat');
        });
    }

    public function down(): void
    {
        Schema::table('ekskuls', function (Blueprint $table) {
            $table->dropColumn([
                'pembina',
                'jadwal',
                'status_pendaftaran',
                'kegiatan_rutin',
                'prestasi',
                'manfaat',
                'kontak_pendaftaran',
            ]);
        });
    }
};
