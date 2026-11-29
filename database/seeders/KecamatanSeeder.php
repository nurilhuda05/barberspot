<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    public function run(): void
    {
        $kecamatanList = [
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

        foreach ($kecamatanList as $nama) {
            Kecamatan::firstOrCreate(['nama' => $nama]);
        }
    }
}
