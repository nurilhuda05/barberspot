<?php

namespace Database\Seeders;

use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            'Ampelgading',
            'Bantur',
            'Bululawang',
            'Dampit',
            'Dau',
            'Donomulyo',
            'Gedangan',
            'Gondanglegi',
            'Jabung',
            'Kalipare',
            'Karangploso',
            'Kasembon',
            'Kepanjen',
            'Kromengan',
            'Lawang',
            'Ngajum',
            'Ngantang',
            'Pagak',
            'Pagelaran',
            'Pakis',
            'Pakisaji',
            'Poncokusumo',
            'Pujon',
            'Singosari',
            'Sumbermanjing Wetan',
            'Sumberpucung',
            'Tajinan',
            'Tirtoyudo',
            'Tumpang',
            'Turen',
            'Wagir',
            'Wajak',
            'Wonoayu',
        ];

        foreach ($districts as $district) {
            District::firstOrCreate(['name' => $district]);
        }
    }
}