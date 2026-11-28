<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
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

        foreach ($facilities as $facility) {
            Facility::firstOrCreate(['name' => $facility]);
        }
    }
}