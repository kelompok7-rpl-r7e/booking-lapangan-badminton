<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambah kolom is_active, phone, dan avatar ke tabel users sesuai ERD 09.
     * SRS FR-14: Admin dapat menonaktifkan akun pengguna.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('remember_token')
                  ->comment('Admin dapat menonaktifkan akun (SRS FR-14)');
            $table->string('phone', 20)->nullable()->after('email')
                  ->comment('Nomor telepon pengguna');
            $table->string('avatar')->nullable()->after('phone')
                  ->comment('Path foto profil');
            $table->enum('role', ['admin', 'pengelola', 'pelanggan'])->default('pelanggan')->after('avatar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'phone', 'avatar', 'role']);
        });
    }
};
