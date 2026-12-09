<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nama_lengkap')->nullable();
            $table->string('role', 30)->default('Pembeli');
            $table->string('foto_profil')->nullable();
            $table->text('alamat_pengiriman')->nullable();
            $table->string('status_verifikasi', 30)->default('Disetujui');
        });

        DB::table('users')
            ->whereNull('nama_lengkap')
            ->update(['nama_lengkap' => DB::raw('name')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'nama_lengkap',
                'role',
                'foto_profil',
                'alamat_pengiriman',
                'status_verifikasi',
            ]);
        });
    }
};
