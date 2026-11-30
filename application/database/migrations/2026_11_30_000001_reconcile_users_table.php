<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration 1: Rekonsiliasi Tabel `users`
 *
 * TUJUAN:
 * Menyelaraskan struktur tabel users yang ada di database dengan ERD 09
 * dan Rancangan Database (documentation/08_RANCANGAN_DATABASE.md).
 *
 * PERUBAHAN (jika tabel sudah ada):
 * - Rename: `name` → `nama`
 * - Rename: `phone` → `no_telepon`
 * - Drop:   `avatar` (tidak ada di ERD 09, tidak digunakan di view/controller, semua NULL)
 *
 * DIPERTAHANKAN (tidak diubah):
 * - `email_verified_at`  (Laravel default)
 * - `remember_token`     (Laravel default)
 * - `role`               (sudah sesuai ERD 09)
 * - `is_active`          (sudah sesuai ERD 09)
 *
 * KEAMANAN:
 * - Mendukung database baru (Schema::create jika belum ada) maupun database lama (Schema::table + hasColumn)
 * - Idempoten: aman dijalankan ulang tanpa error
 *
 * REFERENSI: ERD 09, Rancangan Database 08, SRS FR-1, FR-2, NFR-07, NFR-08
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('nama', 100);
                $table->string('email', 150)->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password', 255);
                $table->enum('role', ['pelanggan', 'pengelola', 'admin'])->default('pelanggan');
                $table->string('no_telepon', 20)->nullable();
                $table->boolean('is_active')->default(true);
                $table->rememberToken();
                $table->timestamps();

                $table->index('role');
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'name') && !Schema::hasColumn('users', 'nama')) {
                $table->renameColumn('name', 'nama');
            }

            if (Schema::hasColumn('users', 'phone') && !Schema::hasColumn('users', 'no_telepon')) {
                $table->renameColumn('phone', 'no_telepon');
            }

            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nama') && !Schema::hasColumn('users', 'name')) {
                $table->renameColumn('nama', 'name');
            }

            if (Schema::hasColumn('users', 'no_telepon') && !Schema::hasColumn('users', 'phone')) {
                $table->renameColumn('no_telepon', 'phone');
            }

            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('no_telepon');
            }
        });
    }
};
