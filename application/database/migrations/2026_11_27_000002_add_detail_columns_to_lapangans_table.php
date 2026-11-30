<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambah kolom detail lapangan sesuai ERD 09 dan Figma Halaman 3 & 7.
     * SRS FR-10: Pengelola dapat mengelola detail lapangan termasuk tipe lantai dan indoor/outdoor.
     */
    public function up(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            $table->enum('tipe_lantai', ['Karpet Vinyl', 'Kayu', 'Semen', 'Rumput Sintetis', 'Lainnya'])
                  ->default('Karpet Vinyl')
                  ->after('description');
            $table->boolean('is_indoor')->default(true)->after('tipe_lantai');
            $table->time('jam_buka')->default('08:00:00')->after('is_indoor');
            $table->time('jam_tutup')->default('23:00:00')->after('jam_buka');
            $table->json('hari_operasional')
                  ->default('["Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu"]')
                  ->after('jam_tutup')
                  ->comment('Array hari operasional lapangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lapangans', function (Blueprint $table) {
            $table->dropColumn(['tipe_lantai', 'is_indoor', 'jam_buka', 'jam_tutup', 'hari_operasional']);
        });
    }
};
