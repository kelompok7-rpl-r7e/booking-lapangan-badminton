<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LapanganSeeder extends Seeder
{
    public function run(): void
    {
        $existing = DB::table('lapangans')->first();
        $pengelola = DB::table('users')->where('role', 'pengelola')->first();

        $defaultData = $existing ? (array) $existing : [
            'id_pengelola'     => $pengelola ? $pengelola->id : 2,
            'tipe_lantai'      => 'Karpet Vinyl',
            'is_indoor'        => 1,
            'jam_buka'         => '08:00:00',
            'jam_tutup'        => '23:00:00',
            'hari_operasional' => '["Senin","Selasa","Rabu","Kamis","Jumat","Sabtu","Minggu"]',
            'location'         => 'Jl. Pemuda No. 45, Jakarta Timur',
            'foto_lapangan'    => 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=800&q=80',
            'status'           => 'Tersedia',
            'is_aktif'         => 1,
        ];
        unset($defaultData['id']);

        // Ambil otomatis daftar nilai ENUM yang diizinkan pada kolom tipe_lantai
        $colInfo = DB::selectOne("SHOW COLUMNS FROM lapangans WHERE Field = 'tipe_lantai'");
        $allowedTipe = ['Karpet Vinyl'];
        if ($colInfo && str_starts_with(strtolower($colInfo->Type), 'enum')) {
            preg_match_all("/'([^']+)'/", $colInfo->Type, $matches);
            if (!empty($matches[1])) {
                $allowedTipe = $matches[1];
            }
        } elseif ($existing && !empty($existing->tipe_lantai)) {
            $allowedTipe = [$existing->tipe_lantai];
        }

        $daftarLapangan = [
            [
                'nama_lapangan' => 'Lapangan Brazil',
                'harga_sewa'    => 60000,
                'deskripsi'     => 'Lapangan utama dengan karpet vinyl standar internasional BWF.',
            ],
            [
                'nama_lapangan' => 'Lapangan Argentina',
                'harga_sewa'    => 55000,
                'deskripsi'     => 'Lapangan dengan lapisan sintetis anti-slip dan pencahayaan LED.',
            ],
            [
                'nama_lapangan' => 'Lapangan Indonesia',
                'harga_sewa'    => 45000,
                'deskripsi'     => 'Lapangan lantai kayu parket dengan sirkulasi udara optimal.',
            ],
            [
                'nama_lapangan' => 'Lapangan Jepang',
                'harga_sewa'    => 50000,
                'deskripsi'     => 'Lapangan karpet vinyl elastis untuk permainan intensitas tinggi.',
            ],
        ];

        foreach ($daftarLapangan as $index => $item) {
            $data = array_merge($defaultData, $item, [
                'tipe_lantai' => $allowedTipe[$index % count($allowedTipe)],
                'status'      => 'Tersedia',
                'is_aktif'    => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            DB::table('lapangans')->updateOrInsert(
                ['nama_lapangan' => $item['nama_lapangan']],
                $data
            );
        }
    }
}