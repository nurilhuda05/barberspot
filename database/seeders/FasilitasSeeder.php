<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use Illuminate\Database\Seeder;

class FasilitasSeeder extends Seeder
{
    public function run(): void
    {
        $fasilitas = [
            'Wi-Fi',
            'AC',
            'Parkir Motor',
            'Parkir Mobil',
            'Ruang Tunggu',
            'Toilet',
            'Mushola',
            'Pembayaran QRIS / Cashless',
            'Kursi Anak',
        ];

        foreach ($fasilitas as $nama) {
            Fasilitas::firstOrCreate(['nama' => $nama]);
        }
    }
}
