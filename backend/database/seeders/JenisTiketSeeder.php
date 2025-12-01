<?php

namespace Database\Seeders;

use App\Models\JenisTiket;
use Illuminate\Database\Seeder;

class JenisTiketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Parkir Motor - Rp 3.000 (Loket A, 24 jam)
        JenisTiket::create([
            'nama_jenis' => 'Parkir Motor',
            'harga' => 3000,
            'loket' => 'A',
            'durasi_jam' => 24,
            'is_active' => true,
        ]);

        // Parkir Mobil - Rp 5.000 (Loket A, 24 jam)
        JenisTiket::create([
            'nama_jenis' => 'Parkir Mobil',
            'harga' => 5000,
            'loket' => 'A',
            'durasi_jam' => 24,
            'is_active' => true,
        ]);

        // Tiket Masuk Wisata - Rp 10.000 (Loket B)
        JenisTiket::create([
            'nama_jenis' => 'Tiket Masuk Wisata',
            'harga' => 10000,
            'loket' => 'B',
            'durasi_jam' => null, // No time limit for tourism tickets
            'is_active' => true,
        ]);
    }
}