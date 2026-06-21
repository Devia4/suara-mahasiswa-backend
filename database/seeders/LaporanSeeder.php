<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        Laporan::create([
            'user_id' => 1,
            'judul' => 'WiFi Kampus Bermasalah',
            'kategori' => 'Jaringan',
            'deskripsi' => 'WiFi sering putus',
            'status' => 'diproses'
        ]);

        Laporan::create([
            'user_id' => 1,
            'judul' => 'Toilet Rusak',
            'kategori' => 'Fasilitas',
            'deskripsi' => 'Pintu toilet rusak',
            'status' => 'selesai'
        ]);
    }
}