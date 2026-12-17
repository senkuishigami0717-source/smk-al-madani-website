<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'guru', 'kepsek', 'pengguna', 'ekskul') NOT NULL DEFAULT 'pengguna'");
        }

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('ekskul_id')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('ekskul_id');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::table('users')->where('role', 'ekskul')->update(['role' => 'pengguna']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin', 'guru', 'kepsek', 'pengguna') NOT NULL DEFAULT 'pengguna'");
        }
    }
};
